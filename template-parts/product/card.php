<?php
/**
 * Product card. Style (elevated / minimal / outline) comes from the
 * `cards-*` body class. Quote products get "Request {product} pricing" (it
 * wraps onto two lines in narrow cards; the whole card links to the
 * product, so there's no separate Details button), priced products get a
 * Store API add-to-cart button that also works without JS.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_p = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $dns_v4_p instanceof WC_Product ) {
	global $product;
	$dns_v4_p = $product;
}
if ( ! $dns_v4_p instanceof WC_Product ) {
	return;
}
$dns_v4_id    = $dns_v4_p->get_id();
$dns_v4_mode  = dns_v4_product_buy_mode( $dns_v4_p, isset( $args['context'] ) ? (string) $args['context'] : '' );
$dns_v4_quote = 'quote' === $dns_v4_mode;
$dns_v4_meta  = dns_v4_tub_meta( $dns_v4_id );
$dns_v4_badge = get_post_meta( $dns_v4_id, '_dns_v4_badge', true );
if ( ! $dns_v4_badge && $dns_v4_p->is_on_sale() ) {
	$dns_v4_badge = __( 'Sale', 'dns-theme-v4' );
}
if ( ! $dns_v4_badge && dns_v4_has_term( 'floor-models', $dns_v4_id ) ) {
	$dns_v4_badge = __( 'Floor model', 'dns-theme-v4' );
}
$dns_v4_img_id = $dns_v4_p->get_image_id();
$dns_v4_cats   = wc_get_product_category_list( $dns_v4_id );
$dns_v4_sub    = $dns_v4_meta['collection'] ? $dns_v4_meta['collection'] : wp_strip_all_tags( strtok( (string) $dns_v4_cats, ',' ) );
?>
<article class="product-card group relative flex h-full flex-col" data-product-id="<?php echo esc_attr( $dns_v4_id ); ?>">
	<div class="product-card__media relative overflow-hidden">
		<a href="<?php echo esc_url( $dns_v4_p->get_permalink() ); ?>" class="block aspect-square" tabindex="-1" aria-hidden="true">
			<?php
			if ( $dns_v4_img_id ) {
				echo wp_get_attachment_image( $dns_v4_img_id, 'woocommerce_thumbnail', false, array( 'class' => 'h-full w-full object-contain p-5 transition duration-500 group-hover:scale-[1.06]', 'loading' => 'lazy', 'alt' => $dns_v4_p->get_name() ) );
			} else {
				echo wc_placeholder_img( 'woocommerce_thumbnail', array( 'class' => 'h-full w-full object-cover' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</a>
		<?php if ( $dns_v4_badge ) : ?>
			<span class="badge badge-accent absolute left-3 top-3"><?php echo esc_html( $dns_v4_badge ); ?></span>
		<?php elseif ( $dns_v4_meta['tier'] ) : ?>
			<span class="badge absolute left-3 top-3"><?php echo esc_html( $dns_v4_meta['tier'] ); ?></span>
		<?php endif; ?>
		<button type="button" class="save-btn absolute right-3 top-3" data-save="<?php echo esc_attr( $dns_v4_id ); ?>" aria-pressed="false" aria-label="<?php echo esc_attr( sprintf( /* translators: %s product */ __( 'Save %s', 'dns-theme-v4' ), $dns_v4_p->get_name() ) ); ?>"><?php dns_v4_the_icon( 'heart', 'h-[18px] w-[18px]' ); ?></button>
	</div>

	<div class="product-card__body flex flex-1 flex-col">
		<?php // The label row and the title always take the same room (a label line, two title lines), so prices and buttons line up across a row of cards. ?>
		<p class="min-h-[1rem] truncate text-[11px] font-semibold uppercase leading-4 tracking-[.16em] text-ink/45"<?php echo $dns_v4_sub ? ' title="' . esc_attr( $dns_v4_sub ) . '"' : ' aria-hidden="true"'; ?>><?php echo $dns_v4_sub ? esc_html( $dns_v4_sub ) : '&nbsp;'; ?></p>
		<h3 class="mt-1 line-clamp-2 h-[2.75em] font-display text-[15px] leading-snug text-ink sm:text-xl">
			<a href="<?php echo esc_url( $dns_v4_p->get_permalink() ); ?>" class="after:absolute after:inset-0 after:content-[''] focus:outline-none"><?php echo esc_html( $dns_v4_p->get_name() ); ?></a>
		</h3>
		<?php // Quote products show no price line: the "Request {product} pricing" button says it. The div stays as the spacer that lines buttons up. ?>
		<div class="<?php echo $dns_v4_quote ? '' : 'mt-2 '; ?>flex-1 text-[15px] text-ink">
			<?php if ( ! $dns_v4_quote ) : ?>
				<?php dns_v4_price_block( $dns_v4_p ); ?>
			<?php endif; ?>
		</div>
		<div class="relative z-10 mt-3 flex items-stretch gap-2">
			<?php if ( $dns_v4_quote ) : ?>
				<?php /* translators: %s: product name, e.g. Grandee */ echo dns_v4_quote_button( sprintf( __( 'Request %s pricing', 'dns-theme-v4' ), $dns_v4_p->get_name() ), 'btn btn-accent btn-sm h-auto min-w-0 flex-1 whitespace-normal px-3 py-2 text-center leading-tight', array( 'product' => $dns_v4_p->get_name(), 'image' => $dns_v4_img_id ? wp_get_attachment_image_url( $dns_v4_img_id, 'thumbnail' ) : '', 'interest' => 'Hot Tubs', 'source' => 'product-card' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>			<?php elseif ( 'reserve' === $dns_v4_mode ) : ?>
				<?php echo dns_v4_quote_button( __( 'Reserve for pickup', 'dns-theme-v4' ), 'btn btn-primary btn-sm h-auto min-w-0 flex-1 whitespace-normal px-3 py-2 text-center leading-tight', array( 'product' => $dns_v4_p->get_name(), 'image' => $dns_v4_img_id ? wp_get_attachment_image_url( $dns_v4_img_id, 'thumbnail' ) : '', 'interest' => 'Reserve for pickup', 'source' => 'reserve-card', 'title' => __( 'Reserve for pickup', 'dns-theme-v4' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php elseif ( $dns_v4_p->is_purchasable() && $dns_v4_p->is_in_stock() && $dns_v4_p->is_type( 'simple' ) ) : ?>
				<a href="<?php echo esc_url( $dns_v4_p->add_to_cart_url() ); ?>" class="btn btn-primary btn-sm min-w-0 flex-1 px-3" data-add-to-cart="<?php echo esc_attr( $dns_v4_id ); ?>" rel="nofollow"><?php dns_v4_the_icon( 'plus', 'h-4 w-4', 2.25 ); ?><span><?php esc_html_e( 'Add to cart', 'dns-theme-v4' ); ?></span></a>
			<?php else : ?>
				<a href="<?php echo esc_url( $dns_v4_p->get_permalink() ); ?>" class="btn btn-outline btn-sm flex-1"><?php echo esc_html( $dns_v4_p->is_in_stock() ? __( 'View options', 'dns-theme-v4' ) : __( 'Out of stock', 'dns-theme-v4' ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</article>
