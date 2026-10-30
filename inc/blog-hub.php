<?php
/**
 * Blog hub (page-templates/blog-landing.php): shared listing data, SEO output,
 * REST endpoints for the interactive listing, and assets.
 *
 * The page is crawlable and works without JavaScript: real links, numbered
 * pagination and JSON-LD. assets/js/blog-hub.js adds the playlist carousel,
 * instant search suggestions, category filtering, sorting, grid/list view,
 * saved articles and share on top.
 *
 *   GET dns-v4/v1/blog          cat, q, order, ids, offset, per -> { html, found, has_more }
 *   GET dns-v4/v1/blog/suggest  q                               -> [ { title, url, cat } ]
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is the blog hub template being shown?
 *
 * @return bool
 */
function dns_v4_blog_hub_is_active() {
	return is_page_template( 'page-templates/blog-landing.php' ) || is_category();
}

/**
 * The main blog hub page (a page using the Blog Landing template, else the
 * posts page, else the homepage) — where "All" and "All articles" point.
 *
 * @return string
 */
function dns_v4_blog_home_url() {
	static $url = null;
	if ( null === $url ) {
		$pages = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
				'numberposts'      => 1,
				'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'       => 'page-templates/blog-landing.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'suppress_filters' => false,
			)
		);
		$url   = $pages ? get_permalink( $pages[0] ) : ( get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' ) );
	}
	return $url;
}

/**
 * Estimated reading time in minutes.
 *
 * @param int $post_id Post ID (defaults to the current post).
 * @return int
 */
function dns_v4_reading_time( $post_id = 0 ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

/**
 * Escaped text with a non-breaking space before the last word, so a paragraph
 * never ends with a single word alone on its last line (the fallback for
 * browsers without `text-wrap: pretty`).
 *
 * @param string $text Plain text.
 * @return string HTML-safe.
 */
function dns_v4_nbsp_tail( $text ) {
	$text = esc_html( trim( (string) $text ) );
	return preg_replace( '/\s+(\S+)$/u', '&nbsp;$1', $text );
}

/**
 * Listing data for the blog hub (computed once per request).
 *
 * @return array
 */
function dns_v4_blog_hub_data() {
	static $d = null;
	if ( null !== $d ) {
		return $d;
	}

	$term   = is_category() ? get_queried_object() : null; // A category page scopes everything to that category.
	$scope  = $term ? array( 'cat' => (int) $term->term_id ) : array();
	$top_n  = 5;
	$paged  = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	if ( $term ) {
		$page_id = 0;
		$per     = 12;
		$title   = $term->name;
		$page_url = get_category_link( $term );
		$intro   = trim( wp_strip_all_tags( category_description( $term ) ) );
		if ( '' === $intro ) {
			/* translators: %s: category name */
			$intro = sprintf( __( 'Articles, guides and advice about %s from our hot tub experts.', 'dns-theme-v4' ), $term->name );
		}
	} else {
		$page_id  = get_queried_object_id();
		$per      = (int) get_post_meta( $page_id, '_dsn_blog_landing_per_page', true );
		$per      = $per >= 3 ? min( 24, $per ) : 12;
		$title    = get_the_title( $page_id );
		$page_url = get_permalink( $page_id );
		// The legacy intro field describes the template to editors; only use it once it has been rewritten.
		$intro = trim( (string) get_post_meta( $page_id, '_dsn_blog_landing_intro', true ) );
		if ( '' === $intro || false !== stripos( $intro, 'template' ) ) {
			$intro = trim( wp_strip_all_tags( get_post_field( 'post_content', $page_id ) ) );
		}
		if ( '' === $intro ) {
			$intro = __( 'Buying guides, water care how-tos and backyard inspiration from our hot tub experts.', 'dns-theme-v4' );
		}
	}

	$count       = new WP_Query(
		array_merge(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 1,
				'fields'              => 'ids',
				'ignore_sticky_posts' => true,
			),
			$scope
		)
	);
	$total_posts = (int) $count->found_posts;
	if ( $total_posts <= $top_n ) {
		$top_n = 0; // Too few posts for a playlist: list them all.
	}
	$total_pages = max( 1, (int) ceil( max( 0, $total_posts - $top_n ) / $per ) );
	$paged       = min( $paged, $total_pages );

	$top_posts = array();
	if ( 1 === $paged && $top_n > 0 ) {
		$top_posts = get_posts(
			array_merge(
				array(
					'numberposts'         => $top_n,
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'ignore_sticky_posts' => true,
					'suppress_filters'    => false, // Keep WPML's language filter.
				),
				$scope
			)
		);
	}

	$d = array(
		'page_id'     => $page_id,
		'page_url'    => $page_url,
		'home_url'    => dns_v4_blog_home_url(),
		'cat_slug'    => $term ? $term->slug : '',
		'title'       => $title,
		'intro'       => $intro,
		'per_page'    => $per,
		'top_n'       => $top_n,
		'paged'       => $paged,
		'total_posts' => $total_posts,
		'total_pages' => $total_pages,
		'top_posts'   => $top_posts,
		'grid_query'  => new WP_Query(
			array_merge(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $per,
					'offset'              => $top_n + ( $paged - 1 ) * $per,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				),
				$scope
			)
		),
		'cats'        => get_categories(
			array(
				'orderby'    => 'count',
				'order'      => 'DESC',
				'hide_empty' => true,
				'exclude'    => array( (int) get_option( 'default_category' ) ),
			)
		),
	);
	return $d;
}

