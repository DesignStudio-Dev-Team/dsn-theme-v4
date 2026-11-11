<?php
/**
 * Showroom card: photo, name, address, phone, hours, towns served, and
 * links to its page and to directions.
 *
 * Args: location (dns_v4_location() data), i (position, for the reveal delay).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_l     = isset( $args['location'] ) ? $args['location'] : null;
$dns_v4_i     = isset( $args['i'] ) ? (int) $args['i'] : 0;
$dns_v4_towns = $dns_v4_l ? count( dns_v4_location_towns( $dns_v4_l['id'] ) ) : 0;
if ( ! $dns_v4_l ) {
	return;
}
?>
<article class="reveal group relative flex h-full flex-col overflow-hidden rounded-card bg-white shadow-soft ring-1 ring-ink/5 transition hover:-translate-y-1 hover:shadow-lift" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms">
	<div class="relative aspect-[16/10] overflow-hidden bg-ink">
		<?php if ( $dns_v4_l['thumb'] ) : ?>
			<?php /* translators: %s: showroom name */ echo dns_v4_img( $dns_v4_l['thumb'], 'dns-v4-card', array( 'class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-105', 'alt' => sprintf( __( 'Inside %s', 'dns-theme-v4' ), $dns_v4_l['name'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php else : ?>
			<div class="grid h-full w-full place-items-center bg-gradient-to-br from-primary to-ink text-white/80" aria-hidden="true"><?php dns_v4_the_icon( 'pin', 'h-12 w-12' ); ?></div>
		<?php endif; ?>
		<?php if ( $dns_v4_l['place'] ) : ?>
			<span class="badge absolute left-4 top-4 bg-white/95 text-ink"><?php echo esc_html( $dns_v4_l['place'] ); ?></span>
		<?php endif; ?>
	</div>
	<div class="flex flex-1 flex-col p-6">
		<h3 class="font-display text-2xl leading-tight text-ink">
			<a class="after:absolute after:inset-0 hover:underline" href="<?php echo esc_url( $dns_v4_l['url'] ); ?>"><?php echo esc_html( $dns_v4_l['name'] ); ?></a>
		</h3>
		<ul class="m-0 mt-4 list-none space-y-2.5 p-0 text-[15px] text-ink/70">
			<?php if ( $dns_v4_l['address'] ) : ?>
				<li class="flex gap-2.5"><?php dns_v4_the_icon( 'pin', 'mt-0.5 h-4 w-4 shrink-0 text-primary' ); ?><span><?php echo esc_html( $dns_v4_l['line1'] ); ?><br><?php echo esc_html( $dns_v4_l['line2'] ); ?></span></li>
			<?php endif; ?>
			<?php if ( $dns_v4_l['hours'] ) : ?>
				<li class="flex gap-2.5"><?php dns_v4_the_icon( 'clock', 'mt-0.5 h-4 w-4 shrink-0 text-primary' ); ?><span><?php echo esc_html( $dns_v4_l['hours'][0] ); ?><?php echo count( $dns_v4_l['hours'] ) > 1 ? ' …' : ''; ?></span></li>
			<?php endif; ?>
			<?php if ( $dns_v4_towns ) : ?>
				<li class="flex gap-2.5"><?php dns_v4_the_icon( 'truck', 'mt-0.5 h-4 w-4 shrink-0 text-primary' ); ?><span><?php /* translators: %d: number of towns */ echo esc_html( sprintf( _n( 'Serving %d nearby town', 'Serving %d nearby towns', $dns_v4_towns, 'dns-theme-v4' ), $dns_v4_towns ) ); ?></span></li>
			<?php endif; ?>
		</ul>
		<div class="relative z-10 mt-auto flex flex-wrap items-center gap-x-5 gap-y-2 pt-6 text-sm font-semibold">
			<?php $dns_v4_phone = $dns_v4_l['phone'] ? $dns_v4_l['phone'] : dns_v4_opt( 'phone' ); ?>
			<?php if ( $dns_v4_phone ) : ?>
				<a class="inline-flex items-center gap-1.5 text-action hover:underline" href="<?php echo esc_url( dns_v4_tel( $dns_v4_phone ) ); ?>" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( $dns_v4_phone ); ?></a>
			<?php endif; ?>
			<?php if ( $dns_v4_l['map'] ) : ?>
				<a class="inline-flex items-center gap-1 text-action hover:underline" href="<?php echo esc_url( $dns_v4_l['map'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Directions', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-3.5 w-3.5' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</article>
