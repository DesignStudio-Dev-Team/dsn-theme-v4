<?php
/**
 * Site header.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_landing = is_page_template( 'page-templates/landing.php' ) && ! is_front_page();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="<?php echo esc_attr( lumina_palette()['ink'] ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white font-body text-ink antialiased' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'lumina' ); ?></a>

<?php
if ( $lumina_landing ) {
	get_template_part( 'template-parts/header/header', 'landing' );
} else {
	if ( lumina_opt( 'announcements' ) ) {
		get_template_part( 'template-parts/header/announcement' );
	}
	$lumina_layout = lumina_opt( 'header_layout' );
	get_template_part( 'template-parts/header/header', in_array( $lumina_layout, array( 'classic', 'centered', 'overlay' ), true ) ? $lumina_layout : 'classic' );
	get_template_part( 'template-parts/header/mobile-drawer' );
	get_template_part( 'template-parts/header/search' );
}
?>
<main id="main" class="relative">
