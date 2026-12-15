<?php
/**
 * Page layouts: one default page with optional parts instead of many page
 * templates, plus a code template for hand-built pages.
 *
 * - Default page (page.php): one Layout at a time — Standard (title band and
 *   text), Lead page (a lead form beside the text; the old Interest page) or
 *   Two columns (the old Two Columns page) — plus the Hot Tub Finder quiz and
 *   Campaign mode (logo + phone header, no menu, short footer — the old
 *   Campaign Landing page). Fields: "Page layout & extras" (inc/meta-boxes.php).
 * - Custom HTML (code) (page-templates/full-width.php, the old Full Width
 *   file name): the page is the code pasted in its box, with or without the
 *   site header and footer.
 *
 * Pages that used the removed templates (Two Columns, Interest, Campaign
 * Landing, Contact & Showrooms, Hot Tub Finder) are moved to the default page
 * once, with their content and the matching options turned on; until then
 * they are shown the same way.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_CODE_TEMPLATE', 'page-templates/full-width.php' );

/**
 * Removed page templates and what each becomes on the default page.
 *
 * @return array template => array( layout, quiz, campaign ).
 */
function dns_v4_retired_templates() {
	return array(
		'page-templates/two-column.php'       => array( 'columns', false, false ),
		'page-templates/split-media-form.php' => array( 'form', false, false ),
		'page-templates/landing.php'          => array( 'form', false, true ),
		'page-templates/contact.php'          => array( 'form', false, false ),
		'page-templates/hot-tub-finder.php'   => array( 'standard', true, false ),
	);
}

/**
 * Which field group a page uses: its template, or '' (the default page) when
 * it has none or its template was removed.
 *
 * @param int $post_id Page.
 * @return string
 */
function dns_v4_page_template_key( $post_id ) {
	$template = (string) get_page_template_slug( $post_id );
	if ( '' === $template || 'default' === $template || isset( dns_v4_retired_templates()[ $template ] ) ) {
		return '';
	}
	return $template;
}

/**
 * The default page's options, with pages still on a removed template read
 * the way they used to look.
 *
 * @param int $post_id Page.
 * @return array { layout: 'standard'|'form'|'columns', quiz: bool, campaign: bool }
 */
function dns_v4_page_options( $post_id ) {
	$old     = (string) get_page_template_slug( $post_id );
	$retired = dns_v4_retired_templates();
	$layout  = (string) get_post_meta( $post_id, '_dns_v4_page_layout', true );
	// One layout at a time. Pages saved before the choice existed: their columns decide.
	if ( '' === $layout && '0' !== (string) get_post_meta( $post_id, '_dns_v4_page_cols', true ) && dns_v4_page_has_columns( $post_id ) ) {
		$layout = 'columns';
	}
	$opts    = array(
		'layout'   => in_array( $layout, array( 'form', 'columns' ), true ) ? $layout : 'standard',
		'quiz'     => '1' === (string) get_post_meta( $post_id, '_dns_v4_page_quiz', true ),
		'campaign' => '1' === (string) get_post_meta( $post_id, '_dns_v4_page_bare', true ),
	);
	if ( isset( $retired[ $old ] ) ) {
		$opts['layout']   = '' === $layout ? $retired[ $old ][0] : $opts['layout'];
		$opts['quiz']     = $opts['quiz'] || $retired[ $old ][1];
		$opts['campaign'] = $opts['campaign'] || $retired[ $old ][2];
	}
	return $opts;
}

/**
 * Is this page in Campaign mode (no menu)? Used by header.php / footer.php.
 *
 * @return bool
 */
function dns_v4_is_campaign_page() {
	if ( ! is_page() || is_front_page() ) {
		return false;
	}
	$opts = dns_v4_page_options( get_queried_object_id() );
	return $opts['campaign'];
}

/**
 * Does a page have anything in its two columns?
 *
 * @param int $post_id Page.
 * @return bool
 */
