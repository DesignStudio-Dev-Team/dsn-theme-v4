<?php
/**
 * Theme Settings (top-level admin menu).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a setting (or a whole group of settings) in use on this site? Settings for things that
 * are not there are left out of Theme Settings altogether, so the screens only show what can
 * matter: a field or group with 'requires' => token is shown only when the token is true.
 * Tokens: 'woocommerce', 'multilingual', 'gravityforms', or the key of an on/off setting
 * (e.g. 'portfolio_enabled'). An array needs all of them.
 *
 * @param array $def Field or group definition.
 * @return bool
 */
function dns_v4_setting_available( $def ) {
	if ( empty( $def['requires'] ) ) {
		return true;
	}
	foreach ( (array) $def['requires'] as $token ) {
		switch ( $token ) {
			case 'woocommerce':
				$ok = class_exists( 'WooCommerce' );
				break;
			case 'multilingual':
				$ok = dns_v4_is_multilingual();
				break;
			case 'gravityforms':
				$ok = class_exists( 'GFAPI' );
				break;
			case 'faq_enabled':
				// The DSN FAQ plugin has its own settings page, so the theme's FAQ settings are left out.
				$ok = ! defined( 'DSNFAQ_VERSION' ) && (bool) dns_v4_opt( 'faq_enabled' );
				break;
			default:
				$ok = (bool) dns_v4_opt( (string) $token );
		}
		if ( ! $ok ) {
			return false;
		}
	}
	return true;
}

/**
 * Options schema grouped by tab.
 *
 * @return array
 */
