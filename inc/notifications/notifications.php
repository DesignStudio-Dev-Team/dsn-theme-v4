<?php
/**
 * Notification bars, carried over from the DSN Showcase V4 theme
 * ("showcase-theme-v4-testing").
 *
 * Admin: DesignStudio v4 Options → Notification Bars shows the original Notifications
 * settings (enable, visitors can dismiss, remember dismissal) and the list
 * of bars; "+ Add" / "Edit" open the original one-bar editor. Everything is
 * stored exactly where the original theme stored it —
 * dsn_options['notifications_*'] and dsn_options['notification_bars'] — so
 * existing bars carry over untouched, and nothing else in dsn_options is
 * ever written by this module.
 *
 * Front end: the original notification-bars template, styles, slider and
 * dismiss behavior (template-parts/header/notification-bars.php,
 * assets/notifications.css, and the "Notification bars" block in
 * assets/js/app.js).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'DSN_OPTION_KEY' ) ) {
	define( 'DSN_OPTION_KEY', 'dsn_options' );
}
define( 'DNS_V4_NOTIFICATIONS_SLUG', 'dns-v4-notifications' );
define( 'DNS_V4_NOTIFICATIONS_URI', DNS_V4_URI . '/inc/notifications' );

if ( ! function_exists( 'dsn_get_option' ) ) :
/**
 * Get a single theme option with fallback default.
 */
function dsn_get_option( $key, $default = '' ) {
	$options = get_option( DSN_OPTION_KEY, array() );
	return isset( $options[ $key ] ) && $options[ $key ] !== '' ? $options[ $key ] : $default;
}
endif;

if ( ! function_exists( 'dsn_render_media_picker_field' ) ) :
/**
 * Media picker field (notification background images) — copied unchanged
 * from the DSN Showcase V4 theme (inc/split-page-meta.php).
 */
function dsn_render_media_picker_field( $name, $attachment_id, $type = 'image' ) {
	$preview_url = '';
	$filename    = '';
	if ( $attachment_id ) {
		if ( 'image' === $type ) {
			$preview_url = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
		} else {
			$filename = basename( get_attached_file( $attachment_id ) );
		}
	}
	?>
	<span class="dsn-media-picker" data-media-type="<?php echo esc_attr( $type ); ?>">
		<?php if ( 'image' === $type ) : ?>
			<img
				src="<?php echo esc_url( $preview_url ); ?>"
				class="dsn-media-preview"
				style="max-width:100px;max-height:70px;display:<?php echo $preview_url ? 'inline-block' : 'none'; ?>;vertical-align:middle;margin-right:8px;"
				alt=""
			/>
		<?php else : ?>
			<span class="dsn-media-filename" style="margin-right:8px;"><?php echo esc_html( $filename ); ?></span>
		<?php endif; ?>
		<input type="hidden" class="dsn-media-id" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $attachment_id ); ?>" />
		<button type="button" class="button dsn-media-select">
			<?php echo 'video' === $type ? esc_html__( 'Select Video', 'dns-theme-v4' ) : esc_html__( 'Select Image', 'dns-theme-v4' ); ?>
		</button>
		<button type="button" class="button dsn-media-remove" style="<?php echo $attachment_id ? '' : 'display:none;'; ?>">
			<?php esc_html_e( 'Remove', 'dns-theme-v4' ); ?>
		</button>
	</span>
	<?php
}
endif;

require __DIR__ . '/functions.php';
require __DIR__ . '/edit-page.php';

/* ---------------------------------------------------------------------------
 * DesignStudio v4 Options → Notification Bars (settings + list).
 * ------------------------------------------------------------------------ */

add_action(
	'admin_menu',
	function () {
		add_submenu_page(
			'dns-v4-options',
			__( 'Notification Bars', 'dns-theme-v4' ),
			__( 'Notification Bars', 'dns-theme-v4' ),
			'edit_theme_options',
			DNS_V4_NOTIFICATIONS_SLUG,
			'dns_v4_render_notifications_page'
		);
	},
	20 // After DesignStudio v4 Options registers the parent menu.
);

/**
 * The three global switches, with the original defaults.
 *
 * @return array
 */
function dns_v4_notification_settings() {
	$o = get_option( DSN_OPTION_KEY, array() );
	$o = is_array( $o ) ? $o : array();
	return array(
		'notifications_enabled'          => isset( $o['notifications_enabled'] ) ? $o['notifications_enabled'] : '1',
		'notifications_dismissible'      => isset( $o['notifications_dismissible'] ) ? $o['notifications_dismissible'] : '1',
		'notifications_dismiss_remember' => isset( $o['notifications_dismiss_remember'] ) ? $o['notifications_dismiss_remember'] : 'persistent',
	);
}

/**
 * Settings + list screen.
 */
