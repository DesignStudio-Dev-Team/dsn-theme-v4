<?php
/**
 * FAQs: custom post type, categories, short/long answers, front-end assets,
 * FAQPage structured data, a shortcode and starter content.
 *
 * Every FAQ has:
 *  - the Title     = the question
 *  - Quick answer  = a meta box (one or two sentences, shown first)
 *  - Answer        = the main editor (post content), shown on the FAQ's own
 *                    page; the expanders show only the quick answer.
 *
 * Categories are two levels: product lines at the top (Hot Tubs, Swim Spas,
 * Saunas, Cold Plunge…) with topics under them (Buyer, Installation…), plus
 * the top-level `company` category for the dealer's own questions.
 *
 * Front end, all built from template-parts/faq/*:
 *  - page-templates/faqs.php        the FAQs page (its texts are edited in the
 *                                   page editor); /faqs/ redirects to it
 *  - archive-dsn_faq.php            /faqs/ when there is no FAQs page
 *    (both in the Explorer or Concierge layout, template-parts/faq/landing-*)
 *  - taxonomy-dsn_faq_category.php  a product line (FAQs grouped by topic) or
 *                                   one topic
 *  - single-dsn_faq.php             one FAQ, with Sections and the author
 *  - the [dns_v4_faqs] shortcode
 *
 * Expanders are native <details> elements, so every answer is in the HTML and
 * opens without JavaScript; assets/js/faq.js only adds live search, expand
 * all and #faq-123 deep links.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_FAQ_CPT', 'dsn_faq' );
define( 'DNS_V4_FAQ_TAX', 'dsn_faq_category' );
define( 'DNS_V4_FAQ_SHORT_META', '_dsn_faq_short' );
define( 'DNS_V4_FAQ_HIDE_AUTHOR_META', '_dns_v4_faq_hide_author' );
define( 'DNS_V4_FAQ_COMPANY', 'company' );
define( 'DNS_V4_FAQ_PAGE_TEMPLATE', 'page-templates/faqs.php' );

/**
 * Register the post type, its category taxonomy and the short-answer meta.
 */
function dns_v4_faq_register() {
	register_post_type(
		DNS_V4_FAQ_CPT,
		array(
			'labels'        => array(
				'name'               => __( 'FAQs', 'dns-theme-v4' ),
				'singular_name'      => __( 'FAQ', 'dns-theme-v4' ),
				'add_new_item'       => __( 'Add New FAQ', 'dns-theme-v4' ),
				'edit_item'          => __( 'Edit FAQ', 'dns-theme-v4' ),
				'new_item'           => __( 'New FAQ', 'dns-theme-v4' ),
				'view_item'          => __( 'View FAQ', 'dns-theme-v4' ),
				'search_items'       => __( 'Search FAQs', 'dns-theme-v4' ),
				'not_found'          => __( 'No FAQs found.', 'dns-theme-v4' ),
				'not_found_in_trash' => __( 'No FAQs found in Trash.', 'dns-theme-v4' ),
				'all_items'          => __( 'All FAQs', 'dns-theme-v4' ),
				'menu_name'          => __( 'FAQs', 'dns-theme-v4' ),
			),
			'public'        => true,
			'has_archive'   => 'faqs',
			'rewrite'       => array(
				'slug'       => 'faq',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-editor-help',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'author', 'page-attributes', 'revisions' ),
			'show_in_rest'  => true,
		)
	);

	register_taxonomy(
		DNS_V4_FAQ_TAX,
		DNS_V4_FAQ_CPT,
		array(
			'labels'            => array(
				'name'          => __( 'FAQ Categories', 'dns-theme-v4' ),
				'singular_name' => __( 'FAQ Category', 'dns-theme-v4' ),
				'add_new_item'  => __( 'Add New FAQ Category', 'dns-theme-v4' ),
				'edit_item'     => __( 'Edit FAQ Category', 'dns-theme-v4' ),
				'search_items'  => __( 'Search FAQ Categories', 'dns-theme-v4' ),
				'all_items'     => __( 'All FAQ Categories', 'dns-theme-v4' ),
				'menu_name'     => __( 'FAQ Categories', 'dns-theme-v4' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			// /faqs/hot-tubs/. The /faqs/ archive (and its /page/ and /feed/
			// rules) are registered first, so they still win.
			'rewrite'           => array(
				'slug'       => 'faqs',
				'with_front' => false,
			),
		)
	);

	// Old /faqs/category/<slug>/ addresses still resolve, then redirect (below).
	add_rewrite_rule( '^faqs/category/([^/]+)/?$', 'index.php?' . DNS_V4_FAQ_TAX . '=$matches[1]&dns_v4_faq_old=1', 'top' );

	register_post_meta(
		DNS_V4_FAQ_CPT,
		DNS_V4_FAQ_SHORT_META,
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_textarea_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);

	// Rewrite rules for the new types are flushed once per theme version.
	$flag = DNS_V4_VERSION . '-faq2';
	if ( get_option( 'dns_v4_faq_rewrite' ) !== $flag ) {
		flush_rewrite_rules( false );
		update_option( 'dns_v4_faq_rewrite', $flag );
	}
}
add_action( 'init', 'dns_v4_faq_register' );

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'dns_v4_faq_old';
		return $vars;
	}
);

// FAQ categories moved from /faqs/category/<slug>/ to /faqs/<slug>/: send
// old links and bookmarks to the new address, keeping a search.
add_action(
	'template_redirect',
	function () {
		if ( ! get_query_var( 'dns_v4_faq_old' ) || ! is_tax( DNS_V4_FAQ_TAX ) ) {
			return;
		}
		$link = get_term_link( get_queried_object() );
		if ( is_wp_error( $link ) ) {
			return;
		}
		wp_safe_redirect( add_query_arg( array_filter( array( 'q' => rawurlencode( dns_v4_faq_query() ) ) ), $link ), 301 );
		exit;
	}
);

/**
 * Archive and category pages list every FAQ on one page (grouped and
 * filtered client-side), in the order set by Order, then title.
 *
 * @param WP_Query $query The query.
 */
function dns_v4_faq_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( DNS_V4_FAQ_CPT ) || $query->is_tax( DNS_V4_FAQ_TAX ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'nopaging', true );
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			)
		);
		$query->set( 'no_found_rows', true );
	}
}
add_action( 'pre_get_posts', 'dns_v4_faq_pre_get_posts' );

