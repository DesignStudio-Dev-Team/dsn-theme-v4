<?php
/**
 * Portfolio: customers' stories and photos of the work the dealer did for
 * them (an "owner story" for a hot tub, a pool build, an installation…).
 * Unique to each dealer — never syndicated — so each story is a page that
 * search engines and AI assistants can cite for "best hot tub store / pool
 * builder near [town]".
 *
 * - Turned on, named and given its web address under DesignStudio v4
 *   Theme Settings → Content Types (off by default). Stories are kept when it's off.
 * - Post type `owner_story` at /{slug}/{product}-owner-in-{town}/ (the
 *   customer's first name can lead the address), archive at /{slug}/, and
 *   a page per town at /{slug}/town/{town}/ (town only, never an address).
 * - Fields: customer name as shown, town, state, product, extra photos,
 *   video link, plus the private email and permission of a submission.
 * - "Share Your Story" page (page-templates/portfolio-share.php): customers
 *   send their story and photos; each becomes a PENDING story to review.
 * - Review structured data for the business, written by a named local
 *   customer, on every story.
 *
 * The internal names (owner_story, os_town, _os_*) match the Lakeland
 * theme's Owner Stories, so a site moving to this theme keeps its stories.
 * Markup: template-parts/portfolio/*, archive-owner_story.php,
 * single-owner_story.php, taxonomy-os_town.php; JS: assets/js/portfolio.js.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_PORTFOLIO_CPT', 'owner_story' );
define( 'DNS_V4_PORTFOLIO_TAX', 'os_town' );
define( 'DNS_V4_PORTFOLIO_SHARE_TEMPLATE', 'page-templates/portfolio-share.php' );

// ── Settings ──────────────────────────────────────────────────────────────────

/**
 * Is the Portfolio turned on?
 *
 * @return bool
 */
function dns_v4_portfolio_enabled() {
	return (bool) dns_v4_opt( 'portfolio_enabled' );
}

/**
 * The Portfolio's name as shown on the site.
 *
 * @param string $which 'name' (e.g. Portfolio, Owner Stories) or 'singular' (e.g. Story).
 * @return string
 */
function dns_v4_portfolio_label( $which = 'name' ) {
	$value = trim( (string) dns_v4_opt( 'singular' === $which ? 'portfolio_singular' : 'portfolio_name' ) );
	if ( '' !== $value ) {
		return $value;
	}
	return 'singular' === $which ? __( 'Story', 'dns-theme-v4' ) : __( 'Portfolio', 'dns-theme-v4' );
}

/**
 * The Portfolio's web address (e.g. portfolio, owner-stories, our-work).
 *
 * @return string
 */
function dns_v4_portfolio_slug() {
	$slug = trim( sanitize_title( (string) dns_v4_opt( 'portfolio_slug' ) ), '-' );
	return '' !== $slug ? $slug : 'portfolio';
}

// ── Post type + town taxonomy ─────────────────────────────────────────────────

