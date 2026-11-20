<?php
/**
 * Price range: one track with two handles (lowest and highest price), the chosen range
 * written above it. Used by the Store landing page catalog and the shop / category filter bar.
 * assets/js/shop.js keeps the labels and the coloured part of the track in step.
 *
 * @param int    $args['ceil']     Highest price on the slider (the dearest product, rounded up).
 * @param int    $args['lo']       Chosen lowest price.
 * @param int    $args['hi']       Chosen highest price.
 * @param string $args['min_name'] Input name of the lowest price.
 * @param string $args['max_name'] Input name of the highest price.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_ceil = isset( $args['ceil'] ) ? (int) $args['ceil'] : 0;
if ( $dns_v4_ceil < 1 ) {
	return;
}
$dns_v4_lo   = isset( $args['lo'] ) ? max( 0, min( (int) $args['lo'], $dns_v4_ceil ) ) : 0;
$dns_v4_hi   = isset( $args['hi'] ) ? max( $dns_v4_lo, min( (int) $args['hi'], $dns_v4_ceil ) ) : $dns_v4_ceil;
$dns_v4_step = $dns_v4_ceil > 2000 ? 50 : ( $dns_v4_ceil > 200 ? 5 : 1 );
$dns_v4_minn = isset( $args['min_name'] ) ? $args['min_name'] : 'shop_min';
$dns_v4_maxn = isset( $args['max_name'] ) ? $args['max_name'] : 'shop_max';
$dns_v4_fmt  = function ( $n ) {
	return esc_html( wp_strip_all_tags( wc_price( $n, array( 'decimals' => 0 ) ) ) );
};
?>
<div class="shop-price" data-shop-price data-ceil="<?php echo (int) $dns_v4_ceil; ?>" style="--lo:<?php echo esc_attr( round( $dns_v4_lo / $dns_v4_ceil * 100, 2 ) ); ?>%;--hi:<?php echo esc_attr( round( $dns_v4_hi / $dns_v4_ceil * 100, 2 ) ); ?>%">
	<p class="shop-price__values" aria-live="polite">
		<output data-price-lo><?php echo $dns_v4_fmt( $dns_v4_lo ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></output>
		<span aria-hidden="true">–</span>
		<output data-price-hi><?php echo $dns_v4_fmt( $dns_v4_hi ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></output>
	</p>
	<div class="shop-price__track">
		<span class="shop-price__fill" aria-hidden="true"></span>
		<input type="range" name="<?php echo esc_attr( $dns_v4_minn ); ?>" min="0" max="<?php echo (int) $dns_v4_ceil; ?>" step="<?php echo (int) $dns_v4_step; ?>" value="<?php echo (int) $dns_v4_lo; ?>" aria-label="<?php esc_attr_e( 'Lowest price', 'dns-theme-v4' ); ?>" data-price-min>
		<input type="range" name="<?php echo esc_attr( $dns_v4_maxn ); ?>" min="0" max="<?php echo (int) $dns_v4_ceil; ?>" step="<?php echo (int) $dns_v4_step; ?>" value="<?php echo (int) $dns_v4_hi; ?>" aria-label="<?php esc_attr_e( 'Highest price', 'dns-theme-v4' ); ?>" data-price-max>
	</div>
	<p class="shop-price__hint"><?php esc_html_e( 'Drag the two round handles to set the lowest and highest price.', 'dns-theme-v4' ); ?></p>
</div>
