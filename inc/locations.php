<?php
/**
 * Locations: the dealer's showrooms and the towns each one serves, as
 * three kinds of landing page built for local search.
 *
 * - Locations page  /{slug}/                 every showroom + every town served.
 * - Showroom page   /{slug}/{showroom}/      address, hours, map, photos, its towns.
 * - Town page       /{slug}/{showroom}/{town}/  "near {town}": the nearest showroom,
 *   directions from the town, local customer stories, unique local text.
 *
 * One hierarchical post type: a top-level location is a showroom, a location
 * with a showroom as its parent is a town that showroom serves. Showrooms
 * also feed the footer, the homepage "Visit us" section and the contact page
 * (dns_v4_locations()). Name, web address and intro live under DesignStudio
 * v4 Options → Content. Showrooms saved in the old Contact → Showrooms list
 * are copied into Location posts once.
 * Markup: archive-dns_v4_location.php, single-dns_v4_location.php,
 * template-parts/location/*.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_LOCATION_CPT', 'dns_v4_location' );

// ── Settings ──────────────────────────────────────────────────────────────────

/**
 * The Locations name as shown on the site.
 *
 * @param string $which 'name' (e.g. Locations, Showrooms) or 'singular' (e.g. Location).
 * @return string
 */
function dns_v4_locations_label( $which = 'name' ) {
	$value = trim( (string) dns_v4_opt( 'singular' === $which ? 'locations_singular' : 'locations_name' ) );
	if ( '' !== $value ) {
		return $value;
	}
	return 'singular' === $which ? __( 'Location', 'dns-theme-v4' ) : __( 'Locations', 'dns-theme-v4' );
}

/**
 * The Locations web address (e.g. locations, showrooms, visit).
 *
 * @return string
 */
function dns_v4_locations_slug() {
	$slug = trim( sanitize_title( (string) dns_v4_opt( 'locations_slug' ) ), '-' );
	return '' !== $slug ? $slug : 'locations';
}

// ── Post type ─────────────────────────────────────────────────────────────────

add_action(
	'init',
	function () {
		$slug     = dns_v4_locations_slug();
		$name     = dns_v4_locations_label();
		$singular = dns_v4_locations_label( 'singular' );
		register_post_type(
			DNS_V4_LOCATION_CPT,
			array(
				'labels'        => array(
					'name'               => $name,
					'singular_name'      => $singular,
					'menu_name'          => $name,
					/* translators: %s: name for one location, e.g. Location */
					'add_new_item'       => sprintf( __( 'Add New %s', 'dns-theme-v4' ), $singular ),
					/* translators: %s: name for one location, e.g. Location */
					'edit_item'          => sprintf( __( 'Edit %s', 'dns-theme-v4' ), $singular ),
					/* translators: %s: name for one location, e.g. Location */
					'view_item'          => sprintf( __( 'View %s', 'dns-theme-v4' ), $singular ),
					/* translators: %s: locations name, e.g. Locations */
					'all_items'          => sprintf( __( 'All %s', 'dns-theme-v4' ), $name ),
					'parent_item_colon'  => __( 'Showroom:', 'dns-theme-v4' ),
					'not_found'          => __( 'Nothing here yet.', 'dns-theme-v4' ),
					'featured_image'     => __( 'Main photo', 'dns-theme-v4' ),
					'set_featured_image' => __( 'Set main photo', 'dns-theme-v4' ),
				),
				'public'        => true,
				'hierarchical'  => true,
				'show_in_rest'  => true,
				'has_archive'   => $slug,
				'rewrite'       => array(
					'slug'       => $slug,
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-location',
				'menu_position' => 21,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			)
		);
		// Rewrite rules follow the web address, so it never needs "Save permalinks".
		$flag = DNS_V4_VERSION . '-loc1-' . $slug;
		if ( get_option( 'dns_v4_locations_rewrite' ) !== $flag ) {
			flush_rewrite_rules( false );
			update_option( 'dns_v4_locations_rewrite', $flag );
		}
	}
);

// The Locations page lists showrooms (towns are listed under them), all on one page.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( DNS_V4_LOCATION_CPT ) ) {
			$query->set( 'post_parent', 0 );
			$query->set( 'posts_per_page', 50 );
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		}
	}
);

// ── Data ──────────────────────────────────────────────────────────────────────

/**
 * Is this one of the Locations pages?
 *
 * @return bool
 */
