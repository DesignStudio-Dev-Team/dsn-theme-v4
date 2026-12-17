<?php
/**
 * Theme options: schema, defaults and getter.
 *
 * Everything is stored in one `dns_v4_options` array. Where the site already
 * holds a value in the previous theme's `dsn_options` (phone, logo, hero
 * media, showrooms, notification bars, Gravity Forms shortcodes…), that value
 * is used as the default, so switching themes needs no re-entry.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Value from the legacy dsn_options array.
 *
 * @param string $key     Key.
 * @param mixed  $default Fallback.
 * @return mixed
 */
function dns_v4_legacy( $key, $default = '' ) {
	static $cache = array();
	$lang = dns_v4_lang_key( 'legacy' );
	if ( ! isset( $cache[ $lang ] ) ) {
		$legacy         = get_option( 'dsn_options', array() );
		$cache[ $lang ] = is_array( $legacy ) ? $legacy : array();
	}
	$legacy = $cache[ $lang ];
	if ( ! isset( $legacy[ $key ] ) || '' === $legacy[ $key ] || array() === $legacy[ $key ] ) {
		return $default;
	}
	// The previous theme saved its own sample text too; a retired sample gives way to today's default.
	$retired = dns_v4_retired_defaults();
	if ( is_string( $legacy[ $key ] ) && isset( $retired[ $key ] ) && in_array( $legacy[ $key ], $retired[ $key ], true ) ) {
		return $default;
	}
	return $legacy[ $key ];
}

/**
 * Promotion messages saved by the previous theme (rows of message + link;
 * very old installs stored plain strings).
 *
 * @return array[]
 */
function dns_v4_legacy_promo_messages() {
	$rows = array();
	foreach ( (array) dns_v4_legacy( 'promo_messages', array() ) as $row ) {
		$message = trim( (string) ( is_array( $row ) ? ( isset( $row['message'] ) ? $row['message'] : '' ) : $row ) );
		if ( '' !== $message ) {
			$rows[] = array(
				'message' => $message,
				'link'    => is_array( $row ) && isset( $row['link'] ) ? (string) $row['link'] : '',
			);
		}
	}
	return $rows;
}

/**
 * First notification bar message from the legacy options (used as the default
 * homepage offer headline so it matches the site's live promotion).
 *
 * @return string
 */
function dns_v4_legacy_offer_title() {
	foreach ( (array) dns_v4_legacy( 'notification_bars', array() ) as $bar ) {
		if ( ! empty( $bar['enabled'] ) && ! empty( $bar['message'] ) ) {
			return $bar['message'];
		}
	}
	return __( 'Seasonal Showroom Event', 'dns-theme-v4' );
}

/**
 * Layout / choice fields and their allowed values (used by the admin UI and
 * the sanitizer).
 *
 * @return array
 */
function dns_v4_choices() {
	return array(
		'header_layout'   => array(
			'classic'  => __( 'Classic — logo left, menu, CTA right', 'dns-theme-v4' ),
			'centered' => __( 'Boutique — centered logo, split navigation', 'dns-theme-v4' ),
			'overlay'  => __( 'Cinematic — transparent over the hero', 'dns-theme-v4' ),
		),
		'header_gradient' => dns_v4_header_gradient_choices(),
		'promotions_shop' => array(
			'sale'   => __( 'Every product with a sale price, plus the “On Sale Now” category', 'dns-theme-v4' ),
			'category' => __( 'Only products in the “On Sale Now” category', 'dns-theme-v4' ),
			'off'      => __( 'Don’t show sale products', 'dns-theme-v4' ),
		),
		'hero_layout'     => array(
			'split'     => __( 'Split + Lead Form — highest conversion', 'dns-theme-v4' ),
			'cinematic' => __( 'Cinematic — full-bleed video / image', 'dns-theme-v4' ),
			'showcase'  => __( 'Showcase — featured models slider', 'dns-theme-v4' ),
			'editorial' => __( 'Editorial — headline + image mosaic', 'dns-theme-v4' ),
		),
		'card_style'      => array(
			'elevated' => __( 'Elevated — soft card with shadow', 'dns-theme-v4' ),
			'minimal'  => __( 'Minimal — image on tint, no border', 'dns-theme-v4' ),
			'outline'  => __( 'Outline — crisp bordered card', 'dns-theme-v4' ),
		),
		'shop_layout'     => array(
			'sidebar' => __( 'Sidebar filters', 'dns-theme-v4' ),
			'top'     => __( 'Top filter bar (full-width grid)', 'dns-theme-v4' ),
		),
		'product_layout'  => array(
			'sticky'  => __( 'Gallery left, sticky details right', 'dns-theme-v4' ),
			'stacked' => __( 'Wide gallery on top, details below', 'dns-theme-v4' ),
		),
		'footer_layout'   => array(
			'mega'    => __( 'Mega — CTA band, showrooms, 4 columns', 'dns-theme-v4' ),
			'cta'     => __( 'Conversion — big lead form band', 'dns-theme-v4' ),
			'minimal' => __( 'Minimal — single row', 'dns-theme-v4' ),
		),
		'blog_layout'     => array(
			'magazine' => __( 'Magazine — newest post big, then a grid (the Blog page already features new articles at the top, so there it looks like Grid)', 'dns-theme-v4' ),
			'grid'     => __( 'Grid — cards side by side', 'dns-theme-v4' ),
			'list'     => __( 'List — one article per row', 'dns-theme-v4' ),
		),
		'grid_layout'     => array(
			'cols3' => __( 'Standard — three across', 'dns-theme-v4' ),
			'cols2' => __( 'Large — two across, bigger cards', 'dns-theme-v4' ),
			'cols4' => __( 'Compact — four across', 'dns-theme-v4' ),
		),
		'shop_buy_mode'  => array(
			'cart'    => __( 'Add to cart — customers buy and pay online', 'dns-theme-v4' ),
			'reserve' => __( 'Reserve for pickup — customers reserve online and pay in store (no online payments or shipping)', 'dns-theme-v4' ),
		),
		'popups_position' => array(
			'center' => __( 'In the middle of the screen, with the page dimmed behind it', 'dns-theme-v4' ),
			'right'  => __( 'Bottom right corner, a small card that leaves the page usable', 'dns-theme-v4' ),
			'left'   => __( 'Bottom left corner, a small card that leaves the page usable', 'dns-theme-v4' ),
		),
		'popups_autoplay' => array(
			'0'  => __( 'Off — visitors use the arrows', 'dns-theme-v4' ),
			'6'  => __( 'Every 6 seconds', 'dns-theme-v4' ),
			'8'  => __( 'Every 8 seconds', 'dns-theme-v4' ),
			'12' => __( 'Every 12 seconds', 'dns-theme-v4' ),
		),
		'popups_max'      => array(
			'1' => __( '1 (never a slider)', 'dns-theme-v4' ),
			'3' => __( '3', 'dns-theme-v4' ),
			'5' => __( '5', 'dns-theme-v4' ),
			'8' => __( '8', 'dns-theme-v4' ),
		),
		'faq_landing'     => array(
			'concierge' => __( 'Concierge — a guided, chat-style answer finder + product cards', 'dns-theme-v4' ),
			'explorer'  => __( 'Explorer — instant answers, product tabs, popular questions', 'dns-theme-v4' ),
		),
		'palette'         => array(
			'brand'     => __( 'Brand — your site colors', 'dns-theme-v4' ),
			'midnight'  => __( 'Midnight Luxe — navy & champagne gold', 'dns-theme-v4' ),
			'coastal'   => __( 'Coastal — ocean blue & sunset', 'dns-theme-v4' ),
			'evergreen' => __( 'Evergreen — forest & copper', 'dns-theme-v4' ),
			'custom'    => __( 'Custom — pick below', 'dns-theme-v4' ),
		),
		'color_mode'      => array(
			'light' => __( 'Light — bright, airy showroom feel', 'dns-theme-v4' ),
			'dark'  => __( 'Dark — moody, high-end evening look', 'dns-theme-v4' ),
			'auto'  => __( 'Auto — follow each visitor’s device setting', 'dns-theme-v4' ),
		),
		'font_pair'       => array(
			'luxe'    => __( 'Luxe — Fraunces / Inter', 'dns-theme-v4' ),
			'modern'  => __( 'Modern — Manrope / Inter', 'dns-theme-v4' ),
			'classic' => __( 'Classic — Playfair Display / Lato', 'dns-theme-v4' ),
			'brand'   => __( 'Brand — Montserrat / Inter', 'dns-theme-v4' ),
		),
		'radius'          => array(
			'soft'  => __( 'Soft corners', 'dns-theme-v4' ),
			'round' => __( 'Round / pill buttons', 'dns-theme-v4' ),
			'sharp' => __( 'Sharp / architectural', 'dns-theme-v4' ),
		),
		'nav_source'      => array(
			'auto' => __( 'Smart — built from your product categories & pages', 'dns-theme-v4' ),
			'menu' => __( 'WordPress menu (Appearance → Menus → Primary)', 'dns-theme-v4' ),
		),
	);
}

