<?php
/**
 * Promotion card, shaped like a ticket: the photo or flyer at its own shape (never
 * cropped, so no offer is lost; cards sit in a masonry grid) with the kind, the tag
 * and the time left over its corners; the headline offer on the promotion's
 * colour; title, summary and how far through its run it is; a tear-off stub
 * with the code or the button.
 *
 * Args: promo (dns_v4_promotion() data), i (position, for the reveal delay).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_p = isset( $args['promo'] ) ? $args['promo'] : null;
$dns_v4_i = isset( $args['i'] ) ? (int) $args['i'] : 0;
if ( ! $dns_v4_p ) {
	return;
}
$dns_v4_up       = 'upcoming' === $dns_v4_p['state'];
$dns_v4_to       = $dns_v4_up ? $dns_v4_p['start'] : $dns_v4_p['end'];
$dns_v4_soon     = ! $dns_v4_up && $dns_v4_p['end'] && $dns_v4_p['end'] - time() < 3 * DAY_IN_SECONDS;
$dns_v4_progress = $dns_v4_up || $dns_v4_p['hide_dates'] ? -1 : dns_v4_promotion_progress( $dns_v4_p );
// The date range, unless this promotion hides it (Promotion details → Look).
$dns_v4_dates    = $dns_v4_p['hide_dates'] ? '' : dns_v4_promotion_dates( $dns_v4_p );
?>
<article class="promo-card reveal group relative flex flex-col overflow-hidden rounded-card bg-white shadow-soft ring-1 ring-ink/5 transition duration-300 hover:-translate-y-1 hover:shadow-lift<?php echo $dns_v4_up ? ' promo-card--upcoming' : ''; ?>" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms" data-promo-item>
	<?php // The picture at its own shape (a tall flyer stays tall, a wide banner stays wide); the kind, the tag and the time left sit over its corners. ?>
	<div class="relative overflow-hidden bg-surface">
		<?php if ( $dns_v4_p['thumb'] ) : ?>
			<?php echo dns_v4_img( $dns_v4_p['thumb'], 'large', array( 'class' => 'block h-auto w-full', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php else : ?>
			<div class="promo-card__art grid aspect-[16/9] w-full place-items-center bg-gradient-to-br from-primary to-ink text-white/80" aria-hidden="true"><?php dns_v4_the_icon( $dns_v4_p['icon'], 'h-14 w-14' ); ?></div>
		<?php endif; ?>
		<span class="badge absolute left-3 top-3 inline-flex items-center gap-1.5 bg-white/95 text-ink shadow-soft"><?php dns_v4_the_icon( $dns_v4_p['icon'], 'h-3.5 w-3.5' ); ?><?php echo esc_html( $dns_v4_up ? __( 'Coming soon', 'dns-theme-v4' ) : $dns_v4_p['kind_label'] ); ?></span>
		<?php if ( $dns_v4_p['badge'] ) : ?>
			<span class="promo-ribbon absolute right-0 top-3"><?php echo esc_html( $dns_v4_p['badge'] ); ?></span>
		<?php endif; ?>
		<?php if ( $dns_v4_p['hide_dates'] ) : ?>
			<?php // Dates hidden: no time-left badge, but a silent timer still folds the card away when the offer ends. ?>
			<?php if ( $dns_v4_to && ! $dns_v4_up ) : ?>
				<span hidden data-promo-timer data-short data-to="<?php echo esc_attr( $dns_v4_to * 1000 ); ?>" data-mode="end"></span>
			<?php endif; ?>
		<?php elseif ( $dns_v4_to || ! $dns_v4_up ) : ?>
			<span class="promo-left absolute bottom-3 left-3 inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold <?php echo $dns_v4_soon ? 'is-soon bg-accent text-on-accent' : 'bg-ink/85 text-white'; ?>"<?php echo $dns_v4_to ? ' data-promo-timer data-short data-to="' . esc_attr( $dns_v4_to * 1000 ) . '" data-mode="' . ( $dns_v4_up ? 'start' : 'end' ) . '"' : ''; ?>>
				<?php if ( $dns_v4_soon ) : ?>
					<span class="relative flex h-2 w-2" aria-hidden="true"><span class="absolute inline-flex h-full w-full rounded-full bg-current opacity-60 motion-safe:animate-ping"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-current"></span></span>
				<?php else : ?>
					<?php dns_v4_the_icon( 'clock', 'h-3.5 w-3.5' ); ?>
				<?php endif; ?>
				<span data-promo-left><?php echo esc_html( dns_v4_promotion_left( $dns_v4_p ) ); ?></span>
			</span>
		<?php endif; ?>
	</div>

	<?php // The coloured strip: the headline offer (the title below covers a promotion without one) and the short line. ?>
	<?php if ( $dns_v4_p['has_value'] || $dns_v4_p['subhead'] ) : ?>
		<div class="promo-card__value px-6 py-5 <?php echo esc_attr( $dns_v4_p['tone'] ); ?>">
			<?php if ( $dns_v4_p['has_value'] ) : ?>
				<p class="font-display text-[clamp(1.5rem,2.4vw,2rem)] leading-tight text-balance"><?php echo esc_html( $dns_v4_p['value'] ); ?></p>
			<?php endif; ?>
			<?php if ( $dns_v4_p['subhead'] ) : ?>
				<p class="<?php echo $dns_v4_p['has_value'] ? 'mt-1 text-sm' : 'text-base font-semibold'; ?> <?php echo $dns_v4_p['dark'] ? 'text-white/80' : 'text-ink/70'; ?>"><?php echo esc_html( $dns_v4_p['subhead'] ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="flex flex-1 flex-col px-6 pb-5 pt-5">
		<h3 class="font-display text-xl leading-snug text-ink">
			<a class="after:absolute after:inset-0 hover:underline" href="<?php echo esc_url( $dns_v4_p['url'] ); ?>"><?php echo esc_html( $dns_v4_p['title'] ); ?></a>
		</h3>
		<?php if ( $dns_v4_p['excerpt'] ) : ?>
			<p class="mt-2 line-clamp-2 text-[15px] leading-relaxed text-ink/70"><?php echo esc_html( wp_html_excerpt( $dns_v4_p['excerpt'], 150, '…' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $dns_v4_dates ) : ?>
			<p class="mt-3 inline-flex items-center gap-2 text-sm text-ink/65"><?php dns_v4_the_icon( 'calendar', 'h-4 w-4 shrink-0' ); ?><?php echo esc_html( $dns_v4_dates ); ?></p>
		<?php endif; ?>
		<?php if ( $dns_v4_progress >= 0 ) : ?>
			<div class="mt-3 h-1.5 overflow-hidden rounded-full bg-ink/10" aria-hidden="true">
				<div class="promo-progress h-full rounded-full bg-accent" style="width:<?php echo (int) $dns_v4_progress; ?>%" data-promo-progress data-from="<?php echo esc_attr( $dns_v4_p['start'] * 1000 ); ?>" data-to="<?php echo esc_attr( $dns_v4_p['end'] * 1000 ); ?>"></div>
			</div>
		<?php endif; ?>
	</div>

	<div class="promo-card__stub mt-auto flex items-center gap-3 px-6 py-4">
		<?php if ( $dns_v4_p['code'] ) : ?>
			<div class="min-w-0 flex-1"><?php get_template_part( 'template-parts/promotion/code', null, array( 'promo' => $dns_v4_p, 'small' => true ) ); ?></div>
		<?php else : ?>
			<span class="inline-flex flex-1 items-center gap-1.5 text-sm font-semibold text-ink"><?php echo $dns_v4_up ? esc_html__( 'Preview the offer', 'dns-theme-v4' ) : esc_html__( 'See the offer', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4 transition group-hover:translate-x-1' ); ?></span>
		<?php endif; ?>
	</div>
</article>