function dns_v4_is_location_page() {
	return is_singular( DNS_V4_LOCATION_CPT ) || is_post_type_archive( DNS_V4_LOCATION_CPT );
}

/**
 * A location's fields. Showrooms carry the address; towns carry their state,
 * drive time and ZIP codes, and borrow the rest from their showroom.
 *
 * @param WP_Post|int $post Location.
 * @return array|null
 */
function dns_v4_location( $post ) {
	static $cache = array();
	$post = get_post( $post );
	if ( ! $post || DNS_V4_LOCATION_CPT !== $post->post_type ) {
		return null;
	}
	if ( isset( $cache[ $post->ID ] ) ) {
		return $cache[ $post->ID ];
	}
	$meta = function ( $key ) use ( $post ) {
		return trim( (string) get_post_meta( $post->ID, '_dns_v4_loc_' . $key, true ) );
	};
	$parent  = $post->post_parent ? dns_v4_location( $post->post_parent ) : null;
	$gallery = array_values( array_filter( array_map( 'absint', explode( ',', $meta( 'gallery' ) ) ) ) );
	$street  = $meta( 'street' );
	$city    = $meta( 'city' );
	$state   = $meta( 'state' );
	$zip     = $meta( 'zip' );
	$line2   = trim( ( $city ? $city . ', ' : '' ) . trim( $state . ' ' . $zip ), ', ' );
	$address = trim( $street . ', ' . $line2, ', ' );
	$map     = $meta( 'map_url' );
	$hours   = $meta( 'hours' );

	$loc = array(
		'id'      => $post->ID,
		'url'     => get_permalink( $post ),
		'name'    => get_the_title( $post ),
		'is_town' => (bool) $parent,
		'parent'  => $parent,
		'excerpt' => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
		'thumb'   => (int) get_post_thumbnail_id( $post ),
		'gallery' => $gallery,
		// Showroom fields.
		'street'  => $street,
		'city'    => $city,
		'state'   => $state,
		'zip'     => $zip,
		'line1'   => $street,
		'line2'   => $line2,
		'address' => $address,
		'phone'   => $meta( 'phone' ),
		'email'   => $meta( 'email' ),
		'hours'   => array_values( array_filter( array_map( 'trim', explode( "\n", $hours ? $hours : (string) dns_v4_opt( 'hours' ) ) ) ) ),
		'lat'     => is_numeric( $meta( 'lat' ) ) ? (float) $meta( 'lat' ) : null,
		'lng'     => is_numeric( $meta( 'lng' ) ) ? (float) $meta( 'lng' ) : null,
		'map'     => $map && false !== stripos( $map, 'map' ) ? $map : ( $address ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address ) : '' ),
		// Town fields.
		'drive'   => $meta( 'drive' ),
		'zips'    => $meta( 'zips' ),
		'heading' => $meta( 'heading' ),
	);
	if ( $parent ) {
		// A town is "Town, ST"; its state defaults to its showroom's.
		$loc['state'] = $state ? $state : $parent['state'];
		$loc['place'] = trim( $loc['name'] . ( $loc['state'] ? ', ' . $loc['state'] : '' ) );
		$loc['hours'] = $parent['hours'];
		$loc['phone'] = $parent['phone'];
		// Turn-by-turn from the town to the showroom.
		$loc['map'] = $parent['address'] ? 'https://www.google.com/maps/dir/?api=1&origin=' . rawurlencode( $loc['place'] ) . '&destination=' . rawurlencode( $parent['address'] ) : $parent['map'];
		if ( '' === $loc['heading'] ) {
			/* translators: %s: town, e.g. Eden Prairie, MN */
			$loc['heading'] = sprintf( __( 'Your local hot tub showroom near %s', 'dns-theme-v4' ), $loc['place'] );
		}
	} else {
		$loc['place'] = trim( $city . ( $state ? ', ' . $state : '' ), ', ' );
	}
	$cache[ $post->ID ] = $loc;
	return $loc;
}

/**
 * Published showrooms (top-level locations), in menu order.
 *
 * @return array[] dns_v4_location() data.
 */
function dns_v4_showrooms() {
	static $cache = array();
	$key = dns_v4_lang_key( 'showrooms' );
	if ( ! isset( $cache[ $key ] ) ) {
		$ids           = get_posts(
			array(
				'post_type'        => DNS_V4_LOCATION_CPT,
				'post_status'      => 'publish',
				'post_parent'      => 0,
				'numberposts'      => 50,
				'orderby'          => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
				'fields'           => 'ids',
				'suppress_filters' => false,
			)
		);
		$cache[ $key ] = array_values( array_filter( array_map( 'dns_v4_location', $ids ) ) );
	}
	return $cache[ $key ];
}

