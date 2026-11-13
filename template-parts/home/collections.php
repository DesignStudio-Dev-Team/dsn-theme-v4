<?php
/**
 * Home: shop by collection (Hot Spring® collections + price levels).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_parent = dns_v4_cat( 'hot-spring-spas' );
if ( ! $dns_v4_parent ) {
	return;
}
$dns_v4_cols = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $dns_v4_parent->term_id, 'hide_empty' => true ) );
if ( ! $dns_v4_cols || is_wp_error( $dns_v4_cols ) ) {
	return;
}
$dns_v4_blurbs = array(
	'highlife-collection'  => __( 'The pinnacle of comfort, jets and quiet efficiency.', 'dns-theme-v4' ),
	'limelight-collection' => __( 'Modern design with lounge-worthy seating and light.', 'dns-theme-v4' ),
	'hot-spot-collection'  => __( 'Essential relaxation at an easy-to-love price.', 'dns-theme-v4' ),
	'freeflow-collection'  => __( 'Plug-and-play spas that fit almost anywhere.', 'dns-theme-v4' ),
);
$dns_v4_value = dns_v4_cat( 'hot-tub-value' );
$dns_v4_tiers = $dns_v4_value ? dns_v4_sort_tiers( (array) get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $dns_v4_value->term_id, 'hide_empty' => true ) ) ) : array();
?>
<section class="section bg-surface" id="collections">
	<div class="container-x">
		<div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
			<?php dns_v4_section_heading( __( 'Shop by collection', 'dns-theme-v4' ), __( 'A hot tub for every backyard — and every budget.', 'dns-theme-v4' ), '', 'left' ); ?>
			<a href="<?php echo esc_url( get_term_link( $dns_v4_parent ) ); ?>" class="btn btn-outline reveal self-start lg:self-auto"><?php esc_html_e( 'View all models', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
		</div>

		<div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $dns_v4_cols as $dns_v4_i => $dns_v4_t ) : ?>
				<a href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>" class="reveal group relative flex flex-col overflow-hidden rounded-card bg-white p-6 shadow-soft ring-1 ring-ink/5 transition duration-300 hover:-translate-y-1 hover:shadow-lift" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms">
					<div class="relative -mx-2 aspect-[4/3]">
						<div class="absolute inset-[12%] rounded-full bg-gradient-to-br from-primary/15 to-primary/0 transition duration-500 group-hover:scale-110"></div>
						<?php echo dns_v4_img( dns_v4_term_image( $dns_v4_t ), 'dns-v4-card', array( 'class' => 'relative h-full w-full object-contain drop-shadow-xl transition duration-500 group-hover:scale-[1.04]', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<p class="mt-4 text-xs font-semibold uppercase tracking-[.18em] text-primary"><?php echo esc_html( sprintf( /* translators: %d count */ _n( '%d model', '%d models', $dns_v4_t->count, 'dns-theme-v4' ), $dns_v4_t->count ) ); ?></p>
					<h3 class="mt-1.5 font-display text-2xl leading-tight text-ink lg:text-[clamp(18px,1.75vw,24px)]"><?php echo esc_html( html_entity_decode( $dns_v4_t->name ) ); ?></h3>
					<p class="mt-2 flex-1 text-[15px] leading-relaxed text-ink/60"><?php echo esc_html( isset( $dns_v4_blurbs[ dns_v4_term_slug( $dns_v4_t ) ] ) ? $dns_v4_blurbs[ dns_v4_term_slug( $dns_v4_t ) ] : wp_strip_all_tags( term_description( $dns_v4_t ) ) ); ?></p>
					<span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-ink group-hover:text-primary"><?php esc_html_e( 'Explore', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4 transition group-hover:translate-x-1' ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>

		<?php if ( $dns_v4_tiers && ! is_wp_error( $dns_v4_tiers ) ) : ?>
			<div class="reveal mt-10 flex flex-col items-center gap-4 rounded-card bg-white/70 p-4 ring-1 ring-ink/5 sm:flex-row sm:justify-between sm:p-5">
				<p class="flex items-center gap-2 font-semibold text-ink"><?php dns_v4_the_icon( 'dollar', 'h-5 w-5 text-primary' ); ?><?php esc_html_e( 'Shop by price level', 'dns-theme-v4' ); ?></p>
				<div class="flex flex-wrap justify-center gap-2">
					<?php foreach ( $dns_v4_tiers as $dns_v4_t ) : ?>
						<a class="chip" href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>"><?php echo esc_html( $dns_v4_t->name ); ?> <span class="text-ink/40"><?php echo esc_html( $dns_v4_t->count ); ?></span></a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
