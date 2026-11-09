<?php
/**
 * Header action icons + primary CTA.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_cta = isset( $args['cta'] ) ? $args['cta'] : true;
?>
<div class="flex shrink-0 items-center gap-1 sm:gap-2 lg:max-xl:gap-0.5">
	<?php get_template_part( 'template-parts/header/mode-toggle', null, array( 'class' => 'icon-btn hidden sm:grid' ) ); ?>
	<?php get_template_part( 'template-parts/header/language-switcher', null, array( 'style' => 'dropdown', 'class' => 'hidden sm:block' ) ); ?>
	<button type="button" class="icon-btn" data-search-open aria-label="<?php esc_attr_e( 'Search', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'search' ); ?></button>
	<a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" class="icon-btn relative hidden sm:grid" aria-label="<?php esc_attr_e( 'Saved items', 'dns-theme-v4' ); ?>">
		<?php dns_v4_the_icon( 'heart' ); ?>
		<span class="cart-count hidden" data-saved-count>0</span>
	</a>
	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="icon-btn relative" data-cart-open aria-label="<?php esc_attr_e( 'Cart', 'dns-theme-v4' ); ?>">
			<?php dns_v4_the_icon( 'cart' ); ?>
			<span data-cart-count class="cart-count<?php echo dns_v4_cart_count() ? '' : ' hidden'; ?>"><?php echo esc_html( dns_v4_cart_count() ); ?></span>
		</a>
	<?php endif; ?>
	<?php if ( dns_v4_opt( 'phone' ) && ! dns_v4_opt( 'sticky_mobile_bar' ) ) : ?>
		<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="icon-btn lg:hidden" aria-label="<?php esc_attr_e( 'Call us', 'dns-theme-v4' ); ?>" data-track="call"><?php dns_v4_the_icon( 'phone' ); ?></a>
	<?php endif; ?>
	<?php if ( $dns_v4_cta ) : ?>
		<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent btn-sm ml-2 hidden md:inline-flex lg:max-xl:ml-1', array( 'source' => 'header' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
	<button type="button" class="icon-btn lg:hidden" data-drawer-open="menu" aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'menu', 'h-6 w-6' ); ?></button>
</div>
