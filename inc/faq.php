<?php
/**
 * FAQs: custom post type, categories, short/long answers, front-end assets,
 * FAQPage structured data, a shortcode and starter content.
 *
 * Every FAQ has:
 *  - the Title     = the question
 *  - Short answer  = a meta box (a one or two sentence quick answer, shown first)
 *  - Long answer   = the main editor (post content), shown when a visitor taps
 *                    "Read the full answer" and on the FAQ's own page
 *
 * Front end: archive-dsn_faq.php (all FAQs grouped by category),
 * taxonomy-dsn_faq_category.php (one category), single-dsn_faq.php and the
 * [dns_v4_faqs] shortcode, all built from template-parts/faq/*.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_FAQ_CPT', 'dsn_faq' );
define( 'DNS_V4_FAQ_TAX', 'dsn_faq_category' );
define( 'DNS_V4_FAQ_SHORT_META', '_dsn_faq_short' );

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
			'supports'      => array( 'title', 'editor', 'page-attributes', 'revisions' ),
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
			'rewrite'           => array(
				'slug'       => 'faqs/category',
				'with_front' => false,
			),
		)
	);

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
	$flag = DNS_V4_VERSION . '-faq1';
	if ( get_option( 'dns_v4_faq_rewrite' ) !== $flag ) {
		flush_rewrite_rules( false );
		update_option( 'dns_v4_faq_rewrite', $flag );
	}
}
add_action( 'init', 'dns_v4_faq_register' );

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
		add_meta_box( 'dns_v4_faq_short', __( 'Short answer', 'dns-theme-v4' ), 'dns_v4_faq_render_meta_box', DNS_V4_FAQ_CPT, 'normal', 'high' );
	}
);

/**
 * Render the Short answer box.
 *
 * @param WP_Post $post Current FAQ.
 */
function dns_v4_faq_render_meta_box( $post ) {
	wp_nonce_field( 'dns_v4_faq_short', 'dns_v4_faq_nonce' );
	?>
	<p class="description" style="margin-top:0"><?php esc_html_e( 'A quick one or two sentence answer, shown first. Put the detailed answer (the "long FAQ") in the main editor below.', 'dns-theme-v4' ); ?></p>
	<textarea name="dns_v4_faq_short" rows="3" style="width:100%" maxlength="400"><?php echo esc_textarea( get_post_meta( $post->ID, DNS_V4_FAQ_SHORT_META, true ) ); ?></textarea>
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
	}
);

