<?php
/**
 * Notification bars — one or more scheduled announcement strips at the
 * very top of the page, above the header. Configured in Theme Options →
 * Notifications; only bars that are Active and within their date range (if
 * set) render here — see dsn_get_active_notification_bars(). With exactly
 * one active bar it renders as a plain static strip; with 2+ they're
 * wrapped in a slider (main.js's initNotificationSlider()) — one bar
 * visible at a time, auto-advancing, with prev/next controls — instead of
 * stacking every bar on top of each other. Each bar plays its own
 * configured entrance animation (dsn_render_notification_bar()) every time
 * it becomes the visible one, not just on first load.
 *
 * Dismissing is a single control for the WHOLE group (Theme Options →
 * Notifications → "Visitors Can Dismiss") rather than per bar — with 2+
 * bars cycling in the slider, a per-bar dismiss would leave visitors no
 * way to close just one and keep seeing the others. The "already
 * dismissed?" check runs inline, synchronously, right here — rather than
 * waiting for main.js (enqueued in the footer, so it loads late) — so a
 * visitor who already dismissed the group never sees it flash visible for
 * a moment on their next page load. main.js's initNotificationBars() only
 * has to handle the click itself.
 *
 * @package DSNShowcaseV4
 */

defined( 'ABSPATH' ) || exit;

$dsn_bars = dsn_get_active_notification_bars();
if ( empty( $dsn_bars ) ) {
	return;
}

$dsn_is_slider   = count( $dsn_bars ) > 1;
$dsn_dismissible = '1' === dsn_get_option( 'notifications_dismissible', '1' );
$dsn_remember    = dsn_get_option( 'notifications_dismiss_remember', 'persistent' );

// Padding always reserves room on the right for the dismiss ×, and — in
// slider mode — on the left for the prev arrow and (in addition to the ×)
// the right for the next arrow too.
$dsn_pad_left = $dsn_is_slider ? 'pl-10' : 'pl-4';
if ( $dsn_is_slider ) {
	$dsn_pad_right = $dsn_dismissible ? 'pr-16' : 'pr-10';
} else {
	$dsn_pad_right = $dsn_dismissible ? 'pr-10' : 'pr-4';
}
$dsn_padding_classes = $dsn_pad_left . ' ' . $dsn_pad_right;

$dsn_group_id = '';
if ( $dsn_dismissible ) {
	// One combined identity for the whole active lineup — editing a bar's
	// content/schedule, or adding/removing one, changes this hash, which
	// un-dismisses the group for everyone rather than leaving it hidden for
	// visitors who dismissed an earlier lineup.
	$dsn_group_parts = array();
	foreach ( $dsn_bars as $dsn_bar ) {
		$dsn_group_parts[] = $dsn_bar['message'] . '|' . $dsn_bar['start_date'] . '|' . $dsn_bar['end_date'];
	}
	$dsn_group_id = 'dsn-notifs-' . substr( md5( implode( '||', $dsn_group_parts ) ), 0, 12 );
}
?>
<div
	class="dsn-notification-group relative overflow-hidden"
	role="region"
	aria-label="<?php esc_attr_e( 'Announcements', 'dns-theme-v4' ); ?>"
	data-notification-group
	<?php if ( $dsn_is_slider ) : ?>data-notification-slider<?php endif; ?>
	<?php if ( $dsn_dismissible ) : ?>
		data-notification-group-id="<?php echo esc_attr( $dsn_group_id ); ?>"
		data-notification-storage="<?php echo esc_attr( $dsn_remember ); ?>"
	<?php endif; ?>
>
	<?php if ( ! $dsn_is_slider ) : ?>
		<?php dsn_render_notification_bar( $dsn_bars[0], $dsn_padding_classes ); ?>
	<?php else : ?>
		<?php foreach ( $dsn_bars as $dsn_bar_index => $dsn_bar ) : ?>
			<div data-notification-slide <?php echo 0 === $dsn_bar_index ? '' : 'style="display:none;"'; ?>>
				<?php dsn_render_notification_bar( $dsn_bar, $dsn_padding_classes ); ?>
			</div>
		<?php endforeach; ?>

		<?php
		// A fixed white/ink pair (rather than currentColor) so the arrows
		// stay legible against whatever bg/text color each individual bar
		// uses — they sit on the group wrapper, outside any one bar's own
		// color context, so they can't inherit a per-bar color even if they
		// wanted to. The dismiss × below uses the same treatment.
		?>
		<button type="button" class="absolute left-2 top-1/2 -translate-y-1/2 z-10 w-6 h-6 flex items-center justify-center rounded-full bg-white/90 hover:bg-white text-ink shadow" data-notification-slider-prev aria-label="<?php esc_attr_e( 'Previous announcement', 'dns-theme-v4' ); ?>">
			<?php echo dsn_get_icon( 'chevron-left', 'w-3.5 h-3.5' ); ?>
		</button>
		<button type="button" class="absolute <?php echo $dsn_dismissible ? 'right-9' : 'right-2'; ?> top-1/2 -translate-y-1/2 z-10 w-6 h-6 flex items-center justify-center rounded-full bg-white/90 hover:bg-white text-ink shadow" data-notification-slider-next aria-label="<?php esc_attr_e( 'Next announcement', 'dns-theme-v4' ); ?>">
			<?php echo dsn_get_icon( 'chevron-right', 'w-3.5 h-3.5' ); ?>
		</button>
	<?php endif; ?>

	<?php if ( $dsn_dismissible ) : ?>
		<button type="button" class="absolute right-2 top-1/2 -translate-y-1/2 z-10 w-6 h-6 flex items-center justify-center rounded-full bg-white/90 hover:bg-white text-ink shadow" data-notification-close aria-label="<?php esc_attr_e( 'Dismiss', 'dns-theme-v4' ); ?>">
			<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
		</button>
		<script>
		( function () {
			try {
				var storage = '<?php echo esc_js( $dsn_remember ); ?>' === 'session' ? window.sessionStorage : window.localStorage;
				if ( storage.getItem( 'dsn-notifications-dismissed-<?php echo esc_js( $dsn_group_id ); ?>' ) ) {
					document.currentScript.closest( '[data-notification-group]' ).style.display = 'none';
				}
			} catch ( e ) {}
		} )();
		</script>
	<?php endif; ?>
</div>
