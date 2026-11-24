<?php
/**
 * Shop catalog tools: AJAX search, multi-category checkboxes, a price range that follows the
 * products, and (Store Landing page) 2 / 3 / 4 column buttons, on the Store Landing page and on
 * the shop and product category pages. Everything is a plain GET form first
 * (it works without JavaScript); assets/js/shop.js then updates the grid in place through
 * dns-v4/v1/shop.
 *
 * Which products can show comes from the page itself (its "Categories listed in the product
 * grid" and "Products per page" fields), never from the request, so the endpoint can't be used
 * to list anything the page doesn't.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is the current request the Store Landing page?
 *
 * @return bool
 */
function dns_v4_shop_landing_is_active() {
	return is_page_template( 'page-templates/shop.php' ) || ( function_exists( 'is_shop' ) && ( is_shop() || is_product_category() ) );
}

/**
 * What a Store Landing page may list: its categories (current language) and page size.
 *
 * @param int $page_id Page ID.
 * @return array { cats: int[], per: int }
 */
function dns_v4_shop_scope( $page_id ) {
	$cats = dns_v4_tr_ids( array_map( 'absint', (array) get_post_meta( $page_id, '_dsn_shop_filter_categories', true ) ), 'product_cat' );
	return array(
		'cats' => array_values( array_filter( array_map( 'absint', (array) $cats ) ) ),
		'per'  => ( (int) get_post_meta( $page_id, '_dsn_shop_per_page', true ) ) ? max( 4, (int) get_post_meta( $page_id, '_dsn_shop_per_page', true ) ) : 12,
	);
}

/**
 * What the dealer switched on for a Store Landing page's catalog (everything is on until
 * switched off) and the number of columns to start with.
 *
 * @param int $page_id Page ID.
 * @return array { search, cats, price, cols_buttons: bool, cols: int }
 */
function dns_v4_shop_features( $page_id ) {
	$on   = function ( $key ) use ( $page_id ) {
		return '0' !== (string) get_post_meta( $page_id, $key, true );
	};
	$cols = (int) get_post_meta( $page_id, '_dns_v4_shop_cols', true );
	return array(
		'search'       => $on( '_dns_v4_shop_search' ),
		'cats'         => $on( '_dns_v4_shop_catfilter' ),
		'price'        => $on( '_dns_v4_shop_pricefilter' ),
		'cols_buttons' => $on( '_dns_v4_shop_colbtns' ),
		'cols'         => in_array( $cols, array( 2, 3, 4 ), true ) ? $cols : 3,
	);
}

/**
 * The category checkboxes: the page's own categories, else every top-level category that
 * has products.
 *
 * @param array $scope Scope from dns_v4_shop_scope().
 * @return WP_Term[]
 */
function dns_v4_shop_category_choices( $scope ) {
	$args  = $scope['cats']
		? array( 'taxonomy' => 'product_cat', 'include' => $scope['cats'], 'hide_empty' => true, 'orderby' => 'include' )
		: array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) );
	$terms = get_terms( $args );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();
}

/**
 * The highest price among the products the page can list (0 when none has a price), rounded
 * up to a tidy step so the slider ends on a round number.
 *
 * @param array $scope Scope from dns_v4_shop_scope().
 * @return int
 */
function dns_v4_shop_price_ceiling( $scope ) {
	global $wpdb;
	$join  = '';
	$where = '';
	if ( $scope['cats'] ) {
		$all = array();
		foreach ( $scope['cats'] as $cat_id ) {
			$all[] = (int) $cat_id;
			$kids  = get_term_children( (int) $cat_id, 'product_cat' );
			$all   = array_merge( $all, is_wp_error( $kids ) ? array() : array_map( 'intval', $kids ) );
		}
		$ids   = implode( ',', array_map( 'absint', array_unique( $all ) ) );
		$join  = " INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = p.ID INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id AND tt.taxonomy = 'product_cat'";
		$where = " AND tt.term_id IN ({$ids})";
	}
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- ids are absint'ed above.
	$max = (float) $wpdb->get_var( "SELECT MAX(CAST(pm.meta_value AS DECIMAL(12,2))) FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id AND p.post_type = 'product' AND p.post_status = 'publish'{$join} WHERE pm.meta_key = '_price' AND pm.meta_value <> ''{$where}" );
	if ( $max <= 0 ) {
		return 0;
	}
	$step = $max > 5000 ? 500 : ( $max > 500 ? 50 : ( $max > 50 ? 10 : 1 ) );
	return (int) ( ceil( $max / $step ) * $step );
}

