<?php
/**
 * Multilingual support (WPML).
 *
 * WPML decides which languages exist and which one a front-end request is in;
 * WordPress then loads the theme's translations for that language's locale.
 * In wp-admin WordPress uses each user's own profile language. Any string the
 * theme has no translation for falls back to the English source text.
 *
 * Everything here degrades to plain single-language behavior when WPML is not
 * active (the wpml_* filters simply return their first argument).
 *
 * Editable text in DesignStudio v4 Options is translated with WPML String Translation
 * (see wpml-config.xml); untouched sample text is translated by the theme's own
 * .mo files, so only customized text needs a String Translation entry.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Locales without their own translation file use their language's main locale
 * (nl_BE → nl_NL, fr_BE / fr_CA → fr_FR). Drop a dedicated nl_BE.mo etc. into
 * languages/ to override.
 */
add_filter(
	'load_textdomain_mofile',
	function ( $mofile, $domain ) {
		if ( 'dns-theme-v4' !== $domain || is_readable( $mofile ) || is_readable( substr( $mofile, 0, -3 ) . '.l10n.php' ) ) {
			return $mofile;
		}
		$fallbacks = array(
			'nl' => 'nl_NL',
			'fr' => 'fr_FR',
		);
		if ( ! preg_match( '/([a-z]{2,3})_[A-Z]{2}(?:_[a-z0-9]+)?\.mo$/', $mofile, $m ) || ! isset( $fallbacks[ $m[1] ] ) ) {
			return $mofile;
		}
		$candidate = substr( $mofile, 0, -strlen( $m[0] ) ) . $fallbacks[ $m[1] ] . '.mo';
		return ( is_readable( $candidate ) || is_readable( substr( $candidate, 0, -3 ) . '.l10n.php' ) ) ? $candidate : $mofile;
	},
	10,
	2
);

/**
 * Is WPML running?
 *
 * @return bool
 */
function dns_v4_is_multilingual() {
	return defined( 'ICL_SITEPRESS_VERSION' );
}

/**
 * Current language code (WPML's, or the first part of the locale).
 *
 * @return string
 */
function dns_v4_lang() {
	$lang = apply_filters( 'wpml_current_language', null );
	return ( $lang && 'all' !== $lang ) ? $lang : strtok( determine_locale(), '_' );
}

/**
 * Default (source) language code.
 *
 * @return string
 */
function dns_v4_default_lang() {
	$lang = apply_filters( 'wpml_default_language', null );
	return $lang ? $lang : strtok( dns_v4_default_locale(), '_' );
}

/**
 * Active WPML languages: code => [ 'locale' => …, 'name' => … ].
 *
 * @return array
 */
function dns_v4_languages() {
	$out = array();
	foreach ( (array) apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) ) as $code => $l ) {
		$out[ $code ] = array(
			'locale' => ! empty( $l['default_locale'] ) ? $l['default_locale'] : $code,
			'name'   => ! empty( $l['translated_name'] ) ? $l['translated_name'] : ( isset( $l['native_name'] ) ? $l['native_name'] : $code ),
		);
	}
	return $out;
}

/**
 * Locale of the default (source) language — what the site's own content and
 * the DesignStudio v4 Options text are written in.
 *
 * @return string
 */
function dns_v4_default_locale() {
	$code  = apply_filters( 'wpml_default_language', null );
	$langs = $code ? dns_v4_languages() : array();
	if ( isset( $langs[ $code ] ) ) {
		return $langs[ $code ]['locale'];
	}
	$site = get_option( 'WPLANG' );
	return $site ? $site : 'en_US';
}

/**
 * Run a callback with WPML switched to another language (queries, term and
 * option lookups follow it), then switch back.
 *
 * @param string   $lang Language code.
 * @param callable $fn   Callback.
 * @return mixed Callback result.
 */
function dns_v4_in_lang( $lang, $fn ) {
	$current = apply_filters( 'wpml_current_language', null );
	if ( ! dns_v4_is_multilingual() || ! $lang || $lang === $current ) {
		return $fn();
	}
	do_action( 'wpml_switch_language', $lang );
	$result = $fn();
	do_action( 'wpml_switch_language', $current );
	return $result;
}

/**
 * Translated ID of a post, page, product or term in the current language
 * (falls back to the original when there is no translation).
 *
 * @param int    $id   Object ID.
 * @param string $type Post type or taxonomy.
 * @return int
 */
function dns_v4_tr_id( $id, $type ) {
	return $id ? (int) apply_filters( 'wpml_object_id', (int) $id, $type, true ) : 0;
}

/**
 * dns_v4_tr_id() for a list of IDs (order kept, duplicates dropped).
 *
 * @param int[]  $ids  IDs.
 * @param string $type Post type or taxonomy.
 * @return int[]
 */
function dns_v4_tr_ids( $ids, $type ) {
	$out = array();
	foreach ( (array) $ids as $id ) {
		$out[] = dns_v4_tr_id( $id, $type );
	}
	return array_values( array_unique( array_filter( $out ) ) );
}

/**
 * A term by its default-language slug, returned in the current language.
 *
 * The theme refers to categories by their original (English) slugs; translated
 * terms usually have different slugs, so the lookup happens in the default
 * language and the result is mapped to its translation.
 *
 * @param string $slug     Default-language slug.
 * @param string $taxonomy Taxonomy.
 * @return WP_Term|null
 */