/**
 * Towns a showroom serves, alphabetically.
 *
 * @param int $showroom_id Showroom ID.
 * @param int $exclude     Town to leave out.
 * @return array[]
 */
function dns_v4_location_towns( $showroom_id, $exclude = 0 ) {
	$ids = get_posts(
		array(
			'post_type'        => DNS_V4_LOCATION_CPT,
			'post_status'      => 'publish',
			'post_parent'      => (int) $showroom_id,
			'numberposts'      => 200,
			'orderby'          => 'title',
			'order'            => 'ASC',
			'exclude'          => $exclude ? array( (int) $exclude ) : array(),
			'fields'           => 'ids',
			'suppress_filters' => false,
		)
	);
	return array_values( array_filter( array_map( 'dns_v4_location', $ids ) ) );
}

/**
 * Map embed for an address (no API key; loaded lazily, only on the page).
 *
 * @param array $loc Showroom.
 * @return string URL ('' without an address).
 */
function dns_v4_location_map_embed( $loc ) {
	if ( null !== $loc['lat'] && null !== $loc['lng'] ) {
		$q = $loc['lat'] . ',' . $loc['lng'];
	} else {
		$q = $loc['address'];
	}
	return '' !== (string) $q ? 'https://maps.google.com/maps?q=' . rawurlencode( $q ) . '&z=14&output=embed' : '';
}

/**
 * Portfolio stories from a town (when the Portfolio is on and has that town).
 *
 * @param string $town  Town name.
 * @param int    $count How many.
 * @return array[] dns_v4_story() data.
 */
function dns_v4_location_stories( $town, $count = 3 ) {
	if ( ! function_exists( 'dns_v4_portfolio_enabled' ) || ! dns_v4_portfolio_enabled() || ! taxonomy_exists( DNS_V4_PORTFOLIO_TAX ) ) {
		return array();
	}
	$term = get_term_by( 'slug', sanitize_title( $town ), DNS_V4_PORTFOLIO_TAX );
	if ( ! $term ) {
		$term = get_term_by( 'name', $town, DNS_V4_PORTFOLIO_TAX );
	}
	if ( ! $term ) {
		return array();
	}
	$ids = get_posts(
		array(
			'post_type'   => DNS_V4_PORTFOLIO_CPT,
			'post_status' => 'publish',
			'numberposts' => $count,
			'fields'      => 'ids',
			'tax_query'   => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => DNS_V4_PORTFOLIO_TAX,
					'terms'    => (int) $term->term_id,
				),
			),
		)
	);
	return array_values( array_filter( array_map( 'dns_v4_story', $ids ) ) );
}

// ── Admin: location details ───────────────────────────────────────────────────

add_action(
	'add_meta_boxes_' . DNS_V4_LOCATION_CPT,
	function () {
		add_meta_box( 'dns-v4-location', __( 'Location details', 'dns-theme-v4' ), 'dns_v4_location_meta_box', DNS_V4_LOCATION_CPT, 'normal', 'high' );
	}
);

/**
 * Location details: showroom fields, or town fields once a showroom is
 * picked under Page Attributes → Showroom (assets/js/admin.js switches them).
 *
 * @param WP_Post $post Location.
 */