function dns_v4_page_has_columns( $post_id ) {
	foreach ( array( '1_heading', '1_text', '1_image', '2_heading', '2_text', '2_image' ) as $k ) {
		if ( '' !== trim( (string) get_post_meta( $post_id, '_dsn_two_col_' . $k, true ) ) ) {
			return true;
		}
	}
	return false;
}

// ── Move pages off the removed templates (once) ───────────────────────────────

/**
 * Put every page that used a removed template on the default page, turning on
 * the options that reproduce it. Campaign Landing fields move into the lead
 * form fields when those are empty. Nothing is deleted.
 */
function dns_v4_page_layouts_migrate() {
	if ( get_option( 'dns_v4_templates_merged' ) ) {
		return;
	}
	update_option( 'dns_v4_templates_merged', DNS_V4_VERSION, false );
	$retired = dns_v4_retired_templates();
	$ids     = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'any',
			'numberposts'      => -1,
			'fields'           => 'ids',
			'suppress_filters' => true,
			'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_wp_page_template',
					'value'   => array_keys( $retired ),
					'compare' => 'IN',
				),
			),
		)
	);
	foreach ( $ids as $id ) {
		$old = (string) get_post_meta( $id, '_wp_page_template', true );
		// The homepage has its own design (front-page.php) whatever its template said.
		if ( (int) get_option( 'page_on_front' ) === (int) $id ) {
			update_post_meta( $id, '_wp_page_template', 'default' );
			continue;
		}
		list( $layout, $quiz, $campaign ) = $retired[ $old ];
		if ( 'form' === $layout ) {
			update_post_meta( $id, '_dns_v4_page_layout', 'form' );
		}
		if ( $quiz ) {
			update_post_meta( $id, '_dns_v4_page_quiz', '1' );
		}
		if ( $campaign ) {
			update_post_meta( $id, '_dns_v4_page_bare', '1' );
			$copy = array(
				'_dns_v4_landing_image' => '_dsn_split_image',
				'_dns_v4_landing_form'  => '_dsn_split_right_shortcode',
			);
			foreach ( $copy as $from => $to ) {
				$value = get_post_meta( $id, $from, true );
				if ( '' !== (string) $value && '' === (string) get_post_meta( $id, $to, true ) ) {
					update_post_meta( $id, $to, $value );
				}
			}
			// The landing subtitle and bullets become the intro text.
			if ( '' === trim( (string) get_post_meta( $id, '_dsn_split_left_text', true ) ) ) {
				$intro   = trim( (string) get_post_meta( $id, '_dns_v4_landing_subtitle', true ) );
				$bullets = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $id, '_dns_v4_landing_bullets', true ) ) ) );
				$html    = ( '' !== $intro ? '<p>' . esc_html( $intro ) . '</p>' : '' ) . ( $bullets ? '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $bullets ) ) . '</li></ul>' : '' );
				if ( '' !== $html ) {
					update_post_meta( $id, '_dsn_split_left_text', $html );
				}
			}
		}
		update_post_meta( $id, '_wp_page_template', 'default' );
	}
}
add_action( 'admin_init', 'dns_v4_page_layouts_migrate' );

// Pages that already show two columns get Layout: Two columns (once), so the
// Layout choice matches what's on the page. A lead page keeps its lead layout.
add_action(
	'admin_init',
	function () {
		if ( get_option( 'dns_v4_page_layout_set' ) ) {
			return;
		}
		update_option( 'dns_v4_page_layout_set', 1, false );
		$ids = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'any',
				'numberposts'      => -1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		foreach ( $ids as $id ) {
			if ( '' === (string) get_post_meta( $id, '_dns_v4_page_layout', true ) && 'columns' === dns_v4_page_options( $id )['layout'] ) {
				update_post_meta( $id, '_dns_v4_page_layout', 'columns' );
			}
		}
	}
);

// ── Template dropdown: one-per-site templates once used ──────────────────────

