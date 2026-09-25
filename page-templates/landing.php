<?php
/**
 * Template Name: Campaign Landing (no navigation)
 *
 * Distraction-free page for ads & email campaigns: logo + phone header,
 * headline, benefits and a lead form above the fold.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

// If the static front page still uses this template, the homepage builder takes over.
if ( is_front_page() ) {
	get_template_part( 'front-page' );
	return;
}

get_header();
while ( have_posts() ) :
	the_post();
	$lumina_id      = get_the_ID();
	$lumina_img     = (int) get_post_meta( $lumina_id, '_lumina_landing_image', true );
	$lumina_img     = $lumina_img ? $lumina_img : ( get_post_thumbnail_id() ? (int) get_post_thumbnail_id() : (int) lumina_opt( 'hero_image' ) );
	$lumina_eyebrow = get_post_meta( $lumina_id, '_lumina_landing_eyebrow', true );
	$lumina_sub     = get_post_meta( $lumina_id, '_lumina_landing_subtitle', true );
	$lumina_bullets = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $lumina_id, '_lumina_landing_bullets', true ) ) ) );
	$lumina_form    = get_post_meta( $lumina_id, '_lumina_landing_form', true );
	if ( ! $lumina_bullets ) {
		$lumina_bullets = wp_list_pluck( (array) lumina_opt( 'trust_items' ), 'text' );
	}
	?>
	<section class="relative isolate overflow-hidden bg-ink text-white">
		<?php echo lumina_img( $lumina_img, 'full', array( 'class' => 'absolute inset-0 -z-20 h-full w-full object-cover', 'loading' => 'eager', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink/95 via-ink/80 to-ink/40"></div>
		<div class="container-x grid items-center gap-10 py-12 lg:min-h-[80vh] lg:grid-cols-[1.1fr_.9fr] lg:gap-16 lg:py-20">
			<div>
				<?php if ( $lumina_eyebrow ) : ?>
					<p class="eyebrow text-accent"><?php echo esc_html( $lumina_eyebrow ); ?></p>
				<?php endif; ?>
				<h1 class="mt-4 font-display text-4xl leading-[1.05] tracking-tight text-balance sm:text-5xl lg:text-6xl"><?php the_title(); ?></h1>
				<?php if ( $lumina_sub ) : ?>
					<p class="mt-5 max-w-xl text-lg text-white/80 sm:text-xl"><?php echo esc_html( $lumina_sub ); ?></p>
				<?php endif; ?>
				<ul class="mt-8 space-y-3">
					<?php foreach ( $lumina_bullets as $lumina_b ) : ?>
						<li class="flex items-center gap-3 text-white/85"><span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-accent text-on-accent"><?php lumina_the_icon( 'check', 'h-3.5 w-3.5', 2.5 ); ?></span><?php echo esc_html( $lumina_b ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="rounded-card bg-white p-6 text-ink shadow-2xl sm:p-8">
				<p class="font-display text-2xl text-ink"><?php echo esc_html( lumina_opt( 'hero_form_title' ) ); ?></p>
				<p class="mb-5 mt-1 text-sm text-ink/60"><?php echo esc_html( lumina_opt( 'hero_form_text' ) ); ?></p>
				<?php lumina_lead_form( array( 'source' => 'landing-' . get_post_field( 'post_name' ), 'gravity' => $lumina_form ) ); ?>
			</div>
		</div>
	</section>
	<?php if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
		<section class="section"><div class="container-x prose-lumina mx-auto max-w-3xl"><?php the_content(); ?></div></section>
	<?php endif; ?>
	<?php
endwhile;
get_template_part( 'template-parts/home/why' );
get_template_part( 'template-parts/home/testimonials' );
get_template_part( 'template-parts/home/financing' );
get_footer();
