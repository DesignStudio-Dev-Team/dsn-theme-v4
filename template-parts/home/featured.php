<?php
/**
 * Home: featured hot tubs with collection filter tabs.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_tubs = lumina_hot_tubs( 24 );
if ( ! $lumina_tubs ) {
	return;
}
$lumina_groups = array();
foreach ( $lumina_tubs as $lumina_p ) {
	$lumina_m = lumina_tub_meta( $lumina_p->get_id() );
	if ( $lumina_m['collection'] ) {
		$lumina_groups[ sanitize_title( $lumina_m['collection'] ) ] = $lumina_m['collection'];
	}
}
?>
<section class="section bg-white" data-filter-group>
	<div class="container-x">
		<?php lumina_section_heading( __( 'Featured models', 'lumina' ), __( 'Find the one that feels like yours.', 'lumina' ), __( 'Every model is on display at our showroom — book a private wet test to feel the difference.', 'lumina' ) ); ?>

		<?php if ( count( $lumina_groups ) > 1 ) : ?>
			<div class="reveal mt-10 flex justify-center">
				<div class="no-scrollbar -mx-4 flex gap-2 overflow-x-auto px-4" role="tablist" aria-label="<?php esc_attr_e( 'Filter by collection', 'lumina' ); ?>">
					<button type="button" class="tab" role="tab" aria-selected="true" data-filter="all"><?php esc_html_e( 'All', 'lumina' ); ?></button>
					<?php foreach ( $lumina_groups as $lumina_k => $lumina_l ) : ?>
						<button type="button" class="tab" role="tab" aria-selected="false" data-filter="<?php echo esc_attr( $lumina_k ); ?>"><?php echo esc_html( $lumina_l ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="relative mt-10" data-carousel>
			<ul class="carousel no-scrollbar -mx-4 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth px-4 pb-4 sm:-mx-6 sm:px-6 lg:mx-0 lg:px-0" data-carousel-track>
				<?php foreach ( $lumina_tubs as $lumina_p ) : ?>
					<?php $lumina_m = lumina_tub_meta( $lumina_p->get_id() ); ?>
					<li class="w-[78%] shrink-0 snap-start sm:w-[45%] lg:w-[calc(25%-15px)]" data-filter-item="<?php echo esc_attr( sanitize_title( $lumina_m['collection'] ) ); ?>">
						<?php get_template_part( 'template-parts/product/card', null, array( 'product' => $lumina_p ) ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="mt-6 flex items-center justify-between gap-4">
				<div class="h-1 flex-1 overflow-hidden rounded-full bg-ink/10"><div class="h-full w-1/4 rounded-full bg-primary transition-[transform,width] duration-300" data-carousel-progress></div></div>
				<div class="flex gap-2">
					<button type="button" class="icon-btn border border-ink/15" data-carousel-prev aria-label="<?php esc_attr_e( 'Previous', 'lumina' ); ?>"><?php lumina_the_icon( 'arrow-l' ); ?></button>
					<button type="button" class="icon-btn border border-ink/15" data-carousel-next aria-label="<?php esc_attr_e( 'Next', 'lumina' ); ?>"><?php lumina_the_icon( 'arrow' ); ?></button>
				</div>
			</div>
		</div>
	</div>
</section>
