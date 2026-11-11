<?php
/**
 * Template helpers.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the site logo (keeps the site's existing logo).
 *
 * @param string $variant 'default' | 'light' (for dark / transparent backgrounds).
 * @param string $class   Extra classes on the <img>.
 */
function dns_v4_logo( $variant = 'default', $class = '' ) {
	$id = (int) dns_v4_opt( 'logo_id' );
	if ( 'light' === $variant && (int) dns_v4_opt( 'logo_light_id' ) ) {
		$id = (int) dns_v4_opt( 'logo_light_id' );
	}
	echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="dns-v4-logo inline-flex items-center shrink-0" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . ' — ' . esc_attr__( 'Home', 'dns-theme-v4' ) . '">';
	if ( $id && wp_attachment_is_image( $id ) ) {
		$light_id     = (int) dns_v4_opt( 'logo_light_id' );
		$needs_invert = ( 'light' === $variant && ! $light_id );
		// In dark mode the regular logo swaps for the dark-background logo, or is shown in white.
		$mode_class = 'light' === $variant ? '' : ( $light_id ? 'dns-v4-logo__img--has-dark ' : 'dns-v4-logo__img--auto ' );
		$attr       = array(
			'alt'           => get_bloginfo( 'name' ),
			'loading'       => 'eager',
			'fetchpriority' => 'high',
			'decoding'      => 'async',
		);
		echo wp_get_attachment_image( $id, 'medium', false, array_merge( $attr, array( 'class' => trim( 'dns-v4-logo__img object-contain ' . $mode_class . ( $needs_invert ? 'dns-v4-logo-invert ' : '' ) . $class ) ) ) );
		if ( 'light' !== $variant && $light_id ) {
			echo wp_get_attachment_image( $light_id, 'medium', false, array_merge( $attr, array( 'class' => trim( 'dns-v4-logo__img dns-v4-logo__img--dark object-contain ' . $class ), 'fetchpriority' => 'low' ) ) );
		}
	} else {
		echo '<span class="font-display text-2xl font-semibold tracking-tight">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
	}
	echo '</a>';
}

/**
 * Digits-only phone for tel: links.
 *
 * @param string $phone Phone.
 * @return string
 */
function dns_v4_tel( $phone = null ) {
	$phone = null === $phone ? dns_v4_opt( 'phone' ) : $phone;
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/**
 * Slides for the top-bar promotion bar: each promotion message, then the
 * address and the opening hours (the latter two only if set).
 *
 * @return array[] Each: icon, text, link ('' when not clickable).
 */
function dns_v4_promo_slides() {
	$slides = array();
	foreach ( (array) dns_v4_opt( 'promo_messages' ) as $row ) {
		$message = trim( (string) ( isset( $row['message'] ) ? $row['message'] : '' ) );
		if ( '' !== $message ) {
			$slides[] = array(
				'icon' => 'gift',
				'text' => $message,
				'link' => isset( $row['link'] ) ? trim( (string) $row['link'] ) : '',
			);
		}
	}
	if ( ! $slides ) {
		return array();
	}
	$address = trim( dns_v4_opt( 'address_line1' ) . ', ' . dns_v4_opt( 'address_line2' ), ', ' );
	if ( '' !== $address ) {
		$slides[] = array(
			'icon' => 'pin',
			'text' => $address,
			'link' => dns_v4_map_url(),
		);
	}
	$hours = array_filter( array_map( 'trim', explode( "
", (string) dns_v4_opt( 'hours' ) ) ) );
	if ( $hours ) {
		$slides[] = array(
			'icon' => 'clock',
			'text' => implode( ' • ', $hours ),
			'link' => '',
		);
	}
	return $slides;
}

/**
 * Directions URL for the main showroom.
 *
 * @return string
 */
function dns_v4_map_url() {
	$url = dns_v4_opt( 'map_url' );
	if ( $url ) {
		return $url;
	}
	$addr = trim( dns_v4_opt( 'address_line1' ) . ' ' . dns_v4_opt( 'address_line2' ) );
	return $addr ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $addr ) : '#';
}

/**
 * Showroom locations: the published showrooms (Locations admin menu,
 * inc/locations.php), or the main address when there are none.
 *
 * @return array[] name, line1, line2, phone, map (directions), url (its page, or '').
 */
function dns_v4_locations() {
	$out = array();
	foreach ( dns_v4_showrooms() as $loc ) {
		$out[] = array(
			'name'  => $loc['name'],
			'line1' => $loc['line1'],
			'line2' => $loc['line2'],
			'phone' => $loc['phone'],
			'map'   => $loc['map'] ? $loc['map'] : dns_v4_map_url(),
			'url'   => $loc['url'],
		);
	}
	if ( ! $out && dns_v4_opt( 'address_line1' ) ) {
		$out[] = array(
			'name'  => __( 'Showroom', 'dns-theme-v4' ),
			'line1' => dns_v4_opt( 'address_line1' ),
			'line2' => dns_v4_opt( 'address_line2' ),
			'phone' => dns_v4_opt( 'phone' ),
			'map'   => dns_v4_map_url(),
			'url'   => '',
		);
	}
	return $out;
}

/**
 * Active social profiles.
 *
 * @return array network => url
 */
function dns_v4_socials() {
	$out = array();
	foreach ( array( 'facebook', 'instagram', 'youtube', 'pinterest', 'google' ) as $n ) {
		$url = dns_v4_opt( 'social_' . $n );
		if ( $url ) {
			$out[ $n ] = $url;
		}
	}
	return $out;
}

/**
 * Lead interest options.
 *
 * @return string[]
 */
function dns_v4_interests() {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) dns_v4_opt( 'lead_interests' ) ) ) ) );
}

