<?php
/**
 * Menu item options (Appearance → Menus → open any item), the same set as
 * the DSN Showcase theme:
 *
 *  - Icon — shown before the link in the footer and top bar menus;
 *  - Media — a Brand Logo (one image), a Slider (2+ images that crossfade)
 *    or a Video (muted, looping). Shown in mega menu columns; a logo also
 *    shows next to the item in dropdowns, the top bar and the mobile menu;
 *  - Full width image — the media fills the column (300px) instead of the
 *    compact size;
 *  - Background behind image — a light frame around the media;
 *  - Hide navigation title — only when the item has media: the title moves
 *    to the image's alt text / the video's label so the link stays
 *    accessible;
 *  - Badge — a small label after the title (e.g. "Early 2027", "New"), so
 *    an item can announce a coming release without any page behind it;
 *  - Subtle link — a smaller, lighter-weight link for secondary choices
 *    (e.g. "Used hot tubs" under Buyer resources);
 *  - Display as a button — in every menu;
 *  - Style as a column title — mega menu column links only.
 *
 * The values are stored under the Showcase theme's keys (`_dsn_menu_*`,
 * `_dsn_icon`), so menus built or imported there keep their settings. The
 * markup is rendered by inc/navigation.php.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icons offered for menu items, key => label (keys are dns_v4_icon() names).
 *
 * @return array
 */
function dns_v4_menu_icon_choices() {
	return array(
		'phone'     => __( 'Phone', 'dns-theme-v4' ),
		'mail'      => __( 'Mail', 'dns-theme-v4' ),
		'pin'       => __( 'Location', 'dns-theme-v4' ),
		'clock'     => __( 'Hours', 'dns-theme-v4' ),
		'wrench'    => __( 'Service & Repair', 'dns-theme-v4' ),
		'shield'    => __( 'Warranty', 'dns-theme-v4' ),
		'droplet'   => __( 'Water Care', 'dns-theme-v4' ),
		'truck'     => __( 'Delivery', 'dns-theme-v4' ),
		'calendar'  => __( 'Schedule / Book', 'dns-theme-v4' ),
		'chat'      => __( 'Contact / Chat', 'dns-theme-v4' ),
		'tag'       => __( 'Financing / Deals', 'dns-theme-v4' ),
		'thumbs-up' => __( 'Reviews', 'dns-theme-v4' ),
		'star'      => __( 'Featured', 'dns-theme-v4' ),
	);
}

/**
 * A menu item's options, read once per request.
 *
 * @param int $item_id Nav menu item (post) ID.
 * @return array type (logo|slider|video), images (int[]), video (int),
 *               full, bg, hide_title (only true when there is media or
 *               price signs to show instead of the title), button, column_title,
 *               divider (bool), badge (string), subtle (bool), icon,
 *               price (number of price signs, 0–5), price_grey (how many
 *               of them, at the end, are grey).
 */
function dns_v4_menu_item_data( $item_id ) {
	static $cache = array();
	$item_id = (int) $item_id;
	if ( isset( $cache[ $item_id ] ) ) {
		return $cache[ $item_id ];
	}
	$images = get_post_meta( $item_id, '_dsn_menu_images', true );
	$images = is_array( $images ) ? array_values( array_filter( array_map( 'absint', $images ) ) ) : array();
	if ( ! $images && absint( get_post_meta( $item_id, '_dsn_menu_image', true ) ) ) {
		// Items saved before multiple images were supported.
		$images = array( absint( get_post_meta( $item_id, '_dsn_menu_image', true ) ) );
	}
	$type = get_post_meta( $item_id, '_dsn_menu_media_type', true );
	if ( ! in_array( $type, array( 'logo', 'slider', 'video' ), true ) ) {
		$type = count( $images ) > 1 ? 'slider' : 'logo';
	}
	$video = 'video' === $type ? absint( get_post_meta( $item_id, '_dsn_menu_video', true ) ) : 0;
	if ( 'video' === $type ) {
		$images = array();
	} elseif ( 'logo' === $type ) {
		$images = array_slice( $images, 0, 1 );
	}
	$icon  = (string) get_post_meta( $item_id, '_dsn_icon', true );
	$badge = mb_substr( trim( (string) get_post_meta( $item_id, '_dns_v4_menu_badge', true ) ), 0, 24 );
	$signs = min( 5, absint( get_post_meta( $item_id, '_dns_v4_menu_price_signs', true ) ) );

	$cache[ $item_id ] = array(
		'type'         => $type,
		'images'       => $images,
		'video'        => $video,
		'full'         => '1' === get_post_meta( $item_id, '_dsn_menu_image_full_width', true ),
		'bg'           => '1' === get_post_meta( $item_id, '_dsn_menu_image_bg', true ),
		'hide_title'   => '1' === get_post_meta( $item_id, '_dsn_menu_hide_title', true ) && ( $images || $video || $signs ),
		'button'       => '1' === get_post_meta( $item_id, '_dsn_menu_is_button', true ),
		'column_title' => '1' === get_post_meta( $item_id, '_dsn_menu_is_column_title', true ),
		'divider'      => '1' === get_post_meta( $item_id, '_dns_v4_menu_divider', true ),
		'badge'        => $badge,
		'subtle'       => '1' === get_post_meta( $item_id, '_dns_v4_menu_subtle', true ),
		'icon'         => array_key_exists( $icon, dns_v4_menu_icon_choices() ) ? $icon : '',
		'price'        => $signs,
		'price_grey'   => min( $signs, absint( get_post_meta( $item_id, '_dns_v4_menu_price_grey', true ) ) ),
	);
	return $cache[ $item_id ];
}