function dns_v4_term( $slug, $taxonomy = 'product_cat' ) {
	static $cache = array();
	$key = $taxonomy . '|' . $slug . '|' . dns_v4_lang();
	if ( array_key_exists( $key, $cache ) ) {
		return $cache[ $key ];
	}
	$term = dns_v4_in_lang(
		dns_v4_default_lang(),
		function () use ( $slug, $taxonomy ) {
			return get_term_by( 'slug', $slug, $taxonomy );
		}
	);
	if ( $term && ! is_wp_error( $term ) ) {
		$id   = dns_v4_tr_id( $term->term_id, $taxonomy );
		$term = $id === (int) $term->term_id ? $term : get_term( $id, $taxonomy );
	} else {
		$term = get_term_by( 'slug', $slug, $taxonomy );
	}
	$cache[ $key ] = ( $term && ! is_wp_error( $term ) ) ? $term : null;
	return $cache[ $key ];
}

/**
 * Default-language slug of a term — what the theme's slug checks (tiers,
 * collections, blurbs) compare against, in every language.
 *
 * @param WP_Term $term Term.
 * @return string
 */
function dns_v4_term_slug( $term ) {
	static $cache = array();
	if ( ! dns_v4_is_multilingual() ) {
		return $term->slug;
	}
	if ( ! isset( $cache[ $term->term_id ] ) ) {
		$default = dns_v4_default_lang();
		$orig_id = (int) apply_filters( 'wpml_object_id', $term->term_id, $term->taxonomy, true, $default );
		$orig    = $orig_id === (int) $term->term_id ? $term : dns_v4_in_lang(
			$default,
			function () use ( $orig_id, $term ) {
				return get_term( $orig_id, $term->taxonomy );
			}
		);
		$cache[ $term->term_id ] = ( $orig && ! is_wp_error( $orig ) ) ? $orig->slug : $term->slug;
	}
	return $cache[ $term->term_id ];
}

/**
 * Does a product (or post) belong to a category given by default-language slug?
 *
 * @param string $slug     Default-language slug.
 * @param int    $post_id  Post.
 * @param string $taxonomy Taxonomy.
 * @return bool
 */
function dns_v4_has_term( $slug, $post_id, $taxonomy = 'product_cat' ) {
	$term = dns_v4_term( $slug, $taxonomy );
	return $term ? has_term( (int) $term->term_id, $taxonomy, $post_id ) : false;
}

/**
 * Current-language slugs for a list of default-language category slugs (for
 * wc_get_products( 'category' => … ), which matches by slug).
 *
 * @param string[] $slugs Default-language slugs.
 * @return string[]
 */
function dns_v4_term_slugs( $slugs ) {
	$out = array();
	foreach ( $slugs as $slug ) {
		$term  = dns_v4_term( $slug );
		$out[] = $term ? $term->slug : $slug;
	}
	return $out;
}

/**
 * A page by its default-language path, returned in the current language.
 *
 * @param string $path Page path (e.g. 'contact').
 * @return WP_Post|null
 */
function dns_v4_page( $path ) {
	$page = dns_v4_in_lang(
		dns_v4_default_lang(),
		function () use ( $path ) {
			$found = get_posts( array( 'post_type' => 'page', 'pagename' => $path, 'post_status' => 'publish', 'numberposts' => 1, 'suppress_filters' => false ) );
			return $found ? $found[0] : get_page_by_path( $path );
		}
	);
	if ( ! $page ) {
		return null;
	}
	$id = dns_v4_tr_id( $page->ID, 'page' );
	return $id === (int) $page->ID ? $page : get_post( $id );
}

/**
 * Cache key suffix so per-request caches and transients hold one copy per language.
 *
 * @param string $key Base key.
 * @return string
 */
function dns_v4_lang_key( $key ) {
	return dns_v4_is_multilingual() ? $key . '_' . dns_v4_lang() : $key;
}

/**
 * Transient key for cached output that contains translated theme strings:
 * per language, and renewed whenever that language's translation file changes.
 *
 * @param string $key Base key.
 * @return string
 */
function dns_v4_l10n_key( $key ) {
	$mo = apply_filters( 'load_textdomain_mofile', DNS_V4_DIR . '/languages/' . determine_locale() . '.mo', 'dns-theme-v4' );
	return dns_v4_lang_key( $key ) . ( is_readable( $mo ) ? '_' . filemtime( $mo ) : '' );
}

/**
 * Delete a per-language transient in every language.
 *
 * @param string $key Base key.
 */
function dns_v4_delete_lang_transient( $key ) {
	global $wpdb;
	delete_transient( $key );
	// Per-language (and per-translation-file) copies: <key>_<lang>[_<mtime>].
	$names = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like( '_transient_' . $key . '_' ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $names as $name ) {
		delete_transient( substr( $name, strlen( '_transient_' ) ) );
	}
}

/*
 * REST: the theme's front-end requests send the visitor's language as `lang`,
 * so responses (messages, product results, the Store API search) use it.
 */
add_filter(
	'rest_pre_dispatch',
	function ( $result, $server, $request ) {
		$route = $request->get_route();
		$lang  = sanitize_key( (string) $request->get_param( 'lang' ) );
		if ( ! $lang || ! dns_v4_is_multilingual() || ( 0 !== strpos( $route, '/dns-v4/v1/' ) && 0 !== strpos( $route, '/wc/store/' ) ) ) {
			return $result;
		}
		$langs = dns_v4_languages();
		if ( isset( $langs[ $lang ] ) ) {
			do_action( 'wpml_switch_language', $lang );
			switch_to_locale( $langs[ $lang ]['locale'] );
		}
		return $result;
	},
	5,
	3
);
