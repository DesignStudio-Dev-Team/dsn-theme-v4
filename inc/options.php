<?php
/**
 * Theme options: schema, defaults and getter.
 *
 * Everything is stored in one `lumina_options` array. Where the site already
 * holds a value in the previous theme's `dsn_options` (phone, logo, hero
 * media, showrooms, notification bars, Gravity Forms shortcodes…), that value
 * is used as the default, so switching themes needs no re-entry.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

/**
 * Value from the legacy dsn_options array.
 *
 * @param string $key     Key.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function lumina_legacy( $key, $default = '' ) {
	static $cache = array();
	$lang = lumina_lang_key( 'legacy' );
	if ( ! isset( $cache[ $lang ] ) ) {
		$legacy         = get_option( 'dsn_options', array() );
		$cache[ $lang ] = is_array( $legacy ) ? $legacy : array();
	}
	$legacy = $cache[ $lang ];
	return ( isset( $legacy[ $key ] ) && '' !== $legacy[ $key ] && array() !== $legacy[ $key ] ) ? $legacy[ $key ] : $default;
}

/**
 * First notification bar message from the legacy options (used as the default
 * homepage offer headline so it matches the site's live promotion).
 *
 * @return string
 */
function lumina_legacy_offer_title() {
	foreach ( (array) lumina_legacy( 'notification_bars', array() ) as $bar ) {
		if ( ! empty( $bar['enabled'] ) && ! empty( $bar['message'] ) ) {
			return $bar['message'];
		}
	}
	return __( 'Seasonal Showroom Event', 'lumina' );
}

/**
 * Layout / choice fields and their allowed values (used by the admin UI and
 * the sanitizer).
 *
 * @return array
 */
function lumina_choices() {
	return array(
		'header_layout'  => array(
			'classic'  => __( 'Classic — logo left, menu, CTA right', 'lumina' ),
			'centered' => __( 'Boutique — centered logo, split navigation', 'lumina' ),
			'overlay'  => __( 'Cinematic — transparent over the hero', 'lumina' ),
		),
		'hero_layout'    => array(
			'split'     => __( 'Split + Lead Form — highest conversion', 'lumina' ),
			'cinematic' => __( 'Cinematic — full-bleed video / image', 'lumina' ),
			'showcase'  => __( 'Showcase — featured models slider', 'lumina' ),
			'editorial' => __( 'Editorial — headline + image mosaic', 'lumina' ),
		),
		'card_style'     => array(
			'elevated' => __( 'Elevated — soft card with shadow', 'lumina' ),
			'minimal'  => __( 'Minimal — image on tint, no border', 'lumina' ),
			'outline'  => __( 'Outline — crisp bordered card', 'lumina' ),
		),
		'shop_layout'    => array(
			'sidebar' => __( 'Sidebar filters', 'lumina' ),
			'top'     => __( 'Top filter bar (full-width grid)', 'lumina' ),
		),
		'product_layout' => array(
			'sticky'  => __( 'Gallery left, sticky details right', 'lumina' ),
			'stacked' => __( 'Wide gallery on top, details below', 'lumina' ),
		),
		'footer_layout'  => array(
			'mega'    => __( 'Mega — CTA band, showrooms, 4 columns', 'lumina' ),
			'cta'     => __( 'Conversion — big lead form band', 'lumina' ),
			'minimal' => __( 'Minimal — single row', 'lumina' ),
		),
		'blog_layout'    => array(
			'magazine' => __( 'Magazine — featured post + grid', 'lumina' ),
			'grid'     => __( 'Grid', 'lumina' ),
			'list'     => __( 'List', 'lumina' ),
		),
		'palette'        => array(
			'brand'     => __( 'Brand — your site colors', 'lumina' ),
			'midnight'  => __( 'Midnight Luxe — navy & champagne gold', 'lumina' ),
			'coastal'   => __( 'Coastal — ocean blue & sunset', 'lumina' ),
			'evergreen' => __( 'Evergreen — forest & copper', 'lumina' ),
			'custom'    => __( 'Custom — pick below', 'lumina' ),
		),
		'color_mode'     => array(
			'light' => __( 'Light — bright, airy showroom feel', 'lumina' ),
			'dark'  => __( 'Dark — moody, high-end evening look', 'lumina' ),
			'auto'  => __( 'Auto — follow each visitor’s device setting', 'lumina' ),
		),
		'font_pair'      => array(
			'luxe'    => __( 'Luxe — Fraunces / Inter', 'lumina' ),
			'modern'  => __( 'Modern — Manrope / Inter', 'lumina' ),
			'classic' => __( 'Classic — Playfair Display / Lato', 'lumina' ),
			'brand'   => __( 'Brand — Montserrat / Inter', 'lumina' ),
		),
		'radius'         => array(
			'soft'  => __( 'Soft corners', 'lumina' ),
			'round' => __( 'Round / pill buttons', 'lumina' ),
			'sharp' => __( 'Sharp / architectural', 'lumina' ),
		),
		'nav_source'     => array(
			'auto' => __( 'Smart — built from your product categories & pages', 'lumina' ),
			'menu' => __( 'WordPress menu (Appearance → Menus → Primary)', 'lumina' ),
		),
		'lead_form_mode' => array(
			'native'  => __( 'DesignStudio v4 quick form (short, fast, saves to Leads)', 'lumina' ),
			'gravity' => __( 'Gravity Forms shortcode', 'lumina' ),
		),
	);
}