// ── Admin ─────────────────────────────────────────────────────────────────────

add_action(
	'add_meta_boxes',
	function () {
		add_meta_box( 'dns_v4_faq_short', __( 'Quick answer', 'dns-theme-v4' ), 'dns_v4_faq_render_meta_box', DNS_V4_FAQ_CPT, 'normal', 'high' );
	}
);

/**
 * Render the Quick answer box (and the author switch).
 *
 * @param WP_Post $post Current FAQ.
 */
function dns_v4_faq_render_meta_box( $post ) {
	wp_nonce_field( 'dns_v4_faq_short', 'dns_v4_faq_nonce' );
	?>
	<p class="description" style="margin-top:0"><?php esc_html_e( 'A one or two sentence answer, shown in the expanders on the FAQ pages. Write the full answer in the main editor below: it appears on this FAQ’s own page, where each H2 heading becomes a link in the Sections list.', 'dns-theme-v4' ); ?></p>
	<textarea name="dns_v4_faq_short" rows="3" style="width:100%" maxlength="400"><?php echo esc_textarea( get_post_meta( $post->ID, DNS_V4_FAQ_SHORT_META, true ) ); ?></textarea>
	<p><label><input type="checkbox" name="dns_v4_faq_hide_author" value="1" <?php checked( '1', get_post_meta( $post->ID, DNS_V4_FAQ_HIDE_AUTHOR_META, true ) ); ?>> <?php esc_html_e( 'Hide the author on this FAQ (for generic answers that aren’t written by your team)', 'dns-theme-v4' ); ?></label></p>
	<?php
}

