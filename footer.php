<?php
/**
 * Site footer + global overlays (quote drawer, cart drawer, exit offer,
 * mobile action bar).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
// Campaign mode (Page layout & extras): short footer, no exit offer or floating button.
$dns_v4_landing = dns_v4_is_campaign_page();
?>
</main>

<?php
if ( $dns_v4_landing ) {
	get_template_part( 'template-parts/footer/footer', 'minimal' );
} else {
	$dns_v4_footer = dns_v4_opt( 'footer_layout' );
	get_template_part( 'template-parts/footer/footer', in_array( $dns_v4_footer, array( 'mega', 'cta', 'minimal' ), true ) ? $dns_v4_footer : 'mega' );
}

get_template_part( 'template-parts/lead/quote-drawer' );
if ( class_exists( 'WooCommerce' ) && dns_v4_opt( 'mini_cart' ) ) {
	get_template_part( 'template-parts/product/cart-drawer' );
}
if ( dns_v4_opt( 'exit_popup' ) && '' !== dns_v4_form_for( 'popup' ) && ! $dns_v4_landing ) {
	get_template_part( 'template-parts/lead/exit-popup' );
}
get_template_part( 'template-parts/popup/popups' );
if ( dns_v4_opt( 'sticky_mobile_bar' ) ) {
	get_template_part( 'template-parts/lead/mobile-bar' );
}
if ( dns_v4_opt( 'floating_quote' ) && ! $dns_v4_landing ) :
	?>
	<button type="button" class="floating-quote" data-quote data-source="floating" aria-label="<?php echo esc_attr( dns_v4_opt( 'quote_label' ) ); ?>">
		<?php dns_v4_the_icon( 'sparkle', 'h-5 w-5' ); ?><span><?php echo esc_html( dns_v4_opt( 'quote_label' ) ); ?></span>
	</button>
<?php endif; ?>

<?php get_template_part( 'template-parts/product/wishlist-confirm' ); ?>

<div class="toast" data-toast role="status" aria-live="polite" hidden></div>

<?php get_template_part( 'template-parts/footer/schema' ); ?>
<?php wp_footer(); ?>
</body>
</html>