/**
 * Templates a site needs only one page of. Once a page (in this language)
 * uses one, it leaves the Template dropdown on every other page; the page
 * that uses it still sees it, and it comes back if that page is deleted.
 *
 * @return string[]
 */
function dns_v4_single_use_templates() {
	return array(
		'page-templates/faqs.php',
		'page-templates/portfolio-share.php',
		'page-templates/blog-landing.php',
		'page-templates/wishlist.php',
		'page-templates/about.php',
	);
}

add_filter(
	'theme_page_templates',
	function ( $templates, $theme, $post ) {
		// The Template dropdown on the edit screen asks without a post (page_template_dropdown()):
		// use the page being edited, or its own template would drop out of the list and
		// saving the page would turn it into the default page.
		// The Pages list builds one Quick Edit dropdown for every page: keep all templates in it so each
		// page's own template shows. Saving still checks the page.
		if ( ! $post && is_admin() && isset( $GLOBALS['pagenow'] ) && 'edit.php' === $GLOBALS['pagenow'] ) {
			return $templates;
		}
		if ( ! $post ) {
			$edited = isset( $GLOBALS['post'] ) ? get_post( $GLOBALS['post'] ) : null;
			if ( ! $edited && is_admin() && isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$edited = get_post( absint( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			}
			if ( ! $edited && is_admin() && isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				$edited = get_post( absint( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			}
			$post = ( $edited && 'page' === $edited->post_type ) ? $edited : null;
		}
		$current = $post ? (int) $post->ID : 0;
		foreach ( dns_v4_single_use_templates() as $template ) {
			if ( ! isset( $templates[ $template ] ) ) {
				continue;
			}
			// A page that already uses the template always keeps it.
			if ( $post && get_page_template_slug( $post ) === $template ) {
				continue;
			}
			// suppress_filters off: with WPML only pages in the language being edited count,
			// so each translation can still pick the template.
			$used = get_posts(
				array(
					'post_type'        => 'page',
					'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
					'numberposts'      => 1,
					'fields'           => 'ids',
					'post__not_in'     => $current ? array( $current ) : array(),
					'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'       => $template, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'suppress_filters' => false,
				)
			);
			if ( $used ) {
				unset( $templates[ $template ] );
			}
		}
		return $templates;
	},
	10,
	3
);

// ── Custom HTML (code) pages ───────────────────────────────────────────────────

/**
 * Is this a Custom HTML (code) page with code in it?
 *
 * @return bool
 */
function dns_v4_is_code_page() {
	return is_page_template( DNS_V4_CODE_TEMPLATE ) && '' !== trim( (string) get_post_meta( get_queried_object_id(), '_dns_v4_page_code', true ) );
}

// The page list in wp-admin says which pages are code pages.
add_filter(
	'display_post_states',
	function ( $states, $post ) {
		if ( 'page' === $post->post_type && DNS_V4_CODE_TEMPLATE === get_page_template_slug( $post ) ) {
			$states['dns_v4_code'] = __( 'Custom HTML', 'dns-theme-v4' );
		}
		return $states;
	},
	10,
	2
);

// The code editor (CodeMirror) on the page screen.
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'page' !== get_post_type() ) {
			return;
		}
		wp_add_inline_style( 'wp-admin', '.dns-v4-meta__section{border-top:1px solid #dcdcde;padding:10px 0}.dns-v4-meta__section>summary{cursor:pointer;font-size:14px;padding:4px 0}.dns-v4-meta__section[open]>summary{margin-bottom:8px}.dns-v4-meta__row--code .CodeMirror{height:560px;border:1px solid #dcdcde}.dns-v4-tpl-off{display:none}.dns-v4-meta__radios{border:0;margin:8px 0;padding:0}.dns-v4-meta__radios legend{margin-bottom:6px}.dns-v4-meta__radios label{display:block;margin:6px 0}.dns-v4-meta [hidden]{display:none!important}' );
	}
);