add_action(
	'save_post_' . DNS_V4_FAQ_CPT,
	function ( $post_id ) {
		if ( ! isset( $_POST['dns_v4_faq_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_faq_nonce'] ), 'dns_v4_faq_short' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$short = isset( $_POST['dns_v4_faq_short'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dns_v4_faq_short'] ) ) : '';
		update_post_meta( $post_id, DNS_V4_FAQ_SHORT_META, $short );
		update_post_meta( $post_id, DNS_V4_FAQ_HIDE_AUTHOR_META, empty( $_POST['dns_v4_faq_hide_author'] ) ? '' : '1' );
	}
);

add_filter(
	'manage_' . DNS_V4_FAQ_CPT . '_posts_columns',
	function ( $cols ) {
		$out = array();
		foreach ( $cols as $key => $label ) {
			$out[ $key ] = $label;
			if ( 'title' === $key ) {
				$out['dns_v4_short'] = __( 'Quick answer', 'dns-theme-v4' );
				$out['dns_v4_long']  = __( 'Answer', 'dns-theme-v4' );
			}
		}
		return $out;
	}
);

add_action(
	'manage_' . DNS_V4_FAQ_CPT . '_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'dns_v4_short' === $col ) {
			echo esc_html( wp_trim_words( get_post_meta( $post_id, DNS_V4_FAQ_SHORT_META, true ), 18 ) );
		} elseif ( 'dns_v4_long' === $col ) {
			$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
			/* translators: %d: word count */
			echo $words ? esc_html( sprintf( __( 'Yes (%d words)', 'dns-theme-v4' ), $words ) ) : '&mdash;';
		}
	},
	10,
	2
);

// ── Helpers ───────────────────────────────────────────────────────────────────

/**
 * Is this request one of the FAQ pages?
 *
 * @return bool
 */
function dns_v4_is_faq_page() {
	return dns_v4_faq_is_landing() || is_tax( DNS_V4_FAQ_TAX ) || is_singular( DNS_V4_FAQ_CPT );
}

/**
 * Is this request the FAQ landing page (/faqs/ or the FAQs page template)?
 *
 * @return bool
 */
function dns_v4_faq_is_landing() {
	return is_post_type_archive( DNS_V4_FAQ_CPT ) || is_page_template( DNS_V4_FAQ_PAGE_TEMPLATE );
}

/**
 * The page using the FAQs template (in the current language), if any. Its
 * fields hold the landing page texts.
 *
 * @return int Page ID, 0 when there is none.
 */
function dns_v4_faq_page_id() {
	static $id = null;
	if ( null === $id ) {
		if ( is_page_template( DNS_V4_FAQ_PAGE_TEMPLATE ) ) {
			$id = (int) get_queried_object_id();
		} else {
			$pages = get_posts(
				array(
					'post_type'        => 'page',
					'post_status'      => 'publish',
					'numberposts'      => 1,
					'fields'           => 'ids',
					'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'       => DNS_V4_FAQ_PAGE_TEMPLATE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
					'suppress_filters' => false,
				)
			);
			$id    = $pages ? (int) $pages[0] : 0;
		}
	}
	return $id;
}

/**
 * A landing page text from the FAQs page fields (_dns_v4_faq_<key>), or the
 * layout's own text when the field is blank or there is no FAQs page.
 *
 * @param string $key     Field key (eyebrow, title, lines_title, cta_text…).
 * @param string $default Layout text.
 * @return string Plain text.
 */
function dns_v4_faq_copy( $key, $default ) {
	$id    = dns_v4_faq_page_id();
	$value = $id ? trim( (string) get_post_meta( $id, '_dns_v4_faq_' . $key, true ) ) : '';
	return '' !== $value ? $value : (string) $default;
}

/**
 * The landing page intro: the FAQs page content, or the layout's own text.
 *
 * @param string $default Layout text.
 * @return string HTML (escaped).
 */
function dns_v4_faq_intro( $default ) {
	$id      = dns_v4_faq_page_id();
	$content = $id ? (string) get_post_field( 'post_content', $id ) : '';
	if ( '' === trim( wp_strip_all_tags( $content ) ) ) {
		return '<p>' . esc_html( $default ) . '</p>';
	}
	return wp_kses_post( wpautop( do_shortcode( $content ) ) );
}

/**
 * Every FAQ, for the landing page: the archive's own query, or a query of its
 * own on the FAQs page template.
 *
 * @return WP_Post[]
 */
function dns_v4_faq_landing_posts() {
	global $wp_query;
	static $posts = null;
	if ( null === $posts ) {
		$posts = is_post_type_archive( DNS_V4_FAQ_CPT ) ? (array) $wp_query->posts : get_posts(
			array(
				'post_type'        => DNS_V4_FAQ_CPT,
				'post_status'      => 'publish',
				'numberposts'      => -1,
				'orderby'          => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'suppress_filters' => false,
			)
		);
	}
	return $posts;
}

/**
 * The short answer for a FAQ (falls back to the start of the long answer).
 *
 * @param int|WP_Post|null $post FAQ.
 * @return string Plain text.
 */
function dns_v4_faq_short( $post = null ) {
	$post  = get_post( $post );
	$short = trim( (string) get_post_meta( $post->ID, DNS_V4_FAQ_SHORT_META, true ) );
	if ( '' === $short ) {
		$short = wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 35 );
	}
	return $short;
}

/**
 * The long answer as HTML (empty string when there isn't one).
 *
 * @param int|WP_Post|null $post FAQ.
 * @return string
 */
