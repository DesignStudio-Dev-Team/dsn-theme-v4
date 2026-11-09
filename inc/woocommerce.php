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

// Breadcrumb look.
add_filter(
	'woocommerce_breadcrumb_defaults',
	function ( $d ) {
		$d['delimiter']   = '<span class="mx-2 text-ink/30">/</span>';
		$d['wrap_before'] = '<nav class="text-sm text-ink/55" aria-label="' . esc_attr__( 'Breadcrumb', 'dns-theme-v4' ) . '">';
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

// ── Admin: shop & category page settings on every product category's edit screen ──

/**
 * The shared shop / category page settings shown on product category edit
 * screens. They are site options (dns_v4_options), not stored on the category:
 * changing them on any category changes the shop and every category.
 *
 * @return array key => array( label, type, choices )
 */
function dns_v4_category_screen_settings() {
	$c = dns_v4_choices();
	return array(
		'shop_layout'   => array( __( 'Page layout', 'dns-theme-v4' ), 'select', $c['shop_layout'] ),
		'shop_per_page' => array( __( 'Products per page', 'dns-theme-v4' ), 'number', array() ),
		'card_style'    => array( __( 'Product card style (also used on the homepage, in related products and in search results)', 'dns-theme-v4' ), 'select', $c['card_style'] ),
	);
}

add_action(
	'product_cat_edit_form_fields',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		wp_nonce_field( 'dns_v4_cat_settings', 'dns_v4_cat_settings_nonce' );
		echo '<tr class="form-field"><th colspan="2" style="padding-top:28px"><h2 style="margin:0">' . esc_html__( 'Shop & category pages', 'dns-theme-v4' ) . '</h2>';
		echo '<p class="description" style="font-weight:400">' . esc_html__( 'These settings are shared: they change the shop page and every product category, not only this one.', 'dns-theme-v4' ) . '</p></th></tr>';
		foreach ( dns_v4_category_screen_settings() as $key => $field ) {
			$id    = 'dns-v4-' . $key;
			$value = dns_v4_opt_source( $key );
			echo '<tr class="form-field"><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field[0] ) . '</label></th><td>';
			if ( 'select' === $field[1] ) {
				echo '<select id="' . esc_attr( $id ) . '" name="dns_v4_cat_settings[' . esc_attr( $key ) . ']">';
				foreach ( $field[2] as $choice => $label ) {
					echo '<option value="' . esc_attr( $choice ) . '"' . selected( $value, $choice, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select>';
			} else {
				echo '<input type="number" min="4" max="100" style="width:90px" id="' . esc_attr( $id ) . '" name="dns_v4_cat_settings[' . esc_attr( $key ) . ']" value="' . (int) $value . '">';
			}
			echo '</td></tr>';
		}
	},
	20
);

add_action(
	'edited_product_cat',
	function () {
		if ( empty( $_POST['dns_v4_cat_settings'] ) || ! isset( $_POST['dns_v4_cat_settings_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_cat_settings_nonce'] ), 'dns_v4_cat_settings' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$in      = (array) wp_unslash( $_POST['dns_v4_cat_settings'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- validated per key below.
		$options = dns_v4_in_lang(
			dns_v4_default_lang(),
			function () {
				return get_option( 'dns_v4_options', array() );
			}
		);
		$options = is_array( $options ) ? $options : array();
		$changed = false;
		foreach ( dns_v4_category_screen_settings() as $key => $field ) {
			if ( ! isset( $in[ $key ] ) ) {
				continue;
			}
			if ( 'select' === $field[1] ) {
				$value = sanitize_key( $in[ $key ] );
				if ( ! isset( $field[2][ $value ] ) ) {
					continue;
				}
			} else {
				$value = min( 100, max( 4, absint( $in[ $key ] ) ) );
			}
			if ( ! isset( $options[ $key ] ) || (string) $options[ $key ] !== (string) $value ) {
				$options[ $key ] = $value;
				$changed         = true;
			}
		}
		if ( $changed ) {
			update_option( 'dns_v4_options', $options );
		}
	}
);
