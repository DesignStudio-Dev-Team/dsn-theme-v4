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
 * The ways a product's main button can work.
 *
 * @return string[] key => label.
 */
function dns_v4_buy_mode_choices() {
	return array(
		'cart'    => __( 'Add to cart (buy online)', 'dns-theme-v4' ),
		'reserve' => __( 'Reserve for pickup (no online payment)', 'dns-theme-v4' ),
		'quote'   => __( 'Request pricing (quote form)', 'dns-theme-v4' ),
	);
}

/**
 * What a product's main button does: Add to cart, Reserve for pickup, or Request pricing.
 *
 * The product's own choice (Product → specs & selling → Main button) wins; otherwise a
 * product without a price is sold by quote (when that is on in Theme Settings → Shop) and
 * every other product follows the site's choice (Add to cart or Reserve for pickup). In the
 * shop blocks (`$context` = 'store': the homepage store block, the E-Store page) a bottle of
 * chlorine is never asked about by quote: it is Add to cart, or Reserve for pickup when it
 * cannot be bought online.
 *
 * @param WC_Product $product Product.
 * @param string     $context '' or 'store'.
 * @return string 'cart' | 'reserve' | 'quote'.
 */
function dns_v4_product_buy_mode( $product, $context = '' ) {
	if ( ! $product instanceof WC_Product ) {
		return 'cart';
	}
	$choices = dns_v4_buy_mode_choices();
	$own     = (string) get_post_meta( $product->get_id(), '_dns_v4_buy_mode', true );
	$site    = 'reserve' === dns_v4_opt( 'shop_buy_mode' ) ? 'reserve' : 'cart';
	$priced  = '' !== (string) $product->get_price();
	if ( isset( $choices[ $own ] ) ) {
		$mode = $own;
	} elseif ( ! $priced && dns_v4_opt( 'quote_unpriced' ) && 'store' !== $context ) {
		$mode = 'quote';
	} else {
		$mode = $site;
	}
	// Add to cart needs a price. Without one, reserving is the next best way to buy.
	if ( 'cart' === $mode && ! $priced ) {
		$mode = 'reserve';
	}
	return $mode;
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
 * @param string $title   Title.
 * @param string $text    Intro.
 * @param string $align   'center' | 'left'.
 * @param bool   $dark    Dark background.
 */
function dns_v4_section_heading( $title, $text = '', $align = 'center', $dark = false ) {
	$wrap = 'center' === $align ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl';
	echo '<div class="' . esc_attr( $wrap ) . ' reveal">';
	echo '<h2 class="font-display text-3xl leading-tight tracking-tight sm:text-4xl lg:text-5xl ' . ( $dark ? 'text-white' : 'text-ink' ) . '">' . esc_html( $title ) . '</h2>';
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
	$layout = dns_v4_header_layout();
	if ( 'overlay' !== $layout ) {
		return false;
	}
	if ( is_front_page() ) {
		return in_array( dns_v4_opt( 'hero_layout' ), array( 'cinematic', 'split' ), true );
	}
	// Inner pages: transparent only where it was asked for (the page's own Header box, or Theme Settings → Header & Footer → Transparent header on).
	return dns_v4_header_inner_overlay();
}

/**
 * The WordPress page behind a landing page, when there is one: the FAQs page, the blog page, the
 * shop page, or a page created with the same address as a content type's list (Promotions,
 * Portfolio, Video Library, Locations). WordPress shows no "Edit Page" for those lists because the
 * list, not the page, is what it loads, so the toolbar gets a link of its own.
 *
 * @return int Page ID, 0 when there is none.
 */
function dns_v4_landing_page_id() {
	if ( function_exists( 'dns_v4_faq_page_id' ) && is_post_type_archive( DNS_V4_FAQ_CPT ) ) {
		return (int) dns_v4_faq_page_id();
	}
	if ( is_home() && (int) get_option( 'page_for_posts' ) ) {
		return (int) get_option( 'page_for_posts' );
	}
	if ( function_exists( 'is_shop' ) && is_shop() && function_exists( 'wc_get_page_id' ) ) {
		return max( 0, (int) wc_get_page_id( 'shop' ) );
	}
	foreach ( array_keys( dns_v4_header_types() ) as $cpt ) {
		if ( ! is_post_type_archive( $cpt ) ) {
			continue;
		}
		$path = trim( (string) wp_parse_url( get_post_type_archive_link( $cpt ), PHP_URL_PATH ), '/' );
		$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
		if ( '' !== $home && 0 === strpos( $path, $home . '/' ) ) {
			$path = substr( $path, strlen( $home ) + 1 );
		}
		$page = '' !== $path ? get_page_by_path( $path ) : null;
		return $page ? (int) $page->ID : 0;
	}
	return 0;
}

/**
 * Where the transparent header can be switched on in Theme Settings → Header & Footer.
 *
 * @return string[] context key => label.
 */
function dns_v4_header_contexts() {
	$out = array(
		'page' => __( 'Pages', 'dns-theme-v4' ),
		'blog' => __( 'The blog page, categories and tags', 'dns-theme-v4' ),
		'post' => __( 'Blog posts', 'dns-theme-v4' ),
	);
	if ( class_exists( 'WooCommerce' ) ) {
		$out['shop']    = __( 'Shop and product categories', 'dns-theme-v4' );
		$out['product'] = __( 'Product pages', 'dns-theme-v4' );
	}
	foreach ( dns_v4_header_types() as $cpt => $label ) {
		/* translators: %s: content type name, e.g. Promotions */
		$out[ $cpt . '_archive' ] = sprintf( __( '%s page (the list)', 'dns-theme-v4' ), $label );
		/* translators: %s: content type name, e.g. Promotions */
		$out[ $cpt ]              = sprintf( __( '%s single pages', 'dns-theme-v4' ), $label );
	}
	return $out;
}

/**
 * The theme's own content types that are switched on, with their names.
 *
 * @return string[] post type => name.
 */
function dns_v4_header_types() {
	$types = array();
	if ( defined( 'DNS_V4_PROMO_CPT' ) && function_exists( 'dns_v4_promotions_enabled' ) && dns_v4_promotions_enabled() ) {
		$types[ DNS_V4_PROMO_CPT ] = dns_v4_promotions_label();
	}
	if ( defined( 'DNS_V4_FAQ_CPT' ) && function_exists( 'dns_v4_faq_enabled' ) && dns_v4_faq_enabled() ) {
		$types[ DNS_V4_FAQ_CPT ] = __( 'FAQs', 'dns-theme-v4' );
	}
	if ( defined( 'DNS_V4_PORTFOLIO_CPT' ) && function_exists( 'dns_v4_portfolio_enabled' ) && dns_v4_portfolio_enabled() ) {
		$types[ DNS_V4_PORTFOLIO_CPT ] = dns_v4_portfolio_label();
	}
	if ( defined( 'DNS_V4_VIDEO_CPT' ) && function_exists( 'dns_v4_video_enabled' ) && dns_v4_video_enabled() ) {
		$types[ DNS_V4_VIDEO_CPT ] = dns_v4_video_label();
	}
	if ( defined( 'DNS_V4_LOCATION_CPT' ) && function_exists( 'dns_v4_locations_enabled' ) && dns_v4_locations_enabled() ) {
		$types[ DNS_V4_LOCATION_CPT ] = dns_v4_locations_label();
	}
	if ( defined( 'DNS_V4_CAREER_CPT' ) && function_exists( 'dns_v4_careers_enabled' ) && dns_v4_careers_enabled() ) {
		$types[ DNS_V4_CAREER_CPT ] = dns_v4_careers_label();
	}
	return $types;
}

/**
 * Which of the contexts above the page being built belongs to.
 *
 * @return string '' on the homepage or an unlisted page.
 */
function dns_v4_header_context() {
	if ( is_front_page() ) {
		return '';
	}
	if ( is_singular() ) {
		$type = get_post_type();
		if ( 'page' === $type ) {
			return 'page';
		}
		if ( 'post' === $type ) {
			return 'post';
		}
		return (string) $type; // product, promotion, faq …
	}
	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) {
		return 'shop';
	}
	if ( is_home() || is_category() || is_tag() || is_author() || is_date() ) {
		return 'blog';
	}
	foreach ( array_keys( dns_v4_header_types() ) as $cpt ) {
		if ( is_post_type_archive( $cpt ) || is_tax( get_object_taxonomies( $cpt ) ) ) {
			return $cpt . '_archive';
		}
	}
	return '';
}

