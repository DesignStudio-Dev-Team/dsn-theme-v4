<?php
/**
 * Notification bar functions — copied unchanged from the DSN Showcase V4
 * theme (inc/template-tags.php): field defaults and choices, sanitizing,
 * the editor fields, active-bar selection and the front-end bar markup.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for a blank notification bar row.
 */
function dsn_notification_row_defaults() {
	return array(
		'id'                 => '',
		'enabled'            => '1',
		'message'            => '',
		'link_text'          => '',
		'link_url'           => '',
		'link_as_button'     => '0',
		'button_color'       => '',
		'button_text_color'  => '',
		'start_date'         => '',
		'end_date'           => '',
		'bg_type'            => 'color',
		'bg_color'           => '',
		'gradient_color_1'   => '',
		'gradient_color_2'   => '',
		'gradient_direction' => 'right',
		'bg_texture'         => 'dots',
		'bg_image_desktop'   => 0,
		'bg_image_mobile'    => 0,
		'text_color'         => '',
		'animation'          => 'top',
		'text_size'          => 'normal',
	);
}

/**
 * Curated Left/Center/Right choices for every alignment field on the
 * "2 Column" and "Interest in Forms" page templates — the page Title
 * Alignment and each column's Heading Alignment all share this one list
 * (inc/two-column-page-meta.php, inc/split-page-meta.php) and their
 * sanitizers so none of them can drift apart. Maps directly to a
 * `text-{key}` Tailwind class on the relevant wrapper in each template.
 */
function dsn_get_alignments() {
	return array(
		'left'   => __( 'Left', 'dns-theme-v4' ),
		'center' => __( 'Center', 'dns-theme-v4' ),
		'right'  => __( 'Right', 'dns-theme-v4' ),
	);
}

/**
 * Render one of those Left/Center/Right radio groups. $default is what an
 * unset value falls back to for display purposes only — it's the caller's
 * job to apply that same default when actually reading the saved value
 * back out on the front end, so the two never disagree about what "unset"
 * looks like.
 */
function dsn_render_alignment_field( $name, $current, $default = 'center' ) {
	$current = $current ? $current : $default;
	foreach ( dsn_get_alignments() as $key => $label ) {
		printf(
			'<label style="margin-right:20px;"><input type="radio" name="%1$s" value="%2$s" %3$s /> %4$s</label>',
			esc_attr( $name ),
			esc_attr( $key ),
			checked( $current, $key, false ),
			esc_html( $label )
		);
	}
}

function dsn_get_notification_bg_types() {
	return array(
		'color'    => __( 'Color', 'dns-theme-v4' ),
		'gradient' => __( 'Gradient', 'dns-theme-v4' ),
		'texture'  => __( 'Texture', 'dns-theme-v4' ),
		'image'    => __( 'Image', 'dns-theme-v4' ),
	);
}

/**
 * Curated gradient directions — keys have to survive sanitize_key() (no
 * spaces), so the actual CSS `linear-gradient()` direction each one maps
 * to lives in dsn_notification_gradient_css_direction() instead of here.
 */
function dsn_get_notification_gradient_directions() {
	return array(
		'right'    => __( 'Left → Right', 'dns-theme-v4' ),
		'left'     => __( 'Right → Left', 'dns-theme-v4' ),
		'bottom'   => __( 'Top → Bottom', 'dns-theme-v4' ),
		'diagonal' => __( 'Diagonal', 'dns-theme-v4' ),
	);
}

/**
 * The actual CSS `linear-gradient()` direction for a
 * dsn_get_notification_gradient_directions() key.
 */
function dsn_notification_gradient_css_direction( $direction ) {
	$map = array(
		'right'    => 'to right',
		'left'     => 'to left',
		'bottom'   => 'to bottom',
		'diagonal' => '135deg',
	);
	return isset( $map[ $direction ] ) ? $map[ $direction ] : 'to right';
}

/**
 * A small, curated set of subtle repeating-pattern textures — plain CSS
 * (see .dsn-notif-texture-* in assets/css/style.css and
 * assets/css/admin-options.css), no image assets to manage. Each is a
 * light overlay meant to sit on top of the row's own Background Color.
 */
function dsn_get_notification_textures() {
	return array(
		'dots'     => __( 'Dots', 'dns-theme-v4' ),
		'diagonal' => __( 'Diagonal Lines', 'dns-theme-v4' ),
		'grid'     => __( 'Grid', 'dns-theme-v4' ),
		'waves'    => __( 'Waves', 'dns-theme-v4' ),
	);
}

/**
 * Quick-pick presets for the Background Color dropdown — the theme's own
 * palette, so a bar can be set to "Ember" or "Ink" without knowing (or
 * looking up) its hex value. Picking one just fills in the swatch/hex
 * field next to it (initNotificationBgColorPreset() in admin-options.js);
 * nothing is saved from the dropdown's own value.
 */
function dsn_get_notification_color_presets() {
	return array(
		'#0f2e33' => __( 'Ink', 'dns-theme-v4' ),
		'#114b54' => __( 'Deep Water', 'dns-theme-v4' ),
		'#c1481f' => __( 'Ember', 'dns-theme-v4' ),
		'#9c3a17' => __( 'Ember Dark', 'dns-theme-v4' ),
		'#f5f7f3' => __( 'Foam', 'dns-theme-v4' ),
		'#5e7a76' => __( 'Steam', 'dns-theme-v4' ),
		'#ffffff' => __( 'White', 'dns-theme-v4' ),
	);
}

