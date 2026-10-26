<?php
/**
 * Classic editor instead of Gutenberg — built into the theme, no plugin needed.
 *
 * - Every post type (posts, pages, products, FAQs) and the Widgets screen use
 *   the classic editor.
 * - The visual editor shows content in the theme's fonts and colors
 *   (assets/css/editor-style.css + the active palette as CSS variables).
 * - The front end stops loading the block stylesheets on pages that don't
 *   contain blocks. Content that was already built with blocks keeps
 *   rendering and keeps its styles.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

// ── Turn the block editor off ─────────────────────────────────────────────────

add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
add_filter( 'use_block_editor_for_post', '__return_false', 100 );
add_filter( 'use_widgets_block_editor', '__return_false', 100 );
// The Gutenberg plugin, if it is ever installed, honours these.
add_filter( 'gutenberg_can_edit_post_type', '__return_false', 100 );
add_filter( 'gutenberg_can_edit_post', '__return_false', 100 );
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false', 100 );

add_action(
	'after_setup_theme',
	function () {
		remove_theme_support( 'core-block-patterns' );
	},
	20
);

// Open the Visual tab by default (editors can still switch to Code).
add_filter(
	'wp_default_editor',
	function () {
		return 'tinymce';
	}
);

// ── Front end: no block CSS where there are no blocks ─────────────────────────

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_singular() && has_blocks( get_post() ) ) {
			return;
		}
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
	},
	100
);

// ── The visual editor looks like the site ─────────────────────────────────────

add_action(
	'after_setup_theme',
	function () {
		$fonts = dns_v4_fonts();
		add_editor_style(
			array(
				'https://fonts.googleapis.com/css2?' . $fonts['google'] . '&display=swap',
				'assets/css/editor-style.css',
			)
		);
	},
	20
);

/**
 * The active palette, fonts and corner style as CSS variables inside the
 * editor, so editor-style.css can use the same tokens as the site.
 *
 * @param array $settings TinyMCE settings.
 * @return array
 */
add_filter(
	'tiny_mce_before_init',
	function ( $settings ) {
		// Single quotes only: WordPress prints this value inside a double-quoted JavaScript string.
		$vars                      = str_replace( '"', "'", dns_v4_css_variables() );
		$settings['content_style'] = ( isset( $settings['content_style'] ) ? $settings['content_style'] . ' ' : '' ) . $vars;
		// Headings, lists and the usual formatting; no font-size/color pickers that would fight the design.
		$settings['block_formats'] = 'Paragraph=p;Heading 2=h2;Heading 3=h3;Heading 4=h4;Preformatted=pre';
		return $settings;
	}
);