/**
 * The header layout for this page. The page's own choice (the Header box beside the editor) comes first,
 * then Theme Settings → Header & Footer → Transparent header on, then the site-wide Header setting.
 *
 * @return string 'classic' | 'centered' | 'overlay'.
 */
function dns_v4_header_layout() {
	$info = dns_v4_header_resolve();
	return $info['layout'];
}

/**
 * Is the transparent header asked for on this inner page (by the page itself or a Theme Settings tick)?
 *
 * @return bool
 */
function dns_v4_header_inner_overlay() {
	$info = dns_v4_header_resolve();
	return $info['explicit'];
}

/**
 * Strengths of the dark fade behind the transparent header.
 *
 * @return string[] key => label.
 */
function dns_v4_header_gradient_choices() {
	return array(
		'off'    => __( 'None', 'dns-theme-v4' ),
		'soft'   => __( 'Soft', 'dns-theme-v4' ),
		'medium' => __( 'Medium', 'dns-theme-v4' ),
		'strong' => __( 'Strong', 'dns-theme-v4' ),
	);
}

/**
 * The strength of the dark fade behind the header on this page: the page's own choice (Header box),
 * else Theme Settings → Header & Footer. Only matters while the header is transparent.
 *
 * @return string 'off' | 'soft' | 'medium' | 'strong'.
 */