add_action(
	'init',
	function () {
		$slug = dns_v4_portfolio_slug();
		// Rewrite rules follow the switch and the web address, so neither needs "Save permalinks".
		$flag = DNS_V4_VERSION . '-pf1-' . ( dns_v4_portfolio_enabled() ? $slug : 'off' );
		if ( dns_v4_portfolio_enabled() ) {
			$name     = dns_v4_portfolio_label();
			$singular = dns_v4_portfolio_label( 'singular' );
			register_post_type(
				DNS_V4_PORTFOLIO_CPT,
				array(
					'labels'        => array(
						'name'               => $name,
						'singular_name'      => $singular,
						'menu_name'          => $name,
						/* translators: %s: name for one portfolio item, e.g. Story */
						'add_new_item'       => sprintf( __( 'Add New %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: name for one portfolio item, e.g. Story */
						'edit_item'          => sprintf( __( 'Edit %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: name for one portfolio item, e.g. Story */
						'view_item'          => sprintf( __( 'View %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: portfolio name, e.g. Portfolio */
						'all_items'          => sprintf( __( 'All %s', 'dns-theme-v4' ), $name ),
						'not_found'          => __( 'Nothing here yet.', 'dns-theme-v4' ),
						'featured_image'     => __( 'Main photo', 'dns-theme-v4' ),
						'set_featured_image' => __( 'Set main photo', 'dns-theme-v4' ),
					),
					'public'        => true,
					'show_in_rest'  => true,
					'has_archive'   => $slug,
					'rewrite'       => array(
						'slug'       => $slug,
						'with_front' => false,
					),
					'menu_icon'     => 'dashicons-format-gallery',
					'menu_position' => 22,
					'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				)
			);
			register_taxonomy(
				DNS_V4_PORTFOLIO_TAX,
				DNS_V4_PORTFOLIO_CPT,
				array(
					'labels'            => array(
						'name'          => __( 'Towns', 'dns-theme-v4' ),
						'singular_name' => __( 'Town', 'dns-theme-v4' ),
						'all_items'     => __( 'All towns', 'dns-theme-v4' ),
						'edit_item'     => __( 'Edit town', 'dns-theme-v4' ),
						'add_new_item'  => __( 'Add new town', 'dns-theme-v4' ),
					),
					'public'            => true,
					'hierarchical'      => false,
					'show_in_rest'      => true,
					'show_admin_column' => true,
					// Filled from the Town field on each story.
					'meta_box_cb'       => false,
					'rewrite'           => array(
						'slug'       => $slug . '/town',
						'with_front' => false,
					),
				)
			);
		}
		if ( get_option( 'dns_v4_portfolio_rewrite' ) !== $flag ) {
			flush_rewrite_rules( false );
			update_option( 'dns_v4_portfolio_rewrite', $flag );
		}
	}
);

// The story address rules (/{slug}/x/y attachments) would swallow /{slug}/town/{town}/: town rules go first.
add_filter(
	'rewrite_rules_array',
	function ( $rules ) {
		$base = dns_v4_portfolio_slug() . '/town/';
		$top  = array();
		foreach ( $rules as $regex => $query ) {
			if ( 0 === strpos( $regex, $base ) ) {
				$top[ $regex ] = $query;
				unset( $rules[ $regex ] );
			}
		}
		return $top + $rules;
	}
);

// Archive and town pages: 12 stories a page, newest first.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( DNS_V4_PORTFOLIO_CPT ) || $query->is_tax( DNS_V4_PORTFOLIO_TAX ) ) ) {
			$query->set( 'posts_per_page', 12 );
		}
	}
);

// ── Data ──────────────────────────────────────────────────────────────────────

/**
 * Is this request one of the Portfolio pages (including Share Your Story)?
 *
 * @return bool
 */
function dns_v4_is_portfolio_page() {
	return dns_v4_portfolio_enabled() && ( is_singular( DNS_V4_PORTFOLIO_CPT ) || is_post_type_archive( DNS_V4_PORTFOLIO_CPT ) || is_tax( DNS_V4_PORTFOLIO_TAX ) || is_page_template( DNS_V4_PORTFOLIO_SHARE_TEMPLATE ) );
}

/**
 * Everything the templates need about a story.
 *
 * @param int|WP_Post $post Story.
 * @return array Empty when it doesn't exist.
 */
function dns_v4_story( $post ) {
	static $cache = array();
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$id = (int) $post->ID;
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}
	$name    = trim( (string) get_post_meta( $id, '_os_name', true ) );
	$town    = trim( (string) get_post_meta( $id, '_os_town', true ) );
	$state   = trim( (string) get_post_meta( $id, '_os_state', true ) );
	$gallery = array_values( array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $id, '_os_gallery', true ) ) ) ) );
	$text    = trim( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
	$term    = '' !== $town ? get_term_by( 'name', $town, DNS_V4_PORTFOLIO_TAX ) : false;
	$town_url = $term ? get_term_link( $term ) : '';

	$cache[ $id ] = array(
		'id'       => $id,
		'url'      => get_permalink( $id ),
		'title'    => get_the_title( $id ),
		'name'     => '' !== $name ? $name : get_the_title( $id ),
		'town'     => $town,
		'state'    => $state,
		'place'    => '' !== $town ? ( '' !== $state ? $town . ', ' . $state : $town ) : '',
		'model'    => trim( (string) get_post_meta( $id, '_os_model', true ) ),
		'video'    => trim( (string) get_post_meta( $id, '_os_video', true ) ),
		'gallery'  => $gallery,
		'thumb'    => has_post_thumbnail( $id ) ? (int) get_post_thumbnail_id( $id ) : ( $gallery ? $gallery[0] : 0 ),
		// The card quote: the Excerpt box, else the start of the story — 45 words, about 8 lines on a card.
		'excerpt'  => wp_trim_words( has_excerpt( $id ) ? wp_strip_all_tags( get_the_excerpt( $id ) ) : $text, 45, '…' ),
		'short'    => wp_trim_words( has_excerpt( $id ) ? wp_strip_all_tags( get_the_excerpt( $id ) ) : $text, 26, '…' ),
		'town_url' => is_wp_error( $town_url ) ? '' : $town_url,
		// The customer's own photo, shown round beside their name (0 = their initial instead).
		'avatar'   => (int) get_post_meta( $id, '_dns_v4_story_avatar', true ),
	);
	return $cache[ $id ];
}

/**
 * A customer's avatar beside their name: their photo, or — like Google
 * reviews — the first letter of their name on a coloured circle. The name is
 * printed right next to it, so it's hidden from screen readers.
 *
 * @param string $name   Customer name as shown.
 * @param int    $avatar Attachment ID (0 = none).
 * @param string $size   Tailwind size classes for the circle.
 * @return string HTML.
 */
function dns_v4_story_avatar( $name, $avatar = 0, $size = 'h-11 w-11 text-lg' ) {
	$classes = 'grid shrink-0 place-items-center overflow-hidden rounded-full ' . $size;
	if ( $avatar && wp_attachment_is_image( $avatar ) ) {
		return '<span class="' . esc_attr( $classes . ' bg-surface ring-2 ring-white shadow-soft' ) . '" aria-hidden="true">' . wp_get_attachment_image( $avatar, 'thumbnail', false, array( 'class' => 'h-full w-full object-cover', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ) . '</span>';
	}
	// The first letter (skipping "The ", so "The Andersons" is A), upper case.
	$clean  = trim( preg_replace( '/^the\s+/i', '', wp_strip_all_tags( (string) $name ) ) );
	$letter = '' !== $clean ? mb_strtoupper( mb_substr( $clean, 0, 1 ) ) : '?';
	// Same name, same colour; each pair is readable by construction (theme tokens).
	$tones  = array( 'bg-primary text-white', 'bg-accent text-on-accent', 'bg-ink text-white' );
	$tone   = $tones[ abs( crc32( mb_strtolower( $clean ) ) ) % count( $tones ) ];
	return '<span class="' . esc_attr( $classes . ' font-display font-semibold leading-none ' . $tone ) . '" aria-hidden="true">' . esc_html( $letter ) . '</span>';
}

/**
 * Published stories, random by default.
 *
 * @param int    $count   How many.
 * @param int[]  $exclude IDs to leave out.
 * @param string $orderby 'rand' or 'date'.
 * @return WP_Post[]
 */
function dns_v4_portfolio_stories( $count = 3, $exclude = array(), $orderby = 'rand' ) {
	if ( ! dns_v4_portfolio_enabled() ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'        => DNS_V4_PORTFOLIO_CPT,
			'post_status'      => 'publish',
			'numberposts'      => $count,
			'orderby'          => $orderby,
			'post__not_in'     => array_map( 'absint', (array) $exclude ),
			'suppress_filters' => false,
		)
	);
}