function dns_v4_faq_long( $post = null ) {
	$post = get_post( $post );
	if ( '' === trim( wp_strip_all_tags( $post->post_content ) ) ) {
		return '';
	}
	return apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
}

/**
 * Show the author on this FAQ? Generic, syndicated answers usually don't;
 * an answer the dealer has personalised can show who wrote it. Turning off
 * "Show the author on blog posts" (DesignStudio v4 Options → Layouts) hides
 * it on every FAQ too.
 *
 * @param int|WP_Post|null $post FAQ.
 * @return bool
 */
function dns_v4_faq_show_author( $post = null ) {
	$post = get_post( $post );
	return $post && $post->post_author && dns_v4_opt( 'blog_author' ) && '1' !== get_post_meta( $post->ID, DNS_V4_FAQ_HIDE_AUTHOR_META, true );
}

/**
 * All FAQ categories in the order they were created (the planning-sheet
 * order). Product lines are kept while any of their topics has FAQs.
 *
 * @return WP_Term[]
 */
function dns_v4_faq_categories() {
	static $terms = null;
	if ( null === $terms ) {
		$terms = get_terms(
			array(
				'taxonomy'   => DNS_V4_FAQ_TAX,
				'hide_empty' => true,
				'orderby'    => 'term_id',
				'order'      => 'ASC',
			)
		);
		$terms = is_wp_error( $terms ) ? array() : $terms;
	}
	return $terms;
}

/**
 * The company category (the dealer's own questions), if it exists.
 *
 * @return WP_Term|null
 */
function dns_v4_faq_company() {
	return dns_v4_term( DNS_V4_FAQ_COMPANY, DNS_V4_FAQ_TAX );
}

/**
 * Is this the company category?
 *
 * @param WP_Term|object $term Category.
 * @return bool
 */
function dns_v4_faq_is_company( $term ) {
	$company = dns_v4_faq_company();
	return $company && (int) $term->term_id === (int) $company->term_id;
}

/**
 * Product lines: the top-level categories, without the company one.
 *
 * @return WP_Term[]
 */
function dns_v4_faq_lines() {
	return array_values(
		array_filter(
			dns_v4_faq_categories(),
			function ( $t ) {
				return ! $t->parent && ! dns_v4_faq_is_company( $t );
			}
		)
	);
}

/**
 * Topics (child categories) of a category.
 *
 * @param WP_Term $term Parent category.
 * @return WP_Term[]
 */
function dns_v4_faq_topics( $term ) {
	return array_values(
		array_filter(
			dns_v4_faq_categories(),
			function ( $t ) use ( $term ) {
				return (int) $t->parent === (int) $term->term_id;
			}
		)
	);
}

/**
 * The product line (top-level category) a category belongs to.
 *
 * @param WP_Term $term Category.
 * @return WP_Term
 */
function dns_v4_faq_line_of( $term ) {
	$ancestors = get_ancestors( $term->term_id, DNS_V4_FAQ_TAX, 'taxonomy' );
	if ( ! $ancestors ) {
		return $term;
	}
	$top = get_term( end( $ancestors ), DNS_V4_FAQ_TAX );
	return $top && ! is_wp_error( $top ) ? $top : $term;
}

/**
 * Icon for a product line or topic, by its default-language slug.
 *
 * @param WP_Term|object $term Category.
 * @return string
 */
function dns_v4_faq_icon( $term ) {
	$slug  = empty( $term->term_id ) ? (string) $term->slug : dns_v4_term_slug( $term );
	$icons = array(
		'hot-tubs'               => 'droplet',
		'swim-spas'              => 'waves',
		'saunas'                 => 'flame',
		'cold-plunge'            => 'snow',
		'company'                => 'users',
		'buyer'                  => 'dollar',
		'installation-delivery'  => 'truck',
		'water-care-maintenance' => 'droplet',
		'ownership'              => 'shield',
		'health-wellness-usage'  => 'leaf',
		'troubleshooting'        => 'wrench',
		'winter-seasonal'        => 'snow',
	);
	if ( isset( $icons[ $slug ] ) ) {
		return $icons[ $slug ];
	}
	// Topics of the other product lines: swim-spa-buyer, sauna-care…
	foreach ( array( 'buyer' => 'dollar', 'installation' => 'truck', 'delivery' => 'truck', 'care' => 'droplet', 'ownership' => 'shield', 'safety' => 'shield', 'use' => 'leaf' ) as $part => $icon ) {
		if ( false !== strpos( $slug, $part ) ) {
			return $icon;
		}
	}
	return 'sparkle';
}