/**
 * Empty options, for items that don't come from a WordPress menu.
 *
 * @return array
 */
function dns_v4_menu_item_defaults() {
	return array(
		'type'         => 'logo',
		'images'       => array(),
		'video'        => 0,
		'full'         => false,
		'bg'           => false,
		'hide_title'   => false,
		'button'       => false,
		'column_title' => false,
		'divider'      => false,
		'badge'        => '',
		'subtle'       => false,
		'icon'         => '',
		'price'        => 0,
		'price_grey'   => 0,
	);
}

// ── Price signs ───────────────────────────────────────────────────────────────

/**
 * Currency symbol for price signs: the shop's currency when WooCommerce is
 * active (so a euro shop shows €), otherwise $.
 *
 * @return string
 */
function dns_v4_menu_price_symbol() {
	$symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ) : '$';
	return (string) apply_filters( 'dns_v4_menu_price_symbol', '' !== $symbol ? $symbol : '$' );
}

/**
 * The small badge after a menu item's title (e.g. "Early 2027"). Part of the
 * link's name for screen readers.
 *
 * @param array $m       Item options.
 * @param bool  $overlay True to place it over the item's image or video (bottom right) instead of after the title.
 * @return string HTML ('' when the item has no badge).
 */
function dns_v4_menu_badge_html( $m, $overlay = false ) {
	if ( empty( $m['badge'] ) ) {
		return '';
	}
	$pos = $overlay ? 'absolute bottom-2 right-2 bg-accent text-on-accent shadow-soft' : 'ms-2 bg-ink/10 align-middle text-ink';
	return '<span class="nav-badge ' . $pos . ' inline-flex shrink-0 items-center rounded-full px-2 py-0.5 text-[10px] font-bold uppercase leading-none tracking-[.08em]">' . esc_html( $m['badge'] ) . '</span>';
}

/**
 * Price signs after a menu title, e.g. $$$$$ with the last two grey. The
 * coloured signs inherit the link colour; grey ones are the same colour
 * faded, so they work on light and dark headers. Screen readers hear
 * "Price level 3 of 5" instead of the symbols.
 *
 * @param array $m Item options.
 * @return string HTML ('' when the item has no price signs).
 */
function dns_v4_menu_price_html( $m ) {
	$signs = isset( $m['price'] ) ? (int) $m['price'] : 0;
	if ( $signs < 1 ) {
		return '';
	}
	$grey   = isset( $m['price_grey'] ) ? min( $signs, (int) $m['price_grey'] ) : 0;
	$symbol = dns_v4_menu_price_symbol();
	// No gap before the signs when they stand in for a hidden title.
	$html   = '<span class="dns-v4-price ' . ( empty( $m['hide_title'] ) ? 'ms-1.5 ' : '' ) . 'whitespace-nowrap font-semibold tracking-wide">';
	$html  .= '<span aria-hidden="true">' . esc_html( str_repeat( $symbol, $signs - $grey ) ) . '</span>';
	if ( $grey ) {
		$html .= '<span class="opacity-35" aria-hidden="true">' . esc_html( str_repeat( $symbol, $grey ) ) . '</span>';
	}
	/* translators: 1: price level, 2: highest price level */
	$html .= '<span class="sr-only">' . esc_html( sprintf( __( 'Price level %1$d of %2$d', 'dns-theme-v4' ), $signs - $grey, $signs ) ) . '</span>';
	return $html . '</span>';
}