function dns_v4_location_meta_box( $post ) {
	wp_nonce_field( 'dns_v4_location', 'dns_v4_location_nonce' );
	$v       = function ( $key ) use ( $post ) {
		return (string) get_post_meta( $post->ID, '_dns_v4_loc_' . $key, true );
	};
	$is_town = (bool) $post->post_parent;
	// $meta: the stored field when the input has its own name (town_state → state).
	$field   = function ( $key, $label, $type = 'text', $help = '', $meta = '' ) use ( $v ) {
		$value = $v( $meta ? $meta : $key );
		echo '<p><label for="dns-v4-loc-' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
		if ( 'textarea' === $type ) {
			echo '<textarea class="widefat" rows="4" id="dns-v4-loc-' . esc_attr( $key ) . '" name="dns_v4_loc[' . esc_attr( $key ) . ']">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input class="widefat" type="' . esc_attr( $type ) . '" id="dns-v4-loc-' . esc_attr( $key ) . '" name="dns_v4_loc[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '">';
		}
		if ( $help ) {
			echo '<span class="description">' . esc_html( $help ) . '</span>';
		}
		echo '</p>';
	};
	?>
	<p class="description"><?php esc_html_e( 'A location without a showroom picked under Page Attributes → Showroom is a showroom. Pick a showroom there to make this a town that showroom serves; it gets its own “near {town}” page.', 'dns-theme-v4' ); ?></p>

	<div data-loc-fields="showroom" <?php echo $is_town ? 'hidden' : ''; ?>>
		<h3><?php esc_html_e( 'Showroom', 'dns-theme-v4' ); ?></h3>
		<?php
		$field( 'street', __( 'Street address', 'dns-theme-v4' ) );
		$field( 'city', __( 'City', 'dns-theme-v4' ) );
		$field( 'state', __( 'State', 'dns-theme-v4' ) );
		$field( 'zip', __( 'ZIP', 'dns-theme-v4' ) );
		$field( 'phone', __( 'Phone', 'dns-theme-v4' ), 'text', __( 'Blank = the main phone number.', 'dns-theme-v4' ) );
		$field( 'email', __( 'Email', 'dns-theme-v4' ), 'email' );
		$field( 'hours', __( 'Hours', 'dns-theme-v4' ), 'textarea', __( 'One line per day or range, e.g. Mon–Fri 10am – 7pm. Blank = the main showroom hours.', 'dns-theme-v4' ) );
		$field( 'map_url', __( 'Directions link', 'dns-theme-v4' ), 'url', __( 'Your Google Business link. Blank = a Google Maps search for the address.', 'dns-theme-v4' ) );
		$field( 'lat', __( 'Latitude', 'dns-theme-v4' ), 'text', __( 'Optional, e.g. 44.8547 — pins the map exactly and tells search engines where you are.', 'dns-theme-v4' ) );
		$field( 'lng', __( 'Longitude', 'dns-theme-v4' ), 'text', __( 'Optional, e.g. -93.4708', 'dns-theme-v4' ) );
		?>
		<p><strong><?php esc_html_e( 'Showroom photos', 'dns-theme-v4' ); ?></strong><br>
			<?php dns_v4_menu_picker( 'dns_v4_loc[gallery]', array_values( array_filter( array_map( 'absint', explode( ',', $v( 'gallery' ) ) ) ) ), 'image', true ); ?>
		</p>
	</div>

	<div data-loc-fields="town" <?php echo $is_town ? '' : 'hidden'; ?>>
		<h3><?php esc_html_e( 'Town', 'dns-theme-v4' ); ?></h3>
		<?php
		$field( 'town_state', __( 'State', 'dns-theme-v4' ), 'text', __( 'Blank = the showroom’s state.', 'dns-theme-v4' ), 'state' );
		$field( 'drive', __( 'Drive time to the showroom', 'dns-theme-v4' ), 'text', __( 'e.g. About 20 minutes down Highway 169', 'dns-theme-v4' ) );
		$field( 'zips', __( 'ZIP codes', 'dns-theme-v4' ), 'text', __( 'Optional, e.g. 55344, 55346, 55347', 'dns-theme-v4' ) );
		$field( 'heading', __( 'Page heading', 'dns-theme-v4' ), 'text', __( 'Blank = “Your local hot tub showroom near {town}”.', 'dns-theme-v4' ) );
		?>
		<p class="description"><?php esc_html_e( 'Write the main text yourself: what customers in this town ask about, local landmarks, delivery and service visits there. Unique local text is what gets a town page found and quoted by search engines and AI assistants.', 'dns-theme-v4' ); ?></p>
	</div>
	<?php
}

/**
 * Save location details.
 *
 * @param int $post_id Post ID.
 */