/**
 * Homepage section registry (key => label).
 *
 * @return array
 */
function dns_v4_home_sections() {
	return array(
		'trust'        => __( 'Trust bar', 'dns-theme-v4' ),
		'collections'  => __( 'Shop by collection', 'dns-theme-v4' ),
		'featured'     => __( 'Featured hot tubs', 'dns-theme-v4' ),
		'quiz'         => __( 'Hot tub finder quiz', 'dns-theme-v4' ),
		'why'          => __( 'Why buy from us', 'dns-theme-v4' ),
		'offer'        => __( 'Limited-time offer banner', 'dns-theme-v4' ),
		'store'        => __( 'Water care & accessories shop', 'dns-theme-v4' ),
		'financing'    => __( 'Financing calculator', 'dns-theme-v4' ),
		'testimonials' => __( 'Testimonials', 'dns-theme-v4' ),
		'showrooms'    => __( 'Showrooms / visit us', 'dns-theme-v4' ),
		'journal'      => __( 'Latest from the blog', 'dns-theme-v4' ),
		'cta'          => __( 'Final call to action', 'dns-theme-v4' ),
	);
}

/**
 * Default option values, in the current locale (cached per locale, since text
 * defaults are translated).
 *
 * @return array
 */
function dns_v4_defaults() {
	static $cache = array();
	$locale = determine_locale();
	if ( isset( $cache[ $locale ] ) ) {
		return $cache[ $locale ];
	}

	$slides = array();
	foreach ( (array) dns_v4_legacy( 'hero_slides', array() ) as $slide ) {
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
		'logo_id'             => (int) dns_v4_legacy( 'header_logo', get_theme_mod( 'custom_logo', 0 ) ),
		'logo_light_id'       => 0,
		'logo_height'         => 44,
		'logo_height_mobile'  => 0,
		'phone'               => dns_v4_legacy( 'phone', '' ),
		'email'               => dns_v4_legacy( 'email', get_option( 'admin_email' ) ),
		'address_line1'       => dns_v4_legacy( 'address_line1', '' ),
		'address_line2'       => dns_v4_legacy( 'address_line2', '' ),
		// Old Contact → Showrooms list, only read to copy it into Location posts once (inc/locations.php).
		'locations'           => (array) dns_v4_legacy( 'locations', array() ),
		'hours'               => implode( "\n", array( __( 'Mon–Fri 10am – 7pm', 'dns-theme-v4' ), __( 'Sat 10am – 5pm', 'dns-theme-v4' ), __( 'Sun 12pm – 4pm', 'dns-theme-v4' ) ) ),
		'map_url'             => '',
		'footer_tagline'      => dns_v4_legacy( 'footer_tagline', '' ),
		'social_facebook'     => dns_v4_legacy( 'social_facebook', '' ),
		'social_instagram'    => dns_v4_legacy( 'social_instagram', '' ),
		'social_youtube'      => dns_v4_legacy( 'social_youtube', '' ),
		'social_pinterest'    => '',
		'social_google'       => dns_v4_legacy( 'social_google', '' ),

		// Layouts.
		'header_layout'       => 'classic',
		'header_overlay_on'   => array(),
		'header_gradient'     => 'off',
		'header_sticky'       => 1,
		'topbar'              => 1,
		'topbar_social'       => 1,
		'promo_bar_enabled'   => (int) dns_v4_legacy( 'promo_bar_enabled', 0 ),
		'promo_bar_interval'  => max( 2, (int) dns_v4_legacy( 'promo_bar_interval', 5 ) ),
		'promo_messages'      => dns_v4_legacy_promo_messages(),
		'nav_source'          => 'auto',
		'hero_layout'         => 'split',
		'card_style'          => 'elevated',
		'shop_layout'         => 'sidebar',
		'product_layout'      => 'sticky',
		'show_trust_boxes'    => 1,
		'show_why_block'      => 1,
		'footer_layout'       => 'mega',
		'blog_layout'         => 'magazine',
		'blog_author'         => 1,
		'faq_landing'         => 'concierge',
		'portfolio_layout'    => 'cols3',
		'video_layout'        => 'cols3',
		'locations_layout'    => 'cols3',
		'promotions_layout'   => 'cols4',

		// Content types.
		'faq_enabled'         => 0,
		'portfolio_enabled'   => 0,
		'portfolio_name'      => __( 'Portfolio', 'dns-theme-v4' ),
		'portfolio_singular'  => __( 'Story', 'dns-theme-v4' ),
		'portfolio_slug'      => 'portfolio',
		'portfolio_url_name'  => 0,
		'portfolio_intro'     => __( 'Real customers from towns near you show the work we did for them and tell the story in their own words.', 'dns-theme-v4' ),
		'video_enabled'       => 0,
		'video_name'          => __( 'Video Library', 'dns-theme-v4' ),
		'video_singular'      => __( 'Video', 'dns-theme-v4' ),
		'video_slug'          => 'videos',
		'video_intro'         => __( 'Short videos from our team: buying tips, how-tos, water care and backyard ideas.', 'dns-theme-v4' ),
		'locations_enabled'     => 0,
		'locations_name'        => __( 'Locations', 'dns-theme-v4' ),
		'locations_singular'    => __( 'Location', 'dns-theme-v4' ),
		'locations_slug'        => 'locations',
		'locations_intro'       => __( 'Come sit in the spas, compare models and talk to a local team that will help with financing, delivery and service for years to come.', 'dns-theme-v4' ),
		'careers_enabled'       => 0,
		'careers_name'          => __( 'Careers', 'dns-theme-v4' ),
		'careers_singular'      => __( 'Job opening', 'dns-theme-v4' ),
		'careers_slug'          => 'careers',
		'careers_intro'         => __( 'Join a friendly local team that helps families enjoy their backyards. See what is open right now.', 'dns-theme-v4' ),
		'careers_email'         => '',
		'promotions_enabled'    => 0,
		'faq_feedback'          => 1,
		'faq_feedback_email'    => '',
		'faq_review_days'       => 10,
		'faq_review_link'       => 0,
		'popups_enabled'        => 0,
		'popups_name'           => '',
		'popups_singular'       => '',
		'popups_position'       => 'center',
		'popups_autoplay'       => 0,
		'popups_max'            => 5,
		'promotions_name'       => __( 'Promotions', 'dns-theme-v4' ),
		'promotions_singular'   => __( 'Promotion', 'dns-theme-v4' ),
		'promotions_slug'       => 'promotions',
		'promotions_intro'      => __( 'Current sales, financing offers and in-store events from your local team.', 'dns-theme-v4' ),
		'promotions_evergreen_on'    => 1,
		'promotions_evergreen_title' => __( 'Savings that are always available', 'dns-theme-v4' ),
		'promotions_evergreen_text'  => __( 'No countdown here. These are year-round ways to save with your local team.', 'dns-theme-v4' ),
		'promotions_evergreen'       => array(
			array( 'icon' => 'dollar', 'title' => __( 'Low-interest financing', 'dns-theme-v4' ), 'text' => __( 'Flexible payment plans, including low-interest options.', 'dns-theme-v4' ), 'link' => '' ),
			array( 'icon' => 'heart', 'title' => __( 'Shop local and save', 'dns-theme-v4' ), 'text' => __( 'A locally owned team that delivers and services your spa.', 'dns-theme-v4' ), 'link' => '' ),
			array( 'icon' => 'users', 'title' => __( 'Senior discount', 'dns-theme-v4' ), 'text' => __( 'Ask us about our senior discount.', 'dns-theme-v4' ), 'link' => '' ),
			array( 'icon' => 'shield', 'title' => __( 'Military discount', 'dns-theme-v4' ), 'text' => __( 'Thank you for your service. Ask about our military discount.', 'dns-theme-v4' ), 'link' => '' ),
			array( 'icon' => 'sparkle', 'title' => __( 'Trade-in program', 'dns-theme-v4' ), 'text' => __( 'Ask how your current spa can count toward a new one.', 'dns-theme-v4' ), 'link' => '' ),
		),
		'promotions_form'       => '', // Default form shortcode on promotion pages ('' = the theme's quote form).
		'promotions_shop'       => 'sale',
		'promotions_shop_title' => __( 'On sale now', 'dns-theme-v4' ),
		'promotions_shop_text'  => __( 'Water care, chemicals and accessories at sale prices, while supplies last.', 'dns-theme-v4' ),
		'promotions_terms'      => __( 'While supplies last.', 'dns-theme-v4' ) . "\n" . __( 'Cannot be combined with other offers.', 'dns-theme-v4' ) . "\n" . __( 'Certain restrictions may apply; contact the store for details.', 'dns-theme-v4' ),

		// Design.
		'palette'             => 'brand',
		'color_mode'          => 'light',
		'mode_toggle'         => 1,
		'font_pair'           => 'luxe',
		'radius'              => 'soft',
		'color_primary'       => dns_v4_legacy( 'color_primary', '#006a7a' ),
		'color_accent'        => dns_v4_legacy( 'color_accent', '#c1481f' ),
		'color_ink'           => dns_v4_legacy( 'color_footer_bg', '#0f2e33' ),
		'color_surface'       => dns_v4_legacy( 'color_bg', '#f5f7f3' ),

		// Hero.
		'hero_title'          => __( 'Your private resort, delivered to the backyard.', 'dns-theme-v4' ),
		'hero_subtitle'       => dns_v4_legacy( 'hero_subtitle', __( 'A hot tub is an investment in your health and your family’s happiness. Shop local for honest advice, help with financing, and delivery, setup and water care with every purchase.', 'dns-theme-v4' ) ),
		// The hero's one action is the finder; a quote button there is optional.
		'hero_cta_text'       => '',
		'hero_cta2_text'      => __( 'Find My Perfect Hot Tub, Fast', 'dns-theme-v4' ),
		'hero_cta2_link'      => '#finder',
		'hero_media_type'     => dns_v4_legacy( 'hero_media_type', 'image' ),
		'hero_image'          => (int) dns_v4_legacy( 'hero_bg_image', 0 ),
		'hero_video'          => (int) dns_v4_legacy( 'hero_bg_video', 0 ),
		'hero_slides'         => $slides,
		'hero_form_title'     => __( 'Let’s build your dream backyard', 'dns-theme-v4' ),
		'hero_form_text'      => __( 'Tell us what you’re dreaming of for your backyard and a local expert will help you plan it.', 'dns-theme-v4' ),

		// Home sections.
		'home_order'          => implode( ',', array_keys( dns_v4_home_sections() ) ),
		'home_disabled'       => array(),
		'trust_items'         => array(
			array( 'icon' => 'shield', 'text' => __( 'Authorized Hot Spring® dealer', 'dns-theme-v4' ) ),
			array( 'icon' => 'heart', 'text' => __( 'Locally owned — not a big-box store', 'dns-theme-v4' ) ),
			array( 'icon' => 'dollar', 'text' => __( 'We’ll help with financing', 'dns-theme-v4' ) ),
			array( 'icon' => 'wrench', 'text' => __( 'Factory-trained service team', 'dns-theme-v4' ) ),
		),
		'why_title'           => __( 'The dealer that stays with you after delivery day.', 'dns-theme-v4' ),
		'why_text'            => __( 'A hot tub is an investment in your health, your backyard and your family’s happiness. We make it easy — honest advice, help with financing, and a locally owned team that keeps your water perfect for years.', 'dns-theme-v4' ),
		'why_card_title'      => __( 'We’ll help with financing', 'dns-theme-v4' ),
		'why_card_text'       => __( 'Flexible payment plans that fit your monthly budget — just ask.', 'dns-theme-v4' ),
		'why_card_cta'        => __( 'See my payment options', 'dns-theme-v4' ),
		'why_items'           => array(
			array( 'icon' => 'heart', 'title' => __( 'Shop local, not big-box', 'dns-theme-v4' ), 'text' => __( 'Real advice from a locally owned business, not a big-box aisle — and a team that’s still here long after delivery day.', 'dns-theme-v4' ) ),
			array( 'icon' => 'truck', 'title' => __( 'White-glove delivery', 'dns-theme-v4' ), 'text' => __( 'Site check, crane or dolly delivery, electrical guidance and first fill — handled.', 'dns-theme-v4' ) ),
			array( 'icon' => 'sparkle', 'title' => __( 'Water care for life', 'dns-theme-v4' ), 'text' => __( 'Free water testing in store, plus the chemicals and advice to keep it crystal clear.', 'dns-theme-v4' ) ),
			array( 'icon' => 'wrench', 'title' => __( 'Local service team', 'dns-theme-v4' ), 'text' => __( 'Factory-certified technicians who answer the phone — and show up.', 'dns-theme-v4' ) ),
		),
		'offer_title'         => dns_v4_legacy_offer_title(),
		'offer_text'          => __( 'Event pricing on select showroom and floor models. Lock in your price with a no-obligation quote before it ends.', 'dns-theme-v4' ),
		'offer_end'           => '',
		'offer_image'         => (int) dns_v4_legacy( 'hero_right_image', 0 ),
		'offer_cta_text'      => __( 'Claim event pricing', 'dns-theme-v4' ),
		'offer_cta_link'      => '',
		'offer_cta2_text'     => __( 'See floor models', 'dns-theme-v4' ),
		'offer_cta2_link'     => '',
		'testimonials'        => array(
			array( 'quote' => __( 'They answered every question, helped us sort out financing and never pushed. Delivery crew was in and out in an hour and the water has been perfect ever since.', 'dns-theme-v4' ), 'name' => __( 'The Andersons', 'dns-theme-v4' ), 'meta' => __( 'Highlife® Envoy owners', 'dns-theme-v4' ) ),
			array( 'quote' => __( 'No pressure at all. They asked how we’d actually use it and pointed us to a smaller, cheaper tub that fits us perfectly.', 'dns-theme-v4' ), 'name' => __( 'Megan R.', 'dns-theme-v4' ), 'meta' => __( 'Hot Spot® Relay owner', 'dns-theme-v4' ) ),
			array( 'quote' => __( 'Service is the real difference. A sensor failed in February and a tech was here two days later.', 'dns-theme-v4' ), 'name' => __( 'Tom & Jess K.', 'dns-theme-v4' ), 'meta' => __( 'Limelight® Pulse owners', 'dns-theme-v4' ) ),
		),
		'cta_title'           => __( 'Ready to feel the difference?', 'dns-theme-v4' ),
		'stories_title'       => __( 'Neighbors who made the switch.', 'dns-theme-v4' ),
		'stories_text'        => __( 'Real owners from towns near you, in their own words.', 'dns-theme-v4' ),
		'cta_text'            => __( 'Get pricing, current promotions and a free backyard consultation. No pressure — just straight answers.', 'dns-theme-v4' ),

		// Financing (see inc/financing.php).
		'financing_enabled'   => 1,
		'financing_title'     => __( 'Invest in wellness. Invest in the people you love.', 'dns-theme-v4' ),
		'financing_text'      => __( 'Deeper sleep, less stress, soothing hydrotherapy for tired muscles — and more unplugged time together. Choose what you’d like to finance and see how it can fit your monthly budget.', 'dns-theme-v4' ),
		'financing_benefits'  => __( "Melt away stress and sleep more soundly\nEase sore muscles and joints with warm hydrotherapy\nMake more screen-free time for family and friends", 'dns-theme-v4' ),
		'financing_cta'       => __( 'See my payment options', 'dns-theme-v4' ),
		'financing_products'  => dns_v4_finance_default_products(),
		'financing_terms'     => '12, 24, 36, 48, 60, 72',
		'financing_default_term' => 60,
		'financing_apr'       => '7.99',
		'financing_rules'     => array(),
		'financing_disclaimer' => __( 'Estimate for illustration only. Actual rate, term and payment depend on credit approval and lender terms. Taxes, delivery and installation not included.', 'dns-theme-v4' ),

		// Forms (a form shortcode each; blank = a phone / email note instead) and pop-ups.
		'form_slideout'       => '',
		'form_popup'          => '',
		'form_hero'           => '',
		'quiz_form'           => '',
		'form_default'        => '',
		'form_talk'           => '',
		'gf_native'           => 1,
		'quote_label'         => __( 'Explore My Options', 'dns-theme-v4' ),
		'sticky_mobile_bar'   => 1,
		'floating_quote'      => 1,
		'exit_popup'          => 1,
		'exit_title'          => __( 'Before you go — get the 2026 Hot Tub Buyer’s Guide', 'dns-theme-v4' ),
		'exit_text'           => __( 'Plus current showroom pricing and this month’s promotions, sent straight to your inbox.', 'dns-theme-v4' ),
		'exit_image'          => (int) dns_v4_legacy( 'hero_right_image', 0 ),
		'quiz_title'          => __( 'Find your perfect hot tub in 60 seconds', 'dns-theme-v4' ),
		'quiz_text'           => __( 'Answer four quick questions and we’ll match you with the models that fit your space, your crew and your budget.', 'dns-theme-v4' ),

		// Store.
		'quote_unpriced'      => 1,
		'shop_buy_mode'       => 'cart',
		'mini_cart'           => 1,
		'free_ship_threshold' => 75,
		'shop_per_page'       => 12,
	);

	$cache[ $locale ] = $defaults;
	return $defaults;
}

