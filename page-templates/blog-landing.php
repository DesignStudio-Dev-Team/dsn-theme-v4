<?php
/**
 * Template Name: Blog Landing
 *
 * Editorial blog hub (hero with instant search, newest-articles playlist,
 * category / sort / view toolbar, saved articles, pagination). The markup is
 * shared with the category pages: template-parts/blog/hub.php. Data and REST
 * endpoints: inc/blog-hub.php. Intro text and posts per page come from the
 * "Blog Landing" fields on the page.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/blog/hub' );
get_footer();