/**
 * Clean the filters a visitor chose.
 *
 * @param array $raw Raw values (q, cats, min, max, paged).
 * @return array
 */
function dns_v4_shop_clean_request( $raw ) {
	$cats = isset( $raw['cats'] ) ? ( is_array( $raw['cats'] ) ? $raw['cats'] : explode( ',', (string) $raw['cats'] ) ) : array();
	return array(
		'q'     => isset( $raw['q'] ) ? trim( mb_substr( sanitize_text_field( (string) $raw['q'] ), 0, 80 ) ) : '',
		'cats'  => array_slice( array_values( array_unique( array_filter( array_map( 'absint', $cats ) ) ) ), 0, 40 ),
		'min'   => isset( $raw['min'] ) && '' !== $raw['min'] ? absint( $raw['min'] ) : '',
		'max'   => isset( $raw['max'] ) && '' !== $raw['max'] ? absint( $raw['max'] ) : '',
		'paged' => isset( $raw['paged'] ) ? max( 1, min( 500, absint( $raw['paged'] ) ) ) : 1,
	);
}

/**
 * Run the catalog query for a page and a (cleaned) request.
 *
 * @param int   $page_id Store Landing page ID.
 * @param array $req     From dns_v4_shop_clean_request().
 * @return WP_Query
 */
function dns_v4_shop_query( $page_id, $req ) {
	$scope = dns_v4_shop_scope( $page_id );
	// Chosen categories can only narrow what the page lists.
	$allowed = array_map( 'intval', wp_list_pluck( dns_v4_shop_category_choices( $scope ), 'term_id' ) );
	$chosen  = $req['cats'] ? array_values( array_intersect( $req['cats'], $allowed ) ) : array();
	$terms   = $chosen ? $chosen : $scope['cats'];

	// Products sold by quote have no price and are listed too; a price range only keeps priced ones.
	$meta = array();
	if ( '' !== $req['min'] || '' !== $req['max'] ) {
		$meta[] = array(
			'key'     => '_price',
			'value'   => array( '' !== $req['min'] ? $req['min'] : 0, '' !== $req['max'] ? $req['max'] : 99999999 ),
			'type'    => 'NUMERIC',
			'compare' => 'BETWEEN',
		);
	}
	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => $scope['per'],
		'paged'          => $req['paged'],
		'tax_query'      => $terms ? array( array( 'taxonomy' => 'product_cat', 'terms' => $terms, 'include_children' => true ) ) : array(), // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_query'     => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery
	);
	if ( '' !== $req['q'] ) {
		$args['s'] = $req['q'];
	}
	return new WP_Query( $args );
}

/**
 * The product cards, the page numbers and the result line for a query.
 *
 * @param WP_Query $query Query from dns_v4_shop_query().
 * @param array    $req   Cleaned request.
 * @param string   $base  Address the page numbers point at.
 * @return array { html, pager, summary, total, pages, page }
 */
function dns_v4_shop_render( $query, $req, $base ) {
	ob_start();
	$i = 0;
	while ( $query->have_posts() ) {
		$query->the_post();
		?>
		<li class="reveal is-in" style="--d:<?php echo (int) ( $i++ % 4 ) * 50; ?>ms"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => wc_get_product( get_the_ID() ), 'context' => 'store' ) ); ?></li>
		<?php
	}
	wp_reset_postdata();
	$html  = ob_get_clean();
	$add   = array_filter(
		array(
			'shop_q'   => $req['q'],
			'shop_cat' => $req['cats'],
			'shop_min' => $req['min'],
			'shop_max' => $req['max'],
		),
		function ( $v ) {
			return '' !== $v && array() !== $v;
		}
	);
	$pager = dns_v4_pagination(
		array(
			'total'    => (int) $query->max_num_pages,
			'current'  => (int) $req['paged'],
			'base'     => $base . ( false !== strpos( $base, '?' ) ? '&' : '?' ) . 'shop_page=%#%',
			'format'   => '',
			'add_args' => $add,
			'class'    => 'mt-12',
			'attrs'    => ' data-shop-pager',
		)
	);
	$found = (int) $query->found_posts;
	return array(
		'html'    => $html,
		'pager'   => $pager,
		/* translators: %d: number of products */
		'summary' => sprintf( _n( '%d product', '%d products', $found, 'dns-theme-v4' ), $found ),
		'total'   => $found,
		'pages'   => (int) $query->max_num_pages,
		'page'    => (int) $req['paged'],
	);
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'dns-v4/v1',
			'/shop',
			array(
				'methods'             => 'GET',
				'callback'            => 'dns_v4_rest_shop',
				'permission_callback' => '__return_true',
				'args'                => array(
					'page_id' => array( 'type' => 'integer', 'required' => true, 'sanitize_callback' => 'absint' ),
				),
			)
		);
	}
);

