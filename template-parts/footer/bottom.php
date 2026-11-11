<?php
/**
 * Footer bottom bar. A menu in the "Footer — Legal links" location replaces
 * the default Privacy / Shop links.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_privacy = get_privacy_policy_url();
?>
<div class="mt-14 flex flex-col gap-4 border-t border-white/10 pt-8 text-sm text-white/50 sm:flex-row sm:items-center sm:justify-between">
	<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'dns-theme-v4' ); ?></p>
	<ul class="flex flex-wrap gap-x-6 gap-y-2">
		<?php if ( has_nav_menu( 'footer-legal' ) ) : ?>
			<?php dns_v4_menu_links( 'footer-legal', 'text-action hover:underline' ); ?>
		<?php else : ?>
			<?php if ( $dns_v4_privacy ) : ?>
				<li><a class="text-action hover:underline" href="<?php echo esc_url( $dns_v4_privacy ); ?>"><?php esc_html_e( 'Privacy', 'dns-theme-v4' ); ?></a></li>
			<?php endif; ?>
			<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
				<li><a class="text-action hover:underline" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop', 'dns-theme-v4' ); ?></a></li>
			<?php endif; ?>
		<?php endif; ?>
		<li><a class="text-action hover:underline" href="#main" data-scroll-top><?php esc_html_e( 'Back to top', 'dns-theme-v4' ); ?> ↑</a></li>
	</ul>
</div>