add_filter(
	'manage_' . DNS_V4_FAQ_CPT . '_posts_columns',
	function ( $cols ) {
		$out = array();
		foreach ( $cols as $key => $label ) {
			$out[ $key ] = $label;
			if ( 'title' === $key ) {
				$out['dns_v4_short'] = __( 'Short answer', 'dns-theme-v4' );
				$out['dns_v4_long']  = __( 'Long answer', 'dns-theme-v4' );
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
	return is_post_type_archive( DNS_V4_FAQ_CPT ) || is_tax( DNS_V4_FAQ_TAX ) || is_singular( DNS_V4_FAQ_CPT );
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
 * FAQ categories in the order they were created (the planning-sheet order).
 *
 * @return WP_Term[]
 */
function dns_v4_faq_categories() {
	$terms = get_terms(
		array(
			'taxonomy'   => DNS_V4_FAQ_TAX,
			'hide_empty' => true,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Short category label: drops the "Hot Tub … Questions" boilerplate.
 *
 * @param string $name Category name.
 * @return string
 */
function dns_v4_faq_short_cat( $name ) {
	$short = trim( (string) preg_replace( '/^Hot Tub\s+|\s+Questions$/i', '', $name ) );
	return '' !== $short ? $short : $name;
}

/**
 * Group FAQ posts by category.
 *
 * @param WP_Post[]    $posts        FAQs.
 * @param WP_Term|null $only         Limit to this category.
 * @return array[] Each: term (object), faqs (WP_Post[]).
 */
function dns_v4_faq_group( $posts, $only = null ) {
	$groups = array();
	foreach ( dns_v4_faq_categories() as $term ) {
		if ( $only && $term->term_id !== $only->term_id ) {
			continue;
		}
		$groups[ $term->term_id ] = array(
			'term' => $term,
			'faqs' => array(),
		);
	}
	$general = array();
	foreach ( $posts as $post ) {
		$terms  = get_the_terms( $post, DNS_V4_FAQ_TAX );
		$placed = false;
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				if ( isset( $groups[ $t->term_id ] ) ) {
					$groups[ $t->term_id ]['faqs'][] = $post;
					$placed                          = true;
				}
			}
		}
		if ( ! $placed && ! $only ) {
			$general[] = $post;
		}
	}
	if ( $general ) {
		$groups[0] = array(
			'term' => (object) array(
				'term_id'     => 0,
				'slug'        => 'general',
				'name'        => __( 'General Questions', 'dns-theme-v4' ),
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
 * Print a list of FAQ accordion items.
 *
 * @param WP_Post[] $faqs FAQs.
 */
function dns_v4_faq_render_items( $faqs ) {
	echo '<ul class="m-0 list-none space-y-3 p-0">';
	foreach ( $faqs as $faq ) {
		$GLOBALS['post'] = $faq; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $faq );
		get_template_part( 'template-parts/faq/item' );
	}
	wp_reset_postdata();
	echo '</ul>';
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
		if ( dns_v4_is_faq_page() ) {
			dns_v4_faq_enqueue_script();
		}
	}
);

// ── Structured data ───────────────────────────────────────────────────────────

/**
 * Print FAQPage JSON-LD for a set of FAQs.
 *
 * @param WP_Post[] $faqs FAQs.
 */
function dns_v4_faq_print_schema( $faqs ) {
	$items = array();
	foreach ( $faqs as $faq ) {
		$long    = dns_v4_faq_long( $faq );
		$items[] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( get_the_title( $faq ) ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => '' !== $long ? $long : '<p>' . esc_html( dns_v4_faq_short( $faq ) ) . '</p>',
			),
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
		global $wp_query;
		dns_v4_faq_print_schema( array_filter( $wp_query->posts, function ( $p ) {
			return DNS_V4_FAQ_CPT === $p->post_type;
		} ) );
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
			<p class="mt-5 text-sm"><a class="font-semibold text-primary hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_FAQ_CPT ) ); ?>"><?php esc_html_e( 'See all FAQs', 'dns-theme-v4' ); ?> &rarr;</a></p>
		</div>
		<?php
		dns_v4_faq_print_schema( $faqs );
		return ob_get_clean();
	}
);

// ── Starter content ───────────────────────────────────────────────────────────

/**
 * Create the starter categories and FAQs once, only when no FAQ exists yet.
 *
 * @return int Number of FAQs created.
 */
function dns_v4_faq_seed() {
	if ( get_option( 'dns_v4_faq_seeded' ) ) {
		return 0;
	}
	update_option( 'dns_v4_faq_seeded', 1, false );

	$existing = get_posts(
		array(
			'post_type'      => DNS_V4_FAQ_CPT,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( $existing ) {
		return 0;
	}

	$data    = require DNS_V4_DIR . '/inc/faq-sample-data.php';
	$created = 0;
	$order   = 0;
	foreach ( $data as $cat ) {
		$term = wp_insert_term(
			$cat['name'],
			DNS_V4_FAQ_TAX,
			array(
				'slug'        => $cat['slug'],
				'description' => $cat['desc'],
			)
		);
		if ( is_wp_error( $term ) ) {
			$found = get_term_by( 'slug', $cat['slug'], DNS_V4_FAQ_TAX );
			$tid   = $found ? (int) $found->term_id : 0;
		} else {
			$tid = (int) $term['term_id'];
		}
		foreach ( $cat['faqs'] as $faq ) {
			$id = wp_insert_post(
				array(
					'post_type'    => DNS_V4_FAQ_CPT,
					'post_status'  => 'publish',
					'post_title'   => $faq['q'],
					'post_content' => $faq['l'],
					'menu_order'   => ++$order,
				)
			);
			if ( $id && ! is_wp_error( $id ) ) {
				update_post_meta( $id, DNS_V4_FAQ_SHORT_META, $faq['s'] );
				if ( $tid ) {
					wp_set_object_terms( $id, array( $tid ), DNS_V4_FAQ_TAX );
				}
				++$created;
			}
		}
	}
	return $created;
}
add_action( 'init', 'dns_v4_faq_seed', 30 );
