<?php
/**
 * WooCommerce integration.
 *
 * Shop, category and product pages use the theme's own templates
 * (woocommerce/archive-product.php, woocommerce/single-product.php). Cart,
 * checkout and account keep WooCommerce's shortcodes, restyled by the theme.
 * Add-to-cart and the cart drawer talk to the WooCommerce Store API with
 * fetch() — no jQuery.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

// WooCommerce's own theme stylesheets (woocommerce-layout / -smallscreen /
// -general) fight the theme's layout with floats and fixed widths; DesignStudio v4
// styles cart, checkout and account itself (assets/src/app.css).
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Products per page.
add_filter(
	'loop_shop_per_page',
	function () {
		return max( 4, (int) dns_v4_opt( 'shop_per_page' ) );
	},
	20
);

// Grid columns used by any WooCommerce shortcode loops.
add_filter(
	'loop_shop_columns',
	function () {
		return 3;
	}
);

// Our cards replace the default loop item.
add_filter(
	'wc_get_template_part',
	function ( $template, $slug, $name ) {
		if ( 'content' === $slug && 'product' === $name ) {
			return DNS_V4_DIR . '/woocommerce/content-product.php';
		}
		return $template;
	},
	10,
	3
);

/**
 * Is this product synced by the Syndified or Watkins LDP plugin (rendered by its own app)?
 *
 * The plugins decide this themselves (`ContentOwnership::rendersSyncedPost()`, plugin
 * version 3.26+); older versions marked synced products with a `dsWavesID` meta instead.
 *
 * @param int $product_id Product ID.
 * @return bool
 */
function dns_v4_is_synced_product( $product_id ) {
	$owners = array( '\DesignStudio\Syndified\Core\ContentOwnership', '\DesignStudio\Watkins\Core\ContentOwnership' );
	foreach ( $owners as $owner ) {
		if ( class_exists( $owner ) && method_exists( $owner, 'rendersSyncedPost' ) && $owner::rendersSyncedPost( $product_id ) ) {
			return true;
		}
	}
	return (bool) get_post_meta( $product_id, 'dsWavesID', true );
}

// The dealer's own products use the theme's template. The Syndified / Watkins LDP plugins
// swap in their own single-product.php for every product (priority 99); synced products keep
// that plugin template, and this filter, running after it, puts the theme's file back for
// every other product.
add_filter(
	'template_include',
	function ( $template ) {
		if ( ! is_product() || dns_v4_is_synced_product( get_queried_object_id() ) ) {
			return $template;
		}
		$own = locate_template( 'woocommerce/single-product.php' );
		if ( ! $own ) {
			return $template;
		}
		$path   = wp_normalize_path( $template );
		$themes = array( wp_normalize_path( get_stylesheet_directory() ), wp_normalize_path( get_template_directory() ) );
		foreach ( $themes as $dir ) {
			if ( 0 === strpos( $path, $dir . '/' ) ) {
				return $template; // Already a theme template.
			}
		}
		return $own;
	},
	100
);

// Breadcrumb look.
add_filter(
	'woocommerce_breadcrumb_defaults',
	function ( $d ) {
		$d['delimiter']   = '<span class="mx-2 text-ink/30">/</span>';
		$d['wrap_before'] = '<nav class="text-sm text-ink/55" aria-label="' . esc_attr__( 'Breadcrumb', 'dns-theme-v4' ) . '" data-breadcrumb>';
		$d['wrap_after']  = '</nav>';
		return $d;
	}
);

// "Sale" flash as a pill (used by shortcode loops).
add_filter(
	'woocommerce_sale_flash',
	function () {
		return '<span class="badge badge-accent">' . esc_html__( 'Sale', 'dns-theme-v4' ) . '</span>';
	}
);

// Quote-only products: friendlier empty price & never purchasable.
add_filter(
	'woocommerce_empty_price_html',
	function () {
		return '<span class="text-primary font-semibold">' . esc_html__( 'Call for today’s price', 'dns-theme-v4' ) . '</span>';
	}
);

// Keep the cart count fresh in the header when WooCommerce itself updates fragments (classic cart page).
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['[data-cart-count]'] = '<span data-cart-count class="cart-count' . ( WC()->cart->get_cart_contents_count() ? '' : ' hidden' ) . '">' . esc_html( WC()->cart->get_cart_contents_count() ) . '</span>';
		return $fragments;
	}
);

// Remove the default sidebar from WooCommerce pages (we render our own).
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Current cart count.
 *
 * @return int
 */
function dns_v4_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Price + optional monthly estimate.
 *
 * @param WC_Product $product Product.
 * @param bool       $monthly Include financing line.
 */
function dns_v4_price_block( $product, $monthly = true ) {
	if ( dns_v4_is_quote_product( $product ) ) {
		echo '<p class="text-sm font-semibold text-primary">' . esc_html__( 'Request today’s price', 'dns-theme-v4' ) . '</p>';
		return;
	}
	echo '<div class="price-html">' . wp_kses_post( $product->get_price_html() ) . '</div>';
	$price = (float) $product->get_price();
	if ( $monthly && dns_v4_opt( 'financing_enabled' ) && $price >= 1000 ) {
		/* translators: %s monthly amount */
		echo '<p class="mt-1 text-xs text-ink/55">' . sprintf( esc_html__( 'or as low as %s/mo', 'dns-theme-v4' ), wp_kses_post( wc_price( dns_v4_monthly( $price ), array( 'decimals' => 0 ) ) ) ) . '</p>';
	}
}

/**
 * Shop filter data for the current archive: sibling / child categories.
 *
 * @return array{parent:?WP_Term,current:?WP_Term,terms:WP_Term[]}
 */
function dns_v4_shop_filter_terms() {
	$current = is_product_category() ? get_queried_object() : null;
	$parent  = null;
	if ( $current ) {
		$children = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $current->term_id, 'hide_empty' => true ) );
		if ( $children ) {
			return array( 'parent' => $current, 'current' => $current, 'terms' => $children );
		}
		$parent = $current->parent ? get_term( $current->parent, 'product_cat' ) : null;
		$terms  = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $current->parent, 'hide_empty' => true ) );
		return array( 'parent' => $parent, 'current' => $current, 'terms' => $terms );
	}
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
	return array( 'parent' => null, 'current' => null, 'terms' => $terms );
}

/**
 * Does the current archive contain hot tubs (quote products)?
 *
 * @return bool
 */
function dns_v4_archive_is_tubs() {
	if ( ! is_product_category() ) {
		return false;
	}
	$term = get_queried_object();
	$tubs = dns_v4_cat( 'hot-tubs' );
	if ( ! $tubs ) {
		return false;
	}
	return (int) $term->term_id === (int) $tubs->term_id || term_is_ancestor_of( $tubs, $term, 'product_cat' );
}

// Output product structured data for our custom single template.
add_action(
	'dns_v4_single_product_schema',
	function ( $product ) {
		if ( isset( WC()->structured_data ) ) {
			WC()->structured_data->generate_product_data( $product );
		}
	}
);
