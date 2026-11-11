<?php
/**
 * Hero: Showcase — featured hot tub models in a slider.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_tubs = array_values( dns_v4_hot_tubs( 6, 'highlife-collection' ) );
if ( count( $dns_v4_tubs ) < 3 ) {
	$dns_v4_tubs = array_values( dns_v4_hot_tubs( 6 ) );
}
?>
<section class="hero hero--showcase relative isolate overflow-hidden bg-surface">
	<div class="pointer-events-none absolute -right-40 top-1/2 -z-10 h-[900px] w-[900px] -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.16),transparent_65%)]"></div>
	<div class="container-x grid items-center gap-10 py-14 lg:min-h-[82vh] lg:grid-cols-[.9fr_1.1fr] lg:py-16">
		<div class="max-w-xl">
			<?php get_template_part( 'template-parts/hero/parts', null, array( 'no_proof' => true ) ); ?>
		</div>

		<?php if ( $dns_v4_tubs ) : ?>
			<div class="hero-in relative" data-slider data-autoplay="6000" style="--d:150ms">
				<div class="relative aspect-square overflow-hidden sm:aspect-[5/4]">
					<?php foreach ( $dns_v4_tubs as $dns_v4_i => $dns_v4_p ) : ?>
						<?php $dns_v4_meta = dns_v4_tub_meta( $dns_v4_p->get_id() ); ?>
						<figure class="slide absolute inset-0 flex flex-col items-center justify-center transition-all duration-700 <?php echo $dns_v4_i ? 'pointer-events-none translate-x-8 opacity-0' : ''; ?>" data-slide aria-hidden="<?php echo $dns_v4_i ? 'true' : 'false'; ?>">
							<div class="relative w-[82%]">
								<div class="absolute inset-[8%] -z-10 rounded-full bg-white shadow-[0_40px_120px_-30px_rgb(var(--c-ink)/.35)]"></div>
								<?php echo wp_get_attachment_image( $dns_v4_p->get_image_id(), 'large', false, array( 'class' => 'mx-auto h-auto w-full object-contain drop-shadow-2xl', 'loading' => $dns_v4_i ? 'lazy' : 'eager', 'alt' => $dns_v4_p->get_name() ) ); ?>
							</div>
							<figcaption class="mt-4 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-center">
								<span>
									<?php if ( $dns_v4_meta['collection'] ) : ?>
										<span class="block text-xs uppercase tracking-[.2em] text-ink/50"><?php echo esc_html( $dns_v4_meta['collection'] ); ?></span>
									<?php endif; ?>
									<a href="<?php echo esc_url( $dns_v4_p->get_permalink() ); ?>" class="font-display text-3xl text-action hover:underline"><?php echo esc_html( $dns_v4_p->get_name() ); ?></a>
								</span>
								<?php /* translators: %s: product name, e.g. Grandee */ echo dns_v4_quote_button( sprintf( __( 'Request %s pricing', 'dns-theme-v4' ), $dns_v4_p->get_name() ), 'btn btn-accent btn-sm', array( 'product' => $dns_v4_p->get_name(), 'source' => 'hero-showcase', 'interest' => dns_v4_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
				<div class="mt-6 flex items-center justify-center gap-3">
					<button type="button" class="icon-btn border border-ink/15 bg-white" data-slide-prev aria-label="<?php esc_attr_e( 'Previous', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow-l' ); ?></button>
					<div class="flex gap-2">
						<?php foreach ( $dns_v4_tubs as $dns_v4_i => $dns_v4_p ) : ?>
							<button type="button" class="h-2 rounded-full bg-ink/20 transition-all aria-[current=true]:w-8 aria-[current=true]:bg-primary <?php echo $dns_v4_i ? 'w-2' : 'w-8'; ?>" data-slide-dot aria-label="<?php echo esc_attr( $dns_v4_p->get_name() ); ?>" aria-current="<?php echo $dns_v4_i ? 'false' : 'true'; ?>"></button>
						<?php endforeach; ?>
					</div>
					<button type="button" class="icon-btn border border-ink/15 bg-white" data-slide-next aria-label="<?php esc_attr_e( 'Next', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow' ); ?></button>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
