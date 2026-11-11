<?php
/**
 * Footer layout: Minimal — one compact row.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="site-footer bg-ink text-white">
	<div class="container-x flex flex-col items-center gap-6 py-10 text-center lg:flex-row lg:justify-between lg:text-left">
		<?php dns_v4_logo( 'light' ); ?>
		<div class="flex flex-col items-center gap-2 text-sm text-white/70 sm:flex-row sm:gap-6">
			<?php if ( dns_v4_opt( 'address_line1' ) ) : ?>
				<a href="<?php echo esc_url( dns_v4_map_url() ); ?>" target="_blank" rel="noopener" class="text-action hover:underline"><?php echo esc_html( trim( dns_v4_opt( 'address_line1' ) . ', ' . dns_v4_opt( 'address_line2' ), ', ' ) ); ?></a>
			<?php endif; ?>
			<?php if ( dns_v4_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="font-semibold text-action hover:underline" data-track="call"><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
			<?php endif; ?>
		</div>
		<p class="text-sm text-white/50">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
	</div>
</footer>