function dns_v4_location_save( $post_id ) {
	if ( ! isset( $_POST['dns_v4_location_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['dns_v4_location_nonce'] ) ), 'dns_v4_location' ) ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['dns_v4_loc'] ) ? (array) wp_unslash( $_POST['dns_v4_loc'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
	// Showrooms and towns each have a State box; the one that applies wins.
	$is_town = (bool) wp_get_post_parent_id( $post_id );
	$fields  = array(
		'street'  => 'text',
		'city'    => 'text',
		'zip'     => 'text',
		'phone'   => 'text',
		'email'   => 'email',
		'hours'   => 'textarea',
		'map_url' => 'url',
		'lat'     => 'number',
		'lng'     => 'number',
		'gallery' => 'ids',
		'drive'   => 'text',
		'zips'    => 'text',
		'heading' => 'text',
	);
	foreach ( $fields as $key => $type ) {
		$raw = isset( $in[ $key ] ) ? (string) $in[ $key ] : '';
		switch ( $type ) {
			case 'email':
				$val = sanitize_email( $raw );
				break;
			case 'textarea':
				$val = sanitize_textarea_field( $raw );
				break;
			case 'url':
				$val = esc_url_raw( $raw );
				break;
			case 'number':
				$val = is_numeric( trim( $raw ) ) ? (string) (float) trim( $raw ) : '';
				break;
			case 'ids':
				$val = implode( ',', array_filter( array_map( 'absint', explode( ',', $raw ) ) ) );
				break;
			default:
				$val = mb_substr( sanitize_text_field( $raw ), 0, 200 );
		}
		if ( '' === $val ) {
			delete_post_meta( $post_id, '_dns_v4_loc_' . $key );
		} else {
			update_post_meta( $post_id, '_dns_v4_loc_' . $key, $val );
		}
	}
	$key   = $is_town ? 'town_state' : 'state';
	$state = isset( $in[ $key ] ) ? sanitize_text_field( (string) $in[ $key ] ) : '';
	if ( '' === $state ) {
		delete_post_meta( $post_id, '_dns_v4_loc_state' );
	} else {
		update_post_meta( $post_id, '_dns_v4_loc_state', mb_substr( $state, 0, 60 ) );
	}
}
add_action( 'save_post_' . DNS_V4_LOCATION_CPT, 'dns_v4_location_save' );

// Two levels only: a town picked under another town moves up to that town's showroom.
add_filter(
	'wp_insert_post_data',
	function ( $data ) {
		if ( DNS_V4_LOCATION_CPT === $data['post_type'] && ! empty( $data['post_parent'] ) ) {
			$grand = wp_get_post_parent_id( (int) $data['post_parent'] );
			if ( $grand ) {
				$data['post_parent'] = $grand;
			}
		}
		return $data;
	}
);

// Only showrooms in the Page Attributes → Showroom dropdown.
add_filter(
	'page_attributes_dropdown_pages_args',
	function ( $args, $post ) {
		if ( $post && DNS_V4_LOCATION_CPT === $post->post_type ) {
			$args['depth']            = 1;
			$args['show_option_none'] = __( '(none — this is a showroom)', 'dns-theme-v4' );
		}
		return $args;
	},
	10,
	2
);

// Admin list: what each location is.
add_filter(
	'manage_' . DNS_V4_LOCATION_CPT . '_posts_columns',
	function ( $cols ) {
		$out = array();
		foreach ( $cols as $key => $label ) {
			$out[ $key ] = $label;
			if ( 'title' === $key ) {
				$out['dns_v4_loc'] = __( 'Type', 'dns-theme-v4' );
			}
		}
		return $out;
	}
);
add_action(
	'manage_' . DNS_V4_LOCATION_CPT . '_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'dns_v4_loc' !== $col ) {
			return;
		}
		$parent = wp_get_post_parent_id( $post_id );
		/* translators: %s: showroom name */
		echo esc_html( $parent ? sprintf( __( 'Town served by %s', 'dns-theme-v4' ), get_the_title( $parent ) ) : __( 'Showroom', 'dns-theme-v4' ) );
	},
	10,
	2
);

add_action(
	'admin_enqueue_scripts',
	function () {
		$screen = get_current_screen();
		if ( $screen && DNS_V4_LOCATION_CPT === $screen->post_type && 'post' === $screen->base ) {
			wp_enqueue_media();
			wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
			wp_add_inline_style( 'wp-admin', '.dns-v4-media{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:4px}.dns-v4-media__preview{display:flex;gap:6px;flex-wrap:wrap}.dns-v4-media__preview img{max-width:80px;max-height:50px;display:block;border-radius:3px}' );
		}
	}
);

// ── Admin: "where are these used?" panel on the Locations list ──────────────

/**
 * Where published showrooms really appear: loads the homepage and the pages
 * using the Contact template (as a visitor) and looks for the showrooms'
 * links and addresses. Cached for 10 minutes; the cache key changes whenever
 * a location or the footer / homepage settings change.
 *
 * @return array[] Each: label, url ('' = no link).
 */
function dns_v4_location_usage() {
	$showrooms = dns_v4_showrooms();
	if ( ! $showrooms ) {
		return array();
	}
	$contact = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'       => 'page-templates/contact.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'numberposts'      => 3,
			'fields'           => 'ids',
			'suppress_filters' => false,
		)
	);
	$sig = array( 2, dns_v4_opt( 'footer_layout' ), dns_v4_home_order(), $contact, home_url( '/' ) ); // 2 = check version: bump when the check changes.
	foreach ( $showrooms as $loc ) {
		$sig[] = array( $loc['id'], $loc['url'], $loc['line1'], get_post_field( 'post_modified_gmt', $loc['id'] ) );
	}
	$key    = 'dns_v4_loc_usage_' . md5( wp_json_encode( $sig ) );
	$cached = get_transient( $key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$archive = get_post_type_archive_link( DNS_V4_LOCATION_CPT );
	$urls    = array( esc_url( $archive ) );
	$addr    = array();
	foreach ( $showrooms as $loc ) {
		$urls[] = esc_url( $loc['url'] );
		if ( '' !== trim( $loc['line1'] ) ) {
			$addr[] = esc_html( $loc['line1'] );
		}
	}
	$has = function ( $html, $needles ) {
		foreach ( $needles as $needle ) {
			if ( '' !== $needle && false !== strpos( $html, $needle ) ) {
				return true;
			}
		}
		return false;
	};
	// The page as a visitor sees it, split into main content and footer.
	$fetch = function ( $url ) {
		$res = wp_remote_get(
			$url,
			array(
				'timeout'   => 8,
				'sslverify' => apply_filters( 'https_local_ssl_verify', false ),
			)
		);
		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			return null;
		}
		$html = (string) wp_remote_retrieve_body( $res );
		$a    = strpos( $html, '<main' );
		$b    = strrpos( $html, '</main>' );
		if ( false === $a || false === $b ) {
			return array( 'main' => $html, 'footer' => '' );
		}
		return array( 'main' => substr( $html, $a, $b - $a ), 'footer' => substr( $html, $b ) );
	};

	$out  = array();
	$home = $fetch( home_url( '/' ) );

	// Footer: only when the showrooms themselves are there. Their cards link to
	// each showroom's page (the Mega footer shows them with 2+ showrooms). The
	// "All Locations" link and the contact column's address (from Options →
	// Contact) don't count.
	if ( $home ) {
		$footer_on = $has( $home['footer'], array_slice( $urls, 1 ) );
	} else {
		$footer_on = 'mega' === dns_v4_opt( 'footer_layout' ) && count( $showrooms ) > 1;
	}
	if ( $footer_on ) {
		$out[] = array( 'label' => __( 'Footer', 'dns-theme-v4' ), 'url' => '' );
	}

	// Homepage "Visit us" section: the showroom addresses in the page content.
	$home_on = $home ? $has( $home['main'], $addr ) || $has( $home['main'], array_slice( $urls, 1 ) ) : in_array( 'showrooms', dns_v4_home_order(), true );
	if ( $home_on ) {
		$out[] = array( 'label' => __( 'Homepage', 'dns-theme-v4' ), 'url' => home_url( '/' ) );
	}

	foreach ( $contact as $page_id ) {
		$page = $fetch( get_permalink( $page_id ) );
		if ( ! $page || $has( $page['main'], $addr ) ) {
			$out[] = array( 'label' => get_the_title( $page_id ), 'url' => get_permalink( $page_id ) );
		}
	}

	/* translators: %s: web address, e.g. /locations/ */
	$out[] = array( 'label' => sprintf( __( 'Their own pages (%s)', 'dns-theme-v4' ), (string) wp_parse_url( $archive, PHP_URL_PATH ) ), 'url' => $archive );

	set_transient( $key, $out, 10 * MINUTE_IN_SECONDS );
	return $out;
}

