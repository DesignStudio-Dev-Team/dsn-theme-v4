<?php
/**
 * Template Name: Full Width (blocks)
 *
 * No title band — for pages built entirely with the block editor.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	echo '<div class="prose-lumina prose-full">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