/**
 * Default option values in the site's default (source) language — what the
 * Theme Settings screen shows and saves, whatever the admin's own language,
 * so WPML String Translation always receives source-language originals.
 *
 * @return array
 */
function dns_v4_source_defaults() {
	static $source = null;
	$locale = dns_v4_default_locale();
	if ( determine_locale() === $locale ) {
		return dns_v4_defaults();
	}
	if ( null === $source ) {
		$switched = switch_to_locale( $locale );
		$source   = dns_v4_defaults();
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
function dns_v4_opt( $key ) {
	// Homepage content lives on the homepage itself (inc/admin/home-meta.php).
	$home = dns_v4_home_meta();
	if ( array_key_exists( $key, $home ) && in_array( $key, dns_v4_home_keys(), true ) ) {
		return dns_v4_localize_default( $key, dns_v4_unretire( $key, $home[ $key ] ) );
	}
	static $cache = array();
	$lang = dns_v4_lang_key( 'opts' );
	if ( ! isset( $cache[ $lang ] ) ) {
		$saved          = get_option( 'dns_v4_options', array() );
		$cache[ $lang ] = is_array( $saved ) ? $saved : array();
	}
	if ( array_key_exists( $key, $cache[ $lang ] ) ) {
		return dns_v4_localize_default( $key, dns_v4_unretire( $key, $cache[ $lang ][ $key ] ) );
	}
	$defaults = dns_v4_defaults();
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Theme option as stored, in the default (source) language — for the Theme
 * Options screen.
 *
 * @param string $key Key.
 * @return mixed
 */
function dns_v4_opt_source( $key ) {
	static $saved = null;
	if ( null === $saved ) {
		$saved = dns_v4_in_lang(
			dns_v4_default_lang(),
			function () {
				return get_option( 'dns_v4_options', array() );
			}
		);
	}
	if ( is_array( $saved ) && array_key_exists( $key, $saved ) ) {
		return dns_v4_unretire( $key, $saved[ $key ], true );
	}
	$defaults = dns_v4_source_defaults();
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Sample text the theme no longer uses, per option: saved values that still
 * match it were never changed by the dealer. Kept in the source language
 * (English), exactly as the old defaults read.
 *
 * - Reply-time promises ("within one business hour") were dropped: leads also
 *   arrive at night, and a broken promise upsets the dealer's customer.
 * - The quote button became "Explore My Options", and the hero's one action is
 *   the finder (its second "Get My Price" button was removed).
 * - "Get today’s best price" (hero form headline) was dropped: it pushes visitors to buy today, the
 *   opposite of no pressure. The hero form is about planning a dream backyard.
 * - Wet-test / test-soak copy was replaced with buy-local, financing and
 *   wellness messages (dealers don't want to drive more test soaks).
 *
 * @return array Option key => list of retired sample values.
 */
function dns_v4_retired_defaults() {
	return array(
		'quote_label'    => array( 'Get My Price' ),
		'promotions_intro' => array( 'Current sales, financing offers and in-store events from your local team. Every offer has a clear end date, so you always know how long you have.' ),
		'hero_cta_text'  => array( 'Get My Price' ),
		'hero_cta2_text' => array( 'Find My Hot Tub' ),
		'hero_subtitle'  => array(
			'Wet-test real spas in our showroom and get delivery, setup, and water care built into every purchase.',
			'Try real spas in our showroom and get delivery, setup, and water care built into every purchase.',
		),
		'hero_form_title' => array( 'Get today’s best price' ),
		'hero_form_text' => array(
			'Tell us what you’re looking for — a local expert replies within one business hour.',
			'Tell us what you’re looking for and a local expert will be in touch.',
		),
		'why_text'       => array( 'Buying a hot tub is a 15-year decision. We make it easy — honest advice, no-pressure wet tests, and a local team that keeps your water perfect for years.' ),
	);
}

/**
 * Retired sample rows inside list options (trust bar, why-us, testimonials).
 *
 * A saved row whose fields still all match 'old' is a sample the dealer never
 * changed; those fields (and the icon, if the row has one) are taken from the
 * default row that has 'new' => array( field, source-language value ). The
 * rest of the row, and every other row, stays as saved.
 *
 * @return array Option key => list of array( 'old' => array, 'new' => array( field, value ) ).
 */
function dns_v4_retired_rows() {
	return array(
		'trust_items'  => array(
			array(
				'old' => array( 'text' => 'Wet-test before you buy' ),
				'new' => array( 'text', 'Locally owned — not a big-box store' ),
			),
		),
		'why_items'    => array(
			array(
				'old' => array(
					'title' => 'Wet-test in private suites',
					'text'  => 'Bring a swimsuit and feel the jets before you commit. Book a 30-minute private soak.',
				),
				'new' => array( 'title', 'Shop local, not big-box' ),
			),
		),
		'testimonials' => array(
			array(
				'old' => array( 'quote' => 'They let us wet-test three models before we picked one. Delivery crew was in and out in an hour and the water has been perfect ever since.' ),
				'new' => array( 'name', 'The Andersons' ),
			),
		),
	);
}

/**
 * Swap retired sample rows in a saved list for today's default rows.
 *
 * @param string $key    Option key.
 * @param array  $rows   Saved rows.
 * @param bool   $source Use source-language (English) defaults.
 * @return array
 */
function dns_v4_unretire_rows( $key, $rows, $source = false ) {
	$retired = dns_v4_retired_rows();
	if ( ! isset( $retired[ $key ] ) ) {
		return $rows;
	}
	$src = dns_v4_source_defaults();
	$cur = $source ? $src : dns_v4_defaults();
	if ( empty( $src[ $key ] ) || empty( $cur[ $key ] ) ) {
		return $rows;
	}
	foreach ( $rows as $i => $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		foreach ( $retired[ $key ] as $rule ) {
			$matches = true;
			foreach ( $rule['old'] as $field => $old ) {
				if ( ! isset( $row[ $field ] ) || $old !== $row[ $field ] ) {
					$matches = false;
					break;
				}
			}
			if ( ! $matches ) {
				continue;
			}
			// Find the replacement by its English value, then take it in the wanted language.
			foreach ( $src[ $key ] as $j => $default_row ) {
				if ( isset( $default_row[ $rule['new'][0] ], $cur[ $key ][ $j ] ) && $rule['new'][1] === $default_row[ $rule['new'][0] ] ) {
					$fields = array_keys( $rule['old'] );
					if ( isset( $row['icon'] ) ) {
						$fields[] = 'icon';
					}
					$rows[ $i ] = array_merge( $row, array_intersect_key( $cur[ $key ][ $j ], array_flip( $fields ) ) );
					break 2;
				}
			}
		}
	}
	return $rows;
}

/**
 * Swap a saved value that is still a retired sample for today's default, so
 * existing sites pick up copy changes without touching anything a dealer wrote.
 * Nothing is written to the database; saving the options screen stores the new text.
 *
 * @param string $key    Option key.
 * @param mixed  $value  Saved value.
 * @param bool   $source Return the source-language default (options screen) instead of the visitor's.
 * @return mixed
 */
function dns_v4_unretire( $key, $value, $source = false ) {
	if ( is_array( $value ) ) {
		return dns_v4_unretire_rows( $key, $value, $source );
	}
	$retired = dns_v4_retired_defaults();
	if ( ! is_string( $value ) || ! isset( $retired[ $key ] ) || ! in_array( $value, $retired[ $key ], true ) ) {
		return $value;
	}
	$defaults = $source ? dns_v4_source_defaults() : dns_v4_defaults();
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : $value;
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
function dns_v4_localize_default( $key, $value ) {
	if ( determine_locale() === dns_v4_default_locale() ) {
		return $value;
	}
	$source  = dns_v4_source_defaults();
	$current = dns_v4_defaults();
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
 * The page set as the site's homepage (0 when the homepage shows posts).
 *
 * @return int
 */
function dns_v4_home_page_id() {
	return 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
}

/**
 * Option keys edited on the homepage's edit screen.
 *
 * @return string[]
 */
function dns_v4_home_keys() {
	return array(
		'home_order', 'home_disabled', 'hero_layout', 'quiz_title', 'quiz_text', 'quiz_form',
		'hero_title', 'hero_subtitle', 'hero_cta_text', 'hero_cta2_text', 'hero_cta2_link',
		'hero_media_type', 'hero_image', 'hero_video', 'hero_form_title', 'hero_form_text', 'form_hero', 'hero_slides',
		'trust_items', 'why_title', 'why_text', 'why_items', 'why_card_title', 'why_card_text', 'why_card_cta',
		'offer_title', 'offer_text', 'offer_end', 'offer_image',
		'offer_cta_text', 'offer_cta_link', 'offer_cta2_text', 'offer_cta2_link',
		'testimonials', 'stories_title', 'stories_text', 'cta_title', 'cta_text',
	);
}

/**
 * Saved homepage content (`_dns_v4_home` meta on the homepage). Keys that
 * haven't been saved there yet fall through to Theme Settings / defaults.
 *
 * @return array
 */
function dns_v4_home_meta() {
	static $meta = null;
	if ( null === $meta ) {
		$id   = dns_v4_home_page_id();
		$meta = $id ? get_post_meta( $id, '_dns_v4_home', true ) : array();
		$meta = is_array( $meta ) ? $meta : array();
	}
	return $meta;
}

/**
 * Is this page the homepage (or, with WPML, a translation of it)?
 *
 * @param int $post_id Page ID.
 * @return bool
 */
function dns_v4_is_home_page( $post_id ) {
	$post_id = (int) $post_id;
	$front   = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	if ( ! $post_id || ! $front ) {
		return false;
	}
	if ( $post_id === $front ) {
		return true;
	}
	if ( ! dns_v4_is_multilingual() ) {
		return false;
	}
	$default = dns_v4_default_lang();
	$source  = (int) apply_filters( 'wpml_object_id', $post_id, 'page', false, $default );
	return $source && $source === (int) apply_filters( 'wpml_object_id', $front, 'page', false, $default );
}

/**
 * A homepage field as the homepage box should show it: what is saved on that
 * page, otherwise the theme default in the site's default language.
 *
 * @param string $key Field key.
 * @return mixed
 */
function dns_v4_home_source( $key ) {
	$id   = (int) get_the_ID();
	$meta = $id ? get_post_meta( $id, '_dns_v4_home', true ) : array();
	if ( is_array( $meta ) && array_key_exists( $key, $meta ) ) {
		return $meta[ $key ];
	}
	return dns_v4_opt_source( $key );
}

/**
 * Resolved design palette.
 *
 * @return array{primary:string,accent:string,ink:string,surface:string,on_accent:string,accent_ui:string}
 */
function dns_v4_palette() {
	$palettes = array(
		'brand'     => array(
			'primary' => dns_v4_legacy( 'color_primary', '#006a7a' ),
			'accent'  => dns_v4_legacy( 'color_accent', '#c1481f' ),
			'ink'     => dns_v4_legacy( 'color_footer_bg', '#0f2e33' ),
			'surface' => '#f6f4ef',
		),
		'midnight'  => array( 'primary' => '#1c3a52', 'accent' => '#c9a45c', 'ink' => '#0b1522', 'surface' => '#f7f4ee' ),
		'coastal'   => array( 'primary' => '#0b6e8f', 'accent' => '#ea6a2a', 'ink' => '#0c1f33', 'surface' => '#f4f8fa' ),
		'evergreen' => array( 'primary' => '#23503f', 'accent' => '#b56a34', 'ink' => '#12231c', 'surface' => '#f4f1ea' ),
		'custom'    => array(
			'primary' => dns_v4_opt( 'color_primary' ),
			'accent'  => dns_v4_opt( 'color_accent' ),
			'ink'     => dns_v4_opt( 'color_ink' ),
			'surface' => dns_v4_opt( 'color_surface' ),
		),
	);
	$key = dns_v4_opt( 'palette' );
	$p   = isset( $palettes[ $key ] ) ? $palettes[ $key ] : $palettes['brand'];

	// Button text on the accent: white or ink, whichever reads better. The button colour
	// (accent_ui) is then nudged away from that text until it reaches 4.5:1 (WCAG AA), so
	// "Explore My Options" and every accent button stay readable with any palette.
	$accent         = dns_v4_hex_to_rgb( $p['accent'] );
	$ink_rgb        = dns_v4_hex_to_rgb( $p['ink'] );
	$white          = array( 255, 255, 255 );
	$use_white      = dns_v4_contrast( $white, $accent ) >= dns_v4_contrast( $ink_rgb, $accent );
	$p['on_accent'] = $use_white ? '#ffffff' : $p['ink'];
	$p['accent_ui'] = vsprintf( '#%02x%02x%02x', dns_v4_readable( $p['accent'], $use_white ? $white : $ink_rgb, $use_white ? array( 0, 0, 0 ) : $white ) );
	return $p;
}

/**
 * Relative luminance (0–1) of a hex color.
 *
 * @param string $hex Hex color.
 * @return float
 */
function dns_v4_luminance( $hex ) {
	$rgb = dns_v4_hex_to_rgb( $hex );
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
function dns_v4_hex_to_rgb( $hex ) {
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
function dns_v4_fonts() {
	$pairs = array(
		'luxe'    => array( 'display' => '"Fraunces", Georgia, serif', 'body' => '"Inter", system-ui, sans-serif', 'google' => 'family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700' ),
		'modern'  => array( 'display' => '"Manrope", system-ui, sans-serif', 'body' => '"Inter", system-ui, sans-serif', 'google' => 'family=Manrope:wght@500;600;700;800&family=Inter:wght@400;500;600;700' ),
		'classic' => array( 'display' => '"Playfair Display", Georgia, serif', 'body' => '"Lato", system-ui, sans-serif', 'google' => 'family=Playfair+Display:wght@500;600;700&family=Lato:wght@400;700' ),
		'brand'   => array( 'display' => '"Montserrat", system-ui, sans-serif', 'body' => '"Inter", system-ui, sans-serif', 'google' => 'family=Montserrat:wght@500;600;700;800&family=Inter:wght@400;500;600;700' ),
	);
	$key = dns_v4_opt( 'font_pair' );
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
function dns_v4_mix( $hex, $target, $amount ) {
	$rgb = dns_v4_hex_to_rgb( $hex );
	foreach ( $rgb as $i => $c ) {
		$rgb[ $i ] = (int) round( $c + ( $target[ $i ] - $c ) * $amount );
	}
	return $rgb;
}

/**
 * Backgrounds each link (action) colour is used on, per colour mode. One
 * list feeds both the colours themselves (dns_v4_mode_tokens()) and the
 * contrast check run when the options are saved (inc/accessibility.php), so
 * the two can never disagree.
 *
 * @return array{light:array,dark:array} mode => token => label => RGB.
 */
function dns_v4_link_backgrounds() {
	$p     = dns_v4_palette();
	$ink   = dns_v4_hex_to_rgb( $p['ink'] );
	$black = array( 0, 0, 0 );
	$white = array( 255, 255, 255 );
	$brand = array(
		__( 'Primary-colour band', 'dns-theme-v4' )            => dns_v4_hex_to_rgb( $p['primary'] ),
		__( 'Lightened corner of a primary band', 'dns-theme-v4' ) => dns_v4_mix( $p['primary'], $white, 0.15 ),
	);
	return array(
		'light' => array(
			'action-text'  => array(
				__( 'Page', 'dns-theme-v4' )         => $white,
				__( 'Tinted band', 'dns-theme-v4' )  => dns_v4_hex_to_rgb( $p['surface'] ),
			),
			'action-deep'  => array(
				__( 'Dark section', 'dns-theme-v4' )              => $ink,
				__( 'Tinted card in a dark section', 'dns-theme-v4' ) => dns_v4_mix( $p['ink'], $white, 0.1 ),
			),
			'action-brand' => $brand,
		),
		'dark'  => array(
			'action-text'  => array(
				__( 'Card', 'dns-theme-v4' )        => dns_v4_mix( $p['ink'], $white, 0.06 ),
				__( 'Page', 'dns-theme-v4' )        => dns_v4_mix( $p['ink'], $black, 0.38 ),
				__( 'Tinted band', 'dns-theme-v4' ) => dns_v4_mix( $p['ink'], $black, 0.18 ),
			),
			'action-deep'  => array(
				__( 'Dark section', 'dns-theme-v4' )              => dns_v4_mix( $p['ink'], $black, 0.55 ),
				__( 'Tinted card in a dark section', 'dns-theme-v4' ) => dns_v4_mix( $p['ink'], $white, 0.1 ),
			),
			'action-brand' => $brand,
		),
	);
}

/**
 * CSS variable sets for light and dark mode, derived from the active palette
 * so every palette (including Custom) gets a matching dark theme.
 *
 * Tokens: text, deep (dark sections), line (borders), card (bg-white),
 * page (body), surface (tinted bands), primary-text (links/eyebrows),
 * action-text (text links in the accent "action" color), action-card (the
 * same on a white/tinted card inside a dark section), action-deep /
 * action-brand (links on dark bg-ink and on primary-colour sections; app.css
 * swaps them in). Every action colour reaches 4.5:1 (WCAG AA) on all the
 * backgrounds dns_v4_link_backgrounds() lists for it.
 *
 * @return array{light:array,dark:array}
 */
function dns_v4_mode_tokens() {
	static $cache = array();
	$p   = dns_v4_palette();
	$key = md5( wp_json_encode( $p ) );
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$ink       = dns_v4_hex_to_rgb( $p['ink'] );
	$black     = array( 0, 0, 0 );
	$white     = array( 255, 255, 255 );
	$dark_card = dns_v4_mix( $p['ink'], $white, 0.06 );
	$bgs       = dns_v4_link_backgrounds();
	$links     = function ( $mode, $toward ) use ( $p, $bgs, $white ) {
		$text = dns_v4_readable( $p['accent'], array_values( $bgs[ $mode ]['action-text'] ), $toward );
		return array(
			'action-text'  => $text,
			'action-card'  => $text,
			'action-deep'  => dns_v4_readable( $p['accent'], array_values( $bgs[ $mode ]['action-deep'] ), $white ),
			'action-brand' => dns_v4_readable( $p['accent'], array_values( $bgs[ $mode ]['action-brand'] ), $white ),
		);
	};
	$cache[ $key ] = array(
		'light' => array(
			'text'         => $ink,
			'deep'         => $ink,
			'line'         => $ink,
			'card'         => $white,
			'page'         => $white,
			'surface'      => dns_v4_hex_to_rgb( $p['surface'] ),
			'primary-text' => dns_v4_hex_to_rgb( $p['primary'] ),
			// Faintest allowed grey (text-ink/…) and white (text-white/…) text: tailwind.config.js
			// raises any lower opacity to these, so muted text always reaches 4.5:1.
			'text-min'     => dns_v4_min_alpha( $ink, array( $white, dns_v4_hex_to_rgb( $p['surface'] ) ) ),
			'white-min'    => dns_v4_min_alpha( $white, array( $ink, dns_v4_mix( $p['ink'], $white, 0.1 ), dns_v4_hex_to_rgb( $p['primary'] ) ) ),
		) + $links( 'light', $ink ),
		'dark'  => array(
			'text'         => dns_v4_mix( $p['surface'], $white, 0.5 ),
			'deep'         => dns_v4_mix( $p['ink'], $black, 0.55 ),
			'line'         => $white,
			'card'         => $dark_card,
			'page'         => dns_v4_mix( $p['ink'], $black, 0.38 ),
			'surface'      => dns_v4_mix( $p['ink'], $black, 0.18 ),
			'primary-text' => dns_v4_mix( $p['primary'], $white, 0.5 ),
			'text-min'     => dns_v4_min_alpha( dns_v4_mix( $p['surface'], $white, 0.5 ), array( $dark_card, dns_v4_mix( $p['ink'], $black, 0.38 ), dns_v4_mix( $p['ink'], $black, 0.18 ) ) ),
			'white-min'    => dns_v4_min_alpha( $white, array( dns_v4_mix( $p['ink'], $black, 0.55 ), dns_v4_mix( $p['ink'], $white, 0.1 ), dns_v4_hex_to_rgb( $p['primary'] ) ) ),
		) + $links( 'dark', $white ),
	);
	return $cache[ $key ];
}

/**
 * Lowest opacity at which $fg text, blended onto each background, still
 * reaches 4.5:1 on all of them (1 when even full opacity can't).
 *
 * @param int[]   $fg  Text RGB.
 * @param int[][] $bgs Background RGBs.
 * @return float
 */
function dns_v4_min_alpha( $fg, $bgs ) {
	for ( $a = 0.30; $a <= 1.0001; $a += 0.01 ) {
		$ok = true;
		foreach ( $bgs as $b ) {
			$mix = array();
			foreach ( $fg as $i => $c ) {
				$mix[] = (int) round( $c * $a + $b[ $i ] * ( 1 - $a ) );
			}
			if ( dns_v4_contrast( $mix, $b ) < 4.5 ) {
				$ok = false;
				break;
			}
		}
		if ( $ok ) {
			return min( 1, round( $a + 0.01, 2 ) ); // A hair of margin for rounding in browsers.
		}
	}
	return 1;
}

/**
 * WCAG contrast ratio between two RGB colours (1 to 21).
 *
 * @param int[] $a RGB.
 * @param int[] $b RGB.
 * @return float
 */
function dns_v4_contrast( $a, $b ) {
	$la = dns_v4_luminance( vsprintf( '%02x%02x%02x', $a ) );
	$lb = dns_v4_luminance( vsprintf( '%02x%02x%02x', $b ) );
	return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
}

/**
 * A color mixed toward $toward in small steps until it reaches a 4.5:1
 * contrast ratio (WCAG AA for text) on every background given.
 *
 * Guaranteed floor: when no mix passes (an unusual palette, e.g. a light
 * ink colour), it returns black or white, whichever reads better on the
 * hardest background. On any single background one of the two always
 * reaches at least 4.58:1, so a link is never shipped below AA there.
 *
 * @param string      $hex    Base color.
 * @param int[]|int[][] $bg   Background RGB, or a list of them.
 * @param int[]       $toward RGB to mix toward (ink on light, white on dark).
 * @return int[] RGB.
 */
function dns_v4_readable( $hex, $bg, $toward ) {
	$bgs   = is_array( reset( $bg ) ) ? array_values( $bg ) : array( $bg );
	$worst = function ( $rgb ) use ( $bgs ) {
		$min = 21;
		foreach ( $bgs as $b ) {
			$min = min( $min, dns_v4_contrast( $rgb, $b ) );
		}
		return $min;
	};
	for ( $amount = 0; $amount <= 1.0001; $amount += 0.05 ) {
		$rgb = dns_v4_mix( $hex, $toward, min( 1, $amount ) );
		if ( $worst( $rgb ) >= 4.5 ) {
			return $rgb;
		}
	}
	$black = array( 0, 0, 0 );
	$white = array( 255, 255, 255 );
	return $worst( $black ) >= $worst( $white ) ? $black : $white;
}

// Every optional content type starts switched off on a new install. Sites that were already running
// keep what they had: FAQs, Locations and Promotions used to be on unless switched off, so those
// values are saved once (an existing site is one that already has theme or previous-theme settings).
add_action(
	'after_setup_theme',
	function () {
		if ( get_option( 'dns_v4_ct_off_by_default' ) ) {
			return;
		}
		update_option( 'dns_v4_ct_off_by_default', 1, false );
		$existing = get_option( 'dns_v4_options', null );
		if ( ! is_array( $existing ) && ! is_array( get_option( 'dsn_options', null ) ) ) {
			return; // New install: they stay off until the dealer turns them on.
		}
		$saved = is_array( $existing ) ? $existing : array();
		foreach ( array( 'faq_enabled', 'locations_enabled', 'promotions_enabled' ) as $key ) {
			if ( ! array_key_exists( $key, $saved ) ) {
				$saved[ $key ] = 1;
			}
		}
		update_option( 'dns_v4_options', $saved );
	},
	0
);
