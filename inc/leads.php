<?php
/**
 * Leads inbox: every quote request, quiz result and exit-offer signup is
 * saved as a private `dns_v4_lead` post, emailed to the sales team and
 * optionally forwarded to a CRM webhook.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lead fields (key => label).
 *
 * @return array
 */
function dns_v4_lead_fields() {
	return array(
		'name'     => __( 'Name', 'dns-theme-v4' ),
		'email'    => __( 'Email', 'dns-theme-v4' ),
		'phone'    => __( 'Phone', 'dns-theme-v4' ),
		'zip'      => __( 'ZIP', 'dns-theme-v4' ),
		'interest' => __( 'Interest', 'dns-theme-v4' ),
		'product'  => __( 'Product', 'dns-theme-v4' ),
		'timeline' => __( 'Timeline', 'dns-theme-v4' ),
		'message'  => __( 'Message', 'dns-theme-v4' ),
		'quiz'     => __( 'Quiz answers', 'dns-theme-v4' ),
		'source'   => __( 'Form', 'dns-theme-v4' ),
		'language' => __( 'Language', 'dns-theme-v4' ),
		'page'     => __( 'Page', 'dns-theme-v4' ),
		'utm'      => __( 'Campaign', 'dns-theme-v4' ),
		'referrer' => __( 'Referrer', 'dns-theme-v4' ),
	);
}