/**
 * The Share Your Story page (the page using its template), if any.
 *
 * @return string URL, empty when there is no such page.
 */
function dns_v4_portfolio_share_url() {
	static $url = null;
	if ( null === $url ) {
		$pages = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
				'numberposts'      => 1,
				'fields'           => 'ids',
				'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'       => DNS_V4_PORTFOLIO_SHARE_TEMPLATE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				'suppress_filters' => false,
			)
		);
		$url   = $pages ? get_permalink( $pages[0] ) : '';
	}
	return $url;
}

/**
 * The web address a story gets from its fields: "{product}-owner-in-{town}",
 * led by the customer's first name when that option is on. Names aren't in
 * the address by default.
 *
 * @param int $post_id Story.
 * @return string Slug, empty when there's nothing to build it from.
 */
function dns_v4_story_slug( $post_id ) {
	$model = trim( (string) get_post_meta( $post_id, '_os_model', true ) );
	$town  = trim( (string) get_post_meta( $post_id, '_os_town', true ) );
	if ( '' !== $model && '' !== $town ) {
		/* translators: Web address of a portfolio story. 1: product, e.g. Limelight Pulse, 2: town */
		$text = sprintf( _x( '%1$s owner in %2$s', 'portfolio URL', 'dns-theme-v4' ), $model, $town );
	} elseif ( '' !== $model ) {
		/* translators: Web address of a portfolio story. %s: product, e.g. Limelight Pulse */
		$text = sprintf( _x( '%s owner', 'portfolio URL', 'dns-theme-v4' ), $model );
	} elseif ( '' !== $town ) {
		/* translators: Web address of a portfolio story. %s: town */
		$text = sprintf( _x( 'owner in %s', 'portfolio URL', 'dns-theme-v4' ), $town );
	} else {
		return '';
	}
	$name = trim( (string) get_post_meta( $post_id, '_os_name', true ) );
	if ( dns_v4_opt( 'portfolio_url_name' ) && '' !== $name ) {
		$first = preg_split( '/\s+/', $name );
		$text  = $first[0] . ' ' . $text;
	}
	return sanitize_title( $text );
}

/**
 * Give a story its address from its fields — unless someone typed their own
 * address in the editor (the one WordPress makes from the title, or the one
 * this function set last time, are replaced).
 *
 * @param int $post_id Story.
 */
function dns_v4_story_apply_slug( $post_id ) {
	$post = get_post( $post_id );
	$auto = dns_v4_story_slug( $post_id );
	if ( ! $post || '' === $auto ) {
		return;
	}
	$base    = function ( $s ) {
		return preg_replace( '/-\d+$/', '', (string) $s );
	};
	$current = $base( $post->post_name );
	$ours    = array( '', $base( get_post_meta( $post_id, '_os_auto_slug', true ) ), $base( sanitize_title( $post->post_title ) ), $auto );
	if ( ! in_array( $current, $ours, true ) ) {
		return;
	}
	$slug = wp_unique_post_slug( $auto, $post_id, 'publish', $post->post_type, 0 );
	update_post_meta( $post_id, '_os_auto_slug', $auto );
	if ( $slug !== $post->post_name ) {
		remove_action( 'save_post_' . DNS_V4_PORTFOLIO_CPT, 'dns_v4_portfolio_save' );
		wp_update_post(
			array(
				'ID'        => $post_id,
				'post_name' => $slug,
			)
		);
		add_action( 'save_post_' . DNS_V4_PORTFOLIO_CPT, 'dns_v4_portfolio_save' );
	}
}

/**
 * Keep the story's town page (taxonomy) in step with its Town field.
 *
 * @param int $post_id Story.
 */
function dns_v4_story_sync_town( $post_id ) {
	$town = trim( (string) get_post_meta( $post_id, '_os_town', true ) );
	wp_set_object_terms( $post_id, '' === $town ? array() : array( $town ), DNS_V4_PORTFOLIO_TAX );
}

// ── Admin: story details ──────────────────────────────────────────────────────

add_action(
	'add_meta_boxes',
	function () {
		if ( dns_v4_portfolio_enabled() ) {
			// Say what the Excerpt box is for: it is the short quote on the cards.
			remove_meta_box( 'postexcerpt', DNS_V4_PORTFOLIO_CPT, 'normal' );
			add_meta_box( 'postexcerpt', __( 'Short quote for the cards', 'dns-theme-v4' ), 'post_excerpt_meta_box', DNS_V4_PORTFOLIO_CPT, 'normal', 'default' );
			/* translators: %s: name for one portfolio item, e.g. Story */
			add_meta_box( 'dns_v4_story', sprintf( __( '%s details', 'dns-theme-v4' ), dns_v4_portfolio_label( 'singular' ) ), 'dns_v4_portfolio_meta_box', DNS_V4_PORTFOLIO_CPT, 'normal', 'high' );
		}
	}
);