// At the top of Locations → All Locations: one sentence and the places the
// locations show up right now.
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-' . DNS_V4_LOCATION_CPT !== $screen->id ) {
			return;
		}
		$places = dns_v4_location_usage();
		echo '<div class="notice notice-info"><p>';
		if ( ! $places ) {
			echo '<strong>' . esc_html__( 'These locations aren’t on your website yet.', 'dns-theme-v4' ) . '</strong> ' . esc_html__( 'Publish a showroom to show it.', 'dns-theme-v4' ) . '</p></div>';
			return;
		}
		echo '<strong>' . esc_html__( 'Your published locations show up on:', 'dns-theme-v4' ) . '</strong></p><ul style="list-style:disc;margin:0 0 8px 20px">';
		foreach ( $places as $place ) {
			echo '<li>' . ( $place['url'] ? '<a href="' . esc_url( $place['url'] ) . '" target="_blank">' . esc_html( $place['label'] ) . '</a>' : esc_html( $place['label'] ) ) . '</li>';
		}
		echo '</ul></div>';
	}
);

// ── Showrooms from the old Contact → Showrooms list (copied once) ─────────────

/**
 * Copy the showrooms saved in DesignStudio v4 Options (or the previous
 * theme) into Location posts, the first time an admin page loads. Skipped
 * when Location posts already exist.
 */
