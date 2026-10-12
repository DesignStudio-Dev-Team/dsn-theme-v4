<?php
/**
 * Hero: Editorial — statement headline with an image mosaic of the site's
 * hero tiles (Saunas, Hot Tubs, …).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_slides = array_values( array_filter( (array) dns_v4_opt( 'hero_slides' ), function ( $s ) {
	return ! empty( $s['image'] );
} ) );
?>
<section class="hero hero--editorial relative overflow-hidden bg-white">
	<div class="container-x grid items-center gap-12 py-14 lg:grid-cols-2 lg:py-20">
		<div class="max-w-xl">
			<?php get_template_part( 'template-parts/hero/parts', null, array() ); ?>
		</div>
		<div class="hero-in grid h-[520px] grid-cols-2 grid-rows-2 gap-3 sm:h-[620px] sm:gap-4" style="--d:150ms">
			<?php foreach ( array_slice( $dns_v4_slides, 0, 3 ) as $dns_v4_i => $dns_v4_s ) : ?>
				<a href="<?php echo esc_url( dns_v4_slide_link( $dns_v4_s ) ); ?>" class="group relative overflow-hidden rounded-card bg-ink <?php echo 0 === $dns_v4_i ? 'row-span-2' : ''; ?>">
					<?php echo dns_v4_img( (int) $dns_v4_s['image'], 'large', array( 'class' => 'absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105', 'loading' => 'eager', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/10 to-transparent"></span>
					<?php if ( ! empty( $dns_v4_s['title'] ) ) : ?>
						<span class="absolute bottom-4 left-4 right-4 flex items-center justify-between gap-2 text-white">
							<span class="font-display text-xl sm:text-2xl"><?php echo esc_html( $dns_v4_s['title'] ); ?></span>
							<span class="grid h-9 w-9 place-items-center rounded-full bg-white/15 backdrop-blur transition group-hover:bg-accent"><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></span>
						</span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
