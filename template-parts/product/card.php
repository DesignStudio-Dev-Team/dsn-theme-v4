<?php
/**
 * Product card. Style (elevated / minimal / outline) comes from the
 * `cards-*` body class. Quote products get "Get price", priced products get
 * a Store API add-to-cart button that also works without JS.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

$lumina_p = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $lumina_p instanceof WC_Product ) {
	global $product;
	$lumina_p = $product;
}
if ( ! $lumina_p instanceof WC_Product ) {
	return;
}
$lumina_id    = $lumina_p->get_id();
$lumina_quote = lumina_is_quote_product( $lumina_p );
$lumina_meta  = lumina_tub_meta( $lumina_id );
$lumina_badge = get_post_meta( $lumina_id, '_lumina_badge', true );
if ( ! $lumina_badge && $lumina_p->is_on_sale() ) {
	$lumina_badge = __( 'Sale', 'lumina' );
}
if ( ! $lumina_badge && lumina_has_term( 'floor-models', $lumina_id ) ) {
	$lumina_badge = __( 'Floor model', 'lumina' );
}
$lumina_img_id = $lumina_p->get_image_id();
$lumina_cats   = wc_get_product_category_list( $lumina_id );
$lumina_sub    = $lumina_meta['collection'] ? $lumina_meta['collection'] : wp_strip_all_tags( strtok( (string) $lumina_cats, ',' ) );
?>
<article class="product-card group relative flex h-full flex-col" data-product-id="<?php echo esc_attr( $lumina_id ); ?>">
	<div class="product-card__media relative overflow-hidden">
		<a href="<?php echo esc_url( $lumina_p->get_permalink() ); ?>" class="block aspect-square" tabindex="-1" aria-hidden="true">
			<?php
			if ( $lumina_img_id ) {
				echo wp_get_attachment_image( $lumina_img_id, 'woocommerce_thumbnail', false, array( 'class' => 'h-full w-full object-contain p-5 transition duration-500 group-hover:scale-[1.06]', 'loading' => 'lazy', 'alt' => $lumina_p->get_name() ) );
			} else {
				echo wc_placeholder_img( 'woocommerce_thumbnail', array( 'class' => 'h-full w-full object-cover' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</a>
		<?php if ( $lumina_badge ) : ?>
			<span class="badge badge-accent absolute left-3 top-3"><?php echo esc_html( $lumina_badge ); ?></span>
		<?php elseif ( $lumina_meta['tier'] ) : ?>
			<span class="badge absolute left-3 top-3"><?php echo esc_html( $lumina_meta['tier'] ); ?></span>
		<?php endif; ?>
		<button type="button" class="save-btn absolute right-3 top-3" data-save="<?php echo esc_attr( $lumina_id ); ?>" aria-pressed="false" aria-label="<?php echo esc_attr( sprintf( /* translators: %s product */ __( 'Save %s', 'lumina' ), $lumina_p->get_name() ) ); ?>"><?php lumina_the_icon( 'heart', 'h-[18px] w-[18px]' ); ?></button>
	</div>

	<div class="product-card__body flex flex-1 flex-col">
		<?php if ( $lumina_sub ) : ?>
			<p class="text-[11px] font-semibold uppercase tracking-[.16em] text-ink/45"><?php echo esc_html( $lumina_sub ); ?></p>
		<?php endif; ?>
		<h3 class="mt-1 font-display text-xl leading-snug text-ink">
			<a href="<?php echo esc_url( $lumina_p->get_permalink() ); ?>" class="after:absolute after:inset-0 after:content-[''] focus:outline-none"><?php echo esc_html( $lumina_p->get_name() ); ?></a>
		</h3>
		<div class="mt-2 flex-1 text-[15px] text-ink">
			<?php lumina_price_block( $lumina_p ); ?>
		</div>
		<div class="relative z-10 mt-4 flex gap-2">
			<?php if ( $lumina_quote ) : ?>
				<?php echo lumina_quote_button( __( 'Get price', 'lumina' ), 'btn btn-accent btn-sm min-w-0 flex-1 px-3', array( 'product' => $lumina_p->get_name(), 'image' => $lumina_img_id ? wp_get_attachment_image_url( $lumina_img_id, 'thumbnail' ) : '', 'interest' => lumina_interest( 'Hot Tubs' ), 'source' => 'product-card' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<a href="<?php echo esc_url( $lumina_p->get_permalink() ); ?>" class="btn btn-outline btn-sm hidden sm:inline-flex"><?php esc_html_e( 'Details', 'lumina' ); ?></a>
			<?php elseif ( $lumina_p->is_purchasable() && $lumina_p->is_in_stock() && $lumina_p->is_type( 'simple' ) ) : ?>
				<a href="<?php echo esc_url( $lumina_p->add_to_cart_url() ); ?>" class="btn btn-primary btn-sm min-w-0 flex-1 px-3" data-add-to-cart="<?php echo esc_attr( $lumina_id ); ?>" rel="nofollow"><?php lumina_the_icon( 'plus', 'h-4 w-4', 2.25 ); ?><span><?php esc_html_e( 'Add to cart', 'lumina' ); ?></span></a>
			<?php else : ?>
				<a href="<?php echo esc_url( $lumina_p->get_permalink() ); ?>" class="btn btn-outline btn-sm flex-1"><?php echo esc_html( $lumina_p->is_in_stock() ? __( 'View options', 'lumina' ) : __( 'Out of stock', 'lumina' ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</article>
