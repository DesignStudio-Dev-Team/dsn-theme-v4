<?php
/**
 * Promotions: sales, financing offers, rebates, free extras, clearance and
 * in-store events, each with a start and end date and time.
 *
 * - Promotions page  /{slug}/         every running offer: a spotlight, filter
 *   chips, live countdowns, copy-the-code tickets, and "coming soon" teasers.
 * - Promotion page   /{slug}/{offer}/ the full offer: countdown, code, fine
 *   print, eligible models, showrooms, add-to-calendar for events.
 *
 * Timing: a promotion shows from its start to its end time (to the minute,
 * in the site's time zone). At the end time it is hidden at once and moved
 * to Draft automatically (a scheduled event at the end time, an hourly sweep
 * and a once-a-minute check on page loads, so it never depends on one of them).
 *
 * Notification bar: each published promotion can keep its own bar under
 * Theme Settings → Notification Bars. Its text, link and dates follow
 * the promotion; its colours and animation can be changed there. The bar
 * shows only while the promotion runs and is removed when it ends.
 *
 * Name, web address and intro live under Theme Settings → Content Types.
 * Markup: archive-dns_v4_promotion.php, single-dns_v4_promotion.php,
 * template-parts/promotion/*. Front-end behaviour: "Promotions" in app.js.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_PROMO_CPT', 'dns_v4_promotion' );
define( 'DNS_V4_PROMO_KIND_TAX', 'dns_v4_promo_kind' );

// ── Settings ──────────────────────────────────────────────────────────────────

/**
 * Are Promotions turned on (Theme Settings → Content Types)?
 *
 * @return bool
 */
function dns_v4_promotions_enabled() {
	return (bool) dns_v4_opt( 'promotions_enabled' );
}

/**
 * The Promotions name as shown on the site.
 *
 * @param string $which 'name' (e.g. Promotions, Specials) or 'singular' (e.g. Promotion).
 * @return string
 */
function dns_v4_promotions_label( $which = 'name' ) {
	$value = trim( (string) dns_v4_opt( 'singular' === $which ? 'promotions_singular' : 'promotions_name' ) );
	if ( '' !== $value ) {
		return $value;
	}
	return 'singular' === $which ? __( 'Promotion', 'dns-theme-v4' ) : __( 'Promotions', 'dns-theme-v4' );
}

/**
 * The Promotions web address (e.g. promotions, specials, offers).
 *
 * @return string
 */
function dns_v4_promotions_slug() {
	$slug = trim( sanitize_title( (string) dns_v4_opt( 'promotions_slug' ) ), '-' );
	return '' !== $slug ? $slug : 'promotions';
}

/**
 * The kinds every site starts with (added once to Promotions → Kinds, where
 * dealers can rename, reorder, delete or add their own).
 *
 * @return array[] slug => array( label, icon, event ).
 */
function dns_v4_promotion_kind_defaults() {
	return array(
		'sale'      => array( __( 'Sale', 'dns-theme-v4' ), 'tag', false ),
		'financing' => array( __( 'Financing', 'dns-theme-v4' ), 'dollar', false ),
		'rebate'    => array( __( 'Rebate', 'dns-theme-v4' ), 'dollar', false ),
		'bundle'    => array( __( 'Free extras', 'dns-theme-v4' ), 'gift', false ),
		'clearance' => array( __( 'Clearance & floor models', 'dns-theme-v4' ), 'flame', false ),
		'event'     => array( __( 'In-store event', 'dns-theme-v4' ), 'calendar', true ),
		'other'     => array( __( 'Special offer', 'dns-theme-v4' ), 'sparkle', false ),
	);
}

/**
 * Icons a kind can use (from inc/icons.php, without social and arrow icons).
 *
 * @return string[]
 */
function dns_v4_promotion_kind_icons() {
	$skip = array( 'facebook', 'instagram', 'youtube', 'pinterest', 'google', 'linkedin', 'x', 'menu', 'close', 'chevron', 'arrow', 'arrow-l', 'arrow-up', 'arrow-down', 'plus', 'minus', 'search', 'list', 'grid', 'filter', 'pause', 'quote', 'link', 'share' );
	return array_values( array_diff( array_keys( dns_v4_icon_paths() ), $skip ) );
}

/**
 * One kind's data from its term.
 *
 * @param WP_Term $term Kind.
 * @return array
 */
function dns_v4_promotion_kind_data( $term ) {
	$icon = (string) get_term_meta( $term->term_id, '_dns_v4_kind_icon', true );
	$link = get_term_link( $term );
	return array(
		'id'    => (int) $term->term_id,
		'slug'  => $term->slug,
		'label' => $term->name,
		'icon'  => in_array( $icon, dns_v4_promotion_kind_icons(), true ) ? $icon : 'tag',
		'event' => '1' === (string) get_term_meta( $term->term_id, '_dns_v4_kind_event', true ),
		'order' => (int) get_term_meta( $term->term_id, '_dns_v4_kind_order', true ),
		'url'   => is_wp_error( $link ) ? '' : $link,
		'text'  => $term->description,
	);
}

/**
 * Kinds of promotion (Promotions → Kinds), in their set order. Visitors
 * filter the Promotions page by these, and each has its own page.
 *
 * @return array[] slug => dns_v4_promotion_kind_data().
 */
function dns_v4_promotion_kinds() {
	static $cache = array();
	if ( ! taxonomy_exists( DNS_V4_PROMO_KIND_TAX ) ) {
		return array();
	}
	$key = dns_v4_lang_key( 'promo-kinds' );
	if ( ! isset( $cache[ $key ] ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => DNS_V4_PROMO_KIND_TAX,
				'hide_empty' => false,
			)
		);
		$list  = array();
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			$list[] = dns_v4_promotion_kind_data( $term );
		}
		usort(
			$list,
			function ( $a, $b ) {
				return $a['order'] === $b['order'] ? strcasecmp( $a['label'], $b['label'] ) : $a['order'] - $b['order'];
			}
		);
		$cache[ $key ] = array();
		foreach ( $list as $kind ) {
			$cache[ $key ][ $kind['slug'] ] = $kind;
		}
	}
	return $cache[ $key ];
}

/**
 * A promotion's kind. A promotion without one (or whose kind was deleted)
 * shows as a plain "Special offer".
 *
 * @param int $post_id Promotion.
 * @return array dns_v4_promotion_kind_data() shape.
 */
function dns_v4_promotion_kind_of( $post_id ) {
	$terms = taxonomy_exists( DNS_V4_PROMO_KIND_TAX ) ? get_the_terms( $post_id, DNS_V4_PROMO_KIND_TAX ) : false;
	if ( $terms && ! is_wp_error( $terms ) ) {
		return dns_v4_promotion_kind_data( $terms[0] );
	}
	return array(
		'id'    => 0,
		'slug'  => 'other',
		'label' => __( 'Special offer', 'dns-theme-v4' ),
		'icon'  => 'sparkle',
		'event' => false,
		'order' => 0,
		'url'   => '',
		'text'  => '',
	);
}

