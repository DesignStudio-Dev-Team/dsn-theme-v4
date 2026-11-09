<?php
/**
 * Category-path addresses for blog posts and FAQs: an item's address follows
 * its category and the category's parents.
 *
 *  - Blog:  /blog/<category>/<sub-category>/<post>/  (categories: /blog/<category>/<sub>/)
 *  - FAQs:  /faqs/<product line>/<topic>/<faq>/       (set up in inc/faq.php)
 *
 * An item in several categories uses its deepest one (a sub-category before
 * its parent), the first created on a tie; for posts, a primary category set
 * by an SEO plugin through `post_link_category` wins. Old addresses
 * (/<post>/, /category/<slug>/, /faq/<faq>/, a wrong category path) are sent
 * to the current one with a 301, so links and bookmarks keep working.
 *
 * The blog part only applies with pretty permalinks (Settings → Permalinks
 * other than Plain); the site's permalink setting itself is not changed.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

// ── Shared helpers ────────────────────────────────────────────────────────────

/**
 * A term's path: its parents' slugs and its own (hot-tubs/buyer).
 *
 * @param WP_Term $term Term.
 * @return string
 */
function dns_v4_term_path( $term ) {
	$slugs = array( $term->slug );
	foreach ( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) as $id ) {
		$parent = get_term( $id, $term->taxonomy );
		if ( $parent && ! is_wp_error( $parent ) ) {
			array_unshift( $slugs, $parent->slug );
		}
	}
	return implode( '/', $slugs );
}

/**
 * The term at a path (hot-tubs/buyer), each slug a child of the one before.
 *
 * @param string $path     Slugs separated by /.
 * @param string $taxonomy Taxonomy.
 * @return WP_Term|null
 */
function dns_v4_term_by_path( $path, $taxonomy ) {
	static $cache = array();
	$key = $taxonomy . '|' . $path;
	if ( array_key_exists( $key, $cache ) ) {
		return $cache[ $key ];
	}
	$parent = 0;
	$term   = null;
	foreach ( array_filter( explode( '/', $path ) ) as $slug ) {
		$found = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'slug'       => sanitize_title( $slug ),
				'parent'     => $parent,
				'hide_empty' => false,
				'number'     => 1,
			)
		);
		if ( is_wp_error( $found ) || ! $found ) {
			$term = null;
			break;
		}
		$term   = $found[0];
		$parent = (int) $term->term_id;
	}
	$cache[ $key ] = $term;
	return $term;
}

/**
 * The term an item's address is built from: its deepest term in the
 * taxonomy, the first created on a tie.
 *
 * @param WP_Post $post     Post or FAQ.
 * @param string  $taxonomy Taxonomy.
 * @return WP_Term|null
 */
function dns_v4_permalink_term( $post, $taxonomy ) {
	$terms = get_the_terms( $post, $taxonomy );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}
	$best  = null;
	$depth = -1;
	foreach ( $terms as $term ) {
		$d = count( get_ancestors( $term->term_id, $taxonomy, 'taxonomy' ) );
		if ( $d > $depth || ( $d === $depth && $term->term_id < $best->term_id ) ) {
			$best  = $term;
			$depth = $d;
		}
	}
	if ( 'category' === $taxonomy ) {
		// SEO plugins (Yoast "primary category"…) pick the post's category here.
		$picked = apply_filters( 'post_link_category', $best, $terms, $post ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core filter.
		$best   = $picked instanceof WP_Term ? $picked : $best;
	}
	return $best;
}

/**
 * Send the request to $link with a 301 when it was made at another address
 * (an old or wrong one), keeping its query string.
 *
 * @param string $link Current address of the page.
 */
function dns_v4_redirect_to_canonical( $link ) {
	global $wp;
	// Plain ?p= / ?cat= links are left to WordPress (redirect_canonical()).
	if ( ! $link || is_wp_error( $link ) || empty( $_SERVER['REQUEST_URI'] ) || '' === (string) $wp->request ) {
		return;
	}
	$uri  = esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	$want = untrailingslashit( rawurldecode( (string) wp_parse_url( $link, PHP_URL_PATH ) ) );
	$have = untrailingslashit( rawurldecode( (string) wp_parse_url( $uri, PHP_URL_PATH ) ) );
	if ( $want === $have ) {
		return;
	}
	$query = (string) wp_parse_url( $uri, PHP_URL_QUERY );
	wp_safe_redirect( $link . ( '' !== $query ? ( false === strpos( $link, '?' ) ? '?' : '&' ) . $query : '' ), 301 );
	exit;
}

// ── Blog ──────────────────────────────────────────────────────────────────────

/**
 * The first part of every blog address (/blog/…).
 *
 * @return string
 */
function dns_v4_blog_base() {
	return trim( (string) apply_filters( 'dns_v4_blog_base', 'blog' ), '/' );
}

/**
 * Category-path blog addresses are on (pretty permalinks only).
 *
 * @return bool
 */
function dns_v4_blog_paths() {
	return '' !== (string) get_option( 'permalink_structure' ) && '' !== dns_v4_blog_base();
}

