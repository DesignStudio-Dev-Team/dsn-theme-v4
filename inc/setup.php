<?php
/**
 * Theme setup.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'lumina', LUMINA_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 600, 'single_image_width' => 1200 ) );

		add_image_size( 'lumina-card', 720, 540, true );
		add_image_size( 'lumina-wide', 1600, 900, true );

		register_nav_menus(
			array(
				'primary'           => __( 'Primary', 'lumina' ),
				'top-bar-right'     => __( 'Top bar', 'lumina' ),
				'footer-quicklinks' => __( 'Footer — Quick links', 'lumina' ),
				'footer-shop'       => __( 'Footer — Shop', 'lumina' ),
			)
		);
	}
);

add_action(
	'widgets_init',
	function () {
		register_sidebar(
			array(
				'name'          => __( 'Blog sidebar', 'lumina' ),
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
		$classes[] = 'header-' . sanitize_html_class( lumina_opt( 'header_layout' ) );
		$classes[] = 'radius-' . sanitize_html_class( lumina_opt( 'radius' ) );
		$classes[] = 'cards-' . sanitize_html_class( lumina_opt( 'card_style' ) );
		if ( lumina_header_is_overlay() ) {
			$classes[] = 'has-overlay-header';
		}
		if ( lumina_opt( 'sticky_mobile_bar' ) ) {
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