function dns_v4_locations_migrate() {
	if ( get_option( 'dns_v4_locations_migrated' ) || ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	update_option( 'dns_v4_locations_migrated', DNS_V4_VERSION, false );
	$existing = get_posts(
		array(
			'post_type'        => DNS_V4_LOCATION_CPT,
			'post_status'      => 'any',
			'numberposts'      => 1,
			'fields'           => 'ids',
			'suppress_filters' => true,
		)
	);
	if ( $existing ) {
		return;
	}
	foreach ( array_values( (array) dns_v4_opt( 'locations' ) ) as $i => $row ) {
		if ( ! is_array( $row ) || empty( $row['name'] ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => DNS_V4_LOCATION_CPT,
				'post_status' => 'publish',
				'post_title'  => sanitize_text_field( $row['name'] ),
				'menu_order'  => $i,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		foreach ( array( 'street', 'city', 'state', 'zip', 'phone' ) as $key ) {
			if ( ! empty( $row[ $key ] ) ) {
				update_post_meta( $id, '_dns_v4_loc_' . $key, sanitize_text_field( $row[ $key ] ) );
			}
		}
		if ( ! empty( $row['map_url'] ) && false !== stripos( $row['map_url'], 'map' ) ) {
			update_post_meta( $id, '_dns_v4_loc_map_url', esc_url_raw( $row['map_url'] ) );
		}
	}
}
add_action( 'admin_init', 'dns_v4_locations_migrate' );

// ── SEO: titles, descriptions and structured data ─────────────────────────────

/**
 * Page titles with the place, e.g. "Riverton Showroom — Riverton, MN | Site".
 *
 * @param string $title Title.
 * @return string
 */
function dns_v4_location_seo_title( $title ) {
	$site = get_bloginfo( 'name' );
	if ( is_singular( DNS_V4_LOCATION_CPT ) ) {
		$loc = dns_v4_location( get_queried_object_id() );
		if ( $loc['is_town'] ) {
			return $loc['heading'] . ' | ' . $site;
		}
		return $loc['name'] . ( $loc['place'] && false === stripos( $loc['name'], $loc['city'] ) ? ' — ' . $loc['place'] : '' ) . ' | ' . $site;
	}
	if ( is_post_type_archive( DNS_V4_LOCATION_CPT ) ) {
		return dns_v4_locations_label() . ' | ' . $site;
	}
	return $title;
}
add_filter( 'wpseo_title', 'dns_v4_location_seo_title', 20 );
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		return dns_v4_is_location_page() ? dns_v4_location_seo_title( $title ) : $title;
	},
	20
);

/**
 * Meta description for a location page.
 *
 * @return string
 */
function dns_v4_location_description() {
	if ( is_post_type_archive( DNS_V4_LOCATION_CPT ) ) {
		return wp_html_excerpt( (string) dns_v4_opt( 'locations_intro' ), 155, '…' );
	}
	$loc = dns_v4_location( get_queried_object_id() );
	if ( ! $loc ) {
		return '';
	}
	if ( $loc['excerpt'] ) {
		return wp_html_excerpt( $loc['excerpt'], 155, '…' );
	}
	if ( $loc['is_town'] ) {
		/* translators: 1: town, 2: showroom, 3: drive time or "", e.g. "About 20 minutes away." */
		return wp_html_excerpt( sprintf( __( 'Shopping for a hot tub near %1$s? Visit %2$s for local advice, help with financing, delivery and service. %3$s', 'dns-theme-v4' ), $loc['place'], $loc['parent']['name'], $loc['drive'] ), 155, '…' );
	}
	/* translators: 1: showroom, 2: address */
	return wp_html_excerpt( sprintf( __( 'Visit %1$s at %2$s. Compare models, get local advice and help with financing.', 'dns-theme-v4' ), $loc['name'], $loc['address'] ), 155, '…' );
}

add_filter(
	'wpseo_metadesc',
	function ( $desc ) {
		$own = dns_v4_is_location_page() ? dns_v4_location_description() : '';
		return '' !== $own ? $own : $desc;
	},
	20
);

// Without an SEO plugin, print the description ourselves.
add_action(
	'wp_head',
	function () {
		if ( dns_v4_is_location_page() && ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) ) {
			$desc = dns_v4_location_description();
			if ( '' !== $desc ) {
				echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
			}
		}
	},
	2
);