/**
 * Render the story details box.
 *
 * @param WP_Post $post Story.
 */
function dns_v4_portfolio_meta_box( $post ) {
	wp_nonce_field( 'dns_v4_story', 'dns_v4_story_nonce' );
	$get     = function ( $key ) use ( $post ) {
		return (string) get_post_meta( $post->ID, $key, true );
	};
	$ids     = array_values( array_filter( array_map( 'absint', explode( ',', $get( '_os_gallery' ) ) ) ) );
	$fields  = array(
		'_os_name'  => array( __( 'Customer name, as shown', 'dns-theme-v4' ), __( 'e.g. “Megan R.” or “The Andersons”', 'dns-theme-v4' ), 'text' ),
		'_os_model' => array( __( 'Product', 'dns-theme-v4' ), __( 'e.g. Limelight® Pulse, 16×32 in-ground pool', 'dns-theme-v4' ), 'text' ),
		'_os_town'  => array( __( 'Town', 'dns-theme-v4' ), __( 'town only — never a street address. It is added to Towns automatically and gets its own page, so you don’t need the Towns menu', 'dns-theme-v4' ), 'text' ),
		'_os_state' => array( __( 'State', 'dns-theme-v4' ), '', 'text' ),
		'_os_video' => array( __( 'Video link', 'dns-theme-v4' ), __( 'YouTube or Vimeo — optional', 'dns-theme-v4' ), 'url' ),
	);
	echo '<p class="description">' . esc_html__( 'Where things show: the Main photo and More photos are the carousel at the top of the story. The Short quote (below) is the card text on the Portfolio page. The editor above holds the full review, shown in two lines with a “Read more” link. The Customer photo is the small round picture next to their name.', 'dns-theme-v4' ) . '</p>';
	echo '<div class="dns-v4-story-grid">';
	foreach ( $fields as $key => $f ) {
		$id = 'dns-v4' . str_replace( '_', '-', $key );
		echo '<p' . ( '_os_video' === $key ? ' class="dns-v4-story-full"' : '' ) . '><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $f[0] ) . '</strong>' . ( $f[1] ? ' <span class="description">(' . esc_html( $f[1] ) . ')</span>' : '' ) . '</label><br>';
		echo '<input class="widefat" type="' . esc_attr( $f[2] ) . '" id="' . esc_attr( $id ) . '" name="dns_v4_story[' . esc_attr( $key ) . ']" value="' . esc_attr( $get( $key ) ) . '"></p>';
	}
	// The customer's own photo, shown round beside their name on cards.
	$avatar = absint( $get( '_dns_v4_story_avatar' ) );
	echo '<div class="dns-v4-story-full"><p><strong>' . esc_html__( 'Customer photo', 'dns-theme-v4' ) . '</strong> <span class="description">(' . esc_html__( 'a small round picture of the customer beside their name on the cards; without one, the first letter of their name is shown', 'dns-theme-v4' ) . ')</span></p>';
	echo '<span class="dns-v4-media" data-media data-media-type="image"><input type="hidden" name="dns_v4_story[_dns_v4_story_avatar]" value="' . ( $avatar ? (int) $avatar : '' ) . '" data-media-input><span class="dns-v4-media__preview" data-media-preview>';
	if ( $avatar ) {
		echo wp_get_attachment_image( $avatar, 'thumbnail', false, array( 'style' => 'border-radius:50%' ) );
	}
	echo '</span><button type="button" class="button" data-media-pick>' . esc_html__( 'Choose photo', 'dns-theme-v4' ) . '</button> <button type="button" class="button-link" data-media-clear>' . esc_html__( 'Remove', 'dns-theme-v4' ) . '</button></span></div>';

	echo '<div class="dns-v4-story-full"><p><strong>' . esc_html__( 'More photos', 'dns-theme-v4' ) . '</strong> <span class="description">(' . esc_html__( 'the Main photo box sets the first one; add the other photos of the job here', 'dns-theme-v4' ) . ')</span></p>';
	echo '<span class="dns-v4-media" data-media data-media-type="image" data-media-multiple><input type="hidden" name="dns_v4_story[_os_gallery]" value="' . esc_attr( implode( ',', $ids ) ) . '" data-media-input><span class="dns-v4-media__preview" data-media-preview>';
	foreach ( $ids as $aid ) {
		echo wp_get_attachment_image( $aid, 'thumbnail' );
	}
	echo '</span><button type="button" class="button" data-media-pick>' . esc_html__( 'Choose photos', 'dns-theme-v4' ) . '</button> <button type="button" class="button-link" data-media-clear>' . esc_html__( 'Remove all', 'dns-theme-v4' ) . '</button></span></div>';

	$email   = $get( '_os_email' );
	$consent = $get( '_os_consent' );
	if ( $email || $consent ) {
		echo '<div class="dns-v4-story-full dns-v4-story-sent"><strong>' . esc_html__( 'Sent in by the customer', 'dns-theme-v4' ) . '</strong><br>';
		if ( $email ) {
			echo esc_html__( 'Private email (never shown on the site):', 'dns-theme-v4' ) . ' <a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a><br>';
		}
		if ( $consent ) {
			echo esc_html__( 'Permission to publish:', 'dns-theme-v4' ) . ' ' . esc_html( $consent );
		}
		echo '</div>';
	}
	echo '</div>';
	echo '<p class="description">' . esc_html__( 'Tip: The web address is made from Product and Town (e.g. limelight-pulse-owner-in-vernon) unless you change it yourself.', 'dns-theme-v4' ) . '</p>';
}

