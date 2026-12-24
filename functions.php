<?php
/**
 * DesignStudio v4 — theme bootstrap.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_VERSION', '4.1.1' );
define( 'DNS_V4_DIR', get_template_directory() );
define( 'DNS_V4_URI', get_template_directory_uri() );

require DNS_V4_DIR . '/inc/i18n.php';
require DNS_V4_DIR . '/inc/options.php';
require DNS_V4_DIR . '/inc/helpers.php';
require DNS_V4_DIR . '/inc/banner.php';
require DNS_V4_DIR . '/inc/security.php';
require DNS_V4_DIR . '/inc/typography.php';
require DNS_V4_DIR . '/inc/accessibility.php';
require DNS_V4_DIR . '/inc/admin-bar.php';
require DNS_V4_DIR . '/inc/icons.php';
require DNS_V4_DIR . '/inc/notifications/notifications.php';
require DNS_V4_DIR . '/inc/setup.php';
require DNS_V4_DIR . '/inc/updater.php';
require DNS_V4_DIR . '/inc/classic-editor.php';
require DNS_V4_DIR . '/inc/assets.php';
require DNS_V4_DIR . '/inc/menu-items.php';
require DNS_V4_DIR . '/inc/navigation.php';
require DNS_V4_DIR . '/inc/forms.php';
require DNS_V4_DIR . '/inc/rest.php';
require DNS_V4_DIR . '/inc/financing.php';
require DNS_V4_DIR . '/inc/gravity-forms.php';
require DNS_V4_DIR . '/inc/gravity-forms-captcha.php';
require DNS_V4_DIR . '/inc/meta-boxes.php';
require DNS_V4_DIR . '/inc/page-layouts.php';
require DNS_V4_DIR . '/inc/authors.php';
require DNS_V4_DIR . '/inc/permalinks.php';
require DNS_V4_DIR . '/inc/faq.php';
require DNS_V4_DIR . '/inc/faq-feedback.php';
require DNS_V4_DIR . '/inc/faq-review.php';
require DNS_V4_DIR . '/inc/portfolio.php';
require DNS_V4_DIR . '/inc/video-library.php';
require DNS_V4_DIR . '/inc/locations.php';
require DNS_V4_DIR . '/inc/careers.php';
require DNS_V4_DIR . '/inc/promotions.php';
require DNS_V4_DIR . '/inc/popups.php';
require DNS_V4_DIR . '/inc/blog-hub.php';
require DNS_V4_DIR . '/inc/post-toc.php';
require DNS_V4_DIR . '/inc/about.php';

if ( class_exists( 'WooCommerce' ) ) {
	require DNS_V4_DIR . '/inc/woocommerce.php';
	require DNS_V4_DIR . '/inc/shop-landing.php';
}

if ( is_admin() ) {
	require DNS_V4_DIR . '/inc/admin/options-page.php';
	require DNS_V4_DIR . '/inc/admin/home-meta.php';
	require DNS_V4_DIR . '/inc/admin/landing-settings.php';
}