// ── Media ─────────────────────────────────────────────────────────────────────

/**
 * Wrap media in the light frame when "Background behind image" is on.
 *
 * @param array  $m    Item options.
 * @param string $html Media HTML.
 * @return string
 */
function dns_v4_menu_media_frame( $m, $html ) {
	return $html && $m['bg'] ? '<span class="menu-media-bg">' . $html . '</span>' : $html;
}

/**
 * The item's first image (a logo next to its title, in any menu).
 *
 * @param array  $m     Item options.
 * @param string $class Image classes.
 * @param string $alt   Alt text: the title when it is hidden, else empty.
 * @return string HTML.
 */
function dns_v4_menu_image_html( $m, $class, $alt = '' ) {
	if ( ! $m['images'] ) {
		return '';
	}
	$html = wp_get_attachment_image(
		$m['images'][0],
		'medium',
		false,
		array(
			'class'    => $class,
			'loading'  => 'lazy',
			'decoding' => 'async',
			'alt'      => $alt,
			'data-menu-logo' => '1', // Sits on white in dark mode (app.css).
		)
	);
	return dns_v4_menu_media_frame( $m, (string) $html );
}

/**
 * The item's full media for mega menu columns: video, slider or one image.
 * Video and slider share a fixed 4:3 box so a column keeps its size.
 *
 * @param array  $m     Item options.
 * @param string $class Size classes.
 * @param string $alt   Alt text / video label: the title when it is hidden.
 * @return string HTML.
 */
function dns_v4_menu_media_html( $m, $class, $alt = '' ) {
	if ( $m['video'] ) {
		$url = wp_get_attachment_url( $m['video'] );
		if ( ! $url ) {
			return '';
		}
		$mime = get_post_mime_type( $m['video'] );
		// Paused until its menu panel opens (assets/js/app.js), so hidden menus don't stream video.
		$html = '<video class="' . esc_attr( $class ) . ' menu-media-box" muted loop playsinline preload="none" data-menu-video' . ( $alt ? ' aria-label="' . esc_attr( $alt ) . '"' : ' aria-hidden="true"' ) . '><source src="' . esc_url( $url ) . '" type="' . esc_attr( $mime ? $mime : 'video/mp4' ) . '"></video>';
		return dns_v4_menu_media_frame( $m, $html );
	}
	if ( count( $m['images'] ) < 2 ) {
		return dns_v4_menu_image_html( $m, $class, $alt );
	}
	$html = '<span class="menu-slideshow menu-media-box ' . esc_attr( $class ) . '" data-menu-slideshow>';
	foreach ( $m['images'] as $i => $id ) {
		$html .= wp_get_attachment_image(
			$id,
			'medium',
			false,
			array(
				'class'       => 'menu-slide' . ( 0 === $i ? ' is-active' : '' ),
				'loading'     => 'lazy',
				'alt'         => 0 === $i ? $alt : '',
				'aria-hidden' => 0 === $i ? 'false' : 'true',
			)
		);
	}
	$html .= '</span>';
	return dns_v4_menu_media_frame( $m, $html );
}

// ── Admin: Appearance → Menus ─────────────────────────────────────────────────

/**
 * Render the extra fields under a menu item.
 *
 * @param int     $item_id Menu item ID.
 * @param WP_Post $item    Menu item.
 */
