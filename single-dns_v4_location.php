<?php
/**
 * One location: a showroom page or a town page (a location with a showroom
 * as its parent). Markup: template-parts/location/showroom.php, town.php.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_loc = dns_v4_location( get_the_ID() );
	get_template_part( 'template-parts/location/' . ( $dns_v4_loc['is_town'] ? 'town' : 'showroom' ), null, array( 'location' => $dns_v4_loc ) );
endwhile;

get_footer();
