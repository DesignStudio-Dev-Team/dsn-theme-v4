<?php
/**
 * Homepage: hero layout from DesignStudio v4 Options → Settings, then the sections
 * in the order chosen in the homepage's "Homepage content" box (Pages → Home).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

if ( 'page' !== get_option( 'show_on_front' ) && ! is_home() ) {
	get_template_part( 'index' );
	return;
}

get_header();

$dns_v4_hero = dns_v4_opt( 'hero_layout' );
get_template_part( 'template-parts/hero/hero', in_array( $dns_v4_hero, array( 'split', 'cinematic', 'showcase', 'editorial' ), true ) ? $dns_v4_hero : 'split' );

foreach ( dns_v4_home_order() as $dns_v4_section ) {
	get_template_part( 'template-parts/home/' . $dns_v4_section );
}

// Any content added to the Home page in the editor appears after the sections.
while ( have_posts() ) :
	the_post();
	if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) :
		?>
		<section class="section">
			<div class="container-x prose-dns-v4 mx-auto max-w-3xl"><?php the_content(); ?></div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