/**
 * A showroom as a LocalBusiness.
 *
 * @param array $loc  Showroom.
 * @param bool  $full Include the towns it serves.
 * @return array
 */
function dns_v4_location_schema( $loc, $full = false ) {
	$biz = array(
		'@type' => 'LocalBusiness',
		'@id'   => $loc['url'] . '#business',
		'name'  => get_bloginfo( 'name' ) . ( false === stripos( $loc['name'], get_bloginfo( 'name' ) ) ? ' — ' . $loc['name'] : '' ),
		'url'   => $loc['url'],
	);
	$phone = $loc['phone'] ? $loc['phone'] : dns_v4_opt( 'phone' );
	if ( $phone ) {
		$biz['telephone'] = $phone;
	}
	if ( $loc['email'] ) {
		$biz['email'] = $loc['email'];
	}
	if ( $loc['thumb'] ) {
		$biz['image'] = wp_get_attachment_image_url( $loc['thumb'], 'large' );
	}
	if ( $loc['street'] ) {
		$biz['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => $loc['street'],
				'addressLocality' => $loc['city'],
				'addressRegion'   => $loc['state'],
				'postalCode'      => $loc['zip'],
			)
		);
	}
	if ( null !== $loc['lat'] && null !== $loc['lng'] ) {
		$biz['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => $loc['lat'],
			'longitude' => $loc['lng'],
		);
	}
	if ( $loc['map'] ) {
		$biz['hasMap'] = $loc['map'];
	}
	if ( $full ) {
		$towns = dns_v4_location_towns( $loc['id'] );
		if ( $towns ) {
			$biz['areaServed'] = array();
			foreach ( $towns as $t ) {
				$biz['areaServed'][] = array(
					'@type' => 'City',
					'name'  => $t['place'],
					'url'   => $t['url'],
				);
			}
		}
		$biz['sameAs'] = array_values( dns_v4_socials() );
	}
	return array_filter( $biz );
}

add_action(
	'wp_head',
	function () {
		if ( ! dns_v4_is_location_page() ) {
			return;
		}
		$graph = array();
		$crumb = array(
			array(
				'name' => __( 'Home', 'dns-theme-v4' ),
				'url'  => home_url( '/' ),
			),
			array(
				'name' => dns_v4_locations_label(),
				'url'  => get_post_type_archive_link( DNS_V4_LOCATION_CPT ),
			),
		);
		if ( is_post_type_archive( DNS_V4_LOCATION_CPT ) ) {
			$items = array();
			foreach ( dns_v4_showrooms() as $i => $loc ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'item'     => dns_v4_location_schema( $loc ),
				);
			}
			if ( $items ) {
				$graph[] = array(
					'@type'           => 'ItemList',
					'name'            => dns_v4_locations_label(),
					'itemListElement' => $items,
				);
			}
		} else {
			$loc = dns_v4_location( get_queried_object_id() );
			if ( $loc['is_town'] ) {
				$crumb[] = array(
					'name' => $loc['parent']['name'],
					'url'  => $loc['parent']['url'],
				);
				// The town page: the showroom's service for people in this town.
				$graph[] = array(
					'@type'      => 'Service',
					'name'       => $loc['heading'],
					'url'        => $loc['url'],
					'areaServed' => array_filter(
						array(
							'@type'      => 'City',
							'name'       => $loc['place'],
							'postalCode' => $loc['zips'],
						)
					),
					'provider'   => dns_v4_location_schema( $loc['parent'] ),
				);
			} else {
				$graph[] = dns_v4_location_schema( $loc, true );
			}
			$crumb[] = array(
				'name' => $loc['name'],
				'url'  => $loc['url'],
			);
		}
		$list = array();
		foreach ( $crumb as $i => $c ) {
			$list[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => wp_strip_all_tags( $c['name'] ),
				'item'     => $c['url'],
			);
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $list,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
	},
	30
);
