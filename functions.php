<?php
/**
 * DesignStudio v4 — theme bootstrap.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

define( 'LUMINA_VERSION', '1.0.0' );
define( 'LUMINA_DIR', get_template_directory() );
define( 'LUMINA_URI', get_template_directory_uri() );

require LUMINA_DIR . '/inc/i18n.php';
require LUMINA_DIR . '/inc/options.php';
require LUMINA_DIR . '/inc/helpers.php';
require LUMINA_DIR . '/inc/icons.php';
require LUMINA_DIR . '/inc/setup.php';
require LUMINA_DIR . '/inc/assets.php';
require LUMINA_DIR . '/inc/navigation.php';
require LUMINA_DIR . '/inc/leads.php';
require LUMINA_DIR . '/inc/rest.php';
require LUMINA_DIR . '/inc/meta-boxes.php';

if ( class_exists( 'WooCommerce' ) ) {
	require LUMINA_DIR . '/inc/woocommerce.php';
}

if ( is_admin() ) {
	require LUMINA_DIR . '/inc/admin/options-page.php';
}
