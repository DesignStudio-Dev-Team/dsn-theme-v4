<?php
/**
 * DesignStudio Lead Dashboard bridge: copies every lead from the theme's own
 * forms (quote drawer, lead forms, quiz, exit offer…) into the Lead Dashboard
 * plugin, which otherwise only sees form plugins.
 *
 * The theme's Leads inbox, emails and webhook are unchanged. Gravity Forms
 * submissions are left out here: the dashboard captures those itself.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is the DesignStudio Lead Dashboard plugin active?
 *
 * @return bool
 */
function dns_v4_dashboard_active() {
	return function_exists( 'uld_add_lead' );
}

/**
 * Dashboard form a lead belongs to, from the theme form that sent it.
 *
 * Every quote button uses its own source (hero, footer, mega-menu…), so they
 * are grouped into a few forms to keep the dashboard's form filter short; the
 * exact place is kept in the lead's "Form" field.
 *
 * @param string $source Theme lead source.
 * @return array { key:string, title:string }
 */
function dns_v4_dashboard_form( $source ) {
	if ( 'quiz' === $source ) {
		return array( 'key' => 'v4-quiz', 'title' => __( 'Hot Tub Finder quiz', 'dns-theme-v4' ) );
	}
	if ( in_array( $source, array( 'exit-offer', 'offer' ), true ) ) {
		return array( 'key' => 'v4-offer', 'title' => __( 'Special offer signup', 'dns-theme-v4' ) );
	}
	return array( 'key' => 'v4-quote', 'title' => __( 'Quote request', 'dns-theme-v4' ) );
}

/**
 * Should this lead go to the dashboard? Mirrored Gravity Forms entries don't:
 * the dashboard already stores them from Gravity Forms.
 *
 * @param string $source Theme lead source.
 * @return bool
 */
function dns_v4_dashboard_wants( $source ) {
	return 0 !== strpos( (string) $source, 'gravity-form-' );
}

/**
 * Send one lead to the dashboard. Safe to repeat: the stable entry key
 * (`v4-<lead ID>`) makes the dashboard ignore a lead it already has.
 *
 * @param int    $id      Lead post ID.
 * @param array  $data    Lead data (same keys as dns_v4_lead_fields()).
 * @param string $created GMT date (Y-m-d H:i:s), or '' for now.
 * @return int Dashboard lead ID, or 0 when skipped / already there.
 */
function dns_v4_dashboard_send( $id, $data, $created = '' ) {
	$source = isset( $data['source'] ) ? (string) $data['source'] : '';
	if ( ! dns_v4_dashboard_active() || ! dns_v4_dashboard_wants( $source ) ) {
		return 0;
	}

	// Types let the dashboard spot name, email, phone, message and topic (interest).
	$types  = array(
		'name'     => 'name',
		'email'    => 'email',
		'phone'    => 'tel',
		'interest' => 'select',
		'message'  => 'textarea',
	);
	$fields = array();
	foreach ( dns_v4_lead_fields() as $key => $label ) {
		if ( 'page' === $key || empty( $data[ $key ] ) ) {
			continue; // The page is stored as the dashboard's source URL.
		}
		$value = (string) $data[ $key ];
		if ( 'source' === $key ) {
			$value = ucfirst( str_replace( array( '-', '_' ), ' ', $value ) );
		} elseif ( 'language' === $key ) {
			$value = dns_v4_lead_language( $value );
		}
		$fields[] = array(
			'label' => $label,
			'value' => $value,
			'type'  => isset( $types[ $key ] ) ? $types[ $key ] : '',
		);
	}

	$form = dns_v4_dashboard_form( $source );
	$args = array(
		'source'     => 'v4-forms', // Shown in the dashboard as "V4 Forms".
		'form'       => $form['title'],
		'form_key'   => $form['key'],
		'entry_key'  => 'v4-' . (int) $id,
		'fields'     => $fields,
		'source_url' => isset( $data['page'] ) ? (string) $data['page'] : '',
	);
	if ( $created ) {
		$args['created'] = $created;
	}
	return (int) uld_add_lead( $args );
}

/**
 * Remember the newest lead the dashboard has been given.
 *
 * @param int $id Lead post ID.
 */
function dns_v4_dashboard_mark_synced( $id ) {
	if ( (int) $id > (int) get_option( 'dns_v4_dashboard_synced', 0 ) ) {
		update_option( 'dns_v4_dashboard_synced', (int) $id, false );
	}
}

// New leads go to the dashboard as soon as they're saved. The synced marker is
// left to the catch-up below, so older leads not copied yet aren't skipped.
add_action(
	'dns_v4_lead_saved',
	function ( $id, $data ) {
		dns_v4_dashboard_send( $id, $data );
	},
	10,
	2
);

/**
 * Copy leads the dashboard hasn't seen yet (older leads, or leads that came in
 * while the plugin was off), oldest first, in batches.
 *
 * @param int $limit Batch size.
 * @return int Number of leads checked.
 */
function dns_v4_dashboard_backfill( $limit = 100 ) {
	global $wpdb;
	$last = (int) get_option( 'dns_v4_dashboard_synced', 0 );
	$ids  = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'dns_v4_lead' AND post_status = 'publish' AND ID > %d ORDER BY ID ASC LIMIT %d",
			$last,
			$limit
		)
	);
	foreach ( $ids as $id ) {
		$data = array();
		foreach ( array_keys( dns_v4_lead_fields() ) as $key ) {
			$data[ $key ] = (string) get_post_meta( $id, '_lead_' . $key, true );
		}
		dns_v4_dashboard_send( $id, $data, get_post_field( 'post_date_gmt', $id ) );
		dns_v4_dashboard_mark_synced( $id );
	}
	return count( $ids );
}

// Catch up in the background of admin page loads (one batch per load).
add_action(
	'admin_init',
	function () {
		if ( dns_v4_dashboard_active() && current_user_can( 'edit_posts' ) && ! wp_doing_ajax() ) {
			dns_v4_dashboard_backfill();
		}
	}
);
