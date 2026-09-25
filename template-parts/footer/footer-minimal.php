<?php
/**
 * Footer layout: Minimal — one compact row.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="site-footer bg-ink text-white">
	<div class="container-x flex flex-col items-center gap-6 py-10 text-center lg:flex-row lg:justify-between lg:text-left">
		<?php lumina_logo( 'light' ); ?>
		<div class="flex flex-col items-center gap-2 text-sm text-white/70 sm:flex-row sm:gap-6">
			<?php if ( lumina_opt( 'address_line1' ) ) : ?>
				<a href="<?php echo esc_url( lumina_map_url() ); ?>" target="_blank" rel="noopener" class="hover:text-white"><?php echo esc_html( trim( lumina_opt( 'address_line1' ) . ', ' . lumina_opt( 'address_line2' ), ', ' ) ); ?></a>
			<?php endif; ?>
			<?php if ( lumina_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( lumina_tel() ); ?>" class="font-semibold text-white hover:text-accent" data-track="call"><?php echo esc_html( lumina_opt( 'phone' ) ); ?></a>
			<?php endif; ?>
		</div>
		<p class="text-sm text-white/50">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
	</div>
</footer>