/**
 * Save the story details, then its address and town page.
 *
 * @param int $post_id Story.
 */
function dns_v4_portfolio_save( $post_id ) {
	if ( ! isset( $_POST['dns_v4_story_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_story_nonce'] ), 'dns_v4_story' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['dns_v4_story'] ) ? wp_unslash( $_POST['dns_v4_story'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
	foreach ( array( '_os_name' => 120, '_os_model' => 120, '_os_town' => 80, '_os_state' => 40 ) as $key => $max ) {
		update_post_meta( $post_id, $key, mb_substr( sanitize_text_field( isset( $in[ $key ] ) ? $in[ $key ] : '' ), 0, $max ) );
	}
	update_post_meta( $post_id, '_os_video', esc_url_raw( isset( $in['_os_video'] ) ? trim( $in['_os_video'] ) : '' ) );
	update_post_meta( $post_id, '_os_gallery', implode( ',', array_filter( array_map( 'absint', explode( ',', isset( $in['_os_gallery'] ) ? (string) $in['_os_gallery'] : '' ) ) ) ) );
	$avatar = isset( $in['_dns_v4_story_avatar'] ) ? absint( $in['_dns_v4_story_avatar'] ) : 0;
	if ( $avatar ) {
		update_post_meta( $post_id, '_dns_v4_story_avatar', $avatar );
	} else {
		delete_post_meta( $post_id, '_dns_v4_story_avatar' );
	}
	dns_v4_story_sync_town( $post_id );
	dns_v4_story_apply_slug( $post_id );
}
add_action( 'save_post_' . DNS_V4_PORTFOLIO_CPT, 'dns_v4_portfolio_save' );

// Customer submissions are pending, and WordPress gives them no address
// until they're published — however that happens (editor, Quick Edit, bulk
// edit), the address is set from the fields then, so the name isn't in it.
add_action(
	'transition_post_status',
	function ( $new_status, $old_status, $post ) {
		if ( 'publish' === $new_status && DNS_V4_PORTFOLIO_CPT === $post->post_type ) {
			dns_v4_story_apply_slug( $post->ID );
		}
	},
	10,
	3
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! $screen || DNS_V4_PORTFOLIO_CPT !== $screen->post_type ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
		wp_add_inline_style( 'common', '.dns-v4-story-grid{display:grid;grid-template-columns:1fr 1fr;gap:4px 18px}.dns-v4-story-full{grid-column:1/-1}.dns-v4-story-sent{margin:8px 0;padding:10px 12px;background:#f6f7f7;border-left:4px solid #2271b1}.dns-v4-media{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.dns-v4-media__preview{display:flex;gap:6px;flex-wrap:wrap}.dns-v4-media__preview img{width:72px;height:72px;object-fit:cover;border-radius:4px;display:block}@media(max-width:782px){.dns-v4-story-grid{grid-template-columns:1fr}}' );
	}
);

// ── Share Your Story page (created once, the first time the Portfolio is on) ──

/**
 * Create the Share Your Story page once, when an administrator first opens
 * wp-admin with the Portfolio on (skipped when such a page already exists).
 */
function dns_v4_portfolio_seed() {
	if ( ! dns_v4_portfolio_enabled() || get_option( 'dns_v4_portfolio_seeded' ) || ! current_user_can( 'publish_pages' ) ) {
		return;
	}
	update_option( 'dns_v4_portfolio_seeded', 1, false );
	if ( dns_v4_portfolio_share_url() ) {
		return;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => __( 'Share Your Story', 'dns-theme-v4' ),
			'post_name'    => 'share-your-story',
			'post_content' => __( 'Tell your neighbors why you chose us and how you enjoy it. Send a few photos and we may feature you on our website.', 'dns-theme-v4' ),
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_wp_page_template', DNS_V4_PORTFOLIO_SHARE_TEMPLATE );
	}
}
add_action( 'admin_init', 'dns_v4_portfolio_seed' );

// ── SEO: titles, descriptions and structured data ─────────────────────────────

/**
 * Page titles that carry the town, e.g. "Megan R. of Vernon — Portfolio | Site".
 *
 * @param string $title Title.
 * @return string
 */
function dns_v4_portfolio_seo_title( $title ) {
	if ( ! dns_v4_portfolio_enabled() ) {
		return $title;
	}
	$site = get_bloginfo( 'name' );
	if ( is_singular( DNS_V4_PORTFOLIO_CPT ) ) {
		$s = dns_v4_story( get_queried_object_id() );
		return $s ? $s['title'] . ( $s['place'] && false === stripos( $s['title'], $s['town'] ) ? ', ' . $s['place'] : '' ) . ' — ' . dns_v4_portfolio_label() . ' | ' . $site : $title;
	}
	if ( is_tax( DNS_V4_PORTFOLIO_TAX ) ) {
		/* translators: 1: portfolio name, e.g. Owner Stories, 2: town, 3: site name */
		return sprintf( __( '%1$s in %2$s | %3$s', 'dns-theme-v4' ), dns_v4_portfolio_label(), single_term_title( '', false ), $site );
	}
	if ( is_post_type_archive( DNS_V4_PORTFOLIO_CPT ) ) {
		return dns_v4_portfolio_label() . ' | ' . $site;
	}
	return $title;
}
add_filter( 'wpseo_title', 'dns_v4_portfolio_seo_title', 20 );
add_filter(
	'pre_get_document_title',
	function ( $title ) {
		return dns_v4_is_portfolio_page() && ! is_page() ? dns_v4_portfolio_seo_title( $title ) : $title;
	},
	20
);

add_filter(
	'wpseo_metadesc',
	function ( $desc ) {
		if ( dns_v4_portfolio_enabled() && is_singular( DNS_V4_PORTFOLIO_CPT ) ) {
			$s = dns_v4_story( get_queried_object_id() );
			/* translators: 1: customer name, 2: town */
			return wp_html_excerpt( ( $s['place'] ? sprintf( __( '%1$s in %2$s: ', 'dns-theme-v4' ), $s['name'], $s['place'] ) : '' ) . $s['excerpt'], 155, '…' );
		}
		return $desc;
	},
	20
);

/**
 * The dealer, as a LocalBusiness for structured data.
 *
 * @return array
 */
function dns_v4_portfolio_business() {
	$biz = array(
		'@type' => 'LocalBusiness',
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);
	if ( dns_v4_opt( 'phone' ) ) {
		$biz['telephone'] = dns_v4_opt( 'phone' );
	}
	$address = trim( dns_v4_opt( 'address_line1' ) . ', ' . dns_v4_opt( 'address_line2' ), ', ' );
	if ( '' !== $address ) {
		$biz['address'] = $address;
	}
	return $biz;
}

/**
 * A story as a Review of the business by a named customer in a named town.
 *
 * @param array $s     dns_v4_story() data.
 * @param bool  $full  Include the full story text.
 * @return array
 */
function dns_v4_story_schema( $s, $full = false ) {
	$review = array(
		'@type'         => 'Review',
		'name'          => wp_strip_all_tags( $s['title'] ),
		'url'           => $s['url'],
		'reviewBody'    => $full ? trim( wp_strip_all_tags( get_post_field( 'post_content', $s['id'] ) ) ) : $s['excerpt'],
		'datePublished' => get_the_date( 'c', $s['id'] ),
		'author'        => array(
			'@type' => 'Person',
			'name'  => $s['name'],
		),
		'itemReviewed'  => dns_v4_portfolio_business(),
	);
	if ( $s['place'] ) {
		$review['author']['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'addressLocality' => $s['town'],
				'addressRegion'   => $s['state'],
			)
		);
		$review['contentLocation']   = array(
			'@type' => 'Place',
			'name'  => $s['place'],
		);
	}
	if ( $s['model'] ) {
		$review['about'] = array(
			'@type' => 'Product',
			'name'  => $s['model'],
		);
	}
	if ( $s['thumb'] ) {
		$review['image'] = array_values( array_filter( array_map( 'wp_get_attachment_url', array_unique( array_merge( array( $s['thumb'] ), $s['gallery'] ) ) ) ) );
	}
	if ( $s['video'] ) {
		$review['video'] = array(
			'@type'      => 'VideoObject',
			'name'       => wp_strip_all_tags( $s['title'] ),
			'contentUrl' => $s['video'],
		);
	}
	return $review;
}

