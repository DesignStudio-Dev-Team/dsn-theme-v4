<?php
/**
 * Template Name: Interest / Lead Page (media + form)
 *
 * Reads the same fields as the previous theme's "Interest In" pages.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$lumina_id     = get_the_ID();
	$lumina_type   = get_post_meta( $lumina_id, '_dsn_split_media_type', true );
	$lumina_video  = (int) get_post_meta( $lumina_id, '_dsn_split_video', true );
	$lumina_image  = (int) get_post_meta( $lumina_id, '_dsn_split_image', true );
	$lumina_logo   = (int) get_post_meta( $lumina_id, '_dsn_split_logo', true );
	$lumina_intro  = get_post_meta( $lumina_id, '_dsn_split_left_text', true );
	$lumina_head   = get_post_meta( $lumina_id, '_dsn_split_right_heading', true );
	$lumina_text   = get_post_meta( $lumina_id, '_dsn_split_right_text', true );
	$lumina_sc     = get_post_meta( $lumina_id, '_dsn_split_right_shortcode', true );
	if ( ! $lumina_image ) {
		$lumina_image = (int) get_post_thumbnail_id();
	}
	if ( ! $lumina_video && ! $lumina_image ) {
		$lumina_image = (int) lumina_opt( 'hero_image' );
		$lumina_video = 'video' === lumina_opt( 'hero_media_type' ) ? (int) lumina_opt( 'hero_video' ) : 0;
		$lumina_type  = $lumina_video ? 'video' : 'image';
	}
	// Matched on the default-language title, so translated pages pick the same interest.
	$lumina_title    = get_the_title( (int) apply_filters( 'wpml_object_id', get_the_ID(), 'page', true, lumina_default_lang() ) );
	$lumina_interest = lumina_interest( false !== stripos( $lumina_title, 'sauna' ) ? 'Saunas' : ( false !== stripos( $lumina_title, 'plunge' ) ? 'Cold Plunge' : ( false !== stripos( $lumina_title, 'swim' ) ? 'Swim Spas' : 'Hot Tubs' ) ) );
	?>
	<section class="relative bg-surface">
		<div class="container-x grid gap-10 py-10 lg:grid-cols-[1.1fr_.9fr] lg:gap-14 lg:py-16">
			<div>
				<div class="relative aspect-[4/3] overflow-hidden rounded-card bg-ink shadow-lift lg:aspect-[5/4]">
					<?php if ( 'video' === $lumina_type && $lumina_video ) : ?>
						<video class="absolute inset-0 h-full w-full object-cover" autoplay muted loop playsinline preload="metadata" <?php echo $lumina_image ? 'poster="' . esc_url( wp_get_attachment_image_url( $lumina_image, 'large' ) ) . '"' : ''; ?>><source src="<?php echo esc_url( wp_get_attachment_url( $lumina_video ) ); ?>" type="<?php echo esc_attr( get_post_mime_type( $lumina_video ) ); ?>"></video>
					<?php else : ?>
						<?php echo lumina_img( $lumina_image, 'large', array( 'class' => 'absolute inset-0 h-full w-full object-cover', 'loading' => 'eager', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
					<div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-transparent to-transparent"></div>
					<?php if ( $lumina_logo ) : ?>
						<div class="absolute bottom-5 left-5 rounded-btn bg-[#fff]/95 px-4 py-3 shadow-lg"><?php echo lumina_img( $lumina_logo, 'medium', array( 'class' => 'h-8 w-auto', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
				</div>
				<div class="mt-10">
					<?php if ( function_exists( 'woocommerce_breadcrumb' ) ) : ?>
						<div class="mb-4"><?php woocommerce_breadcrumb(); ?></div>
					<?php endif; ?>
					<h1 class="font-display text-4xl leading-tight tracking-tight text-ink sm:text-5xl"><?php the_title(); ?></h1>
					<?php if ( $lumina_intro ) : ?>
						<div class="prose-lumina mt-6 max-w-2xl"><?php echo wp_kses_post( wpautop( $lumina_intro ) ); ?></div>
					<?php endif; ?>
					<div class="prose-lumina mt-6 max-w-2xl"><?php the_content(); ?></div>
					<ul class="mt-8 grid gap-4 sm:grid-cols-3">
						<?php foreach ( array_slice( (array) lumina_opt( 'trust_items' ), 0, 3 ) as $lumina_t ) : ?>
							<li class="flex items-center gap-3 rounded-card bg-white p-4 text-sm font-semibold text-ink ring-1 ring-ink/5"><?php lumina_the_icon( $lumina_t['icon'], 'h-5 w-5 shrink-0 text-primary' ); ?><?php echo esc_html( $lumina_t['text'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
			<aside class="lg:sticky lg:top-[calc(7rem+var(--lumina-adminbar))] lg:self-start">
				<div class="rounded-card bg-white p-6 shadow-lift ring-1 ring-ink/5 sm:p-8">
					<p class="eyebrow text-primary"><?php esc_html_e( 'Free consultation', 'lumina' ); ?></p>
					<h2 class="mt-2 font-display text-3xl leading-tight text-ink"><?php echo esc_html( $lumina_head ? $lumina_head : lumina_opt( 'hero_form_title' ) ); ?></h2>
					<p class="mt-2 text-ink/60"><?php echo esc_html( $lumina_text ? $lumina_text : lumina_opt( 'hero_form_text' ) ); ?></p>
					<div class="mt-6">
						<?php
						// A form chosen on the page (e.g. a brand lead-routing Gravity Form) always wins.
						if ( $lumina_sc ) {
							lumina_lead_form( array( 'gravity' => $lumina_sc ) );
						} else {
							lumina_lead_form( array( 'source' => 'interest-page', 'interest' => $lumina_interest ) );
						}
						?>
					</div>
				</div>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/home/why' );
get_template_part( 'template-parts/home/testimonials' );
get_footer();