function dns_v4_menu_item_fields( $item_id, $item ) {
	$m    = dns_v4_menu_item_data( $item_id );
	$name = 'dns_v4_menu[' . (int) $item_id . ']';
	$imgs = get_post_meta( $item_id, '_dsn_menu_images', true );
	$imgs = is_array( $imgs ) ? array_values( array_filter( array_map( 'absint', $imgs ) ) ) : $m['images'];
	$vid  = absint( get_post_meta( $item_id, '_dsn_menu_video', true ) );
	$cur  = (string) get_post_meta( $item_id, '_dsn_icon', true );
	?>
	<div class="dns-v4-menu-fields description-wide" data-menu-fields>
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>[present]" value="1">

		<p class="description description-wide">
			<label>
				<?php esc_html_e( 'Icon (footer and top bar menus)', 'dns-theme-v4' ); ?><br>
				<select class="widefat" name="<?php echo esc_attr( $name ); ?>[icon]">
					<option value=""><?php esc_html_e( '— None —', 'dns-theme-v4' ); ?></option>
					<?php foreach ( dns_v4_menu_icon_choices() as $dns_v4_key => $dns_v4_label ) : ?>
						<option value="<?php echo esc_attr( $dns_v4_key ); ?>" <?php selected( $cur, $dns_v4_key ); ?>><?php echo esc_html( $dns_v4_label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</p>

		<p class="description description-wide dns-v4-menu-price">
			<label>
				<?php
				/* translators: %s: currency symbol, e.g. $ */
				echo esc_html( sprintf( __( 'Price signs (%s)', 'dns-theme-v4' ), dns_v4_menu_price_symbol() ) );
				?>
				<select name="<?php echo esc_attr( $name ); ?>[price]">
					<option value="0"><?php esc_html_e( '— None —', 'dns-theme-v4' ); ?></option>
					<?php for ( $dns_v4_n = 1; $dns_v4_n <= 5; $dns_v4_n++ ) : ?>
						<option value="<?php echo (int) $dns_v4_n; ?>" <?php selected( $m['price'], $dns_v4_n ); ?>><?php echo esc_html( str_repeat( dns_v4_menu_price_symbol(), $dns_v4_n ) ); ?></option>
					<?php endfor; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'Grey at the end', 'dns-theme-v4' ); ?>
				<select name="<?php echo esc_attr( $name ); ?>[price_grey]">
					<?php for ( $dns_v4_n = 0; $dns_v4_n <= 4; $dns_v4_n++ ) : ?>
						<option value="<?php echo (int) $dns_v4_n; ?>" <?php selected( $m['price_grey'], $dns_v4_n ); ?>><?php echo (int) $dns_v4_n; ?></option>
					<?php endfor; ?>
				</select>
			</label>
			<br><span><?php esc_html_e( 'Shown after the title: 5 signs with 2 grey shows $$$$$ with the last two grey. The other signs use the menu link’s colour.', 'dns-theme-v4' ); ?></span>
		</p>

		<p class="description description-wide">
			<label>
				<?php esc_html_e( 'Badge (a small label after the title, or on the image when there is one, e.g. Early 2027 or New)', 'dns-theme-v4' ); ?><br>
				<input type="text" class="widefat" maxlength="24" name="<?php echo esc_attr( $name ); ?>[badge]" value="<?php echo esc_attr( $m['badge'] ); ?>">
			</label>
		</p>

		<fieldset class="description description-wide dns-v4-menu-media">
			<legend><?php esc_html_e( 'Media (shown in mega menu columns; a logo also shows in other menus)', 'dns-theme-v4' ); ?></legend>
			<?php
			foreach (
				array(
					'logo'   => __( 'Brand logo', 'dns-theme-v4' ),
					'slider' => __( 'Slider', 'dns-theme-v4' ),
					'video'  => __( 'Video', 'dns-theme-v4' ),
				) as $dns_v4_type => $dns_v4_label
			) :
				?>
				<label class="dns-v4-menu-media__type"><input type="radio" name="<?php echo esc_attr( $name ); ?>[type]" value="<?php echo esc_attr( $dns_v4_type ); ?>" data-menu-media-type <?php checked( $m['type'], $dns_v4_type ); ?>> <?php echo esc_html( $dns_v4_label ); ?></label>
			<?php endforeach; ?>

			<div data-menu-media-row="logo" <?php echo 'logo' === $m['type'] ? '' : 'hidden'; ?>>
				<p class="description"><?php esc_html_e( 'One image — e.g. a brand or product logo.', 'dns-theme-v4' ); ?></p>
				<?php dns_v4_menu_picker( $name . '[logo]', $imgs ? array( $imgs[0] ) : array(), 'image', false ); ?>
			</div>
			<div data-menu-media-row="slider" <?php echo 'slider' === $m['type'] ? '' : 'hidden'; ?>>
				<p class="description"><?php esc_html_e( 'Pick 2 or more images (Ctrl/Cmd-click) to fade between as a slideshow.', 'dns-theme-v4' ); ?></p>
				<?php dns_v4_menu_picker( $name . '[slider]', $imgs, 'image', true ); ?>
			</div>
			<div data-menu-media-row="video" <?php echo 'video' === $m['type'] ? '' : 'hidden'; ?>>
				<p class="description"><?php esc_html_e( 'Mega menu columns only — plays muted on a loop while the menu is open.', 'dns-theme-v4' ); ?></p>
				<?php dns_v4_menu_picker( $name . '[video]', $vid ? array( $vid ) : array(), 'video', false ); ?>
			</div>
		</fieldset>

		<?php
		foreach (
			array(
				'full'         => array( $m['full'], __( 'Full width image (fills the mega menu column instead of the compact size)', 'dns-theme-v4' ) ),
				'bg'           => array( $m['bg'], __( 'Add a light background behind the image', 'dns-theme-v4' ) ),
				'hide_title'   => array( '1' === get_post_meta( $item_id, '_dsn_menu_hide_title', true ), __( 'Hide navigation title (only when the item has an image, video or price signs — screen readers still hear the title)', 'dns-theme-v4' ) ),
				'subtle'       => array( $m['subtle'], __( 'Subtle link (smaller, lighter text for a secondary choice, e.g. Used hot tubs under Buyer resources)', 'dns-theme-v4' ) ),
				'button'       => array( $m['button'], __( 'Display as a button', 'dns-theme-v4' ) ),
				'column_title' => array( $m['column_title'], __( 'Style as a column title (mega menu column links only — drag it below other links to start a second heading in the same column)', 'dns-theme-v4' ) ),
				'divider'      => array( $m['divider'], __( 'Divider line above this item (light grey line between links in mega menu columns and dropdowns)', 'dns-theme-v4' ) ),
			) as $dns_v4_key => $dns_v4_field
		) :
			?>
			<p class="description description-wide">
				<label><input type="checkbox" name="<?php echo esc_attr( $name . '[' . $dns_v4_key . ']' ); ?>" value="1" <?php checked( $dns_v4_field[0] ); ?>> <?php echo esc_html( $dns_v4_field[1] ); ?></label>
			</p>
		<?php endforeach; ?>
	</div>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'dns_v4_menu_item_fields', 10, 2 );