/**
 * Homepage section registry (key => label).
 *
 * @return array
 */
function lumina_home_sections() {
	return array(
		'trust'        => __( 'Trust bar', 'lumina' ),
		'collections'  => __( 'Shop by collection', 'lumina' ),
		'featured'     => __( 'Featured hot tubs', 'lumina' ),
		'quiz'         => __( 'Hot tub finder quiz', 'lumina' ),
		'why'          => __( 'Why buy from us', 'lumina' ),
		'offer'        => __( 'Limited-time offer banner', 'lumina' ),
		'store'        => __( 'Water care & accessories shop', 'lumina' ),
		'financing'    => __( 'Financing calculator', 'lumina' ),
		'testimonials' => __( 'Testimonials', 'lumina' ),
		'showrooms'    => __( 'Showrooms / visit us', 'lumina' ),
		'journal'      => __( 'Latest from the journal', 'lumina' ),
		'cta'          => __( 'Final call to action', 'lumina' ),
	);
}

/**
 * Default option values, in the current locale (cached per locale, since text
 * defaults are translated).
 *
 * @return array
 */
function lumina_defaults() {
	static $cache = array();
	$locale = determine_locale();
	if ( isset( $cache[ $locale ] ) ) {
		return $cache[ $locale ];
	}

	$slides = array();
	foreach ( (array) lumina_legacy( 'hero_slides', array() ) as $slide ) {
		if ( ! empty( $slide['image'] ) ) {
			$slides[] = array(
				'image' => (int) $slide['image'],
				'title' => isset( $slide['title'] ) ? $slide['title'] : '',
				'link'  => isset( $slide['link'] ) ? $slide['link'] : '',
			);
		}
	}

	$defaults = array(
		// Brand & contact.
		'logo_id'             => (int) lumina_legacy( 'header_logo', get_theme_mod( 'custom_logo', 0 ) ),
		'logo_light_id'       => 0,
		'logo_height'         => 44,
		'phone'               => lumina_legacy( 'phone', '' ),
		'email'               => lumina_legacy( 'email', get_option( 'admin_email' ) ),
		'address_line1'       => lumina_legacy( 'address_line1', '' ),
		'address_line2'       => lumina_legacy( 'address_line2', '' ),
		'hours'               => implode( "\n", array( __( 'Mon–Fri 10am – 7pm', 'lumina' ), __( 'Sat 10am – 5pm', 'lumina' ), __( 'Sun 12pm – 4pm', 'lumina' ) ) ),
		'map_url'             => '',
		'footer_tagline'      => lumina_legacy( 'footer_tagline', '' ),
		'social_facebook'     => lumina_legacy( 'social_facebook', '' ),
		'social_instagram'    => lumina_legacy( 'social_instagram', '' ),
		'social_youtube'      => lumina_legacy( 'social_youtube', '' ),
		'social_pinterest'    => '',
		'social_google'       => lumina_legacy( 'social_google', '' ),

		// Layouts.
		'header_layout'       => 'classic',
		'header_sticky'       => 1,
		'topbar'              => 1,
		'announcements'       => 1,
		'nav_source'          => 'auto',
		'hero_layout'         => 'split',
		'card_style'          => 'elevated',
		'shop_layout'         => 'sidebar',
		'product_layout'      => 'sticky',
		'footer_layout'       => 'mega',
		'blog_layout'         => 'magazine',

		// Design.
		'palette'             => 'brand',
		'color_mode'          => 'light',
		'mode_toggle'         => 1,
		'font_pair'           => 'luxe',
		'radius'              => 'soft',
		'color_primary'       => lumina_legacy( 'color_primary', '#006a7a' ),
		'color_accent'        => lumina_legacy( 'color_accent', '#c1481f' ),
		'color_ink'           => lumina_legacy( 'color_footer_bg', '#0f2e33' ),
		'color_surface'       => lumina_legacy( 'color_bg', '#f5f7f3' ),

		// Hero.
		'hero_eyebrow'        => __( 'Minnesota’s wet-test hot tub showroom', 'lumina' ),
		'hero_title'          => __( 'Your private resort, delivered to the backyard.', 'lumina' ),
		'hero_subtitle'       => lumina_legacy( 'hero_subtitle', __( 'Wet-test real spas in our showroom and get delivery, setup, and water care built into every purchase.', 'lumina' ) ),
		'hero_cta_text'       => __( 'Get My Price', 'lumina' ),
		'hero_cta2_text'      => __( 'Find My Hot Tub', 'lumina' ),
		'hero_cta2_link'      => '#finder',
		'hero_media_type'     => lumina_legacy( 'hero_media_type', 'image' ),
		'hero_image'          => (int) lumina_legacy( 'hero_bg_image', 0 ),
		'hero_video'          => (int) lumina_legacy( 'hero_bg_video', 0 ),
		'hero_slides'         => $slides,
		'hero_form_title'     => __( 'Get today’s best price', 'lumina' ),
		'hero_form_text'      => __( 'Tell us what you’re looking for — a local expert replies within one business hour.', 'lumina' ),

		// Home sections.
		'home_order'          => implode( ',', array_keys( lumina_home_sections() ) ),
		'home_disabled'       => array(),
		'trust_items'         => array(
			array( 'icon' => 'shield', 'text' => __( 'Authorized Hot Spring® dealer', 'lumina' ) ),
			array( 'icon' => 'truck', 'text' => __( 'Delivery & setup included', 'lumina' ) ),
			array( 'icon' => 'droplet', 'text' => __( 'Wet-test before you buy', 'lumina' ) ),
			array( 'icon' => 'wrench', 'text' => __( 'Factory-trained service team', 'lumina' ) ),
		),
		'why_title'           => __( 'The dealer that stays with you after delivery day.', 'lumina' ),
		'why_text'            => __( 'Buying a hot tub is a 15-year decision. We make it easy — honest advice, no-pressure wet tests, and a local team that keeps your water perfect for years.', 'lumina' ),
		'why_items'           => array(
			array( 'icon' => 'droplet', 'title' => __( 'Wet-test in private suites', 'lumina' ), 'text' => __( 'Bring a swimsuit and feel the jets before you commit. Book a 30-minute private soak.', 'lumina' ) ),
			array( 'icon' => 'truck', 'title' => __( 'White-glove delivery', 'lumina' ), 'text' => __( 'Site check, crane or dolly delivery, electrical guidance and first fill — handled.', 'lumina' ) ),
			array( 'icon' => 'sparkle', 'title' => __( 'Water care for life', 'lumina' ), 'text' => __( 'Free water testing in store, plus the chemicals and advice to keep it crystal clear.', 'lumina' ) ),
			array( 'icon' => 'wrench', 'title' => __( 'Local service team', 'lumina' ), 'text' => __( 'Factory-certified technicians who answer the phone — and show up.', 'lumina' ) ),
		),
		'offer_eyebrow'       => __( 'Limited-time event', 'lumina' ),
		'offer_title'         => lumina_legacy_offer_title(),
		'offer_text'          => __( 'Event pricing on select showroom and floor models. Lock in your price with a no-obligation quote before it ends.', 'lumina' ),
		'offer_end'           => '',
		'offer_image'         => (int) lumina_legacy( 'hero_right_image', 0 ),
		'testimonials'        => array(
			array( 'quote' => __( 'They let us wet-test three models before we picked one. Delivery crew was in and out in an hour and the water has been perfect ever since.', 'lumina' ), 'name' => __( 'The Andersons', 'lumina' ), 'meta' => __( 'Highlife® Envoy owners', 'lumina' ) ),
			array( 'quote' => __( 'No pressure at all. They asked how we’d actually use it and pointed us to a smaller, cheaper tub that fits us perfectly.', 'lumina' ), 'name' => __( 'Megan R.', 'lumina' ), 'meta' => __( 'Hot Spot® Relay owner', 'lumina' ) ),
			array( 'quote' => __( 'Service is the real difference. A sensor failed in February and a tech was here two days later.', 'lumina' ), 'name' => __( 'Tom & Jess K.', 'lumina' ), 'meta' => __( 'Limelight® Pulse owners', 'lumina' ) ),
		),
		'cta_title'           => __( 'Ready to feel the difference?', 'lumina' ),
		'cta_text'            => __( 'Get pricing, current promotions and a free backyard consultation. No pressure — just straight answers.', 'lumina' ),

		// Financing.
		'financing_enabled'   => 1,
		'financing_apr'       => '7.99',
		'financing_months'    => 120,
		'financing_price'     => 12000,
		'financing_title'     => __( 'Own it for less than a night out.', 'lumina' ),
		'financing_text'      => __( 'Flexible financing with approved credit. Estimate your monthly payment, then ask us about pre-qualification — it only takes a few minutes.', 'lumina' ),
		'financing_disclaimer' => __( 'Estimate only. Subject to credit approval; rates and terms vary.', 'lumina' ),

		// Lead generation.
		'lead_form_mode'      => 'native',
		'gravity_shortcode'   => lumina_legacy( 'hero_overlay_shortcode', '' ),
		'lead_email_to'       => get_option( 'admin_email' ),
		'lead_webhook'        => '',
		'lead_interests'      => implode( "\n", array( __( 'Hot Tubs', 'lumina' ), __( 'Swim Spas', 'lumina' ), __( 'Saunas', 'lumina' ), __( 'Cold Plunge', 'lumina' ), __( 'Water Care', 'lumina' ), __( 'Service & Repair', 'lumina' ) ) ),
		'quote_label'         => __( 'Get My Price', 'lumina' ),
		'lead_thanks'         => __( 'Thanks! A local expert will reach out shortly — usually within one business hour.', 'lumina' ),
		'lead_consent'        => __( 'By submitting, you agree to be contacted about your inquiry. No spam, ever.', 'lumina' ),
		'sticky_mobile_bar'   => 1,
		'floating_quote'      => 1,
		'exit_popup'          => 1,
		'exit_title'          => __( 'Before you go — get the 2026 Hot Tub Buyer’s Guide', 'lumina' ),
		'exit_text'           => __( 'Plus current showroom pricing and this month’s promotions, sent straight to your inbox.', 'lumina' ),
		'exit_button'         => __( 'Send Me the Guide', 'lumina' ),
		'exit_image'          => (int) lumina_legacy( 'hero_right_image', 0 ),
		'quiz_title'          => __( 'Find your perfect hot tub in 60 seconds', 'lumina' ),
		'quiz_text'           => __( 'Answer four quick questions and we’ll match you with the models that fit your space, your crew and your budget.', 'lumina' ),

		// Store.
		'quote_unpriced'      => 1,
		'mini_cart'           => 1,
		'free_ship_threshold' => 75,
		'shop_per_page'       => 12,
	);

	$cache[ $locale ] = $defaults;
	return $defaults;
}