/**
 * Short category label: drops the "Hot Tub … Questions" boilerplate.
 *
 * @param string $name Category name.
 * @return string
 */
function dns_v4_faq_short_cat( $name ) {
	$short = trim( (string) preg_replace( '/^(Hot Tub|Swim Spa|Sauna|Cold Plunge)\s+|\s+Questions$/i', '', $name ) );
	return '' !== $short ? $short : $name;
}

/**
 * FAQs matching every word of a search (question, quick answer and answer).
 *
 * @param WP_Post[] $posts FAQs.
 * @param string    $q     Search text.
 * @return WP_Post[]
 */
function dns_v4_faq_search( $posts, $q ) {
	$words = array_filter( preg_split( '/\s+/', mb_strtolower( trim( (string) $q ) ) ) );
	if ( ! $words ) {
		return $posts;
	}
	return array_values(
		array_filter(
			$posts,
			function ( $post ) use ( $words ) {
				$hay = mb_strtolower( wp_strip_all_tags( get_the_title( $post ) . ' ' . dns_v4_faq_short( $post ) . ' ' . $post->post_content ) );
				foreach ( $words as $word ) {
					if ( false === mb_strpos( $hay, $word ) ) {
						return false;
					}
				}
				return true;
			}
		)
	);
}

/**
 * The search text from the URL (?q=), so search works without JavaScript.
 *
 * @return string
 */
function dns_v4_faq_query() {
	return isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only search.
}

/**
 * Plain text for JSON the page's JavaScript renders (it escapes the text
 * itself): titles and term names come HTML-encoded from WordPress (&amp;,
 * &#8217;…), so decode them to avoid double escaping.
 *
 * @param string $text Title, term name or quick answer.
 * @return string
 */
function dns_v4_faq_text( $text ) {
	return html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' );
}

/**
 * The FAQ landing page layout: the FAQs page's own Layout field, else
 * DesignStudio v4 Options → Layouts, or ?faq_layout= in the URL to preview
 * and compare the layouts. Sites that had the removed Cards layout get
 * Concierge, which now has the product cards.
 *
 * @return string 'explorer' | 'concierge'.
 */
