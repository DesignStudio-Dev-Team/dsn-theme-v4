<?php
/**
 * Home: why buy from us.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_items  = (array) lumina_opt( 'why_items' );
$lumina_slides = (array) lumina_opt( 'hero_slides' );
$lumina_img    = ! empty( $lumina_slides[1]['image'] ) ? (int) $lumina_slides[1]['image'] : (int) lumina_opt( 'hero_image' );
?>
<section class="section bg-white">
	<div class="container-x grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
		<div class="reveal relative order-last lg:order-first">
			<div class="relative aspect-[4/5] overflow-hidden rounded-card bg-ink sm:aspect-[5/4] lg:aspect-[4/5]">
				<?php echo lumina_img( $lumina_img, 'large', array( 'class' => 'absolute inset-0 h-full w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="absolute -bottom-6 left-6 right-6 rounded-card bg-white p-5 shadow-lift sm:left-auto sm:right-[-1.5rem] sm:w-72">
				<p class="flex items-center gap-2 font-semibold text-ink"><?php lumina_the_icon( 'droplet', 'h-5 w-5 text-accent' ); ?><?php esc_html_e( 'Try before you buy', 'lumina' ); ?></p>
				<p class="mt-2 text-sm leading-relaxed text-ink/75"><?php esc_html_e( 'Wet-test any model in a private suite before you decide.', 'lumina' ); ?></p>
				<?php echo lumina_quote_button( __( 'Book a wet test', 'lumina' ), 'mt-3 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:text-accent', array( 'source' => 'why-us', 'interest' => lumina_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
		<div>
			<?php lumina_section_heading( __( 'Why buy from us', 'lumina' ), lumina_opt( 'why_title' ), lumina_opt( 'why_text' ), 'left' ); ?>
			<div class="mt-10 grid gap-x-8 gap-y-9 sm:grid-cols-2">
				<?php foreach ( $lumina_items as $lumina_i => $lumina_w ) : ?>
					<div class="reveal" style="--d:<?php echo (int) $lumina_i * 80; ?>ms">
						<span class="grid h-12 w-12 place-items-center rounded-card bg-surface text-primary ring-1 ring-ink/5"><?php lumina_the_icon( $lumina_w['icon'] ? $lumina_w['icon'] : 'check', 'h-6 w-6' ); ?></span>
						<h3 class="mt-4 font-display text-xl text-ink"><?php echo esc_html( $lumina_w['title'] ); ?></h3>
						<p class="mt-2 leading-relaxed text-ink/60"><?php echo esc_html( $lumina_w['text'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
