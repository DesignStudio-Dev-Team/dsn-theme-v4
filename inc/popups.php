<?php
/**
 * Popups: any number of pop-up messages, each with its own start and end date and time,
 * pages, device, trigger and how often a visitor sees it. Popups that are live at the
 * same time on a page share one box and play as a slider.
 *
 * - Popups (admin menu): one entry per popup. The title is the headline, the editor is
 *   the text, the Featured image is the picture; the box under it holds the rest.
 * - Timing: a popup shows from its start to its end time (site time zone). Nothing is
 *   drafted automatically; the time is checked when the page is built and again in the
 *   visitor's browser against the server's clock, so a cached page still hides it on time.
 * - Front end: template-parts/popup/popups.php (printed in the footer),
 *   assets/js/popups.js (triggers, how often, slider, keyboard), `.popups*` in app.css.
 * - Preview: Popups → a popup → "Preview on the site" (editors only) opens it at once,
 *   ignoring dates, pages and how often.
 *
 * Name and on/off switch: Theme Settings → Content Types. Position, slider speed and the
 * most popups in one slider: Popups → Settings.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_POPUP_CPT', 'dns_v4_popup' );

// ── Settings ──────────────────────────────────────────────────────────────────

/**
 * Are Popups turned on (Theme Settings → Content Types)?
 *
 * @return bool
 */
function dns_v4_popups_enabled() {
	return (bool) dns_v4_opt( 'popups_enabled' );
}

/**
 * The Popups name as shown in the admin.
 *
 * @param string $which 'name' or 'singular'.
 * @return string
 */
function dns_v4_popups_label( $which = 'name' ) {
	$value = trim( (string) dns_v4_opt( 'singular' === $which ? 'popups_singular' : 'popups_name' ) );
	if ( '' !== $value ) {
		return $value;
	}
	return 'singular' === $which ? __( 'Popup', 'dns-theme-v4' ) : __( 'Popups', 'dns-theme-v4' );
}

// ── Post type ─────────────────────────────────────────────────────────────────

