<?php
/**
 * Light / dark mode switch (sun & moon). The visitor's choice is kept in
 * their browser and applied before first paint (see inc/assets.php).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
if ( ! dns_v4_opt( 'mode_toggle' ) ) {
	return;
}
$dns_v4_class = isset( $args['class'] ) ? $args['class'] : 'icon-btn';
$dns_v4_label = ! empty( $args['label'] );
?>
<button type="button" class="mode-toggle <?php echo esc_attr( $dns_v4_class ); ?>" data-mode-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Switch to dark mode', 'dns-theme-v4' ); ?>">
	<?php dns_v4_the_icon( 'moon', 'icon-moon h-5 w-5' ); ?>
	<?php dns_v4_the_icon( 'sun', 'icon-sun h-5 w-5' ); ?>
	<?php if ( $dns_v4_label ) : ?>
		<span data-mode-label><?php esc_html_e( 'Dark mode', 'dns-theme-v4' ); ?></span>
	<?php endif; ?>
</button>