/**
 * GET dns-v4/v1/shop: the grid for the chosen filters (read only, cache-safe, lightly rate limited).
 *
 * @param WP_REST_Request $request Request (page_id, q, cats, min, max, paged).
 * @return WP_REST_Response|WP_Error
 */
function dns_v4_rest_shop( WP_REST_Request $request ) {
	$page_id = (int) $request->get_param( 'page_id' );
	$page    = $page_id ? get_post( $page_id ) : null;
	if ( ! $page || 'page' !== $page->post_type || 'publish' !== $page->post_status || 'page-templates/shop.php' !== get_page_template_slug( $page ) ) {
		return new WP_Error( 'dns_v4_shop_page', __( 'This shop page is not available.', 'dns-theme-v4' ), array( 'status' => 404 ) );
	}
	// 90 requests a minute per visitor is plenty for typing in a search box.
	$key   = 'dns_v4_shoprl_' . md5( dns_v4_client_ip() );
	$count = (int) get_transient( $key );
	if ( $count >= 90 ) {
		return new WP_Error( 'dns_v4_shop_rate', __( 'Too many searches. Please wait a moment.', 'dns-theme-v4' ), array( 'status' => 429 ) );
	}
	set_transient( $key, $count + 1, MINUTE_IN_SECONDS );

	$req   = dns_v4_shop_clean_request(
		array(
			'q'     => $request->get_param( 'q' ),
			'cats'  => $request->get_param( 'cats' ),
			'min'   => $request->get_param( 'min' ),
			'max'   => $request->get_param( 'max' ),
			'paged' => $request->get_param( 'paged' ),
		)
	);
	$query = dns_v4_shop_query( $page_id, $req );
	$out   = dns_v4_shop_render( $query, $req, get_permalink( $page_id ) );
	return rest_ensure_response( $out );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! dns_v4_shop_landing_is_active() ) {
			return;
		}
		$file = DNS_V4_DIR . '/assets/js/shop.js';
		wp_enqueue_script( 'dns-v4-shop', DNS_V4_URI . '/assets/js/shop.js', array( 'dns-v4' ), file_exists( $file ) ? (string) filemtime( $file ) : DNS_V4_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

// ── Shop and category pages ──────────────────────────────────────────────────

/**
 * The category tick boxes for the shop and category pages: the main categories on the shop
 * page, the sub-categories on a category page (none on a category without any).
 *
 * @return WP_Term[]
 */
function dns_v4_archive_category_choices() {
	$parent = is_product_category() ? (int) get_queried_object_id() : 0;
	$terms  = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $parent,
			'hide_empty' => true,
			'exclude'    => $parent ? array() : array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();
}

/**
 * The filters in the address of a shop or category page, cleaned.
 *
 * @return array { q: string, cats: int[] }
 */
function dns_v4_archive_request() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only filters.
	$cats = isset( $_GET['shop_cat'] ) ? (array) wp_unslash( $_GET['shop_cat'] ) : array();
	return array(
		'q'    => isset( $_GET['shop_q'] ) ? trim( mb_substr( sanitize_text_field( wp_unslash( $_GET['shop_q'] ) ), 0, 80 ) ) : '',
		'cats' => array_slice( array_values( array_unique( array_filter( array_map( 'absint', $cats ) ) ) ), 0, 40 ),
	);
	// phpcs:enable
}

// Search words and ticked categories narrow the shop and category lists. (Price and sorting are
// handled by WooCommerce itself from min_price, max_price and orderby.)
add_action(
	'woocommerce_product_query',
	function ( $query ) {
		if ( ! $query->is_main_query() || is_admin() ) {
			return;
		}
		$req = dns_v4_archive_request();
		if ( '' !== $req['q'] ) {
			$query->set( 's', $req['q'] );
		}
		if ( $req['cats'] ) {
			$allowed = array_map( 'intval', wp_list_pluck( dns_v4_archive_category_choices(), 'term_id' ) );
			$chosen  = array_values( array_intersect( $req['cats'], $allowed ) );
			if ( $chosen ) {
				$tax   = (array) $query->get( 'tax_query' );
				$tax[] = array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $chosen, 'include_children' => true );
				$query->set( 'tax_query', $tax );
			}
		}
	}
);
