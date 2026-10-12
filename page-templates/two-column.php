<?php
/**
 * Template Name: Two Columns
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_id    = get_the_ID();
	$dns_v4_align = get_post_meta( $dns_v4_id, '_dsn_two_col_title_align', true );
	$dns_v4_align = in_array( $dns_v4_align, array( 'left', 'center', 'right' ), true ) ? $dns_v4_align : 'left';
	if ( '1' !== get_post_meta( $dns_v4_id, '_dsn_two_col_hide_title', true ) ) {
		get_template_part( 'template-parts/content/page-hero', null, array( 'align' => 'right' === $dns_v4_align ? 'left' : $dns_v4_align ) );
	}
	?>
	<section class="section">
		<div class="container-x">
			<?php if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
				<div class="prose-dns-v4 mx-auto mb-14 max-w-3xl"><?php the_content(); ?></div>
			<?php endif; ?>
			<div class="grid gap-10 lg:grid-cols-2 lg:gap-14">
				<?php foreach ( array( 1, 2 ) as $dns_v4_c ) : ?>
					<?php
					$dns_v4_h  = get_post_meta( $dns_v4_id, "_dsn_two_col_{$dns_v4_c}_heading", true );
					$dns_v4_ha = get_post_meta( $dns_v4_id, "_dsn_two_col_{$dns_v4_c}_heading_align", true );
					$dns_v4_t  = get_post_meta( $dns_v4_id, "_dsn_two_col_{$dns_v4_c}_text", true );
					$dns_v4_im = (int) get_post_meta( $dns_v4_id, "_dsn_two_col_{$dns_v4_c}_image", true );
					?>
					<div class="reveal" style="--d:<?php echo (int) ( $dns_v4_c - 1 ) * 100; ?>ms">
						<?php if ( $dns_v4_im ) : ?>
							<div class="aspect-[4/3] overflow-hidden rounded-card bg-ink/5"><?php echo dns_v4_img( $dns_v4_im, 'large', array( 'class' => 'h-full w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php endif; ?>
						<?php if ( $dns_v4_h ) : ?>
							<h2 class="mt-8 font-display text-3xl text-ink <?php echo esc_attr( in_array( $dns_v4_ha, array( 'center', 'right' ), true ) ? 'text-' . $dns_v4_ha : 'text-left' ); ?>"><?php echo esc_html( $dns_v4_h ); ?></h2>
						<?php endif; ?>
						<?php if ( $dns_v4_t ) : ?>
							<div class="prose-dns-v4 mt-4"><?php echo wp_kses_post( wpautop( $dns_v4_t ) ); ?></div>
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
