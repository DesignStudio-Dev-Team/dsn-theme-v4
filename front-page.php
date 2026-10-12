<?php
/**
 * Homepage: selected hero layout + sections in the order chosen in
 * Appearance → DesignStudio v4 Options → Homepage.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

if ( 'page' !== get_option( 'show_on_front' ) && ! is_home() ) {
	get_template_part( 'index' );
	return;
}

get_header();

$lumina_hero = lumina_opt( 'hero_layout' );
get_template_part( 'template-parts/hero/hero', in_array( $lumina_hero, array( 'split', 'cinematic', 'showcase', 'editorial' ), true ) ? $lumina_hero : 'split' );

foreach ( lumina_home_order() as $lumina_section ) {
	get_template_part( 'template-parts/home/' . $lumina_section );
}

// Any content added to the Home page in the editor appears after the sections.
while ( have_posts() ) :
	the_post();
	if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) :
		?>
		<section class="section">
			<div class="container-x prose-lumina mx-auto max-w-3xl"><?php the_content(); ?></div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
