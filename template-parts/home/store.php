<?php
/**
 * Home: water care & accessories (purchasable online).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
// Prefer the featured products chosen on the E-Store page.
$dns_v4_estore = dns_v4_page( 'e-store' );
$dns_v4_ids    = $dns_v4_estore ? dns_v4_tr_ids( array_map( 'absint', (array) get_post_meta( $dns_v4_estore->ID, '_dsn_shop_featured_products', true ) ), 'product' ) : array();
$dns_v4_prods  = $dns_v4_ids ? wc_get_products( array( 'include' => $dns_v4_ids, 'status' => 'publish', 'limit' => 8, 'orderby' => 'include' ) ) : array();
$dns_v4_prods  = array_values( array_filter( $dns_v4_prods, function ( $p ) {
	return '' !== (string) $p->get_price();
} ) );
if ( count( $dns_v4_prods ) < 4 ) {
	$dns_v4_prods = wc_get_products( array( 'status' => 'publish', 'limit' => 8, 'category' => dns_v4_term_slugs( array( 'spaguard', 'frog-water-care', 'hot-spring-spas-water-care' ) ), 'orderby' => 'popularity' ) );
}
if ( ! $dns_v4_prods ) {
	return;
}
$dns_v4_cats = array_filter( array( dns_v4_cat( 'spaguard' ), dns_v4_cat( 'frog-water-care' ), dns_v4_cat( 'bioguard' ), dns_v4_cat( 'hot-spring-spas-accessories' ) ) );
?>
<section class="section bg-surface">
	<div class="container-x">
		<div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
			<?php dns_v4_section_heading( __( 'Shop water care', 'dns-theme-v4' ), __( 'Crystal-clear water, delivered.', 'dns-theme-v4' ), __( 'The same chemicals and accessories our service team uses — order online for delivery or in-store pickup.', 'dns-theme-v4' ), 'left' ); ?>
			<div class="reveal flex flex-wrap gap-2">
				<?php foreach ( $dns_v4_cats as $dns_v4_t ) : ?>
					<a class="chip bg-white" href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>"><?php echo esc_html( html_entity_decode( $dns_v4_t->name ) ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<ul class="mt-12 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
			<?php foreach ( array_slice( $dns_v4_prods, 0, 8 ) as $dns_v4_i => $dns_v4_p ) : ?>
				<li class="reveal" style="--d:<?php echo (int) ( $dns_v4_i % 4 ) * 60; ?>ms"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $dns_v4_p, 'context' => 'store' ) ); ?></li>
			<?php endforeach; ?>
		</ul>
		<div class="reveal mt-10 flex flex-col items-center justify-between gap-4 rounded-card bg-ink p-6 text-white sm:flex-row sm:p-8">
			<div class="flex items-center gap-4">
				<span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-white/10 text-accent"><?php dns_v4_the_icon( 'droplet', 'h-6 w-6' ); ?></span>
				<div>
					<p class="font-display text-xl"><?php esc_html_e( 'Free in-store water testing', 'dns-theme-v4' ); ?></p>
					<p class="text-sm text-white/65"><?php esc_html_e( 'Bring a sample — we’ll tell you exactly what your water needs.', 'dns-theme-v4' ); ?></p>
				</div>
			</div>
			<a href="<?php echo esc_url( $dns_v4_estore ? get_permalink( $dns_v4_estore ) : wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-accent shrink-0"><?php esc_html_e( 'Shop all water care', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
		</div>
	</div>
</section>