// Rules for /blog/<category path>/ (pages, feeds) and /blog/<category path>/<post>/.
// A page at /blog/ (the Blog Landing page) keeps its own address and /page/2/.
add_action(
	'init',
	function () {
		if ( ! dns_v4_blog_paths() ) {
			return;
		}
		$base = preg_quote( dns_v4_blog_base(), '#' );
		add_rewrite_rule( '^' . $base . '/page/?([0-9]{1,})/?$', 'index.php?pagename=' . dns_v4_blog_base() . '&paged=$matches[1]', 'top' );
		add_rewrite_rule( '^' . $base . '/(.+?)/feed/(feed|rdf|rss|rss2|atom)/?$', 'index.php?category_name=$matches[1]&feed=$matches[2]', 'top' );
		add_rewrite_rule( '^' . $base . '/(.+?)/(feed|rdf|rss|rss2|atom)/?$', 'index.php?category_name=$matches[1]&feed=$matches[2]', 'top' );
		add_rewrite_rule( '^' . $base . '/(.+?)/page/?([0-9]{1,})/?$', 'index.php?category_name=$matches[1]&paged=$matches[2]', 'top' );
		add_rewrite_rule( '^' . $base . '/(.+?)/([^/]+)/embed/?$', 'index.php?name=$matches[2]&embed=true', 'top' );
		add_rewrite_rule( '^' . $base . '/(.+?)/([^/]+)/?$', 'index.php?category_name=$matches[1]&name=$matches[2]&dns_v4_blog_post=1', 'top' );
		add_rewrite_rule( '^' . $base . '/(.+?)/?$', 'index.php?category_name=$matches[1]', 'top' );
	},
	5
);

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'dns_v4_blog_post';
		return $vars;
	}
);

// Rewrite rules are flushed once when these addresses (or the blog base) change.
add_action(
	'init',
	function () {
		$flag = DNS_V4_VERSION . '-paths1-' . ( dns_v4_blog_paths() ? dns_v4_blog_base() : 'off' );
		if ( get_option( 'dns_v4_paths_rewrite' ) !== $flag ) {
			flush_rewrite_rules( false );
			update_option( 'dns_v4_paths_rewrite', $flag );
		}
	},
	99
);

add_filter(
	'post_link',
	function ( $link, $post ) {
		if ( 'post' !== $post->post_type || ! dns_v4_blog_paths() || in_array( $post->post_status, array( 'draft', 'pending', 'auto-draft' ), true ) ) {
			return $link;
		}
		$term = dns_v4_permalink_term( $post, 'category' );
		return home_url( user_trailingslashit( dns_v4_blog_base() . '/' . ( $term ? dns_v4_term_path( $term ) : 'uncategorized' ) . '/' . $post->post_name ) );
	},
	20,
	2
);

add_filter(
	'term_link',
	function ( $link, $term, $taxonomy ) {
		if ( 'category' !== $taxonomy || ! dns_v4_blog_paths() ) {
			return $link;
		}
		return home_url( user_trailingslashit( dns_v4_blog_base() . '/' . dns_v4_term_path( $term ), 'category' ) );
	},
	20,
	3
);

/**
 * /blog/<a>/<b>/ matches both a post (category <a>, post <b>) and a
 * sub-category (<b> under <a>): when the whole path is a category, show the
 * category; otherwise find the post by its name alone, so a post reached
 * through a wrong category path is still found (and then redirected).
 * /blog/<x>/ that is no category but a page under the blog page shows the page.
 *
 * @param array $vars Query vars of the matched rule.
 * @return array
 */
function dns_v4_blog_resolve_request( $vars ) {
	if ( ! dns_v4_blog_paths() || empty( $vars['category_name'] ) ) {
		return $vars;
	}
	if ( ! empty( $vars['dns_v4_blog_post'] ) ) {
		$path = trim( $vars['category_name'], '/' ) . '/' . $vars['name'];
		if ( dns_v4_term_by_path( $path, 'category' ) ) {
			$vars['category_name'] = $path;
			unset( $vars['name'] );
		} else {
			unset( $vars['category_name'] );
		}
		unset( $vars['dns_v4_blog_post'] );
		return $vars;
	}
	if ( empty( $vars['feed'] ) && empty( $vars['paged'] ) && ! dns_v4_term_by_path( $vars['category_name'], 'category' ) ) {
		$page = get_page_by_path( dns_v4_blog_base() . '/' . trim( $vars['category_name'], '/' ) );
		if ( $page ) {
			return array( 'pagename' => get_page_uri( $page ) );
		}
	}
	return $vars;
}
add_filter( 'request', 'dns_v4_blog_resolve_request' );

// Old blog addresses (/<post>/, /category/<slug>/, a wrong category path) → the current one.
add_action(
	'template_redirect',
	function () {
		if ( ! dns_v4_blog_paths() || is_preview() || is_feed() || is_embed() || is_customize_preview() ) {
			return;
		}
		if ( is_singular( 'post' ) ) {
			dns_v4_redirect_to_canonical( get_permalink() );
		} elseif ( is_category() ) {
			$link  = get_term_link( get_queried_object() );
			$paged = (int) get_query_var( 'paged' );
			dns_v4_redirect_to_canonical( is_wp_error( $link ) || $paged < 2 ? $link : user_trailingslashit( trailingslashit( $link ) . 'page/' . $paged, 'paged' ) );
		}
	},
	9 // Before redirect_canonical().
);