function dns_v4_header_gradient() {
	$valid = array_keys( dns_v4_header_gradient_choices() );
	$id    = 0;
	if ( is_singular() ) {
		$id = (int) get_queried_object_id();
	} elseif ( is_home() && (int) get_option( 'page_for_posts' ) ) {
		$id = (int) get_option( 'page_for_posts' );
	}
	$own = $id ? (string) get_post_meta( $id, '_dns_v4_header_gradient', true ) : '';
	if ( in_array( $own, $valid, true ) ) {
		return $own;
	}
	$site = (string) dns_v4_opt( 'header_gradient' );
	return in_array( $site, $valid, true ) ? $site : 'off';
}

/**
 * The header choice for this request, worked out once.
 *
 * @return array { layout: string, explicit: bool }
 */
function dns_v4_header_resolve() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$valid  = array( 'classic', 'centered', 'overlay' );
	$site   = dns_v4_opt( 'header_layout' );
	$site   = in_array( $site, $valid, true ) ? $site : 'classic';
	$own    = '';
	$id     = 0;
	if ( is_singular() ) {
		$id = (int) get_queried_object_id();
	} elseif ( is_home() && (int) get_option( 'page_for_posts' ) ) {
		$id = (int) get_option( 'page_for_posts' );
	}
	if ( $id ) {
		$own = (string) get_post_meta( $id, '_dns_v4_header', true );
	}
	if ( in_array( $own, $valid, true ) ) {
		$cache = array( 'layout' => $own, 'explicit' => 'overlay' === $own );
		return $cache;
	}
	$ctx   = dns_v4_header_context();
	$ticks = array_filter( (array) dns_v4_opt( 'header_overlay_on' ) );
	if ( '' !== $ctx && in_array( $ctx, $ticks, true ) ) {
		$cache = array( 'layout' => 'overlay', 'explicit' => true );
		return $cache;
	}
	$cache = array( 'layout' => $site, 'explicit' => false );
	return $cache;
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

/**
 * Grid classes for a content type's landing page cards, from its Layout
 * setting (Standard three across, Large two across, Compact four across).
 *
 * @param string $type 'portfolio', 'video', 'locations' or 'promotions'.
 * @return string Tailwind classes for the <ul> (after `grid gap-6`).
 */
function dns_v4_grid_class( $type ) {
	$layouts = array(
		'cols3' => 'sm:grid-cols-2 lg:grid-cols-3',
		'cols2' => 'sm:grid-cols-2',
		'cols4' => 'sm:grid-cols-2 lg:grid-cols-4',
	);
	$key = (string) dns_v4_opt( $type . '_layout' );
	return isset( $layouts[ $key ] ) ? $layouts[ $key ] : $layouts['cols3'];
}

/**
 * How many columns a masonry grid starts with (the cards-per-row setting; the visitor can
 * change it with the 2 / 3 / 4 buttons).
 *
 * @param string $type Setting prefix, e.g. 'promotions'.
 * @return int 2, 3 or 4.
 */