/**
 * Lead interest options as entered in the default (source) language.
 *
 * @return string[]
 */
function dns_v4_source_interests() {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) dns_v4_opt_source( 'lead_interests' ) ) ) ) );
}

/**
 * Interest option in the current language for one of the theme's built-in
 * interests (templates preselect them by their English name). Matched by
 * position in the interest list, so it follows translations made in WPML
 * String Translation.
 *
 * @param string $name English name, e.g. 'Hot Tubs'.
 * @return string
 */
function dns_v4_interest( $name ) {
	$i = array_search( $name, dns_v4_source_interests(), true );
	if ( false === $i ) {
		$i = array_search( $name, array( 'Hot Tubs', 'Swim Spas', 'Saunas', 'Cold Plunge', 'Water Care', 'Service & Repair' ), true );
	}
	$current = dns_v4_interests();
	return ( false !== $i && isset( $current[ $i ] ) ) ? $current[ $i ] : $name;
}

/**
 * Lead timeline choices.
 *
 * @return string[]
 */
function dns_v4_timelines() {
	return array( __( 'ASAP', 'dns-theme-v4' ), __( '1–3 months', 'dns-theme-v4' ), __( '3–6 months', 'dns-theme-v4' ), __( 'Just researching', 'dns-theme-v4' ) );
}

/**
 * Lead timeline choices in the default (source) language.
 *
 * @return string[]
 */
function dns_v4_source_timelines() {
	$switched = switch_to_locale( dns_v4_default_locale() );
	$list     = dns_v4_timelines();
	if ( $switched ) {
		restore_previous_locale();
	}
	return $list;
}

/**
 * A visitor's answer from one of the lists above, converted to the same entry
 * in the site's default language — so the Leads inbox, emails and CRM get
 * consistent values whatever language the form was filled in.
 *
 * @param string   $value   Submitted value.
 * @param string[] $current Choices in the visitor's language.
 * @param string[] $source  The same choices in the default language.
 * @return string
 */
function dns_v4_to_source_choice( $value, $current, $source ) {
	$i = array_search( $value, $current, true );
	return ( false !== $i && isset( $source[ $i ] ) ) ? $source[ $i ] : $value;
}

/**
 * Render the lead form (native or Gravity Forms).
 *
 * @param array $args {
 *   @type string $source   Where the form lives (hero, drawer, footer, exit, product, landing…).
 *   @type string $product  Product name to attach.
 *   @type string $button   Submit label.
 *   @type string $theme    'light' | 'dark'.
 *   @type bool   $compact  Fewer fields.
 *   @type string $gravity  Override Gravity Forms shortcode.
 * }
 */