add_action(
	'init',
	function () {
		register_post_type(
			'dns_v4_lead',
			array(
				'labels'          => array(
					'name'          => __( 'Leads', 'dns-theme-v4' ),
					'singular_name' => __( 'Lead', 'dns-theme-v4' ),
					'all_items'     => __( 'All Leads', 'dns-theme-v4' ),
					'edit_item'     => __( 'Lead details', 'dns-theme-v4' ),
					'search_items'  => __( 'Search leads', 'dns-theme-v4' ),
					'not_found'     => __( 'No leads yet — they’ll appear here as soon as visitors request a quote.', 'dns-theme-v4' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_position'   => 3,
				'menu_icon'       => 'dashicons-megaphone',
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Store a lead and notify.
 *
 * @param array $data Sanitized data.
 * @return int|WP_Error Post ID.
 */
function dns_v4_save_lead( $data ) {
	$title = trim( $data['name'] . ' — ' . ( $data['product'] ? $data['product'] : ( $data['interest'] ? $data['interest'] : ucfirst( $data['source'] ) ) ), ' —' );
	$id    = wp_insert_post(
		array(
			'post_type'   => 'dns_v4_lead',
			'post_status' => 'publish',
			'post_title'  => $title ? $title : __( 'New lead', 'dns-theme-v4' ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	foreach ( $data as $k => $v ) {
		update_post_meta( $id, '_lead_' . $k, $v );
	}
	update_post_meta( $id, '_lead_status', 'new' );

	// Email + CRM hand-off run after the visitor's response is sent (where the
	// server supports it), so a slow mail server never slows the form down.
	// Mirrored Gravity Forms entries skip this: Gravity Forms already notified and ran its feeds.
	if ( apply_filters( 'dns_v4_skip_lead_email', false, $data ) ) {
		do_action( 'dns_v4_lead_saved', $id, $data );
		return $id;
	}

	add_action(
		'shutdown',
		function () use ( $id, $data ) {
			if ( function_exists( 'fastcgi_finish_request' ) ) {
				fastcgi_finish_request();
			}
			dns_v4_notify_lead( $id, $data );
			dns_v4_send_webhook( $id, $data );
		}
	);

	do_action( 'dns_v4_lead_saved', $id, $data );
	return $id;
}

/**
 * POST the lead as JSON to the configured CRM webhook.
 *
 * @param int   $id   Lead ID.
 * @param array $data Data.
 */
function dns_v4_send_webhook( $id, $data ) {
	$hook = dns_v4_opt( 'lead_webhook' );
	if ( ! $hook || ! wp_http_validate_url( $hook ) ) {
		return;
	}
	wp_remote_post(
		$hook,
		array(
			'timeout' => 5,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( array_merge( $data, array( 'id' => $id, 'site' => home_url(), 'created' => current_time( 'c' ) ) ) ),
		)
	);
}

/**
 * Display name of a lead's language code.
 *
 * @param string $code Language code.
 * @return string
 */
function dns_v4_lead_language( $code ) {
	$langs = dns_v4_languages();
	return isset( $langs[ $code ] ) ? $langs[ $code ]['name'] : $code;
}

/**
 * Email the sales team — each recipient in their own profile language when
 * they have a user account, otherwise in the site's default language.
 *
 * @param int   $id   Lead ID.
 * @param array $data Data.
 */
function dns_v4_notify_lead( $id, $data ) {
	$to = array_filter( array_map( 'trim', explode( ',', (string) dns_v4_opt( 'lead_email_to' ) ) ), 'is_email' );
	if ( ! $to ) {
		return;
	}
	$by_locale = array();
	foreach ( $to as $email ) {
		$user                   = get_user_by( 'email', $email );
		$locale                 = $user ? get_user_locale( $user ) : dns_v4_default_locale();
		$by_locale[ $locale ][] = $email;
	}
	foreach ( $by_locale as $locale => $emails ) {
		$switched = switch_to_locale( $locale );
		dns_v4_send_lead_email( $emails, $id, $data );
		if ( $switched ) {
			restore_previous_locale();
		}
	}
}

/**
 * Build and send the lead alert in the current locale.
 *
 * @param string[] $to   Recipients.
 * @param int      $id   Lead ID.
 * @param array    $data Data.
 */
function dns_v4_send_lead_email( $to, $id, $data ) {
	if ( ! empty( $data['language'] ) ) {
		$data['language'] = dns_v4_lead_language( $data['language'] );
	}
	$rows = '';
	foreach ( dns_v4_lead_fields() as $k => $label ) {
		if ( ! empty( $data[ $k ] ) ) {
			$rows .= '<tr><td style="padding:6px 12px;color:#667;vertical-align:top">' . esc_html( $label ) . '</td><td style="padding:6px 12px;color:#111">' . nl2br( esc_html( $data[ $k ] ) ) . '</td></tr>';
		}
	}
	$subject = sprintf( /* translators: 1: site, 2: lead title */ __( '[%1$s] New lead: %2$s', 'dns-theme-v4' ), get_bloginfo( 'name' ), get_the_title( $id ) );
	$body    = '<div style="font-family:system-ui,sans-serif"><h2 style="margin:0 0 12px">' . esc_html__( 'New website lead', 'dns-theme-v4' ) . '</h2><table style="border-collapse:collapse">' . $rows . '</table><p><a href="' . esc_url( admin_url( 'post.php?post=' . $id . '&action=edit' ) ) . '">' . esc_html__( 'Open in Leads inbox', 'dns-theme-v4' ) . '</a></p></div>';
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( ! empty( $data['email'] ) ) {
		$headers[] = 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>';
	}
	wp_mail( $to, $subject, $body, $headers );
}

/* ---------------------------------------------------------------------------
 * Admin: columns, status, details, export.
 * ------------------------------------------------------------------------ */

/**
 * Status labels.
 *
 * @return array
 */
function dns_v4_lead_statuses() {
	return array(
		'new'       => __( 'New', 'dns-theme-v4' ),
		'contacted' => __( 'Contacted', 'dns-theme-v4' ),
		'quoted'    => __( 'Quoted', 'dns-theme-v4' ),
		'won'       => __( 'Won', 'dns-theme-v4' ),
		'lost'      => __( 'Lost', 'dns-theme-v4' ),
	);
}

add_filter(
	'manage_dns_v4_lead_posts_columns',
	function () {
		return array(
			'cb'       => '<input type="checkbox" />',
			'title'    => __( 'Lead', 'dns-theme-v4' ),
			'status'   => __( 'Status', 'dns-theme-v4' ),
			'contact'  => __( 'Contact', 'dns-theme-v4' ),
			'interest' => __( 'Interest', 'dns-theme-v4' ),
			'source'   => __( 'Form / Campaign', 'dns-theme-v4' ),
			'date'     => __( 'Received', 'dns-theme-v4' ),
		);
	}
);

add_action(
	'manage_dns_v4_lead_posts_custom_column',
	function ( $col, $id ) {
		$m = function ( $k ) use ( $id ) {
			return (string) get_post_meta( $id, '_lead_' . $k, true );
		};
		switch ( $col ) {
			case 'status':
				$s = $m( 'status' ) ? $m( 'status' ) : 'new';
				$l = dns_v4_lead_statuses();
				echo '<span class="dns-v4-status dns-v4-status--' . esc_attr( $s ) . '">' . esc_html( isset( $l[ $s ] ) ? $l[ $s ] : $s ) . '</span>';
				break;
			case 'contact':
				if ( $m( 'phone' ) ) {
					echo '<a href="' . esc_url( dns_v4_tel( $m( 'phone' ) ) ) . '">' . esc_html( $m( 'phone' ) ) . '</a><br>';
				}
				if ( $m( 'email' ) ) {
					echo '<a href="mailto:' . esc_attr( $m( 'email' ) ) . '">' . esc_html( $m( 'email' ) ) . '</a>';
				}
				if ( $m( 'zip' ) ) {
					echo '<br><span style="color:#777">' . esc_html( $m( 'zip' ) ) . '</span>';
				}
				break;
			case 'interest':
				echo esc_html( trim( $m( 'interest' ) . ( $m( 'product' ) ? ' · ' . $m( 'product' ) : '' ), ' ·' ) );
				if ( $m( 'timeline' ) ) {
					echo '<br><span style="color:#777">' . esc_html( $m( 'timeline' ) ) . '</span>';
				}
				break;
			case 'source':
				echo esc_html( ucfirst( $m( 'source' ) ) );
				if ( $m( 'language' ) ) {
					echo ' <span style="color:#777">· ' . esc_html( strtoupper( $m( 'language' ) ) ) . '</span>';
				}
				if ( $m( 'utm' ) ) {
					echo '<br><span style="color:#777">' . esc_html( $m( 'utm' ) ) . '</span>';
				}
				break;
		}
	},
	10,
	2
);

add_action(
	'add_meta_boxes_dns_v4_lead',
	function () {
		add_meta_box(
			'dns_v4_lead_details',
			__( 'Lead details', 'dns-theme-v4' ),
			function ( $post ) {
				wp_nonce_field( 'dns_v4_lead_status', 'dns_v4_lead_nonce' );
				$status = get_post_meta( $post->ID, '_lead_status', true );
				echo '<p><label><strong>' . esc_html__( 'Status', 'dns-theme-v4' ) . '</strong><br><select name="dns_v4_lead_status">';
				foreach ( dns_v4_lead_statuses() as $k => $l ) {
					echo '<option value="' . esc_attr( $k ) . '"' . selected( $status, $k, false ) . '>' . esc_html( $l ) . '</option>';
				}
				echo '</select></label></p><table class="widefat striped"><tbody>';
				foreach ( dns_v4_lead_fields() as $k => $label ) {
					$v = get_post_meta( $post->ID, '_lead_' . $k, true );
					if ( '' === $v ) {
						continue;
					}
					if ( 'email' === $k ) {
						$v = '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
					} elseif ( 'phone' === $k ) {
						$v = '<a href="' . esc_url( dns_v4_tel( $v ) ) . '">' . esc_html( $v ) . '</a>';
					} elseif ( 'language' === $k ) {
						$v = esc_html( dns_v4_lead_language( $v ) );
					} elseif ( 'page' === $k || 'referrer' === $k ) {
						$v = '<a href="' . esc_url( $v ) . '" target="_blank" rel="noopener">' . esc_html( $v ) . '</a>';
					} else {
						$v = nl2br( esc_html( $v ) );
					}
					echo '<tr><th style="width:140px">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $v ) . '</td></tr>';
				}
				echo '</tbody></table>';
			},
			'dns_v4_lead',
			'normal',
			'high'
		);
	}
);

add_action(
	'save_post_dns_v4_lead',
	function ( $id ) {
		if ( ! isset( $_POST['dns_v4_lead_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_lead_nonce'] ), 'dns_v4_lead_status' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$status = isset( $_POST['dns_v4_lead_status'] ) ? sanitize_key( $_POST['dns_v4_lead_status'] ) : 'new';
		if ( isset( dns_v4_lead_statuses()[ $status ] ) ) {
			update_post_meta( $id, '_lead_status', $status );
		}
	}
);

// Status filter + CSV export button above the list.
add_action(
	'restrict_manage_posts',
	function ( $type ) {
		if ( 'dns_v4_lead' !== $type ) {
			return;
		}
		$current = isset( $_GET['lead_status'] ) ? sanitize_key( $_GET['lead_status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="lead_status"><option value="">' . esc_html__( 'All statuses', 'dns-theme-v4' ) . '</option>';
		foreach ( dns_v4_lead_statuses() as $k => $l ) {
			echo '<option value="' . esc_attr( $k ) . '"' . selected( $current, $k, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select>';
		echo '<a class="button" style="margin-left:6px" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dns_v4_export_leads' ), 'dns_v4_export' ) ) . '">' . esc_html__( 'Export CSV', 'dns-theme-v4' ) . '</a>';
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'dns_v4_lead' === $q->get( 'post_type' ) && ! empty( $_GET['lead_status'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$q->set( 'meta_key', '_lead_status' ); // phpcs:ignore WordPress.DB.SlowDBQuery
			$q->set( 'meta_value', sanitize_key( $_GET['lead_status'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery, WordPress.Security.NonceVerification
		}
	}
);

add_action(
	'admin_post_dns_v4_export_leads',
	function () {
		if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'dns_v4_export' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'dns-theme-v4' ) );
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=leads-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out    = fopen( 'php://output', 'w' );
		$fields = dns_v4_lead_fields();
		fputcsv( $out, array_merge( array( __( 'Date', 'dns-theme-v4' ), __( 'Status', 'dns-theme-v4' ) ), array_values( $fields ) ) );
		$ids = get_posts( array( 'post_type' => 'dns_v4_lead', 'posts_per_page' => -1, 'fields' => 'ids' ) );
		foreach ( $ids as $id ) {
			$row = array( get_the_date( 'Y-m-d H:i', $id ), get_post_meta( $id, '_lead_status', true ) );
			foreach ( array_keys( $fields ) as $k ) {
				// Neutralize spreadsheet formula injection.
				$row[] = preg_replace( '/^([=+\-@])/', "'$1", (string) get_post_meta( $id, '_lead_' . $k, true ) );
			}
			fputcsv( $out, $row );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);

// "New" lead count bubble in the admin menu.
add_action(
	'admin_menu',
	function () {
		global $menu;
		$new = get_posts( array( 'post_type' => 'dns_v4_lead', 'posts_per_page' => 99, 'fields' => 'ids', 'meta_key' => '_lead_status', 'meta_value' => 'new', 'no_found_rows' => true ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( ! $new ) {
			return;
		}
		foreach ( (array) $menu as $i => $item ) {
			if ( 'edit.php?post_type=dns_v4_lead' === $item[2] ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . count( $new ) . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	},
	99
);

add_action(
	'admin_head',
	function () {
		echo '<style>.dns-v4-status{display:inline-block;padding:2px 8px;border-radius:99px;font-size:12px;font-weight:600;background:#eef}.dns-v4-status--new{background:#fde8e1;color:#a2381a}.dns-v4-status--contacted{background:#e6f0fb;color:#1d4f8a}.dns-v4-status--quoted{background:#fff4d6;color:#7a5800}.dns-v4-status--won{background:#dff5e6;color:#17663a}.dns-v4-status--lost{background:#eee;color:#666}</style>';
	}
);

// Dashboard widget: lead pulse.
add_action(
	'wp_dashboard_setup',
	function () {
		wp_add_dashboard_widget(
			'dns_v4_leads_widget',
			__( 'Website leads', 'dns-theme-v4' ),
			function () {
				$count = function ( $days ) {
					$q = new WP_Query( array( 'post_type' => 'dns_v4_lead', 'posts_per_page' => 1, 'fields' => 'ids', 'date_query' => array( array( 'after' => $days . ' days ago' ) ) ) );
					return (int) $q->found_posts;
				};
				echo '<p style="display:flex;gap:24px;font-size:14px"><span><strong style="font-size:24px;display:block">' . esc_html( $count( 7 ) ) . '</strong>' . esc_html__( 'last 7 days', 'dns-theme-v4' ) . '</span><span><strong style="font-size:24px;display:block">' . esc_html( $count( 30 ) ) . '</strong>' . esc_html__( 'last 30 days', 'dns-theme-v4' ) . '</span></p>';
				$recent = get_posts( array( 'post_type' => 'dns_v4_lead', 'posts_per_page' => 5 ) );
				if ( $recent ) {
					echo '<ul>';
					foreach ( $recent as $p ) {
						echo '<li><a href="' . esc_url( get_edit_post_link( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a> <span style="color:#888">' . esc_html( sprintf( /* translators: %s: time span, e.g. "2 hours" */ __( '%s ago', 'dns-theme-v4' ), human_time_diff( get_post_time( 'U', true, $p ) ) ) ) . '</span></li>';
					}
					echo '</ul>';
				}
				echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'edit.php?post_type=dns_v4_lead' ) ) . '">' . esc_html__( 'Open Leads inbox', 'dns-theme-v4' ) . '</a></p>';
			}
		);
	}
);

// ── Admin: "what are Leads?" note on the Leads list ─────────────────────────

/**
 * Where leads came from in the last 90 days, grouped by form, busiest first.
 *
 * @return array label => count (at most 3).
 */
function dns_v4_lead_source_counts() {
	global $wpdb;
	$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT m.meta_value AS source, COUNT(*) AS n FROM {$wpdb->postmeta} m
			INNER JOIN {$wpdb->posts} p ON p.ID = m.post_id
			WHERE p.post_type = 'dns_v4_lead' AND m.meta_key = '_lead_source' AND p.post_date_gmt >= %s
			GROUP BY m.meta_value",
			gmdate( 'Y-m-d H:i:s', time() - 90 * DAY_IN_SECONDS )
		)
	);
	$out = array();
	foreach ( (array) $rows as $row ) {
		$source = (string) $row->source;
		if ( 0 === strpos( $source, 'gravity-form-' ) ) {
			$form  = class_exists( 'GFAPI' ) ? GFAPI::get_form( (int) substr( $source, 13 ) ) : null;
			$label = $form ? $form['title'] : __( 'Gravity Forms', 'dns-theme-v4' );
		} else {
			$form  = dns_v4_dashboard_form( $source );
			$label = $form['title'];
		}
		$out[ $label ] = ( isset( $out[ $label ] ) ? $out[ $label ] : 0 ) + (int) $row->n;
	}
	arsort( $out );
	return array_slice( $out, 0, 3, true );
}

// At the top of Leads → All Leads: what a lead is and what happens to it,
// using this site's real settings.
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-dns_v4_lead' !== $screen->id ) {
			return;
		}
		$settings = '<a href="' . esc_url( function_exists( 'dns_v4_lead_settings_url' ) ? dns_v4_lead_settings_url() : admin_url( 'edit.php?post_type=dns_v4_lead&page=dns-v4-lead-settings' ) ) . '">' . esc_html__( 'change', 'dns-theme-v4' ) . '</a>';
		$to       = array_filter( array_map( 'trim', explode( ',', (string) dns_v4_opt( 'lead_email_to' ) ) ), 'is_email' );
		// Gravity Forms entries land here only when the theme draws the forms (inc/gravity-forms.php).
		$gf = class_exists( 'GFAPI' ) && dns_v4_opt( 'gf_native' );

		$items   = array();
		$items[] = esc_html__( 'Saved here. Set its status as you follow up: New, Contacted, Quoted, Won or Lost.', 'dns-theme-v4' );
		$items[] = $to
			/* translators: %s: email addresses */
			? sprintf( esc_html__( 'Emailed to %s', 'dns-theme-v4' ), '<strong>' . esc_html( implode( ', ', $to ) ) . '</strong>' ) . ' (' . $settings . ')'
			: '<strong style="color:#b32d2e">' . esc_html__( 'Not emailed to anyone yet.', 'dns-theme-v4' ) . '</strong> ' . sprintf( /* translators: %s: link */ esc_html__( 'Add an address (%s).', 'dns-theme-v4' ), $settings );
		if ( $gf ) {
			$items[ count( $items ) - 1 ] .= ' ' . esc_html__( '(Gravity Forms sends its own emails.)', 'dns-theme-v4' );
		}
		if ( wp_http_validate_url( (string) dns_v4_opt( 'lead_webhook' ) ) ) {
			$items[] = esc_html__( 'Sent to your CRM.', 'dns-theme-v4' );
		}
		if ( dns_v4_dashboard_active() ) {
			$items[] = esc_html__( 'Copied to the DesignStudio Lead Dashboard.', 'dns-theme-v4' );
		}

		$sources = dns_v4_lead_source_counts();
		echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'Leads are the requests people send through your website’s forms', 'dns-theme-v4' ) . '</strong> ' . ( $gf ? esc_html__( '(quote requests, the Hot Tub Finder quiz, special-offer signups and Gravity Forms). Each new lead is:', 'dns-theme-v4' ) : esc_html__( '(quote requests, the Hot Tub Finder quiz and special-offer signups). Each new lead is:', 'dns-theme-v4' ) ) . '</p><ul style="list-style:disc;margin:0 0 8px 20px">';
		foreach ( $items as $item ) {
			echo '<li>' . $item . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above.
		}
		echo '</ul>';
		if ( $sources ) {
			$parts = array();
			foreach ( $sources as $label => $count ) {
				$parts[] = esc_html( $label ) . ' (' . (int) $count . ')';
			}
			echo '<p>' . esc_html__( 'Last 90 days, most came from:', 'dns-theme-v4' ) . ' ' . implode( ', ', $parts ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
	}
);
