<?php
/**
 * Videos on one topic (/{slug}/topic/{topic}/).
 * Markup: template-parts/video/archive.php.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/video/archive' );
get_footer();