/**
 * Media Library picker (assets/js/admin.js [data-media]).
 *
 * @param string $name     Input name.
 * @param int[]  $ids      Attachment IDs.
 * @param string $type     'image' or 'video'.
 * @param bool   $multiple Several files (stored comma separated).
 */
function dns_v4_menu_picker( $name, $ids, $type, $multiple ) {
	echo '<span class="dns-v4-media" data-media data-media-type="' . esc_attr( $type ) . '"' . ( $multiple ? ' data-media-multiple' : '' ) . '>';
	echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( implode( ',', array_map( 'absint', $ids ) ) ) . '" data-media-input>';
	echo '<span class="dns-v4-media__preview" data-media-preview>';
	foreach ( $ids as $id ) {
		$src = 'video' === $type ? '' : wp_get_attachment_image_url( $id, 'thumbnail' );
		if ( $src ) {
			echo '<img src="' . esc_url( $src ) . '" alt="">';
		} elseif ( $id ) {
			echo '<span class="dns-v4-media__file">' . esc_html( basename( (string) get_attached_file( $id ) ) ) . '</span>';
		}
	}
	echo '</span>';
	echo '<button type="button" class="button" data-media-pick>' . esc_html( 'video' === $type ? __( 'Select video', 'dns-theme-v4' ) : ( $multiple ? __( 'Select images', 'dns-theme-v4' ) : __( 'Select image', 'dns-theme-v4' ) ) ) . '</button> ';
	echo '<button type="button" class="button-link" data-media-clear>' . esc_html__( 'Remove', 'dns-theme-v4' ) . '</button>';
	echo '</span>';
}

/**
 * Save the extra fields. Only items whose fields were on the submitted form
 * are touched, so saving a menu elsewhere (e.g. the Customizer) keeps them.
 *
 * @param int $menu_id Menu ID.
 * @param int $item_id Menu item ID.
 */
