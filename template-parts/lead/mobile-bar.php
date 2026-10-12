<?php
/**
 * Sticky mobile action bar: Call · Get price · Visit.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<nav class="mobile-bar lg:hidden" aria-label="<?php esc_attr_e( 'Quick actions', 'dns-theme-v4' ); ?>" data-mobile-bar>
	<?php if ( dns_v4_opt( 'phone' ) ) : ?>
		<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="mobile-bar__item" data-track="call"><?php dns_v4_the_icon( 'phone' ); ?><span><?php esc_html_e( 'Call', 'dns-theme-v4' ); ?></span></a>
	<?php endif; ?>
	<button type="button" class="mobile-bar__cta" data-quote data-source="mobile-bar"><?php dns_v4_the_icon( 'sparkle' ); ?><span><?php echo esc_html( dns_v4_opt( 'quote_label' ) ); ?></span></button>
	<a href="<?php echo esc_url( dns_v4_map_url() ); ?>" target="_blank" rel="noopener" class="mobile-bar__item"><?php dns_v4_the_icon( 'pin' ); ?><span><?php esc_html_e( 'Visit', 'dns-theme-v4' ); ?></span></a>
</nav>
