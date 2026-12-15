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
	<p class="flex items-center gap-2 text-xs font-bold uppercase tracking-[.18em] <?php echo $dns_v4_dark ? 'text-white/80' : 'text-ink/70'; ?>">
		<span class="relative flex h-2 w-2" aria-hidden="true"><span class="absolute inline-flex h-full w-full rounded-full bg-accent opacity-70 motion-safe:animate-ping"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-accent"></span></span>
		<?php echo $dns_v4_up ? esc_html__( 'Starts in', 'dns-theme-v4' ) : esc_html__( 'Offer ends in', 'dns-theme-v4' ); ?>
	</p>
	<?php // Solid tiles (white on dark offers, ink on light ones) with an accent underline and colons between, so the time reads at a glance. ?>
	<div class="mt-3 flex max-w-md items-stretch gap-1.5 sm:gap-2.5" aria-hidden="true">
		<?php $dns_v4_n = 0; foreach ( $dns_v4_parts as $dns_v4_k => $dns_v4_part ) : ?>
			<?php if ( $dns_v4_n++ ) : ?>
				<span class="self-center pb-3 font-display text-2xl leading-none <?php echo $dns_v4_dark ? 'text-white/60' : 'text-ink/50'; ?>">:</span>
			<?php endif; ?>
			<div class="min-w-0 flex-1 rounded-btn border-b-4 border-accent px-1 pb-2 pt-3 text-center shadow-soft <?php echo $dns_v4_dark ? 'bg-white text-ink' : 'bg-ink text-white'; ?>">
				<span class="block font-display text-3xl leading-none tabular-nums sm:text-4xl" data-cd="<?php echo esc_attr( $dns_v4_k ); ?>"><?php echo esc_html( str_pad( (string) $dns_v4_part[0], 2, '0', STR_PAD_LEFT ) ); ?></span>
				<span class="mt-1.5 block text-[10px] font-semibold uppercase tracking-[.14em] <?php echo $dns_v4_dark ? 'text-ink/70' : 'text-white/75'; ?>"><?php echo esc_html( $dns_v4_part[1] ); ?></span>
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