add_action(
	'init',
	function () {
		if ( ! dns_v4_popups_enabled() ) {
			return;
		}
		$name     = dns_v4_popups_label();
		$singular = dns_v4_popups_label( 'singular' );
		register_post_type(
			DNS_V4_POPUP_CPT,
			array(
				'labels'              => array(
					'name'               => $name,
					'singular_name'      => $singular,
					'menu_name'          => $name,
					/* translators: %s: name for one popup, e.g. Popup */
					'add_new_item'       => sprintf( __( 'Add New %s', 'dns-theme-v4' ), $singular ),
					/* translators: %s: name for one popup, e.g. Popup */
					'edit_item'          => sprintf( __( 'Edit %s', 'dns-theme-v4' ), $singular ),
					/* translators: %s: popups name, e.g. Popups */
					'all_items'          => sprintf( __( 'All %s', 'dns-theme-v4' ), $name ),
					'not_found'          => __( 'No popups yet.', 'dns-theme-v4' ),
					'featured_image'     => __( 'Popup picture', 'dns-theme-v4' ),
					'set_featured_image' => __( 'Set popup picture', 'dns-theme-v4' ),
					'item_published'     => __( 'Saved. It shows on the site between its start and end time.', 'dns-theme-v4' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'show_in_rest'        => false, // Classic editor: the details box sits under the text.
				'has_archive'         => false,
				'rewrite'             => false,
				'menu_icon'           => 'dashicons-welcome-widgets-menus',
				'menu_position'       => 23,
				'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			)
		);
	}
);

// ── Data ──────────────────────────────────────────────────────────────────────

/**
 * Where a popup can show.
 *
 * @return string[] key => label.
 */
function dns_v4_popup_where_choices() {
	$out = array(
		'all'   => __( 'Every page', 'dns-theme-v4' ),
		'home'  => __( 'Homepage only', 'dns-theme-v4' ),
		'blog'  => __( 'Blog (the blog page, posts and categories)', 'dns-theme-v4' ),
		'pages' => __( 'Only the pages I tick', 'dns-theme-v4' ),
	);
	if ( class_exists( 'WooCommerce' ) ) {
		$out = array_slice( $out, 0, 2, true ) + array(
			'shop'     => __( 'Shop and product categories', 'dns-theme-v4' ),
			'products' => __( 'Product pages', 'dns-theme-v4' ),
		) + array_slice( $out, 2, null, true );
	}
	return $out;
}

/**
 * A popup's settings and where it is in its run.
 *
 * @param WP_Post|int $post Popup.
 * @return array|null
 */
function dns_v4_popup( $post ) {
	$post = get_post( $post );
	if ( ! $post || DNS_V4_POPUP_CPT !== $post->post_type ) {
		return null;
	}
	$get = function ( $key, $default = '' ) use ( $post ) {
		$value = get_post_meta( $post->ID, '_dns_v4_popup_' . $key, true );
		return '' === $value ? $default : $value;
	};
	$start = dns_v4_promotion_ts( $get( 'start' ) );
	$end   = dns_v4_promotion_ts( $get( 'end' ), true );
	$now   = time();
	if ( 'publish' !== $post->post_status ) {
		$state = 'draft';
	} elseif ( $end && $end <= $now ) {
		$state = 'ended';
	} elseif ( $start && $start > $now ) {
		$state = 'upcoming';
	} else {
		$state = 'running';
	}
	$where = (string) $get( 'where', 'all' );
	return array(
		'id'       => (int) $post->ID,
		'title'    => get_the_title( $post ),
		'text'     => (string) $post->post_content,
		'image'    => (int) get_post_thumbnail_id( $post ),
		'eyebrow'  => (string) $get( 'eyebrow' ),
		'cta_text' => (string) $get( 'cta_text' ),
		'cta_link' => (string) $get( 'cta_link' ),
		'cta2_text' => (string) $get( 'cta2_text' ),
		'cta2_link' => (string) $get( 'cta2_link' ),
		'form'     => dns_v4_clean_shortcode( $get( 'form' ) ),
		'style'    => in_array( $get( 'style', 'light' ), array( 'light', 'dark', 'brand' ), true ) ? $get( 'style', 'light' ) : 'light',
		'start'    => (string) $get( 'start' ),
		'end'      => (string) $get( 'end' ),
		'start_ts' => $start,
		'end_ts'   => $end,
		'where'    => array_key_exists( $where, dns_v4_popup_where_choices() ) ? $where : 'all',
		'pages'    => array_values( array_filter( array_map( 'absint', explode( ',', (string) $get( 'pages' ) ) ) ) ),
		'device'   => in_array( $get( 'device', 'all' ), array( 'all', 'desktop', 'mobile' ), true ) ? $get( 'device', 'all' ) : 'all',
		'trigger'  => in_array( $get( 'trigger', 'delay' ), array( 'delay', 'scroll', 'exit' ), true ) ? $get( 'trigger', 'delay' ) : 'delay',
		'value'    => max( 0, min( 600, (int) $get( 'value', 5 ) ) ),
		'freq'     => in_array( $get( 'freq', 'days' ), array( 'always', 'session', 'days', 'once' ), true ) ? $get( 'freq', 'days' ) : 'days',
		'days'     => max( 1, min( 365, (int) $get( 'days', 7 ) ) ),
		'order'    => (int) $post->menu_order,
		'state'    => $state,
	);
}

/**
 * Is a popup meant for the page being built?
 *
 * @param array $popup From dns_v4_popup().
 * @return bool
 */
function dns_v4_popup_fits_page( $popup ) {
	switch ( $popup['where'] ) {
		case 'home':
			return is_front_page();
		case 'shop':
			return function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() );
		case 'products':
			return function_exists( 'is_product' ) && is_product();
		case 'blog':
			return is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_page_template( 'page-templates/blog-landing.php' );
		case 'pages':
			return is_page() && in_array( (int) get_queried_object_id(), dns_v4_tr_ids( $popup['pages'], 'page' ), true );
		default:
			return true;
	}
}

/**
 * The popup being previewed (?dns_v4_popup_preview=ID), for people who can edit it.
 *
 * @return int 0 when none.
 */
function dns_v4_popup_preview_id() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only preview, capability-checked below.
	$id = isset( $_GET['dns_v4_popup_preview'] ) ? absint( $_GET['dns_v4_popup_preview'] ) : 0;
	return ( $id && current_user_can( 'edit_post', $id ) ) ? $id : 0;
}

/**
 * The popups to put on this page, in order. A popup that has ended is left out; one that
 * has not started yet is kept, and the visitor's browser shows it when it starts.
 *
 * @return array[]
 */
function dns_v4_popups_for_page() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$cache = array();
	if ( ! dns_v4_popups_enabled() || is_admin() || is_customize_preview() ) {
		return $cache;
	}

	$preview = dns_v4_popup_preview_id();
	if ( $preview ) {
		$popup = dns_v4_popup( $preview );
		if ( $popup ) {
			$cache[] = $popup;
		}
		return $cache;
	}

	// Never over a checkout or on a bare campaign page.
	if ( dns_v4_is_campaign_page() || is_404() || is_search() ) {
		return $cache;
	}
	if ( class_exists( 'WooCommerce' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return $cache;
	}

	$posts = get_posts(
		array(
			'post_type'        => DNS_V4_POPUP_CPT,
			'post_status'      => 'publish',
			'posts_per_page'   => 30,
			'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'no_found_rows'    => true,
			'suppress_filters' => false,
		)
	);
	foreach ( $posts as $post ) {
		$popup = dns_v4_popup( $post );
		if ( ! $popup || 'running' !== $popup['state'] && 'upcoming' !== $popup['state'] ) {
			continue;
		}
		// Nothing to say: no headline and no text.
		if ( '' === trim( $popup['title'] ) && '' === trim( wp_strip_all_tags( $popup['text'] ) ) ) {
			continue;
		}
		if ( ! dns_v4_popup_fits_page( $popup ) ) {
			continue;
		}
		$cache[] = $popup;
	}
	$max = max( 1, min( 8, (int) dns_v4_opt( 'popups_max' ) ) );
	/**
	 * The popups for this page.
	 *
	 * @param array[] $popups From dns_v4_popup().
	 */
	$cache = array_slice( (array) apply_filters( 'dns_v4_popups_for_page', $cache ), 0, $max );
	return $cache;
}

// ── Front end ─────────────────────────────────────────────────────────────────

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! dns_v4_popups_for_page() ) {
			return;
		}
		$file = DNS_V4_DIR . '/assets/js/popups.js';
		wp_enqueue_script( 'dns-v4-popups', DNS_V4_URI . '/assets/js/popups.js', array( 'dns-v4' ), file_exists( $file ) ? (string) filemtime( $file ) : DNS_V4_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

// ── Admin: popup details ──────────────────────────────────────────────────────

add_action(
	'add_meta_boxes_' . DNS_V4_POPUP_CPT,
	function () {
		add_meta_box( 'dns-v4-popup', __( 'Popup details', 'dns-theme-v4' ), 'dns_v4_popup_meta_box', DNS_V4_POPUP_CPT, 'normal', 'high' );
	}
);

/**
 * Popup details in plain sections: when it shows, where and to whom, how it appears,
 * and what it says besides the headline and text.
 *
 * @param WP_Post $post Popup.
 */
function dns_v4_popup_meta_box( $post ) {
	wp_nonce_field( 'dns_v4_popup', 'dns_v4_popup_nonce' );
	$p      = dns_v4_popup( $post );
	$v      = function ( $key, $default = '' ) use ( $post ) {
		$value = get_post_meta( $post->ID, '_dns_v4_popup_' . $key, true );
		return '' === $value ? $default : (string) $value;
	};
	$row    = function ( $dep, $values, $inner ) {
		echo '<div' . ( $dep ? ' data-dep="' . esc_attr( $dep ) . '" data-dep-values="' . esc_attr( $values ) . '"' : '' ) . '>';
		$inner();
		echo '</div>';
	};
	$field  = function ( $key, $label, $type = 'text', $help = '', $attrs = '', $value = null ) use ( $v ) {
		echo '<p class="dns-v4-promo__field"><label for="dns-v4-popup-' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
		echo '<input class="widefat" type="' . esc_attr( $type ) . '" id="dns-v4-popup-' . esc_attr( $key ) . '" name="dns_v4_popup[' . esc_attr( $key ) . ']" value="' . esc_attr( null === $value ? $v( $key ) : $value ) . '"' . $attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $attrs is a fixed string.
		if ( $help ) {
			echo '<span class="description">' . esc_html( $help ) . '</span>';
		}
		echo '</p>';
	};
	$select = function ( $key, $label, $options, $default, $help = '' ) use ( $v ) {
		$current = $v( $key, $default );
		echo '<p class="dns-v4-promo__field"><label for="dns-v4-popup-' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br><select class="widefat" id="dns-v4-popup-' . esc_attr( $key ) . '" name="dns_v4_popup[' . esc_attr( $key ) . ']">';
		foreach ( $options as $value => $text ) {
			echo '<option value="' . esc_attr( $value ) . '"' . selected( $current, (string) $value, false ) . '>' . esc_html( $text ) . '</option>';
		}
		echo '</select>';
		if ( $help ) {
			echo '<br><span class="description">' . esc_html( $help ) . '</span>';
		}
		echo '</p>';
	};
	$labels = array(
		'running'  => __( 'Showing now', 'dns-theme-v4' ),
		'upcoming' => __( 'Scheduled', 'dns-theme-v4' ),
		'ended'    => __( 'Ended', 'dns-theme-v4' ),
		'draft'    => __( 'Not published', 'dns-theme-v4' ),
	);
	?>
	<div class="dns-v4-promo" data-popup-admin>
		<?php if ( $p && 'ended' === $p['state'] ) : ?>
			<div class="notice notice-info inline"><p><?php esc_html_e( 'This popup’s end time has passed, so it no longer shows. Set a later end time (or clear it) to show it again.', 'dns-theme-v4' ); ?></p></div>
		<?php endif; ?>
		<?php if ( 'auto-draft' !== $post->post_status && $p ) : ?>
			<p><span class="dns-v4-promo-pill dns-v4-promo-pill--<?php echo esc_attr( $p['state'] ); ?>"><?php echo esc_html( $labels[ $p['state'] ] ); ?></span>
				<?php if ( 'draft' !== $p['state'] || 'draft' === $post->post_status ) : ?>
					<a class="button button-small" href="<?php echo esc_url( add_query_arg( 'dns_v4_popup_preview', $post->ID, home_url( '/' ) ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Preview on the site', 'dns-theme-v4' ); ?></a>
					<span class="description"><?php esc_html_e( 'Opens at once on the homepage, whatever its dates, pages and how often. Save first to see your changes.', 'dns-theme-v4' ); ?></span>
				<?php endif; ?>
			</p>
		<?php endif; ?>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'When it shows', 'dns-theme-v4' ); ?></legend>
			<div class="dns-v4-promo__cols">
				<?php
				$field( 'start', __( 'Starts', 'dns-theme-v4' ), 'datetime-local', __( 'Blank = as soon as it’s published.', 'dns-theme-v4' ) );
				$field( 'end', __( 'Ends', 'dns-theme-v4' ), 'datetime-local', __( 'Blank = until you unpublish it. After this time it stops showing.', 'dns-theme-v4' ) );
				?>
			</div>
			<?php /* translators: %s: time zone, e.g. America/Chicago */ ?>
			<p class="description"><?php echo esc_html( sprintf( __( 'Times are in the site’s time zone (%s), set under Settings → General.', 'dns-theme-v4' ), wp_timezone_string() ) ); ?></p>
			<div class="dns-v4-promo__cols">
				<?php
				$select(
					'trigger',
					__( 'Show it', 'dns-theme-v4' ),
					array(
						'delay'  => __( 'A few seconds after the page opens', 'dns-theme-v4' ),
						'scroll' => __( 'After the visitor scrolls part of the way down', 'dns-theme-v4' ),
						'exit'   => __( 'When the visitor is about to leave (computers; phones use 15 seconds)', 'dns-theme-v4' ),
					),
					'delay'
				);
				$row(
					'trigger',
					'delay',
					function () use ( $field, $v ) {
						$field( 'value', __( 'Seconds to wait', 'dns-theme-v4' ), 'number', '', ' min="0" max="600" step="1"', 'scroll' === $v( 'trigger', 'delay' ) || 'exit' === $v( 'trigger', 'delay' ) ? '5' : $v( 'value', '5' ) );
					}
				);
				$row(
					'trigger',
					'scroll',
					function () use ( $field, $v ) {
						$field( 'value_scroll', __( 'Percent of the page scrolled', 'dns-theme-v4' ), 'number', '', ' min="5" max="95" step="5"', 'scroll' === $v( 'trigger', 'delay' ) ? $v( 'value', '40' ) : '40' );
					}
				);
				$select(
					'freq',
					__( 'How often one visitor sees it', 'dns-theme-v4' ),
					array(
						'days'    => __( 'Once, then again after a number of days', 'dns-theme-v4' ),
						'session' => __( 'Once per visit (until they close the browser)', 'dns-theme-v4' ),
						'always'  => __( 'On every page they open', 'dns-theme-v4' ),
						'once'    => __( 'Only once, never again', 'dns-theme-v4' ),
					),
					'days'
				);
				$row(
					'freq',
					'days',
					function () use ( $field ) {
						$field( 'days', __( 'Days before it can show again', 'dns-theme-v4' ), 'number', '', ' min="1" max="365" step="1"' );
					}
				);
				?>
			</div>
			<p class="description"><?php esc_html_e( 'A visitor who closes a popup does not see it again until the time above has passed; one who sends its form never sees it again.', 'dns-theme-v4' ); ?></p>
		</fieldset>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'Where and to whom', 'dns-theme-v4' ); ?></legend>
			<div class="dns-v4-promo__cols">
				<?php
				$select( 'where', __( 'Pages', 'dns-theme-v4' ), dns_v4_popup_where_choices(), 'all', __( 'Popups never show on the cart, checkout or account pages, or on bare campaign pages.', 'dns-theme-v4' ) );
				$select(
					'device',
					__( 'Devices', 'dns-theme-v4' ),
					array(
						'all'     => __( 'Computers, tablets and phones', 'dns-theme-v4' ),
						'desktop' => __( 'Computers and tablets only', 'dns-theme-v4' ),
						'mobile'  => __( 'Phones only', 'dns-theme-v4' ),
					),
					'all'
				);
				?>
			</div>
			<?php
			$row(
				'where',
				'pages',
				function () use ( $p ) {
					$chosen = $p ? $p['pages'] : array();
					$pages  = get_pages( array( 'sort_column' => 'post_title', 'number' => 300 ) );
					echo '<p><strong>' . esc_html__( 'Tick the pages', 'dns-theme-v4' ) . '</strong></p><div class="dns-v4-popup__pages">';
					foreach ( (array) $pages as $page ) {
						echo '<label><input type="checkbox" name="dns_v4_popup[pages][]" value="' . (int) $page->ID . '"' . checked( in_array( (int) $page->ID, $chosen, true ), true, false ) . '> ' . esc_html( $page->post_title ) . '</label>';
					}
					echo '</div>';
				}
			);
			?>
		</fieldset>

		<fieldset class="dns-v4-promo__group">
			<legend><?php esc_html_e( 'What it says', 'dns-theme-v4' ); ?></legend>
			<p class="description"><?php esc_html_e( 'The title above is the headline, the editor is the text and the Popup picture (on the right) is the picture.', 'dns-theme-v4' ); ?></p>
			<div class="dns-v4-promo__cols">
				<?php
				$field( 'eyebrow', __( 'Small label above the headline (optional)', 'dns-theme-v4' ), 'text', __( 'For example: Limited time', 'dns-theme-v4' ), ' maxlength="40"' );
				$select(
					'style',
					__( 'Colours', 'dns-theme-v4' ),
					array(
						'light' => __( 'Light', 'dns-theme-v4' ),
						'dark'  => __( 'Dark', 'dns-theme-v4' ),
						'brand' => __( 'Brand colour', 'dns-theme-v4' ),
					),
					'light'
				);
				$field( 'cta_text', __( 'Button text', 'dns-theme-v4' ), 'text', '', ' maxlength="40"' );
				$field( 'cta_link', __( 'Button link', 'dns-theme-v4' ), 'text', __( 'A web address or /page. Blank = the button opens your quote form.', 'dns-theme-v4' ), ' maxlength="300"' );
				$field( 'cta2_text', __( 'Second button text (optional)', 'dns-theme-v4' ), 'text', '', ' maxlength="40"' );
				$field( 'cta2_link', __( 'Second button link', 'dns-theme-v4' ), 'text', '', ' maxlength="300"' );
				?>
			</div>
			<?php $field( 'form', __( 'Form (optional)', 'dns-theme-v4' ), 'text', __( 'A form shortcode, e.g. [gravityform id="7" title="false"]. A form can only be on a page once, so use one that is not used elsewhere on the pages this popup shows on.', 'dns-theme-v4' ) ); ?>
		</fieldset>
	</div>
	<?php
}

