<?php
/**
 * Promo code "ticket" with a Copy button (app.js copies it and confirms with
 * a toast). A promotion that hasn't started keeps its code hidden.
 *
 * Args: promo (dns_v4_promotion() data), dark (on a dark background), small (card size).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_p     = isset( $args['promo'] ) ? $args['promo'] : null;
$dns_v4_dark  = ! empty( $args['dark'] );
$dns_v4_small = ! empty( $args['small'] );
if ( ! $dns_v4_p || '' === $dns_v4_p['code'] ) {
	return;
}
$dns_v4_muted = $dns_v4_dark ? 'text-white/75' : 'text-ink/65';
?>
<div class="promo-code relative z-10 flex items-center gap-3 rounded-btn border-2 border-dashed <?php echo $dns_v4_dark ? 'border-white/35 bg-white/5' : 'border-ink/20 bg-white'; ?> <?php echo $dns_v4_small ? 'px-3 py-2' : 'mt-6 max-w-sm px-4 py-3'; ?>">
	<?php if ( 'upcoming' === $dns_v4_p['state'] ) : ?>
		<?php dns_v4_the_icon( 'gift', 'h-5 w-5 shrink-0 ' . $dns_v4_muted ); ?>
		<span class="text-sm <?php echo esc_attr( $dns_v4_muted ); ?>"><?php esc_html_e( 'Your code appears when the offer starts.', 'dns-theme-v4' ); ?></span>
	<?php else : ?>
		<span class="min-w-0 flex-1">
			<span class="block text-[10px] font-bold uppercase tracking-[.2em] <?php echo esc_attr( $dns_v4_muted ); ?>"><?php esc_html_e( 'Promo code', 'dns-theme-v4' ); ?></span>
			<span class="block truncate font-mono font-bold tracking-[.14em] <?php echo $dns_v4_small ? 'text-base' : 'text-xl'; ?>"><?php echo esc_html( $dns_v4_p['code'] ); ?></span>
		</span>
		<?php /* translators: %s: promo code */ ?>
		<button type="button" class="btn btn-sm btn-accent shrink-0" data-copy="<?php echo esc_attr( $dns_v4_p['code'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Copy code %s', 'dns-theme-v4' ), $dns_v4_p['code'] ) ); ?>">
			<?php dns_v4_the_icon( 'check', 'hidden h-4 w-4' ); ?><span data-copy-label><?php esc_html_e( 'Copy', 'dns-theme-v4' ); ?></span>
		</button>
	<?php endif; ?>
</div>
