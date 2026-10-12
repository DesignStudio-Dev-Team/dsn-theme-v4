<?php
/**
 * Styles, scripts and design tokens.
 *
 * The theme ships a single compiled Tailwind stylesheet and a single vanilla
 * JavaScript file. No theme code depends on jQuery; WooCommerce's jQuery
 * scripts are only allowed on the pages that genuinely need them (classic
 * cart, checkout and account).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is this a page where WooCommerce's own (jQuery) scripts must run?
 *
 * @return bool
 */
function lumina_needs_wc_scripts() {
	if ( ! function_exists( 'is_cart' ) ) {
		return false;
	}
	return is_cart() || is_checkout() || is_account_page();
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$fonts = lumina_fonts();
		wp_enqueue_style( 'lumina-fonts', 'https://fonts.googleapis.com/css2?' . $fonts['google'] . '&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion

		$css = LUMINA_DIR . '/assets/css/app.css';
		wp_enqueue_style( 'lumina', LUMINA_URI . '/assets/css/app.css', array(), file_exists( $css ) ? (string) filemtime( $css ) : LUMINA_VERSION );
		wp_add_inline_style( 'lumina', lumina_css_variables() );

		$js = LUMINA_DIR . '/assets/js/app.js';
		wp_enqueue_script( 'lumina', LUMINA_URI . '/assets/js/app.js', array(), file_exists( $js ) ? (string) filemtime( $js ) : LUMINA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_add_inline_script( 'lumina', 'window.Lumina=' . wp_json_encode( lumina_js_config() ) . ';', 'before' );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

// Keep WooCommerce's jQuery-based scripts & legacy styles off every page that doesn't need them.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! class_exists( 'WooCommerce' ) || lumina_needs_wc_scripts() ) {
			return;
		}
		foreach ( array( 'woocommerce', 'wc-cart-fragments', 'wc-add-to-cart', 'wc-single-product', 'wc-add-to-cart-variation', 'jquery-blockui', 'js-cookie', 'wc-jquery-blockui', 'wc-js-cookie', 'flexslider', 'wc-flexslider', 'photoswipe', 'photoswipe-ui-default', 'wc-photoswipe', 'wc-photoswipe-ui-default', 'zoom', 'wc-zoom', 'selectWoo', 'wc-country-select', 'wc-address-i18n' ) as $handle ) {
			wp_dequeue_script( $handle );
		}
		foreach ( array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'photoswipe', 'photoswipe-default-skin' ) as $handle ) {
			wp_dequeue_style( $handle );
		}
	},
	100
);

/**
 * :root custom properties for the chosen palette / fonts / radius.
 *
 * @return string
 */
function lumina_css_variables() {
	$p     = lumina_palette();
	$f     = lumina_fonts();
	$rgb   = function ( $hex ) {
		return implode( ' ', lumina_hex_to_rgb( $hex ) );
	};
	$radii = array(
		'soft'  => array( '14px', '10px' ),
		'round' => array( '22px', '999px' ),
		'sharp' => array( '2px', '2px' ),
	);
	$r     = isset( $radii[ lumina_opt( 'radius' ) ] ) ? $radii[ lumina_opt( 'radius' ) ] : $radii['soft'];

	$modes = '';
	foreach ( lumina_mode_tokens() as $mode => $tokens ) {
		$decl = '';
		foreach ( $tokens as $k => $v ) {
			$decl .= '--c-' . $k . ':' . implode( ' ', $v ) . ';';
		}
		$modes .= ( 'dark' === $mode ? 'html.dark{color-scheme:dark;' : ':root{color-scheme:light;' ) . $decl . '}';
	}

	return $modes . sprintf(
		':root{--c-primary:%1$s;--c-accent:%2$s;--c-ink:%3$s;--c-surface:%4$s;--c-on-accent:%5$s;--font-display:%6$s;--font-body:%7$s;--radius:%8$s;--radius-btn:%9$s;--logo-h:%10$dpx}',
		$rgb( $p['primary'] ),
		$rgb( $p['accent'] ),
		$rgb( $p['ink'] ),
		$rgb( $p['surface'] ),
		$rgb( $p['on_accent'] ),
		$f['display'],
		$f['body'],
		$r[0],
		$r[1],
		(int) lumina_opt( 'logo_height' )
	);
}

/**
 * Front-end config exposed as window.Lumina.
 *
 * @return array
 */
