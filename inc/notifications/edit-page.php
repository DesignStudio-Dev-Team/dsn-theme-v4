<?php
/**
 * Notification bars — list view + a dedicated "one bar per page" edit
 * screen, instead of the old everything-inline repeater.
 *
 * The list itself renders on the Theme Theme Settings → Notifications tab (see
 * dsn_render_notification_list_table(), called from
 * dsn_render_options_page() in inc/theme-options.php) — a plain table of
 * every saved bar with its status, a message preview, and Edit/Delete
 * links. "Edit" (and "+ Add Notification Bar") link to a separate,
 * otherwise-hidden admin page (dsn_render_notification_edit_page() below)
 * that shows the exact same fields the old repeater row did
 * (dsn_render_notification_fields() in inc/template-tags.php), just one
 * bar at a time, with its own Save/Delete that write straight into
 * dsn_options['notification_bars'] via admin-post.php — completely
 * outside the Settings API form the rest of Theme Options uses, since
 * that form only ever saves the *whole* options array at once and has no
 * concept of "just this one bar."
 *
 * Each bar needs a stable identity for "Edit" to keep pointing at the
 * right one across saves/reorders/deletes — the old repeater never had
 * one (rows were addressed by array position alone, and that position
 * shifted every save). dsn_get_notification_bars() below is the one place
 * that reads the option, and backfills+persists an `id` for any legacy
 * row that doesn't have one yet, so this only ever needs to happen once
 * per site.
 *
 * @package DSNShowcaseV4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DSN_NOTIFICATION_EDIT_SLUG', 'dsn-notification-edit' );
// WordPress derives a submenu's hook suffix from its PARENT's menu *title*
// ("Theme Options" → sanitize_title() → "theme-options"), not the parent's
// slug ("dsn-theme-options") — confirmed via get_plugin_page_hookname().
// Getting this wrong doesn't break access to the page itself, only silently
// skips enqueuing admin-options.js/css on it (dsn_admin_enqueue() in
// inc/theme-options.php never recognizes the hook), so the color pickers,
// media picker, and notification live-preview JS just don't run there.
// DesignStudio v4: the editor lives under Theme Settings → Notification Bars.
define( 'DSN_NOTIFICATION_EDIT_HOOK', 'dns-v4-options_page_' . DSN_NOTIFICATION_EDIT_SLUG );

/**
 * This site's notification bars, every row guaranteed to have a non-empty
 * `id` — legacy rows saved before this feature existed are backfilled
 * (and the backfill persisted immediately, via update_option()) the first
 * time this runs after the update, so it only ever happens once.
 */
function dsn_get_notification_bars() {
	$options = get_option( DSN_OPTION_KEY, array() );
	$rows    = isset( $options['notification_bars'] ) && is_array( $options['notification_bars'] ) ? $options['notification_bars'] : array();

	$needs_backfill = false;
	foreach ( $rows as $i => $row ) {
		if ( empty( $row['id'] ) ) {
			$rows[ $i ]['id'] = wp_generate_uuid4();
			$needs_backfill   = true;
		}
	}

	if ( $needs_backfill ) {
		$options['notification_bars'] = $rows;
		update_option( DSN_OPTION_KEY, $options );
	}

	return $rows;
}

/**
 * Find one notification bar by id, or null if it doesn't exist (a stale
 * link, or an id for a bar that's since been deleted).
 */
function dsn_get_notification_bar( $id ) {
	foreach ( dsn_get_notification_bars() as $row ) {
		if ( $row['id'] === $id ) {
			return $row;
		}
	}
	return null;
}

/**
 * Register the single-bar edit screen as a submenu of Theme Options —
 * reachable by URL (with the same capability check and hook-suffix
 * asset-enqueuing WordPress gives any registered page), but hidden from
 * the sidebar via CSS below rather than removed from the menu, since it
 * only ever makes sense to arrive here via an Edit/+ Add link from the
 * list, never as a nav destination on its own.
 *
 * Deliberately NOT using remove_submenu_page() for that hiding — despite
 * being the commonly-suggested approach, it removes the page from the
 * `$submenu` global entirely, which is also what WordPress's own
 * wp-admin/admin.php uses to resolve a requested `?page=` slug to its
 * registered hook. Once removed there, admin.php can no longer find the
 * hook for ANY user (regardless of capability) and dies with "Sorry, you
 * are not allowed to access this page." — breaking the exact direct
 * links (Edit / + Add Notification Bar) this page exists for.
 */
