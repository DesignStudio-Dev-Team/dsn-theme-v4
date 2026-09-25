<?php
/**
 * Light / dark mode switch (sun & moon). The visitor's choice is kept in
 * their browser and applied before first paint (see inc/assets.php).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
if ( ! lumina_opt( 'mode_toggle' ) ) {
	return;
}
$lumina_class = isset( $args['class'] ) ? $args['class'] : 'icon-btn';
$lumina_label = ! empty( $args['label'] );
?>
<button type="button" class="mode-toggle <?php echo esc_attr( $lumina_class ); ?>" data-mode-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Switch to dark mode', 'lumina' ); ?>">
	<?php lumina_the_icon( 'moon', 'icon-moon h-5 w-5' ); ?>
	<?php lumina_the_icon( 'sun', 'icon-sun h-5 w-5' ); ?>
	<?php if ( $lumina_label ) : ?>
		<span data-mode-label><?php esc_html_e( 'Dark mode', 'lumina' ); ?></span>
	<?php endif; ?>
</button>
