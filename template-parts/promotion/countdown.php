<?php
/**
 * Promotion countdown: four boxes (days, hours, minutes, seconds) to the end
 * time, or to the start time for a promotion that hasn't started. The boxes
 * are drawn on the server and ticked by app.js ("Promotions"); screen readers
 * get the end date as plain text instead of a number changing every second.
 *
 * Args: promo (dns_v4_promotion() data), dark (on a dark background).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_p    = isset( $args['promo'] ) ? $args['promo'] : null;
$dns_v4_dark = ! empty( $args['dark'] );
if ( ! $dns_v4_p || ! $dns_v4_p['countdown'] ) {
	return;
}
$dns_v4_up = 'upcoming' === $dns_v4_p['state'];
$dns_v4_to = $dns_v4_up ? $dns_v4_p['start'] : $dns_v4_p['end'];
if ( ! $dns_v4_to || $dns_v4_to <= time() ) {
	return;
}
$dns_v4_left  = $dns_v4_to - time();
$dns_v4_parts = array(
	'd' => array( (int) floor( $dns_v4_left / DAY_IN_SECONDS ), __( 'Days', 'dns-theme-v4' ) ),
	'h' => array( (int) floor( $dns_v4_left / HOUR_IN_SECONDS ) % 24, __( 'Hrs', 'dns-theme-v4' ) ),
	'm' => array( (int) floor( $dns_v4_left / MINUTE_IN_SECONDS ) % 60, __( 'Min', 'dns-theme-v4' ) ),
	's' => array( $dns_v4_left % 60, __( 'Sec', 'dns-theme-v4' ) ),
);
$dns_v4_when = dns_v4_promotion_when( $dns_v4_to );
?>
<div class="promo-countdown mt-6" data-promo-timer data-to="<?php echo esc_attr( $dns_v4_to * 1000 ); ?>" data-mode="<?php echo $dns_v4_up ? 'start' : 'end'; ?>">
	<p class="text-xs font-bold uppercase tracking-[.18em] <?php echo $dns_v4_dark ? 'text-white/75' : 'text-ink/65'; ?>"><?php echo $dns_v4_up ? esc_html__( 'Starts in', 'dns-theme-v4' ) : esc_html__( 'Offer ends in', 'dns-theme-v4' ); ?></p>
	<div class="mt-2 grid max-w-sm grid-cols-4 gap-2 sm:gap-3" aria-hidden="true">
		<?php foreach ( $dns_v4_parts as $dns_v4_k => $dns_v4_part ) : ?>
			<div class="min-w-0 rounded-btn px-1 py-2 text-center sm:py-2.5 <?php echo $dns_v4_dark ? 'bg-white/10 ring-1 ring-white/15' : 'bg-white ring-1 ring-ink/10'; ?>">
				<span class="block font-display text-2xl tabular-nums sm:text-3xl" data-cd="<?php echo esc_attr( $dns_v4_k ); ?>"><?php echo esc_html( str_pad( (string) $dns_v4_part[0], 2, '0', STR_PAD_LEFT ) ); ?></span>
				<span class="text-[10px] uppercase tracking-[.14em] <?php echo $dns_v4_dark ? 'text-white/75' : 'text-ink/65'; ?>"><?php echo esc_html( $dns_v4_part[1] ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
	<?php if ( $dns_v4_p['hide_dates'] ) : ?>
		<p class="sr-only"><?php echo esc_html( dns_v4_promotion_left( $dns_v4_p ) ); ?></p>
	<?php else : ?>
		<p class="sr-only"><?php /* translators: %s: date and time */ echo esc_html( sprintf( $dns_v4_up ? __( 'Starts %s', 'dns-theme-v4' ) : __( 'Ends %s', 'dns-theme-v4' ), $dns_v4_when ) ); ?></p>
	<?php endif; ?>
	<p class="mt-3 hidden font-semibold" data-promo-done role="status"></p>
</div>