function dsn_add_notification_edit_page() {
	add_submenu_page(
		'dns-v4-options',
		__( 'Edit Notification Bar', 'dns-theme-v4' ),
		__( 'Edit Notification Bar', 'dns-theme-v4' ),
		'edit_theme_options',
		DSN_NOTIFICATION_EDIT_SLUG,
		'dsn_render_notification_edit_page'
	);
}
add_action( 'admin_menu', 'dsn_add_notification_edit_page', 20 );

/**
 * Hide the edit page's own sidebar entry with plain CSS instead — see the
 * doc comment above for why remove_submenu_page() isn't used here. Loads
 * on every admin screen, but the selector only ever matches this one link.
 */
function dsn_hide_notification_edit_menu_item() {
	?>
	<style>
		#adminmenu a[href$="page=<?php echo esc_attr( DSN_NOTIFICATION_EDIT_SLUG ); ?>"] {
			display: none;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'dsn_hide_notification_edit_menu_item' );

/**
 * Render the Theme Theme Settings → Notifications tab's list of every saved bar.
 * Called from dsn_render_options_page() (inc/theme-options.php) — this is
 * what replaced the old inline repeater there.
 */
function dsn_render_notification_list_table() {
	$rows     = dsn_get_notification_bars();
	$add_url  = admin_url( 'admin.php?page=' . DSN_NOTIFICATION_EDIT_SLUG );
	$today    = current_time( 'Y-m-d' );
	?>
	<h2 class="title"><?php esc_html_e( 'Notification Bars', 'dns-theme-v4' ); ?></h2>

	<?php if ( isset( $_GET['dsn_notification_message'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only, only changes which notice text prints. ?>
		<?php
		$dsn_notice_text = '';
		switch ( $_GET['dsn_notification_message'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			case 'saved':
				$dsn_notice_text = __( 'Notification bar saved.', 'dns-theme-v4' );
				break;
			case 'deleted':
				$dsn_notice_text = __( 'Notification bar deleted.', 'dns-theme-v4' );
				break;
		}
		?>
		<?php if ( $dsn_notice_text ) : ?>
			<div class="notice notice-success is-dismissible dns-v4-notice"><p><?php echo esc_html( $dsn_notice_text ); ?></p></div>
		<?php endif; ?>
	<?php endif; ?>

	<p>
		<a href="<?php echo esc_url( $add_url ); ?>" class="button button-primary"><?php esc_html_e( '+ Add Notification Bar', 'dns-theme-v4' ); ?></a>
	</p>

	<?php if ( empty( $rows ) ) : ?>
		<p class="description"><?php esc_html_e( 'No notification bars yet — add one above.', 'dns-theme-v4' ); ?></p>
	<?php else : ?>
		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th style="width:90px;"><?php esc_html_e( 'Status', 'dns-theme-v4' ); ?></th>
					<th><?php esc_html_e( 'Message', 'dns-theme-v4' ); ?></th>
					<th style="width:220px;"><?php esc_html_e( 'Schedule', 'dns-theme-v4' ); ?></th>
					<th style="width:140px;"><?php esc_html_e( 'Actions', 'dns-theme-v4' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<?php
					$row         = wp_parse_args( $row, dsn_notification_row_defaults() );
					$edit_url    = admin_url( 'admin.php?page=' . DSN_NOTIFICATION_EDIT_SLUG . '&notification=' . rawurlencode( $row['id'] ) );
					$delete_url  = wp_nonce_url(
						admin_url( 'admin-post.php?action=dsn_delete_notification&notification=' . rawurlencode( $row['id'] ) ),
						'dsn_delete_notification_' . $row['id']
					);
					$is_active   = ( '1' === $row['enabled'] );
					$in_range    = ( ! $row['start_date'] || $today >= $row['start_date'] ) && ( ! $row['end_date'] || $today <= $row['end_date'] );
					$preview     = $row['message'] ? wp_trim_words( wp_strip_all_tags( $row['message'] ), 10 ) : __( '(no message)', 'dns-theme-v4' );

					if ( $row['start_date'] && $row['end_date'] ) {
						$schedule = sprintf(
							/* translators: 1: start date, 2: end date. */
							__( '%1$s – %2$s', 'dns-theme-v4' ),
							esc_html( mysql2date( get_option( 'date_format' ), $row['start_date'] ) ),
							esc_html( mysql2date( get_option( 'date_format' ), $row['end_date'] ) )
						);
					} elseif ( $row['start_date'] ) {
						/* translators: %s: start date. */
						$schedule = sprintf( __( 'From %s', 'dns-theme-v4' ), esc_html( mysql2date( get_option( 'date_format' ), $row['start_date'] ) ) );
					} elseif ( $row['end_date'] ) {
						/* translators: %s: end date. */
						$schedule = sprintf( __( 'Until %s', 'dns-theme-v4' ), esc_html( mysql2date( get_option( 'date_format' ), $row['end_date'] ) ) );
					} else {
						$schedule = __( 'Always', 'dns-theme-v4' );
					}
					?>
					<tr>
						<td>
							<?php if ( $is_active && $in_range ) : ?>
								<span class="dsn-notification-status dsn-notification-status-active"><?php esc_html_e( 'Active', 'dns-theme-v4' ); ?></span>
							<?php elseif ( $is_active ) : ?>
								<span class="dsn-notification-status dsn-notification-status-scheduled"><?php esc_html_e( 'Scheduled', 'dns-theme-v4' ); ?></span>
							<?php else : ?>
								<span class="dsn-notification-status dsn-notification-status-inactive"><?php esc_html_e( 'Inactive', 'dns-theme-v4' ); ?></span>
							<?php endif; ?>
						</td>
						<td>
							<a href="<?php echo esc_url( $edit_url ); ?>"><strong><?php echo esc_html( $preview ); ?></strong></a>
							<?php $dns_v4_promo_id = function_exists( 'dns_v4_promotion_for_bar' ) ? dns_v4_promotion_for_bar( $row['id'] ) : 0; ?>
							<?php if ( $dns_v4_promo_id && get_post( $dns_v4_promo_id ) ) : ?>
								<br><span class="description"><?php esc_html_e( 'From the promotion', 'dns-theme-v4' ); ?> <a href="<?php echo esc_url( get_edit_post_link( $dns_v4_promo_id ) ); ?>"><?php echo esc_html( get_the_title( $dns_v4_promo_id ) ); ?></a></span>
							<?php endif; ?>
						</td>
						<td><?php echo esc_html( $schedule ); ?></td>
						<td>
							<a href="<?php echo esc_url( $edit_url ); ?>"><?php esc_html_e( 'Edit', 'dns-theme-v4' ); ?></a>
							&nbsp;|&nbsp;
							<a href="<?php echo esc_url( $delete_url ); ?>" class="dsn-notification-delete-link" onclick="return confirm('<?php echo esc_js( __( 'Delete this notification bar? This can\'t be undone.', 'dns-theme-v4' ) ); ?>');"><?php esc_html_e( 'Delete', 'dns-theme-v4' ); ?></a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<?php
}

/**
 * The dedicated edit screen — one notification bar's worth of fields
 * (dsn_render_notification_fields() in inc/template-tags.php), or blank
 * defaults when arriving via "+ Add Notification Bar" (no `notification`
 * query var, or one that doesn't match any saved bar).
 */
function dsn_render_notification_edit_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$id  = isset( $_GET['notification'] ) ? sanitize_text_field( wp_unslash( $_GET['notification'] ) ) : '';
	$row = $id ? dsn_get_notification_bar( $id ) : null;
	$is_new = ! $row;
	$row = wp_parse_args( $row ? $row : array(), dsn_notification_row_defaults() );

	$list_url = admin_url( 'admin.php?page=' . DNS_V4_NOTIFICATIONS_SLUG );
	?>
	<div class="wrap dsn-options-wrap">
		<h1>
			<?php echo $is_new ? esc_html__( 'Add Notification Bar', 'dns-theme-v4' ) : esc_html__( 'Edit Notification Bar', 'dns-theme-v4' ); ?>
		</h1>
		<p><a href="<?php echo esc_url( $list_url ); ?>">&larr; <?php esc_html_e( 'Back to Notifications', 'dns-theme-v4' ); ?></a></p>

		<?php if ( isset( $_GET['dsn_notification_message'] ) && 'error' === $_GET['dsn_notification_message'] ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-error dns-v4-notice"><p><?php esc_html_e( 'Please enter a message before saving — a bar with nothing to say can\'t be shown.', 'dns-theme-v4' ); ?></p></div>
		<?php elseif ( isset( $_GET['dsn_notification_message'] ) && 'saved' === $_GET['dsn_notification_message'] ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible dns-v4-notice"><p><?php esc_html_e( 'Notification bar saved.', 'dns-theme-v4' ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="dsn_save_notification" />
			<input type="hidden" name="notification_id" value="<?php echo esc_attr( $is_new ? '' : $row['id'] ); ?>" />
			<?php wp_nonce_field( 'dsn_save_notification_' . ( $is_new ? 'new' : $row['id'] ) ); ?>

			<?php $dns_v4_promo_id = ( ! $is_new && function_exists( 'dns_v4_promotion_for_bar' ) ) ? dns_v4_promotion_for_bar( $row['id'] ) : 0; ?>
			<?php if ( $dns_v4_promo_id && get_post( $dns_v4_promo_id ) ) : ?>
				<div class="notice notice-info inline"><p>
					<?php esc_html_e( 'This bar belongs to a promotion. Its message, link and dates follow the promotion each time it is saved, and it shows only while the promotion runs. Change its colours, animation and size here.', 'dns-theme-v4' ); ?>
					<a href="<?php echo esc_url( get_edit_post_link( $dns_v4_promo_id ) ); ?>"><?php echo esc_html( get_the_title( $dns_v4_promo_id ) ); ?></a>
				</p></div>
			<?php endif; ?>
			<?php dsn_render_notification_fields( $row ); ?>

			<?php submit_button( __( 'Save Notification Bar', 'dns-theme-v4' ) ); ?>
		</form>

		<?php if ( ! $is_new ) : ?>
			<p>
				<a
					href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=dsn_delete_notification&notification=' . rawurlencode( $row['id'] ) ), 'dsn_delete_notification_' . $row['id'] ) ); ?>"
					class="dsn-notification-delete-link"
					onclick="return confirm('<?php echo esc_js( __( 'Delete this notification bar? This can\'t be undone.', 'dns-theme-v4' ) ); ?>');"
				>
					<?php esc_html_e( 'Delete this notification bar', 'dns-theme-v4' ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Save handler for the edit page's form — reads/writes
 * dsn_options['notification_bars'] directly via update_option(), entirely
 * outside the Settings API form the rest of Theme Options uses (that form
 * only ever saves the whole options array at once, with no notion of
 * "just this one row" — see dsn_sanitize_options() in inc/theme-options.php,
 * which now always carries notification_bars forward unchanged for
 * exactly this reason).
 */
function dsn_handle_save_notification() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'dns-theme-v4' ) );
	}

	$posted_id = isset( $_POST['notification_id'] ) ? sanitize_text_field( wp_unslash( $_POST['notification_id'] ) ) : '';
	check_admin_referer( 'dsn_save_notification_' . ( $posted_id ? $posted_id : 'new' ) );

	$id = $posted_id ? $posted_id : wp_generate_uuid4();

	$raw_row   = isset( $_POST['notification'] ) ? wp_unslash( $_POST['notification'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- unslashed here, each field is sanitized individually in dsn_sanitize_single_notification_row().
	$clean_row = dsn_sanitize_single_notification_row( $raw_row, $id );

	if ( false === $clean_row ) {
		$redirect = admin_url( 'admin.php?page=' . DSN_NOTIFICATION_EDIT_SLUG . '&notification=' . rawurlencode( $posted_id ) . '&dsn_notification_message=error' );
		wp_safe_redirect( $redirect );
		exit;
	}

	$options = get_option( DSN_OPTION_KEY, array() );
	$rows    = isset( $options['notification_bars'] ) && is_array( $options['notification_bars'] ) ? $options['notification_bars'] : array();

	$found = false;
	foreach ( $rows as $i => $existing_row ) {
		if ( isset( $existing_row['id'] ) && $existing_row['id'] === $id ) {
			$rows[ $i ] = $clean_row;
			$found      = true;
			break;
		}
	}
	if ( ! $found ) {
		$rows[] = $clean_row;
	}

	$options['notification_bars'] = $rows;
	update_option( DSN_OPTION_KEY, $options );

	// Back to this same bar's editor (by its — possibly just-generated —
	// id), not the list, so saving repeatedly keeps refining one bar
	// instead of losing your place; the list is still one click away via
	// "Back to Notifications".
	$redirect = admin_url( 'admin.php?page=' . DSN_NOTIFICATION_EDIT_SLUG . '&notification=' . rawurlencode( $id ) . '&dsn_notification_message=saved' );
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_dsn_save_notification', 'dsn_handle_save_notification' );

/**
 * Delete handler — used by the Delete link on both the list and the edit
 * page itself.
 */
function dsn_handle_delete_notification() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'dns-theme-v4' ) );
	}

	$id = isset( $_GET['notification'] ) ? sanitize_text_field( wp_unslash( $_GET['notification'] ) ) : '';
	check_admin_referer( 'dsn_delete_notification_' . $id );

	$options = get_option( DSN_OPTION_KEY, array() );
	$rows    = isset( $options['notification_bars'] ) && is_array( $options['notification_bars'] ) ? $options['notification_bars'] : array();

	$options['notification_bars'] = array_values( array_filter( $rows, function ( $row ) use ( $id ) {
		return ! isset( $row['id'] ) || $row['id'] !== $id;
	} ) );
	update_option( DSN_OPTION_KEY, $options );

	wp_safe_redirect( admin_url( 'admin.php?page=' . DNS_V4_NOTIFICATIONS_SLUG . '&dsn_notification_message=deleted' ) );
	exit;
}
add_action( 'admin_post_dsn_delete_notification', 'dsn_handle_delete_notification' );

