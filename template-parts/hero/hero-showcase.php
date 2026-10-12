<?php
/**
 * Hero: Showcase — featured hot tub models in a slider.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_tubs = array_values( lumina_hot_tubs( 6, 'highlife-collection' ) );
if ( count( $lumina_tubs ) < 3 ) {
	$lumina_tubs = array_values( lumina_hot_tubs( 6 ) );
}
?>
<section class="hero hero--showcase relative isolate overflow-hidden bg-surface">
	<div class="pointer-events-none absolute -right-40 top-1/2 -z-10 h-[900px] w-[900px] -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.16),transparent_65%)]"></div>
	<div class="container-x grid items-center gap-10 py-14 lg:min-h-[82vh] lg:grid-cols-[.9fr_1.1fr] lg:py-16">
		<div class="max-w-xl">
			<?php get_template_part( 'template-parts/hero/parts', null, array( 'no_proof' => true ) ); ?>
		</div>

		<?php if ( $lumina_tubs ) : ?>
			<div class="hero-in relative" data-slider data-autoplay="6000" style="--d:150ms">
				<div class="relative aspect-square overflow-hidden sm:aspect-[5/4]">
					<?php foreach ( $lumina_tubs as $lumina_i => $lumina_p ) : ?>
						<?php $lumina_meta = lumina_tub_meta( $lumina_p->get_id() ); ?>
						<figure class="slide absolute inset-0 flex flex-col items-center justify-center transition-all duration-700 <?php echo $lumina_i ? 'pointer-events-none translate-x-8 opacity-0' : ''; ?>" data-slide aria-hidden="<?php echo $lumina_i ? 'true' : 'false'; ?>">
							<div class="relative w-[82%]">
								<div class="absolute inset-[8%] -z-10 rounded-full bg-white shadow-[0_40px_120px_-30px_rgb(var(--c-ink)/.35)]"></div>
								<?php echo wp_get_attachment_image( $lumina_p->get_image_id(), 'large', false, array( 'class' => 'mx-auto h-auto w-full object-contain drop-shadow-2xl', 'loading' => $lumina_i ? 'lazy' : 'eager', 'alt' => $lumina_p->get_name() ) ); ?>
							</div>
							<figcaption class="mt-4 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-center">
								<span>
									<?php if ( $lumina_meta['collection'] ) : ?>
										<span class="block text-xs uppercase tracking-[.2em] text-ink/50"><?php echo esc_html( $lumina_meta['collection'] ); ?></span>
									<?php endif; ?>
									<a href="<?php echo esc_url( $lumina_p->get_permalink() ); ?>" class="font-display text-3xl text-ink hover:text-primary"><?php echo esc_html( $lumina_p->get_name() ); ?></a>
								</span>
								<?php echo lumina_quote_button( __( 'Get price', 'lumina' ), 'btn btn-accent btn-sm', array( 'product' => $lumina_p->get_name(), 'source' => 'hero-showcase', 'interest' => lumina_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
				<div class="mt-6 flex items-center justify-center gap-3">
					<button type="button" class="icon-btn border border-ink/15 bg-white" data-slide-prev aria-label="<?php esc_attr_e( 'Previous', 'lumina' ); ?>"><?php lumina_the_icon( 'arrow-l' ); ?></button>
					<div class="flex gap-2">
						<?php foreach ( $lumina_tubs as $lumina_i => $lumina_p ) : ?>
							<button type="button" class="h-2 rounded-full bg-ink/20 transition-all aria-[current=true]:w-8 aria-[current=true]:bg-primary <?php echo $lumina_i ? 'w-2' : 'w-8'; ?>" data-slide-dot aria-label="<?php echo esc_attr( $lumina_p->get_name() ); ?>" aria-current="<?php echo $lumina_i ? 'false' : 'true'; ?>"></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="icon-btn border border-ink/15 bg-white" data-slide-next aria-label="<?php esc_attr_e( 'Next', 'lumina' ); ?>"><?php lumina_the_icon( 'arrow' ); ?></button>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
