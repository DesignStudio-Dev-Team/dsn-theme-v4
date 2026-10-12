<?php
/**
 * REST endpoints used by the front end (vanilla fetch, no jQuery).
 *
 *   POST dns-v4/v1/lead       — save a lead (cache-safe: no nonce; honeypot + rate limit)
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
			'/lead',
			array(
				'methods'             => 'POST',
				'callback'            => 'dns_v4_rest_lead',
				'permission_callback' => '__return_true',
			)
		);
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
 * Save a lead.
 *
 * @param WP_REST_Request $req Request.
 * @return WP_REST_Response|WP_Error
 */
function dns_v4_rest_lead( WP_REST_Request $req ) {
	// Honeypot: real people never fill this hidden field.
	if ( '' !== (string) $req->get_param( 'website' ) ) {
		return rest_ensure_response( array( 'ok' => true, 'message' => dns_v4_opt( 'lead_thanks' ) ) );
	}

	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0';
	$key   = 'dns_v4_rl_' . md5( $ip );
	$count = (int) get_transient( $key );
	if ( $count >= 6 ) {
		return new WP_Error( 'dns_v4_rate', __( 'Too many requests. Please call us instead.', 'dns-theme-v4' ), array( 'status' => 429 ) );
	}
	set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );

	$text = function ( $k, $max = 200 ) use ( $req ) {
		return mb_substr( sanitize_text_field( (string) $req->get_param( $k ) ), 0, $max );
	};
	$data = array(
		'name'     => $text( 'name', 120 ),
		'email'    => sanitize_email( (string) $req->get_param( 'email' ) ),
		'phone'    => $text( 'phone', 40 ),
		'zip'      => $text( 'zip', 12 ),
		'interest' => $text( 'interest' ),
		'product'  => $text( 'product' ),
		'timeline' => $text( 'timeline' ),
		'message'  => mb_substr( sanitize_textarea_field( (string) $req->get_param( 'message' ) ), 0, 2000 ),
		'quiz'     => mb_substr( sanitize_textarea_field( (string) $req->get_param( 'quiz' ) ), 0, 1000 ),
		'source'   => sanitize_key( (string) $req->get_param( 'source' ) ),
		'page'     => esc_url_raw( (string) $req->get_param( 'page' ) ),
		'utm'      => $text( 'utm', 300 ),
		'referrer' => esc_url_raw( (string) $req->get_param( 'referrer' ) ),
	);

	// Store choices in the site's default language; remember the visitor's language.
	$data['interest'] = dns_v4_to_source_choice( $data['interest'], dns_v4_interests(), dns_v4_source_interests() );
	$data['timeline'] = dns_v4_to_source_choice( $data['timeline'], dns_v4_timelines(), dns_v4_source_timelines() );
	if ( dns_v4_is_multilingual() ) {
		$data['language'] = dns_v4_lang();
	}

	$errors = array();
	if ( '' === $data['name'] ) {
		$errors[] = 'name';
	}
	if ( ! is_email( $data['email'] ) && strlen( preg_replace( '/\D/', '', $data['phone'] ) ) < 7 ) {
		$errors[] = is_email( $data['email'] ) ? 'phone' : 'email';
	}
	if ( $errors ) {
		return new WP_Error( 'dns_v4_invalid', __( 'Please add your name and an email or phone number.', 'dns-theme-v4' ), array( 'status' => 422, 'fields' => $errors ) );
	}

	$id = dns_v4_save_lead( $data );
	if ( is_wp_error( $id ) ) {
		return new WP_Error( 'dns_v4_save', __( 'We couldn’t save your request. Please call us.', 'dns-theme-v4' ), array( 'status' => 500 ) );
	}

	return rest_ensure_response( array( 'ok' => true, 'message' => dns_v4_opt( 'lead_thanks' ) ) );
}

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
