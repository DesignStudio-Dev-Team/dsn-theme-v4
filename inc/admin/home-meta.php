<?php
/**
 * Homepage content box — shown only on the edit screen of the page set as
 * the site's homepage (Settings → Reading). Holds everything about the
 * homepage: the hero layout, section order, hero, Hot Tub Finder text, trust
 * bar, why-us, offer, testimonials and final call to action; saved as
 * `_dns_v4_home` meta on that page and read through dns_v4_opt() (see
 * dns_v4_home_meta()). Values not saved here yet fall back to the old
 * DesignStudio v4 Options values, so existing sites keep their choices.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field groups for the box (first key of each group => heading).
 *
 * @return array
 */
function dns_v4_home_field_groups() {
	return array(
		'home_order'    => __( 'Sections — order & visibility', 'dns-theme-v4' ),
		'hero_layout'   => __( 'Hero', 'dns-theme-v4' ),
		'quiz_title'    => __( 'Hot Tub Finder', 'dns-theme-v4' ),
		'trust_items'   => __( 'Trust bar', 'dns-theme-v4' ),
		'why_title'     => __( 'Why buy from us', 'dns-theme-v4' ),
		'offer_eyebrow' => __( 'Limited-time offer', 'dns-theme-v4' ),
		'testimonials'  => __( 'Testimonials', 'dns-theme-v4' ),
		'cta_title'     => __( 'Final call to action', 'dns-theme-v4' ),
	);
}

add_action(
	'add_meta_boxes_page',
	function ( $post ) {
		if ( ! dns_v4_is_home_page( $post->ID ) ) {
			return;
		}
		add_meta_box( 'dns_v4_home', __( 'Homepage content', 'dns-theme-v4' ), 'dns_v4_render_home_meta_box', 'page', 'normal', 'high' );
	}
);

/**
 * Render the box.
 */
function dns_v4_render_home_meta_box() {
	wp_nonce_field( 'dns_v4_home_meta', 'dns_v4_home_nonce' );
	$groups = dns_v4_home_field_groups();
	$open   = false;
	$first  = true;
	echo '<div class="dns-v4-home-meta">';
	echo '<p class="description">' . esc_html__( 'Everything on the homepage is edited here. Colors and fonts are under DesignStudio v4 Options → Design.', 'dns-theme-v4' ) . '</p>';
	foreach ( dns_v4_home_fields() as $key => $f ) {
		if ( isset( $groups[ $key ] ) ) {
			if ( $open ) {
				echo '</div></details>';
			}
			echo '<details class="dns-v4-home-group"' . ( $first ? ' open' : '' ) . '><summary>' . esc_html( $groups[ $key ] ) . '</summary><div class="dns-v4-home-group__body">';
			$open  = true;
			$first = false;
		}
		dns_v4_render_option_field( $key, $f, 'dns_v4_home' );
	}
	if ( $open ) {
		echo '</div></details>';
	}
	echo '</div>';
}

add_action(
	'save_post_page',
	function ( $post_id ) {
		if ( ! dns_v4_is_home_page( $post_id ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['dns_v4_home_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_home_nonce'] ), 'dns_v4_home_meta' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in = isset( $_POST['dns_v4_home'] ) ? wp_unslash( $_POST['dns_v4_home'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
		update_post_meta( $post_id, '_dns_v4_home', dns_v4_sanitize_fields( $in, dns_v4_home_fields() ) );
		dns_v4_delete_lang_transient( 'dns_v4_auto_nav' ); // The mega menu feature card uses the hero image.
	}
);

// Shared field styles + media/section-order scripts on the homepage's edit screen.
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! $post_id || ! dns_v4_is_home_page( $post_id ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'dns-v4-admin-options', DNS_V4_URI . '/assets/css/admin-options.css', array(), (string) filemtime( DNS_V4_DIR . '/assets/css/admin-options.css' ) );
		wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
		wp_add_inline_style(
			'dns-v4-admin-options',
			'.dns-v4-home-meta .dns-v4-field{grid-template-columns:200px 1fr;padding:14px 0}'
			. '.dns-v4-home-group{border:1px solid #dcdcde;border-radius:8px;margin:12px 0;background:#fff}'
			. '.dns-v4-home-group>summary{cursor:pointer;padding:12px 16px;font-weight:600;font-size:14px}'
			. '.dns-v4-home-group[open]>summary{border-bottom:1px solid #f0f0f1}'
			. '.dns-v4-home-group__body{padding:0 16px}'
			. '@media(max-width:900px){.dns-v4-home-meta .dns-v4-field{grid-template-columns:1fr}}'
		);
	}
);