/**
 * Curated entrance-animation directions for a notification bar — set per
 * row (Theme Theme Settings → Notifications) rather than sitewide, since
 * different bars can reasonably want different entrances. Shared by the
 * admin dropdown and the sanitizer.
 */
function dsn_get_notification_animations() {
	return array(
		'top'    => __( 'Slide from top', 'dns-theme-v4' ),
		'bottom' => __( 'Slide from bottom', 'dns-theme-v4' ),
		'left'   => __( 'Slide from left', 'dns-theme-v4' ),
		'right'  => __( 'Slide from right', 'dns-theme-v4' ),
	);
}

/**
 * Curated text sizes for a notification bar's message/link — set per row
 * so one particularly important bar can stand out without changing every
 * other bar. Shared by the admin dropdown, the sanitizer, and the
 * Tailwind class each maps to on the front end.
 */
function dsn_get_notification_text_sizes() {
	return array(
		'small'  => __( 'Small', 'dns-theme-v4' ),
		'normal' => __( 'Normal', 'dns-theme-v4' ),
		'large'  => __( 'Large', 'dns-theme-v4' ),
	);
}

/**
 * Sanitize ONE notification bar row, posted from its own dedicated edit
 * page (page-templates-free admin screen — see
 * inc/notification-edit-page.php) rather than a repeater. Returns false
 * if the row has no message — there's nothing valid to save, and unlike
 * the old repeater (which silently dropped a blank row so an in-progress
 * "Add" row didn't break the rest of the form), a dedicated single-row
 * page can and should bounce the admin back with a real validation error
 * instead.
 *
 * $id is supplied by the caller (the save handler), not read from $row —
 * it already knows whether this is an existing bar's stable id or a freshly
 * generated one for a new bar, and keeping id assignment out of user input
 * entirely avoids ever having to sanitize/validate it here.
 */
function dsn_sanitize_single_notification_row( $row, $id ) {
	$row = is_array( $row ) ? $row : array();

	$message = isset( $row['message'] ) ? wp_kses_post( wp_unslash( $row['message'] ) ) : '';
	if ( '' === trim( wp_strip_all_tags( $message ) ) ) {
		return false;
	}

	$animations = array_keys( dsn_get_notification_animations() );
	$text_sizes = array_keys( dsn_get_notification_text_sizes() );

	$start_date = isset( $row['start_date'] ) ? sanitize_text_field( wp_unslash( $row['start_date'] ) ) : '';
	$end_date   = isset( $row['end_date'] ) ? sanitize_text_field( wp_unslash( $row['end_date'] ) ) : '';
	$start_date = ( $start_date && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $start_date ) ) ? $start_date : '';
	$end_date   = ( $end_date && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $end_date ) ) ? $end_date : '';

	$dsn_hex = function ( $value ) {
		$value = trim( (string) $value );
		return ( $value && preg_match( '/^#[a-fA-F0-9]{6}$/', $value ) ) ? $value : '';
	};

	$bg_color          = isset( $row['bg_color'] ) ? $dsn_hex( wp_unslash( $row['bg_color'] ) ) : '';
	$text_color        = isset( $row['text_color'] ) ? $dsn_hex( wp_unslash( $row['text_color'] ) ) : '';
	$button_color      = isset( $row['button_color'] ) ? $dsn_hex( wp_unslash( $row['button_color'] ) ) : '';
	$button_text_color = isset( $row['button_text_color'] ) ? $dsn_hex( wp_unslash( $row['button_text_color'] ) ) : '';
	$gradient_color_1  = isset( $row['gradient_color_1'] ) ? $dsn_hex( wp_unslash( $row['gradient_color_1'] ) ) : '';
	$gradient_color_2  = isset( $row['gradient_color_2'] ) ? $dsn_hex( wp_unslash( $row['gradient_color_2'] ) ) : '';

	$animation = isset( $row['animation'] ) ? sanitize_key( $row['animation'] ) : '';
	$animation = in_array( $animation, $animations, true ) ? $animation : 'top';

	$text_size = isset( $row['text_size'] ) ? sanitize_key( $row['text_size'] ) : '';
	$text_size = in_array( $text_size, $text_sizes, true ) ? $text_size : 'normal';

	$bg_type = isset( $row['bg_type'] ) ? sanitize_key( $row['bg_type'] ) : '';
	$bg_type = in_array( $bg_type, array_keys( dsn_get_notification_bg_types() ), true ) ? $bg_type : 'color';

	$gradient_direction = isset( $row['gradient_direction'] ) ? sanitize_key( $row['gradient_direction'] ) : '';
	$gradient_direction = in_array( $gradient_direction, array_keys( dsn_get_notification_gradient_directions() ), true ) ? $gradient_direction : 'right';

	$bg_texture = isset( $row['bg_texture'] ) ? sanitize_key( $row['bg_texture'] ) : '';
	$bg_texture = in_array( $bg_texture, array_keys( dsn_get_notification_textures() ), true ) ? $bg_texture : 'dots';

	return array(
		'id'                 => $id,
		'enabled'            => ! empty( $row['enabled'] ) ? '1' : '0',
		'message'            => $message,
		'link_text'          => isset( $row['link_text'] ) ? sanitize_text_field( wp_unslash( $row['link_text'] ) ) : '',
		'link_url'           => isset( $row['link_url'] ) ? esc_url_raw( trim( $row['link_url'] ) ) : '',
		'link_as_button'     => ! empty( $row['link_as_button'] ) ? '1' : '0',
		'button_color'       => $button_color,
		'button_text_color'  => $button_text_color,
		'start_date'         => $start_date,
		'end_date'           => $end_date,
		'bg_type'            => $bg_type,
		'bg_color'           => $bg_color,
		'gradient_color_1'   => $gradient_color_1,
		'gradient_color_2'   => $gradient_color_2,
		'gradient_direction' => $gradient_direction,
		'bg_texture'         => $bg_texture,
		'bg_image_desktop'   => isset( $row['bg_image_desktop'] ) ? absint( $row['bg_image_desktop'] ) : 0,
		'bg_image_mobile'    => isset( $row['bg_image_mobile'] ) ? absint( $row['bg_image_mobile'] ) : 0,
		'text_color'         => $text_color,
		'animation'          => $animation,
		'text_size'          => $text_size,
	);
}

