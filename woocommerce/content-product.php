<?php
/**
 * Loop item (used by WooCommerce shortcodes / related products).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
global $product;
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'list-none', $product ); ?>>
	<?php get_template_part( 'template-parts/product/card', null, array( 'product' => $product ) ); ?>
</li>