function dns_v4_lead_form( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'source'  => 'site',
			'product' => '',
			'button'  => dns_v4_opt( 'quote_label' ),
			'theme'   => 'light',
			'compact' => false,
			'gravity' => '',
			'interest' => '',
		)
	);

	$shortcode = $args['gravity'] ? $args['gravity'] : dns_v4_opt( 'gravity_shortcode' );
	if ( $args['gravity'] || ( 'gravity' === dns_v4_opt( 'lead_form_mode' ) && $shortcode && shortcode_exists( 'gravityform' ) ) ) {
		echo '<div class="dns-v4-gf">' . do_shortcode( $shortcode ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	get_template_part( 'template-parts/lead/form', null, $args );
}

/**
 * Button markup for opening the quote drawer.
 *
 * @param string $label   Label.
 * @param string $classes Classes.
 * @param array  $data    Prefill (product, interest, source).
 * @return string
 */
function dns_v4_quote_button( $label = '', $classes = 'btn btn-accent', $data = array() ) {
	$label = $label ? $label : dns_v4_opt( 'quote_label' );
	$attrs = '';
	foreach ( $data as $k => $v ) {
		$attrs .= ' data-' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return '<button type="button" class="' . esc_attr( $classes ) . '" data-quote' . $attrs . '>' . esc_html( $label ) . '</button>';
}

/**
 * Responsive attachment image or empty string.
 *
 * @param int    $id    Attachment ID.
 * @param string $size  Size.
 * @param array  $attr  Attributes.
 * @return string
 */
function dns_v4_img( $id, $size = 'large', $attr = array() ) {
	if ( ! $id ) {
		return '';
	}
	$attr = wp_parse_args( $attr, array( 'loading' => 'lazy', 'decoding' => 'async' ) );
	return wp_get_attachment_image( $id, $size, false, $attr );
}

/**
 * Hero / background media: video when configured, otherwise image.
 *
 * @param string $class Classes for the media element.
 */
function dns_v4_hero_media( $class = 'absolute inset-0 h-full w-full object-cover' ) {
	$type  = dns_v4_opt( 'hero_media_type' );
	$video = (int) dns_v4_opt( 'hero_video' );
	$image = (int) dns_v4_opt( 'hero_image' );
	if ( 'video' === $type && $video ) {
		$poster = $image ? wp_get_attachment_image_url( $image, 'full' ) : '';
		printf(
			'<video class="%1$s" autoplay muted loop playsinline preload="metadata" poster="%2$s" aria-hidden="true" data-bg-video><source src="%3$s" type="%4$s"></video>',
			esc_attr( $class ),
			esc_url( $poster ),
			esc_url( wp_get_attachment_url( $video ) ),
			esc_attr( get_post_mime_type( $video ) )
		);
		// A looping video must be pausable (WCAG 2.2.2). app.js wires it up and starts it
		// paused for visitors who ask their device to reduce motion.
		printf(
			'<button type="button" class="video-toggle group %1$s" data-video-toggle data-paused="false" aria-label="%2$s" data-label-pause="%2$s" data-label-play="%3$s">%4$s%5$s</button>',
			dns_v4_header_is_overlay() ? 'video-toggle--below-header' : '',
			esc_attr__( 'Pause background video', 'dns-theme-v4' ),
			esc_attr__( 'Play background video', 'dns-theme-v4' ),
			dns_v4_icon( 'pause', 'h-4 w-4 group-data-[paused=true]:hidden', 2 ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			dns_v4_icon( 'play', 'hidden h-4 w-4 group-data-[paused=true]:block', 2 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
		return;
	}
	if ( $image ) {
		echo wp_get_attachment_image( $image, 'full', false, array( 'class' => $class, 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '' ) );
	}
}

/**
 * Hot tub products for showcase sections.
 *
 * @param int    $limit Limit.
 * @param string $cat   Category slug.
 * @return WC_Product[]
 */
function dns_v4_hot_tubs( $limit = 8, $cat = 'hot-spring-spas' ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$key = dns_v4_lang_key( 'dns_v4_tubs_' . md5( $limit . $cat ) );
	$ids = get_transient( $key );
	if ( false === $ids ) {
		$ids = wc_get_products(
			array(
				'limit'    => $limit,
				'status'   => 'publish',
				'category' => dns_v4_term_slugs( array( $cat ) ),
				'orderby'  => 'menu_order',
				'order'    => 'ASC',
				'return'   => 'ids',
			)
		);
		set_transient( $key, $ids, HOUR_IN_SECONDS );
	}
	return array_filter( array_map( 'wc_get_product', (array) $ids ) );
}

/**
 * Representative image for a product category (its own thumbnail, else first
 * product image).
 *
 * @param WP_Term $term Term.
 * @return int Attachment ID.
 */
function dns_v4_term_image( $term ) {
	$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb ) {
		return $thumb;
	}
	$ids = get_posts(
		array(
			'post_type'        => 'product',
			'posts_per_page'   => 1,
			'fields'           => 'ids',
			'suppress_filters' => false,
			'meta_key'         => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery
			'tax_query'        => array( array( 'taxonomy' => 'product_cat', 'terms' => $term->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	return $ids ? (int) get_post_thumbnail_id( $ids[0] ) : 0;
}

/**
 * Collection / tier labels for a hot tub.
 *
 * @param int $product_id Product.
 * @return array{collection:string,tier:string}
 */
function dns_v4_tub_meta( $product_id ) {
	$out   = array( 'collection' => '', 'tier' => '' );
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return $out;
	}
	foreach ( $terms as $t ) {
		$slug = dns_v4_term_slug( $t );
		if ( false !== strpos( $slug, '-collection' ) ) {
			$out['collection'] = html_entity_decode( $t->name );
		}
		if ( in_array( $slug, array( 'value', 'advanced', 'premium', 'luxury' ), true ) ) {
			$out['tier'] = $t->name;
		}
	}
	return $out;
}

/**
 * Structured specs saved by the product specs meta box.
 *
 * @param int $product_id Product.
 * @return array[] label/value rows.
 */
function dns_v4_product_specs( $product_id ) {
	$rows = get_post_meta( $product_id, '_dsn_product_specs', true );
	return is_array( $rows ) ? array_filter(
		$rows,
		function ( $r ) {
			return ! empty( $r['label'] ) && ! empty( $r['value'] );
		}
	) : array();
}

/**
 * Whether the product is sold by quote (no price) rather than online.
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function dns_v4_is_quote_product( $product ) {
	return (bool) dns_v4_opt( 'quote_unpriced' ) && $product && '' === (string) $product->get_price();
}

/**
 * Whole-currency amount as plain text in the store's currency format (e.g.
 * "$12,000" or "12.000 €").
 *
 * @param float $amount Amount.
 * @return string
 */
function dns_v4_money( $amount ) {
	if ( function_exists( 'wc_price' ) ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount, array( 'decimals' => 0 ) ) ), ENT_QUOTES, 'UTF-8' );
	}
	return '$' . number_format_i18n( $amount );
}

/**
 * Section heading block.
 *
 * @param string $eyebrow Eyebrow.
 * @param string $title   Title.
 * @param string $text    Intro.
 * @param string $align   'center' | 'left'.
 * @param bool   $dark    Dark background.
 */
function dns_v4_section_heading( $eyebrow, $title, $text = '', $align = 'center', $dark = false ) {
	$wrap = 'center' === $align ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl';
	echo '<div class="' . esc_attr( $wrap ) . ' reveal">';
	if ( $eyebrow ) {
		echo '<p class="eyebrow ' . ( $dark ? 'text-accent' : 'text-primary' ) . '">' . esc_html( $eyebrow ) . '</p>';
	}
	echo '<h2 class="mt-3 font-display text-3xl leading-tight tracking-tight sm:text-4xl lg:text-5xl ' . ( $dark ? 'text-white' : 'text-ink' ) . '">' . esc_html( $title ) . '</h2>';
	if ( $text ) {
		echo '<p class="mt-4 text-lg leading-relaxed ' . ( $dark ? 'text-white/70' : 'text-ink/65' ) . '">' . esc_html( $text ) . '</p>';
	}
	echo '</div>';
}

/**
 * Enabled homepage sections in saved order.
 *
 * @return string[]
 */
function dns_v4_home_order() {
	$all      = array_keys( dns_v4_home_sections() );
	$order    = array_filter( array_map( 'trim', explode( ',', (string) dns_v4_opt( 'home_order' ) ) ) );
	$order    = array_values( array_unique( array_merge( array_intersect( $order, $all ), $all ) ) );
	$disabled = (array) dns_v4_opt( 'home_disabled' );
	return array_values( array_diff( $order, $disabled ) );
}

/**
 * Current page is using the transparent overlay header.
 *
 * @return bool
 */
function dns_v4_header_is_overlay() {
	return 'overlay' === dns_v4_opt( 'header_layout' ) && is_front_page() && in_array( dns_v4_opt( 'hero_layout' ), array( 'cinematic', 'split' ), true );
}

/**
 * Link for a hero tile. Links pointing outside this site (e.g. left over
 * from a staging copy) are replaced by the best on-site match for the title.
 *
 * @param array $slide Slide (title, link).
 * @return string
 */
function dns_v4_slide_link( $slide ) {
	$link = isset( $slide['link'] ) ? (string) $slide['link'] : '';
	if ( $link && ( 0 === strpos( $link, home_url() ) || 0 === strpos( $link, '/' ) || 0 === strpos( $link, '#' ) ) ) {
		return $link;
	}
	$title = strtolower( isset( $slide['title'] ) ? $slide['title'] : '' );
	if ( false !== strpos( $title, 'sauna' ) && function_exists( 'dns_v4_find_page' ) && dns_v4_find_page( 'Sauna' ) ) {
		return get_permalink( dns_v4_find_page( 'Sauna' ) );
	}
	foreach ( array( 'swim' => 'Swim', 'plunge' => 'Plunge' ) as $needle => $page ) {
		if ( false !== strpos( $title, $needle ) && dns_v4_find_page( $page ) ) {
			return get_permalink( dns_v4_find_page( $page ) );
		}
	}
	$cat = function_exists( 'dns_v4_cat' ) ? dns_v4_cat( 'hot-spring-spas' ) : null;
	if ( $cat ) {
		return get_term_link( $cat );
	}
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}
