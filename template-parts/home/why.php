<?php
/**
 * Home: why buy from us.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_items  = (array) dns_v4_opt( 'why_items' );
$dns_v4_slides = (array) dns_v4_opt( 'hero_slides' );
$dns_v4_img    = ! empty( $dns_v4_slides[1]['image'] ) ? (int) $dns_v4_slides[1]['image'] : (int) dns_v4_opt( 'hero_image' );
?>
<section class="section bg-white">
	<div class="container-x grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
		<div class="reveal relative order-last lg:order-first">
			<div class="relative aspect-[4/5] overflow-hidden rounded-card bg-ink sm:aspect-[5/4] lg:aspect-[4/5]">
				<?php echo dns_v4_img( $dns_v4_img, 'large', array( 'class' => 'absolute inset-0 h-full w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="absolute -bottom-6 left-6 right-6 rounded-card bg-white p-5 shadow-lift sm:left-auto sm:right-[-1.5rem] sm:w-72">
				<p class="flex items-center gap-2 font-semibold text-ink"><?php dns_v4_the_icon( 'dollar', 'h-5 w-5 text-accent' ); ?><?php esc_html_e( 'We’ll help with financing', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 text-sm leading-relaxed text-ink/75"><?php esc_html_e( 'Flexible payment plans that fit your monthly budget — just ask.', 'dns-theme-v4' ); ?></p>
				<?php echo dns_v4_quote_button( __( 'See my payment options', 'dns-theme-v4' ), 'mt-3 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:text-accent', array( 'source' => 'why-us-financing', 'interest' => dns_v4_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
		<div>
			<?php dns_v4_section_heading( __( 'Why buy from us', 'dns-theme-v4' ), dns_v4_opt( 'why_title' ), dns_v4_opt( 'why_text' ), 'left' ); ?>
			<div class="mt-10 grid gap-x-8 gap-y-9 sm:grid-cols-2">
				<?php foreach ( $dns_v4_items as $dns_v4_i => $dns_v4_w ) : ?>
					<div class="reveal" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms">
						<span class="grid h-12 w-12 place-items-center rounded-card bg-surface text-primary ring-1 ring-ink/5"><?php dns_v4_the_icon( $dns_v4_w['icon'] ? $dns_v4_w['icon'] : 'check', 'h-6 w-6' ); ?></span>
						<h3 class="mt-4 font-display text-xl text-ink"><?php echo esc_html( $dns_v4_w['title'] ); ?></h3>
						<p class="mt-2 leading-relaxed text-ink/60"><?php echo esc_html( $dns_v4_w['text'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
