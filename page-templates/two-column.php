<?php
/**
 * Template Name: Two Columns
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$lumina_id    = get_the_ID();
	$lumina_align = get_post_meta( $lumina_id, '_dsn_two_col_title_align', true );
	$lumina_align = in_array( $lumina_align, array( 'left', 'center', 'right' ), true ) ? $lumina_align : 'left';
	if ( '1' !== get_post_meta( $lumina_id, '_dsn_two_col_hide_title', true ) ) {
		get_template_part( 'template-parts/content/page-hero', null, array( 'align' => 'right' === $lumina_align ? 'left' : $lumina_align ) );
	}
	?>
	<section class="section">
		<div class="container-x">
			<?php if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
				<div class="prose-lumina mx-auto mb-14 max-w-3xl"><?php the_content(); ?></div>
			<?php endif; ?>
			<div class="grid gap-10 lg:grid-cols-2 lg:gap-14">
				<?php foreach ( array( 1, 2 ) as $lumina_c ) : ?>
					<?php
					$lumina_h  = get_post_meta( $lumina_id, "_dsn_two_col_{$lumina_c}_heading", true );
					$lumina_ha = get_post_meta( $lumina_id, "_dsn_two_col_{$lumina_c}_heading_align", true );
					$lumina_t  = get_post_meta( $lumina_id, "_dsn_two_col_{$lumina_c}_text", true );
					$lumina_im = (int) get_post_meta( $lumina_id, "_dsn_two_col_{$lumina_c}_image", true );
					?>
					<div class="reveal" style="--d:<?php echo (int) ( $lumina_c - 1 ) * 100; ?>ms">
						<?php if ( $lumina_im ) : ?>
							<div class="aspect-[4/3] overflow-hidden rounded-card bg-ink/5"><?php echo lumina_img( $lumina_im, 'large', array( 'class' => 'h-full w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php endif; ?>
						<?php if ( $lumina_h ) : ?>
							<h2 class="mt-8 font-display text-3xl text-ink <?php echo esc_attr( in_array( $lumina_ha, array( 'center', 'right' ), true ) ? 'text-' . $lumina_ha : 'text-left' ); ?>"><?php echo esc_html( $lumina_h ); ?></h2>
						<?php endif; ?>
						<?php if ( $lumina_t ) : ?>
							<div class="prose-lumina mt-4"><?php echo wp_kses_post( wpautop( $lumina_t ) ); ?></div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_template_part( 'template-parts/home/cta' );
get_footer();
