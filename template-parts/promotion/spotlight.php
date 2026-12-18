<?php
/**
 * Spotlight: the promotion picked for the spotlight (or the one ending
 * soonest) shown big at the top of the Promotions page — the headline offer,
 * live countdown, code ticket and buttons beside its photo.
 *
 * Args: promo (dns_v4_promotion() data).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_p = isset( $args['promo'] ) ? $args['promo'] : null;
if ( ! $dns_v4_p ) {
	return;
}
$dns_v4_dark  = $dns_v4_p['dark'];
$dns_v4_fade  = array(
	'ink'     => 'from-ink',
	'primary' => 'from-primary',
	'light'   => 'from-surface',
);
$dns_v4_label = $dns_v4_p['featured'] ? __( 'Featured offer', 'dns-theme-v4' ) : ( $dns_v4_p['end'] ? __( 'Ending soonest', 'dns-theme-v4' ) : __( 'Featured offer', 'dns-theme-v4' ) );
// The date range, unless this promotion hides it (Promotion details → Look).
$dns_v4_dates = $dns_v4_p['hide_dates'] ? '' : dns_v4_promotion_dates( $dns_v4_p );
// Column split, fixed / full width and the faded line between the columns (the promotion's own choice, else Promotions → Settings).
$dns_v4_lay   = dns_v4_promotion_layout( $dns_v4_p );
$dns_v4_left  = (int) $dns_v4_lay['split'];
?>
<article class="promo-spotlight promo-spotlight--<?php echo esc_attr( $dns_v4_lay['width'] ); ?> promo-spotlight--rule-<?php echo esc_attr( $dns_v4_lay['rule'] ); ?> reveal relative isolate grid overflow-hidden rounded-card shadow-lift <?php echo esc_attr( $dns_v4_p['tone'] ); ?>" style="--split:<?php echo (int) $dns_v4_left; ?>fr <?php echo (int) ( 100 - $dns_v4_left ); ?>fr;--split-pos:<?php echo (int) $dns_v4_left; ?>%" data-promo-item>
	<div class="pointer-events-none absolute -left-24 -top-24 -z-10 h-80 w-80 rounded-full bg-[radial-gradient(circle,rgb(var(--c-accent)/.35),transparent_70%)]" aria-hidden="true"></div>
	<div class="promo-spotlight__text order-2 lg:order-1">
		<p class="flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-[.18em]">
			<span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 <?php echo $dns_v4_dark ? 'bg-white/15' : 'bg-white ring-1 ring-ink/10'; ?>"><?php dns_v4_the_icon( 'sparkle', 'h-3.5 w-3.5' ); ?><?php echo esc_html( $dns_v4_label ); ?></span>
			<span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 <?php echo $dns_v4_dark ? 'bg-white/15' : 'bg-white ring-1 ring-ink/10'; ?>"><?php dns_v4_the_icon( $dns_v4_p['icon'], 'h-3.5 w-3.5' ); ?><?php echo esc_html( $dns_v4_p['kind_label'] ); ?></span>
		</p>
		<?php if ( $dns_v4_p['has_value'] ) : ?>
			<h2 class="mt-5 font-display text-2xl leading-tight sm:text-3xl">
				<a class="hover:underline" href="<?php echo esc_url( $dns_v4_p['url'] ); ?>"><?php echo esc_html( $dns_v4_p['title'] ); ?></a>
			</h2>
			<p class="promo-value mt-3 font-display text-[clamp(2.25rem,5.5vw,4.25rem)] leading-[1] tracking-tight text-balance"><?php echo esc_html( $dns_v4_p['value'] ); ?></p>
		<?php else : ?>
			<?php // No headline offer: the title is the big line, shown once. ?>
			<h2 class="promo-value mt-5 font-display text-[clamp(2.25rem,5.5vw,4.25rem)] leading-[1] tracking-tight text-balance">
				<a class="hover:underline" href="<?php echo esc_url( $dns_v4_p['url'] ); ?>"><?php echo esc_html( $dns_v4_p['title'] ); ?></a>
			</h2>
		<?php endif; ?>
		<?php if ( $dns_v4_p['subhead'] ) : ?>
			<p class="mt-3 line-clamp-2 max-w-lg text-lg <?php echo $dns_v4_dark ? 'text-white/80' : 'text-ink/70'; ?>"><?php echo esc_html( $dns_v4_p['subhead'] ); ?></p>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/promotion/countdown', null, array( 'promo' => $dns_v4_p, 'dark' => $dns_v4_dark ) ); ?>
		<?php get_template_part( 'template-parts/promotion/code', null, array( 'promo' => $dns_v4_p, 'dark' => $dns_v4_dark ) ); ?>
		<div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
			<?php get_template_part( 'template-parts/promotion/cta', null, array( 'promo' => $dns_v4_p, 'size' => 'btn-lg' ) ); ?>
			<a href="<?php echo esc_url( $dns_v4_p['url'] ); ?>" class="btn btn-lg <?php echo $dns_v4_dark ? 'btn-ghost-light' : 'btn-outline'; ?>"><?php esc_html_e( 'Full details', 'dns-theme-v4' ); ?></a>
		</div>
		<?php if ( $dns_v4_dates ) : ?>
			<p class="mt-5 inline-flex items-center gap-2 text-sm <?php echo $dns_v4_dark ? 'text-white/75' : 'text-ink/65'; ?>"><?php dns_v4_the_icon( 'calendar', 'h-4 w-4 shrink-0' ); ?><?php echo esc_html( $dns_v4_dates ); ?></p>
		<?php endif; ?>
	</div>
	<?php // The picture side: the whole graphic at its own shape (nothing cropped, no fade over it), on a soft blurred copy of itself. ?>
	<div class="promo-spotlight__media relative order-1 flex min-h-[240px] items-center justify-center overflow-hidden lg:order-2 lg:min-h-[380px]">
		<?php if ( $dns_v4_p['thumb'] ) : ?>
			<?php echo dns_v4_img( $dns_v4_p['thumb'], 'thumbnail', array( 'class' => 'pointer-events-none absolute inset-0 -z-10 h-full w-full scale-125 object-cover opacity-50 blur-2xl', 'alt' => '', 'loading' => 'eager', 'aria-hidden' => 'true' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo dns_v4_img( $dns_v4_p['thumb'], 'large', array( 'class' => 'relative block h-auto max-h-[520px] w-auto max-w-full rounded-btn shadow-lift', 'alt' => '', 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php else : ?>
			<div class="grid place-items-center" aria-hidden="true">
				<span class="promo-orb grid h-40 w-40 place-items-center rounded-full bg-accent text-on-accent shadow-lift sm:h-52 sm:w-52"><?php dns_v4_the_icon( $dns_v4_p['icon'], 'h-16 w-16 sm:h-20 sm:w-20' ); ?></span>
			</div>
		<?php endif; ?>
		<?php if ( $dns_v4_p['badge'] ) : ?>
			<span class="promo-ribbon absolute right-0 top-6"><?php echo esc_html( $dns_v4_p['badge'] ); ?></span>
		<?php endif; ?>
	</div>
</article>
