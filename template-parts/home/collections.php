<?php
/**
 * Home: shop by collection (Hot Spring® collections + price levels).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_parent = lumina_cat( 'hot-spring-spas' );
if ( ! $lumina_parent ) {
	return;
}
$lumina_cols = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $lumina_parent->term_id, 'hide_empty' => true ) );
if ( ! $lumina_cols || is_wp_error( $lumina_cols ) ) {
	return;
}
$lumina_blurbs = array(
	'highlife-collection'  => __( 'The pinnacle of comfort, jets and quiet efficiency.', 'lumina' ),
	'limelight-collection' => __( 'Modern design with lounge-worthy seating and light.', 'lumina' ),
	'hot-spot-collection'  => __( 'Essential relaxation at an easy-to-love price.', 'lumina' ),
	'freeflow-collection'  => __( 'Plug-and-play spas that fit almost anywhere.', 'lumina' ),
);
$lumina_value = lumina_cat( 'hot-tub-value' );
$lumina_tiers = $lumina_value ? lumina_sort_tiers( (array) get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $lumina_value->term_id, 'hide_empty' => true ) ) ) : array();
?>
<section class="section bg-surface" id="collections">
	<div class="container-x">
		<div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
			<?php lumina_section_heading( __( 'Shop by collection', 'lumina' ), __( 'A hot tub for every backyard — and every budget.', 'lumina' ), '', 'left' ); ?>
			<a href="<?php echo esc_url( get_term_link( $lumina_parent ) ); ?>" class="btn btn-outline reveal self-start lg:self-auto"><?php esc_html_e( 'View all models', 'lumina' ); ?><?php lumina_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
		</div>

		<div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $lumina_cols as $lumina_i => $lumina_t ) : ?>
				<a href="<?php echo esc_url( get_term_link( $lumina_t ) ); ?>" class="reveal group relative flex flex-col overflow-hidden rounded-card bg-white p-6 shadow-soft ring-1 ring-ink/5 transition duration-300 hover:-translate-y-1 hover:shadow-lift" style="--d:<?php echo (int) $lumina_i * 80; ?>ms">
					<div class="relative -mx-2 aspect-[4/3]">
						<div class="absolute inset-[12%] rounded-full bg-gradient-to-br from-primary/15 to-primary/0 transition duration-500 group-hover:scale-110"></div>
						<?php echo lumina_img( lumina_term_image( $lumina_t ), 'lumina-card', array( 'class' => 'relative h-full w-full object-contain drop-shadow-xl transition duration-500 group-hover:scale-[1.04]', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<p class="mt-4 text-xs font-semibold uppercase tracking-[.18em] text-primary"><?php echo esc_html( sprintf( /* translators: %d count */ _n( '%d model', '%d models', $lumina_t->count, 'lumina' ), $lumina_t->count ) ); ?></p>
					<h3 class="mt-1.5 font-display text-2xl text-ink"><?php echo esc_html( html_entity_decode( $lumina_t->name ) ); ?></h3>
					<p class="mt-2 flex-1 text-[15px] leading-relaxed text-ink/60"><?php echo esc_html( isset( $lumina_blurbs[ lumina_term_slug( $lumina_t ) ] ) ? $lumina_blurbs[ lumina_term_slug( $lumina_t ) ] : wp_strip_all_tags( term_description( $lumina_t ) ) ); ?></p>
					<span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-ink group-hover:text-primary"><?php esc_html_e( 'Explore', 'lumina' ); ?><?php lumina_the_icon( 'arrow', 'h-4 w-4 transition group-hover:translate-x-1' ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>

		<?php if ( $lumina_tiers && ! is_wp_error( $lumina_tiers ) ) : ?>
			<div class="reveal mt-10 flex flex-col items-center gap-4 rounded-card bg-white/70 p-4 ring-1 ring-ink/5 sm:flex-row sm:justify-between sm:p-5">
				<p class="flex items-center gap-2 font-semibold text-ink"><?php lumina_the_icon( 'dollar', 'h-5 w-5 text-primary' ); ?><?php esc_html_e( 'Shop by price level', 'lumina' ); ?></p>
				<div class="flex flex-wrap justify-center gap-2">
					<?php foreach ( $lumina_tiers as $lumina_t ) : ?>
						<a class="chip" href="<?php echo esc_url( get_term_link( $lumina_t ) ); ?>"><?php echo esc_html( $lumina_t->name ); ?> <span class="text-ink/40"><?php echo esc_html( $lumina_t->count ); ?></span></a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
