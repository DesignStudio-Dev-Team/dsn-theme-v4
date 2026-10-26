<?php
/**
 * Category pages: the same editorial hub as the Blog Landing page, scoped to
 * the category (template-parts/blog/hub.php, data in inc/blog-hub.php).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/blog/hub' );
get_footer();