function dns_v4_menu_item_save( $menu_id, $item_id ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Core checks the update-nav_menu nonce before saving menu items.
	if ( empty( $_POST['dns_v4_menu'][ $item_id ]['present'] ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$in   = wp_unslash( $_POST['dns_v4_menu'][ $item_id ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
	$ids  = function ( $raw ) {
		return array_values( array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
	};
	$type = isset( $in['type'] ) && in_array( $in['type'], array( 'logo', 'slider', 'video' ), true ) ? $in['type'] : 'logo';
	update_post_meta( $item_id, '_dsn_menu_media_type', $type );

	// Only the selected media type's field counts (the others are hidden but still submitted).
	if ( 'video' === $type ) {
		$video = $ids( isset( $in['video'] ) ? $in['video'] : '' );
		if ( $video ) {
			update_post_meta( $item_id, '_dsn_menu_video', $video[0] );
		} else {
			delete_post_meta( $item_id, '_dsn_menu_video' );
		}
	} else {
		$images = $ids( isset( $in[ $type ] ) ? $in[ $type ] : '' );
		$images = 'logo' === $type ? array_slice( $images, 0, 1 ) : $images;
		if ( $images ) {
			update_post_meta( $item_id, '_dsn_menu_images', $images );
		} else {
			delete_post_meta( $item_id, '_dsn_menu_images' );
		}
		delete_post_meta( $item_id, '_dsn_menu_image' );
	}

	$badge = isset( $in['badge'] ) ? mb_substr( sanitize_text_field( $in['badge'] ), 0, 24 ) : '';
	if ( '' !== $badge ) {
		update_post_meta( $item_id, '_dns_v4_menu_badge', $badge );
	} else {
		delete_post_meta( $item_id, '_dns_v4_menu_badge' );
	}

	$icon = isset( $in['icon'] ) ? sanitize_key( $in['icon'] ) : '';
	if ( $icon && array_key_exists( $icon, dns_v4_menu_icon_choices() ) ) {
		update_post_meta( $item_id, '_dsn_icon', $icon );
	} else {
		delete_post_meta( $item_id, '_dsn_icon' );
	}

	// Price signs: up to 5, and never more grey signs than signs.
	$signs = isset( $in['price'] ) ? min( 5, absint( $in['price'] ) ) : 0;
	$grey  = isset( $in['price_grey'] ) ? min( $signs, absint( $in['price_grey'] ) ) : 0;
	if ( $signs ) {
		update_post_meta( $item_id, '_dns_v4_menu_price_signs', $signs );
	} else {
		delete_post_meta( $item_id, '_dns_v4_menu_price_signs' );
	}
	if ( $signs && $grey ) {
		update_post_meta( $item_id, '_dns_v4_menu_price_grey', $grey );
	} else {
		delete_post_meta( $item_id, '_dns_v4_menu_price_grey' );
	}

	$flags = array(
		'full'         => '_dsn_menu_image_full_width',
		'bg'           => '_dsn_menu_image_bg',
		'hide_title'   => '_dsn_menu_hide_title',
		'button'       => '_dsn_menu_is_button',
		'column_title' => '_dsn_menu_is_column_title',
		'divider'      => '_dns_v4_menu_divider',
		'subtle'       => '_dns_v4_menu_subtle',
	);
	foreach ( $flags as $key => $meta ) {
		if ( ! empty( $in[ $key ] ) ) {
			update_post_meta( $item_id, $meta, '1' );
		} else {
			delete_post_meta( $item_id, $meta );
		}
	}
}
add_action( 'wp_update_nav_menu_item', 'dns_v4_menu_item_save', 10, 2 );

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'nav-menus.php' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
		wp_add_inline_style( 'nav-menus', '.dns-v4-menu-fields{clear:both;margin:6px 0 10px;padding-top:6px;border-top:1px solid #eee}.dns-v4-menu-media{margin:8px 0}.dns-v4-menu-price label{margin-right:14px}.dns-v4-menu-media legend{margin-bottom:4px}.dns-v4-menu-media__type{margin-right:14px}.dns-v4-media{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:4px}.dns-v4-media__preview{display:flex;gap:6px;flex-wrap:wrap}.dns-v4-media__preview img{max-width:80px;max-height:50px;display:block;border-radius:3px}.dns-v4-media__file{font-size:12px;color:#50575e}' );
	}
);
