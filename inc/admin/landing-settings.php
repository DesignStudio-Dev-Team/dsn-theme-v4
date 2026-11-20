<?php
/**
 * Content-type settings on the page that is its landing page.
 *
 * The Blog landing page (and the page set as the posts page) shows the blog's
 * settings (layout, show the author), and the FAQs page shows the FAQ landing
 * layout, in their own box, so they can be changed where the page is edited.
 * They are the same site settings as Posts → Blog settings and FAQs →
 * Settings: saving the page saves them there too, and only for users who may
 * edit theme options.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Which landing pages carry which group of settings.
 *
 * @return array Page template ('' is not used) => options group in dns_v4_options_schema().
 */
function dns_v4_landing_groups() {
	return array(
		'page-templates/blog-landing.php' => 'blog_settings',
		'page-templates/faqs.php'         => 'faq_settings',
	);
}

/**
 * The settings group a page shows, if any.
 *
 * @param int $post_id Page ID.
 * @return string Group key or ''.
 */
function dns_v4_landing_group_for( $post_id ) {
	$map      = dns_v4_landing_groups();
	$template = dns_v4_page_template_key( $post_id );
	if ( isset( $map[ $template ] ) ) {
		return $map[ $template ];
	}
	return ( (int) get_option( 'page_for_posts' ) === (int) $post_id && $post_id ) ? 'blog_settings' : '';
}

/**
 * Print the save nonce once per screen, however many landing boxes there are.
 */
function dns_v4_landing_nonce() {
	static $printed = false;
	if ( ! $printed ) {
		wp_nonce_field( 'dns_v4_landing', 'dns_v4_landing_nonce' );
		$printed = true;
	}
}

add_action(
	'add_meta_boxes_page',
	function ( $post ) {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		$schema = dns_v4_options_schema();
		$is_posts_page = (int) get_option( 'page_for_posts' ) === (int) $post->ID && $post->ID;
		foreach ( dns_v4_landing_groups() as $template => $group ) {
			if ( ! isset( $schema[ $group ] ) || ! dns_v4_setting_available( $schema[ $group ] ) ) {
				continue; // The content type is switched off: nothing to set here.
			}
			// The posts page uses no template, so its box is always on.
			$toggle = ! ( 'blog_settings' === $group && $is_posts_page );
			$box_id = 'dns_v4_landing_' . $group;
			add_meta_box(
				$box_id,
				$schema[ $group ]['title'],
				function () use ( $schema, $group, $template, $toggle ) {
					dns_v4_landing_nonce();
					echo '<div class="dns-v4-meta dns-v4-meta--site"' . ( $toggle ? ' data-template-box="' . esc_attr( $template ) . '"' : '' ) . '>';
					echo '<input type="hidden" name="dns_v4_landing_group[]" value="' . esc_attr( $group ) . '">';
					echo '<p class="description">' . esc_html( 'blog_settings' === $group ? __( 'These settings apply to the whole blog, not just this page. They are the same as Posts → Blog settings.', 'dns-theme-v4' ) : __( 'These settings apply to the whole site, not just this page. They are the same as FAQs → Settings.', 'dns-theme-v4' ) ) . '</p>';
					foreach ( $schema[ $group ]['fields'] as $key => $f ) {
						dns_v4_render_option_field( $key, $f );
					}
					echo '</div>';
				},
				'page',
				'normal',
				'high'
			);
			if ( $toggle && dns_v4_page_template_key( $post->ID ) !== $template ) {
				add_filter(
					'postbox_classes_page_' . $box_id,
					function ( $classes ) {
						$classes[] = 'dns-v4-tpl-off';
						return $classes;
					}
				);
			}
		}
	}
);

add_action(
	'save_post_page',
	function ( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! isset( $_POST['dns_v4_landing_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_landing_nonce'] ), 'dns_v4_landing' ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$group  = dns_v4_landing_group_for( $post_id );
		$posted = isset( $_POST['dns_v4_landing_group'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['dns_v4_landing_group'] ) ) : array();
		$schema = dns_v4_options_schema();
		if ( '' === $group || ! in_array( $group, $posted, true ) || ! isset( $schema[ $group ] ) || ! dns_v4_setting_available( $schema[ $group ] ) ) {
			return;
		}
		$in  = isset( $_POST['dns_v4_options'] ) ? wp_unslash( $_POST['dns_v4_options'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned per field below.
		$old = get_option( 'dns_v4_options', array() );
		update_option( 'dns_v4_options', array_merge( is_array( $old ) ? $old : array(), dns_v4_sanitize_fields( $in, $schema[ $group ]['fields'] ) ) );
		dns_v4_delete_lang_transient( 'dns_v4_auto_nav' );
	}
);

// The option field styles (cards, switches) on the page's edit screen.
add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		wp_enqueue_style( 'dns-v4-admin-options', DNS_V4_URI . '/assets/css/admin-options.css', array(), (string) filemtime( DNS_V4_DIR . '/assets/css/admin-options.css' ) );
		wp_add_inline_style( 'dns-v4-admin-options', '.dns-v4-meta--site .dns-v4-field{grid-template-columns:200px 1fr;padding:14px 0}' );
	}
);

// WordPress remembers which boxes a user has hidden. It also counts boxes the
// theme hides itself (a template's box while another template is chosen), so
// a box could stay hidden after its template was picked. The theme's own boxes
// are never kept hidden by that list; the Template dropdown decides.
add_filter(
	'hidden_meta_boxes',
	function ( $hidden ) {
		return array_values(
			array_filter(
				(array) $hidden,
				function ( $id ) {
					return 0 !== strpos( (string) $id, 'dns_v4_tpl_' ) && 0 !== strpos( (string) $id, 'dns_v4_landing_' ) && 'dns_v4_home' !== $id;
				}
			)
		);
	}
);