function lumina_js_config() {
	$wc = class_exists( 'WooCommerce' );
	return array(
		'rest'       => esc_url_raw( rest_url( 'lumina/v1/' ) ),
		'storeApi'   => esc_url_raw( rest_url( 'wc/store/v1/' ) ),
		'storeNonce' => $wc ? wp_create_nonce( 'wc_store_api' ) : '',
		'cartUrl'    => $wc ? wc_get_cart_url() : '',
		'checkoutUrl' => $wc ? wc_get_checkout_url() : '',
		'shopUrl'    => $wc ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' ),
		'miniCart'   => (bool) lumina_opt( 'mini_cart' ) && $wc && ! lumina_needs_wc_scripts(),
		'freeShip'   => (float) lumina_opt( 'free_ship_threshold' ),
		'apr'        => (float) lumina_opt( 'financing_apr' ),
		'months'     => (int) lumina_opt( 'financing_months' ),
		'exitPopup'  => (bool) lumina_opt( 'exit_popup' ) && ! is_admin() && ! ( $wc && ( is_cart() || is_checkout() ) ),
		'currency'   => $wc ? get_woocommerce_currency() : 'USD',
		'locale'     => str_replace( '_', '-', get_locale() ),
		'lang'       => lumina_is_multilingual() ? lumina_lang() : '',
		'colorMode'  => lumina_opt( 'color_mode' ),
		'modeToggle' => (bool) lumina_opt( 'mode_toggle' ),
		'i18n'       => array(
			'added'      => __( 'Added to your cart', 'lumina' ),
			'error'      => __( 'Something went wrong. Please try again or call us.', 'lumina' ),
			'sending'    => __( 'Sending…', 'lumina' ),
			'empty'      => __( 'Your cart is empty.', 'lumina' ),
			'remove'     => __( 'Remove', 'lumina' ),
			'freeShip'   => __( 'You’ve unlocked free shipping!', 'lumina' ),
			'awayFrom'   => __( 'You’re %s away from free shipping', 'lumina' ),
			'noResults'  => __( 'No matches — try another word.', 'lumina' ),
			'viewAll'    => __( 'View all results', 'lumina' ),
			'required'   => __( 'Please fill in the highlighted fields.', 'lumina' ),
			'saved'      => __( 'Saved', 'lumina' ),
			'toDark'     => __( 'Switch to dark mode', 'lumina' ),
			'toLight'    => __( 'Switch to light mode', 'lumina' ),
			'requestPricing' => __( 'Request pricing', 'lumina' ),
			'requestPrice'   => __( 'Request today’s price', 'lumina' ),
			'shopNow'        => __( 'Shop now', 'lumina' ),
			'qty'            => __( 'Quantity', 'lumina' ),
			'addToCart'      => __( 'Add to cart', 'lumina' ),
			'getPrice'       => __( 'Get price', 'lumina' ),
		),
	);
}

// Runs before first paint: flags JS (for scroll reveals) and applies the
// color mode — the site default, the device setting (auto) or the visitor's
// own saved choice — so there is never a light/dark flash.
add_action(
	'wp_head',
	function () {
		$mode   = lumina_opt( 'color_mode' );
		$toggle = lumina_opt( 'mode_toggle' ) ? 1 : 0;
		$tokens = lumina_mode_tokens();
		$colors = array(
			'light' => '#' . vsprintf( '%02x%02x%02x', $tokens['light']['card'] ),
			'dark'  => '#' . vsprintf( '%02x%02x%02x', $tokens['dark']['page'] ),
		);
		printf(
			"<script>(function(d){d.classList.add('js');var m=%s,s=null;if(%d){try{s=localStorage.getItem('lumina_mode')}catch(e){}}if(s==='light'||s==='dark')m=s;else if(m==='auto')m=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';d.classList.toggle('dark',m==='dark');window.LuminaModeColors=%s;})(document.documentElement)</script>
",
			wp_json_encode( $mode ),
			$toggle, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			wp_json_encode( $colors )
		);
	},
	1
);

// Without JavaScript, a site set to Dark still renders dark.
add_filter(
	'language_attributes',
	function ( $output ) {
		return ( ! is_admin() && 'dark' === lumina_opt( 'color_mode' ) ) ? $output . ' class="dark"' : $output;
	}
);

// Preconnect to Google Fonts.
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
			$urls[] = 'https://fonts.googleapis.com';
		}
		return $urls;
	},
	10,
	2
);

// Editor gets the same fonts & tokens.
add_action(
	'enqueue_block_editor_assets',
	function () {
		$fonts = lumina_fonts();
		wp_enqueue_style( 'lumina-editor-fonts', 'https://fonts.googleapis.com/css2?' . $fonts['google'] . '&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}
);