function dns_v4_options_schema() {
	$c = dns_v4_choices();
	return array(
		'general' => array(
			'label'  => __( 'General', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-options',
			'desc'   => __( 'Your business details: phone, address, hours and social links. They appear in the header, footer, contact blocks and search results. Your email is never shown on the website.', 'dns-theme-v4' ),
			'fields' => array(
				'sec_contact'        => array( 'type' => 'heading', 'label' => __( 'Contact details', 'dns-theme-v4' ) ),
				'phone'              => array( 'type' => 'text', 'label' => __( 'Phone', 'dns-theme-v4' ) ),
				'email'              => array( 'type' => 'text', 'label' => __( 'Email (private: used for notifications, never shown on the website, so it can’t be harvested for spam)', 'dns-theme-v4' ) ),
				'address_line1'      => array( 'type' => 'text', 'label' => __( 'Main address, line 1 (top bar, footer and search results)', 'dns-theme-v4' ) ),
				'address_line2'      => array( 'type' => 'text', 'label' => __( 'Main address, line 2 (city, state, ZIP)', 'dns-theme-v4' ) ),
				'map_url'            => array( 'type' => 'url', 'label' => __( 'Directions link (blank = Google Maps search)', 'dns-theme-v4' ) ),
				'hours'              => array( 'type' => 'textarea', 'label' => __( 'Showroom hours', 'dns-theme-v4' ) ),
				'sec_proof'          => array( 'type' => 'heading', 'label' => __( 'Trust boxes & “Why shop with us”', 'dns-theme-v4' ) ),
				'show_trust_boxes'   => array( 'type' => 'checkbox', 'label' => __( 'Show the three trust boxes (authorized dealer, locally owned, financing) on lead pages and product pages', 'dns-theme-v4' ) ),
				'show_why_block'     => array( 'type' => 'checkbox', 'label' => __( 'Show the “Why shop with us” block (photo, benefits and financing card) under lead pages and quote-style products', 'dns-theme-v4' ) ),
				'sec_social'         => array( 'type' => 'heading', 'label' => __( 'Social links', 'dns-theme-v4' ) ),
				'social_facebook'    => array( 'type' => 'url', 'label' => 'Facebook' ),
				'social_instagram'   => array( 'type' => 'url', 'label' => 'Instagram' ),
				'social_youtube'     => array( 'type' => 'url', 'label' => 'YouTube' ),
				'social_pinterest'   => array( 'type' => 'url', 'label' => 'Pinterest' ),
				'social_google'      => array( 'type' => 'url', 'label' => __( 'Google Business', 'dns-theme-v4' ) ),
			),
		),
		'design' => array(
			'label'  => __( 'Design', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-options-design',
			'desc'   => __( 'Colors, fonts and corners. Light and dark mode both follow these.', 'dns-theme-v4' ),
			'fields' => array(
				'sec_colors'      => array( 'type' => 'heading', 'label' => __( 'Colors', 'dns-theme-v4' ) ),
				'color_mode'      => array( 'type' => 'cards', 'label' => __( 'Color mode', 'dns-theme-v4' ), 'options' => $c['color_mode'] ),
				'mode_toggle'     => array( 'type' => 'checkbox', 'label' => __( 'Let visitors switch light / dark (sun & moon button, remembered per visitor)', 'dns-theme-v4' ) ),
				'palette'         => array( 'type' => 'palette', 'label' => __( 'Color palette (each has a matching dark version)', 'dns-theme-v4' ), 'options' => $c['palette'] ),
				'color_primary'   => array( 'type' => 'color', 'label' => __( 'Custom: primary', 'dns-theme-v4' ), 'show_if' => array( 'palette' => 'custom' ) ),
				'color_accent'    => array( 'type' => 'color', 'label' => __( 'Custom: accent (buttons)', 'dns-theme-v4' ), 'show_if' => array( 'palette' => 'custom' ) ),
				'color_ink'       => array( 'type' => 'color', 'label' => __( 'Custom: ink (text & dark sections)', 'dns-theme-v4' ), 'show_if' => array( 'palette' => 'custom' ) ),
				'color_surface'   => array( 'type' => 'color', 'label' => __( 'Custom: surface (tinted sections)', 'dns-theme-v4' ), 'show_if' => array( 'palette' => 'custom' ) ),
				'sec_fonts'       => array( 'type' => 'heading', 'label' => __( 'Fonts & shapes', 'dns-theme-v4' ) ),
				'font_pair'       => array( 'type' => 'select', 'label' => __( 'Typography', 'dns-theme-v4' ), 'options' => $c['font_pair'] ),
				'radius'          => array( 'type' => 'select', 'label' => __( 'Corner style', 'dns-theme-v4' ), 'options' => $c['radius'] ),
				'sec_banners'     => array( 'type' => 'heading', 'label' => __( 'Top banners', 'dns-theme-v4' ) ),
				'banner_style'    => array( 'type' => 'select', 'label' => __( 'Look of the title banner at the top of inner pages', 'dns-theme-v4' ), 'desc' => __( 'Classic keeps each page’s own look. The others give every page, the shop, FAQs, Promotions, Portfolio, Videos, Locations and Careers the same dark, light, gradient, aurora or water banner. One page or item can pick its own in the Header box beside the editor.', 'dns-theme-v4' ), 'options' => $c['banner_style'] ),
				'banner_ripple'   => array( 'type' => 'checkbox', 'label' => __( 'Ripples follow the mouse on top banners (every look; Water always has them)', 'dns-theme-v4' ), 'desc' => __( 'Soft rings spread from the pointer, or from a tap, and fade away. They stand still for visitors who ask for reduced motion.', 'dns-theme-v4' ) ),
				'banner_height'   => array( 'type' => 'select', 'label' => __( 'Banner height', 'dns-theme-v4' ), 'desc' => __( 'Compact is as tall as the title and text. The others make the banner taller, with the text centred. A single page can pick its own.', 'dns-theme-v4' ), 'options' => $c['banner_height'] ),
				'banner_color_1'  => array( 'type' => 'color', 'label' => __( 'Custom gradient: first colour', 'dns-theme-v4' ), 'show_if' => array( 'banner_style' => 'gradient' ) ),
				'banner_color_2'  => array( 'type' => 'color', 'label' => __( 'Custom gradient: second colour', 'dns-theme-v4' ), 'show_if' => array( 'banner_style' => 'gradient' ) ),
				'banner_angle'    => array( 'type' => 'select', 'label' => __( 'Custom gradient: direction', 'dns-theme-v4' ), 'options' => $c['banner_angle'], 'show_if' => array( 'banner_style' => 'gradient' ) ),
				'banner_image'    => array( 'type' => 'media', 'label' => __( 'Custom picture', 'dns-theme-v4' ), 'desc' => __( 'A wide photo works best (at least 1600 pixels across). It is darkened so the title stays readable. Without a picture, the banner is the deep dark look.', 'dns-theme-v4' ), 'show_if' => array( 'banner_style' => 'image' ) ),
				'banner_overlay'  => array( 'type' => 'select', 'label' => __( 'Custom picture: darkening', 'dns-theme-v4' ), 'options' => $c['banner_overlay'], 'show_if' => array( 'banner_style' => 'image' ) ),
			),
		),
		'header' => array(
			'label'  => __( 'Header & Footer', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-options-header',
			'desc'   => __( 'The logo, how the top of every page looks, and the footer. Notification bars are managed on their own page below.', 'dns-theme-v4' ),
			'fields' => array(
				'sec_header'           => array( 'type' => 'heading', 'label' => __( 'Header', 'dns-theme-v4' ) ),
				'header_layout'        => array( 'type' => 'cards', 'label' => __( 'Header', 'dns-theme-v4' ), 'options' => $c['header_layout'] ),
				'nav_source'           => array( 'type' => 'select', 'label' => __( 'Main navigation', 'dns-theme-v4' ), 'options' => $c['nav_source'] ),
				'header_overlay_on'    => array( 'type' => 'checks', 'label' => __( 'Transparent header on', 'dns-theme-v4' ), 'desc' => __( 'The Cinematic header sits see-through over a dark picture or banner at the top of the page, and turns solid when the visitor scrolls. Tick the kinds of page that start with such a banner. On a page whose top is light it turns solid by itself. A single page can choose its own header in the Header box beside the editor.', 'dns-theme-v4' ), 'options' => dns_v4_header_contexts() ),
				'header_gradient'      => array( 'type' => 'select', 'label' => __( 'Dark fade behind the transparent header', 'dns-theme-v4' ), 'desc' => __( 'A shade that runs from the top of the header and fades out at the bottom, so the white logo and menu stay readable over any picture or video. It shows only while the header is see-through. A single page can pick its own in the Header box beside the editor.', 'dns-theme-v4' ), 'options' => $c['header_gradient'] ),
				'header_sticky'        => array( 'type' => 'checkbox', 'label' => __( 'Sticky header', 'dns-theme-v4' ) ),
				'sec_logo'             => array( 'type' => 'heading', 'label' => __( 'Logo', 'dns-theme-v4' ) ),
				'logo_id'              => array( 'type' => 'media', 'label' => __( 'Logo', 'dns-theme-v4' ) ),
				'logo_light_id'        => array( 'type' => 'media', 'label' => __( 'Logo for dark backgrounds (optional — otherwise the logo is shown in white)', 'dns-theme-v4' ) ),
				'logo_height'          => array( 'type' => 'logosize', 'label' => __( 'Logo size on computers & tablets', 'dns-theme-v4' ), 'desc' => __( 'Drag to make the logo bigger or smaller. The preview shows it at the real size, in the header and on a dark background.', 'dns-theme-v4' ) ),
				'logo_height_mobile'   => array( 'type' => 'logosize', 'device' => 'phone', 'min' => 16, 'max' => 100, 'label' => __( 'Logo size on phones', 'dns-theme-v4' ), 'desc' => __( 'Set separately from the computer size, so a wide logo can be smaller on a small screen. The preview shows the phone header at the real size.', 'dns-theme-v4' ) ),
				'sec_topbar'           => array( 'type' => 'heading', 'label' => __( 'Top bar', 'dns-theme-v4' ) ),
				'topbar'               => array( 'type' => 'checkbox', 'label' => __( 'Top bar with phone & address', 'dns-theme-v4' ) ),
				'topbar_social'        => array( 'type' => 'checkbox', 'label' => __( 'Show social icons in the top bar', 'dns-theme-v4' ), 'show_if' => array( 'topbar' => '1' ) ),
				'promo_bar_enabled'    => array( 'type' => 'checkbox', 'label' => __( 'Rotating promotion bar in the top bar — the messages below take turns on the left, followed by your address and hours', 'dns-theme-v4' ), 'show_if' => array( 'topbar' => '1' ) ),
				'promo_bar_interval'   => array( 'type' => 'number', 'label' => __( 'Promotion bar: seconds each message stays (2–60)', 'dns-theme-v4' ), 'show_if' => array( 'topbar' => '1', 'promo_bar_enabled' => '1' ) ),
				'promo_messages'       => array( 'type' => 'repeater', 'dynamic' => true, 'rows' => 10, 'add' => __( 'Add message', 'dns-theme-v4' ), 'label' => __( 'Promotion messages — they take turns in the top bar. The link is optional and makes the message clickable.', 'dns-theme-v4' ), 'sub' => array( 'message' => 'text*:Message (e.g. Free delivery on every spa this month)', 'link' => 'url*:Link, optional (e.g. https://…/promotions)' ), 'show_if' => array( 'topbar' => '1', 'promo_bar_enabled' => '1' ) ),
				'sec_footer'           => array( 'type' => 'heading', 'label' => __( 'Footer', 'dns-theme-v4' ) ),
				'footer_layout'        => array( 'type' => 'cards', 'label' => __( 'Footer', 'dns-theme-v4' ), 'options' => $c['footer_layout'] ),
				'footer_tagline'       => array( 'type' => 'textarea', 'label' => __( 'Footer tagline', 'dns-theme-v4' ) ),
			),
		),
		'shop' => array(
			'requires' => 'woocommerce',
			'label'  => __( 'Shop', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-options-shop',
			'desc'   => __( 'How products, categories and the cart look and behave (WooCommerce).', 'dns-theme-v4' ),
			'fields' => array(
				'sec_shop_layouts'      => array( 'type' => 'heading', 'label' => __( 'Layouts', 'dns-theme-v4' ) ),
				'card_style'            => array( 'type' => 'cards', 'label' => __( 'Product cards', 'dns-theme-v4' ), 'options' => $c['card_style'] ),
				'shop_layout'           => array( 'type' => 'cards', 'label' => __( 'Shop & category pages', 'dns-theme-v4' ), 'options' => $c['shop_layout'] ),
				'product_layout'        => array( 'type' => 'cards', 'label' => __( 'Product page', 'dns-theme-v4' ), 'options' => $c['product_layout'] ),
				'sec_cart'              => array( 'type' => 'heading', 'label' => __( 'Cart & ordering', 'dns-theme-v4' ) ),
				'shop_buy_mode'         => array( 'type' => 'select', 'label' => __( 'Main button on products', 'dns-theme-v4' ), 'options' => $c['shop_buy_mode'], 'desc' => __( 'What the button on every priced product does. A product can use the other one: open the product and pick its Main button under “specs & selling”.', 'dns-theme-v4' ), 'requires' => 'woocommerce' ),
				'quote_unpriced'        => array( 'type' => 'checkbox', 'label' => __( 'Products without a price are sold by quote (show the quote button instead of Add to cart)', 'dns-theme-v4' ), 'requires' => 'woocommerce' ),
				'mini_cart'             => array( 'type' => 'checkbox', 'label' => __( 'Slide-out cart drawer', 'dns-theme-v4' ), 'requires' => 'woocommerce' ),
				'free_ship_threshold'   => array( 'type' => 'number', 'label' => __( 'Free-shipping progress bar threshold ($, 0 = off)', 'dns-theme-v4' ), 'show_if' => array( 'mini_cart' => '1' ), 'requires' => 'woocommerce' ),
				'shop_per_page'         => array( 'type' => 'number', 'label' => __( 'Products per page', 'dns-theme-v4' ), 'requires' => 'woocommerce' ),
			),
		),
		'financing' => array(
			'label'  => __( 'Financing Calculator', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-options-financing',
			'desc'   => __( 'The payment calculator, the “as low as” estimates and your rates. Turn it on to edit the rest.', 'dns-theme-v4' ),
			'fields' => array(
				'financing_enabled'        => array( 'type' => 'checkbox', 'label' => __( 'Show the financing calculator and “as low as” estimates', 'dns-theme-v4' ) ),
				'_section_fin_copy'        => array( 'type' => 'heading', 'label' => __( 'What visitors read', 'dns-theme-v4' ), 'desc' => __( 'Lead with the benefit to the buyer, not the price.', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_title'          => array( 'type' => 'text', 'label' => __( 'Headline', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_text'           => array( 'type' => 'textarea', 'label' => __( 'Intro text', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_benefits'       => array( 'type' => 'textarea', 'label' => __( 'Benefit bullets (one per line)', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_cta'            => array( 'type' => 'text', 'label' => __( 'Button label (opens the quote form with the estimate attached)', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_disclaimer'     => array( 'type' => 'textarea', 'label' => __( 'Disclaimer', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'_section_fin_products'    => array( 'type' => 'heading', 'label' => __( 'What can be financed', 'dns-theme-v4' ), 'desc' => __( 'One tab per product. Min and Max set the “Amount financed” slider range for that tab.', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_products'       => array( 'type' => 'repeater', 'dynamic' => true, 'rows' => 8, 'add' => __( 'Add product tab', 'dns-theme-v4' ), 'label' => __( 'Product tabs', 'dns-theme-v4' ), 'sub' => array( 'label' => 'text*:Tab label (e.g. Hot Tub)', 'interest' => 'text*:Lead interest (e.g. Hot Tubs)', 'min' => 'number:Min $', 'max' => 'number:Max $', 'default' => 'number:Start at $', 'step' => 'number:Step $' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'_section_fin_terms'       => array( 'type' => 'heading', 'label' => __( 'Terms and rates', 'dns-theme-v4' ), 'desc' => __( 'The term slider runs across the terms you list. The APR below applies unless a scheduled rate event is active.', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_terms'          => array( 'type' => 'text', 'label' => __( 'Terms offered, in months (comma-separated)', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_default_term'   => array( 'type' => 'number', 'label' => __( 'Term selected by default (months)', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_apr'            => array( 'type' => 'text', 'label' => __( 'Default APR (%)', 'dns-theme-v4' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
				'financing_rules'          => array( 'type' => 'repeater', 'dynamic' => true, 'rows' => 12, 'add' => __( 'Add rate event', 'dns-theme-v4' ), 'label' => __( 'Scheduled rate events — set it and forget it. Between the dates the APR changes automatically; leave “Max term” blank to apply to every term.', 'dns-theme-v4' ), 'sub' => array( 'label' => 'text*:Event name (e.g. Spring Wellness Event)', 'start' => 'date:Start', 'end' => 'date:End', 'apr' => 'decimal:APR %', 'max_term' => 'number:Max term (months)' ), 'show_if' => array( 'financing_enabled' => '1' ) ),
			),
		),
		'content' => array(
			'label'  => __( 'Content Types', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-options-content',
			'desc'   => __( 'Turn content types on or off, and name them: each type that is on shows its name, web address and intro text here. A type that is off hides its pages and admin menu; nothing you wrote is deleted. How its page looks is on its Settings page, under its menu.', 'dns-theme-v4' ),
			'fields' => array(
				'content_faq'          => array( 'type' => 'heading', 'label' => __( 'FAQs', 'dns-theme-v4' ), 'desc' => __( 'Questions and answers by product line, at /faqs/.', 'dns-theme-v4' ) ),
				'faq_enabled'          => array( 'type' => 'checkbox', 'label' => __( 'Turn on FAQs (when off, the FAQ pages and the FAQs admin menu are hidden; your FAQs are kept)', 'dns-theme-v4' ) ),
				'content_portfolio'    => array( 'type' => 'heading', 'label' => __( 'Portfolio', 'dns-theme-v4' ), 'desc' => __( 'Your customers’ stories and photos of the work you did for them — one page per customer, written for your business only. Customers can send theirs with the “Share Your Story” form.', 'dns-theme-v4' ) ),
				'portfolio_enabled'    => array( 'type' => 'checkbox', 'label' => __( 'Turn on the Portfolio (when off, its pages and admin menu are hidden; your stories are kept)', 'dns-theme-v4' ) ),
				'portfolio_name'       => array( 'type' => 'text', 'label' => __( 'Name shown on the site (e.g. Portfolio, Owner Stories, Our Work, Happy Customers)', 'dns-theme-v4' ), 'show_if' => array( 'portfolio_enabled' => '1' ) ),
				'portfolio_singular'   => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Story, Project)', 'dns-theme-v4' ), 'show_if' => array( 'portfolio_enabled' => '1' ) ),
				'portfolio_slug'       => array( 'type' => 'text', 'label' => __( 'Web address (e.g. portfolio, owner-stories, our-work, happy-customers) — must not match the address of an existing page', 'dns-theme-v4' ), 'show_if' => array( 'portfolio_enabled' => '1' ) ),
				'portfolio_url_name'   => array( 'type' => 'checkbox', 'label' => __( 'Start each story’s web address with the customer’s first name (megan-limelight-owner-in-vernon instead of limelight-owner-in-vernon)', 'dns-theme-v4' ), 'show_if' => array( 'portfolio_enabled' => '1' ) ),
				'portfolio_intro'      => array( 'type' => 'textarea', 'label' => __( 'Intro sentence under the page title', 'dns-theme-v4' ), 'desc' => __( 'Shown in the banner at the top of the Portfolio page (up to two lines, so keep it short).', 'dns-theme-v4' ), 'show_if' => array( 'portfolio_enabled' => '1' ) ),
				'content_video'        => array( 'type' => 'heading', 'label' => __( 'Video Library', 'dns-theme-v4' ), 'desc' => __( 'Your own videos, each on its own watch page that Google can index as a video. Videos play from your Media Library (upload the MP4) — never from YouTube or Vimeo embeds.', 'dns-theme-v4' ) ),
				'video_enabled'        => array( 'type' => 'checkbox', 'label' => __( 'Turn on the Video Library (when off, its pages, video sitemap and admin menu are hidden; your videos are kept)', 'dns-theme-v4' ) ),
				'video_name'       => array( 'type' => 'text', 'label' => __( 'Name shown on the site (e.g. Video Library, Videos, How-To Videos)', 'dns-theme-v4' ), 'show_if' => array( 'video_enabled' => '1' ) ),
				'video_singular'   => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Video)', 'dns-theme-v4' ), 'show_if' => array( 'video_enabled' => '1' ) ),
				'video_slug'       => array( 'type' => 'text', 'label' => __( 'Web address (e.g. videos, video-library, watch) — must not match the address of an existing page', 'dns-theme-v4' ), 'show_if' => array( 'video_enabled' => '1' ) ),
				'video_intro'      => array( 'type' => 'textarea', 'label' => __( 'Intro text on the Video Library page', 'dns-theme-v4' ), 'show_if' => array( 'video_enabled' => '1' ) ),
				'content_locations'    => array( 'type' => 'heading', 'label' => __( 'Locations', 'dns-theme-v4' ), 'desc' => __( 'Your showrooms and the towns each one serves, edited under the Locations admin menu. Showrooms appear in the footer, the homepage “Visit us” section and on the Locations page; each town gets its own “near {town}” page.', 'dns-theme-v4' ) ),
				'locations_enabled'    => array( 'type' => 'checkbox', 'label' => __( 'Turn on Locations (when off, the Locations pages and admin menu are hidden and the footer, homepage “Visit us” section and contact page use the main address under General; your locations are kept)', 'dns-theme-v4' ) ),
				'locations_name'       => array( 'type' => 'text', 'label' => __( 'Name shown on the site (e.g. Locations, Showrooms, Visit Us)', 'dns-theme-v4' ), 'show_if' => array( 'locations_enabled' => '1' ) ),
				'locations_singular'   => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Location, Showroom)', 'dns-theme-v4' ), 'show_if' => array( 'locations_enabled' => '1' ) ),
				'locations_slug'       => array( 'type' => 'text', 'label' => __( 'Web address (e.g. locations, showrooms, visit) — must not match the address of an existing page', 'dns-theme-v4' ), 'show_if' => array( 'locations_enabled' => '1' ) ),
				'locations_intro'      => array( 'type' => 'textarea', 'label' => __( 'Intro text on the Locations page', 'dns-theme-v4' ), 'show_if' => array( 'locations_enabled' => '1' ) ),
				'content_careers'      => array( 'type' => 'heading', 'label' => __( 'Careers', 'dns-theme-v4' ), 'desc' => __( 'Job openings, each on its own page that Google can show as a job. Only needed if you hire often; for a few openings the Careers block of the About Us page is enough. The newest openings also show on the About Us page.', 'dns-theme-v4' ) ),
				'careers_enabled'      => array( 'type' => 'checkbox', 'label' => __( 'Turn on Careers (when off, its pages and admin menu are hidden; your openings are kept)', 'dns-theme-v4' ) ),
				'careers_name'         => array( 'type' => 'text', 'label' => __( 'Name shown on the site (e.g. Careers, Jobs, Join Our Team)', 'dns-theme-v4' ), 'show_if' => array( 'careers_enabled' => '1' ) ),
				'careers_singular'     => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Job opening, Position)', 'dns-theme-v4' ), 'show_if' => array( 'careers_enabled' => '1' ) ),
				'careers_slug'         => array( 'type' => 'text', 'label' => __( 'Web address (e.g. careers, jobs, join-us) — must not match the address of an existing page', 'dns-theme-v4' ), 'show_if' => array( 'careers_enabled' => '1' ) ),
				'careers_intro'        => array( 'type' => 'textarea', 'label' => __( 'Intro text on the Careers page', 'dns-theme-v4' ), 'show_if' => array( 'careers_enabled' => '1' ) ),
				'content_promotions'   => array( 'type' => 'heading', 'label' => __( 'Promotions', 'dns-theme-v4' ), 'desc' => __( 'Sales, financing offers and in-store events, edited under the Promotions admin menu. Each one shows between its start and end time, then moves to Draft by itself; it can also announce itself in the notification bar.', 'dns-theme-v4' ) ),
				'promotions_enabled'   => array( 'type' => 'checkbox', 'label' => __( 'Turn on Promotions (when off, the Promotions pages, their notification bars and the admin menu are hidden; your promotions are kept)', 'dns-theme-v4' ) ),
				'promotions_name'         => array( 'type' => 'text', 'label' => __( 'Name shown on the site (e.g. Promotions, Specials, Offers, Events)', 'dns-theme-v4' ), 'show_if' => array( 'promotions_enabled' => '1' ) ),
				'promotions_singular'     => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Promotion, Special, Offer)', 'dns-theme-v4' ), 'show_if' => array( 'promotions_enabled' => '1' ) ),
				'promotions_slug'         => array( 'type' => 'text', 'label' => __( 'Web address (e.g. promotions, specials, offers) — must not match the address of an existing page', 'dns-theme-v4' ), 'show_if' => array( 'promotions_enabled' => '1' ) ),
				'promotions_intro'        => array( 'type' => 'textarea', 'label' => __( 'Intro text on the Promotions page', 'dns-theme-v4' ), 'show_if' => array( 'promotions_enabled' => '1' ) ),
				'content_popups'       => array( 'type' => 'heading', 'label' => __( 'Popups', 'dns-theme-v4' ), 'desc' => __( 'Pop-up messages you can schedule: each has its own start and end date and time, pages, devices and how often a visitor sees it. Popups that are live together play as a slider. Edited under the Popups admin menu.', 'dns-theme-v4' ) ),
				'popups_enabled'       => array( 'type' => 'checkbox', 'label' => __( 'Turn on Popups (when off, popups are not shown and the admin menu is hidden; your popups are kept)', 'dns-theme-v4' ) ),
				'popups_name'          => array( 'type' => 'text', 'label' => __( 'Name in the admin menu (e.g. Popups, Offers)', 'dns-theme-v4' ), 'show_if' => array( 'popups_enabled' => '1' ) ),
				'popups_singular'      => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Popup, Offer)', 'dns-theme-v4' ), 'show_if' => array( 'popups_enabled' => '1' ) ),
			),
		),
		'forms' => array(
			'label'  => __( 'Forms & Pop-ups', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-options-forms',
			'desc'   => __( 'Pick the form for each place: Gravity Forms or any form plugin’s shortcode. The theme draws no forms of its own. Without one, visitors see your phone and email.', 'dns-theme-v4' ),
			'fields' => array(
				'sec_slideout'        => array( 'type' => 'heading', 'label' => __( 'Slide-out form', 'dns-theme-v4' ), 'desc' => __( 'Opens from every “Explore My Options” button. To fill in the product, page or interest a visitor came from, give a form field one of these CSS classes (Gravity Forms: field → Appearance → Custom CSS Class): dns-v4-product, dns-v4-source, dns-v4-interest, dns-v4-notes, dns-v4-utm, dns-v4-referrer.', 'dns-theme-v4' ) ),
				'form_slideout'       => array( 'type' => 'text', 'label' => __( 'Slide-out form', 'dns-theme-v4' ), 'desc' => __( 'A form shortcode, e.g. [gravityform id="3" title="false"]. Blank = your phone number and a short note instead.', 'dns-theme-v4' )  ),
				'quote_label'         => array( 'type' => 'text', 'label' => __( 'Quote button label', 'dns-theme-v4' ) ),
				'sticky_mobile_bar'   => array( 'type' => 'checkbox', 'label' => __( 'Sticky mobile action bar (Call · Quote · Visit)', 'dns-theme-v4' ) ),
				'floating_quote'      => array( 'type' => 'checkbox', 'label' => __( 'Floating quote button (“Explore My Options”) on desktop', 'dns-theme-v4' ) ),
				'sec_popup'           => array( 'type' => 'heading', 'label' => __( 'Pop-up form', 'dns-theme-v4' ), 'desc' => __( 'The exit-intent offer: shown once a week when a visitor is about to leave. It needs its own form; use a different form from the slide-out, since the same form can’t be on a page twice.', 'dns-theme-v4' ) ),
				'exit_popup'          => array( 'type' => 'checkbox', 'label' => __( 'Exit-intent offer popup', 'dns-theme-v4' ) ),
				'form_popup'          => array( 'type' => 'text', 'label' => __( 'Pop-up form', 'dns-theme-v4' ), 'desc' => __( 'A form shortcode. No form = no pop-up.', 'dns-theme-v4' ), 'show_if' => array( 'exit_popup' => '1' )  ),
				'exit_title'          => array( 'type' => 'text', 'label' => __( 'Exit offer: headline', 'dns-theme-v4' ), 'show_if' => array( 'exit_popup' => '1' ), 'show_if' => array( 'exit_popup' => '1' ) ),
				'exit_text'           => array( 'type' => 'textarea', 'label' => __( 'Exit offer: text', 'dns-theme-v4' ), 'show_if' => array( 'exit_popup' => '1' ), 'show_if' => array( 'exit_popup' => '1' ) ),
				'exit_image'          => array( 'type' => 'media', 'label' => __( 'Exit offer: image', 'dns-theme-v4' ), 'show_if' => array( 'exit_popup' => '1' ), 'show_if' => array( 'exit_popup' => '1' ) ),
				'sec_page_forms'      => array( 'type' => 'heading', 'label' => __( 'Forms in page sections', 'dns-theme-v4' ), 'desc' => __( 'The banners on the homepage, FAQ and footer, location pages, promotions and lead pages. A promotion or a page can use its own form instead. A form can only be on a page once; further places show an “Explore My Options” button.', 'dns-theme-v4' ) ),
				'form_default'        => array( 'type' => 'text', 'label' => __( 'Page form', 'dns-theme-v4' ), 'desc' => __( 'A form shortcode. Blank = your phone number, with an “Explore My Options” button.', 'dns-theme-v4' )  ),
				'form_talk'          => array( 'type' => 'text', 'label' => __( '“Talk to our team” block form', 'dns-theme-v4' ), 'desc' => __( 'A form shortcode shown inside that block, wherever a place has no form of its own. A form shows only once per page, so use a different form from the ones above. Blank = just your phone number and the quote button.', 'dns-theme-v4' )  ),
				'gf_native'           => array( 'type' => 'checkbox', 'label' => __( 'Render Gravity Forms without jQuery — DesignStudio v4 draws the form, Gravity Forms still validates, saves entries, sends notifications and runs feeds. Forms using unsupported features (file upload, CAPTCHA, pricing, save & continue) automatically use Gravity Forms’ own output.', 'dns-theme-v4' ), 'requires' => 'gravityforms' ),
			),
		),
		'faq_settings' => array(
			'requires' => 'faq_enabled',
			'label'  => __( 'Settings', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-faq-settings',
			'parent' => 'edit.php?post_type=' . DNS_V4_FAQ_CPT,
			'title'  => sprintf( __( '%s settings', 'dns-theme-v4' ), __( 'FAQ', 'dns-theme-v4' ) ),
			'desc'   => __( 'Settings for the whole FAQ area: which layout the FAQs page uses, feedback from visitors, and how new FAQs are reviewed.', 'dns-theme-v4' ),
			'fields' => array(
				'sec_faq_page'  => array( 'type' => 'heading', 'label' => __( 'The FAQs page (/faqs/)', 'dns-theme-v4' ), 'desc' => __( 'Its words, search box and which products show are set on the FAQs page itself (Pages → FAQs).', 'dns-theme-v4' ) ),
				'faq_landing'   => array( 'type' => 'cards', 'label' => __( 'Layout of the FAQs page', 'dns-theme-v4' ), 'desc' => __( 'Concierge guides visitors to an answer. Explorer is a search-first page. To compare, add ?faq_layout=concierge or ?faq_layout=explorer to the page address.', 'dns-theme-v4' ), 'options' => $c['faq_landing'] ),
				'sec_faq_fb'    => array( 'type' => 'heading', 'label' => __( 'Visitor feedback', 'dns-theme-v4' ), 'desc' => __( 'Lets visitors tell you when an answer was missing or unclear.', 'dns-theme-v4' ) ),
				'faq_feedback'  => array( 'type' => 'checkbox', 'label' => __( 'Show an “Anonymous feedback” button on every FAQ', 'dns-theme-v4' ), 'desc' => __( 'It opens a small form. Name and email are optional. Comments are kept under FAQs → Feedback.', 'dns-theme-v4' ) ),
				'faq_feedback_email' => array( 'type' => 'text', 'label' => __( 'Also email new feedback to', 'dns-theme-v4' ), 'desc' => __( 'Optional. Leave blank to only keep it under FAQs → Feedback.', 'dns-theme-v4' ), 'show_if' => array( 'faq_feedback' => '1' ) ),
				'sec_faq_review' => array( 'type' => 'heading', 'label' => __( 'Review new FAQs before they go public', 'dns-theme-v4' ), 'desc' => __( 'New FAQs wait on a private page (/faqs/new-faqs/) that search engines ignore, so you can read them first.', 'dns-theme-v4' ) ),
				'faq_review_days' => array( 'type' => 'number', 'label' => __( 'Days to review a new FAQ', 'dns-theme-v4' ), 'desc' => __( 'After this many days a FAQ goes live by itself. 0 means it waits until you approve it. You can always approve one sooner on the private page.', 'dns-theme-v4' ) ),
				'faq_review_password' => array( 'type' => 'text', 'label' => __( 'Password for the review page', 'dns-theme-v4' ), 'desc' => __( 'Anyone who is not signed in has to type this before the private review page opens. It is FAQ unless you change it. Leave it blank for no password. Changing it signs everyone out of the page.', 'dns-theme-v4' ) ),
				'faq_review_link' => array( 'type' => 'checkbox', 'label' => __( 'Let someone approve new FAQs without logging in', 'dns-theme-v4' ), 'desc' => __( 'They use a private link. Anyone who has the link can approve, so share it carefully; you can make a new link at any time.', 'dns-theme-v4' ) ),
				'faq_review_url'  => array( 'type' => 'reviewlink', 'label' => __( 'Private review link', 'dns-theme-v4' ), 'show_if' => array( 'faq_review_link' => '1' ) ),
			),
		),
		'portfolio_settings' => array(
			'requires' => 'portfolio_enabled',
			'label'  => __( 'Settings', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-portfolio-settings',
			'parent' => 'edit.php?post_type=' . DNS_V4_PORTFOLIO_CPT,
			'title'  => sprintf( __( '%s settings', 'dns-theme-v4' ), dns_v4_portfolio_label() ),
			'desc'   => __( 'How the Portfolio page looks. Its name, web address and intro text are under Content Types.', 'dns-theme-v4' ),
			'fields' => array(
				'portfolio_layout' => array( 'type' => 'cards', 'label' => __( 'Cards per row', 'dns-theme-v4' ), 'desc' => __( 'How many customer cards sit side by side on the Portfolio page and on each town page.', 'dns-theme-v4' ), 'options' => $c['grid_layout'] ),
			),
		),
		'video_settings' => array(
			'requires' => 'video_enabled',
			'label'  => __( 'Settings', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-video-settings',
			'parent' => 'edit.php?post_type=' . DNS_V4_VIDEO_CPT,
			'title'  => sprintf( __( '%s settings', 'dns-theme-v4' ), dns_v4_video_label() ),
			'desc'   => __( 'How the Video Library page looks. Its name, web address and intro text are under Content Types.', 'dns-theme-v4' ),
			'fields' => array(
				'video_layout' => array( 'type' => 'cards', 'label' => __( 'Videos on the page: cards per row', 'dns-theme-v4' ), 'options' => $c['grid_layout'] ),
			),
		),
		'locations_settings' => array(
			'requires' => 'locations_enabled',
			'label'  => __( 'Settings', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-locations-settings',
			'parent' => 'edit.php?post_type=' . DNS_V4_LOCATION_CPT,
			'title'  => sprintf( __( '%s settings', 'dns-theme-v4' ), dns_v4_locations_label() ),
			'desc'   => __( 'How the Locations page looks. Its name, web address and intro text are under Content Types.', 'dns-theme-v4' ),
			'fields' => array(
				'locations_layout' => array( 'type' => 'cards', 'label' => __( 'Showrooms on the page: cards per row', 'dns-theme-v4' ), 'options' => $c['grid_layout'] ),
			),
		),
		'careers_settings' => array(
			'requires' => 'careers_enabled',
			'label'  => __( 'Settings', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-careers-settings',
			'parent' => 'edit.php?post_type=' . DNS_V4_CAREER_CPT,
			'title'  => sprintf( __( '%s settings', 'dns-theme-v4' ), dns_v4_careers_label() ),
			'desc'   => __( 'Where applications go. The name, web address and intro text are under Content Types.', 'dns-theme-v4' ),
			'fields' => array(
				'careers_email' => array( 'type' => 'text', 'label' => __( 'Email for applications', 'dns-theme-v4' ), 'desc' => __( 'Used for every opening that has no link or email of its own. The “Apply” button opens the visitor’s email with this address.', 'dns-theme-v4' ) ),
			),
		),
		'promotions_settings' => array(
			'requires' => 'promotions_enabled',
			'label'  => __( 'Settings', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-promotions-settings',
			'parent' => 'edit.php?post_type=' . DNS_V4_PROMO_CPT,
			'title'  => sprintf( __( '%s settings', 'dns-theme-v4' ), dns_v4_promotions_label() ),
			'desc'   => __( 'How the Promotions page looks, its “on sale now” shop block, and the defaults every promotion starts from. Its name, web address and intro text are under Content Types.', 'dns-theme-v4' ),
			'fields' => array(
				'promotions_layout' => array( 'type' => 'cards', 'label' => __( 'Offers on the page: cards per row', 'dns-theme-v4' ), 'options' => $c['grid_layout'] ),
				'sec_promo_spot'          => array( 'type' => 'heading', 'label' => __( 'Big offer at the top', 'dns-theme-v4' ) ),
				'promotions_split'        => array( 'type' => 'select', 'label' => __( 'Big offer: column split', 'dns-theme-v4' ), 'desc' => __( 'How the width is shared between the offer text (with its countdown and buttons) and the picture. A single offer can pick its own in its Look box.', 'dns-theme-v4' ), 'options' => $c['promotions_split'] ),
				'promotions_width'        => array( 'type' => 'select', 'label' => __( 'Big offer: width', 'dns-theme-v4' ), 'options' => $c['promotions_width'] ),
				'promotions_rule'         => array( 'type' => 'select', 'label' => __( 'Big offer: line between the columns', 'dns-theme-v4' ), 'options' => $c['promotions_rule'] ),
				'sec_promo_sale'          => array( 'type' => 'heading', 'label' => __( 'Sale products', 'dns-theme-v4' ) ),
				'promotions_shop'         => array( 'type' => 'select', 'label' => __( 'Sale products on the Promotions page (an “On sale now” shop block; WooCommerce)', 'dns-theme-v4' ), 'options' => $c['promotions_shop'], 'requires' => 'woocommerce' ),
				'promotions_shop_title'   => array( 'type' => 'text', 'label' => __( 'Sale products: heading', 'dns-theme-v4' ), 'requires' => 'woocommerce' ),
				'promotions_shop_text'    => array( 'type' => 'textarea', 'label' => __( 'Sale products: intro text', 'dns-theme-v4' ), 'requires' => 'woocommerce' ),
				'sec_promo_defaults'      => array( 'type' => 'heading', 'label' => __( 'Defaults for each promotion', 'dns-theme-v4' ) ),
				'promotions_terms'        => array( 'type' => 'textarea', 'label' => __( 'Default fine print on promotion pages, one point per line (used when a promotion’s own Fine print is blank; empty both = no Fine print section)', 'dns-theme-v4' ) ),
				'promotions_form'         => array( 'type' => 'text', 'label' => __( 'Default form on promotion pages', 'dns-theme-v4' ), 'desc' => __( 'A form shortcode, e.g. [gravityform id="3" title="false"]. Blank = the page form under Forms & Pop-ups. Each promotion can use its own form instead.', 'dns-theme-v4' )  ),
			),
		),
		'popups_settings' => array(
			'requires' => 'popups_enabled',
			'label'  => __( 'Settings', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-popups-settings',
			'parent' => 'edit.php?post_type=' . DNS_V4_POPUP_CPT,
			'title'  => sprintf( __( '%s settings', 'dns-theme-v4' ), dns_v4_popups_label() ),
			'desc'   => __( 'How popups look and move. When several popups are live on a page they share one box and play as a slider. Each popup’s own dates, pages and trigger are set on the popup itself.', 'dns-theme-v4' ),
			'fields' => array(
				'popups_position' => array( 'type' => 'select', 'label' => __( 'Where popups appear', 'dns-theme-v4' ), 'options' => $c['popups_position'] ),
				'popups_max'      => array( 'type' => 'select', 'label' => __( 'Most popups in one slider', 'dns-theme-v4' ), 'options' => $c['popups_max'], 'desc' => __( 'If more are live on a page, the first ones in the Popups list are used (set the order with the Order box on each popup).', 'dns-theme-v4' ) ),
				'popups_autoplay' => array( 'type' => 'select', 'label' => __( 'Slider moves by itself', 'dns-theme-v4' ), 'options' => $c['popups_autoplay'], 'desc' => __( 'It pauses when the visitor points at it or uses its keyboard, has a pause button, and stops for good once the visitor uses the arrows or dots. Off is the most accessible.', 'dns-theme-v4' ) ),
			),
		),
		'blog_settings' => array(
			'label'  => __( 'Blog settings', 'dns-theme-v4' ),
			'slug'   => 'dns-v4-blog-settings',
			'parent' => 'edit.php',
			'title'  => __( 'Blog settings', 'dns-theme-v4' ),
			'desc'   => __( 'Two settings for the whole blog: how the list of articles looks, and whether the author’s name shows. The intro sentence and articles per page are set on the Blog page itself (Pages → the page that uses the Blog Landing template).', 'dns-theme-v4' ),
			'fields' => array(
				'blog_layout'   => array( 'type' => 'cards', 'label' => __( 'How the list of articles looks', 'dns-theme-v4' ), 'desc' => __( 'Visitors on the Blog page can switch between grid and list themselves; this is the view they start with.', 'dns-theme-v4' ), 'options' => $c['blog_layout'] ),
				'blog_author'   => array( 'type' => 'checkbox', 'label' => __( 'Show the author’s name on blog posts and FAQs', 'dns-theme-v4' ), 'desc' => __( 'Turn off to hide it everywhere. A single blog post can hide or show it on its own in its “Author” box; FAQs follow this setting only.', 'dns-theme-v4' ) ),
			),
		),
	);
}

/**
 * Homepage fields — edited on the homepage's own edit screen
 * (inc/admin/home-meta.php) and stored as `_dns_v4_home` meta on that page.
 *
 * @return array
 */
function dns_v4_home_fields() {
	$c = dns_v4_choices();
	return array(
		'home_order'      => array( 'type' => 'sections', 'label' => __( 'Sections — drag order & visibility', 'dns-theme-v4' ) ),
		'hero_layout'     => array( 'type' => 'cards', 'label' => __( 'Homepage hero', 'dns-theme-v4' ), 'options' => $c['hero_layout'] ),
		'hero_title'      => array( 'type' => 'text', 'label' => __( 'Hero headline', 'dns-theme-v4' ) ),
		'hero_subtitle'   => array( 'type' => 'textarea', 'label' => __( 'Hero subtitle', 'dns-theme-v4' ) ),
		'hero_cta2_text'  => array( 'type' => 'text', 'label' => __( 'Hero button (the hot tub finder by default)', 'dns-theme-v4' ) ),
		'hero_cta2_link'  => array( 'type' => 'text', 'label' => __( 'Hero button link', 'dns-theme-v4' ) ),
		'hero_cta_text'   => array( 'type' => 'text', 'label' => __( 'Extra quote button (optional — leave empty so the finder is the hero’s one action)', 'dns-theme-v4' ) ),
		'hero_media_type' => array( 'type' => 'select', 'label' => __( 'Hero media', 'dns-theme-v4' ), 'options' => array( 'image' => 'Image', 'video' => 'Video' ) ),
		'hero_image'      => array( 'type' => 'media', 'label' => __( 'Hero image (also video poster)', 'dns-theme-v4' ) ),
		'hero_video'      => array( 'type' => 'media', 'label' => __( 'Hero video', 'dns-theme-v4' ) ),
		'form_hero'       => array( 'type' => 'text', 'label' => __( 'Hero form', 'dns-theme-v4' ), 'desc' => __( 'A form shortcode, e.g. [gravityform id="5" title="false"]. Cinematic hero: opens in the panel when a visitor clicks the hero button, in place of the quiz. Split hero: slides in beside the hero. Blank = the page form from Forms & Pop-ups (the Cinematic hero then keeps the quiz).', 'dns-theme-v4' )  ),
		'hero_form_title' => array( 'type' => 'text', 'label' => __( 'Hero form: title', 'dns-theme-v4' ) ),
		'hero_form_text'  => array( 'type' => 'text', 'label' => __( 'Hero form: intro', 'dns-theme-v4' ) ),
		'hero_slides'     => array( 'type' => 'repeater', 'label' => __( 'Editorial / showcase tiles', 'dns-theme-v4' ), 'rows' => 4, 'sub' => array( 'image' => 'media', 'title' => 'text', 'link' => 'text' ) ),
		'quiz_title'      => array( 'type' => 'text', 'label' => __( 'Hot tub finder: headline', 'dns-theme-v4' ) ),
		'quiz_text'       => array( 'type' => 'textarea', 'label' => __( 'Hot tub finder: intro', 'dns-theme-v4' ) ),
		'quiz_form'       => array( 'type' => 'text', 'label' => __( 'Hot tub finder: ask for contact details first', 'dns-theme-v4' ), 'desc' => __( 'A form shortcode, e.g. [gravityform id="7" title="false"]. After the last question the visitor fills in this form, then sees their matches. Use a short form (name, email, phone optional) different from the other forms on the page. Blank = matches show straight away.', 'dns-theme-v4' ) ),
		'trust_items'     => array( 'type' => 'repeater', 'label' => __( 'Trust bar', 'dns-theme-v4' ), 'rows' => 4, 'sub' => array( 'icon' => 'icon', 'text' => 'text' ) ),
		'why_title'       => array( 'type' => 'text', 'label' => __( 'Why us: headline', 'dns-theme-v4' ) ),
		'why_text'        => array( 'type' => 'textarea', 'label' => __( 'Why us: intro', 'dns-theme-v4' ) ),
		'why_items'       => array( 'type' => 'repeater', 'label' => __( 'Why us: reasons', 'dns-theme-v4' ), 'rows' => 4, 'sub' => array( 'icon' => 'icon', 'title' => 'text', 'text' => 'text' ) ),
		'why_card_title'  => array( 'type' => 'text', 'label' => __( 'Why us: photo card headline', 'dns-theme-v4' ), 'desc' => __( 'The small card over the photo. Leave empty to hide the card.', 'dns-theme-v4' ) ),
		'why_card_text'   => array( 'type' => 'text', 'label' => __( 'Why us: photo card text', 'dns-theme-v4' ) ),
		'why_card_cta'    => array( 'type' => 'text', 'label' => __( 'Why us: photo card button', 'dns-theme-v4' ), 'desc' => __( 'Opens the quote form. Leave empty to show no button.', 'dns-theme-v4' ) ),
		'offer_title'     => array( 'type' => 'text', 'label' => __( 'Offer: headline', 'dns-theme-v4' ) ),
		'offer_text'      => array( 'type' => 'textarea', 'label' => __( 'Offer: text', 'dns-theme-v4' ) ),
		'offer_end'       => array( 'type' => 'date', 'label' => __( 'Offer: countdown end date (optional)', 'dns-theme-v4' ) ),
		'offer_image'     => array( 'type' => 'media', 'label' => __( 'Offer: image', 'dns-theme-v4' ) ),
		'offer_cta_text'  => array( 'type' => 'text', 'label' => __( 'Offer: main button text', 'dns-theme-v4' ) ),
		'offer_cta_link'  => array( 'type' => 'text', 'label' => __( 'Offer: main button link (leave blank to open the quote form)', 'dns-theme-v4' ) ),
		'offer_cta2_text' => array( 'type' => 'text', 'label' => __( 'Offer: second button text (leave blank to hide the button)', 'dns-theme-v4' ) ),
		'offer_cta2_link' => array( 'type' => 'text', 'label' => __( 'Offer: second button link (leave blank for your Floor Models category)', 'dns-theme-v4' ) ),
		'testimonials'    => array( 'type' => 'repeater', 'label' => __( 'Testimonials — replace the samples with your real customer reviews', 'dns-theme-v4' ), 'rows' => 6, 'sub' => array( 'quote' => 'textarea', 'name' => 'text', 'meta' => 'text' ) ),
		'stories_title'   => array( 'type' => 'text', 'label' => __( 'Testimonials / Portfolio block: headline', 'dns-theme-v4' ) ),
		'stories_text'    => array( 'type' => 'textarea', 'label' => __( 'Testimonials / Portfolio block: intro text', 'dns-theme-v4' ) ),
		'cta_title'       => array( 'type' => 'text', 'label' => __( 'Final CTA: headline', 'dns-theme-v4' ) ),
		'cta_text'        => array( 'type' => 'textarea', 'label' => __( 'Final CTA: text', 'dns-theme-v4' ) ),
	);
}

// One menu item per group of settings. Most are under Theme Settings
// (the Notification Bars page is added after them by inc/notifications/); a
// group with a 'parent' is that content type's own Settings page and sits
// under its menu (FAQs, Portfolio, Video Library, Locations, Promotions, Posts).
add_action(
	'admin_menu',
	function () {
		add_menu_page( __( 'Theme Settings', 'dns-theme-v4' ), __( 'Theme Settings', 'dns-theme-v4' ), 'edit_theme_options', 'dns-v4-options', '', 'dashicons-admin-customizer', 59 ); // No callback here: General (same slug) draws the page, otherwise it is drawn twice.
		foreach ( dns_v4_options_schema() as $group => $g ) {
			if ( ! dns_v4_setting_available( $g ) ) {
				continue; // Not in use on this site: no menu item.
			}
			// The first group is the menu's own page (otherwise WordPress repeats the menu title).
			add_submenu_page(
				isset( $g['parent'] ) ? $g['parent'] : 'dns-v4-options',
				isset( $g['title'] ) ? $g['title'] : sprintf(
					/* translators: %s: name of a group of settings, e.g. Header & Footer */
					__( 'Theme Settings: %s', 'dns-theme-v4' ),
					$g['label']
				),
				$g['label'],
				'edit_theme_options',
				$g['slug'],
				function () use ( $group ) {
					dns_v4_render_options_page( $group );
				}
			);
		}
	}
);

/**
 * The settings group a screen shows, from its page address.
 *
 * @param string $page Admin page slug.
 * @return string Group key ('' when it isn't one of the groups).
 */
function dns_v4_options_group_of( $page ) {
	foreach ( dns_v4_options_schema() as $group => $g ) {
		if ( $g['slug'] === $page ) {
			return $group;
		}
	}
	return '';
}

// Links and bookmarks from when the settings were tabs on one screen
// (?page=dns-v4-options&tab=content) go to the matching page.
add_action(
	'admin_init',
	function () {
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( 'dns-v4-options' !== $page || '' === $tab ) {
			return;
		}
		$to     = array(
			'layouts'   => 'header',
			'design'    => 'design',
			'leads'     => 'forms',
			'financing' => 'financing',
			'store'     => 'shop',
			'content'   => 'content',
			'contact'   => 'general',
		);
		$schema = dns_v4_options_schema();
		if ( isset( $to[ $tab ], $schema[ $to[ $tab ] ] ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=' . $schema[ $to[ $tab ] ]['slug'] ) );
			exit;
		}
	}
);

// "Show notification bars" used to be a second switch on top of the one on the
// Notification Bars page. Where it was off, that page's switch is turned off
// (once), so no site's bars change when the duplicate goes.
add_action(
	'admin_init',
	function () {
		if ( get_option( 'dns_v4_announcements_merged' ) || ! defined( 'DSN_OPTION_KEY' ) ) {
			return;
		}
		update_option( 'dns_v4_announcements_merged', 1, false );
		$saved = get_option( 'dns_v4_options', array() );
		if ( is_array( $saved ) && array_key_exists( 'announcements', $saved ) && empty( $saved['announcements'] ) ) {
			$bars                          = get_option( DSN_OPTION_KEY, array() );
			$bars                          = is_array( $bars ) ? $bars : array();
			$bars['notifications_enabled'] = '0';
			update_option( DSN_OPTION_KEY, $bars );
		}
	}
);

add_action(
	'admin_init',
	function () {
		register_setting( 'dns_v4_options', 'dns_v4_options', array( 'sanitize_callback' => 'dns_v4_sanitize_options' ) );
	}
);

add_action(
	'admin_enqueue_scripts',
	function () {
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' === dns_v4_options_group_of( $page ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'dns-v4-admin-options', DNS_V4_URI . '/assets/css/admin-options.css', array(), (string) filemtime( DNS_V4_DIR . '/assets/css/admin-options.css' ) );
		wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
	}
);

/**
 * Whether the current admin screen is one of the theme's options screens
 * (every group of settings, Notification Bars, Edit Notification Bar).
 *
 * @return bool
 */
function dns_v4_is_options_screen() {
	global $plugin_page;
	return $plugin_page && ( '' !== dns_v4_options_group_of( $plugin_page ) || 'dns-v4-options' === get_admin_page_parent() );
}

// Keep the options screens clean: plugin and core nags (update prompts, licence
// warnings, review requests, errors from other plugins) are dropped here. The
// theme's own messages are printed inside the page markup with .dns-v4-notice,
// so they still show.
add_action(
	'in_admin_header',
	function () {
		if ( ! dns_v4_is_options_screen() ) {
			return;
		}
		foreach ( array( 'admin_notices', 'all_admin_notices', 'network_admin_notices', 'user_admin_notices' ) as $hook ) {
			remove_all_actions( $hook );
		}
	},
	1000
);

// Some plugins print notices outside those hooks; hide anything that isn't ours.
add_action(
	'admin_head',
	function () {
		if ( ! dns_v4_is_options_screen() ) {
			return;
		}
		echo '<style>#wpbody-content .notice:not(.dns-v4-notice),#wpbody-content div.error:not(.dns-v4-notice),#wpbody-content div.updated:not(.dns-v4-notice),#wpbody-content .update-nag{display:none!important}</style>';
	}
);

// Settings link on the Themes screen notice after activation.
add_action(
	'after_switch_theme',
	function () {
		dns_v4_delete_lang_transient( 'dns_v4_auto_nav' );
	}
);

/**
 * Sanitize the options array. Each screen posts only its own group of settings
 * (with a hidden "_group"): those are cleaned and merged over what is saved,
 * so saving one page never touches another page's settings.
 *
 * @param array $in Input.
 * @return array
 */
function dns_v4_sanitize_options( $in ) {
	$in     = is_array( $in ) ? $in : array();
	$schema = dns_v4_options_schema();
	$group  = isset( $in['_group'] ) ? sanitize_key( $in['_group'] ) : '';
	if ( isset( $schema[ $group ] ) ) {
		$old = get_option( 'dns_v4_options', array() );
		$out = array_merge( is_array( $old ) ? $old : array(), dns_v4_sanitize_fields( $in, $schema[ $group ]['fields'] ) );
	} else {
		// Everything at once (a full set of values, e.g. from code or a page box): the schema's own
		// settings are cleaned from the input; every other stored key (homepage hero layout, finder
		// text, older values) is kept as it is, so a save elsewhere never drops it.
		$old = get_option( 'dns_v4_options', array() );
		$out = is_array( $old ) ? $old : array();
		foreach ( $schema as $g ) {
			$out = array_merge( $out, dns_v4_sanitize_fields( $in, $g['fields'] ) );
		}
	}
	// Bust caches that depend on options.
	dns_v4_delete_lang_transient( 'dns_v4_auto_nav' );
	return $out;
}

/**
 * Sanitize submitted values for a set of fields (shared by Theme Settings
 * and the homepage meta box).
 *
 * @param array $in     Submitted values.
 * @param array $fields Field definitions (key => field).
 * @return array
 */
function dns_v4_sanitize_fields( $in, $fields ) {
	$in  = is_array( $in ) ? $in : array();
	$out = array();
	foreach ( $fields as $key => $f ) {
		if ( 'heading' === $f['type'] || 'reviewlink' === $f['type'] || ! dns_v4_setting_available( $f ) ) {
			continue; // A section title or display-only box, or a setting that is not offered on this site: left as it is.
		}
		$raw = isset( $in[ $key ] ) ? $in[ $key ] : null;
		switch ( $f['type'] ) {
			case 'checkbox':
				$out[ $key ] = empty( $raw ) ? 0 : 1;
				break;
			case 'checks':
				// A tick list: only the offered keys are kept.
				$out[ $key ] = array_values( array_intersect( array_keys( (array) $f['options'] ), array_map( 'sanitize_text_field', (array) $raw ) ) );
				break;
			case 'cards':
			case 'select':
			case 'palette':
				$out[ $key ] = ( null !== $raw && isset( $f['options'][ $raw ] ) ) ? $raw : dns_v4_defaults()[ $key ];
				break;
			case 'number':
			case 'media':
				$out[ $key ] = absint( $raw );
				break;
			case 'logosize':
				$out[ $key ] = max( isset( $f['min'] ) ? (int) $f['min'] : 20, min( isset( $f['max'] ) ? (int) $f['max'] : 140, absint( $raw ) ) );
				break;
			case 'color':
				$out[ $key ] = sanitize_hex_color( (string) $raw ) ? sanitize_hex_color( (string) $raw ) : dns_v4_defaults()[ $key ];
				break;
			case 'url':
				$out[ $key ] = esc_url_raw( (string) $raw );
				break;
			case 'textarea':
				$out[ $key ] = sanitize_textarea_field( (string) $raw );
				break;
			case 'date':
				$out[ $key ] = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $raw ) ? $raw : '';
				break;
			case 'sections':
				$valid               = array_keys( dns_v4_home_sections() );
				$order               = array_intersect( array_map( 'sanitize_key', explode( ',', (string) $raw ) ), $valid );
				$out['home_order']   = implode( ',', $order );
				$enabled             = isset( $in['home_enabled'] ) ? array_map( 'sanitize_key', (array) $in['home_enabled'] ) : array();
				$out['home_disabled'] = array_values( array_diff( $valid, $enabled ) );
				break;
			case 'repeater':
				$rows = array();
				foreach ( (array) $raw as $row ) {
					$clean = array();
					foreach ( $f['sub'] as $sk => $st ) {
						$v    = isset( $row[ $sk ] ) ? $row[ $sk ] : '';
						$type = rtrim( strtok( $st, ':' ), '*' );
						if ( 'media' === $type ) {
							$clean[ $sk ] = absint( $v );
						} elseif ( 'number' === $type ) {
							$clean[ $sk ] = '' === trim( (string) $v ) ? '' : absint( preg_replace( '/[^\d]/', '', (string) $v ) );
						} elseif ( 'decimal' === $type ) {
							$clean[ $sk ] = '' === trim( (string) $v ) ? '' : (string) round( max( 0, (float) $v ), 3 );
						} elseif ( 'date' === $type ) {
							$clean[ $sk ] = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $v ) ? $v : '';
						} elseif ( 'url' === $type ) {
							$clean[ $sk ] = esc_url_raw( trim( (string) $v ) );
						} elseif ( 'textarea' === $type ) {
							$clean[ $sk ] = sanitize_textarea_field( $v );
						} else {
							$clean[ $sk ] = sanitize_text_field( $v );
						}
					}
					if ( array_filter( $clean ) ) {
						$rows[] = $clean;
					}
				}
				$out[ $key ] = $rows;
				break;
			default:
				$out[ $key ] = sanitize_text_field( (string) $raw );
		}
	}
	return $out;
}

/**
 * Is a field's condition met with the saved settings? 'show_if' is
 * array( setting => value(s) ); every rule must hold.
 *
 * @param array $rules Rules.
 * @return bool
 */
function dns_v4_option_condition_met( $rules ) {
	foreach ( (array) $rules as $key => $want ) {
		if ( ! in_array( (string) dns_v4_opt_source( $key ), array_map( 'strval', (array) $want ), true ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Attributes that make a field or heading show only when its setting is on
 * (assets/js/admin.js keeps them in step as the visitor ticks and picks).
 *
 * @param array $f Field.
 * @return string
 */
function dns_v4_option_condition_attrs( $f ) {
	if ( empty( $f['show_if'] ) ) {
		return '';
	}
	return ' data-show-if="' . esc_attr( wp_json_encode( $f['show_if'] ) ) . '"' . ( dns_v4_option_condition_met( $f['show_if'] ) ? '' : ' hidden' );
}

/**
 * Render one group of settings as its own screen.
 *
 * @param string $group Group key from dns_v4_options_schema().
 */
function dns_v4_render_options_page( $group = 'general' ) {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$schema = dns_v4_options_schema();
	$group  = isset( $schema[ $group ] ) ? $group : 'general';
	$g      = $schema[ $group ];
	?>
	<div class="wrap dns-v4-admin">
		<header class="dns-v4-admin__head">
			<div>
				<span class="dns-v4-admin__crumb"><?php echo isset( $g['parent'] ) ? esc_html__( 'Content settings', 'dns-theme-v4' ) : esc_html__( 'Theme Settings', 'dns-theme-v4' ); ?></span>
				<h1><?php echo esc_html( isset( $g['title'] ) ? $g['title'] : $g['label'] ); ?></h1>
				<p><?php echo esc_html( $g['desc'] ); ?></p>
			</div>
			<div class="dns-v4-admin__links">
				<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'View site', 'dns-theme-v4' ); ?></a>
			</div>
		</header>

		<?php if ( isset( $_GET['settings-updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible inline dns-v4-notice"><p><?php esc_html_e( 'Settings saved.', 'dns-theme-v4' ); ?></p></div>
		<?php endif; ?>

		<?php
		if ( 'design' === $group ) {
			dns_v4_contrast_notice();
		}
		?>

		<?php if ( dns_v4_is_multilingual() && ! in_array( $group, array( 'design', 'shop' ), true ) ) : ?>
			<?php $dns_v4_langs = dns_v4_languages(); ?>
			<div class="notice notice-info inline dns-v4-notice">
				<p>
					<?php
					printf(
						/* translators: %s: name of the site's default language */
						esc_html__( 'Enter text here in %s, the site’s default language. Translate it in WPML → String Translation (domain “admin_texts_dns_v4_options”). Sample text you haven’t changed is translated automatically.', 'dns-theme-v4' ),
						'<strong>' . esc_html( isset( $dns_v4_langs[ dns_v4_default_lang() ] ) ? $dns_v4_langs[ dns_v4_default_lang() ]['name'] : dns_v4_default_lang() ) . '</strong>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					);
					?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpml-string-translation/menu/string-translation.php&context=admin_texts_dns_v4_options' ) ); ?>"><?php esc_html_e( 'Translate options text', 'dns-theme-v4' ); ?></a>
				</p>
			</div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'dns_v4_options' ); ?>
			<input type="hidden" name="dns_v4_options[_group]" value="<?php echo esc_attr( $group ); ?>">
			<section class="dns-v4-panel">
				<?php
				foreach ( $g['fields'] as $fk => $f ) {
					dns_v4_render_option_field( $fk, $f );
				}
				?>
			</section>
			<div class="dns-v4-save"><?php submit_button( __( 'Save changes', 'dns-theme-v4' ), 'primary large', 'submit', false ); ?></div>
		</form>
	</div>
	<?php
}

/**
 * Render one option field.
 *
 * @param string $key Key.
 * @param array  $f   Field.
 */
function dns_v4_render_option_field( $key, $f, $prefix = 'dns_v4_options' ) {
	if ( ! dns_v4_setting_available( $f ) ) {
		return;
	}
	$v    = 'dns_v4_options' === $prefix ? dns_v4_opt_source( $key ) : dns_v4_home_source( $key );
	$name = $prefix . '[' . $key . ']';
	$cond = 'dns_v4_options' === $prefix ? dns_v4_option_condition_attrs( $f ) : '';
	if ( 'heading' === $f['type'] ) {
		echo '<div class="dns-v4-section"' . $cond . '><h3>' . esc_html( $f['label'] ) . '</h3>' . ( ! empty( $f['desc'] ) ? '<p>' . esc_html( $f['desc'] ) . '</p>' : '' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $cond is escaped in dns_v4_option_condition_attrs().
		return;
	}
	echo '<div class="dns-v4-field dns-v4-field--' . esc_attr( $f['type'] ) . ( ! empty( $f['dynamic'] ) ? ' dns-v4-field--dynamic' : '' ) . '"' . $cond . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $cond is escaped in dns_v4_option_condition_attrs().
	list( $dns_v4_title, $dns_v4_hint ) = dns_v4_field_label_parts( $f['label'], isset( $f['desc'] ) ? $f['desc'] : '' );
	$dns_v4_hint_html = '' !== $dns_v4_hint ? '<p class="description dns-v4-field__desc">' . esc_html( $dns_v4_hint ) . '</p>' : '';
	// Repeaters use the full width, so their hint sits under the title; every other field has it under the control.
	echo '<div class="dns-v4-field__label">' . esc_html( $dns_v4_title ) . ( ! empty( $f['dynamic'] ) ? $dns_v4_hint_html : '' ) . '</div><div class="dns-v4-field__control">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.

	switch ( $f['type'] ) {
		case 'cards':
			echo '<div class="dns-v4-cards">';
			foreach ( $f['options'] as $ok => $ol ) {
				$parts = explode( ' — ', $ol, 2 );
				echo '<label class="dns-v4-card"><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $ok ) . '"' . checked( $v, $ok, false ) . '>';
				echo '<span class="dns-v4-card__thumb dns-v4-thumb--' . esc_attr( $key . '-' . $ok ) . '"><i></i><i></i><i></i><i></i></span>';
				echo '<span class="dns-v4-card__title">' . esc_html( $parts[0] ) . '</span>';
				if ( isset( $parts[1] ) ) {
					echo '<span class="dns-v4-card__desc">' . esc_html( $parts[1] ) . '</span>';
				}
				echo '</label>';
			}
			echo '</div>';
			break;

		case 'palette':
			$swatches = array(
				'brand'     => array( dns_v4_legacy( 'color_primary', '#006a7a' ), dns_v4_legacy( 'color_accent', '#c1481f' ), dns_v4_legacy( 'color_footer_bg', '#0f2e33' ), '#f6f4ef' ),
				'midnight'  => array( '#1c3a52', '#c9a45c', '#0b1522', '#f7f4ee' ),
				'coastal'   => array( '#0b6e8f', '#ea6a2a', '#0c1f33', '#f4f8fa' ),
				'evergreen' => array( '#23503f', '#b56a34', '#12231c', '#f4f1ea' ),
				'custom'    => array( dns_v4_opt_source( 'color_primary' ), dns_v4_opt_source( 'color_accent' ), dns_v4_opt_source( 'color_ink' ), dns_v4_opt_source( 'color_surface' ) ),
			);
			echo '<div class="dns-v4-cards">';
			foreach ( $f['options'] as $ok => $ol ) {
				$parts = explode( ' — ', $ol, 2 );
				echo '<label class="dns-v4-card"><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $ok ) . '"' . checked( $v, $ok, false ) . '><span class="dns-v4-swatches">';
				foreach ( $swatches[ $ok ] as $sw ) {
					echo '<b style="background:' . esc_attr( $sw ) . '"></b>';
				}
				echo '</span><span class="dns-v4-card__title">' . esc_html( $parts[0] ) . '</span>';
				if ( isset( $parts[1] ) ) {
					echo '<span class="dns-v4-card__desc">' . esc_html( $parts[1] ) . '</span>';
				}
				echo '</label>';
			}
			echo '</div>';
			break;

		case 'select':
			echo '<select name="' . esc_attr( $name ) . '">';
			foreach ( $f['options'] as $ok => $ol ) {
				echo '<option value="' . esc_attr( $ok ) . '"' . selected( $v, $ok, false ) . '>' . esc_html( $ol ) . '</option>';
			}
			echo '</select>';
			break;

		case 'checks':
			echo '<fieldset class="dns-v4-checks">';
			foreach ( $f['options'] as $ok => $ol ) {
				echo '<label><input type="checkbox" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $ok ) . '"' . checked( in_array( (string) $ok, array_map( 'strval', (array) $v ), true ), true, false ) . '> ' . esc_html( $ol ) . '</label>';
			}
			echo '</fieldset>';
			break;

		case 'checkbox':
			echo '<label class="dns-v4-switch"><input type="checkbox" name="' . esc_attr( $name ) . '" value="1"' . checked( (int) $v, 1, false ) . '><span></span></label><span class="dns-v4-switch__state" data-on="' . esc_attr__( 'On', 'dns-theme-v4' ) . '" data-off="' . esc_attr__( 'Off', 'dns-theme-v4' ) . '">' . ( (int) $v ? esc_html__( 'On', 'dns-theme-v4' ) : esc_html__( 'Off', 'dns-theme-v4' ) ) . '</span>';
			break;

		case 'reviewlink':
			dns_v4_faq_review_link_box();
			break;

		case 'textarea':
			echo '<textarea name="' . esc_attr( $name ) . '" rows="3" class="large-text">' . esc_textarea( $v ) . '</textarea>';
			break;

		case 'number':
			echo '<input type="number" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="small-text" min="0">';
			break;

		case 'logosize':
			dns_v4_admin_logo_size_control( $name, (int) $v, isset( $f['device'] ) ? $f['device'] : 'desktop', isset( $f['min'] ) ? (int) $f['min'] : 20, isset( $f['max'] ) ? (int) $f['max'] : 140 );
			break;

		case 'color':
			echo '<input type="color" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '"> <code>' . esc_html( $v ) . '</code>';
			break;

		case 'date':
			echo '<input type="date" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '">';
			break;

		case 'media':
			dns_v4_admin_media_input( $name, (int) $v );
			break;

		case 'sections':
			$sections = dns_v4_home_sections();
			$all      = array_keys( $sections );
			$order    = array_values( array_unique( array_merge( array_intersect( array_filter( explode( ',', (string) $v ) ), $all ), $all ) ) );
			// On the homepage the switched-off sections are saved with that page, so read them from there (not from the site-wide option), or the ticks come back after saving.
			$disabled = (array) ( 'dns_v4_options' === $prefix ? dns_v4_opt_source( 'home_disabled' ) : dns_v4_home_source( 'home_disabled' ) );
			echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( implode( ',', $order ) ) . '" data-sections-input>';
			echo '<ol class="dns-v4-sections" data-sections>';
			foreach ( $order as $s ) {
				echo '<li draggable="true" data-key="' . esc_attr( $s ) . '"><span class="dns-v4-sections__grip" aria-hidden="true">⋮⋮</span>';
				echo '<label><input type="checkbox" name="' . esc_attr( $prefix ) . '[home_enabled][]" value="' . esc_attr( $s ) . '"' . ( in_array( $s, $disabled, true ) ? '' : ' checked' ) . '> ' . esc_html( $sections[ $s ] ) . '</label>';
				echo '<span class="dns-v4-sections__btns"><button type="button" class="button-link" data-move="-1" aria-label="' . esc_attr__( 'Move up', 'dns-theme-v4' ) . '">↑</button><button type="button" class="button-link" data-move="1" aria-label="' . esc_attr__( 'Move down', 'dns-theme-v4' ) . '">↓</button></span></li>';
			}
			echo '</ol>';
			break;

		case 'repeater':
			$rows  = array_values( (array) $v );
			$icons = array_keys( dns_v4_icon_paths() );
			if ( ! empty( $f['dynamic'] ) ) {
				$max = max( 1, (int) $f['rows'] );
				$rows = array_slice( $rows, 0, $max );
				echo '<div class="dns-v4-repeater is-dynamic" data-repeater data-max="' . (int) $max . '" data-next="' . (int) max( 1, count( $rows ) ) . '">';
				echo '<div class="dns-v4-repeater__rows" data-repeater-rows>';
				foreach ( $rows ? $rows : array( array() ) as $i => $row ) {
					echo dns_v4_admin_repeater_row( $name, $i, $row, $f['sub'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
				}
				echo '</div>';
				echo '<template data-repeater-template>' . dns_v4_admin_repeater_row( $name, '__i__', array(), $f['sub'] ) . '</template>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '<button type="button" class="button dns-v4-repeater__add" data-repeater-add>+ ' . esc_html( ! empty( $f['add'] ) ? $f['add'] : __( 'Add row', 'dns-theme-v4' ) ) . '</button>';
				echo '<span class="dns-v4-repeater__limit" data-repeater-limit hidden>' . esc_html( sprintf( /* translators: %d: maximum number of rows */ __( 'Maximum of %d reached.', 'dns-theme-v4' ), $max ) ) . '</span>';
				echo '</div>';
				break;
			}
			echo '<div class="dns-v4-repeater">';
			for ( $i = 0; $i < $f['rows']; $i++ ) {
				$row = isset( $rows[ $i ] ) ? $rows[ $i ] : array();
				echo '<div class="dns-v4-repeater__row"><span class="dns-v4-repeater__n">' . esc_html( $i + 1 ) . '</span>';
				foreach ( $f['sub'] as $sk => $st ) {
					$sv    = isset( $row[ $sk ] ) ? $row[ $sk ] : '';
					$sname = $name . '[' . $i . '][' . $sk . ']';
					$parts = explode( ':', $st, 2 );
					$st    = $parts[0];
					$ph    = isset( $parts[1] ) ? $parts[1] : $sk;
					if ( in_array( $st, array( 'number', 'decimal', 'date' ), true ) ) {
						echo '<label class="dns-v4-repeater__typed"><span>' . esc_html( $ph ) . '</span><input type="' . ( 'date' === $st ? 'date' : 'number' ) . '" name="' . esc_attr( $sname ) . '" value="' . esc_attr( $sv ) . '"' . ( 'decimal' === $st ? ' step="0.01" min="0"' : ( 'number' === $st ? ' step="1" min="0"' : '' ) ) . '></label>';
						continue;
					}
					if ( 'media' === $st ) {
						dns_v4_admin_media_input( $sname, (int) $sv );
					} elseif ( 'icon' === $st ) {
						echo '<select name="' . esc_attr( $sname ) . '">';
						foreach ( $icons as $ic ) {
							echo '<option' . selected( $sv, $ic, false ) . '>' . esc_html( $ic ) . '</option>';
						}
						echo '</select>';
					} elseif ( 'url' === $st ) {
						echo '<input type="url" name="' . esc_attr( $sname ) . '" value="' . esc_attr( $sv ) . '" placeholder="' . esc_attr( $ph ) . '">';
					} elseif ( 'textarea' === $st ) {
						echo '<textarea name="' . esc_attr( $sname ) . '" rows="2" placeholder="' . esc_attr( $ph ) . '">' . esc_textarea( $sv ) . '</textarea>';
					} else {
						echo '<input type="text" name="' . esc_attr( $sname ) . '" value="' . esc_attr( $sv ) . '" placeholder="' . esc_attr( $ph ) . '">';
					}
				}
				echo '</div>';
			}
			echo '</div>';
			break;

		default:
			echo '<input type="' . ( 'url' === $f['type'] ? 'url' : 'text' ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="regular-text">';
	}
	echo empty( $f['dynamic'] ) ? $dns_v4_hint_html : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	echo '</div></div>';
}

/**
 * One row of a dynamic repeater: labelled fields in a grid and a remove button.
 * A sub-field spec is "type:Label (e.g. placeholder)"; a "*" after the type
 * (e.g. "text*") makes the field span two grid columns.
 *
 * @param string     $name Field name, e.g. dns_v4_options[locations].
 * @param int|string $i    Row index (or the __i__ placeholder for the template).
 * @param array      $row  Saved values.
 * @param array      $sub  Sub-field specs.
 * @return string HTML.
 */
function dns_v4_admin_repeater_row( $name, $i, $row, $sub ) {
	$icons = array_keys( dns_v4_icon_paths() );
	$html  = '<div class="dns-v4-repeater__row" data-repeater-row><span class="dns-v4-repeater__n" aria-hidden="true"></span><div class="dns-v4-repeater__fields">';
	foreach ( $sub as $sk => $spec ) {
		$parts = explode( ':', $spec, 2 );
		$type  = $parts[0];
		$wide  = '*' === substr( $type, -1 );
		$type  = rtrim( $type, '*' );
		$text  = isset( $parts[1] ) ? $parts[1] : $sk;
		$label = $text;
		$hint  = '';
		if ( preg_match( '/^(.*?)\s*\((?:e\.g\.\s*)?(.*)\)$/u', $text, $m ) ) {
			$label = $m[1];
			$hint  = $m[2];
		}
		$val   = isset( $row[ $sk ] ) ? $row[ $sk ] : '';
		$sname = $name . '[' . $i . '][' . $sk . ']';
		$html .= '<label class="dns-v4-repeater__fld' . ( $wide ? ' is-wide' : '' ) . '"><span>' . esc_html( $label ) . '</span>';
		if ( in_array( $type, array( 'number', 'decimal' ), true ) ) {
			$html .= '<input type="number" name="' . esc_attr( $sname ) . '" value="' . esc_attr( $val ) . '"' . ( 'decimal' === $type ? ' step="0.01"' : ' step="1"' ) . ' min="0" placeholder="' . esc_attr( $hint ) . '">';
		} elseif ( 'date' === $type ) {
			$html .= '<input type="date" name="' . esc_attr( $sname ) . '" value="' . esc_attr( $val ) . '">';
		} elseif ( 'url' === $type ) {
			$html .= '<input type="url" name="' . esc_attr( $sname ) . '" value="' . esc_attr( $val ) . '" placeholder="' . esc_attr( $hint ) . '">';
		} elseif ( 'textarea' === $type ) {
			$html .= '<textarea name="' . esc_attr( $sname ) . '" rows="2" placeholder="' . esc_attr( $hint ) . '">' . esc_textarea( $val ) . '</textarea>';
		} elseif ( 'media' === $type ) {
			ob_start();
			dns_v4_admin_media_input( $sname, (int) $val );
			$html .= ob_get_clean();
		} elseif ( 'select' === $type ) {
			// Choices are written "value=Label,value=Label" where a hint would go.
			$html .= '<select name="' . esc_attr( $sname ) . '">';
			foreach ( dns_v4_repeater_choices( $hint ) as $ck => $cl ) {
				$html .= '<option value="' . esc_attr( $ck ) . '"' . selected( (string) $val, (string) $ck, false ) . '>' . esc_html( $cl ) . '</option>';
			}
			$html .= '</select>';
		} elseif ( 'icon' === $type ) {
			$html .= '<select name="' . esc_attr( $sname ) . '">';
			foreach ( $icons as $ic ) {
				$html .= '<option' . selected( $val, $ic, false ) . '>' . esc_html( $ic ) . '</option>';
			}
			$html .= '</select>';
		} else {
			$html .= '<input type="text" name="' . esc_attr( $sname ) . '" value="' . esc_attr( $val ) . '" placeholder="' . esc_attr( $hint ) . '">';
		}
		$html .= '</label>';
	}
	return $html . '</div><button type="button" class="dns-v4-repeater__remove" data-repeater-remove aria-label="' . esc_attr__( 'Remove', 'dns-theme-v4' ) . '" title="' . esc_attr__( 'Remove', 'dns-theme-v4' ) . '">&times;</button></div>';
}

/**
 * Media picker input.
 *
 * @param string $name Field name.
 * @param int    $id   Attachment.
 */
function dns_v4_admin_media_input( $name, $id ) {
	$url = $id ? wp_get_attachment_image_url( $id, 'thumbnail' ) : '';
	if ( $id && ! $url ) {
		$url = includes_url( 'images/media/video.png' );
	}
	echo '<span class="dns-v4-media" data-media><input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $id ? $id : '' ) . '" data-media-input>';
	echo '<span class="dns-v4-media__preview" data-media-preview>' . ( $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '' ) . '</span>';
	echo '<button type="button" class="button" data-media-pick>' . esc_html__( 'Choose', 'dns-theme-v4' ) . '</button><button type="button" class="button-link" data-media-clear>' . esc_html__( 'Remove', 'dns-theme-v4' ) . '</button></span>';
}

/**
 * The logo size control: a slider with the number beside it and a live preview of the
 * logo at its real size (assets/js/admin.js keeps it in step with the slider and with
 * the logo pickers above it).
 *
 * @param string $name   Input name.
 * @param int    $value  Height in px (0 on phones = not set: 78% of the computer size).
 * @param string $device 'desktop' (header on a light and a dark background) or 'phone'.
 * @param int    $min    Smallest height.
 * @param int    $max    Largest height.
 */
function dns_v4_admin_logo_size_control( $name, $value, $device = 'desktop', $min = 20, $max = 140 ) {
	$phone = 'phone' === $device;
	if ( $phone && ! $value ) {
		$value = (int) round( (int) dns_v4_opt( 'logo_height' ) * .78 );
	}
	$value = max( $min, min( $max, $value ? $value : 44 ) );
	$main  = (int) dns_v4_opt_source( 'logo_id' );
	$dark  = (int) dns_v4_opt_source( 'logo_light_id' );
	$url   = $main ? wp_get_attachment_image_url( $main, 'medium' ) : '';
	$durl  = $dark ? wp_get_attachment_image_url( $dark, 'medium' ) : '';
	$size  = $phone ? 'phone' : 'desktop';
	$img   = function ( $src, $class ) {
		return $src ? '<img src="' . esc_url( $src ) . '" alt="" class="' . esc_attr( $class ) . '" data-logo-img>' : '<span class="dns-v4-logo-prev__name" data-logo-name>' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
	};
	$icons = $phone ? '<i></i><b></b>' : '<i></i><i></i><i></i><b></b>';
	?>
	<div class="dns-v4-logosize dns-v4-logosize--<?php echo esc_attr( $size ); ?>" data-logo-size style="--logo-h:<?php echo (int) $value; ?>px">
		<div class="dns-v4-logosize__slider">
			<input type="range" min="<?php echo (int) $min; ?>" max="<?php echo (int) $max; ?>" step="1" value="<?php echo (int) $value; ?>" name="<?php echo esc_attr( $name ); ?>" data-logo-range aria-label="<?php echo $phone ? esc_attr__( 'Logo size on phones in pixels', 'dns-theme-v4' ) : esc_attr__( 'Logo size in pixels', 'dns-theme-v4' ); ?>">
			<output data-logo-value><?php echo (int) $value; ?> px</output>
		</div>
		<div class="dns-v4-logosize__previews">
			<div class="dns-v4-logo-prev dns-v4-logo-prev--light">
				<span class="dns-v4-logo-prev__label"><?php echo $phone ? esc_html__( 'Phone · header', 'dns-theme-v4' ) : esc_html__( 'Computer · header', 'dns-theme-v4' ); ?></span>
				<div class="dns-v4-logo-prev__bar"><?php echo $img( $url, 'dns-v4-logo-prev__img dns-v4-logo-prev__img--' . $size ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $icons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</div>
			<div class="dns-v4-logo-prev dns-v4-logo-prev--dark">
				<span class="dns-v4-logo-prev__label"><?php echo $phone ? esc_html__( 'Phone · dark background', 'dns-theme-v4' ) : esc_html__( 'Dark background', 'dns-theme-v4' ); ?></span>
				<div class="dns-v4-logo-prev__bar"><?php echo $img( $durl ? $durl : $url, 'dns-v4-logo-prev__img dns-v4-logo-prev__img--' . $size . ( $durl ? '' : ' is-inverted' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $icons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</div>
		</div>
	</div>
	<?php
}
