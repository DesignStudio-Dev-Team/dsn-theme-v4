<?php
/**
 * Template Name: Full Width (blocks)
 *
 * No title band — for pages built entirely with the block editor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	echo '<div class="prose-dns-v4 prose-full">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