/**
 * Save the popup details.
 *
 * @param int $post_id Post ID.
 */
function dns_v4_popup_save( $post_id ) {
	if ( ! isset( $_POST['dns_v4_popup_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['dns_v4_popup_nonce'] ) ), 'dns_v4_popup' ) ) {
		return;
	}
	if ( ! isset( $_POST['post_ID'] ) || (int) $_POST['post_ID'] !== (int) $post_id ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in = isset( $_POST['dns_v4_popup'] ) ? (array) wp_unslash( $_POST['dns_v4_popup'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.

	$trigger = isset( $in['trigger'] ) && in_array( $in['trigger'], array( 'delay', 'scroll', 'exit' ), true ) ? $in['trigger'] : 'delay';
	// One number for the trigger: seconds to wait, or percent scrolled.
	if ( 'scroll' === $trigger ) {
		$in['value'] = isset( $in['value_scroll'] ) ? max( 5, min( 95, absint( $in['value_scroll'] ) ) ) : 40;
	} elseif ( 'delay' === $trigger ) {
		$in['value'] = isset( $in['value'] ) ? max( 0, min( 600, absint( $in['value'] ) ) ) : 5;
	} else {
		$in['value'] = '';
	}

	$fields = array(
		'start'     => 'datetime',
		'end'       => 'datetime',
		'trigger'   => array( 'delay', 'scroll', 'exit' ),
		'value'     => 'int',
		'freq'      => array( 'days', 'session', 'always', 'once' ),
		'days'      => 'int',
		'where'     => array_keys( dns_v4_popup_where_choices() ),
		'device'    => array( 'all', 'desktop', 'mobile' ),
		'style'     => array( 'light', 'dark', 'brand' ),
		'eyebrow'   => 40,
		'cta_text'  => 40,
		'cta_link'  => 'url',
		'cta2_text' => 40,
		'cta2_link' => 'url',
		'form'      => 'shortcode',
		'pages'     => 'ids',
	);
	foreach ( $fields as $key => $type ) {
		$raw = isset( $in[ $key ] ) ? $in[ $key ] : '';
		if ( 'ids' === $type ) {
			$val = implode( ',', array_slice( array_filter( array_map( 'absint', (array) $raw ) ), 0, 300 ) );
		} else {
			$raw = is_array( $raw ) ? '' : trim( (string) $raw );
			if ( is_array( $type ) ) {
				$val = in_array( $raw, $type, true ) ? $raw : '';
			} elseif ( 'datetime' === $type ) {
				$val = ( preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $raw ) && dns_v4_promotion_ts( $raw ) ) ? $raw : ''; // A real date only (2026-13-45 is not).
			} elseif ( 'int' === $type ) {
				$val = '' === $raw ? '' : (string) absint( $raw );
			} elseif ( 'url' === $type ) {
				$val = esc_url_raw( $raw );
			} elseif ( 'shortcode' === $type ) {
				$val = dns_v4_clean_shortcode( $raw );
			} else {
				$val = mb_substr( sanitize_text_field( $raw ), 0, (int) $type );
			}
		}
		if ( '' === $val ) {
			delete_post_meta( $post_id, '_dns_v4_popup_' . $key );
		} else {
			update_post_meta( $post_id, '_dns_v4_popup_' . $key, $val );
		}
	}
}
add_action( 'save_post_' . DNS_V4_POPUP_CPT, 'dns_v4_popup_save' );

// Admin list: what's showing, when, where and how it starts.
add_filter(
	'manage_' . DNS_V4_POPUP_CPT . '_posts_columns',
	function ( $cols ) {
		$out = array();
		foreach ( $cols as $key => $label ) {
			if ( 'date' === $key ) {
				continue;
			}
			$out[ $key ] = $label;
			if ( 'title' === $key ) {
				$out['dns_v4_popup_state'] = __( 'Status', 'dns-theme-v4' );
				$out['dns_v4_popup_runs']  = __( 'Shows', 'dns-theme-v4' );
				$out['dns_v4_popup_where'] = __( 'Where', 'dns-theme-v4' );
				$out['dns_v4_popup_how']   = __( 'Opens', 'dns-theme-v4' );
			}
		}
		return $out;
	}
);
add_action(
	'manage_' . DNS_V4_POPUP_CPT . '_posts_custom_column',
	function ( $col, $post_id ) {
		$p = dns_v4_popup( $post_id );
		if ( ! $p ) {
			return;
		}
		switch ( $col ) {
			case 'dns_v4_popup_state':
				$labels = array(
					'running'  => __( 'Showing now', 'dns-theme-v4' ),
					'upcoming' => __( 'Scheduled', 'dns-theme-v4' ),
					'ended'    => __( 'Ended', 'dns-theme-v4' ),
					'draft'    => __( 'Not published', 'dns-theme-v4' ),
				);
				echo '<span class="dns-v4-promo-pill dns-v4-promo-pill--' . esc_attr( $p['state'] ) . '">' . esc_html( $labels[ $p['state'] ] ) . '</span>';
				break;
			case 'dns_v4_popup_runs':
				$fmt = get_option( 'date_format' ) . ' ' . get_option( 'time_format' );
				if ( $p['start_ts'] || $p['end_ts'] ) {
					echo esc_html( ( $p['start_ts'] ? wp_date( $fmt, $p['start_ts'] ) : __( 'Now', 'dns-theme-v4' ) ) . ' → ' . ( $p['end_ts'] ? wp_date( $fmt, $p['end_ts'] ) : __( 'No end', 'dns-theme-v4' ) ) );
				} else {
					esc_html_e( 'No dates', 'dns-theme-v4' );
				}
				break;
			case 'dns_v4_popup_where':
				$choices = dns_v4_popup_where_choices();
				echo esc_html( $choices[ $p['where'] ] );
				if ( 'mobile' === $p['device'] || 'desktop' === $p['device'] ) {
					echo '<br><span class="description">' . esc_html( 'mobile' === $p['device'] ? __( 'Phones only', 'dns-theme-v4' ) : __( 'Computers and tablets only', 'dns-theme-v4' ) ) . '</span>';
				}
				break;
			case 'dns_v4_popup_how':
				$how = array(
					/* translators: %d: seconds */
					'delay'  => sprintf( _n( 'After %d second', 'After %d seconds', $p['value'], 'dns-theme-v4' ), $p['value'] ),
					/* translators: %d: percent */
					'scroll' => sprintf( __( 'After scrolling %d%%', 'dns-theme-v4' ), $p['value'] ),
					'exit'   => __( 'When leaving', 'dns-theme-v4' ),
				);
				echo esc_html( $how[ $p['trigger'] ] );
				break;
		}
	},
	10,
	2
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( ! $screen || DNS_V4_POPUP_CPT !== $screen->post_type ) {
			return;
		}
		wp_add_inline_style( 'wp-admin', dns_v4_promotion_admin_css() . '.dns-v4-popup__pages{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:4px 16px;max-height:220px;overflow:auto;border:1px solid #dcdcde;border-radius:6px;padding:10px 12px}.dns-v4-popup__pages label{display:block}.dns-v4-promo-pill--draft{background:#f0f0f1;color:#50575e}.column-dns_v4_popup_state{width:130px}' );
		if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
		}
	}
);