add_action(
	'wp_head',
	function () {
		if ( ! dns_v4_portfolio_enabled() ) {
			return;
		}
		$data = null;
		if ( is_singular( DNS_V4_PORTFOLIO_CPT ) ) {
			$data = array( '@context' => 'https://schema.org' ) + dns_v4_story_schema( dns_v4_story( get_queried_object_id() ), true );
		} elseif ( is_post_type_archive( DNS_V4_PORTFOLIO_CPT ) || is_tax( DNS_V4_PORTFOLIO_TAX ) ) {
			global $wp_query;
			$items = array();
			foreach ( (array) $wp_query->posts as $i => $p ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'item'     => dns_v4_story_schema( dns_v4_story( $p ) ),
				);
			}
			if ( $items ) {
				$data = array(
					'@context'        => 'https://schema.org',
					'@type'           => 'ItemList',
					'name'            => wp_strip_all_tags( dns_v4_portfolio_seo_title( '' ) ),
					'itemListElement' => $items,
				);
			}
		}
		if ( $data ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
		}
	},
	30
);

// ── Assets ────────────────────────────────────────────────────────────────────

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! dns_v4_is_portfolio_page() ) {
			return;
		}
		$file = DNS_V4_DIR . '/assets/js/portfolio.js';
		wp_enqueue_script( 'dns-v4-portfolio', DNS_V4_URI . '/assets/js/portfolio.js', array(), file_exists( $file ) ? (string) filemtime( $file ) : DNS_V4_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

// ── Customer submissions → PENDING stories ────────────────────────────────────

/**
 * Turn a customer's submission into a pending story with its photos, and
 * email the dealer. Shared by the REST endpoint (JavaScript) and the plain
 * form post (no JavaScript).
 *
 * @param array $in    Submitted fields.
 * @param array $files  The photos entry of $_FILES (name[], tmp_name[]…).
 * @param array $avatar The avatar entry of $_FILES (one photo of the customer), optional.
 * @return true|WP_Error
 */
function dns_v4_portfolio_submit( $in, $files, $avatar = array() ) {
	if ( ! dns_v4_portfolio_enabled() ) {
		return new WP_Error( 'dns_v4_off', __( 'Stories can’t be sent right now.', 'dns-theme-v4' ), array( 'status' => 404 ) );
	}
	// Honeypot: real people never fill this hidden field.
	if ( ! empty( $in['website'] ) ) {
		return true;
	}
	$ip    = dns_v4_client_ip();
	$key   = 'dns_v4_pf_' . md5( $ip );
	$count = (int) get_transient( $key );
	if ( $count >= 3 ) {
		return new WP_Error( 'dns_v4_rate', __( 'Too many stories sent from here. Please try again later or email us.', 'dns-theme-v4' ), array( 'status' => 429 ) );
	}

	$text  = function ( $k, $max ) use ( $in ) {
		return mb_substr( sanitize_text_field( isset( $in[ $k ] ) ? (string) $in[ $k ] : '' ), 0, $max );
	};
	$name  = $text( 'name', 80 );
	$email = sanitize_email( isset( $in['email'] ) ? (string) $in['email'] : '' );
	$town  = $text( 'town', 80 );
	$state = $text( 'state', 40 );
	$model = $text( 'model', 120 );
	$story = mb_substr( sanitize_textarea_field( isset( $in['story'] ) ? (string) $in['story'] : '' ), 0, 6000 );
	$video = esc_url_raw( mb_substr( trim( isset( $in['video'] ) ? (string) $in['video'] : '' ), 0, 300 ) );

	$missing = array();
	foreach ( array( 'name' => $name, 'town' => $town, 'story' => $story ) as $field => $value ) {
		if ( '' === $value ) {
			$missing[] = $field;
		}
	}
	if ( ! is_email( $email ) ) {
		$missing[] = 'email';
	}
	if ( empty( $in['consent'] ) ) {
		$missing[] = 'consent';
	}
	if ( $missing ) {
		return new WP_Error( 'dns_v4_invalid', __( 'Please fill in your name, email, town and story, and give permission to publish it.', 'dns-theme-v4' ), array( 'status' => 422, 'fields' => $missing ) );
	}

	// Photos: up to 6 images of up to 10 MB each.
	$uploads = array();
	if ( ! empty( $files['name'] ) && is_array( $files['name'] ) ) {
		foreach ( $files['name'] as $i => $file_name ) {
			if ( '' === (string) $file_name || UPLOAD_ERR_NO_FILE === (int) $files['error'][ $i ] ) {
				continue;
			}
			if ( count( $uploads ) >= 6 || UPLOAD_ERR_OK !== (int) $files['error'][ $i ] || (int) $files['size'][ $i ] > 10 * MB_IN_BYTES ) {
				return new WP_Error( 'dns_v4_photos', __( 'Please send up to 6 photos of up to 10 MB each.', 'dns-theme-v4' ), array( 'status' => 422, 'fields' => array( 'photos' ) ) );
			}
			$check = wp_check_filetype_and_ext( $files['tmp_name'][ $i ], $file_name, array( 'jpg|jpeg|jpe' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp' ) );
			if ( ! $check['type'] ) {
				return new WP_Error( 'dns_v4_photos', __( 'Photos must be JPG, PNG or WebP files.', 'dns-theme-v4' ), array( 'status' => 422, 'fields' => array( 'photos' ) ) );
			}
			$uploads[] = array(
				'name'     => $file_name,
				'type'     => $check['type'],
				'tmp_name' => $files['tmp_name'][ $i ],
				'error'    => UPLOAD_ERR_OK,
				'size'     => (int) $files['size'][ $i ],
			);
		}
	}
	// Their own photo (the round avatar beside their name): one image of up to 5 MB.
	$face = null;
	if ( ! empty( $avatar['name'] ) && is_string( $avatar['name'] ) && UPLOAD_ERR_NO_FILE !== (int) $avatar['error'] ) {
		$check = UPLOAD_ERR_OK === (int) $avatar['error'] && (int) $avatar['size'] <= 5 * MB_IN_BYTES
			? wp_check_filetype_and_ext( $avatar['tmp_name'], $avatar['name'], array( 'jpg|jpeg|jpe' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp' ) )
			: array( 'type' => false );
		if ( ! $check['type'] ) {
			return new WP_Error( 'dns_v4_avatar', __( 'Your photo must be a JPG, PNG or WebP file of up to 5 MB.', 'dns-theme-v4' ), array( 'status' => 422, 'fields' => array( 'avatar' ) ) );
		}
		$face = array(
			'name'     => $avatar['name'],
			'type'     => $check['type'],
			'tmp_name' => $avatar['tmp_name'],
			'error'    => UPLOAD_ERR_OK,
			'size'     => (int) $avatar['size'],
		);
	}
	set_transient( $key, $count + 1, 30 * MINUTE_IN_SECONDS );

	$post_id = wp_insert_post(
		array(
			'post_type'    => DNS_V4_PORTFOLIO_CPT,
			'post_status'  => 'pending', // Never public until the dealer reviews and publishes it.
			/* translators: 1: customer name, 2: town */
			'post_title'   => sprintf( __( '%1$s of %2$s', 'dns-theme-v4' ), $name, $town ),
			'post_content' => wpautop( esc_html( $story ) ),
			'post_excerpt' => wp_trim_words( $story, 40, '…' ),
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		return new WP_Error( 'dns_v4_save', __( 'We couldn’t save your story. Please email it to us instead.', 'dns-theme-v4' ), array( 'status' => 500 ) );
	}
	foreach ( array( '_os_name' => $name, '_os_town' => $town, '_os_state' => $state, '_os_model' => $model, '_os_video' => $video, '_os_email' => $email ) as $meta => $value ) {
		update_post_meta( $post_id, $meta, $value );
	}
	/* translators: %s: date and time */
	update_post_meta( $post_id, '_os_consent', sprintf( __( 'Yes, on %s, on the Share Your Story form', 'dns-theme-v4' ), current_time( 'mysql' ) ) );
	dns_v4_story_sync_town( $post_id );
	dns_v4_story_apply_slug( $post_id );

	// Photos go into the Media Library, attached to the story; the first becomes the main photo.
	if ( $uploads ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		$ids = array();
		foreach ( $uploads as $file ) {
			$_FILES['dns_v4_photo'] = $file;
			/* translators: 1: product or "photo", 2: town */
			$alt = sprintf( __( '%1$s at home in %2$s', 'dns-theme-v4' ), '' !== $model ? $model : __( 'Photo', 'dns-theme-v4' ), $town );
			$aid = media_handle_upload( 'dns_v4_photo', $post_id, array( 'post_title' => $alt ), array( 'test_form' => false, 'test_type' => true, 'mimes' => array( 'jpg|jpeg|jpe' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp' ) ) );
			if ( ! is_wp_error( $aid ) ) {
				update_post_meta( $aid, '_wp_attachment_image_alt', $alt );
				$ids[] = (int) $aid;
			}
		}
		unset( $_FILES['dns_v4_photo'] );
		if ( $ids ) {
			set_post_thumbnail( $post_id, $ids[0] );
			update_post_meta( $post_id, '_os_gallery', implode( ',', array_slice( $ids, 1 ) ) );
		}
	}
	if ( $face ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		$_FILES['dns_v4_avatar'] = $face;
		/* translators: %s: customer name */
		$alt = sprintf( __( 'Photo of %s', 'dns-theme-v4' ), $name );
		$aid = media_handle_upload( 'dns_v4_avatar', $post_id, array( 'post_title' => $alt ), array( 'test_form' => false, 'test_type' => true, 'mimes' => array( 'jpg|jpeg|jpe' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp' ) ) );
		unset( $_FILES['dns_v4_avatar'] );
		if ( ! is_wp_error( $aid ) ) {
			update_post_meta( $aid, '_wp_attachment_image_alt', $alt );
			update_post_meta( $post_id, '_dns_v4_story_avatar', (int) $aid );
		}
	}

	$to = is_email( dns_v4_opt( 'email' ) ) ? dns_v4_opt( 'email' ) : get_option( 'admin_email' );
	wp_mail(
		$to,
		/* translators: 1: name for one portfolio item, e.g. Story, 2: customer name */
		sprintf( __( 'New %1$s to review from %2$s', 'dns-theme-v4' ), dns_v4_portfolio_label( 'singular' ), $name ),
		/* translators: 1: customer name, 2: town, 3: link to review the story */
		sprintf( __( "%1\$s from %2\$s sent you their story. It is waiting as Pending, so nothing is public yet. Review, edit and publish it here:\n\n%3\$s", 'dns-theme-v4' ), $name, $town, admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' ) ),
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);
	return true;
}

/**
 * The thank-you / error message shown on the Share Your Story page.
 *
 * @param true|WP_Error $result Result.
 * @return string
 */
function dns_v4_portfolio_submit_message( $result ) {
	return is_wp_error( $result ) ? $result->get_error_message() : __( 'Thank you! We received your story. We read every one and review it before it appears on our website.', 'dns-theme-v4' );
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'dns-v4/v1',
			'/portfolio',
			array(
				'methods'             => 'POST',
				'callback'            => function ( WP_REST_Request $req ) {
					$files  = $req->get_file_params();
					$result = dns_v4_portfolio_submit( $req->get_body_params(), isset( $files['photos'] ) ? $files['photos'] : array(), isset( $files['avatar'] ) ? $files['avatar'] : array() );
					if ( is_wp_error( $result ) ) {
						return $result;
					}
					return rest_ensure_response(
						array(
							'ok'      => true,
							'message' => dns_v4_portfolio_submit_message( $result ),
						)
					);
				},
				'permission_callback' => '__return_true',
			)
		);
	}
);

// Without JavaScript the form posts here and comes back to the page with the result.
foreach ( array( 'admin_post_dns_v4_portfolio', 'admin_post_nopriv_dns_v4_portfolio' ) as $dns_v4_hook ) {
	add_action(
		$dns_v4_hook,
		function () {
			// phpcs:disable WordPress.Security.NonceVerification.Missing -- public, cache-safe form: honeypot + rate limit instead.
			$result = dns_v4_portfolio_submit( wp_unslash( $_POST ), isset( $_FILES['photos'] ) ? $_FILES['photos'] : array(), isset( $_FILES['avatar'] ) ? $_FILES['avatar'] : array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized in the handler.
			$back   = isset( $_POST['back'] ) ? esc_url_raw( wp_unslash( $_POST['back'] ) ) : '';
			// phpcs:enable
			$back = wp_validate_redirect( $back, home_url( '/' ) );
			wp_safe_redirect( add_query_arg( 'story', is_wp_error( $result ) ? $result->get_error_code() : 'sent', $back ) . '#share' );
			exit;
		}
	);
}