function dns_v4_render_notifications_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$opt = dns_v4_notification_settings();
	?>
	<div class="wrap dsn-options-wrap">
		<h1><?php esc_html_e( 'Notification Bars', 'dns-theme-v4' ); ?></h1>
		<?php if ( isset( $_GET['dns_v4_notifications_saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible dns-v4-notice"><p><?php esc_html_e( 'Settings saved.', 'dns-theme-v4' ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="dns_v4_save_notification_settings" />
			<?php wp_nonce_field( 'dns_v4_save_notification_settings' ); ?>
				<p class="description" style="margin-bottom:12px;">
					<?php esc_html_e( 'Bars shown along the very top of every page, above the header. Add as many as you like — any bar that\'s Active and within its date range (if set) shows; with 2+ active at once, visitors see one at a time in a slider instead of every bar stacked. Leave "Show From"/"Show Until" blank for no start/end limit. Leave a color blank to use the default styling.', 'dns-theme-v4' ); ?>
				</p>
				<table class="form-table" role="presentation">
					<tr>
						<th><label for="notifications_enabled"><?php esc_html_e( 'Enable Notification Bars', 'dns-theme-v4' ); ?></label></th>
						<td>
							<label><input type="checkbox" id="notifications_enabled" name="dns_v4_notifications[notifications_enabled]" value="1" <?php checked( $opt['notifications_enabled'], '1' ); ?> /> <?php esc_html_e( 'Turn the whole feature on or off sitewide, without deleting the bars below', 'dns-theme-v4' ); ?></label>
						</td>
					</tr>
					<tr>
						<th><label for="notifications_dismissible"><?php esc_html_e( 'Visitors Can Dismiss', 'dns-theme-v4' ); ?></label></th>
						<td>
							<label><input type="checkbox" id="notifications_dismissible" name="dns_v4_notifications[notifications_dismissible]" value="1" <?php checked( $opt['notifications_dismissible'], '1' ); ?> /> <?php esc_html_e( 'Show a × that closes every notification bar at once', 'dns-theme-v4' ); ?></label>
							<p class="description"><?php esc_html_e( 'A single dismiss closes the whole group — with 2+ bars showing in the slider, there\'s no way for a visitor to close just one and keep seeing the others. Uncheck this to disable dismissing entirely (the bars just always show).', 'dns-theme-v4' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="notifications_dismiss_remember"><?php esc_html_e( 'Remember Dismissal', 'dns-theme-v4' ); ?></label></th>
						<td>
							<select id="notifications_dismiss_remember" name="dns_v4_notifications[notifications_dismiss_remember]">
								<option value="persistent" <?php selected( $opt['notifications_dismiss_remember'], 'persistent' ); ?>><?php esc_html_e( 'Permanently — stays dismissed until the visitor clears their browser data', 'dns-theme-v4' ); ?></option>
								<option value="session" <?php selected( $opt['notifications_dismiss_remember'], 'session' ); ?>><?php esc_html_e( 'This browser session only — comes back next time they visit', 'dns-theme-v4' ); ?></option>
							</select>
						</td>
					</tr>
				</table>
			<?php submit_button( __( 'Save Settings', 'dns-theme-v4' ) ); ?>
		</form>
		<?php dsn_render_notification_list_table(); ?>
	</div>
	<?php
}

/**
 * Save the three switches — merged into dsn_options without touching any
 * other key (sanitized exactly as the original dsn_sanitize_options() did).
 */
add_action(
	'admin_post_dns_v4_save_notification_settings',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'dns-theme-v4' ) );
		}
		check_admin_referer( 'dns_v4_save_notification_settings' );
		$in = isset( $_POST['dns_v4_notifications'] ) ? wp_unslash( $_POST['dns_v4_notifications'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		$options = get_option( DSN_OPTION_KEY, array() );
		$options = is_array( $options ) ? $options : array();
		$options['notifications_enabled']          = isset( $in['notifications_enabled'] ) ? '1' : '0';
		$options['notifications_dismissible']      = isset( $in['notifications_dismissible'] ) ? '1' : '0';
		$options['notifications_dismiss_remember'] = ( isset( $in['notifications_dismiss_remember'] ) && 'session' === $in['notifications_dismiss_remember'] ) ? 'session' : 'persistent';
		update_option( DSN_OPTION_KEY, $options );

		wp_safe_redirect( admin_url( 'admin.php?page=' . DNS_V4_NOTIFICATIONS_SLUG . '&dns_v4_notifications_saved=1' ) );
		exit;
	}
);

/**
 * Original admin assets (color fields, media picker, live preview,
 * background-type toggle, color presets) on both notification screens.
 */
add_action(
	'admin_enqueue_scripts',
	function () {
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! in_array( $page, array( DNS_V4_NOTIFICATIONS_SLUG, DSN_NOTIFICATION_EDIT_SLUG ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'dsn-admin-options', DNS_V4_NOTIFICATIONS_URI . '/assets/admin-options.js', array(), (string) filemtime( __DIR__ . '/assets/admin-options.js' ), true );
		wp_localize_script(
			'dsn-admin-options',
			'dsnAdminOptionsStrings',
			array(
				'selectImageTitle'               => __( 'Select Image', 'dns-theme-v4' ),
				'selectImageButton'              => __( 'Use this image', 'dns-theme-v4' ),
				'selectVideoTitle'               => __( 'Select Video', 'dns-theme-v4' ),
				'notificationPreviewPlaceholder' => __( 'Your message will appear here', 'dns-theme-v4' ),
			)
		);
		wp_enqueue_style( 'dsn-admin-options-style', DNS_V4_NOTIFICATIONS_URI . '/assets/admin-options.css', array(), (string) filemtime( __DIR__ . '/assets/admin-options.css' ) );
	}
);

/* ---------------------------------------------------------------------------
 * Front end.
 * ------------------------------------------------------------------------ */

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'dns-v4-notifications', DNS_V4_NOTIFICATIONS_URI . '/assets/notifications.css', array( 'dns-v4' ), (string) filemtime( __DIR__ . '/assets/notifications.css' ) );
		// A bar with no colors set falls back to `bg-ember text-white` in the
		// original markup — in DesignStudio v4 that's the accent color.
		wp_add_inline_style( 'dns-v4-notifications', '.dsn-notification-bar.bg-ember{background-color:rgb(var(--c-accent));color:rgb(var(--c-on-accent))}' );
	},
	20
);