function dns_v4_masonry_cols( $type ) {
	$map = array(
		'cols2' => 2,
		'cols3' => 3,
		'cols4' => 4,
	);
	$key = (string) dns_v4_opt( $type . '_layout' );
	return isset( $map[ $key ] ) ? $map[ $key ] : 4;
}

/**
 * Split a field label into a short title and the explanation that belongs under the
 * field. An explicit description wins; otherwise a trailing "(…)" note, text after an
 * em dash, or the rest of a long first sentence becomes the explanation, so settings
 * screens read as a clean title with a small hint underneath.
 *
 * @param string $label Full label as written in the schema.
 * @param string $desc  Explicit description, if the field has one.
 * @return string[] array( title, description ).
 */
function dns_v4_field_label_parts( $label, $desc = '' ) {
	$label = trim( (string) $label );
	if ( '' !== trim( (string) $desc ) ) {
		return array( $label, trim( (string) $desc ) );
	}
	$title = $label;
	$hint  = '';
	if ( preg_match( '/^(.{6,}?)\s[—–]\s(.{8,})$/us', $label, $m ) ) {
		$title = $m[1];
		$hint  = trim( $m[2] );
	} elseif ( mb_strlen( $label ) > 90 && preg_match( '/^(.{20,}?[.!?])\s+(.{12,})$/us', $label, $m ) ) {
		$title = rtrim( $m[1], '.' );
		$hint  = trim( $m[2] );
	}
	// A note in brackets at the end of the title moves under the field, in front of the rest.
	if ( preg_match( '/^(.{3,}?)\s*\((.{12,})\)\s*$/us', $title, $m ) ) {
		$title = rtrim( $m[1], " \t:—–-" );
		$hint  = trim( $m[2] ) . ( '' !== $hint ? '. ' . mb_strtoupper( mb_substr( $hint, 0, 1 ) ) . mb_substr( $hint, 1 ) : '' );
	}
	// Examples such as "megan-limelight…" keep their lower case; sentences start with a capital.
	if ( '' !== $hint && ! preg_match( '/^[^\s]*-[^\s]*\s/u', $hint ) ) {
		$hint = mb_strtoupper( mb_substr( $hint, 0, 1 ) ) . mb_substr( $hint, 1 );
	}
	return array( $title, $hint );
}

/**
 * The one pagination design used everywhere (archives, search, the shop, the blog hub):
 * a centred row of round page numbers, the current one filled, with arrow buttons for
 * Previous / Next (their words are read by screen readers). Styles: .pager in app.css;
 * assets/js/blog-hub.js draws the same markup for its AJAX pages.
 *
 * @param array $args {
 *   Optional. paginate_links() arguments, plus:
 *   @type int    $total      Number of pages (default: the main query's).
 *   @type int    $current    Current page (default: the main query's).
 *   @type string $aria_label Name of the navigation landmark.
 *   @type string $class      Extra classes for the nav.
 *   @type string $attrs      Extra attributes for the nav (already escaped).
 * }
 * @return string The nav, or '' when there is only one page.
 */
function dns_v4_pagination( $args = array() ) {
	global $wp_query;
	$args  = wp_parse_args(
		$args,
		array(
			'total'      => isset( $wp_query->max_num_pages ) ? (int) $wp_query->max_num_pages : 1,
			'current'    => max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) ),
			'aria_label' => __( 'Pagination', 'dns-theme-v4' ),
			'class'      => '',
			'attrs'      => '',
		)
	);
	$total = (int) $args['total'];
	if ( $total < 2 ) {
		return '';
	}
	$nav_args = array_merge(
		array(
			'mid_size'  => 1,
			'end_size'  => 1,
			'prev_text' => '<span aria-hidden="true">←</span><span class="sr-only">' . esc_html__( 'Previous page', 'dns-theme-v4' ) . '</span>',
			'next_text' => '<span class="sr-only">' . esc_html__( 'Next page', 'dns-theme-v4' ) . '</span><span aria-hidden="true">→</span>',
		),
		array_diff_key( $args, array_flip( array( 'aria_label', 'class', 'attrs' ) ) )
	);
	$links = paginate_links( $nav_args );
	if ( ! $links ) {
		return '';
	}
	return '<nav class="' . esc_attr( trim( 'pager ' . $args['class'] ) ) . '" aria-label="' . esc_attr( $args['aria_label'] ) . '"' . $args['attrs'] . '>' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core pagination markup.
}