/**
 * Render the full field set for ONE notification bar — used only by the
 * dedicated "Edit Notification Bar" admin page (inc/notification-edit-page.php),
 * which shows exactly one of these per page load, so unlike the old
 * repeater row this needs no index/array-key in its field names (always
 * "notification[...]"), no drag handle, no Remove button, and no
 * collapsible <details> — there's nothing else on the page to collapse
 * against. Every field keeps the same name *suffix* the old repeater row
 * used (e.g. "[message]", "[bg_type]"), since initNotificationPreview()/
 * initNotificationBgTypeToggle()/initNotificationBgColorPreset() in
 * admin-options.js match fields that way and needed no changes to keep
 * working here.
 *
 * @param array $row Already merged with dsn_notification_row_defaults()
 *                    by the caller.
 */
function dsn_render_notification_fields( $row ) {
	$base = 'notification';

	$dsn_preview_text_color = $row['text_color'] ? $row['text_color'] : '#ffffff';
	$dsn_preview_font_sizes = array( 'small' => '12px', 'normal' => '14px', 'large' => '18px' );
	$dsn_preview_font_size  = isset( $dsn_preview_font_sizes[ $row['text_size'] ] ) ? $dsn_preview_font_sizes[ $row['text_size'] ] : '14px';
	$dsn_show_as_link       = $row['link_text'] && '1' !== $row['link_as_button'];
	$dsn_show_as_button     = $row['link_text'] && '1' === $row['link_as_button'];

	// This initial, server-rendered preview only needs to be roughly right
	// for the moment the page loads — initNotificationPreview() in
	// admin-options.js takes over and keeps it live from here as fields
	// change, including re-deriving all of this same logic client-side.
	$dsn_preview_texture_class = '';
	switch ( $row['bg_type'] ) {
		case 'gradient':
			$dsn_preview_bg_style = $row['gradient_color_1'] && $row['gradient_color_2']
				? 'background-image:linear-gradient(' . dsn_notification_gradient_css_direction( $row['gradient_direction'] ) . ',' . $row['gradient_color_1'] . ',' . $row['gradient_color_2'] . ');'
				: 'background:#c1481f;';
			break;
		case 'texture':
			$dsn_preview_bg_style     = 'background-color:' . ( $row['bg_color'] ? $row['bg_color'] : '#c1481f' ) . ';';
			$dsn_preview_texture_class = ' dsn-notif-texture-' . $row['bg_texture'];
			break;
		case 'image':
			$dsn_preview_image_id = $row['bg_image_desktop'] ? $row['bg_image_desktop'] : $row['bg_image_mobile'];
			$dsn_preview_bg_style = $dsn_preview_image_id
				? 'background-image:url(' . esc_url( wp_get_attachment_image_url( $dsn_preview_image_id, 'medium' ) ) . ');background-size:cover;background-position:center;'
				: 'background:#c1481f;';
			break;
		case 'color':
		default:
			$dsn_preview_bg_style = 'background:' . ( $row['bg_color'] ? $row['bg_color'] : '#c1481f' ) . ';';
			break;
	}
	?>
	<div data-notification-row>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Active', 'dns-theme-v4' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="<?php echo esc_attr( $base ); ?>[enabled]" value="1" <?php checked( $row['enabled'], '1' ); ?> />
						<?php esc_html_e( 'Show this bar on the site (when within its date range below, if set)', 'dns-theme-v4' ); ?>
					</label>
				</td>
			</tr>
		</table>

		<?php
		/**
		 * A live styled preview of the bar itself, kept up to date as the
		 * fields below change by initNotificationPreview() in
		 * admin-options.js (event-delegated, matches fields by name suffix
		 * rather than needing extra data attributes on every input).
		 */
		?>
		<div class="dsn-notification-bar-preview<?php echo esc_attr( $dsn_preview_texture_class ); ?>" data-notification-preview style="<?php echo esc_attr( $dsn_preview_bg_style . 'color:' . $dsn_preview_text_color . ';' ); ?>">
			<span class="dsn-notification-bar-preview-text" data-notification-preview-text style="font-size:<?php echo esc_attr( $dsn_preview_font_size ); ?>;"><?php echo esc_html( $row['message'] ? wp_strip_all_tags( $row['message'] ) : __( 'Your message will appear here', 'dns-theme-v4' ) ); ?></span>
			<span class="dsn-notification-bar-preview-link" data-notification-preview-link <?php echo $dsn_show_as_link ? '' : 'hidden'; ?>><?php echo esc_html( $row['link_text'] ); ?></span>
			<span class="dsn-notification-bar-preview-button" data-notification-preview-button style="background-color:<?php echo esc_attr( $row['button_color'] ? $row['button_color'] : '#c1481f' ); ?>;color:<?php echo esc_attr( $row['button_text_color'] ? $row['button_text_color'] : '#ffffff' ); ?>;" <?php echo $dsn_show_as_button ? '' : 'hidden'; ?>><?php echo esc_html( $row['link_text'] ); ?></span>
		</div>

		<h2 class="title"><?php esc_html_e( 'Message', 'dns-theme-v4' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><label for="dsn-notification-message"><?php esc_html_e( 'Message', 'dns-theme-v4' ); ?></label></th>
				<td><input type="text" id="dsn-notification-message" name="<?php echo esc_attr( $base ); ?>[message]" value="<?php echo esc_attr( $row['message'] ); ?>" class="large-text" placeholder="<?php esc_attr_e( 'e.g. Memorial Day Sale — 10% off all spas through May 27th', 'dns-theme-v4' ); ?>" /></td>
			</tr>
		</table>

		<h2 class="title"><?php esc_html_e( 'Link', 'dns-theme-v4' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><label for="dsn-notification-link-text"><?php esc_html_e( 'Link Text', 'dns-theme-v4' ); ?></label></th>
				<td><input type="text" id="dsn-notification-link-text" name="<?php echo esc_attr( $base ); ?>[link_text]" value="<?php echo esc_attr( $row['link_text'] ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Shop Now', 'dns-theme-v4' ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="dsn-notification-link-url"><?php esc_html_e( 'Link URL', 'dns-theme-v4' ); ?></label></th>
				<td><input type="url" id="dsn-notification-link-url" name="<?php echo esc_attr( $base ); ?>[link_url]" value="<?php echo esc_attr( $row['link_url'] ); ?>" class="regular-text" placeholder="https://example.com/sale" /></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Show As Button', 'dns-theme-v4' ); ?></th>
				<td>
					<label>
						<input type="checkbox" name="<?php echo esc_attr( $base ); ?>[link_as_button]" value="1" data-default-unchecked <?php checked( $row['link_as_button'], '1' ); ?> />
						<?php esc_html_e( 'Show link as a button', 'dns-theme-v4' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Button Color', 'dns-theme-v4' ); ?></th>
				<td>
					<span class="dsn-color-field-wrap">
						<input type="color" class="dsn-color-swatch" value="<?php echo esc_attr( $row['button_color'] ? $row['button_color'] : '#c1481f' ); ?>" aria-label="<?php esc_attr_e( 'Pick a color', 'dns-theme-v4' ); ?>" />
						<input type="text" class="dsn-color-field regular-text" name="<?php echo esc_attr( $base ); ?>[button_color]" value="<?php echo esc_attr( $row['button_color'] ); ?>" pattern="^#[0-9a-fA-F]{6}$" placeholder="<?php esc_attr_e( 'default', 'dns-theme-v4' ); ?>" />
					</span>
					<p class="description"><?php esc_html_e( 'Used only when "Show link as a button" is checked.', 'dns-theme-v4' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Button Text Color', 'dns-theme-v4' ); ?></th>
				<td>
					<span class="dsn-color-field-wrap">
						<input type="color" class="dsn-color-swatch" value="<?php echo esc_attr( $row['button_text_color'] ? $row['button_text_color'] : '#ffffff' ); ?>" aria-label="<?php esc_attr_e( 'Pick a color', 'dns-theme-v4' ); ?>" />
						<input type="text" class="dsn-color-field regular-text" name="<?php echo esc_attr( $base ); ?>[button_text_color]" value="<?php echo esc_attr( $row['button_text_color'] ); ?>" pattern="^#[0-9a-fA-F]{6}$" placeholder="<?php esc_attr_e( 'default (white)', 'dns-theme-v4' ); ?>" />
					</span>
					<p class="description"><?php esc_html_e( 'Used only when "Show link as a button" is checked.', 'dns-theme-v4' ); ?></p>
				</td>
			</tr>
		</table>

		<h2 class="title"><?php esc_html_e( 'Schedule', 'dns-theme-v4' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><label for="dsn-notification-start-date"><?php esc_html_e( 'Show From', 'dns-theme-v4' ); ?></label></th>
				<td><input type="date" id="dsn-notification-start-date" name="<?php echo esc_attr( $base ); ?>[start_date]" value="<?php echo esc_attr( $row['start_date'] ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="dsn-notification-end-date"><?php esc_html_e( 'Show Until', 'dns-theme-v4' ); ?></label></th>
				<td><input type="date" id="dsn-notification-end-date" name="<?php echo esc_attr( $base ); ?>[end_date]" value="<?php echo esc_attr( $row['end_date'] ); ?>" /></td>
			</tr>
		</table>

		<h2 class="title"><?php esc_html_e( 'Background', 'dns-theme-v4' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Background Type', 'dns-theme-v4' ); ?></th>
				<td>
					<span class="dsn-notification-bg-type-choices">
						<?php foreach ( dsn_get_notification_bg_types() as $dsn_bg_type_val => $dsn_bg_type_label ) : ?>
							<label>
								<input
									type="radio"
									name="<?php echo esc_attr( $base ); ?>[bg_type]"
									value="<?php echo esc_attr( $dsn_bg_type_val ); ?>"
									data-notification-bg-type-radio
									<?php checked( $row['bg_type'], $dsn_bg_type_val ); ?>
								/>
								<?php echo esc_html( $dsn_bg_type_label ); ?>
							</label>
						<?php endforeach; ?>
					</span>
				</td>
			</tr>
			<tr data-bg-type="color texture" style="<?php echo in_array( $row['bg_type'], array( 'color', 'texture' ), true ) ? '' : 'display:none;'; ?>">
				<th><?php esc_html_e( 'Background Color', 'dns-theme-v4' ); ?></th>
				<td>
					<select class="dsn-notification-color-preset" data-notification-color-preset>
						<option value=""><?php esc_html_e( 'Custom…', 'dns-theme-v4' ); ?></option>
						<?php foreach ( dsn_get_notification_color_presets() as $dsn_preset_hex => $dsn_preset_label ) : ?>
							<option value="<?php echo esc_attr( $dsn_preset_hex ); ?>" <?php selected( $row['bg_color'], $dsn_preset_hex ); ?>><?php echo esc_html( $dsn_preset_label ); ?></option>
						<?php endforeach; ?>
					</select>
					<span class="dsn-color-field-wrap">
						<input type="color" class="dsn-color-swatch" value="<?php echo esc_attr( $row['bg_color'] ? $row['bg_color'] : '#c1481f' ); ?>" aria-label="<?php esc_attr_e( 'Pick a color', 'dns-theme-v4' ); ?>" />
						<input type="text" class="dsn-color-field regular-text" name="<?php echo esc_attr( $base ); ?>[bg_color]" value="<?php echo esc_attr( $row['bg_color'] ); ?>" pattern="^#[0-9a-fA-F]{6}$" placeholder="<?php esc_attr_e( 'default', 'dns-theme-v4' ); ?>" />
					</span>
					<p class="description"><?php esc_html_e( 'Also used as the base color underneath a Texture.', 'dns-theme-v4' ); ?></p>
				</td>
			</tr>
			<tr data-bg-type="gradient" style="<?php echo 'gradient' === $row['bg_type'] ? '' : 'display:none;'; ?>">
				<th><?php esc_html_e( 'Gradient Colors', 'dns-theme-v4' ); ?></th>
				<td>
					<span class="dsn-color-field-wrap">
						<input type="color" class="dsn-color-swatch" value="<?php echo esc_attr( $row['gradient_color_1'] ? $row['gradient_color_1'] : '#c1481f' ); ?>" aria-label="<?php esc_attr_e( 'Pick the first color', 'dns-theme-v4' ); ?>" />
						<input type="text" class="dsn-color-field regular-text" name="<?php echo esc_attr( $base ); ?>[gradient_color_1]" value="<?php echo esc_attr( $row['gradient_color_1'] ); ?>" pattern="^#[0-9a-fA-F]{6}$" placeholder="<?php esc_attr_e( 'first color', 'dns-theme-v4' ); ?>" />
					</span>
					<span class="dsn-color-field-wrap">
						<input type="color" class="dsn-color-swatch" value="<?php echo esc_attr( $row['gradient_color_2'] ? $row['gradient_color_2'] : '#9c3a17' ); ?>" aria-label="<?php esc_attr_e( 'Pick the second color', 'dns-theme-v4' ); ?>" />
						<input type="text" class="dsn-color-field regular-text" name="<?php echo esc_attr( $base ); ?>[gradient_color_2]" value="<?php echo esc_attr( $row['gradient_color_2'] ); ?>" pattern="^#[0-9a-fA-F]{6}$" placeholder="<?php esc_attr_e( 'second color', 'dns-theme-v4' ); ?>" />
					</span>
				</td>
			</tr>
			<tr data-bg-type="gradient" style="<?php echo 'gradient' === $row['bg_type'] ? '' : 'display:none;'; ?>">
				<th><?php esc_html_e( 'Gradient Direction', 'dns-theme-v4' ); ?></th>
				<td>
					<select name="<?php echo esc_attr( $base ); ?>[gradient_direction]">
						<?php foreach ( dsn_get_notification_gradient_directions() as $dsn_dir_val => $dsn_dir_label ) : ?>
							<option value="<?php echo esc_attr( $dsn_dir_val ); ?>" <?php selected( $row['gradient_direction'], $dsn_dir_val ); ?>><?php echo esc_html( $dsn_dir_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr data-bg-type="texture" style="<?php echo 'texture' === $row['bg_type'] ? '' : 'display:none;'; ?>">
				<th><?php esc_html_e( 'Texture Pattern', 'dns-theme-v4' ); ?></th>
				<td>
					<select name="<?php echo esc_attr( $base ); ?>[bg_texture]">
						<?php foreach ( dsn_get_notification_textures() as $dsn_texture_val => $dsn_texture_label ) : ?>
							<option value="<?php echo esc_attr( $dsn_texture_val ); ?>" <?php selected( $row['bg_texture'], $dsn_texture_val ); ?>><?php echo esc_html( $dsn_texture_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr data-bg-type="image" data-notification-bg-image="desktop" style="<?php echo 'image' === $row['bg_type'] ? '' : 'display:none;'; ?>">
				<th><?php esc_html_e( 'Desktop Image', 'dns-theme-v4' ); ?></th>
				<td><?php dsn_render_media_picker_field( $base . '[bg_image_desktop]', $row['bg_image_desktop'], 'image' ); ?></td>
			</tr>
			<tr data-bg-type="image" data-notification-bg-image="mobile" style="<?php echo 'image' === $row['bg_type'] ? '' : 'display:none;'; ?>">
				<th><?php esc_html_e( 'Mobile Image', 'dns-theme-v4' ); ?></th>
				<td>
					<?php dsn_render_media_picker_field( $base . '[bg_image_mobile]', $row['bg_image_mobile'], 'image' ); ?>
					<p class="description"><?php esc_html_e( 'Optional — falls back to the desktop image below the tablet breakpoint if left empty. A short, wide crop works best on both.', 'dns-theme-v4' ); ?></p>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Text Color', 'dns-theme-v4' ); ?></th>
				<td>
					<span class="dsn-color-field-wrap">
						<input type="color" class="dsn-color-swatch" value="<?php echo esc_attr( $row['text_color'] ? $row['text_color'] : '#ffffff' ); ?>" aria-label="<?php esc_attr_e( 'Pick a color', 'dns-theme-v4' ); ?>" />
						<input type="text" class="dsn-color-field regular-text" name="<?php echo esc_attr( $base ); ?>[text_color]" value="<?php echo esc_attr( $row['text_color'] ); ?>" pattern="^#[0-9a-fA-F]{6}$" placeholder="<?php esc_attr_e( 'default', 'dns-theme-v4' ); ?>" />
					</span>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Text Size', 'dns-theme-v4' ); ?></th>
				<td>
					<select name="<?php echo esc_attr( $base ); ?>[text_size]">
						<?php foreach ( dsn_get_notification_text_sizes() as $dsn_size_val => $dsn_size_label ) : ?>
							<option value="<?php echo esc_attr( $dsn_size_val ); ?>" <?php selected( $row['text_size'], $dsn_size_val ); ?>><?php echo esc_html( $dsn_size_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Entrance Animation', 'dns-theme-v4' ); ?></th>
				<td>
					<select name="<?php echo esc_attr( $base ); ?>[animation]">
						<?php foreach ( dsn_get_notification_animations() as $dsn_anim_val => $dsn_anim_label ) : ?>
							<option value="<?php echo esc_attr( $dsn_anim_val ); ?>" <?php selected( $row['animation'], $dsn_anim_val ); ?>><?php echo esc_html( $dsn_anim_label ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
		</table>
	</div>
	<?php
}

/**
 * Notification bars currently due to show: enabled, and (if set) today
 * falls within the row's start/end date range — checked against the
 * site's configured timezone, not the server's, so scheduling matches
 * what the admin actually sees in the date pickers.
 */
function dsn_get_active_notification_bars() {
	if ( '1' !== dsn_get_option( 'notifications_enabled', '1' ) ) {
		return array();
	}

	$rows   = dsn_get_option( 'notification_bars', array() );
	$rows   = is_array( $rows ) ? $rows : array();
	$today  = current_time( 'Y-m-d' );
	$active = array();

	foreach ( $rows as $row ) {
		if ( empty( $row['enabled'] ) || '1' !== $row['enabled'] ) {
			continue;
		}
		if ( empty( $row['message'] ) ) {
			continue;
		}
		if ( ! empty( $row['start_date'] ) && $today < $row['start_date'] ) {
			continue;
		}
		if ( ! empty( $row['end_date'] ) && $today > $row['end_date'] ) {
			continue;
		}
		$active[] = $row;
	}

	/**
	 * Filters the bars due to show. Promotions use it to show their bar only
	 * while the promotion runs, to the minute (inc/promotions.php).
	 *
	 * @param array $active Bars.
	 */
	return apply_filters( 'dns_v4_active_notification_bars', $active );
}

/**
 * One notification bar's markup. Shared by both the single-bar and slider
 * paths in template-parts/header/notification-bars.php so they never drift
 * out of sync. Dismissing is handled a level up, on the group wrapper —
 * see that file — since a single dismiss closes every bar together, not
 * bar-by-bar; this function only renders the bar's own content.
 *
 * @param array  $dsn_bar             One row from Theme Theme Settings → Notifications.
 * @param string $dsn_padding_classes Left/right padding utility classes,
 *                                    precomputed by the caller to leave room
 *                                    for whichever chrome (prev/next arrows,
 *                                    dismiss ×) actually renders around it.
 */
function dsn_render_notification_bar( $dsn_bar, $dsn_padding_classes ) {
	// wp_parse_args fills in any keys missing from a bar saved before a
	// given field existed (e.g. link_as_button/button_color, added later)
	// so this never has to guard every access with isset().
	$dsn_bar = wp_parse_args( $dsn_bar, dsn_notification_row_defaults() );

	// Whether a real background got set below — if not (e.g. "Image" type
	// picked but nothing uploaded yet), the bg-ember fallback class keeps
	// the bar from rendering as a blank/invisible strip.
	$dsn_bar_has_bg     = false;
	$dsn_bar_style      = '';
	$dsn_bar_extra_class = '';

	switch ( $dsn_bar['bg_type'] ) {
		case 'gradient':
			if ( $dsn_bar['gradient_color_1'] && $dsn_bar['gradient_color_2'] ) {
				$dsn_bar_style  .= 'background-image:linear-gradient(' . dsn_notification_gradient_css_direction( $dsn_bar['gradient_direction'] ) . ',' . $dsn_bar['gradient_color_1'] . ',' . $dsn_bar['gradient_color_2'] . ');';
				$dsn_bar_has_bg  = true;
			}
			break;

		case 'texture':
			$dsn_bar_extra_class = ' dsn-notif-texture-' . preg_replace( '/[^a-z]/', '', $dsn_bar['bg_texture'] );
			$dsn_bar_style      .= 'background-color:' . ( $dsn_bar['bg_color'] ? $dsn_bar['bg_color'] : '#c1481f' ) . ';';
			$dsn_bar_has_bg      = true;
			break;

		case 'image':
			if ( $dsn_bar['bg_image_desktop'] ) {
				$dsn_bar_style  .= '--dsn-notif-bg-desktop:url(' . esc_url( wp_get_attachment_image_url( $dsn_bar['bg_image_desktop'], 'full' ) ) . ');';
				$dsn_bar_has_bg  = true;
			}
			if ( $dsn_bar['bg_image_mobile'] ) {
				$dsn_bar_style .= '--dsn-notif-bg-mobile:url(' . esc_url( wp_get_attachment_image_url( $dsn_bar['bg_image_mobile'], 'large' ) ) . ');';
			}
			if ( $dsn_bar_has_bg ) {
				$dsn_bar_extra_class = ' dsn-notif-bg-image';
			}
			break;

		case 'color':
		default:
			if ( $dsn_bar['bg_color'] ) {
				$dsn_bar_style .= 'background:' . $dsn_bar['bg_color'] . ';';
				$dsn_bar_has_bg = true;
			}
			break;
	}

	if ( $dsn_bar['text_color'] ) {
		$dsn_bar_style .= 'color:' . $dsn_bar['text_color'] . ';';
	}

	$dsn_text_size_classes = array(
		'small'  => 'text-xs',
		'normal' => 'text-sm',
		'large'  => 'text-lg',
	);
	$dsn_text_size_class = isset( $dsn_text_size_classes[ $dsn_bar['text_size'] ] ) ? $dsn_text_size_classes[ $dsn_bar['text_size'] ] : 'text-sm';

	$dsn_animation_class = 'dsn-notif-anim-' . preg_replace( '/[^a-z]/', '', $dsn_bar['animation'] );
	?>
	<div
		class="dsn-notification-bar relative flex items-center justify-center <?php echo esc_attr( $dsn_animation_class . $dsn_bar_extra_class ); ?> <?php echo ( $dsn_bar_has_bg || $dsn_bar['text_color'] ) ? '' : 'bg-ember text-white'; ?>"
		<?php if ( $dsn_bar_style ) : ?>style="<?php echo esc_attr( $dsn_bar_style ); ?>"<?php endif; ?>
		data-notification-bar
	>
		<div class="w-full max-w-7xl mx-auto <?php echo esc_attr( $dsn_padding_classes ); ?> py-2.5 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 <?php echo esc_attr( $dsn_text_size_class ); ?> text-center">
			<span><?php echo wp_kses_post( $dsn_bar['message'] ); ?></span>
			<?php if ( $dsn_bar['link_text'] && $dsn_bar['link_url'] ) : ?>
				<?php if ( '1' === $dsn_bar['link_as_button'] ) : ?>
					<a href="<?php echo esc_url( $dsn_bar['link_url'] ); ?>" class="inline-flex items-center rounded-md px-4 py-1.5 font-semibold whitespace-nowrap hover:opacity-90 transition-opacity" style="background-color:<?php echo esc_attr( $dsn_bar['button_color'] ? $dsn_bar['button_color'] : '#c1481f' ); ?>;color:<?php echo esc_attr( $dsn_bar['button_text_color'] ? $dsn_bar['button_text_color'] : '#ffffff' ); ?>;">
						<?php echo esc_html( $dsn_bar['link_text'] ); ?>
					</a>
				<?php else : ?>
					<a href="<?php echo esc_url( $dsn_bar['link_url'] ); ?>" class="underline font-semibold whitespace-nowrap hover:opacity-80 transition-opacity">
						<?php echo esc_html( $dsn_bar['link_text'] ); ?>
					</a>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Small inline SVG icon library, used by the footer icon quick-links walker
 * and available for use elsewhere in templates. Deliberately hand-drawn/
 * simple (stroke-based, 24x24, currentColor) rather than an icon font so
 * there's no extra HTTP request and no FOUC.
 *
 * @param string $key   Icon key.
 * @param string $class Extra classes for the <svg>.
 */
function dsn_get_icon( $key, $class = 'w-6 h-6' ) {
	$icons = array(
		'phone' => '<path d="M3.5 4.5c0-.55.45-1 1-1H8c.5 0 .93.37 1 .87l.7 4.4a1 1 0 0 1-.27.9l-2 2a13.5 13.5 0 0 0 6 6l2-2a1 1 0 0 1 .9-.27l4.4.7c.5.07.87.5.87 1v3.5c0 .55-.45 1-1 1C10.5 21.6 2.4 13.5 2.4 3.5c0-.55.45-1 1-1" />',
		'mail' => '<path d="M3.5 5.5h17v13h-17z" /><path d="M4 6l8 7 8-7" />',
		'map-pin' => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z" /><circle cx="12" cy="9.5" r="2.5" />',
		'clock' => '<circle cx="12" cy="12" r="9" /><path d="M12 7v5l3.5 2" />',
		'wrench' => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.8 2.8-2-2 2.8-2.8Z" />',
		'shield' => '<path d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3Z" /><path d="M9 12l2 2 4-4" />',
		'droplet' => '<path d="M12 3s6 6.6 6 11a6 6 0 0 1-12 0c0-4.4 6-11 6-11Z" />',
		'truck' => '<path d="M3 7h11v9H3z" /><path d="M14 11h4l3 3v2h-7z" /><circle cx="7" cy="18" r="1.6" /><circle cx="17.5" cy="18" r="1.6" />',
		'calendar' => '<rect x="3.5" y="5.5" width="17" height="15" rx="1.5" /><path d="M3.5 10h17" /><path d="M8 3.5v4M16 3.5v4" />',
		'chat' => '<path d="M4 5.5h16v11H9l-4 3.5v-3.5H4z" />',
		'tag' => '<path d="M12.5 3.5H20v7.5L11 20 4 13 12.5 3.5Z" /><circle cx="16" cy="8" r="1.4" />',
		'heart' => '<path d="M12 20s-7-4.35-9.5-9A5.5 5.5 0 0 1 12 6a5.5 5.5 0 0 1 9.5 5c-2.5 4.65-9.5 9-9.5 9Z" />',
		'cart' => '<circle cx="9" cy="20" r="1.4" /><circle cx="17" cy="20" r="1.4" /><path d="M3 4h2l2.4 12.2a2 2 0 0 0 2 1.8h7.2a2 2 0 0 0 2-1.6L20 8H6.2" />',
		'thumbs-up' => '<path d="M7 11v9H4v-9h3Z" /><path d="M7 11l4-7c1.4 0 2.5 1.1 2.5 2.5V9H18a2 2 0 0 1 2 2.4l-1.3 6A2 2 0 0 1 16.7 19H7" />',
		'facebook' => '<path d="M14 21v-7h2.4l.4-3H14V9c0-.9.2-1.5 1.5-1.5H17V5c-.3 0-1.2-.1-2.2-.1-2.2 0-3.8 1.3-3.8 3.8V11H8.5v3H11v7h3Z" />',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="4.5" /><circle cx="12" cy="12" r="4" /><circle cx="17" cy="7" r="0.8" />',
		'youtube' => '<rect x="2.5" y="6" width="19" height="12" rx="3" /><path d="M10.5 9.5l5 2.5-5 2.5Z" />',
		'star' => '<path d="M12 3.5l2.6 5.4 5.9.6-4.4 4 1.2 5.8L12 16.3l-5.3 3 1.2-5.8-4.4-4 5.9-.6Z" />',
		'chevron-down' => '<path d="M6 9l6 6 6-6" />',
		'chevron-left' => '<path d="M15 18l-6-6 6-6" />',
		'chevron-right' => '<path d="M9 18l6-6-6-6" />',
		'twitter' => '<path d="M5 5l14 14M19 5L5 19" />',
		'linkedin' => '<circle cx="7" cy="7" r="1.4" /><path d="M7 10.5V18" /><path d="M12 18v-4.5a2.5 2.5 0 0 1 5 0V18" /><path d="M12 10.5V18" />',
		'pinterest' => '<circle cx="12" cy="12" r="9" /><path d="M9.5 18c1-3 1.3-5.4 1.3-7a2.2 2.2 0 1 1 2.2 2.2c0 1.1-.6 1.6-1.6 1.6" /><path d="M12.5 11c1.6-.2 3.3.6 3.3 2.8 0 2.6-1.4 4.4-3.4 4.4" />',
		'tiktok' => '<path d="M14 4v9.7a3.3 3.3 0 1 1-2.8-3.3" /><path d="M14 4a4.2 4.2 0 0 0 4.2 4.2" />',
		'google' => '<path d="M20.2 12.2c0-.7-.1-1.3-.2-2H12v3.8h4.6a4 4 0 0 1-1.7 2.6v2.2h2.7c1.6-1.5 2.6-3.7 2.6-6.6Z" /><path d="M12 21c2.2 0 4-.7 5.3-2l-2.7-2.1c-.7.5-1.7.9-2.6.9-2 0-3.7-1.4-4.3-3.2H5v2.2A9 9 0 0 0 12 21Z" /><path d="M7.7 14.6a5.4 5.4 0 0 1 0-3.4V9H5a9 9 0 0 0 0 6l2.7-2.2Z" /><path d="M12 6.8c1.2 0 2.3.4 3.1 1.2l2.3-2.3A9 9 0 0 0 5 9l2.7 2.2c.6-1.9 2.3-3.2 4.3-3.2Z" />',
	);

	if ( ! isset( $icons[ $key ] ) ) {
		$key = 'droplet';
	}

	return sprintf(
		'<svg class="%1$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%2$s</svg>',
		esc_attr( $class ),
		$icons[ $key ]
	);
}