/**
 * Default option values in the site's default (source) language — what the
 * DesignStudio v4 Options screen shows and saves, whatever the admin's own language,
 * so WPML String Translation always receives source-language originals.
 *
 * @return array
 */
function lumina_source_defaults() {
	static $source = null;
	$locale = lumina_default_locale();
	if ( determine_locale() === $locale ) {
		return lumina_defaults();
	}
	if ( null === $source ) {
		$switched = switch_to_locale( $locale );
		$source   = lumina_defaults();
		if ( $switched ) {
			restore_previous_locale();
		}
	}
	return $source;
}

/**
 * Get a theme option.
 *
 * @param string $key Key.
 * @return mixed
 */
function lumina_opt( $key ) {
	static $cache = array();
	$lang = lumina_lang_key( 'opts' );
	if ( ! isset( $cache[ $lang ] ) ) {
		$saved          = get_option( 'lumina_options', array() );
		$cache[ $lang ] = is_array( $saved ) ? $saved : array();
	}
	if ( array_key_exists( $key, $cache[ $lang ] ) ) {
		return lumina_localize_default( $key, $cache[ $lang ][ $key ] );
	}
	$defaults = lumina_defaults();
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Theme option as stored, in the default (source) language — for the Lumina
 * Options screen.
 *
 * @param string $key Key.
 * @return mixed
 */
function lumina_opt_source( $key ) {
	static $saved = null;
	if ( null === $saved ) {
		$saved = lumina_in_lang(
			lumina_default_lang(),
			function () {
				return get_option( 'lumina_options', array() );
			}
		);
	}
	if ( is_array( $saved ) && array_key_exists( $key, $saved ) ) {
		return $saved[ $key ];
	}
	$defaults = lumina_source_defaults();
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Saved text that is still the theme's untouched sample text is shown in the
 * visitor's language from the theme's own translations. Customized text is
 * left alone (WPML String Translation has already translated it, if a
 * translation exists).
 *
 * @param string $key   Option key.
 * @param mixed  $value Saved value.
 * @return mixed
 */
function lumina_localize_default( $key, $value ) {
	if ( determine_locale() === lumina_default_locale() ) {
		return $value;
	}
	$source  = lumina_source_defaults();
	$current = lumina_defaults();
	if ( ! isset( $source[ $key ], $current[ $key ] ) ) {
		return $value;
	}
	$swap = function ( $value, $source, $current ) use ( &$swap ) {
		if ( is_string( $value ) && is_string( $source ) && is_string( $current ) ) {
			return $value === $source ? $current : $value;
		}
		if ( is_array( $value ) && is_array( $source ) && is_array( $current ) ) {
			foreach ( $value as $k => $v ) {
				if ( isset( $source[ $k ], $current[ $k ] ) ) {
					$value[ $k ] = $swap( $v, $source[ $k ], $current[ $k ] );
				}
			}
		}
		return $value;
	};
	return $swap( $value, $source[ $key ], $current[ $key ] );
}

/**
 * Resolved design palette.
 *
 * @return array{primary:string,accent:string,ink:string,surface:string,on_accent:string}
 */
function lumina_palette() {
	$palettes = array(
		'brand'     => array(
			'primary' => lumina_legacy( 'color_primary', '#006a7a' ),
			'accent'  => lumina_legacy( 'color_accent', '#c1481f' ),
			'ink'     => lumina_legacy( 'color_footer_bg', '#0f2e33' ),
			'surface' => '#f6f4ef',
		),
		'midnight'  => array( 'primary' => '#1c3a52', 'accent' => '#c9a45c', 'ink' => '#0b1522', 'surface' => '#f7f4ee' ),
		'coastal'   => array( 'primary' => '#0b6e8f', 'accent' => '#ea6a2a', 'ink' => '#0c1f33', 'surface' => '#f4f8fa' ),
		'evergreen' => array( 'primary' => '#23503f', 'accent' => '#b56a34', 'ink' => '#12231c', 'surface' => '#f4f1ea' ),
		'custom'    => array(
			'primary' => lumina_opt( 'color_primary' ),
			'accent'  => lumina_opt( 'color_accent' ),
			'ink'     => lumina_opt( 'color_ink' ),
			'surface' => lumina_opt( 'color_surface' ),
		),
	);
	$key = lumina_opt( 'palette' );
	$p   = isset( $palettes[ $key ] ) ? $palettes[ $key ] : $palettes['brand'];

	$p['on_accent'] = lumina_luminance( $p['accent'] ) > 0.45 ? $p['ink'] : '#ffffff';
	return $p;
}

/**
 * Relative luminance (0–1) of a hex color.
 *
 * @param string $hex Hex color.
 * @return float
 */
function lumina_luminance( $hex ) {
	$rgb = lumina_hex_to_rgb( $hex );
	$c   = array_map(
		function ( $v ) {
			$v = $v / 255;
			return $v <= 0.03928 ? $v / 12.92 : pow( ( $v + 0.055 ) / 1.055, 2.4 );
		},
		$rgb
	);
	return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}

/**
 * Hex → [r, g, b].
 *
 * @param string $hex Hex color.
 * @return int[]
 */
function lumina_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( ! preg_match( '/^[0-9a-fA-F]{6}$/', $hex ) ) {
		return array( 0, 0, 0 );
	}
	return array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
}

/**
 * Font pairing definitions.
 *
 * @return array{display:string,body:string,google:string}
 */
function lumina_fonts() {
	$pairs = array(
		'luxe'    => array( 'display' => '"Fraunces", Georgia, serif', 'body' => '"Inter", system-ui, sans-serif', 'google' => 'family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700' ),
		'modern'  => array( 'display' => '"Manrope", system-ui, sans-serif', 'body' => '"Inter", system-ui, sans-serif', 'google' => 'family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600;700' ),
		'classic' => array( 'display' => '"Playfair Display", Georgia, serif', 'body' => '"Lato", system-ui, sans-serif', 'google' => 'family=Playfair+Display:wght@500;600;700&family=Lato:wght@400;700' ),
		'brand'   => array( 'display' => '"Montserrat", system-ui, sans-serif', 'body' => '"Inter", system-ui, sans-serif', 'google' => 'family=Montserrat:wght@500;600;700;800&family=Inter:wght@400;500;600;700' ),
	);
	$key = lumina_opt( 'font_pair' );
	return isset( $pairs[ $key ] ) ? $pairs[ $key ] : $pairs['luxe'];
}

/**
 * Mix a hex color toward another RGB color.
 *
 * @param string $hex    Base color.
 * @param int[]  $target Target RGB.
 * @param float  $amount 0 = base, 1 = target.
 * @return int[] RGB.
 */
function lumina_mix( $hex, $target, $amount ) {
	$rgb = lumina_hex_to_rgb( $hex );
	foreach ( $rgb as $i => $c ) {
		$rgb[ $i ] = (int) round( $c + ( $target[ $i ] - $c ) * $amount );
	}
	return $rgb;
}

/**
 * CSS variable sets for light and dark mode, derived from the active palette
 * so every palette (including Custom) gets a matching dark theme.
 *
 * Tokens: text, deep (dark sections), line (borders), card (bg-white),
 * page (body), surface (tinted bands), primary-text (links/eyebrows).
 *
 * @return array{light:array,dark:array}
 */
function lumina_mode_tokens() {
	$p     = lumina_palette();
	$ink   = lumina_hex_to_rgb( $p['ink'] );
	$black = array( 0, 0, 0 );
	$white = array( 255, 255, 255 );
	return array(
		'light' => array(
			'text'         => $ink,
			'deep'         => $ink,
			'line'         => $ink,
			'card'         => $white,
			'page'         => $white,
			'surface'      => lumina_hex_to_rgb( $p['surface'] ),
			'primary-text' => lumina_hex_to_rgb( $p['primary'] ),
		),
		'dark'  => array(
			'text'         => lumina_mix( $p['surface'], $white, 0.5 ),
			'deep'         => lumina_mix( $p['ink'], $black, 0.55 ),
			'line'         => $white,
			'card'         => lumina_mix( $p['ink'], $white, 0.06 ),
			'page'         => lumina_mix( $p['ink'], $black, 0.38 ),
			'surface'      => lumina_mix( $p['ink'], $black, 0.18 ),
			'primary-text' => lumina_mix( $p['primary'], $white, 0.5 ),
		),
	);
}
