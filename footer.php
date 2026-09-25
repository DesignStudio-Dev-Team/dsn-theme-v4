<?php
/**
 * Site footer + global overlays (quote drawer, cart drawer, exit offer,
 * mobile action bar).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_landing = is_page_template( 'page-templates/landing.php' ) && ! is_front_page();
?>
</main>

<?php
if ( $lumina_landing ) {
	get_template_part( 'template-parts/footer/footer', 'minimal' );
} else {
	$lumina_footer = lumina_opt( 'footer_layout' );
	get_template_part( 'template-parts/footer/footer', in_array( $lumina_footer, array( 'mega', 'cta', 'minimal' ), true ) ? $lumina_footer : 'mega' );
}

get_template_part( 'template-parts/lead/quote-drawer' );
if ( class_exists( 'WooCommerce' ) && lumina_opt( 'mini_cart' ) ) {
	get_template_part( 'template-parts/product/cart-drawer' );
}
if ( lumina_opt( 'exit_popup' ) && ! $lumina_landing ) {
	get_template_part( 'template-parts/lead/exit-popup' );
}
if ( lumina_opt( 'sticky_mobile_bar' ) ) {
	get_template_part( 'template-parts/lead/mobile-bar' );
}
if ( lumina_opt( 'floating_quote' ) && ! $lumina_landing ) :
	?>
	<button type="button" class="floating-quote" data-quote data-source="floating" aria-label="<?php echo esc_attr( lumina_opt( 'quote_label' ) ); ?>">
		<?php lumina_the_icon( 'sparkle', 'h-5 w-5' ); ?><span><?php echo esc_html( lumina_opt( 'quote_label' ) ); ?></span>
	</button>
<?php endif; ?>

<div class="toast" data-toast role="status" aria-live="polite" hidden></div>

<?php get_template_part( 'template-parts/footer/schema' ); ?>
<?php wp_footer(); ?>
</body>
</html>
