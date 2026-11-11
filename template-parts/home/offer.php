<?php
/**
 * Home: limited-time offer banner with optional countdown. Every text, both
 * buttons and their links are edited under Homepage content → Limited-time
 * offer.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_end = dns_v4_opt( 'offer_end' );
if ( ! $dns_v4_end ) {
	// Default to the end date of the site's active promotion bar.
	foreach ( (array) dns_v4_legacy( 'notification_bars', array() ) as $dns_v4_bar ) {
		if ( ! empty( $dns_v4_bar['enabled'] ) && ! empty( $dns_v4_bar['end_date'] ) && $dns_v4_bar['end_date'] >= current_time( 'Y-m-d' ) ) {
			$dns_v4_end = $dns_v4_bar['end_date'];
			break;
		}
	}
}
$dns_v4_img = (int) dns_v4_opt( 'offer_image' );

// Buttons (Homepage content → Limited-time offer). The main button opens the
// quote form unless it has a link; the second one defaults to the Floor
// Models category and is hidden when its text is blank.
$dns_v4_cta   = trim( (string) dns_v4_opt( 'offer_cta_text' ) );
$dns_v4_link  = trim( (string) dns_v4_opt( 'offer_cta_link' ) );
$dns_v4_cta2  = trim( (string) dns_v4_opt( 'offer_cta2_text' ) );
$dns_v4_link2 = trim( (string) dns_v4_opt( 'offer_cta2_link' ) );
if ( $dns_v4_cta2 && '' === $dns_v4_link2 ) {
	$dns_v4_fm    = dns_v4_cat( 'floor-models' );
	$dns_v4_link2 = $dns_v4_fm ? get_term_link( $dns_v4_fm ) : '';
	$dns_v4_link2 = is_wp_error( $dns_v4_link2 ) ? '' : $dns_v4_link2;
}
?>
<section class="py-8 sm:py-12">
	<div class="container-x">
		<div class="reveal relative isolate grid overflow-hidden rounded-card bg-primary text-white lg:grid-cols-[1.2fr_1fr]">
			<div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_left,rgba(255,255,255,.18),transparent_55%)]"></div>
			<div class="p-6 sm:p-12 lg:p-14">
				<p class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-bold uppercase tracking-[.18em]"><?php dns_v4_the_icon( 'gift', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'offer_eyebrow' ) ); ?></p>
				<h2 class="mt-5 font-display text-3xl leading-tight sm:text-4xl lg:text-5xl"><?php echo esc_html( dns_v4_opt( 'offer_title' ) ); ?></h2>
				<p class="mt-4 max-w-lg text-lg text-white/80"><?php echo esc_html( dns_v4_opt( 'offer_text' ) ); ?></p>
				<?php if ( $dns_v4_end ) : ?>
					<div class="mt-6 grid max-w-sm grid-cols-4 gap-2 sm:mt-8 sm:gap-3" data-countdown="<?php echo esc_attr( $dns_v4_end ); ?>T23:59:59">
						<?php foreach ( array( 'd' => __( 'Days', 'dns-theme-v4' ), 'h' => __( 'Hrs', 'dns-theme-v4' ), 'm' => __( 'Min', 'dns-theme-v4' ), 's' => __( 'Sec', 'dns-theme-v4' ) ) as $dns_v4_k => $dns_v4_l ) : ?>
							<div class="min-w-0 rounded-btn bg-ink/25 px-1 py-2 text-center backdrop-blur sm:px-3 sm:py-2.5">
								<span class="block font-display text-2xl tabular-nums sm:text-3xl" data-cd="<?php echo esc_attr( $dns_v4_k ); ?>">00</span>
								<span class="text-[10px] uppercase tracking-[.14em] text-white/70 sm:tracking-[.2em]"><?php echo esc_html( $dns_v4_l ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php if ( $dns_v4_cta || ( $dns_v4_cta2 && $dns_v4_link2 ) ) : ?>
					<div class="mt-6 flex flex-col gap-3 sm:mt-8 sm:flex-row">
						<?php if ( $dns_v4_cta && ( '' === $dns_v4_link || '#quote' === $dns_v4_link ) ) : ?>
							<?php echo dns_v4_quote_button( $dns_v4_cta, 'btn btn-accent btn-lg', array( 'source' => 'offer', 'interest' => dns_v4_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php elseif ( $dns_v4_cta ) : ?>
							<a href="<?php echo esc_url( $dns_v4_link ); ?>" class="btn btn-accent btn-lg"><?php echo esc_html( $dns_v4_cta ); ?></a>
						<?php endif; ?>
						<?php if ( $dns_v4_cta2 && $dns_v4_link2 ) : ?>
							<a href="<?php echo esc_url( $dns_v4_link2 ); ?>" class="btn btn-ghost-light btn-lg"><?php echo esc_html( $dns_v4_cta2 ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="relative min-h-[150px] sm:min-h-[260px]">
				<?php echo dns_v4_img( $dns_v4_img, 'large', array( 'class' => 'absolute inset-0 h-full w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/10 to-transparent max-lg:bg-gradient-to-b"></div>
			</div>
		</div>
	</div>
</section>
