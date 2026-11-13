<?php
/**
 * DesignStudio v4 Options (top-level admin menu).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Options schema grouped by tab.
 *
 * @return array
 */
function dns_v4_options_schema() {
	$c = dns_v4_choices();
	return array(
		'layouts' => array(
			'label'  => __( 'Layouts', 'dns-theme-v4' ),
			'fields' => array(
				'header_layout'  => array( 'type' => 'cards', 'label' => __( 'Header', 'dns-theme-v4' ), 'options' => $c['header_layout'] ),
				'hero_layout'    => array( 'type' => 'cards', 'label' => __( 'Homepage hero', 'dns-theme-v4' ), 'options' => $c['hero_layout'] ),
				'card_style'     => array( 'type' => 'cards', 'label' => __( 'Product cards', 'dns-theme-v4' ), 'options' => $c['card_style'] ),
				'shop_layout'    => array( 'type' => 'cards', 'label' => __( 'Shop & category pages', 'dns-theme-v4' ), 'options' => $c['shop_layout'] ),
				'product_layout' => array( 'type' => 'cards', 'label' => __( 'Product page', 'dns-theme-v4' ), 'options' => $c['product_layout'] ),
				'footer_layout'  => array( 'type' => 'cards', 'label' => __( 'Footer', 'dns-theme-v4' ), 'options' => $c['footer_layout'] ),
				'blog_layout'    => array( 'type' => 'cards', 'label' => __( 'Blog', 'dns-theme-v4' ), 'options' => $c['blog_layout'] ),
				'faq_landing'    => array( 'type' => 'cards', 'label' => __( 'FAQ landing page (/faqs/) — preview either with ?faq_layout=concierge or ?faq_layout=explorer. A page using the “FAQs” template can choose its own layout.', 'dns-theme-v4' ), 'options' => $c['faq_landing'] ),
				'blog_author'    => array( 'type' => 'checkbox', 'label' => __( 'Show the author on blog posts and FAQs (each blog post can override this in its “Author” box; when off, no FAQ shows its author)', 'dns-theme-v4' ) ),
				'nav_source'     => array( 'type' => 'select', 'label' => __( 'Main navigation', 'dns-theme-v4' ), 'options' => $c['nav_source'] ),
				'header_sticky'  => array( 'type' => 'checkbox', 'label' => __( 'Sticky header', 'dns-theme-v4' ) ),
				'topbar'         => array( 'type' => 'checkbox', 'label' => __( 'Top bar with phone & address', 'dns-theme-v4' ) ),
				'topbar_social'  => array( 'type' => 'checkbox', 'label' => __( 'Show social icons in the top bar', 'dns-theme-v4' ) ),
				'promo_bar_enabled'  => array( 'type' => 'checkbox', 'label' => __( 'Rotating promotion bar in the top bar — the messages below take turns on the left, followed by your address and hours', 'dns-theme-v4' ) ),
				'promo_bar_interval' => array( 'type' => 'number', 'label' => __( 'Promotion bar: seconds each message stays (2–60)', 'dns-theme-v4' ) ),
				'promo_messages'     => array( 'type' => 'repeater', 'dynamic' => true, 'rows' => 10, 'add' => __( 'Add message', 'dns-theme-v4' ), 'label' => __( 'Promotion messages — they take turns in the top bar. The link is optional and makes the message clickable.', 'dns-theme-v4' ), 'sub' => array( 'message' => 'text*:Message (e.g. Free delivery on every spa this month)', 'link' => 'url*:Link, optional (e.g. https://…/promotions)' ) ),
				'announcements'  => array( 'type' => 'checkbox', 'label' => __( 'Show notification bars (managed under DesignStudio v4 Options → Notification Bars)', 'dns-theme-v4' ) ),
			),
		),
		'design'  => array(
			'label'  => __( 'Design', 'dns-theme-v4' ),
			'fields' => array(
				'color_mode'    => array( 'type' => 'cards', 'label' => __( 'Color mode', 'dns-theme-v4' ), 'options' => $c['color_mode'] ),
				'mode_toggle'   => array( 'type' => 'checkbox', 'label' => __( 'Let visitors switch light / dark (sun & moon button, remembered per visitor)', 'dns-theme-v4' ) ),
				'palette'       => array( 'type' => 'palette', 'label' => __( 'Color palette (each has a matching dark version)', 'dns-theme-v4' ), 'options' => $c['palette'] ),
				'color_primary' => array( 'type' => 'color', 'label' => __( 'Custom: primary', 'dns-theme-v4' ) ),
				'color_accent'  => array( 'type' => 'color', 'label' => __( 'Custom: accent (buttons)', 'dns-theme-v4' ) ),
				'color_ink'     => array( 'type' => 'color', 'label' => __( 'Custom: ink (text & dark sections)', 'dns-theme-v4' ) ),
				'color_surface' => array( 'type' => 'color', 'label' => __( 'Custom: surface (tinted sections)', 'dns-theme-v4' ) ),
				'font_pair'     => array( 'type' => 'select', 'label' => __( 'Typography', 'dns-theme-v4' ), 'options' => $c['font_pair'] ),
				'radius'        => array( 'type' => 'select', 'label' => __( 'Corner style', 'dns-theme-v4' ), 'options' => $c['radius'] ),
				'logo_id'       => array( 'type' => 'media', 'label' => __( 'Logo', 'dns-theme-v4' ) ),
				'logo_light_id' => array( 'type' => 'media', 'label' => __( 'Logo for dark backgrounds (optional — otherwise the logo is shown in white)', 'dns-theme-v4' ) ),
				'logo_height'   => array( 'type' => 'number', 'label' => __( 'Logo height (px)', 'dns-theme-v4' ) ),
			),
		),
		'leads'   => array(
			'label'  => __( 'Lead Generation', 'dns-theme-v4' ),
			'fields' => array(
				'lead_form_mode'    => array( 'type' => 'select', 'label' => __( 'Quote form', 'dns-theme-v4' ), 'options' => $c['lead_form_mode'] ),
				'gf_native'         => array( 'type' => 'checkbox', 'label' => __( 'Render Gravity Forms without jQuery — DesignStudio v4 draws the form, Gravity Forms still validates, saves entries, sends notifications and runs feeds. Forms using unsupported features (file upload, CAPTCHA, pricing, save & continue) automatically use Gravity Forms’ own output.', 'dns-theme-v4' ) ),
				'gravity_shortcode' => array( 'type' => 'text', 'label' => __( 'Gravity Forms shortcode (when selected above)', 'dns-theme-v4' ) ),
				'lead_email_to'     => array( 'type' => 'text', 'label' => __( 'Send lead alerts to (comma-separated emails)', 'dns-theme-v4' ) ),
				'lead_webhook'      => array( 'type' => 'url', 'label' => __( 'CRM webhook URL (optional — JSON POST for every lead)', 'dns-theme-v4' ) ),
				'quote_label'       => array( 'type' => 'text', 'label' => __( 'Quote button label', 'dns-theme-v4' ) ),
				'lead_interests'    => array( 'type' => 'textarea', 'label' => __( 'Interest options (one per line)', 'dns-theme-v4' ) ),
				'lead_thanks'       => array( 'type' => 'textarea', 'label' => __( 'Thank-you message', 'dns-theme-v4' ) ),
				'lead_consent'      => array( 'type' => 'text', 'label' => __( 'Consent note under forms', 'dns-theme-v4' ) ),
				'sticky_mobile_bar' => array( 'type' => 'checkbox', 'label' => __( 'Sticky mobile action bar (Call · Quote · Visit)', 'dns-theme-v4' ) ),
				'floating_quote'    => array( 'type' => 'checkbox', 'label' => __( 'Floating quote button (“Explore My Options”) on desktop', 'dns-theme-v4' ) ),
				'exit_popup'        => array( 'type' => 'checkbox', 'label' => __( 'Exit-intent offer popup', 'dns-theme-v4' ) ),
				'exit_title'        => array( 'type' => 'text', 'label' => __( 'Exit offer: headline', 'dns-theme-v4' ) ),
				'exit_text'         => array( 'type' => 'textarea', 'label' => __( 'Exit offer: text', 'dns-theme-v4' ) ),
				'exit_button'       => array( 'type' => 'text', 'label' => __( 'Exit offer: button', 'dns-theme-v4' ) ),
				'exit_image'        => array( 'type' => 'media', 'label' => __( 'Exit offer: image', 'dns-theme-v4' ) ),
				'quiz_title'        => array( 'type' => 'text', 'label' => __( 'Hot tub finder: headline', 'dns-theme-v4' ) ),
				'quiz_text'         => array( 'type' => 'textarea', 'label' => __( 'Hot tub finder: intro', 'dns-theme-v4' ) ),
			),
		),
		'financing' => array(
			'label'  => __( 'Financing', 'dns-theme-v4' ),
			'fields' => array(
				'_section_fin_show'      => array( 'type' => 'heading', 'label' => __( 'Show financing', 'dns-theme-v4' ), 'desc' => __( 'The payment calculator on the home page, the [dns_v4_financing] shortcode, and the “as low as” monthly estimates on product pages.', 'dns-theme-v4' ) ),
				'financing_enabled'      => array( 'type' => 'checkbox', 'label' => __( 'Show the financing calculator and “as low as” estimates', 'dns-theme-v4' ) ),
				'_section_fin_copy'      => array( 'type' => 'heading', 'label' => __( 'What visitors read', 'dns-theme-v4' ), 'desc' => __( 'Lead with the benefit to the buyer, not the price.', 'dns-theme-v4' ) ),
				'financing_eyebrow'      => array( 'type' => 'text', 'label' => __( 'Eyebrow', 'dns-theme-v4' ) ),
				'financing_title'        => array( 'type' => 'text', 'label' => __( 'Headline', 'dns-theme-v4' ) ),
				'financing_text'         => array( 'type' => 'textarea', 'label' => __( 'Intro text', 'dns-theme-v4' ) ),
				'financing_benefits'     => array( 'type' => 'textarea', 'label' => __( 'Benefit bullets (one per line)', 'dns-theme-v4' ) ),
				'financing_cta'          => array( 'type' => 'text', 'label' => __( 'Button label (opens the quote form with the estimate attached)', 'dns-theme-v4' ) ),
				'financing_disclaimer'   => array( 'type' => 'textarea', 'label' => __( 'Disclaimer', 'dns-theme-v4' ) ),
				'_section_fin_products'  => array( 'type' => 'heading', 'label' => __( 'What can be financed', 'dns-theme-v4' ), 'desc' => __( 'One tab per product. Min and Max set the “Amount financed” slider range for that tab.', 'dns-theme-v4' ) ),
				'financing_products'     => array( 'type' => 'repeater', 'dynamic' => true, 'rows' => 8, 'add' => __( 'Add product tab', 'dns-theme-v4' ), 'label' => __( 'Product tabs', 'dns-theme-v4' ), 'sub' => array( 'label' => 'text*:Tab label (e.g. Hot Tub)', 'interest' => 'text*:Lead interest (e.g. Hot Tubs)', 'min' => 'number:Min $', 'max' => 'number:Max $', 'default' => 'number:Start at $', 'step' => 'number:Step $' ) ),
				'_section_fin_terms'     => array( 'type' => 'heading', 'label' => __( 'Terms and rates', 'dns-theme-v4' ), 'desc' => __( 'The term slider runs across the terms you list. The APR below applies unless a scheduled rate event is active.', 'dns-theme-v4' ) ),
				'financing_terms'        => array( 'type' => 'text', 'label' => __( 'Terms offered, in months (comma-separated)', 'dns-theme-v4' ) ),
				'financing_default_term' => array( 'type' => 'number', 'label' => __( 'Term selected by default (months)', 'dns-theme-v4' ) ),
				'financing_apr'          => array( 'type' => 'text', 'label' => __( 'Default APR (%)', 'dns-theme-v4' ) ),
				'financing_rules'        => array( 'type' => 'repeater', 'dynamic' => true, 'rows' => 12, 'add' => __( 'Add rate event', 'dns-theme-v4' ), 'label' => __( 'Scheduled rate events — set it and forget it. Between the dates the APR changes automatically; leave “Max term” blank to apply to every term.', 'dns-theme-v4' ), 'sub' => array( 'label' => 'text*:Event name (e.g. Spring Wellness Event)', 'start' => 'date:Start', 'end' => 'date:End', 'apr' => 'decimal:APR %', 'max_term' => 'number:Max term (months)' ) ),
			),
		),
		'store'   => array(
			'label'  => __( 'Store', 'dns-theme-v4' ),
			'fields' => array(
				'quote_unpriced'      => array( 'type' => 'checkbox', 'label' => __( 'Products without a price are sold by quote (show the quote button instead of Add to cart)', 'dns-theme-v4' ) ),
				'mini_cart'           => array( 'type' => 'checkbox', 'label' => __( 'Slide-out cart drawer', 'dns-theme-v4' ) ),
				'free_ship_threshold' => array( 'type' => 'number', 'label' => __( 'Free-shipping progress bar threshold ($, 0 = off)', 'dns-theme-v4' ) ),
				'shop_per_page'       => array( 'type' => 'number', 'label' => __( 'Products per page', 'dns-theme-v4' ) ),
			),
		),
		'content' => array(
			'label'  => __( 'Content', 'dns-theme-v4' ),
			'fields' => array(
				'content_faq'           => array( 'type' => 'heading', 'label' => __( 'FAQs', 'dns-theme-v4' ), 'desc' => __( 'Questions and answers by product line, at /faqs/.', 'dns-theme-v4' ) ),
				'faq_enabled'           => array( 'type' => 'checkbox', 'label' => __( 'Turn on FAQs (when off, the FAQ pages and the FAQs admin menu are hidden; your FAQs are kept)', 'dns-theme-v4' ) ),
				'content_portfolio'     => array( 'type' => 'heading', 'label' => __( 'Portfolio', 'dns-theme-v4' ), 'desc' => __( 'Your customers’ stories and photos of the work you did for them — one page per customer, written for your business only. Customers can send theirs with the “Share Your Story” form.', 'dns-theme-v4' ) ),
				'portfolio_enabled'     => array( 'type' => 'checkbox', 'label' => __( 'Turn on the Portfolio (when off, its pages and admin menu are hidden; your stories are kept)', 'dns-theme-v4' ) ),
				'portfolio_name'        => array( 'type' => 'text', 'label' => __( 'Name shown on the site (e.g. Portfolio, Owner Stories, Our Work, Happy Customers)', 'dns-theme-v4' ) ),
				'portfolio_singular'    => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Story, Project)', 'dns-theme-v4' ) ),
				'portfolio_slug'        => array( 'type' => 'text', 'label' => __( 'Web address (e.g. portfolio, owner-stories, our-work, happy-customers) — must not match the address of an existing page', 'dns-theme-v4' ) ),
				'portfolio_url_name'    => array( 'type' => 'checkbox', 'label' => __( 'Start each story’s web address with the customer’s first name (megan-limelight-owner-in-vernon instead of limelight-owner-in-vernon)', 'dns-theme-v4' ) ),
				'portfolio_intro'       => array( 'type' => 'textarea', 'label' => __( 'Intro text on the Portfolio page', 'dns-theme-v4' ) ),
				'content_video'         => array( 'type' => 'heading', 'label' => __( 'Video Library', 'dns-theme-v4' ), 'desc' => __( 'Your own videos, each on its own watch page that Google can index as a video. Videos play from your Media Library (upload the MP4) — never from YouTube or Vimeo embeds.', 'dns-theme-v4' ) ),
				'video_enabled'         => array( 'type' => 'checkbox', 'label' => __( 'Turn on the Video Library (when off, its pages, video sitemap and admin menu are hidden; your videos are kept)', 'dns-theme-v4' ) ),
				'video_name'            => array( 'type' => 'text', 'label' => __( 'Name shown on the site (e.g. Video Library, Videos, How-To Videos)', 'dns-theme-v4' ) ),
				'video_singular'        => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Video)', 'dns-theme-v4' ) ),
				'video_slug'            => array( 'type' => 'text', 'label' => __( 'Web address (e.g. videos, video-library, watch) — must not match the address of an existing page', 'dns-theme-v4' ) ),
				'video_intro'           => array( 'type' => 'textarea', 'label' => __( 'Intro text on the Video Library page', 'dns-theme-v4' ) ),
				'content_locations'     => array( 'type' => 'heading', 'label' => __( 'Locations', 'dns-theme-v4' ), 'desc' => __( 'Your showrooms and the towns each one serves, edited under the Locations admin menu. Showrooms appear in the footer, the homepage “Visit us” section and on the Locations page; each town gets its own “near {town}” page.', 'dns-theme-v4' ) ),
				'locations_enabled'     => array( 'type' => 'checkbox', 'label' => __( 'Turn on Locations (when off, the Locations pages and admin menu are hidden and the footer, homepage “Visit us” section and contact page use the main address under Contact; your locations are kept)', 'dns-theme-v4' ) ),
				'locations_name'        => array( 'type' => 'text', 'label' => __( 'Name shown on the site (e.g. Locations, Showrooms, Visit Us)', 'dns-theme-v4' ) ),
				'locations_singular'    => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Location, Showroom)', 'dns-theme-v4' ) ),
				'locations_slug'        => array( 'type' => 'text', 'label' => __( 'Web address (e.g. locations, showrooms, visit) — must not match the address of an existing page', 'dns-theme-v4' ) ),
				'locations_intro'       => array( 'type' => 'textarea', 'label' => __( 'Intro text on the Locations page', 'dns-theme-v4' ) ),
				'content_promotions'    => array( 'type' => 'heading', 'label' => __( 'Promotions', 'dns-theme-v4' ), 'desc' => __( 'Sales, financing offers and in-store events, edited under the Promotions admin menu. Each one shows between its start and end time, then moves to Draft by itself; it can also announce itself in the notification bar.', 'dns-theme-v4' ) ),
				'promotions_enabled'    => array( 'type' => 'checkbox', 'label' => __( 'Turn on Promotions (when off, the Promotions pages, their notification bars and the admin menu are hidden; your promotions are kept)', 'dns-theme-v4' ) ),
				'promotions_name'       => array( 'type' => 'text', 'label' => __( 'Name shown on the site (e.g. Promotions, Specials, Offers, Events)', 'dns-theme-v4' ) ),
				'promotions_singular'   => array( 'type' => 'text', 'label' => __( 'Name for one item (e.g. Promotion, Special, Offer)', 'dns-theme-v4' ) ),
				'promotions_slug'       => array( 'type' => 'text', 'label' => __( 'Web address (e.g. promotions, specials, offers) — must not match the address of an existing page', 'dns-theme-v4' ) ),
				'promotions_intro'      => array( 'type' => 'textarea', 'label' => __( 'Intro text on the Promotions page', 'dns-theme-v4' ) ),
				'promotions_shop'       => array( 'type' => 'select', 'label' => __( 'Sale products on the Promotions page (an “On sale now” shop block; WooCommerce)', 'dns-theme-v4' ), 'options' => $c['promotions_shop'] ),
				'promotions_shop_title' => array( 'type' => 'text', 'label' => __( 'Sale products: heading', 'dns-theme-v4' ) ),
				'promotions_shop_text'  => array( 'type' => 'textarea', 'label' => __( 'Sale products: intro text', 'dns-theme-v4' ) ),
				'promotions_terms'      => array( 'type' => 'textarea', 'label' => __( 'Default fine print on promotion pages, one point per line (used when a promotion’s own Fine print is blank; empty both = no Fine print section)', 'dns-theme-v4' ) ),
				'promotions_form'       => array( 'type' => 'text', 'label' => __( 'Default form on promotion pages: a form shortcode, e.g. [gravityform id="3" title="false"] (blank = the theme’s quote form). Each promotion can use its own form instead.', 'dns-theme-v4' ) ),
			),
		),
		'contact' => array(
			'label'  => __( 'Contact', 'dns-theme-v4' ),
			'fields' => array(
				'phone'            => array( 'type' => 'text', 'label' => __( 'Phone', 'dns-theme-v4' ) ),
				'email'            => array( 'type' => 'text', 'label' => __( 'Email', 'dns-theme-v4' ) ),
				'address_line1'    => array( 'type' => 'text', 'label' => __( 'Main address, line 1 (top bar, footer and search results)', 'dns-theme-v4' ) ),
				'address_line2'    => array( 'type' => 'text', 'label' => __( 'Main address, line 2 (city, state, ZIP)', 'dns-theme-v4' ) ),
				'map_url'          => array( 'type' => 'url', 'label' => __( 'Directions link (blank = Google Maps search)', 'dns-theme-v4' ) ),
				'hours'            => array( 'type' => 'textarea', 'label' => __( 'Showroom hours', 'dns-theme-v4' ) ),
				'footer_tagline'   => array( 'type' => 'textarea', 'label' => __( 'Footer tagline', 'dns-theme-v4' ) ),
				'social_facebook'  => array( 'type' => 'url', 'label' => 'Facebook' ),
				'social_instagram' => array( 'type' => 'url', 'label' => 'Instagram' ),
				'social_youtube'   => array( 'type' => 'url', 'label' => 'YouTube' ),
				'social_pinterest' => array( 'type' => 'url', 'label' => 'Pinterest' ),
				'social_google'    => array( 'type' => 'url', 'label' => __( 'Google Business', 'dns-theme-v4' ) ),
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
	return array(
		'home_order'      => array( 'type' => 'sections', 'label' => __( 'Sections — drag order & visibility', 'dns-theme-v4' ) ),
		'hero_eyebrow'    => array( 'type' => 'text', 'label' => __( 'Hero eyebrow', 'dns-theme-v4' ) ),
		'hero_title'      => array( 'type' => 'text', 'label' => __( 'Hero headline', 'dns-theme-v4' ) ),
		'hero_subtitle'   => array( 'type' => 'textarea', 'label' => __( 'Hero subtitle', 'dns-theme-v4' ) ),
		'hero_cta2_text'  => array( 'type' => 'text', 'label' => __( 'Hero button (the hot tub finder by default)', 'dns-theme-v4' ) ),
		'hero_cta2_link'  => array( 'type' => 'text', 'label' => __( 'Hero button link', 'dns-theme-v4' ) ),
		'hero_cta_text'   => array( 'type' => 'text', 'label' => __( 'Extra quote button (optional — leave empty so the finder is the hero’s one action)', 'dns-theme-v4' ) ),
		'hero_media_type' => array( 'type' => 'select', 'label' => __( 'Hero media', 'dns-theme-v4' ), 'options' => array( 'image' => 'Image', 'video' => 'Video' ) ),
		'hero_image'      => array( 'type' => 'media', 'label' => __( 'Hero image (also video poster)', 'dns-theme-v4' ) ),
		'hero_video'      => array( 'type' => 'media', 'label' => __( 'Hero video', 'dns-theme-v4' ) ),
		'hero_form_title' => array( 'type' => 'text', 'label' => __( 'Split hero: form title', 'dns-theme-v4' ) ),
		'hero_form_text'  => array( 'type' => 'text', 'label' => __( 'Split hero: form intro', 'dns-theme-v4' ) ),
		'hero_slides'     => array( 'type' => 'repeater', 'label' => __( 'Editorial / showcase tiles', 'dns-theme-v4' ), 'rows' => 4, 'sub' => array( 'image' => 'media', 'title' => 'text', 'link' => 'text' ) ),
		'trust_items'     => array( 'type' => 'repeater', 'label' => __( 'Trust bar', 'dns-theme-v4' ), 'rows' => 4, 'sub' => array( 'icon' => 'icon', 'text' => 'text' ) ),
		'why_title'       => array( 'type' => 'text', 'label' => __( 'Why us: headline', 'dns-theme-v4' ) ),
		'why_text'        => array( 'type' => 'textarea', 'label' => __( 'Why us: intro', 'dns-theme-v4' ) ),
		'why_items'       => array( 'type' => 'repeater', 'label' => __( 'Why us: reasons', 'dns-theme-v4' ), 'rows' => 4, 'sub' => array( 'icon' => 'icon', 'title' => 'text', 'text' => 'text' ) ),
		'offer_eyebrow'   => array( 'type' => 'text', 'label' => __( 'Offer: eyebrow', 'dns-theme-v4' ) ),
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

add_action(
	'admin_menu',
	function () {
		add_menu_page( __( 'DesignStudio v4 Options', 'dns-theme-v4' ), __( 'DesignStudio v4 Options', 'dns-theme-v4' ), 'edit_theme_options', 'dns-v4-options', 'dns_v4_render_options_page', 'dashicons-admin-customizer', 59 );
		// First submenu item = the options screen itself (otherwise WordPress repeats the menu title).
		add_submenu_page( 'dns-v4-options', __( 'DesignStudio v4 Options', 'dns-theme-v4' ), __( 'Settings', 'dns-theme-v4' ), 'edit_theme_options', 'dns-v4-options', 'dns_v4_render_options_page' );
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
	function ( $hook ) {
		if ( 'toplevel_page_dns-v4-options' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'dns-v4-admin-options', DNS_V4_URI . '/assets/css/admin-options.css', array(), (string) filemtime( DNS_V4_DIR . '/assets/css/admin-options.css' ) );
		wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
	}
);

/**
 * Whether the current admin screen is one of the theme's options screens
 * (Settings, Notification Bars, Edit Notification Bar).
 *
 * @return bool
 */
function dns_v4_is_options_screen() {
	global $plugin_page;
	return $plugin_page && ( 'dns-v4-options' === $plugin_page || 'dns-v4-options' === get_admin_page_parent() );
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
 * Sanitize the whole options array.
 *
 * @param array $in Input.
 * @return array
 */
function dns_v4_sanitize_options( $in ) {
	$in  = is_array( $in ) ? $in : array();
	$out = array();
	foreach ( dns_v4_options_schema() as $tab ) {
		$out = array_merge( $out, dns_v4_sanitize_fields( $in, $tab['fields'] ) );
	}
	// Bust caches that depend on options.
	dns_v4_delete_lang_transient( 'dns_v4_auto_nav' );
	return $out;
}

/**
 * Sanitize submitted values for a set of fields (shared by DesignStudio v4 Options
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
		if ( 'heading' === $f['type'] ) {
			continue; // A section title in the screen, not a setting.
		}
		$raw = isset( $in[ $key ] ) ? $in[ $key ] : null;
		switch ( $f['type'] ) {
			case 'checkbox':
				$out[ $key ] = empty( $raw ) ? 0 : 1;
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
 * Render the options screen.
 */
function dns_v4_render_options_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$schema = dns_v4_options_schema();
	$tab    = isset( $_GET['tab'] ) && isset( $schema[ sanitize_key( $_GET['tab'] ) ] ) ? sanitize_key( $_GET['tab'] ) : 'layouts'; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="wrap dns-v4-admin">
		<header class="dns-v4-admin__head">
			<div>
				<h1><?php esc_html_e( 'DesignStudio v4 Options', 'dns-theme-v4' ); ?></h1>
				<p><?php esc_html_e( 'Choose layouts and design, tune lead capture, and manage homepage content. Changes apply instantly across the site.', 'dns-theme-v4' ); ?></p>
			</div>
			<div class="dns-v4-admin__links">
				<?php if ( dns_v4_home_page_id() ) : ?>
					<a class="button" href="<?php echo esc_url( get_edit_post_link( dns_v4_home_page_id() ) ); ?>"><?php esc_html_e( 'Edit homepage content', 'dns-theme-v4' ); ?></a>
				<?php endif; ?>
				<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=dns_v4_lead' ) ); ?>"><?php esc_html_e( 'Leads inbox', 'dns-theme-v4' ); ?></a>
				<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'View site', 'dns-theme-v4' ); ?></a>
			</div>
		</header>

		<?php dns_v4_contrast_notice(); ?>

		<?php if ( dns_v4_is_multilingual() ) : ?>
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

		<div class="notice notice-info inline dns-v4-notice" style="margin:0 0 16px"><p>
			<?php if ( dns_v4_home_page_id() ) : ?>
				<?php
				printf(
					/* translators: %s: link to the homepage's edit screen */
					esc_html__( 'Homepage content (hero, section order, trust bar, why-us, offer, testimonials and final call to action) is edited on the homepage itself: %s.', 'dns-theme-v4' ),
					'<a href="' . esc_url( get_edit_post_link( dns_v4_home_page_id() ) ) . '">' . esc_html( get_the_title( dns_v4_home_page_id() ) ) . '</a>'
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			<?php else : ?>
				<?php esc_html_e( 'Homepage content is edited on the page set as your homepage — choose one under Settings → Reading → "A static page".', 'dns-theme-v4' ); ?>
			<?php endif; ?>
		</p></div>
		<form method="post" action="options.php">
			<?php settings_fields( 'dns_v4_options' ); ?>
			<nav class="dns-v4-tabs" role="tablist">
				<?php foreach ( $schema as $key => $t ) : ?>
					<button type="button" role="tab" class="dns-v4-tab" data-tab="<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo $key === $tab ? 'true' : 'false'; ?>"><?php echo esc_html( $t['label'] ); ?></button>
				<?php endforeach; ?>
			</nav>

			<?php foreach ( $schema as $key => $t ) : ?>
				<section class="dns-v4-panel" data-panel="<?php echo esc_attr( $key ); ?>" <?php echo $key === $tab ? '' : 'hidden'; ?>>
					<?php
					foreach ( $t['fields'] as $fk => $f ) {
						dns_v4_render_option_field( $fk, $f );
					}
					?>
				</section>
			<?php endforeach; ?>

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
	$v    = 'dns_v4_options' === $prefix ? dns_v4_opt_source( $key ) : dns_v4_home_source( $key );
	$name = $prefix . '[' . $key . ']';
	if ( 'heading' === $f['type'] ) {
		echo '<div class="dns-v4-section"><h3>' . esc_html( $f['label'] ) . '</h3>' . ( ! empty( $f['desc'] ) ? '<p>' . esc_html( $f['desc'] ) . '</p>' : '' ) . '</div>';
		return;
	}
	echo '<div class="dns-v4-field dns-v4-field--' . esc_attr( $f['type'] ) . ( ! empty( $f['dynamic'] ) ? ' dns-v4-field--dynamic' : '' ) . '">';
	echo '<div class="dns-v4-field__label">' . esc_html( $f['label'] ) . '</div><div class="dns-v4-field__control">';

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

		case 'checkbox':
			echo '<label class="dns-v4-switch"><input type="checkbox" name="' . esc_attr( $name ) . '" value="1"' . checked( (int) $v, 1, false ) . '><span></span></label>';
			break;

		case 'textarea':
			echo '<textarea name="' . esc_attr( $name ) . '" rows="3" class="large-text">' . esc_textarea( $v ) . '</textarea>';
			break;

		case 'number':
			echo '<input type="number" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="small-text" min="0">';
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
			$disabled = (array) dns_v4_opt_source( 'home_disabled' );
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