function dns_v4_faq_landing_layout() {
	$choices = array_keys( dns_v4_choices()['faq_landing'] );
	$preview = isset( $_GET['faq_layout'] ) ? sanitize_key( wp_unslash( $_GET['faq_layout'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only preview.
	if ( in_array( $preview, $choices, true ) ) {
		return $preview;
	}
	$page = dns_v4_faq_page_id() ? get_post_meta( dns_v4_faq_page_id(), '_dns_v4_faq_layout', true ) : '';
	if ( in_array( $page, $choices, true ) ) {
		return $page;
	}
	$saved = dns_v4_opt( 'faq_landing' );
	return in_array( $saved, $choices, true ) ? $saved : 'concierge';
}

/**
 * Hidden field that keeps a ?faq_layout= preview when a landing page search
 * form is submitted.
 */
function dns_v4_faq_layout_field() {
	if ( isset( $_GET['faq_layout'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<input type="hidden" name="faq_layout" value="' . esc_attr( dns_v4_faq_landing_layout() ) . '">';
	}
}

// Layout previews (?faq_layout=) are duplicates of /faqs/: keep them out of search results.
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( isset( $_GET['faq_layout'] ) && dns_v4_faq_is_landing() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$robots['noindex'] = true;
		}
		return $robots;
	}
);

// With a FAQs page, every "All FAQs" link (breadcrumbs, category pages, the shortcode) goes to it.
add_filter(
	'post_type_archive_link',
	function ( $link, $post_type ) {
		if ( DNS_V4_FAQ_CPT === $post_type && dns_v4_faq_page_id() ) {
			return get_permalink( dns_v4_faq_page_id() );
		}
		return $link;
	},
	10,
	2
);

// ...and /faqs/ redirects to it, keeping a search or preview. A page with the
// slug "faqs" has the same address as the archive (which WordPress serves
// first): the archive then shows the page's texts, so there is no redirect.
add_action(
	'template_redirect',
	function () {
		global $wp;
		if ( ! is_post_type_archive( DNS_V4_FAQ_CPT ) || ! dns_v4_faq_page_id() ) {
			return;
		}
		$page = get_permalink( dns_v4_faq_page_id() );
		if ( untrailingslashit( (string) wp_parse_url( $page, PHP_URL_PATH ) ) === untrailingslashit( (string) wp_parse_url( home_url( $wp->request ), PHP_URL_PATH ) ) ) {
			return;
		}
		$args = array( 'q' => rawurlencode( dns_v4_faq_query() ) );
		if ( isset( $_GET['faq_layout'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$args['faq_layout'] = dns_v4_faq_landing_layout();
		}
		wp_safe_redirect( add_query_arg( array_filter( $args ), $page ), 301 );
		exit;
	}
);

/**
 * Group FAQ posts under the given categories. A FAQ goes into the group of
 * its category or of the category's ancestor.
 *
 * @param WP_Post[]    $posts    FAQs.
 * @param WP_Term[]    $terms    Group categories, in display order.
 * @param WP_Term|null $fallback Collect FAQs that fit no group under this
 *                               category (FAQs filed on the product line
 *                               itself rather than on a topic).
 * @return array[] Each: term (object), faqs (WP_Post[]).
 */
function dns_v4_faq_group( $posts, $terms, $fallback = null ) {
	$groups = array();
	foreach ( $terms as $term ) {
		$groups[ $term->term_id ] = array(
			'term' => $term,
			'faqs' => array(),
		);
	}
	$general = array();
	foreach ( $posts as $post ) {
		$placed = false;
		foreach ( (array) get_the_terms( $post, DNS_V4_FAQ_TAX ) as $t ) {
			if ( ! $t instanceof WP_Term ) {
				continue;
			}
			foreach ( array_merge( array( $t->term_id ), get_ancestors( $t->term_id, DNS_V4_FAQ_TAX, 'taxonomy' ) ) as $id ) {
				if ( isset( $groups[ $id ] ) && ! in_array( $post, $groups[ $id ]['faqs'], true ) ) {
					$groups[ $id ]['faqs'][] = $post;
					$placed                  = true;
					break;
				}
			}
		}
		if ( ! $placed && $fallback ) {
			$general[] = $post;
		}
	}
	if ( $general ) {
		$groups[0] = array(
			'term' => (object) array(
				'term_id'     => 0,
				'slug'        => 'general',
				/* translators: %s: product line, e.g. Hot Tubs */
				'name'        => sprintf( __( 'More %s questions', 'dns-theme-v4' ), $fallback->name ),
				'description' => '',
				'count'       => count( $general ),
			),
			'faqs' => $general,
		);
	}
	return array_filter(
		$groups,
		function ( $g ) {
			return ! empty( $g['faqs'] );
		}
	);
}

/**
 * Print a list of FAQ expanders.
 *
 * @param WP_Post[] $faqs FAQs.
 * @param int[]     $hide IDs rendered hidden (not matching the ?q= search;
 *                        still in the page for the live search).
 */
function dns_v4_faq_render_items( $faqs, $hide = array() ) {
	echo '<ul class="m-0 list-none space-y-4 p-0">';
	foreach ( $faqs as $faq ) {
		$GLOBALS['post'] = $faq; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $faq );
		get_template_part( 'template-parts/faq/item', null, array( 'hide' => $hide ) );
	}
	wp_reset_postdata();
	echo '</ul>';
}

/**
 * FAQs whose answers are on the current page (for the structured data): the
 * company FAQs (or search results) on the landing page, every listed FAQ on a
 * category page, the FAQ itself on its own page.
 *
 * @return WP_Post[]
 */
function dns_v4_faq_visible_posts() {
	global $wp_query;
	$posts = array_values(
		array_filter(
			dns_v4_faq_is_landing() ? dns_v4_faq_landing_posts() : (array) $wp_query->posts,
			function ( $p ) {
				return $p instanceof WP_Post && DNS_V4_FAQ_CPT === $p->post_type;
			}
		)
	);
	if ( is_singular( DNS_V4_FAQ_CPT ) ) {
		return $posts;
	}
	$posts = dns_v4_faq_search( $posts, dns_v4_faq_query() );
	if ( dns_v4_faq_is_landing() && '' === dns_v4_faq_query() ) {
		$company = dns_v4_faq_company();
		$groups  = $company ? dns_v4_faq_group( $posts, array( $company ) ) : array();
		return $groups ? $groups[ $company->term_id ]['faqs'] : array();
	}
	return $posts;
}

// ── Assets ────────────────────────────────────────────────────────────────────

/**
 * Load the FAQ script when a FAQ view needs it (set by the shortcode too).
 */
function dns_v4_faq_enqueue_script() {
	if ( wp_script_is( 'dns-v4-faq', 'enqueued' ) ) {
		return;
	}
	$file = DNS_V4_DIR . '/assets/js/faq.js';
	wp_enqueue_script( 'dns-v4-faq', DNS_V4_URI . '/assets/js/faq.js', array(), file_exists( $file ) ? (string) filemtime( $file ) : DNS_V4_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action(
	'wp_enqueue_scripts',
	function () {
		// Single FAQs use assets/js/post-toc.js instead.
		if ( dns_v4_is_faq_page() && ! is_singular( DNS_V4_FAQ_CPT ) ) {
			dns_v4_faq_enqueue_script();
		}
	}
);

// ── Structured data ───────────────────────────────────────────────────────────

/**
 * Print FAQPage JSON-LD for a set of FAQs. The answer text is what the page
 * shows: the quick answer in the expanders, plus the full answer on a FAQ's
 * own page.
 *
 * @param WP_Post[] $faqs FAQs.
 * @param bool      $full Include the full answer.
 */
function dns_v4_faq_print_schema( $faqs, $full = false ) {
	$items = array();
	foreach ( $faqs as $faq ) {
		$long   = $full ? dns_v4_faq_long( $faq ) : '';
		$answer = array(
			'@type' => 'Answer',
			'text'  => '<p>' . esc_html( dns_v4_faq_short( $faq ) ) . '</p>' . $long,
			'url'   => get_permalink( $faq ),
		);
		if ( dns_v4_faq_show_author( $faq ) ) {
			$answer['author'] = dns_v4_author_schema( $faq->post_author );
		}
		$items[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( get_the_title( $faq ) ),
			'acceptedAnswer' => $answer,
		);
	}
	if ( ! $items ) {
		return;
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $items,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
}

add_action(
	'wp_head',
	function () {
		if ( ! dns_v4_is_faq_page() ) {
			return;
		}
		dns_v4_faq_print_schema( dns_v4_faq_visible_posts(), is_singular( DNS_V4_FAQ_CPT ) );
	},
	30
);

// ── Shortcode: [dns_v4_faqs category="slug" limit="6" title="..."] ────────────

add_shortcode(
	'dns_v4_faqs',
	function ( $atts ) {
		$atts = shortcode_atts(
			array(
				'category' => '',
				'limit'    => 8,
				'title'    => '',
			),
			$atts,
			'dns_v4_faqs'
		);
		$args = array(
			'post_type'      => DNS_V4_FAQ_CPT,
			'posts_per_page' => max( 1, (int) $atts['limit'] ),
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		);
		if ( $atts['category'] ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => DNS_V4_FAQ_TAX,
					'field'    => 'slug',
					'terms'    => array_map( 'sanitize_title', explode( ',', $atts['category'] ) ),
				),
			);
		}
		$faqs = get_posts( $args );
		if ( ! $faqs ) {
			return '';
		}
		dns_v4_faq_enqueue_script();
		ob_start();
		?>
		<div class="dns-v4-faq not-prose my-8" data-faq-root>
			<?php if ( $atts['title'] ) : ?>
				<h2 class="mb-5 font-display text-2xl text-ink sm:text-3xl"><?php echo esc_html( $atts['title'] ); ?></h2>
			<?php endif; ?>
			<?php dns_v4_faq_render_items( $faqs ); ?>
			<p class="mt-5 text-sm"><a class="font-semibold text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_FAQ_CPT ) ); ?>"><?php esc_html_e( 'See all FAQs', 'dns-theme-v4' ); ?> &rarr;</a></p>
		</div>
		<?php
		dns_v4_faq_print_schema( $faqs );
		return ob_get_clean();
	}
);

// ── Starter content ───────────────────────────────────────────────────────────

/**
 * Create the starter product lines, topics and FAQs (inc/faq-sample-data.php).
 *
 * - New sites (no FAQ yet): everything is created.
 * - Sites that got the earlier flat starter set: its 7 hot tub topics move
 *   under a new Hot Tubs product line, and the product lines and company
 *   questions that don't exist yet are added with their sample FAQs.
 * - Sites that wrote their own FAQs before the theme seeded: left alone.
 *
 * Starter FAQs are credited to the site's first administrator (so the FAQ
 * pages can show an author); earlier starter FAQs saved without an author
 * get the same.
 *
 * Runs once per step (dns_v4_faq_seeded: 1 flat set, 2 product lines,
 * 3 authors).
 *
 * @return int Number of FAQs created.
 */
function dns_v4_faq_seed() {
	$state = (int) get_option( 'dns_v4_faq_seeded' );
	if ( $state >= 3 ) {
		return 0;
	}
	update_option( 'dns_v4_faq_seeded', 3, false );

	if ( 2 === $state ) {
		dns_v4_faq_seed_authors();
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => DNS_V4_FAQ_CPT,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'orderby'        => 'menu_order',
			'order'          => 'DESC',
		)
	);
	if ( ! $state && $existing ) {
		return 0;
	}

	$data    = require DNS_V4_DIR . '/inc/faq-sample-data.php';
	$order   = $existing ? (int) $existing[0]->menu_order : 0;
	$created = 0;
	foreach ( $data as $line ) {
		list( $line_id, $line_new ) = dns_v4_faq_seed_term( $line, 0 );
		if ( ! $line_id ) {
			continue;
		}
		// An existing product line only gets its starter topics re-filed under it.
		$add = ! $state || $line_new;
		if ( $add && ! empty( $line['faqs'] ) ) {
			$created += dns_v4_faq_seed_posts( $line['faqs'], $line_id, $order );
		}
		foreach ( isset( $line['topics'] ) ? $line['topics'] : array() as $topic ) {
			$found = get_term_by( 'slug', $topic['slug'], DNS_V4_FAQ_TAX );
			if ( ! $found && ! $add ) {
				continue;
			}
			list( $topic_id, $topic_new ) = dns_v4_faq_seed_term( $topic, $line_id );
			if ( $topic_id && $topic_new ) {
				$created += dns_v4_faq_seed_posts( $topic['faqs'], $topic_id, $order );
			}
		}
	}
	if ( $state ) {
		dns_v4_faq_seed_authors();
	}
	return $created;
}
add_action( 'init', 'dns_v4_faq_seed', 30 );

/**
 * Who starter FAQs are credited to: the site's first administrator.
 *
 * @return int User ID (0 when there is none).
 */
function dns_v4_faq_seed_author() {
	$admins = get_users(
		array(
			'role'    => 'administrator',
			'number'  => 1,
			'orderby' => 'ID',
			'fields'  => 'ID',
		)
	);
	return $admins ? (int) $admins[0] : 0;
}

/**
 * Credit FAQs saved without an author (earlier starter content) to the
 * first administrator.
 */
function dns_v4_faq_seed_authors() {
	$author = dns_v4_faq_seed_author();
	if ( ! $author ) {
		return;
	}
	$ids = get_posts(
		array(
			'post_type'      => DNS_V4_FAQ_CPT,
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	// WP_Query can't filter on "no author", so check each one.
	foreach ( $ids as $id ) {
		if ( ! (int) get_post_field( 'post_author', $id ) ) {
			wp_update_post(
				array(
					'ID'          => $id,
					'post_author' => $author,
				)
			);
		}
	}
}

/**
 * Find or create a starter category. An existing top-level category is moved
 * under $parent.
 *
 * @param array $cat    name, slug, desc.
 * @param int   $parent Parent term ID (0 = top level).
 * @return array{0:int,1:bool} Term ID (0 on failure) and whether it was created.
 */
function dns_v4_faq_seed_term( $cat, $parent ) {
	$found = get_term_by( 'slug', $cat['slug'], DNS_V4_FAQ_TAX );
	if ( $found ) {
		if ( $parent && ! $found->parent ) {
			wp_update_term( $found->term_id, DNS_V4_FAQ_TAX, array( 'parent' => $parent ) );
		}
		return array( (int) $found->term_id, false );
	}
	$term = wp_insert_term(
		$cat['name'],
		DNS_V4_FAQ_TAX,
		array(
			'slug'        => $cat['slug'],
			'description' => $cat['desc'],
			'parent'      => $parent,
		)
	);
	return is_wp_error( $term ) ? array( 0, false ) : array( (int) $term['term_id'], true );
}

/**
 * Create starter FAQs in a category.
 *
 * @param array[] $faqs  Each: q (question), s (quick answer), l (answer HTML).
 * @param int     $term  Category ID.
 * @param int     $order Running menu order (updated).
 * @return int Number created.
 */
function dns_v4_faq_seed_posts( $faqs, $term, &$order ) {
	static $author = null;
	if ( null === $author ) {
		$author = dns_v4_faq_seed_author();
	}
	$created = 0;
	foreach ( $faqs as $faq ) {
		$id = wp_insert_post(
			array(
				'post_author'  => $author,
				'post_type'    => DNS_V4_FAQ_CPT,
				'post_status'  => 'publish',
				'post_title'   => $faq['q'],
				'post_content' => $faq['l'],
				'menu_order'   => ++$order,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, DNS_V4_FAQ_SHORT_META, $faq['s'] );
			wp_set_object_terms( $id, array( $term ), DNS_V4_FAQ_TAX );
			++$created;
		}
	}
	return $created;
}