/**
 * <head> SEO: meta description, rel prev/next, CollectionPage JSON-LD, LCP preload.
 */
add_action(
	'wp_head',
	function () {
		if ( ! dns_v4_blog_hub_is_active() ) {
			return;
		}
		$d     = dns_v4_blog_hub_data();
		$paged = $d['paged'];
		$url   = $d['page_url'];

		if ( ! function_exists( 'wpseo_init' ) && ! class_exists( 'RankMath' ) ) {
			echo '<meta name="description" content="' . esc_attr( wp_trim_words( $d['intro'], 30, '' ) ) . '">' . "\n";
		}
		if ( $paged > 1 ) {
			echo '<link rel="prev" href="' . esc_url( 2 === $paged ? $url : trailingslashit( $url ) . 'page/' . ( $paged - 1 ) . '/' ) . '">' . "\n";
		}
		if ( $paged < $d['total_pages'] ) {
			echo '<link rel="next" href="' . esc_url( trailingslashit( $url ) . 'page/' . ( $paged + 1 ) . '/' ) . '">' . "\n";
		}

		$items = array();
		foreach ( array_merge( $d['top_posts'], $d['grid_query']->posts ) as $i => $p ) {
			$entry = array(
				'@type'         => 'BlogPosting',
				'headline'      => get_the_title( $p ),
				'url'           => get_permalink( $p ),
				'datePublished' => get_the_date( 'c', $p ),
				'dateModified'  => get_the_modified_date( 'c', $p ),
			);
			if ( dns_v4_post_show_author( $p ) ) {
				$entry['author'] = dns_v4_author_schema( $p->post_author );
			}
			$img   = get_the_post_thumbnail_url( $p, 'large' );
			if ( $img ) {
				$entry['image'] = $img;
			}
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'item'     => $entry,
			);
		}
		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'CollectionPage',
			'name'        => $d['title'] . ( $paged > 1 ? ' - ' . sprintf( /* translators: %d: page number */ __( 'Page %d', 'dns-theme-v4' ), $paged ) : '' ),
			'url'         => $url,
			'description' => wp_trim_words( $d['intro'], 40, '' ),
			'isPartOf'    => array(
				'@type' => 'WebSite',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
			'mainEntity'  => array(
				'@type'           => 'ItemList',
				'itemListElement' => $items,
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";

		if ( $d['top_posts'] && has_post_thumbnail( $d['top_posts'][0] ) ) {
			$lcp = wp_get_attachment_image_src( get_post_thumbnail_id( $d['top_posts'][0] ), 'large' );
			if ( $lcp ) {
				echo '<link rel="preload" as="image" href="' . esc_url( $lcp[0] ) . '" fetchpriority="high">' . "\n";
			}
		}
	},
	5
);

/**
 * Hub script (depends on the main theme script for the toast and confirm dialog).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! dns_v4_blog_hub_is_active() ) {
			return;
		}
		$file = DNS_V4_DIR . '/assets/js/blog-hub.js';
		wp_enqueue_script( 'dns-v4-blog-hub', DNS_V4_URI . '/assets/js/blog-hub.js', array( 'dns-v4' ), file_exists( $file ) ? (string) filemtime( $file ) : DNS_V4_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	},
	20
);

// ── REST ──────────────────────────────────────────────────────────────────────

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'dns-v4/v1',
			'/blog',
			array(
				'methods'             => 'GET',
				'callback'            => 'dns_v4_rest_blog',
				'permission_callback' => '__return_true',
			)
		);
		register_rest_route(
			'dns-v4/v1',
			'/blog/suggest',
			array(
				'methods'             => 'GET',
				'callback'            => 'dns_v4_rest_blog_suggest',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Listing: rendered cards plus counts.
 *
 * @param WP_REST_Request $req Request: cat, q, order (asc|desc), ids (comma list), offset, per.
 * @return WP_REST_Response
 */
function dns_v4_rest_blog( WP_REST_Request $req ) {
	$per    = min( 24, max( 1, (int) $req->get_param( 'per' ) ? (int) $req->get_param( 'per' ) : 12 ) );
	$offset = max( 0, (int) $req->get_param( 'offset' ) );
	$cat    = sanitize_title( (string) $req->get_param( 'cat' ) );
	$q      = sanitize_text_field( (string) $req->get_param( 'q' ) );
	$order  = 'asc' === strtolower( (string) $req->get_param( 'order' ) ) ? 'ASC' : 'DESC';

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $per,
		'offset'              => $offset,
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => $order,
	);
	if ( $cat ) {
		$args['category_name'] = $cat;
	}
	if ( '' !== $q ) {
		$args['s'] = $q;
	}
	if ( null !== $req->get_param( 'ids' ) ) {
		$ids              = array_filter( array_map( 'absint', explode( ',', (string) $req->get_param( 'ids' ) ) ) );
		$args['post__in'] = $ids ? $ids : array( 0 );
	}
	$query = new WP_Query( $args );

	ob_start();
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'template-parts/blog/hub-card' );
	}
	wp_reset_postdata();

	return rest_ensure_response(
		array(
			'html'     => ob_get_clean(),
			'found'    => (int) $query->found_posts,
			'has_more' => ( $offset + $per ) < (int) $query->found_posts,
		)
	);
}

/**
 * Instant search suggestions.
 *
 * @param WP_REST_Request $req Request: q.
 * @return WP_REST_Response
 */
function dns_v4_rest_blog_suggest( WP_REST_Request $req ) {
	$q   = sanitize_text_field( (string) $req->get_param( 'q' ) );
	$out = array();
	if ( strlen( $q ) >= 2 ) {
		$found = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				's'                   => $q,
				'posts_per_page'      => 6,
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			)
		);
		foreach ( $found->posts as $p ) {
			$c     = get_the_category( $p->ID );
			// Plain text: blog-hub.js inserts it as text, so WordPress's HTML entities (&#038;…) are decoded here.
			$out[] = array(
				'title' => html_entity_decode( wp_strip_all_tags( get_the_title( $p ) ), ENT_QUOTES, 'UTF-8' ),
				'url'   => get_permalink( $p ),
				'cat'   => $c ? html_entity_decode( $c[0]->name, ENT_QUOTES, 'UTF-8' ) : '',
			);
		}
	}
	return rest_ensure_response( $out );
}
