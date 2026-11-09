<?php
/**
 * Theme setup.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'dns-theme-v4', DNS_V4_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 600, 'single_image_width' => 1200 ) );

		add_image_size( 'dns-v4-card', 720, 540, true );
		add_image_size( 'dns-v4-wide', 1600, 900, true );

		register_nav_menus(
			array(
				'primary'           => __( 'Primary', 'dns-theme-v4' ),
				'top-bar-left'      => __( 'Top bar — left', 'dns-theme-v4' ),
				'top-bar-right'     => __( 'Top bar — right', 'dns-theme-v4' ),
				'footer-quicklinks' => __( 'Footer — Quick links', 'dns-theme-v4' ),
				'footer-shop'       => __( 'Footer — Shop', 'dns-theme-v4' ),
				'footer-legal'      => __( 'Footer — Legal links', 'dns-theme-v4' ),
			)
		);
	}
);

add_action(
	'widgets_init',
	function () {
		register_sidebar(
			array(
				'name'          => __( 'Blog sidebar', 'dns-theme-v4' ),
				'id'            => 'sidebar-blog',
				'before_widget' => '<section id="%1$s" class="widget mb-8 %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="mb-3 font-display text-lg text-ink">',
				'after_title'   => '</h3>',
			)
		);
	}
);

// Content width.
add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 1280;
	},
	0
);

// Body classes reflecting layout choices.
add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'header-' . sanitize_html_class( dns_v4_opt( 'header_layout' ) );
		$classes[] = 'radius-' . sanitize_html_class( dns_v4_opt( 'radius' ) );
		$classes[] = 'cards-' . sanitize_html_class( dns_v4_opt( 'card_style' ) );
		if ( dns_v4_header_is_overlay() ) {
			$classes[] = 'has-overlay-header';
		}
		if ( dns_v4_opt( 'sticky_mobile_bar' ) ) {
			$classes[] = 'has-mobile-bar';
		}
		return $classes;
	}
);

// Cleaner excerpts.
add_filter(
	'excerpt_length',
	function () {
		return 22;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

// Remove emoji scripts (performance).
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// ── Update emails ───────────────────────────────────────────────────────────

// Dealers don't need an email every time WordPress, a plugin or a theme updates
// itself; DesignStudio looks after updates. Only WordPress's "critical" email
// still goes out: it means a core update failed and the site may be down.
add_filter( 'auto_plugin_update_send_email', '__return_false' );
add_filter( 'auto_theme_update_send_email', '__return_false' );
add_filter( 'send_core_update_notification_email', '__return_false' );
add_filter( 'automatic_updates_send_debug_email', '__return_false' );
add_filter(
	'auto_core_update_send_email',
	function ( $send, $type ) {
		return 'critical' === $type ? $send : false;
	},
	10,
	2
);

// WP Activity Log's weekly summary email.
add_filter( 'wsal_disable_weekly_report', '__return_true' );

// FAQs were removed from the theme: refresh the saved permalink rules once so
// the old /faqs/ addresses stop matching. FAQ posts stay in the database.
add_action(
	'init',
	function () {
		if ( get_option( 'dns_v4_faq_removed' ) ) {
			return;
		}
		update_option( 'dns_v4_faq_removed', 1, false );
		flush_rewrite_rules( false );
	},
	99
);
