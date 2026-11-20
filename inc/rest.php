<?php
/**
 * REST endpoints used by the front end (vanilla fetch, no jQuery).
 *
 *   GET  dns-v4/v1/recommend  — hot tub finder results
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'dns-v4/v1',
			'/recommend',
			array(
				'methods'             => 'GET',
				'callback'            => 'dns_v4_rest_recommend',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Hot tub finder: match tier (budget) + collection (style) + seating.
 *
 * @param WP_REST_Request $req Request.
 * @return WP_REST_Response
 */
function dns_v4_rest_recommend( WP_REST_Request $req ) {
	// The quiz sends default-language slugs; match on the current-language term IDs.
	$cat = function ( $slug ) {
		$term = $slug ? dns_v4_cat( $slug ) : null;
		return $term ? array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => (int) $term->term_id ) : null;
	};
	$tier       = $cat( sanitize_key( (string) $req->get_param( 'tier' ) ) );
	$collection = $cat( sanitize_key( (string) $req->get_param( 'collection' ) ) );
	$fallback   = $cat( 'hot-spring-spas' );

	$try = array();
	if ( $tier && $collection ) {
		$try[] = array( 'relation' => 'AND', $tier, $collection );
	}
	if ( $tier ) {
		$try[] = array( $tier );
	}
	if ( $collection ) {
		$try[] = array( $collection );
	}
	if ( $fallback ) {
		$try[] = array( $fallback );
	}

	$ids = array();
	foreach ( $try as $tax ) {
		$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 3, 'fields' => 'ids', 'tax_query' => $tax, 'orderby' => 'menu_order title', 'order' => 'ASC', 'suppress_filters' => false ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( $ids ) {
			break;
		}
	}

	$out = array();
	foreach ( $ids as $id ) {
		$meta  = dns_v4_tub_meta( $id );
		$out[] = array(
			'id'         => $id,
			'name'       => html_entity_decode( get_the_title( $id ) ),
			'url'        => get_permalink( $id ),
			'image'      => get_the_post_thumbnail_url( $id, 'dns-v4-card' ),
			'collection' => $meta['collection'],
			'tier'       => $meta['tier'],
		);
	}
	return rest_ensure_response( $out );
}
