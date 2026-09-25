<?php
/**
 * Sticky mobile action bar: Call · Get price · Visit.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
?>
<nav class="mobile-bar lg:hidden" aria-label="<?php esc_attr_e( 'Quick actions', 'lumina' ); ?>" data-mobile-bar>
	<?php if ( lumina_opt( 'phone' ) ) : ?>
		<a href="<?php echo esc_url( lumina_tel() ); ?>" class="mobile-bar__item" data-track="call"><?php lumina_the_icon( 'phone' ); ?><span><?php esc_html_e( 'Call', 'lumina' ); ?></span></a>
	<?php endif; ?>
	<button type="button" class="mobile-bar__cta" data-quote data-source="mobile-bar"><?php lumina_the_icon( 'sparkle' ); ?><span><?php echo esc_html( lumina_opt( 'quote_label' ) ); ?></span></button>
	<a href="<?php echo esc_url( lumina_map_url() ); ?>" target="_blank" rel="noopener" class="mobile-bar__item"><?php lumina_the_icon( 'pin' ); ?><span><?php esc_html_e( 'Visit', 'lumina' ); ?></span></a>
</nav>
