<?php
/**
 * Careers: the dealer's job openings, each on its own page, with Google
 * "job posting" structured data. For businesses that hire often and want to
 * promote many openings; a business with one or two can just use the Careers
 * block of the About Us page instead.
 *
 * - Turned on, named and given its web address under DesignStudio v4
 *   Theme Settings → Content Types (off by default). Openings are kept when it's off.
 * - Post type `dns_v4_career` at /{slug}/{opening}/, the list at /{slug}/.
 * - Each opening: department, place, job type, pay, remote, how to apply
 *   (a link or an email) and a closing date. After the closing date the opening
 *   leaves the list and its page says it is closed (and asks search engines to
 *   drop it). No application form: privacy of applicants stays with the dealer's
 *   own email or hiring system.
 * - The About Us page lists the newest openings in its Careers block (inc/about.php).
 *
 * Markup: archive-dns_v4_career.php, single-dns_v4_career.php, template-parts/career/*.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_CAREER_CPT', 'dns_v4_career' );

// ── Settings ──────────────────────────────────────────────────────────────────

/**
 * Are Careers turned on?
 *
 * @return bool
 */
function dns_v4_careers_enabled() {
	return (bool) dns_v4_opt( 'careers_enabled' );
}

/**
 * The Careers name as shown on the site.
 *
 * @param string $which 'name' (e.g. Careers) or 'singular' (e.g. Job opening).
 * @return string
 */
function dns_v4_careers_label( $which = 'name' ) {
	$value = trim( (string) dns_v4_opt( 'singular' === $which ? 'careers_singular' : 'careers_name' ) );
	if ( '' !== $value ) {
		return $value;
	}
	return 'singular' === $which ? __( 'Job opening', 'dns-theme-v4' ) : __( 'Careers', 'dns-theme-v4' );
}

/**
 * The Careers web address (e.g. careers, jobs, join-us).
 *
 * @return string
 */
function dns_v4_careers_slug() {
	$slug = trim( sanitize_title( (string) dns_v4_opt( 'careers_slug' ) ), '-' );
	return '' !== $slug ? $slug : 'careers';
}

/**
 * Job types a dealer can pick, with Google's matching employment type.
 *
 * @return array[] key => array( label, schema ).
 */
function dns_v4_career_types() {
	return array(
		'full'      => array( __( 'Full-time', 'dns-theme-v4' ), 'FULL_TIME' ),
		'part'      => array( __( 'Part-time', 'dns-theme-v4' ), 'PART_TIME' ),
		'seasonal'  => array( __( 'Seasonal', 'dns-theme-v4' ), 'TEMPORARY' ),
		'contract'  => array( __( 'Contract', 'dns-theme-v4' ), 'CONTRACTOR' ),
		'internship' => array( __( 'Internship', 'dns-theme-v4' ), 'INTERN' ),
	);
}

// ── Post type ─────────────────────────────────────────────────────────────────

