<?php
/**
 * Styles, scripts and design tokens.
 *
 * The theme ships a single compiled Tailwind stylesheet and a single vanilla
 * JavaScript file. No theme code depends on jQuery; WooCommerce's jQuery
 * scripts are only allowed on the pages that genuinely need them (classic
 * cart, checkout and account).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

// ── Cache-busting: every theme stylesheet and script carries the time its file was last saved ──

/**
 * Put the file's last-saved time on a theme stylesheet or script address:
 * `…/assets/css/app.css?v=1795441018`. A changed file always gets a new address (browsers and
 * caches fetch it fresh) and an unchanged file keeps its address (they keep it). WordPress's
 * own `?ver=` is replaced; files outside the theme (plugins, WordPress, fonts) are left alone.
 *
 * @param string $src Stylesheet or script address.
 * @return string
 */
function dns_v4_stamp_asset_src( $src ) {
	if ( ! is_string( $src ) || '' === $src ) {
		return $src;
	}
	$bare = preg_replace( '#^https?:#', '', strtok( $src, '?' ) );
	// The child theme first, then this theme.
	foreach ( array( array( get_stylesheet_directory_uri(), get_stylesheet_directory() ), array( get_template_directory_uri(), get_template_directory() ) ) as $pair ) {
		$uri = preg_replace( '#^https?:#', '', $pair[0] );
		if ( 0 !== strpos( $bare, $uri . '/' ) ) {
			continue;
		}
		$file = $pair[1] . substr( $bare, strlen( $uri ) );
		if ( is_file( $file ) ) {
			return add_query_arg( 'v', (string) filemtime( $file ), remove_query_arg( array( 'ver', 'v' ), $src ) );
		}
	}
	return $src;
}
add_filter( 'style_loader_src', 'dns_v4_stamp_asset_src', 20 );
add_filter( 'script_loader_src', 'dns_v4_stamp_asset_src', 20 );

/**
 * Is this a page where WooCommerce's own (jQuery) scripts must run?
 *
 * @return bool
 */