// Add the starting kinds once (in order, with their icons) and move promotions
// saved with the old fixed kinds onto them. Kinds the dealer deletes later stay deleted.
add_action(
	'init',
	function () {
		if ( ! taxonomy_exists( DNS_V4_PROMO_KIND_TAX ) || get_option( 'dns_v4_promo_kinds_seeded' ) ) {
			return;
		}
		update_option( 'dns_v4_promo_kinds_seeded', 1, false );
		$i = 0;
		foreach ( dns_v4_promotion_kind_defaults() as $slug => $kind ) {
			$found = term_exists( $slug, DNS_V4_PROMO_KIND_TAX );
			$id    = $found ? (int) $found['term_id'] : 0;
			if ( ! $id ) {
				$made = wp_insert_term( $kind[0], DNS_V4_PROMO_KIND_TAX, array( 'slug' => $slug ) );
				$id   = is_wp_error( $made ) ? 0 : (int) $made['term_id'];
			}
			if ( $id ) {
				update_term_meta( $id, '_dns_v4_kind_icon', $kind[1] );
				update_term_meta( $id, '_dns_v4_kind_order', ++$i );
				update_term_meta( $id, '_dns_v4_kind_event', $kind[2] ? '1' : '0' );
			}
		}
		$ids = get_posts(
			array(
				'post_type'        => DNS_V4_PROMO_CPT,
				'post_status'      => 'any',
				'numberposts'      => -1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		foreach ( $ids as $id ) {
			$old = (string) get_post_meta( $id, '_dns_v4_promo_kind', true );
			if ( ! has_term( '', DNS_V4_PROMO_KIND_TAX, $id ) ) {
				wp_set_object_terms( $id, '' !== $old ? $old : 'sale', DNS_V4_PROMO_KIND_TAX );
			}
			delete_post_meta( $id, '_dns_v4_promo_kind' );
		}
	},
	20
);

// ── Admin: kinds (Promotions → Kinds) ─────────────────────────────────────────

/**
 * Icon, order and "event" fields for a kind (add and edit screens).
 *
 * @param WP_Term|null $term Kind being edited, or null on the add screen.
 */
function dns_v4_promotion_kind_fields( $term = null ) {
	// The add screen passes the taxonomy name, the edit screen the term.
	$term  = $term instanceof WP_Term ? $term : null;
	$icon  = $term ? (string) get_term_meta( $term->term_id, '_dns_v4_kind_icon', true ) : 'tag';
	$order = $term ? (int) get_term_meta( $term->term_id, '_dns_v4_kind_order', true ) : count( dns_v4_promotion_kinds() ) + 1;
	$event = $term ? '1' === (string) get_term_meta( $term->term_id, '_dns_v4_kind_event', true ) : false;
	wp_nonce_field( 'dns_v4_promo_kind', 'dns_v4_promo_kind_nonce' );
	$rows = array(
		'icon'  => __( 'Icon', 'dns-theme-v4' ),
		'order' => __( 'Order', 'dns-theme-v4' ),
		'event' => __( 'In-store event', 'dns-theme-v4' ),
	);
	foreach ( $rows as $key => $label ) {
		echo $term ? '<tr class="form-field"><th scope="row">' : '<div class="form-field">';
		echo '<label' . ( 'icon' === $key ? '' : ' for="dns-v4-kind-' . esc_attr( $key ) . '"' ) . '>' . esc_html( $label ) . '</label>';
		echo $term ? '</th><td>' : '';
		if ( 'icon' === $key ) {
			echo '<fieldset class="dns-v4-kind-icons"><legend class="screen-reader-text">' . esc_html( $label ) . '</legend>';
			foreach ( dns_v4_promotion_kind_icons() as $name ) {
				echo '<label title="' . esc_attr( $name ) . '"><input type="radio" name="dns_v4_kind_icon" value="' . esc_attr( $name ) . '" ' . checked( $icon, $name, false ) . '><span>' . dns_v4_icon( $name, 'h-5 w-5' ) . '<span class="screen-reader-text">' . esc_html( $name ) . '</span></span></label>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- dns_v4_icon() returns escaped SVG.
			}
			echo '</fieldset><p class="description">' . esc_html__( 'Shown on the filter buttons, cards and the promotion page.', 'dns-theme-v4' ) . '</p>';
		} elseif ( 'order' === $key ) {
			echo '<input type="number" min="0" step="1" id="dns-v4-kind-order" name="dns_v4_kind_order" value="' . (int) $order . '" style="width:6em">';
			echo '<p class="description">' . esc_html__( 'Lower numbers come first in the filter buttons and the kind list.', 'dns-theme-v4' ) . '</p>';
		} else {
			echo '<label><input type="checkbox" id="dns-v4-kind-event" name="dns_v4_kind_event" value="1" ' . checked( $event, true, false ) . '> ' . esc_html__( 'Promotions of this kind are events: they get a “Where” field, an “Add to calendar” button and “Save my spot” as their button.', 'dns-theme-v4' ) . '</label>';
		}
		echo $term ? '</td></tr>' : '</div>';
	}
	if ( ! $term ) {
		echo '<p class="description">' . esc_html__( 'The description (above) is shown at the top of this kind’s own page.', 'dns-theme-v4' ) . '</p>';
	}
}
add_action( DNS_V4_PROMO_KIND_TAX . '_add_form_fields', 'dns_v4_promotion_kind_fields' );
add_action( DNS_V4_PROMO_KIND_TAX . '_edit_form_fields', 'dns_v4_promotion_kind_fields' );

/**
 * Save a kind's icon, order and event flag.
 *
 * @param int $term_id Kind.
 */
function dns_v4_promotion_kind_save( $term_id ) {
	if ( ! isset( $_POST['dns_v4_promo_kind_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['dns_v4_promo_kind_nonce'] ) ), 'dns_v4_promo_kind' ) || ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$icon = isset( $_POST['dns_v4_kind_icon'] ) ? sanitize_key( wp_unslash( $_POST['dns_v4_kind_icon'] ) ) : 'tag';
	update_term_meta( $term_id, '_dns_v4_kind_icon', in_array( $icon, dns_v4_promotion_kind_icons(), true ) ? $icon : 'tag' );
	update_term_meta( $term_id, '_dns_v4_kind_order', isset( $_POST['dns_v4_kind_order'] ) ? absint( $_POST['dns_v4_kind_order'] ) : 0 );
	update_term_meta( $term_id, '_dns_v4_kind_event', empty( $_POST['dns_v4_kind_event'] ) ? '0' : '1' );
}
add_action( 'created_' . DNS_V4_PROMO_KIND_TAX, 'dns_v4_promotion_kind_save' );
add_action( 'edited_' . DNS_V4_PROMO_KIND_TAX, 'dns_v4_promotion_kind_save' );

// Kinds list: icon and order beside the name; sorted the way visitors see them.
add_filter(
	'manage_edit-' . DNS_V4_PROMO_KIND_TAX . '_columns',
	function ( $cols ) {
		$out = array();
		foreach ( $cols as $key => $label ) {
			if ( 'name' === $key ) {
				$out['dns_v4_kind_icon'] = '<span class="screen-reader-text">' . esc_html__( 'Icon', 'dns-theme-v4' ) . '</span>';
			}
			$out[ $key ] = $label;
			if ( 'name' === $key ) {
				$out['dns_v4_kind_order'] = __( 'Order', 'dns-theme-v4' );
			}
		}
		unset( $out['description'] );
		return $out;
	}
);
add_filter(
	'manage_' . DNS_V4_PROMO_KIND_TAX . '_custom_column',
	function ( $out, $col, $term_id ) {
		if ( 'dns_v4_kind_icon' === $col ) {
			$icon = (string) get_term_meta( $term_id, '_dns_v4_kind_icon', true );
			return dns_v4_icon( $icon ? $icon : 'tag', 'h-5 w-5' );
		}
		if ( 'dns_v4_kind_order' === $col ) {
			return (string) (int) get_term_meta( $term_id, '_dns_v4_kind_order', true ) . ( '1' === (string) get_term_meta( $term_id, '_dns_v4_kind_event', true ) ? ' · ' . esc_html__( 'Event', 'dns-theme-v4' ) : '' );
		}
		return $out;
	},
	10,
	3
);
add_filter(
	'get_terms_args',
	function ( $args, $taxonomies ) {
		if ( is_admin() && in_array( DNS_V4_PROMO_KIND_TAX, (array) $taxonomies, true ) && empty( $_GET['orderby'] ) && function_exists( 'get_current_screen' ) && get_current_screen() && 'edit-tags' === get_current_screen()->base ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$args['meta_key'] = '_dns_v4_kind_order'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'ASC';
		}
		return $args;
	},
	10,
	2
);

/**
 * Colour styles for the offer panel, card strip and promotion page header.
 * Each pairs a background with a text colour that is readable on it.
 *
 * @return array[] key => array( label, classes ).
 */
function dns_v4_promotion_styles() {
	return array(
		'ink'     => array( __( 'Dark', 'dns-theme-v4' ), 'bg-ink text-white' ),
		'primary' => array( __( 'Brand colour', 'dns-theme-v4' ), 'bg-primary text-white' ),
		'light'   => array( __( 'Light', 'dns-theme-v4' ), 'bg-surface text-ink' ),
	);
}

// ── Post type ─────────────────────────────────────────────────────────────────

add_action(
	'init',
	function () {
		$slug = dns_v4_promotions_slug();
		$flag = DNS_V4_VERSION . '-promo2-' . ( dns_v4_promotions_enabled() ? $slug : 'off' );
		if ( dns_v4_promotions_enabled() ) {
			$name     = dns_v4_promotions_label();
			$singular = dns_v4_promotions_label( 'singular' );
			// Kinds first, so /{slug}/kind/{kind}/ wins over a promotion's own address.
			register_taxonomy(
				DNS_V4_PROMO_KIND_TAX,
				DNS_V4_PROMO_CPT,
				array(
					'labels'             => array(
						'name'          => __( 'Promotion kinds', 'dns-theme-v4' ),
						'singular_name' => __( 'Kind', 'dns-theme-v4' ),
						'menu_name'     => __( 'Kinds', 'dns-theme-v4' ),
						'all_items'     => __( 'All kinds', 'dns-theme-v4' ),
						'add_new_item'  => __( 'Add New Kind', 'dns-theme-v4' ),
						'edit_item'     => __( 'Edit Kind', 'dns-theme-v4' ),
						'update_item'   => __( 'Update Kind', 'dns-theme-v4' ),
						'search_items'  => __( 'Search kinds', 'dns-theme-v4' ),
						'not_found'     => __( 'No kinds yet.', 'dns-theme-v4' ),
						'back_to_items' => __( '← Back to kinds', 'dns-theme-v4' ),
					),
					'public'             => true,
					'hierarchical'       => false,
					'show_in_rest'       => false,
					'show_admin_column'  => false,
					'show_in_quick_edit' => false,
					'show_tagcloud'      => false,
					'meta_box_cb'        => false, // Picked in the Promotion details box.
					'rewrite'            => array(
						'slug'       => $slug . '/kind',
						'with_front' => false,
					),
				)
			);
			register_post_type(
				DNS_V4_PROMO_CPT,
				array(
					'labels'        => array(
						'name'               => $name,
						'singular_name'      => $singular,
						'menu_name'          => $name,
						/* translators: %s: name for one promotion, e.g. Promotion */
						'add_new_item'       => sprintf( __( 'Add New %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: name for one promotion, e.g. Promotion */
						'edit_item'          => sprintf( __( 'Edit %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: name for one promotion, e.g. Promotion */
						'view_item'          => sprintf( __( 'View %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: promotions name, e.g. Promotions */
						'all_items'          => sprintf( __( 'All %s', 'dns-theme-v4' ), $name ),
						'not_found'          => __( 'Nothing here yet.', 'dns-theme-v4' ),
						'featured_image'     => __( 'Main photo', 'dns-theme-v4' ),
						'set_featured_image' => __( 'Set main photo', 'dns-theme-v4' ),
						'item_published'     => __( 'Saved. It shows on the site between its start and end time.', 'dns-theme-v4' ),
					),
					'public'        => true,
					'show_in_rest'  => false, // Classic editor: the details box sits under the text.
					'has_archive'   => $slug,
					'rewrite'       => array(
						'slug'       => $slug,
						'with_front' => false,
					),
					'menu_icon'     => 'dashicons-megaphone',
					'menu_position' => 22,
					'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				)
			);
		}
		// Rewrite rules follow the web address, so it never needs "Save permalinks".
		if ( get_option( 'dns_v4_promotions_rewrite' ) !== $flag ) {
			flush_rewrite_rules( false );
			update_option( 'dns_v4_promotions_rewrite', $flag );
		}
	}
);

// The Promotions page lists running offers itself (template), so the main
// query only needs to know the page exists; keep it small.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( DNS_V4_PROMO_CPT ) || $query->is_tax( DNS_V4_PROMO_KIND_TAX ) ) ) {
			$query->set( 'posts_per_page', 1 );
			$query->set( 'no_found_rows', true );
		}
	}
);

// ── Data ──────────────────────────────────────────────────────────────────────

/**
 * Is this one of the Promotions pages?
 *
 * @return bool
 */
function dns_v4_is_promotion_page() {
	return dns_v4_promotions_enabled() && ( is_singular( DNS_V4_PROMO_CPT ) || is_post_type_archive( DNS_V4_PROMO_CPT ) || is_tax( DNS_V4_PROMO_KIND_TAX ) );
}

/**
 * A date entered in the site's time zone ("2026-03-01T09:00") as a timestamp.
 *
 * @param string $local Date and time, or a date alone (start of the day).
 * @param bool   $end   A date alone means the end of that day.
 * @return int 0 when empty or invalid.
 */
function dns_v4_promotion_ts( $local, $end = false ) {
	$local = trim( (string) $local );
	if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $local ) ) {
		$local .= $end ? 'T23:59' : 'T00:00';
	}
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $local ) ) {
		return 0;
	}
	try {
		$date = new DateTime( $local, wp_timezone() );
	} catch ( Exception $e ) {
		return 0;
	}
	return (int) $date->getTimestamp();
}

/**
 * A promotion's fields and where it is in its run.
 *
 * @param WP_Post|int $post Promotion.
 * @return array|null
 */
function dns_v4_promotion( $post ) {
	static $cache = array();
	$post = get_post( $post );
	if ( ! $post || DNS_V4_PROMO_CPT !== $post->post_type ) {
		return null;
	}
	// Keyed by status too: the automatic end changes it mid-request.
	$ck = $post->ID . ':' . $post->post_status;
	if ( isset( $cache[ $ck ] ) ) {
		return $cache[ $ck ];
	}
	$meta  = function ( $key ) use ( $post ) {
		return trim( (string) get_post_meta( $post->ID, '_dns_v4_promo_' . $key, true ) );
	};
	$styles = dns_v4_promotion_styles();
	$kind   = dns_v4_promotion_kind_of( $post->ID );
	$style  = $meta( 'style' );
	$style  = isset( $styles[ $style ] ) ? $style : 'ink';
	$start  = (int) $meta( 'start_ts' );
	$end    = (int) $meta( 'end_ts' );
	$now    = time();

	if ( 'publish' !== $post->post_status ) {
		$state = $meta( 'ended' ) ? 'ended' : 'draft';
	} elseif ( $end && $end <= $now ) {
		$state = 'ended';
	} elseif ( $start && $start > $now ) {
		$state = 'upcoming';
	} else {
		$state = 'running';
	}

	$ids = function ( $key ) use ( $meta ) {
		return array_values( array_filter( array_map( 'absint', explode( ',', $meta( $key ) ) ) ) );
	};

	$promo = array(
		'id'         => $post->ID,
		'url'        => get_permalink( $post ),
		'title'      => get_the_title( $post ),
		'excerpt'    => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
		'thumb'      => (int) get_post_thumbnail_id( $post ),
		'kind'       => $kind['slug'],
		'kind_id'    => $kind['id'],
		'kind_label' => $kind['label'],
		'kind_url'   => $kind['url'],
		'icon'       => $kind['icon'],
		'style'      => $style,
		'tone'       => $styles[ $style ][1],
		'dark'       => 'light' !== $style,
		'value'      => $meta( 'value' ),
		'subhead'    => $meta( 'subhead' ),
		'badge'      => $meta( 'badge' ),
		'code'       => $meta( 'code' ),
		'terms'      => (string) get_post_meta( $post->ID, '_dns_v4_promo_terms', true ),
		'cta_text'   => $meta( 'cta_text' ),
		'cta_link'   => $meta( 'cta_link' ),
		'cta2_text'  => $meta( 'cta2_text' ),
		'cta2_link'  => $meta( 'cta2_link' ),
		'cats'       => $ids( 'cats' ),
		'showrooms'  => $ids( 'showrooms' ),
		'place'      => $meta( 'place' ),
		'featured'   => '1' === $meta( 'featured' ),
		'countdown'  => '0' !== $meta( 'countdown' ),
		'tease'      => '1' === $meta( 'tease' ),
		'hide_dates' => '1' === $meta( 'hide_dates' ),
		'split'      => $meta( 'split' ),
		'width'      => $meta( 'width' ),
		'rule'       => $meta( 'rule' ),
		'start'      => $start,
		'end'        => $end,
		'state'      => $state,
		'is_event'   => $kind['event'],
	);
	if ( '' === $promo['cta_text'] ) {
		$promo['cta_text'] = $promo['is_event'] ? __( 'Save my spot', 'dns-theme-v4' ) : __( 'Claim this offer', 'dns-theme-v4' );
	}
	// Without a headline offer the title stands in for it (notification bar,
	// structured data), but pages and cards show the title only once.
	$promo['has_value'] = '' !== $promo['value'];
	if ( ! $promo['has_value'] ) {
		$promo['value'] = $promo['title'];
	}
	// The form on its page: its own shortcode, else the default promotion form
	// (Promotions → Settings), else the page form (Theme Settings → Forms & Pop-ups),
	// else '' (the slide-out form).
	$place = $meta( 'form_place' );
	$own   = dns_v4_promotion_clean_shortcode( (string) get_post_meta( $post->ID, '_dns_v4_promo_form', true ) );
	$form  = '' !== $own ? $own : dns_v4_promotion_clean_shortcode( (string) dns_v4_opt( 'promotions_form' ) );
	$form  = '' !== $form ? $form : dns_v4_form_for( 'page' );
	$promo['form_place'] = in_array( $place, array( 'bottom', 'side', 'none' ), true ) ? $place : 'bottom';
	$promo['form']       = '' === $form ? '' : str_replace( '{promotion}', str_replace( array( '"', '[', ']' ), '', wp_strip_all_tags( $promo['title'] ) ), $form );
	$promo['form_title'] = $meta( 'form_title' );
	$promo['form_text']  = $meta( 'form_text' );
	// With a form of its own on the page, the main button scrolls to it.
	$promo['form_jump']  = '' !== $promo['form'] && 'none' !== $promo['form_place'];
	$cache[ $ck ] = $promo;
	return $promo;
}

/**
 * A form shortcode as entered: one or more [shortcodes] only, no HTML.
 *
 * @param string $value Entered value.
 * @return string '' when it isn't a shortcode.
 */
function dns_v4_promotion_clean_shortcode( $value ) {
	return dns_v4_clean_shortcode( $value );
}

/**
 * Gravity Forms the dealer can pick from (id => title), when it's active.
 *
 * @return array
 */
function dns_v4_promotion_gravity_forms() {
	if ( ! class_exists( 'GFAPI' ) ) {
		return array();
	}
	$out = array();
	foreach ( (array) GFAPI::get_forms() as $form ) {
		$out[ (int) $form['id'] ] = $form['title'];
	}
	return $out;
}

/**
 * Published promotions, soonest-ending first (no end date last).
 *
 * @param string $which 'running' (default) or 'upcoming' (only those set to be teased).
 * @param int    $limit Most to return.
 * @param int    $exclude Promotion to leave out.
 * @return array[] dns_v4_promotion() data.
 */
function dns_v4_promotions( $which = 'running', $limit = 60, $exclude = 0 ) {
	static $cache = array();
	if ( ! dns_v4_promotions_enabled() ) {
		return array();
	}
	$key = dns_v4_lang_key( 'promos-' . $which );
	if ( ! isset( $cache[ $key ] ) ) {
		$now  = time();
		$args = array(
			'post_type'        => DNS_V4_PROMO_CPT,
			'post_status'      => 'publish',
			'numberposts'      => 100,
			'fields'           => 'ids',
			'suppress_filters' => false,
			'orderby'          => 'date',
			'order'            => 'DESC',
		);
		if ( 'upcoming' === $which ) {
			$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_dns_v4_promo_start_ts',
					'value'   => $now,
					'compare' => '>',
					'type'    => 'NUMERIC',
				),
				array(
					'key'   => '_dns_v4_promo_tease',
					'value' => '1',
				),
			);
		}
		$list = array();
		foreach ( get_posts( $args ) as $id ) {
			$promo = dns_v4_promotion( $id );
			if ( $promo && $which === $promo['state'] ) {
				$list[] = $promo;
			}
		}
		usort(
			$list,
			function ( $a, $b ) use ( $which ) {
				if ( 'upcoming' === $which ) {
					return $a['start'] - $b['start'];
				}
				// Spotlighted first, then the one ending soonest; open-ended last.
				if ( $a['featured'] !== $b['featured'] ) {
					return $a['featured'] ? -1 : 1;
				}
				$ea = $a['end'] ? $a['end'] : PHP_INT_MAX;
				$eb = $b['end'] ? $b['end'] : PHP_INT_MAX;
				return $ea === $eb ? 0 : ( $ea < $eb ? -1 : 1 );
			}
		);
		$cache[ $key ] = $list;
	}
	$out = array();
	foreach ( $cache[ $key ] as $promo ) {
		if ( (int) $promo['id'] !== (int) $exclude ) {
			$out[] = $promo;
		}
	}
	return array_slice( $out, 0, $limit );
}

/**
 * Human "time left" text, e.g. "Ends in 3 days", "Ends today at 9:00 pm".
 *
 * @param array $promo dns_v4_promotion() data.
 * @return string '' for an offer without an end.
 */
function dns_v4_promotion_left( $promo ) {
	$now = time();
	if ( 'upcoming' === $promo['state'] && $promo['hide_dates'] ) {
		return __( 'Coming soon', 'dns-theme-v4' );
	}
	if ( 'upcoming' === $promo['state'] ) {
		/* translators: %s: date, e.g. March 3 */
		return sprintf( __( 'Starts %s', 'dns-theme-v4' ), wp_date( __( 'F j', 'dns-theme-v4' ), $promo['start'] ) );
	}
	if ( ! $promo['end'] ) {
		return __( 'Ongoing offer', 'dns-theme-v4' );
	}
	$left = $promo['end'] - $now;
	if ( wp_date( 'Y-m-d', $promo['end'] ) === wp_date( 'Y-m-d', $now ) ) {
		/* translators: %s: time, e.g. 9:00 pm */
		return sprintf( __( 'Ends today at %s', 'dns-theme-v4' ), wp_date( get_option( 'time_format' ), $promo['end'] ) );
	}
	$days = (int) ceil( $left / DAY_IN_SECONDS );
	/* translators: %d: number of days */
	return sprintf( _n( 'Ends in %d day', 'Ends in %d days', $days, 'dns-theme-v4' ), $days );
}

/**
 * The dates a promotion runs, e.g. "March 1 – March 31, 2026".
 *
 * @param array $promo dns_v4_promotion() data.
 * @return string
 */
function dns_v4_promotion_dates( $promo ) {
	$fmt = __( 'F j, Y', 'dns-theme-v4' );
	if ( $promo['start'] && $promo['end'] && wp_date( 'Y-m-d', $promo['start'] ) === wp_date( 'Y-m-d', $promo['end'] ) ) {
		// A one-day event: the day, then the hours.
		$time = get_option( 'time_format' );
		/* translators: 1: date, 2: start time, 3: end time */
		return sprintf( __( '%1$s, %2$s – %3$s', 'dns-theme-v4' ), wp_date( $fmt, $promo['start'] ), wp_date( $time, $promo['start'] ), wp_date( $time, $promo['end'] ) );
	}
	if ( $promo['start'] && $promo['end'] ) {
		$same_year = wp_date( 'Y', $promo['start'] ) === wp_date( 'Y', $promo['end'] );
		/* translators: 1: start date, 2: end date */
		return sprintf( __( '%1$s – %2$s', 'dns-theme-v4' ), wp_date( $same_year ? __( 'F j', 'dns-theme-v4' ) : $fmt, $promo['start'] ), wp_date( $fmt, $promo['end'] ) );
	}
	if ( $promo['end'] ) {
		/* translators: %s: end date */
		return sprintf( __( 'Through %s', 'dns-theme-v4' ), wp_date( $fmt, $promo['end'] ) );
	}
	if ( $promo['start'] ) {
		/* translators: %s: start date */
		return sprintf( __( 'From %s', 'dns-theme-v4' ), wp_date( $fmt, $promo['start'] ) );
	}
	return '';
}

/**
 * A moment as visitors read it, e.g. "Saturday, March 7 at 9:00 am".
 *
 * @param int $ts Timestamp.
 * @return string
 */
function dns_v4_promotion_when( $ts ) {
	/* translators: 1: date, e.g. Saturday, March 7; 2: time, e.g. 9:00 am */
	return sprintf( __( '%1$s at %2$s', 'dns-theme-v4' ), wp_date( __( 'l, F j', 'dns-theme-v4' ), $ts ), wp_date( get_option( 'time_format' ), $ts ) );
}

/**
 * How far through its run a promotion is (for the progress bar).
 *
 * @param array $promo dns_v4_promotion() data.
 * @return int 0–100, or -1 when there is no start and end.
 */
function dns_v4_promotion_progress( $promo ) {
	if ( ! $promo['start'] || ! $promo['end'] || $promo['end'] <= $promo['start'] ) {
		return -1;
	}
	return (int) max( 0, min( 100, round( ( time() - $promo['start'] ) / ( $promo['end'] - $promo['start'] ) * 100 ) ) );
}

/**
 * Showrooms where the promotion applies (blank = all of them).
 *
 * @param array $promo dns_v4_promotion() data.
 * @return array[] dns_v4_location() data.
 */
function dns_v4_promotion_showrooms( $promo ) {
	if ( ! function_exists( 'dns_v4_showrooms' ) ) {
		return array();
	}
	if ( ! $promo['showrooms'] ) {
		return dns_v4_showrooms();
	}
	$out = array();
	foreach ( $promo['showrooms'] as $id ) {
		$loc = dns_v4_location( dns_v4_tr_id( $id, DNS_V4_LOCATION_CPT ) );
		if ( $loc && ! $loc['is_town'] && 'publish' === get_post_status( $loc['id'] ) ) {
			$out[] = $loc;
		}
	}
	return $out;
}

/**
 * Models the promotion applies to (WooCommerce categories picked on it).
 *
 * @param array $promo dns_v4_promotion() data.
 * @param int   $limit Most to return.
 * @return WC_Product[]
 */
function dns_v4_promotion_products( $promo, $limit = 8 ) {
	if ( ! $promo['cats'] || ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$slugs = array();
	foreach ( $promo['cats'] as $id ) {
		$term = get_term( dns_v4_tr_id( $id, 'product_cat' ), 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$slugs[] = $term->slug;
		}
	}
	if ( ! $slugs ) {
		return array();
	}
	return wc_get_products(
		array(
			'status'     => 'publish',
			'limit'      => $limit,
			'category'   => $slugs,
			'visibility' => 'catalog',
			'orderby'    => 'menu_order',
			'order'      => 'ASC',
		)
	);
}

/**
 * The choices for how the big (spotlight) offer on the Promotions page is laid out.
 *
 * @return array[] split / width / rule => key => label.
 */
function dns_v4_promotion_layout_choices() {
	return array(
		'split' => array(
			'50' => __( '50 / 50 — text and picture equal', 'dns-theme-v4' ),
			'55' => __( '55 / 45 — balanced', 'dns-theme-v4' ),
			'60' => __( '60 / 40 — more room for the text', 'dns-theme-v4' ),
			'75' => __( '75 / 25 — wide text, slim picture', 'dns-theme-v4' ),
		),
		'width' => array(
			'fixed' => __( 'Fixed width — a card inside the page margins', 'dns-theme-v4' ),
			'full'  => __( 'Full width — edge to edge', 'dns-theme-v4' ),
		),
		'rule'  => array(
			'fade' => __( 'Faded line between the columns', 'dns-theme-v4' ),
			'none' => __( 'No line', 'dns-theme-v4' ),
		),
	);
}

/**
 * How the spotlight offer is laid out: the promotion's own choice (Look box), else Theme Settings → Promotions settings.
 *
 * @param array $promo Promotion data from dns_v4_promotion().
 * @return array { split: string, width: string, rule: string }
 */
function dns_v4_promotion_layout( $promo ) {
	$choices = dns_v4_promotion_layout_choices();
	$out     = array();
	foreach ( array( 'split', 'width', 'rule' ) as $key ) {
		$own         = isset( $promo[ $key ] ) ? (string) $promo[ $key ] : '';
		$val         = isset( $choices[ $key ][ $own ] ) ? $own : (string) dns_v4_opt( 'promotions_' . $key );
		$out[ $key ] = isset( $choices[ $key ][ $val ] ) ? $val : dns_v4_defaults()[ 'promotions_' . $key ];
	}
	return $out;
}

/**
 * Products on sale for the Promotions page's "On sale now" shop block:
 * every product with a sale price running in WooCommerce, plus the products
 * in the "On Sale Now" category (slug on-sale-now), or only that category
 * (Promotions → Settings → Sale products).
 *
 * @param int $limit Most to show.
 * @return array { products: WC_Product[], more: bool, link: string (the category page, or '') }
 */
function dns_v4_promotion_sale_products( $limit = 8 ) {
	static $cache = array();
	$empty = array(
		'products' => array(),
		'more'     => false,
		'link'     => '',
	);
	$mode  = (string) dns_v4_opt( 'promotions_shop' );
	if ( 'off' === $mode || ! function_exists( 'wc_get_products' ) ) {
		return $empty;
	}
	$key = dns_v4_lang_key( 'promo-sale-' . $mode . '-' . $limit );
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$cat = dns_v4_cat( 'on-sale-now' );
	$ids = 'category' === $mode ? array() : array_map( 'absint', wc_get_product_ids_on_sale() );
	if ( $cat && ! is_wp_error( $cat ) ) {
		$ids = array_merge(
			$ids,
			wc_get_products(
				array(
					'status'   => 'publish',
					'limit'    => -1,
					'return'   => 'ids',
					'category' => array( $cat->slug ),
				)
			)
		);
	}
	$ids = array_values( array_unique( array_filter( $ids ) ) );
	if ( ! $ids ) {
		$cache[ $key ] = $empty;
		return $empty;
	}
	// One more than shown tells whether there are more to see.
	$products = wc_get_products(
		array(
			'status'     => 'publish',
			'include'    => $ids,
			'visibility' => 'catalog',
			'limit'      => $limit + 1,
			'orderby'    => 'date',
			'order'      => 'DESC',
		)
	);
	$link     = $cat && ! is_wp_error( $cat ) ? get_term_link( $cat ) : '';
	$cache[ $key ] = array(
		'products' => array_slice( $products, 0, $limit ),
		'more'     => count( $products ) > $limit,
		'link'     => is_wp_error( $link ) ? '' : $link,
	);
	return $cache[ $key ];
}

/**
 * Quote-form data for a promotion's main button: the drawer shows the
 * promotion's name and the lead records where it came from.
 *
 * @param array $promo dns_v4_promotion() data.
 * @return array
 */
function dns_v4_promotion_quote_data( $promo ) {
	return array(
		'source'  => 'promotion',
		'product' => $promo['title'],
	);
}

// ── Automatic end: hide at once, then move to Draft ──────────────────────────

/**
 * Move a promotion whose end time has passed to Draft. Its notification bar
 * goes with it (dns_v4_promotion_sync_bar() on save).
 *
 * @param int $post_id Promotion.
 */
function dns_v4_promotion_expire( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post || DNS_V4_PROMO_CPT !== $post->post_type || 'publish' !== $post->post_status ) {
		return;
	}
	$end = (int) get_post_meta( $post->ID, '_dns_v4_promo_end_ts', true );
	if ( ! $end || $end > time() + 30 ) {
		return;
	}
	update_post_meta( $post->ID, '_dns_v4_promo_ended', $end );
	wp_update_post(
		array(
			'ID'          => $post->ID,
			'post_status' => 'draft',
		)
	);
}
add_action( 'dns_v4_promotion_expire', 'dns_v4_promotion_expire' );

/**
 * Draft every published promotion whose end time has passed.
 */
function dns_v4_promotions_sweep() {
	if ( ! post_type_exists( DNS_V4_PROMO_CPT ) ) {
		return;
	}
	$ids = get_posts(
		array(
			'post_type'        => DNS_V4_PROMO_CPT,
			'post_status'      => 'publish',
			'numberposts'      => 50,
			'fields'           => 'ids',
			'suppress_filters' => true,
			'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_dns_v4_promo_end_ts',
					'value'   => time(),
					'compare' => '<=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
	foreach ( $ids as $id ) {
		dns_v4_promotion_expire( $id );
	}
}
add_action( 'dns_v4_promotions_sweep', 'dns_v4_promotions_sweep' );

// An hourly sweep, plus a check at most once a minute on page loads, so an
// offer ends on time even where WordPress's scheduler runs late or is off.
add_action(
	'init',
	function () {
		if ( ! dns_v4_promotions_enabled() ) {
			return;
		}
		if ( ! wp_next_scheduled( 'dns_v4_promotions_sweep' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'hourly', 'dns_v4_promotions_sweep' );
		}
		if ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || false !== get_transient( 'dns_v4_promotions_checked' ) ) {
			return;
		}
		set_transient( 'dns_v4_promotions_checked', 1, MINUTE_IN_SECONDS );
		// After the post type is registered (priority 10).
		add_action( 'wp_loaded', 'dns_v4_promotions_sweep' );
	},
	20
);

// An ended promotion's page sends visitors to the Promotions page instead of
// a "not found" page (old links in emails, ads and social posts).
add_action(
	'template_redirect',
	function () {
		if ( ! dns_v4_promotions_enabled() ) {
			return;
		}
		if ( is_singular( DNS_V4_PROMO_CPT ) ) {
			$promo = dns_v4_promotion( get_queried_object_id() );
			if ( $promo && 'ended' === $promo['state'] ) {
				dns_v4_promotion_expire( $promo['id'] );
				if ( current_user_can( 'edit_post', $promo['id'] ) ) {
					return; // Editors can still look at it.
				}
				wp_safe_redirect( get_post_type_archive_link( DNS_V4_PROMO_CPT ), 302 );
				exit;
			}
			return;
		}
		if ( is_404() && DNS_V4_PROMO_CPT === get_query_var( 'post_type' ) && get_query_var( 'name' ) ) {
			$ended = get_posts(
				array(
					'post_type'        => DNS_V4_PROMO_CPT,
					'post_status'      => array( 'draft', 'private', 'trash' ),
					'name'             => sanitize_title( get_query_var( 'name' ) ),
					'numberposts'      => 1,
					'fields'           => 'ids',
					'suppress_filters' => true,
				)
			);
			if ( $ended ) {
				wp_safe_redirect( get_post_type_archive_link( DNS_V4_PROMO_CPT ), 302 );
				exit;
			}
		}
	},
	5
);

// ── Notification bar: one per promotion, kept in step with it ────────────────

/**
 * Bar IDs made by promotions: bar id => promotion ID.
 *
 * @return array
 */
function dns_v4_promotion_bar_map() {
	$map = get_option( 'dns_v4_promotion_bars', array() );
	return is_array( $map ) ? $map : array();
}

/**
 * The promotion a notification bar belongs to.
 *
 * @param string $bar_id Bar ID.
 * @return int 0 when the bar was added by hand.
 */
function dns_v4_promotion_for_bar( $bar_id ) {
	$map = dns_v4_promotion_bar_map();
	return isset( $map[ $bar_id ] ) ? (int) $map[ $bar_id ] : 0;
}

/**
 * Create, update or remove a promotion's notification bar. Only the text,
 * link, dates and on/off follow the promotion; a bar's colours, animation
 * and size stay as set under Notification Bars.
 *
 * @param int $post_id Promotion.
 */
function dns_v4_promotion_sync_bar( $post_id ) {
	if ( ! function_exists( 'dsn_sanitize_single_notification_row' ) ) {
		return;
	}
	$post    = get_post( $post_id );
	$promo   = $post ? dns_v4_promotion( $post ) : null;
	$bar_id  = (string) get_post_meta( $post_id, '_dns_v4_promo_bar', true );
	$options = get_option( DSN_OPTION_KEY, array() );
	$options = is_array( $options ) ? $options : array();
	$rows    = isset( $options['notification_bars'] ) && is_array( $options['notification_bars'] ) ? $options['notification_bars'] : array();
	$map     = dns_v4_promotion_bar_map();
	$wants   = $promo && 'publish' === $post->post_status && in_array( $promo['state'], array( 'running', 'upcoming' ), true ) && '0' !== (string) get_post_meta( $post_id, '_dns_v4_promo_bar_on', true );

	$index = null;
	foreach ( $rows as $i => $row ) {
		if ( $bar_id && isset( $row['id'] ) && $row['id'] === $bar_id ) {
			$index = $i;
			break;
		}
	}

	if ( ! $wants ) {
		if ( null !== $index ) {
			unset( $rows[ $index ] );
			$options['notification_bars'] = array_values( $rows );
			update_option( DSN_OPTION_KEY, $options );
		}
		if ( $bar_id ) {
			unset( $map[ $bar_id ] );
			update_option( 'dns_v4_promotion_bars', $map, false );
			delete_post_meta( $post_id, '_dns_v4_promo_bar' );
		}
		return;
	}

	$text    = trim( (string) get_post_meta( $post_id, '_dns_v4_promo_bar_text', true ) );
	$link    = trim( (string) get_post_meta( $post_id, '_dns_v4_promo_bar_link', true ) );
	$message = '' !== $text ? $text : '<strong>' . esc_html( $promo['title'] ) . '</strong>' . ( $promo['value'] !== $promo['title'] ? ' — ' . esc_html( $promo['value'] ) : '' );
	$row     = null !== $index ? $rows[ $index ] : dsn_notification_row_defaults();
	$row     = array_merge(
		$row,
		array(
			'enabled'        => '1',
			'message'        => $message,
			'link_text'      => '' !== $link ? $link : __( 'See the offer', 'dns-theme-v4' ),
			'link_url'       => $promo['url'],
			'link_as_button' => '1' === (string) get_post_meta( $post_id, '_dns_v4_promo_bar_button', true ) ? '1' : ( isset( $row['link_as_button'] ) ? $row['link_as_button'] : '0' ),
			'start_date'     => $promo['start'] ? wp_date( 'Y-m-d', $promo['start'] ) : '',
			'end_date'       => $promo['end'] ? wp_date( 'Y-m-d', $promo['end'] ) : '',
		)
	);
	$new_id = $bar_id ? $bar_id : wp_generate_uuid4();
	// The sanitizer reads posted (slashed) data.
	$clean = dsn_sanitize_single_notification_row( wp_slash( $row ), $new_id );
	if ( ! $clean ) {
		return;
	}
	if ( null !== $index ) {
		$rows[ $index ] = $clean;
	} else {
		$rows[] = $clean;
	}
	$options['notification_bars'] = array_values( $rows );
	update_option( DSN_OPTION_KEY, $options );
	$map[ $new_id ] = (int) $post_id;
	update_option( 'dns_v4_promotion_bars', $map, false );
	update_post_meta( $post_id, '_dns_v4_promo_bar', $new_id );
}

/**
 * Remove a promotion's bar when it is trashed or deleted.
 *
 * @param int $post_id Post ID.
 */
function dns_v4_promotion_drop_bar( $post_id ) {
	if ( DNS_V4_PROMO_CPT !== get_post_type( $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_dns_v4_promo_bar_on', '0' );
	dns_v4_promotion_sync_bar( $post_id );
	delete_post_meta( $post_id, '_dns_v4_promo_bar_on' );
}
add_action( 'wp_trash_post', 'dns_v4_promotion_drop_bar' );
add_action( 'before_delete_post', 'dns_v4_promotion_drop_bar' );

// A promotion's bar shows only while the promotion runs (to the minute; the
// bar's own dates are whole days) and only in the promotion's language.
add_filter(
	'dns_v4_active_notification_bars',
	function ( $bars ) {
		$map = dns_v4_promotion_bar_map();
		if ( ! $map ) {
			return $bars;
		}
		$out = array();
		foreach ( $bars as $bar ) {
			$pid = isset( $bar['id'], $map[ $bar['id'] ] ) ? (int) $map[ $bar['id'] ] : 0;
			if ( $pid ) {
				$promo = dns_v4_promotions_enabled() ? dns_v4_promotion( $pid ) : null;
				if ( ! $promo || 'running' !== $promo['state'] ) {
					continue;
				}
				if ( dns_v4_is_multilingual() ) {
					$lang = apply_filters( 'wpml_element_language_code', null, array( 'element_id' => $pid, 'element_type' => 'post_' . DNS_V4_PROMO_CPT ) );
					if ( $lang && apply_filters( 'wpml_current_language', null ) !== $lang ) {
						continue;
					}
				}
			}
			$out[] = $bar;
		}
		return $out;
	}
);

// ── Admin: promotion details ──────────────────────────────────────────────────

add_action(
	'add_meta_boxes_' . DNS_V4_PROMO_CPT,
	function () {
		add_meta_box( 'dns-v4-promotion', __( 'Promotion details', 'dns-theme-v4' ), 'dns_v4_promotion_meta_box', DNS_V4_PROMO_CPT, 'normal', 'high' );
	}
);

/**
 * Promotion details, in plain sections: when it runs, the offer, buttons,
 * where it applies, the look, and the notification bar.
 *
 * @param WP_Post $post Promotion.
 */
function dns_v4_promotion_meta_box( $post ) {
	wp_nonce_field( 'dns_v4_promotion', 'dns_v4_promotion_nonce' );
	$v      = function ( $key, $default = '' ) use ( $post ) {
		$value = get_post_meta( $post->ID, '_dns_v4_promo_' . $key, true );
		return '' === $value ? $default : (string) $value;
	};
	$field  = function ( $key, $label, $type = 'text', $help = '', $attrs = '' ) use ( $v ) {
		echo '<p class="dns-v4-promo__field"><label for="dns-v4-promo-' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
		if ( 'textarea' === $type ) {
			echo '<textarea class="widefat" rows="4" id="dns-v4-promo-' . esc_attr( $key ) . '" name="dns_v4_promo[' . esc_attr( $key ) . ']"' . $attrs . '>' . esc_textarea( $v( $key ) ) . '</textarea>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $attrs is a fixed string.
		} else {
			echo '<input class="widefat" type="' . esc_attr( $type ) . '" id="dns-v4-promo-' . esc_attr( $key ) . '" name="dns_v4_promo[' . esc_attr( $key ) . ']" value="' . esc_attr( $v( $key ) ) . '"' . $attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $attrs is a fixed string.
		}
		if ( $help ) {
			echo '<span class="description">' . esc_html( $help ) . '</span>';
		}
		echo '</p>';
	};
	$check  = function ( $key, $label, $default = '0', $help = '' ) use ( $v ) {
		echo '<p><input type="hidden" name="dns_v4_promo[' . esc_attr( $key ) . ']" value="0"><label><input type="checkbox" name="dns_v4_promo[' . esc_attr( $key ) . ']" value="1" ' . checked( $v( $key, $default ), '1', false ) . ' data-promo-' . esc_attr( str_replace( '_', '-', $key ) ) . '> ' . esc_html( $label ) . '</label>';
		if ( $help ) {
			echo '<br><span class="description">' . esc_html( $help ) . '</span>';
		}
		echo '</p>';
	};
	$kinds  = dns_v4_promotion_kinds();
	$kind   = dns_v4_promotion_kind_of( $post->ID );
	// A new promotion starts as the first kind in the list.
	$kind   = $kind['id'] || ! $kinds ? $kind : reset( $kinds );
	$style  = $v( 'style', 'ink' );
	$ended  = (int) $v( 'ended' );
	$bar_id = $v( 'bar' );
	?>
	<div class="dns-v4-promo" data-promo-admin data-tz="<?php echo esc_attr( wp_timezone_string() ); ?>">
		<?php if ( $ended && 'publish' !== $post->post_status ) : ?>
			<div class="notice notice-info inline"><p>
				<?php
				/* translators: %s: date and time */
				echo esc_html( sprintf( __( 'This promotion ended on %s and was moved to Draft automatically. To run it again, set a new end date and publish.', 'dns-theme-v4' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $ended ) ) );
				?>
			</p></div>
		<?php endif; ?>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'When it runs', 'dns-theme-v4' ); ?></legend>
			<div class="dns-v4-promo__cols">
				<?php
				$field( 'start', __( 'Starts', 'dns-theme-v4' ), 'datetime-local', __( 'Blank = as soon as it’s published.', 'dns-theme-v4' ), ' data-promo-start' );
				$field( 'end', __( 'Ends', 'dns-theme-v4' ), 'datetime-local', __( 'Blank = runs until you unpublish it. At this time the offer disappears from the site and moves to Draft.', 'dns-theme-v4' ), ' data-promo-end' );
				?>
			</div>
			<p class="dns-v4-promo__quick"><span><?php esc_html_e( 'Quick end:', 'dns-theme-v4' ); ?></span>
				<button type="button" class="button button-small" data-promo-quick="weekend"><?php esc_html_e( 'This weekend', 'dns-theme-v4' ); ?></button>
				<button type="button" class="button button-small" data-promo-quick="7"><?php esc_html_e( '1 week', 'dns-theme-v4' ); ?></button>
				<button type="button" class="button button-small" data-promo-quick="14"><?php esc_html_e( '2 weeks', 'dns-theme-v4' ); ?></button>
				<button type="button" class="button button-small" data-promo-quick="30"><?php esc_html_e( '30 days', 'dns-theme-v4' ); ?></button>
				<button type="button" class="button button-small" data-promo-quick="month"><?php esc_html_e( 'End of month', 'dns-theme-v4' ); ?></button>
			</p>
			<p class="dns-v4-promo__status" data-promo-status aria-live="polite"></p>
			<?php /* translators: %s: time zone, e.g. America/Chicago */ ?>
			<p class="description"><?php echo esc_html( sprintf( __( 'Times are in the site’s time zone (%s), set under Settings → General.', 'dns-theme-v4' ), wp_timezone_string() ) ); ?></p>
		</fieldset>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'The offer', 'dns-theme-v4' ); ?></legend>
			<p class="dns-v4-promo__field"><label for="dns-v4-promo-kind"><strong><?php esc_html_e( 'Kind of promotion', 'dns-theme-v4' ); ?></strong></label><br>
				<select id="dns-v4-promo-kind" name="dns_v4_promo[kind]" data-promo-kind>
					<?php if ( ! $kind['id'] ) : ?>
						<option value="0"><?php esc_html_e( 'Special offer', 'dns-theme-v4' ); ?></option>
					<?php endif; ?>
					<?php foreach ( $kinds as $k ) : ?>
						<option value="<?php echo (int) $k['id']; ?>" data-event="<?php echo $k['event'] ? '1' : '0'; ?>" <?php selected( $kind['id'], $k['id'] ); ?>><?php echo esc_html( $k['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
				<a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=' . DNS_V4_PROMO_KIND_TAX . '&post_type=' . DNS_V4_PROMO_CPT ) ); ?>"><?php esc_html_e( 'Add or edit kinds', 'dns-theme-v4' ); ?></a>
				<br><span class="description"><?php esc_html_e( 'Visitors can filter the Promotions page by kind, and each kind has its own page.', 'dns-theme-v4' ); ?></span>
			</p>
			<div class="dns-v4-promo__cols">
				<?php
				$field( 'value', __( 'Headline offer', 'dns-theme-v4' ), 'text', __( 'The big line, e.g. Save up to $2,000 · 0% APR for 60 months · Free steps & cover. Blank = the title.', 'dns-theme-v4' ), ' maxlength="80"' );
				$field( 'subhead', __( 'Short line under it', 'dns-theme-v4' ), 'text', __( 'e.g. on every 2026 Signature Series spa', 'dns-theme-v4' ), ' maxlength="140"' );
				$field( 'badge', __( 'Corner ribbon', 'dns-theme-v4' ), 'text', __( 'Optional, e.g. Best deal · Members only · Last chance', 'dns-theme-v4' ), ' maxlength="30"' );
				$field( 'code', __( 'Promo code', 'dns-theme-v4' ), 'text', __( 'Optional. Visitors get a “Copy” button.', 'dns-theme-v4' ), ' maxlength="40" style="text-transform:uppercase"' );
				?>
			</div>
			<?php
			$default_terms = trim( (string) dns_v4_opt( 'promotions_terms' ) );
			$field(
				'terms',
				__( 'Fine print', 'dns-theme-v4' ),
				'textarea',
				__( 'Terms and conditions, shown in a “Fine print” section that opens on click. One point per line. Blank = the default fine print (Promotions → Settings).', 'dns-theme-v4' ),
				'' !== $default_terms ? ' placeholder="' . esc_attr( $default_terms ) . '"' : ''
			);
			?>
			<p class="description"><?php esc_html_e( 'Use the excerpt box for the one- or two-sentence summary on cards, and the main text above for the full details.', 'dns-theme-v4' ); ?></p>
		</fieldset>

		<fieldset class="dns-v4-promo__group" data-promo-event-fields <?php echo $kind['event'] ? '' : 'hidden'; ?>>
			<legend><?php esc_html_e( 'In-store event', 'dns-theme-v4' ); ?></legend>
			<?php $field( 'place', __( 'Where', 'dns-theme-v4' ), 'text', __( 'Optional, e.g. Our Riverton showroom, 120 Main St. Blank = the showrooms picked below. Visitors get an “Add to calendar” button with the start and end times.', 'dns-theme-v4' ) ); ?>
		</fieldset>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'Buttons', 'dns-theme-v4' ); ?></legend>
			<div class="dns-v4-promo__cols">
				<?php
				$field( 'cta_text', __( 'Main button text', 'dns-theme-v4' ), 'text', __( 'Blank = “Claim this offer” (“Save my spot” for events).', 'dns-theme-v4' ) );
				$field( 'cta_link', __( 'Main button link', 'dns-theme-v4' ), 'url', __( 'Blank = scrolls to this promotion’s form, or opens the slide-out form with this promotion filled in when it has none.', 'dns-theme-v4' ) );
				$field( 'cta2_text', __( 'Second button text', 'dns-theme-v4' ), 'text', __( 'Optional, e.g. Shop floor models', 'dns-theme-v4' ) );
				$field( 'cta2_link', __( 'Second button link', 'dns-theme-v4' ), 'url' );
				?>
			</div>
		</fieldset>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'Form', 'dns-theme-v4' ); ?></legend>
			<?php $forms = dns_v4_promotion_gravity_forms(); ?>
			<?php if ( $forms ) : ?>
				<p class="dns-v4-promo__field"><label for="dns-v4-promo-gf"><strong><?php esc_html_e( 'Pick a Gravity Form', 'dns-theme-v4' ); ?></strong></label><br>
					<select id="dns-v4-promo-gf" data-promo-gf>
						<option value=""><?php esc_html_e( '— Choose to fill in the shortcode below —', 'dns-theme-v4' ); ?></option>
						<?php foreach ( $forms as $id => $title ) : ?>
							<option value="<?php echo (int) $id; ?>"><?php echo esc_html( $title ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
			<?php endif; ?>
			<?php
			$default_form = dns_v4_promotion_clean_shortcode( (string) dns_v4_opt( 'promotions_form' ) );
			$field(
				'form',
				__( 'Form shortcode', 'dns-theme-v4' ),
				'text',
				'' !== $default_form
					/* translators: %s: the default form shortcode */
					? sprintf( __( 'Any form plugin’s shortcode, e.g. [gravityform id="3" title="false"]. Write {promotion} where the promotion’s name should go, e.g. field_values="offer={promotion}". Blank = the default promotion form: %s', 'dns-theme-v4' ), $default_form )
					: __( 'Any form plugin’s shortcode, e.g. [gravityform id="3" title="false"]. Write {promotion} where the promotion’s name should go, e.g. field_values="offer={promotion}". Blank = the page form (Theme Settings → Forms & Pop-ups).', 'dns-theme-v4' ),
				' style="font-family:monospace" data-promo-form'
			);
			?>
			<div class="dns-v4-promo__cols">
				<?php
				$field( 'form_title', __( 'Form heading', 'dns-theme-v4' ), 'text', __( 'Blank = “Questions about this offer?”', 'dns-theme-v4' ), ' maxlength="120"' );
				$field( 'form_text', __( 'Text beside the form', 'dns-theme-v4' ), 'textarea', __( 'Optional. Blank = a short note that your local team will get back to them.', 'dns-theme-v4' ) );
				?>
			</div>
			<?php $place = $v( 'form_place', 'bottom' ); ?>
			<p><strong><?php esc_html_e( 'Where the form goes', 'dns-theme-v4' ); ?></strong></p>
			<p class="dns-v4-promo__checks">
				<label><input type="radio" name="dns_v4_promo[form_place]" value="bottom" <?php checked( $place, 'bottom' ); ?>> <?php esc_html_e( 'Full width near the bottom of the page', 'dns-theme-v4' ); ?></label>
				<label><input type="radio" name="dns_v4_promo[form_place]" value="side" <?php checked( $place, 'side' ); ?>> <?php esc_html_e( 'Beside the offer details, under “At a glance”', 'dns-theme-v4' ); ?></label>
				<label><input type="radio" name="dns_v4_promo[form_place]" value="none" <?php checked( $place, 'none' ); ?>> <?php esc_html_e( 'No form (the main button opens the slide-out form)', 'dns-theme-v4' ); ?></label>
			</p>
		</fieldset>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'Where it applies', 'dns-theme-v4' ); ?></legend>
			<?php if ( taxonomy_exists( 'product_cat' ) ) : ?>
				<?php
				$cats  = array_filter( array_map( 'absint', explode( ',', $v( 'cats' ) ) ) );
				$terms = get_terms(
					array(
						'taxonomy'   => 'product_cat',
						'hide_empty' => false,
					)
				);
				?>
				<p><strong><?php esc_html_e( 'Product categories', 'dns-theme-v4' ); ?></strong><br><span class="description"><?php esc_html_e( 'Their models are shown on the promotion page under “Models in this offer”.', 'dns-theme-v4' ); ?></span></p>
				<div class="dns-v4-promo__checks">
					<?php foreach ( is_array( $terms ) ? $terms : array() as $term ) : ?>
						<?php if ( 'uncategorized' === $term->slug ) { continue; } ?>
						<label><input type="checkbox" name="dns_v4_promo[cats][]" value="<?php echo (int) $term->term_id; ?>" <?php checked( in_array( (int) $term->term_id, $cats, true ) ); ?>> <?php echo esc_html( $term->name ); ?></label>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php $rooms = function_exists( 'dns_v4_showrooms' ) ? dns_v4_showrooms() : array(); ?>
			<?php if ( $rooms ) : ?>
				<?php $picked = array_filter( array_map( 'absint', explode( ',', $v( 'showrooms' ) ) ) ); ?>
				<p><strong><?php esc_html_e( 'Showrooms', 'dns-theme-v4' ); ?></strong><br><span class="description"><?php esc_html_e( 'Leave all unticked when the offer is good at every showroom.', 'dns-theme-v4' ); ?></span></p>
				<div class="dns-v4-promo__checks">
					<?php foreach ( $rooms as $room ) : ?>
						<label><input type="checkbox" name="dns_v4_promo[showrooms][]" value="<?php echo (int) $room['id']; ?>" <?php checked( in_array( (int) $room['id'], $picked, true ) ); ?>> <?php echo esc_html( $room['name'] ); ?></label>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</fieldset>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'Look', 'dns-theme-v4' ); ?></legend>
			<p><strong><?php esc_html_e( 'Colour', 'dns-theme-v4' ); ?></strong></p>
			<div class="dns-v4-promo__swatches">
				<?php foreach ( dns_v4_promotion_styles() as $key => $s ) : ?>
					<label class="dns-v4-promo__swatch dns-v4-promo__swatch--<?php echo esc_attr( $key ); ?>"><input type="radio" name="dns_v4_promo[style]" value="<?php echo esc_attr( $key ); ?>" <?php checked( $style, $key ); ?>><span><?php echo esc_html( $s[0] ); ?></span></label>
				<?php endforeach; ?>
			</div>
			<p><strong><?php esc_html_e( 'Layout of the big offer on the Promotions page', 'dns-theme-v4' ); ?></strong><br><span class="description"><?php esc_html_e( 'Only used when this offer is the spotlight. “Site setting” follows Promotions → Settings.', 'dns-theme-v4' ); ?></span></p>
			<p class="dns-v4-promo__cols">
				<?php
				$layout_labels = array(
					'split' => __( 'Column split', 'dns-theme-v4' ),
					'width' => __( 'Width', 'dns-theme-v4' ),
					'rule'  => __( 'Line between columns', 'dns-theme-v4' ),
				);
				foreach ( dns_v4_promotion_layout_choices() as $lk => $lchoices ) :
					$lv = $v( $lk );
					?>
					<label><?php echo esc_html( $layout_labels[ $lk ] ); ?><br>
						<select name="dns_v4_promo[<?php echo esc_attr( $lk ); ?>]">
							<option value=""><?php esc_html_e( 'Site setting', 'dns-theme-v4' ); ?></option>
							<?php foreach ( $lchoices as $ck => $cl ) : ?>
								<option value="<?php echo esc_attr( $ck ); ?>" <?php selected( $lv, $ck ); ?>><?php echo esc_html( $cl ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				<?php endforeach; ?>
			</p>
			<?php
			$check( 'featured', __( 'Spotlight: show it big at the top of the Promotions page', 'dns-theme-v4' ) );
			$check( 'countdown', __( 'Show a live countdown to the end time', 'dns-theme-v4' ), '1' );
			$check( 'tease', __( 'Tease it before it starts: show a “Coming soon” card on the Promotions page (the code stays hidden)', 'dns-theme-v4' ) );
			$check( 'hide_dates', __( 'Hide the date range on the site (the offer still starts and ends on time; the countdown has its own switch above)', 'dns-theme-v4' ) );
			?>
			<p class="description"><?php esc_html_e( 'The main photo (right column) is used on cards and at the top of the promotion page.', 'dns-theme-v4' ); ?></p>
		</fieldset>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'Notification bar', 'dns-theme-v4' ); ?></legend>
			<?php $check( 'bar_on', __( 'Announce it in the notification bar at the top of every page', 'dns-theme-v4' ), '1', __( 'The bar appears at the start time and disappears at the end time.', 'dns-theme-v4' ) ); ?>
			<div data-promo-bar-fields>
				<?php
				$field( 'bar_text', __( 'Bar message', 'dns-theme-v4' ), 'text', __( 'Blank = the title and headline offer, e.g. “Spring Spa Sale — Save up to $2,000”.', 'dns-theme-v4' ), ' maxlength="160"' );
				$field( 'bar_link', __( 'Bar link text', 'dns-theme-v4' ), 'text', __( 'Blank = “See the offer”. The link always opens this promotion.', 'dns-theme-v4' ), ' maxlength="40"' );
				$check( 'bar_button', __( 'Show the link as a button', 'dns-theme-v4' ) );
				?>
				<?php if ( $bar_id && defined( 'DSN_NOTIFICATION_EDIT_SLUG' ) ) : ?>
					<p><a href="<?php echo esc_url( admin_url( 'admin.php?page=' . DSN_NOTIFICATION_EDIT_SLUG . '&notification=' . rawurlencode( $bar_id ) ) ); ?>"><?php esc_html_e( 'Change this bar’s colours and animation', 'dns-theme-v4' ); ?> →</a></p>
				<?php endif; ?>
			</div>
		</fieldset>
	</div>
	<?php
}

/**
 * Save promotion details, then schedule its end and update its bar.
 *
 * @param int $post_id Post ID.
 */
function dns_v4_promotion_save( $post_id ) {
	if ( ! isset( $_POST['dns_v4_promotion_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['dns_v4_promotion_nonce'] ) ), 'dns_v4_promotion' ) ) {
		return;
	}
	// Only the promotion on the form (a sweep may draft another one mid-save).
	if ( ! isset( $_POST['post_ID'] ) || (int) $_POST['post_ID'] !== (int) $post_id ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['dns_v4_promo'] ) ? (array) wp_unslash( $_POST['dns_v4_promo'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.

	$fields = array(
		'start'      => 'datetime',
		'end'        => 'datetime',
		'value'      => 80,
		'subhead'    => 140,
		'badge'      => 30,
		'code'       => 'code',
		'terms'      => 'textarea',
		'place'      => 200,
		'cta_text'   => 40,
		'cta_link'   => 'url',
		'cta2_text'  => 40,
		'cta2_link'  => 'url',
		'cats'       => 'ids',
		'showrooms'  => 'ids',
		'style'      => 'style',
		'featured'   => 'flag',
		'countdown'  => 'flag',
		'tease'      => 'flag',
		'hide_dates' => 'flag',
		'split'      => 'layout',
		'width'      => 'layout',
		'rule'       => 'layout',
		'bar_on'     => 'flag',
		'bar_text'   => 160,
		'bar_link'   => 40,
		'bar_button' => 'flag',
		'form'       => 'shortcode',
		'form_title' => 120,
		'form_text'  => 'textarea',
		'form_place' => 'place',
	);
	foreach ( $fields as $key => $type ) {
		$raw = isset( $in[ $key ] ) ? $in[ $key ] : '';
		if ( 'ids' === $type ) {
			$val = implode( ',', array_filter( array_map( 'absint', (array) $raw ) ) );
		} else {
			$raw = is_array( $raw ) ? '' : trim( (string) $raw );
			switch ( $type ) {
				case 'datetime':
					$val = preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $raw ) ? $raw : '';
					break;
				case 'style':
					$val = array_key_exists( $raw, dns_v4_promotion_styles() ) ? $raw : 'ink';
					break;
				case 'code':
					$val = mb_substr( strtoupper( preg_replace( '/[^A-Za-z0-9_\-]/', '', $raw ) ), 0, 40 );
					break;
				case 'textarea':
					$val = mb_substr( sanitize_textarea_field( $raw ), 0, 3000 );
					break;
				case 'url':
					$val = esc_url_raw( $raw );
					break;
				case 'flag':
					$val = '1' === $raw ? '1' : '0';
					break;
				case 'shortcode':
					$val = dns_v4_promotion_clean_shortcode( $raw );
					break;
				case 'layout':
					$lc  = dns_v4_promotion_layout_choices();
					$val = isset( $lc[ $key ][ $raw ] ) ? $raw : '';
					break;
				case 'place':
					$val = in_array( $raw, array( 'bottom', 'side', 'none' ), true ) ? $raw : 'bottom';
					break;
				default:
					$val = mb_substr( sanitize_text_field( $raw ), 0, (int) $type );
			}
		}
		if ( '' === $val ) {
			delete_post_meta( $post_id, '_dns_v4_promo_' . $key );
		} else {
			update_post_meta( $post_id, '_dns_v4_promo_' . $key, $val );
		}
	}
	// The kind is a term (Promotions → Kinds); 0 or a deleted kind = none.
	$kind = isset( $in['kind'] ) ? absint( $in['kind'] ) : 0;
	$kind = $kind && term_exists( $kind, DNS_V4_PROMO_KIND_TAX ) ? array( $kind ) : array();
	wp_set_object_terms( $post_id, $kind, DNS_V4_PROMO_KIND_TAX );
	dns_v4_promotion_store_times( $post_id );
}
add_action( 'save_post_' . DNS_V4_PROMO_CPT, 'dns_v4_promotion_save' );

/**
 * Turn the saved start/end into timestamps (for queries and timers).
 *
 * @param int $post_id Promotion.
 */
function dns_v4_promotion_store_times( $post_id ) {
	foreach ( array( 'start', 'end' ) as $key ) {
		$ts = dns_v4_promotion_ts( get_post_meta( $post_id, '_dns_v4_promo_' . $key, true ), 'end' === $key );
		if ( $ts ) {
			update_post_meta( $post_id, '_dns_v4_promo_' . $key . '_ts', $ts );
		} else {
			delete_post_meta( $post_id, '_dns_v4_promo_' . $key . '_ts' );
		}
	}
}

// After every save (editor, quick edit, the automatic end): schedule the end
// and bring the notification bar in step.
add_action(
	'save_post_' . DNS_V4_PROMO_CPT,
	function ( $post_id, $post ) {
		if ( wp_is_post_revision( $post_id ) || 'auto-draft' === $post->post_status ) {
			return;
		}
		wp_clear_scheduled_hook( 'dns_v4_promotion_expire', array( (int) $post_id ) );
		$end = (int) get_post_meta( $post_id, '_dns_v4_promo_end_ts', true );
		if ( 'publish' === $post->post_status && $end ) {
			if ( $end <= time() ) {
				dns_v4_promotion_expire( $post_id );
				return; // Saved again as a draft, which syncs the bar.
			}
			wp_schedule_single_event( $end, 'dns_v4_promotion_expire', array( (int) $post_id ) );
		}
		if ( 'publish' === $post->post_status ) {
			delete_post_meta( $post_id, '_dns_v4_promo_ended' );
		}
		dns_v4_promotion_sync_bar( $post_id );
	},
	20,
	2
);

// Admin list: what's running, when, and whether it has a bar.
add_filter(
	'manage_' . DNS_V4_PROMO_CPT . '_posts_columns',
	function ( $cols ) {
		$out = array();
		foreach ( $cols as $key => $label ) {
			if ( 'date' === $key ) {
				continue;
			}
			$out[ $key ] = $label;
			if ( 'title' === $key ) {
				$out['dns_v4_promo_state'] = __( 'Status', 'dns-theme-v4' );
				$out['dns_v4_promo_runs']  = __( 'Runs', 'dns-theme-v4' );
				$out['dns_v4_promo_kind']  = __( 'Kind', 'dns-theme-v4' );
				$out['dns_v4_promo_bar']   = __( 'Bar', 'dns-theme-v4' );
			}
		}
		return $out;
	}
);
add_action(
	'manage_' . DNS_V4_PROMO_CPT . '_posts_custom_column',
	function ( $col, $post_id ) {
		$promo = dns_v4_promotion( $post_id );
		if ( ! $promo ) {
			return;
		}
		switch ( $col ) {
			case 'dns_v4_promo_state':
				$labels = array(
					'running'  => __( 'Running', 'dns-theme-v4' ),
					'upcoming' => __( 'Scheduled', 'dns-theme-v4' ),
					'ended'    => __( 'Ended', 'dns-theme-v4' ),
					'draft'    => __( 'Not published', 'dns-theme-v4' ),
				);
				echo '<span class="dns-v4-promo-pill dns-v4-promo-pill--' . esc_attr( $promo['state'] ) . '">' . esc_html( $labels[ $promo['state'] ] ) . '</span>';
				if ( 'running' === $promo['state'] && $promo['end'] ) {
					echo '<br><span class="description">' . esc_html( dns_v4_promotion_left( $promo ) ) . '</span>';
				}
				break;
			case 'dns_v4_promo_runs':
				$dates = dns_v4_promotion_dates( $promo );
				echo esc_html( $dates ? $dates : __( 'No dates', 'dns-theme-v4' ) );
				break;
			case 'dns_v4_promo_kind':
				echo esc_html( $promo['kind_label'] );
				if ( $promo['featured'] ) {
					echo '<br><span class="description">' . esc_html__( 'Spotlight', 'dns-theme-v4' ) . '</span>';
				}
				break;
			case 'dns_v4_promo_bar':
				$bar = (string) get_post_meta( $post_id, '_dns_v4_promo_bar', true );
				if ( $bar && defined( 'DSN_NOTIFICATION_EDIT_SLUG' ) ) {
					echo '<a href="' . esc_url( admin_url( 'admin.php?page=' . DSN_NOTIFICATION_EDIT_SLUG . '&notification=' . rawurlencode( $bar ) ) ) . '">' . esc_html__( 'Yes', 'dns-theme-v4' ) . '</a>';
				} else {
					echo '<span aria-hidden="true">—</span><span class="screen-reader-text">' . esc_html__( 'No', 'dns-theme-v4' ) . '</span>';
				}
				break;
		}
	},
	10,
	2
);

add_action(
	'admin_enqueue_scripts',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || DNS_V4_PROMO_CPT !== $screen->post_type ) {
			return;
		}
		wp_add_inline_style( 'wp-admin', dns_v4_promotion_admin_css() );
		if ( 'post' === $screen->base ) {
			wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
			wp_localize_script(
				'dns-v4-admin',
				'DnsV4Promo',
				array(
					'noDates'  => __( 'No dates set: it shows as soon as it’s published and until you unpublish it.', 'dns-theme-v4' ),
					/* translators: %s: how long, e.g. 3 days */
					'runs'     => __( 'Runs for %s.', 'dns-theme-v4' ),
					'running'  => __( 'Running now.', 'dns-theme-v4' ),
					/* translators: %s: how long, e.g. 3 days */
					'startsIn' => __( 'Starts in %s.', 'dns-theme-v4' ),
					/* translators: %s: how long, e.g. 3 days */
					'endsIn'   => __( 'Ends in %s.', 'dns-theme-v4' ),
					'ended'    => __( 'The end time has passed: it will be saved as a draft. Set a later end time to publish it.', 'dns-theme-v4' ),
					'order'    => __( 'The end time is before the start time.', 'dns-theme-v4' ),
					/* translators: %d: number of days */
					'days'     => _n_noop( '%d day', '%d days', 'dns-theme-v4' ),
					/* translators: %d: number of hours */
					'hours'    => _n_noop( '%d hour', '%d hours', 'dns-theme-v4' ),
				)
			);
		}
	}
);

/**
 * Admin styles for the promotion screens (one small block, no extra file).
 *
 * @return string
 */
function dns_v4_promotion_admin_css() {
	return '.dns-v4-promo__group{border:1px solid #dcdcde;border-radius:6px;padding:4px 16px 8px;margin:0 0 16px}'
		. '.dns-v4-promo__group legend{font-weight:600;font-size:14px;padding:0 6px}'
		. '.dns-v4-promo__cols{display:grid;gap:0 20px;grid-template-columns:repeat(auto-fit,minmax(240px,1fr))}'
		. '.dns-v4-promo__quick{display:flex;flex-wrap:wrap;align-items:center;gap:6px}'
		. '.dns-v4-promo__status{font-weight:600;margin:8px 0}.dns-v4-promo__status.is-warn{color:#b32d2e}'
		. '.dns-v4-promo__checks{display:flex;flex-wrap:wrap;gap:6px 18px;margin-bottom:12px}'
		. '.dns-v4-promo__swatches{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:8px}'
		. '.dns-v4-promo__swatch{display:flex;align-items:center;gap:6px;border:1px solid #c3c4c7;border-radius:6px;padding:8px 12px;cursor:pointer}'
		. '.dns-v4-promo__swatch span::before{content:"";display:inline-block;width:14px;height:14px;border-radius:3px;margin-right:6px;vertical-align:-2px;border:1px solid #0002}'
		. '.dns-v4-promo__swatch--ink span::before{background:#1d2327}.dns-v4-promo__swatch--primary span::before{background:var(--wp-admin-theme-color,#2271b1)}.dns-v4-promo__swatch--light span::before{background:#f6f7f7}'
		. '.dns-v4-promo-pill{display:inline-block;border-radius:99px;padding:2px 10px;font-size:12px;font-weight:600;background:#f0f0f1;color:#3c434a}'
		. '.dns-v4-promo-pill--running{background:#d1f0dc;color:#0a5c2c}.dns-v4-promo-pill--upcoming{background:#dbe9fb;color:#0a3d7a}.dns-v4-promo-pill--ended{background:#fbe2e2;color:#8a1f1f}'
		. '.column-dns_v4_promo_state{width:130px}.column-dns_v4_promo_bar{width:50px}'
		. '.dns-v4-kind-icons{display:flex;flex-wrap:wrap;gap:6px;max-width:560px}.dns-v4-kind-icons label{display:block}'
		. '.dns-v4-kind-icons input{position:absolute;opacity:0}.dns-v4-kind-icons label>span{display:grid;place-items:center;width:40px;height:40px;border:1px solid #c3c4c7;border-radius:6px;background:#fff;cursor:pointer}'
		. '.dns-v4-kind-icons input:checked+span{border-color:#2271b1;box-shadow:0 0 0 2px #2271b1;color:#2271b1}.dns-v4-kind-icons input:focus-visible+span{outline:2px solid #2271b1;outline-offset:2px}'
		. '.dns-v4-kind-icons svg,.column-dns_v4_kind_icon svg{width:20px;height:20px}.column-dns_v4_kind_icon{width:36px}.column-dns_v4_kind_order{width:110px}';
}

// A promotion published with an end time already past is saved as a draft
// (with a note saying why) instead of going live for a split second.
add_filter(
	'wp_insert_post_data',
	function ( $data, $postarr ) {
		if ( DNS_V4_PROMO_CPT !== $data['post_type'] || ! in_array( $data['post_status'], array( 'publish', 'future' ), true ) ) {
			return $data;
		}
		if ( empty( $postarr['ID'] ) || ! isset( $_POST['dns_v4_promotion_nonce'], $_POST['post_ID'] ) || (int) $_POST['post_ID'] !== (int) $postarr['ID'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified on save; this only reads the posted end time.
			return $data;
		}
		$end = isset( $_POST['dns_v4_promo']['end'] ) ? dns_v4_promotion_ts( sanitize_text_field( wp_unslash( $_POST['dns_v4_promo']['end'] ) ), true ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( $end && $end <= time() ) {
			$data['post_status'] = 'draft';
			set_transient( 'dns_v4_promo_past_' . get_current_user_id(), 1, MINUTE_IN_SECONDS );
		}
		return $data;
	},
	10,
	2
);

add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || DNS_V4_PROMO_CPT !== $screen->post_type || ! get_transient( 'dns_v4_promo_past_' . get_current_user_id() ) ) {
			return;
		}
		delete_transient( 'dns_v4_promo_past_' . get_current_user_id() );
		echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html__( 'The end time has already passed, so this promotion was saved as a draft. Set a later end time to publish it.', 'dns-theme-v4' ) . '</p></div>';
	}
);

// ── Add to calendar (events) ──────────────────────────────────────────────────

// ?ics=1 on an event's page downloads it as a calendar file.
add_action(
	'template_redirect',
	function () {
		if ( ! isset( $_GET['ics'] ) || ! is_singular( DNS_V4_PROMO_CPT ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$promo = dns_v4_promotion( get_queried_object_id() );
		if ( ! $promo || ! $promo['start'] || 'ended' === $promo['state'] ) {
			return;
		}
		$end   = $promo['end'] ? $promo['end'] : $promo['start'] + 2 * HOUR_IN_SECONDS;
		$where = dns_v4_promotion_where( $promo );
		$esc   = function ( $s ) {
			return str_replace( array( '\\', ';', ',', "\r", "\n" ), array( '\\\\', '\;', '\,', '', '\n' ), wp_strip_all_tags( html_entity_decode( (string) $s, ENT_QUOTES, 'UTF-8' ) ) );
		};
		$lines = array(
			'BEGIN:VCALENDAR',
			'VERSION:2.0',
			'PRODID:-//DesignStudio v4//Promotions//EN',
			'BEGIN:VEVENT',
			'UID:promo-' . $promo['id'] . '@' . wp_parse_url( home_url(), PHP_URL_HOST ),
			'DTSTAMP:' . gmdate( 'Ymd\THis\Z' ),
			'DTSTART:' . gmdate( 'Ymd\THis\Z', $promo['start'] ),
			'DTEND:' . gmdate( 'Ymd\THis\Z', $end ),
			'SUMMARY:' . $esc( $promo['title'] . ' — ' . get_bloginfo( 'name' ) ),
			'DESCRIPTION:' . $esc( trim( $promo['value'] . ' ' . $promo['subhead'] ) . ' ' . $promo['url'] ),
			'LOCATION:' . $esc( $where ),
			'URL:' . $promo['url'],
			'END:VEVENT',
			'END:VCALENDAR',
		);
		nocache_headers();
		header( 'Content-Type: text/calendar; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( get_post_field( 'post_name', $promo['id'] ) ) . '.ics"' );
		echo implode( "\r\n", $lines ) . "\r\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- calendar file, values escaped for iCalendar above.
		exit;
	},
	4
);

/**
 * Where an event happens: its own "Where", else the showrooms' addresses.
 *
 * @param array $promo dns_v4_promotion() data.
 * @return string
 */
function dns_v4_promotion_where( $promo ) {
	if ( $promo['place'] ) {
		return $promo['place'];
	}
	$rooms = dns_v4_promotion_showrooms( $promo );
	if ( 1 === count( $rooms ) ) {
		return trim( $rooms[0]['name'] . ( $rooms[0]['address'] ? ', ' . $rooms[0]['address'] : '' ) );
	}
	return '';
}

// ── SEO: descriptions and structured data ─────────────────────────────────────

/**
 * Meta description for a Promotions page.
 *
 * @return string
 */
function dns_v4_promotion_description() {
	if ( is_tax( DNS_V4_PROMO_KIND_TAX ) ) {
		$text = trim( wp_strip_all_tags( (string) term_description() ) );
		return wp_html_excerpt( '' !== $text ? $text : (string) dns_v4_opt( 'promotions_intro' ), 155, '…' );
	}
	if ( is_post_type_archive( DNS_V4_PROMO_CPT ) ) {
		return wp_html_excerpt( (string) dns_v4_opt( 'promotions_intro' ), 155, '…' );
	}
	$promo = dns_v4_promotion( get_queried_object_id() );
	if ( ! $promo ) {
		return '';
	}
	$text = $promo['excerpt'] ? $promo['excerpt'] : trim( $promo['value'] . '. ' . $promo['subhead'] );
	$when = $promo['hide_dates'] ? '' : dns_v4_promotion_dates( $promo );
	return wp_html_excerpt( trim( $text . ( $when ? ' ' . $when . '.' : '' ) ), 155, '…' );
}

add_filter(
	'wpseo_metadesc',
	function ( $desc ) {
		$own = dns_v4_is_promotion_page() ? dns_v4_promotion_description() : '';
		return '' !== $own ? $own : $desc;
	},
	20
);

add_action(
	'wp_head',
	function () {
		if ( dns_v4_is_promotion_page() && ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) ) {
			$desc = dns_v4_promotion_description();
			if ( '' !== $desc ) {
				echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
			}
		}
	},
	2
);

/**
 * A promotion as a schema.org SaleEvent (or Event for in-store events),
 * with the offer and where it applies.
 *
 * @param array $promo dns_v4_promotion() data.
 * @return array
 */
function dns_v4_promotion_schema( $promo ) {
	$rooms  = dns_v4_promotion_showrooms( $promo );
	$places = array();
	foreach ( $rooms as $room ) {
		$places[] = function_exists( 'dns_v4_location_schema' ) ? dns_v4_location_schema( $room ) : array( '@type' => 'Place', 'name' => $room['name'] );
	}
	if ( $promo['place'] ) {
		$places = array(
			array(
				'@type'   => 'Place',
				'name'    => $promo['place'],
				'address' => $promo['place'],
			),
		);
	}
	$offer = array_filter(
		array(
			'@type'         => 'Offer',
			'name'          => $promo['value'],
			'description'   => $promo['subhead'],
			'url'           => $promo['url'],
			'validFrom'     => $promo['start'] ? wp_date( 'c', $promo['start'] ) : '',
			'validThrough'  => $promo['end'] ? wp_date( 'c', $promo['end'] ) : '',
			'availability'  => 'https://schema.org/InStock',
			'offeredBy'     => array(
				'@type' => 'Organization',
				'name'  => get_bloginfo( 'name' ),
				'url'   => home_url( '/' ),
			),
		)
	);
	$event = array(
		'@type'               => $promo['is_event'] ? 'Event' : 'SaleEvent',
		'name'                => $promo['title'],
		'url'                 => $promo['url'],
		'description'         => $promo['excerpt'] ? $promo['excerpt'] : trim( $promo['value'] . '. ' . $promo['subhead'] ),
		'startDate'           => wp_date( 'c', $promo['start'] ? $promo['start'] : (int) get_post_time( 'U', true, $promo['id'] ) ),
		'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
		'eventStatus'         => 'https://schema.org/EventScheduled',
		'organizer'           => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
		'offers'              => $offer,
	);
	if ( $promo['end'] ) {
		$event['endDate'] = wp_date( 'c', $promo['end'] );
	}
	if ( $places ) {
		$event['location'] = 1 === count( $places ) ? $places[0] : $places;
	}
	if ( $promo['thumb'] ) {
		$event['image'] = wp_get_attachment_image_url( $promo['thumb'], 'large' );
	}
	return array_filter( $event );
}

add_action(
	'wp_head',
	function () {
		if ( ! dns_v4_is_promotion_page() ) {
			return;
		}
		$graph = array();
		$crumb = array(
			array(
				'name' => __( 'Home', 'dns-theme-v4' ),
				'url'  => home_url( '/' ),
			),
			array(
				'name' => dns_v4_promotions_label(),
				'url'  => get_post_type_archive_link( DNS_V4_PROMO_CPT ),
			),
		);
		if ( is_post_type_archive( DNS_V4_PROMO_CPT ) || is_tax( DNS_V4_PROMO_KIND_TAX ) ) {
			$items = array();
			$kind  = is_tax( DNS_V4_PROMO_KIND_TAX ) ? get_queried_object() : null;
			if ( $kind ) {
				$crumb[] = array(
					'name' => $kind->name,
					'url'  => get_term_link( $kind ),
				);
			}
			$list_promos = dns_v4_promotions();
			foreach ( $list_promos as $promo ) {
				if ( $kind && (int) $promo['kind_id'] !== (int) $kind->term_id ) {
					continue;
				}
				$i = count( $items );
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'item'     => dns_v4_promotion_schema( $promo ),
				);
			}
			if ( $items ) {
				$graph[] = array(
					'@type'           => 'ItemList',
					'name'            => dns_v4_promotions_label(),
					'itemListElement' => $items,
				);
			}
		} else {
			$promo = dns_v4_promotion( get_queried_object_id() );
			if ( ! $promo ) {
				return;
			}
			$graph[] = dns_v4_promotion_schema( $promo );
			$crumb[] = array(
				'name' => $promo['title'],
				'url'  => $promo['url'],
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
