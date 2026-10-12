<?php
/**
 * Home: water care & accessories (purchasable online).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
// Prefer the featured products chosen on the E-Store page.
$lumina_estore = lumina_page( 'e-store' );
$lumina_ids    = $lumina_estore ? lumina_tr_ids( array_map( 'absint', (array) get_post_meta( $lumina_estore->ID, '_dsn_shop_featured_products', true ) ), 'product' ) : array();
$lumina_prods  = $lumina_ids ? wc_get_products( array( 'include' => $lumina_ids, 'status' => 'publish', 'limit' => 8, 'orderby' => 'include' ) ) : array();
$lumina_prods  = array_values( array_filter( $lumina_prods, function ( $p ) {
	return '' !== (string) $p->get_price();
} ) );
if ( count( $lumina_prods ) < 4 ) {
	$lumina_prods = wc_get_products( array( 'status' => 'publish', 'limit' => 8, 'category' => lumina_term_slugs( array( 'spaguard', 'frog-water-care', 'hot-spring-spas-water-care' ) ), 'orderby' => 'popularity' ) );
}
if ( ! $lumina_prods ) {
	return;
}
$lumina_cats = array_filter( array( lumina_cat( 'spaguard' ), lumina_cat( 'frog-water-care' ), lumina_cat( 'bioguard' ), lumina_cat( 'hot-spring-spas-accessories' ) ) );
?>
<section class="section bg-surface">
	<div class="container-x">
		<div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
			<?php lumina_section_heading( __( 'Shop water care', 'lumina' ), __( 'Crystal-clear water, delivered.', 'lumina' ), __( 'The same chemicals and accessories our service team uses — order online for delivery or in-store pickup.', 'lumina' ), 'left' ); ?>
			<div class="reveal flex flex-wrap gap-2">
				<?php foreach ( $lumina_cats as $lumina_t ) : ?>
					<a class="chip bg-white" href="<?php echo esc_url( get_term_link( $lumina_t ) ); ?>"><?php echo esc_html( html_entity_decode( $lumina_t->name ) ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<ul class="mt-12 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
			<?php foreach ( array_slice( $lumina_prods, 0, 8 ) as $lumina_i => $lumina_p ) : ?>
				<li class="reveal" style="--d:<?php echo (int) ( $lumina_i % 4 ) * 60; ?>ms"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $lumina_p ) ); ?></li>
			<?php endforeach; ?>
		</ul>
		<div class="reveal mt-10 flex flex-col items-center justify-between gap-4 rounded-card bg-ink p-6 text-white sm:flex-row sm:p-8">
			<div class="flex items-center gap-4">
				<span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-white/10 text-accent"><?php lumina_the_icon( 'droplet', 'h-6 w-6' ); ?></span>
				<div>
					<p class="font-display text-xl"><?php esc_html_e( 'Free in-store water testing', 'lumina' ); ?></p>
					<p class="text-sm text-white/65"><?php esc_html_e( 'Bring a sample — we’ll tell you exactly what your water needs.', 'lumina' ); ?></p>
				</div>
			</div>
			<a href="<?php echo esc_url( $lumina_estore ? get_permalink( $lumina_estore ) : wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-accent shrink-0"><?php esc_html_e( 'Shop all water care', 'lumina' ); ?><?php lumina_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
		</div>
	</div>
</section>
