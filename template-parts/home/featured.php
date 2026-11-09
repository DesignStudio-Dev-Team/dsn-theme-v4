<?php
/**
 * Home: featured hot tubs with collection filter tabs.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_tubs = dns_v4_hot_tubs( 24 );
if ( ! $dns_v4_tubs ) {
	return;
}
$dns_v4_groups = array();
foreach ( $dns_v4_tubs as $dns_v4_p ) {
	$dns_v4_m = dns_v4_tub_meta( $dns_v4_p->get_id() );
	if ( $dns_v4_m['collection'] ) {
		$dns_v4_groups[ sanitize_title( $dns_v4_m['collection'] ) ] = $dns_v4_m['collection'];
	}
}
?>
<section class="section bg-white" data-filter-group>
	<div class="container-x">
		<?php dns_v4_section_heading( __( 'Featured models', 'dns-theme-v4' ), __( 'Find the one that feels like yours.', 'dns-theme-v4' ), __( 'Explore our most-loved models, then come visit us — a locally owned team that’s happy to help with financing.', 'dns-theme-v4' ) ); ?>

		<?php if ( count( $dns_v4_groups ) > 1 ) : ?>
			<div class="reveal mt-10 flex justify-center">
				<div class="no-scrollbar -mx-4 flex gap-2 overflow-x-auto px-4" role="tablist" aria-label="<?php esc_attr_e( 'Filter by collection', 'dns-theme-v4' ); ?>">
					<button type="button" class="tab" role="tab" aria-selected="true" data-filter="all"><?php esc_html_e( 'All', 'dns-theme-v4' ); ?></button>
					<?php foreach ( $dns_v4_groups as $dns_v4_k => $dns_v4_l ) : ?>
						<button type="button" class="tab" role="tab" aria-selected="false" data-filter="<?php echo esc_attr( $dns_v4_k ); ?>"><?php echo esc_html( $dns_v4_l ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="relative mt-10" data-carousel>
			<ul class="carousel no-scrollbar -mx-4 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth px-4 pb-4 sm:-mx-6 sm:px-6 lg:mx-0 lg:px-0" data-carousel-track>
				<?php foreach ( $dns_v4_tubs as $dns_v4_p ) : ?>
					<?php $dns_v4_m = dns_v4_tub_meta( $dns_v4_p->get_id() ); ?>
					<li class="w-[78%] shrink-0 snap-start sm:w-[45%] lg:w-[calc(25%-15px)]" data-filter-item="<?php echo esc_attr( sanitize_title( $dns_v4_m['collection'] ) ); ?>">
						<?php get_template_part( 'template-parts/product/card', null, array( 'product' => $dns_v4_p ) ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="mt-6 flex items-center justify-between gap-4">
				<div class="h-1 flex-1 overflow-hidden rounded-full bg-ink/10"><div class="h-full w-1/4 rounded-full bg-primary transition-[transform,width] duration-300" data-carousel-progress></div></div>
				<div class="flex gap-2">
					<button type="button" class="icon-btn border border-ink/15" data-carousel-prev aria-label="<?php esc_attr_e( 'Previous', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow-l' ); ?></button>
					<button type="button" class="icon-btn border border-ink/15" data-carousel-next aria-label="<?php esc_attr_e( 'Next', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow' ); ?></button>
				</div>
			</div>
		</div>
	</div>
</section>
