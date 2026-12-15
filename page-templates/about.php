<?php
/**
 * Template Name: About Us
 *
 * The About Us landing page: a hero that sets the business up as the regional
 * leader, then the story (the page text), showrooms, team, timeline, social
 * posts, careers, partners, sponsorships, awards and a support promise. Every
 * block hides itself when it is empty. Fields: the "About Us page" box in the
 * page editor (inc/about.php, inc/meta-boxes.php). Markup: template-parts/about/*.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_blocks = dns_v4_about_visible( get_the_ID() );
	get_template_part( 'template-parts/about/hero', null, array( 'blocks' => $dns_v4_blocks ) );
	if ( count( $dns_v4_blocks ) > 2 ) {
		get_template_part( 'template-parts/about/nav', null, array( 'blocks' => $dns_v4_blocks ) );
	}
	foreach ( array_keys( $dns_v4_blocks ) as $dns_v4_block ) {
		get_template_part( 'template-parts/about/' . $dns_v4_block, null, array( 'id' => 'about-' . $dns_v4_block ) );
	}
endwhile;

get_footer();
