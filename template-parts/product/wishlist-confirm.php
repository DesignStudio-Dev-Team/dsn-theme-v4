<?php
/**
 * Confirmation shown before a product is removed from the saved items
 * (wishlist). Opened by the "Saved items" module in assets/js/app.js.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<dialog class="m-auto w-[min(92vw,26rem)] rounded-card bg-white p-0 text-ink shadow-2xl backdrop:bg-ink/60 backdrop:backdrop-blur-sm" data-wishlist-confirm aria-labelledby="wishlist-confirm-title" aria-describedby="wishlist-confirm-text">
	<form method="dialog" class="p-6 text-center sm:p-8">
		<span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-accent/10 text-accent"><?php dns_v4_the_icon( 'heart', 'h-6 w-6' ); ?></span>
		<h2 id="wishlist-confirm-title" class="mt-4 font-display text-2xl leading-tight text-ink"><?php esc_html_e( 'Remove from saved items?', 'dns-theme-v4' ); ?></h2>
		<?php /* translators: %s: product name. */ ?>
		<p id="wishlist-confirm-text" class="mt-2 text-[15px] leading-relaxed text-ink/65" data-wishlist-confirm-text data-template="<?php echo esc_attr( __( '“%s” will be removed from your saved items.', 'dns-theme-v4' ) ); ?>" data-fallback="<?php esc_attr_e( 'This product will be removed from your saved items.', 'dns-theme-v4' ); ?>"><?php esc_html_e( 'This product will be removed from your saved items.', 'dns-theme-v4' ); ?></p>
		<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-center">
			<button type="submit" value="cancel" class="btn btn-outline sm:min-w-[9rem]" data-wishlist-confirm-cancel autofocus><?php esc_html_e( 'Keep it', 'dns-theme-v4' ); ?></button>
			<button type="submit" value="remove" class="btn btn-primary sm:min-w-[9rem]" data-wishlist-confirm-ok><?php esc_html_e( 'Yes, remove', 'dns-theme-v4' ); ?></button>
		</div>
	</form>
</dialog>