add_action(
	'init',
	function () {
		$slug = dns_v4_careers_slug();
		// Rewrite rules follow the switch and the web address, so neither needs "Save permalinks".
		$flag = DNS_V4_VERSION . '-car1-' . ( dns_v4_careers_enabled() ? $slug : 'off' );
		if ( dns_v4_careers_enabled() ) {
			$name     = dns_v4_careers_label();
			$singular = dns_v4_careers_label( 'singular' );
			register_post_type(
				DNS_V4_CAREER_CPT,
				array(
					'labels'        => array(
						'name'               => $name,
						'singular_name'      => $singular,
						'menu_name'          => $name,
						/* translators: %s: name for one job opening, e.g. Job opening */
						'add_new_item'       => sprintf( __( 'Add New %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: name for one job opening, e.g. Job opening */
						'edit_item'          => sprintf( __( 'Edit %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: name for one job opening, e.g. Job opening */
						'view_item'          => sprintf( __( 'View %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: Careers name */
						'all_items'          => sprintf( __( 'All %s', 'dns-theme-v4' ), $name ),
						'not_found'          => __( 'Nothing here yet.', 'dns-theme-v4' ),
						'featured_image'     => __( 'Photo', 'dns-theme-v4' ),
						'set_featured_image' => __( 'Set photo', 'dns-theme-v4' ),
					),
					'public'        => true,
					'show_in_rest'  => true,
					'has_archive'   => $slug,
					'rewrite'       => array(
						'slug'       => $slug,
						'with_front' => false,
					),
					'menu_icon'     => 'dashicons-groups',
					'menu_position' => 24,
					'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				)
			);
		}
		if ( get_option( 'dns_v4_careers_rewrite' ) !== $flag ) {
			add_action(
				'wp_loaded',
				function () use ( $flag ) {
					flush_rewrite_rules( false );
					update_option( 'dns_v4_careers_rewrite', $flag );
				}
			);
		}
	}
);

// The list shows every open job on one page, newest first.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( DNS_V4_CAREER_CPT ) ) {
			$query->set( 'posts_per_page', 50 );
			$query->set( 'meta_query', dns_v4_career_open_clause() ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		}
	}
);

// ── Data ──────────────────────────────────────────────────────────────────────

/**
 * Meta query that keeps only openings without a closing date or whose date has not passed.
 *
 * @return array
 */
function dns_v4_career_open_clause() {
	return array(
		'relation' => 'OR',
		array(
			'key'     => '_dns_v4_career_closes',
			'compare' => 'NOT EXISTS',
		),
		array(
			'key'     => '_dns_v4_career_closes',
			'value'   => '',
			'compare' => '=',
		),
		array(
			'key'     => '_dns_v4_career_closes',
			'value'   => wp_date( 'Y-m-d' ),
			'compare' => '>=',
			'type'    => 'DATE',
		),
	);
}

/**
 * Everything the templates need about a job opening.
 *
 * @param int|WP_Post $post Opening.
 * @return array Empty when it doesn't exist.
 */
function dns_v4_career( $post ) {
	static $cache = array();
	$post = get_post( $post );
	if ( ! $post || DNS_V4_CAREER_CPT !== $post->post_type ) {
		return array();
	}
	$id = (int) $post->ID;
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}
	$meta   = function ( $key ) use ( $id ) {
		return trim( (string) get_post_meta( $id, '_dns_v4_career_' . $key, true ) );
	};
	$types  = dns_v4_career_types();
	$type   = $meta( 'type' );
	$closes = $meta( 'closes' );
	$email  = sanitize_email( $meta( 'email' ) );
	$email  = '' !== $email ? $email : sanitize_email( (string) dns_v4_opt( 'careers_email' ) );
	$url    = esc_url_raw( $meta( 'url' ) );
	$text   = trim( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
	$apply  = $url;
	if ( '' === $apply && '' !== $email ) {
		/* translators: %s: job title */
		$apply = 'mailto:' . $email . '?subject=' . rawurlencode( sprintf( __( 'Application: %s', 'dns-theme-v4' ), get_the_title( $id ) ) );
	}

	$cache[ $id ] = array(
		'id'          => $id,
		'url'         => get_permalink( $id ),
		'title'       => get_the_title( $id ),
		'department'  => $meta( 'department' ),
		'place'       => $meta( 'place' ),
		'remote'      => '1' === $meta( 'remote' ),
		'type'        => isset( $types[ $type ] ) ? $type : '',
		'type_label'  => isset( $types[ $type ] ) ? $types[ $type ][0] : '',
		'type_schema' => isset( $types[ $type ] ) ? $types[ $type ][1] : '',
		'pay'         => $meta( 'pay' ),
		'closes'      => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $closes ) ? $closes : '',
		'closed'      => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $closes ) && $closes < wp_date( 'Y-m-d' ),
		'apply'       => $apply,
		'apply_label' => '' !== $url ? __( 'Apply now', 'dns-theme-v4' ) : __( 'Apply by email', 'dns-theme-v4' ),
		'thumb'       => has_post_thumbnail( $id ) ? (int) get_post_thumbnail_id( $id ) : 0,
		'summary'     => has_excerpt( $id ) ? wp_strip_all_tags( get_the_excerpt( $id ) ) : wp_trim_words( '' !== $text ? $text : get_the_title( $id ), 26, '…' ),
	);
	return $cache[ $id ];
}

/**
 * Open job openings, newest first.
 *
 * @param int $count How many.
 * @return array[] dns_v4_career() data.
 */
function dns_v4_career_list( $count = 6 ) {
	if ( ! dns_v4_careers_enabled() ) {
		return array();
	}
	$ids = get_posts(
		array(
			'post_type'        => DNS_V4_CAREER_CPT,
			'post_status'      => 'publish',
			'numberposts'      => max( 1, (int) $count ),
			'fields'           => 'ids',
			'suppress_filters' => false,
			'meta_query'       => dns_v4_career_open_clause(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		)
	);
	return array_values( array_filter( array_map( 'dns_v4_career', $ids ) ) );
}

/**
 * How many openings are open right now.
 *
 * @return int
 */
function dns_v4_career_count() {
	if ( ! dns_v4_careers_enabled() ) {
		return 0;
	}
	$q = new WP_Query(
		array(
			'post_type'              => DNS_V4_CAREER_CPT,
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => false,
			'update_post_term_cache' => false,
			'update_post_meta_cache' => false,
			'meta_query'             => dns_v4_career_open_clause(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		)
	);
	return (int) $q->found_posts;
}

// ── Admin: the opening's details ──────────────────────────────────────────────

add_action(
	'add_meta_boxes_' . DNS_V4_CAREER_CPT,
	function () {
		add_meta_box(
			'dns_v4_career_box',
			__( 'Opening details', 'dns-theme-v4' ),
			'dns_v4_career_meta_box',
			DNS_V4_CAREER_CPT,
			'normal',
			'high'
		);
	}
);

/**
 * The "Opening details" box.
 *
 * @param WP_Post $post Opening.
 */
function dns_v4_career_meta_box( $post ) {
	wp_nonce_field( 'dns_v4_career', 'dns_v4_career_nonce' );
	$get = function ( $key ) use ( $post ) {
		return (string) get_post_meta( $post->ID, '_dns_v4_career_' . $key, true );
	};
	$row = function ( $key, $label, $hint, $type = 'text' ) use ( $get ) {
		echo '<p><label><strong>' . esc_html( $label ) . '</strong><br><input type="' . esc_attr( $type ) . '" class="widefat" name="dns_v4_career[' . esc_attr( $key ) . ']" value="' . esc_attr( $get( $key ) ) . '" placeholder="' . esc_attr( $hint ) . '"></label></p>';
	};
	$row( 'department', __( 'Team or department', 'dns-theme-v4' ), __( 'e.g. Sales, Service, Delivery', 'dns-theme-v4' ) );
	$row( 'place', __( 'Where', 'dns-theme-v4' ), __( 'e.g. Eden Prairie, MN', 'dns-theme-v4' ) );
	echo '<p><label><input type="hidden" name="dns_v4_career[remote]" value="0"><input type="checkbox" name="dns_v4_career[remote]" value="1"' . checked( $get( 'remote' ), '1', false ) . '> ' . esc_html__( 'Can be done from home', 'dns-theme-v4' ) . '</label></p>';
	echo '<p><label><strong>' . esc_html__( 'Job type', 'dns-theme-v4' ) . '</strong><br><select name="dns_v4_career[type]"><option value="">—</option>';
	foreach ( dns_v4_career_types() as $key => $t ) {
		echo '<option value="' . esc_attr( $key ) . '"' . selected( $get( 'type' ), $key, false ) . '>' . esc_html( $t[0] ) . '</option>';
	}
	echo '</select></label></p>';
	$row( 'pay', __( 'Pay (optional)', 'dns-theme-v4' ), __( 'e.g. $22–$28 an hour plus commission', 'dns-theme-v4' ) );
	$row( 'url', __( 'Where to apply: a link (optional)', 'dns-theme-v4' ), __( 'https://…', 'dns-theme-v4' ), 'url' );
	$row( 'email', __( 'Or an email to send applications to (blank = the email under Careers → Settings)', 'dns-theme-v4' ), __( 'jobs@example.com', 'dns-theme-v4' ), 'email' );
	$row( 'closes', __( 'Last day to apply (optional: the opening leaves the list after this day)', 'dns-theme-v4' ), '', 'date' );
	echo '<p class="description">' . esc_html__( 'The page text above is the job description. Use “Excerpt” for the short line shown on the list, and “Photo” for a picture.', 'dns-theme-v4' ) . '</p>';
}

add_action(
	'save_post_' . DNS_V4_CAREER_CPT,
	function ( $post_id ) {
		if ( ! isset( $_POST['dns_v4_career_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['dns_v4_career_nonce'] ) ), 'dns_v4_career' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in    = isset( $_POST['dns_v4_career'] ) && is_array( $_POST['dns_v4_career'] ) ? wp_unslash( $_POST['dns_v4_career'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned per field below.
		$types = dns_v4_career_types();
		$clean = array(
			'department' => sanitize_text_field( isset( $in['department'] ) ? $in['department'] : '' ),
			'place'      => sanitize_text_field( isset( $in['place'] ) ? $in['place'] : '' ),
			'remote'     => ! empty( $in['remote'] ) ? '1' : '',
			'type'       => isset( $in['type'], $types[ $in['type'] ] ) ? (string) $in['type'] : '',
			'pay'        => sanitize_text_field( isset( $in['pay'] ) ? $in['pay'] : '' ),
			'url'        => esc_url_raw( trim( isset( $in['url'] ) ? (string) $in['url'] : '' ) ),
			'email'      => sanitize_email( isset( $in['email'] ) ? $in['email'] : '' ),
			'closes'     => isset( $in['closes'] ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $in['closes'] ) ? (string) $in['closes'] : '',
		);
		foreach ( $clean as $key => $value ) {
			if ( '' === $value ) {
				delete_post_meta( $post_id, '_dns_v4_career_' . $key );
			} else {
				update_post_meta( $post_id, '_dns_v4_career_' . $key, $value );
			}
		}
	}
);

// ── Search engines: JobPosting data, and closed openings are dropped ──────────

add_action(
	'wp_head',
	function () {
		if ( ! is_singular( DNS_V4_CAREER_CPT ) ) {
			return;
		}
		$job = dns_v4_career( get_queried_object_id() );
		if ( ! $job || $job['closed'] ) {
			return;
		}
		$post = get_post( $job['id'] );
		$data = array(
			'@context'           => 'https://schema.org',
			'@type'              => 'JobPosting',
			'title'              => $job['title'],
			'description'        => wp_kses_post( wpautop( $post->post_content ) ),
			'datePosted'         => get_the_date( 'Y-m-d', $post ),
			'hiringOrganization' => array(
				'@type'  => 'Organization',
				'name'   => get_bloginfo( 'name' ),
				'sameAs' => home_url( '/' ),
			),
		);
		if ( '' !== $job['closes'] ) {
			$data['validThrough'] = $job['closes'];
		}
		if ( '' !== $job['type_schema'] ) {
			$data['employmentType'] = $job['type_schema'];
		}
		if ( $job['remote'] ) {
			$data['jobLocationType'] = 'TELECOMMUTE';
		}
		if ( '' !== $job['place'] ) {
			$data['jobLocation'] = array(
				'@type'   => 'Place',
				'address' => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => $job['place'],
				),
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
	},
	20
);

add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_singular( DNS_V4_CAREER_CPT ) ) {
			$job = dns_v4_career( get_queried_object_id() );
			if ( $job && $job['closed'] ) {
				$robots['noindex'] = true;
			}
		}
		return $robots;
	}
);
