<?php
/**
 * Slide-out cart, rendered client-side from the Store API.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="cart-drawer" class="drawer drawer--right" data-drawer="cart" hidden>
	<div class="drawer__backdrop" data-drawer-close></div>
	<div class="drawer__panel flex flex-col sm:max-w-[440px]" role="dialog" aria-modal="true" aria-labelledby="cart-title">
		<div class="flex items-center justify-between border-b border-ink/10 px-6 py-5">
			<h2 id="cart-title" class="font-display text-2xl text-ink"><?php esc_html_e( 'Your cart', 'dns-theme-v4' ); ?> <span class="text-ink/40" data-cart-drawer-count></span></h2>
			<button type="button" class="icon-btn" data-drawer-close aria-label="<?php esc_attr_e( 'Close cart', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-6 w-6' ); ?></button>
		</div>
		<div class="border-b border-ink/10 px-6 py-4" data-free-ship hidden>
			<p class="text-sm text-ink/70" data-free-ship-text></p>
			<div class="mt-2 h-1.5 overflow-hidden rounded-full bg-ink/10"><div class="h-full rounded-full bg-primary transition-all duration-500" style="width:0" data-free-ship-bar></div></div>
		</div>
		<div class="flex-1 overflow-y-auto px-6 py-4" data-cart-items>
			<div class="py-16 text-center text-ink/50"><?php esc_html_e( 'Loading…', 'dns-theme-v4' ); ?></div>
		</div>
		<div class="border-t border-ink/10 bg-surface/60 px-6 py-5" data-cart-footer hidden>
			<div class="flex items-baseline justify-between">
				<span class="text-ink/70"><?php esc_html_e( 'Subtotal', 'dns-theme-v4' ); ?></span>
				<strong class="font-display text-2xl text-ink" data-cart-subtotal></strong>
			</div>
			<p class="mt-1 text-xs text-ink/50"><?php esc_html_e( 'Taxes and shipping calculated at checkout.', 'dns-theme-v4' ); ?></p>
			<div class="mt-4 grid gap-2">
				<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn-accent btn-lg w-full"><?php esc_html_e( 'Secure checkout', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-5 w-5' ); ?></a>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn btn-outline w-full"><?php esc_html_e( 'View cart', 'dns-theme-v4' ); ?></a>
			</div>
		</div>
	</div>
</div>