function dns_v4_needs_wc_scripts() {
	if ( ! function_exists( 'is_cart' ) ) {
		return false;
	}
	return is_cart() || is_checkout() || is_account_page();
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$fonts = dns_v4_fonts();
		wp_enqueue_style( 'dns-v4-fonts', 'https://fonts.googleapis.com/css2?' . $fonts['google'] . '&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion

		$css = DNS_V4_DIR . '/assets/css/app.css';
		wp_enqueue_style( 'dns-v4', DNS_V4_URI . '/assets/css/app.css', array(), file_exists( $css ) ? (string) filemtime( $css ) : DNS_V4_VERSION );
		wp_add_inline_style( 'dns-v4', dns_v4_css_variables() );

		$js = DNS_V4_DIR . '/assets/js/app.js';
		wp_enqueue_script( 'dns-v4', DNS_V4_URI . '/assets/js/app.js', array(), file_exists( $js ) ? (string) filemtime( $js ) : DNS_V4_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_add_inline_script( 'dns-v4', 'window.DnsV4=' . wp_json_encode( dns_v4_js_config() ) . ';', 'before' );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
);

// Keep WooCommerce's jQuery-based scripts & legacy styles off every page that doesn't need them.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! class_exists( 'WooCommerce' ) || dns_v4_needs_wc_scripts() ) {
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
function dns_v4_css_variables() {
	$p     = dns_v4_palette();
	$f     = dns_v4_fonts();
	$rgb   = function ( $hex ) {
		return implode( ' ', dns_v4_hex_to_rgb( $hex ) );
	};
	$radii = array(
		'soft'  => array( '14px', '10px' ),
		'round' => array( '22px', '999px' ),
		'sharp' => array( '2px', '2px' ),
	);
	$r     = isset( $radii[ dns_v4_opt( 'radius' ) ] ) ? $radii[ dns_v4_opt( 'radius' ) ] : $radii['soft'];

	$modes = '';
	foreach ( dns_v4_mode_tokens() as $mode => $tokens ) {
		$decl = '';
		foreach ( $tokens as $k => $v ) {
			$decl .= '--c-' . $k . ':' . ( is_array( $v ) ? implode( ' ', $v ) : (float) $v ) . ';';
		}
		$modes .= ( 'dark' === $mode ? 'html.dark{color-scheme:dark;' : ':root{color-scheme:light;' ) . $decl . '}';
	}

	return $modes . sprintf(
		':root{--c-primary:%1$s;--c-accent:%2$s;--c-ink:%3$s;--c-surface:%4$s;--c-on-accent:%5$s;--font-display:%6$s;--font-body:%7$s;--radius:%8$s;--radius-btn:%9$s;--logo-h:%10$dpx%11$s}',
		$rgb( $p['primary'] ),
		$rgb( $p['accent_ui'] ),
		$rgb( $p['ink'] ),
		$rgb( $p['surface'] ),
		$rgb( $p['on_accent'] ),
		$f['display'],
		$f['body'],
		$r[0],
		$r[1],
		(int) dns_v4_opt( 'logo_height' ),
		// 0 = not set: phones show the logo at 78% of the computer size.
		(int) dns_v4_opt( 'logo_height_mobile' ) > 0 ? ';--logo-h-m:' . (int) dns_v4_opt( 'logo_height_mobile' ) . 'px' : ''
	);
}

/**
 * Front-end config exposed as window.DnsV4.
 *
 * @return array
 */
function dns_v4_js_config() {
	$wc = class_exists( 'WooCommerce' );
	return array(
		'rest'       => esc_url_raw( rest_url( 'dns-v4/v1/' ) ),
		'storeApi'   => esc_url_raw( rest_url( 'wc/store/v1/' ) ),
		'storeNonce' => $wc ? wp_create_nonce( 'wc_store_api' ) : '',
		'cartUrl'    => $wc ? wc_get_cart_url() : '',
		'checkoutUrl' => $wc ? wc_get_checkout_url() : '',
		'shopUrl'    => $wc ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' ),
		'miniCart'   => (bool) dns_v4_opt( 'mini_cart' ) && $wc && ! dns_v4_needs_wc_scripts(),
		'freeShip'   => (float) dns_v4_opt( 'free_ship_threshold' ),
		'exitPopup'  => (bool) dns_v4_opt( 'exit_popup' ) && ! is_admin() && ! ( $wc && ( is_cart() || is_checkout() ) ),
		'currency'   => $wc ? get_woocommerce_currency() : 'USD',
		'locale'     => str_replace( '_', '-', get_locale() ),
		'lang'       => dns_v4_is_multilingual() ? dns_v4_lang() : '',
		'colorMode'  => dns_v4_opt( 'color_mode' ),
		'modeToggle' => (bool) dns_v4_opt( 'mode_toggle' ),
		'i18n'       => array(
			'added'      => __( 'Added to your cart', 'dns-theme-v4' ),
			'error'      => __( 'Something went wrong. Please try again or call us.', 'dns-theme-v4' ),
			'empty'      => __( 'Your cart is empty.', 'dns-theme-v4' ),
			'remove'     => __( 'Remove', 'dns-theme-v4' ),
			'freeShip'   => __( 'You’ve unlocked free shipping!', 'dns-theme-v4' ),
			'awayFrom'   => __( 'You’re %s away from free shipping', 'dns-theme-v4' ),
			'noResults'  => __( 'No matches — try another word.', 'dns-theme-v4' ),
			'viewAll'    => __( 'View all results', 'dns-theme-v4' ),
			'saved'      => __( 'Saved', 'dns-theme-v4' ),
			'unsaved'    => __( 'Removed from saved items', 'dns-theme-v4' ),
			'toDark'     => __( 'Switch to dark mode', 'dns-theme-v4' ),
			'toLight'    => __( 'Switch to light mode', 'dns-theme-v4' ),
			'requestPricing' => __( 'Request pricing', 'dns-theme-v4' ),
			'shopNow'        => __( 'Shop now', 'dns-theme-v4' ),
			'qty'            => __( 'Quantity', 'dns-theme-v4' ),
			'addToCart'      => __( 'Add to cart', 'dns-theme-v4' ),
			/* translators: %s: product name, e.g. Grandee */
			'getPrice'       => __( 'Request %s pricing', 'dns-theme-v4' ),
			'close'          => __( 'Close', 'dns-theme-v4' ),
			'photoViewer'    => __( 'Photo viewer', 'dns-theme-v4' ),
			'prevPhoto'      => __( 'Previous photo', 'dns-theme-v4' ),
			'nextPhoto'      => __( 'Next photo', 'dns-theme-v4' ),
			// Promotions (live countdown pills, filters, Copy buttons).
			/* translators: %d: number of days */
			'promoEndsDays'    => __( 'Ends in %d days', 'dns-theme-v4' ),
			/* translators: 1: hours, 2: minutes */
			'promoEndsHours'   => __( 'Ends in %1$d h %2$s min', 'dns-theme-v4' ),
			/* translators: 1: minutes, 2: seconds */
			'promoEndsMins'    => __( 'Ends in %1$d min %2$s s', 'dns-theme-v4' ),
			/* translators: %d: number of days */
			'promoStartsDays'  => __( 'Starts in %d days', 'dns-theme-v4' ),
			/* translators: 1: hours, 2: minutes */
			'promoStartsHours' => __( 'Starts in %1$d h %2$s min', 'dns-theme-v4' ),
			/* translators: 1: minutes, 2: seconds */
			'promoStartsMins'  => __( 'Starts in %1$d min %2$s s', 'dns-theme-v4' ),
			'promoEnded'       => __( 'This offer has ended.', 'dns-theme-v4' ),
			'promoStarted'     => __( 'It’s on! Refresh the page to see the offer.', 'dns-theme-v4' ),
			/* translators: %d: number of offers */
			'promoShown'       => __( '%d offers shown', 'dns-theme-v4' ),
			'promoShown1'      => __( '1 offer shown', 'dns-theme-v4' ),
			'copied'           => __( 'Copied — paste it when you check out or mention it to our team.', 'dns-theme-v4' ),
			'copiedShort'      => __( 'Copied', 'dns-theme-v4' ),
			'copyFailed'       => __( 'Couldn’t copy. Select the text and copy it instead.', 'dns-theme-v4' ),
			'yourMatches'      => __( 'Your best matches', 'dns-theme-v4' ),
			/* translators: 1: slide number, 2: how many slides */
			'popupSlide'       => __( 'Slide %1$d of %2$d', 'dns-theme-v4' ),
			/* translators: %d: slide number */
			'popupGo'          => __( 'Go to slide %d', 'dns-theme-v4' ),
			'popupPause'       => __( 'Pause the slides', 'dns-theme-v4' ),
			'popupPlay'        => __( 'Play the slides', 'dns-theme-v4' ),
		),
	);
}

// Runs before first paint: flags JS (for scroll reveals) and applies the
// color mode — the site default, the device setting (auto) or the visitor's
// own saved choice — so there is never a light/dark flash.
add_action(
	'wp_head',
	function () {
		$mode   = dns_v4_opt( 'color_mode' );
		$toggle = dns_v4_opt( 'mode_toggle' ) ? 1 : 0;
		$tokens = dns_v4_mode_tokens();
		$colors = array(
			'light' => '#' . vsprintf( '%02x%02x%02x', $tokens['light']['card'] ),
			'dark'  => '#' . vsprintf( '%02x%02x%02x', $tokens['dark']['page'] ),
		);
		printf(
			"<script>(function(d){d.classList.add('js');var m=%s,s=null;if(%d){try{s=localStorage.getItem('dns_v4_mode')}catch(e){}}if(s==='light'||s==='dark')m=s;else if(m==='auto')m=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';d.classList.toggle('dark',m==='dark');window.DnsV4ModeColors=%s;})(document.documentElement)</script>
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
		return ( ! is_admin() && 'dark' === dns_v4_opt( 'color_mode' ) ) ? $output . ' class="dark"' : $output;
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
