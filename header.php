<?php
/**
 * Site header.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
// Campaign mode (Page layout & extras): logo + phone header, no menu.
$dns_v4_landing = dns_v4_is_campaign_page();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="<?php echo esc_attr( dns_v4_palette()['ink'] ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white font-body text-ink antialiased' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'dns-theme-v4' ); ?></a>

<?php
if ( $dns_v4_landing ) {
	get_template_part( 'template-parts/header/header', 'landing' );
} else {
	// Notification bars: on, off and which ones show are all managed under
	// DesignStudio v4 Options → Notification Bars (inc/notifications/).
	get_template_part( 'template-parts/header/notification-bars' );
	$dns_v4_layout = dns_v4_opt( 'header_layout' );
	get_template_part( 'template-parts/header/header', in_array( $dns_v4_layout, array( 'classic', 'centered', 'overlay' ), true ) ? $dns_v4_layout : 'classic' );
	get_template_part( 'template-parts/header/mobile-drawer' );
	get_template_part( 'template-parts/header/search' );
}
?>
<main id="main" class="relative">
