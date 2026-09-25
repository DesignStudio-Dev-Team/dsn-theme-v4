<?php
/**
 * Footer bottom bar.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_privacy = get_privacy_policy_url();
?>
<div class="mt-14 flex flex-col gap-4 border-t border-white/10 pt-8 text-sm text-white/50 sm:flex-row sm:items-center sm:justify-between">
	<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'lumina' ); ?></p>
	<ul class="flex flex-wrap gap-x-6 gap-y-2">
		<?php if ( $lumina_privacy ) : ?>
			<li><a class="hover:text-white" href="<?php echo esc_url( $lumina_privacy ); ?>"><?php esc_html_e( 'Privacy', 'lumina' ); ?></a></li>
		<?php endif; ?>
		<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
			<li><a class="hover:text-white" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop', 'lumina' ); ?></a></li>
		<?php endif; ?>
		<li><a class="hover:text-white" href="#main" data-scroll-top><?php esc_html_e( 'Back to top', 'lumina' ); ?> ↑</a></li>
	</ul>
</div>
