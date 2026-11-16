<?php
/**
 * Default page: the two columns under the page text (was the Two Columns
 * template). Each column has a heading, text and image (_dsn_two_col_*,
 * edited under Page layout & extras).
 *
 * Runs inside the loop.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id = get_the_ID();
?>
<section class="section pt-0">
	<div class="container-x">
		<div class="grid gap-10 lg:grid-cols-2 lg:gap-14">
			<?php foreach ( array( 1, 2 ) as $dns_v4_c ) : ?>
				<?php
				$dns_v4_h  = get_post_meta( $dns_v4_id, "_dsn_two_col_{$dns_v4_c}_heading", true );
				$dns_v4_ha = get_post_meta( $dns_v4_id, "_dsn_two_col_{$dns_v4_c}_heading_align", true );
				$dns_v4_t  = get_post_meta( $dns_v4_id, "_dsn_two_col_{$dns_v4_c}_text", true );
				$dns_v4_im = (int) get_post_meta( $dns_v4_id, "_dsn_two_col_{$dns_v4_c}_image", true );
				?>
				<div class="reveal" style="--d:<?php echo (int) ( $dns_v4_c - 1 ) * 100; ?>ms">
					<?php if ( $dns_v4_h ) : ?>
						<h2 class="font-display text-3xl text-ink <?php echo esc_attr( in_array( $dns_v4_ha, array( 'center', 'right' ), true ) ? 'text-' . $dns_v4_ha : 'text-left' ); ?>"><?php echo esc_html( $dns_v4_h ); ?></h2>
					<?php endif; ?>
					<?php if ( $dns_v4_t ) : ?>
						<div class="prose-dns-v4 mt-4"><?php echo wp_kses_post( wpautop( $dns_v4_t ) ); ?></div>
					<?php endif; ?>
					<?php if ( $dns_v4_im ) : ?>
						<div class="mt-8 aspect-[4/3] overflow-hidden rounded-card bg-ink/5"><?php echo dns_v4_img( $dns_v4_im, 'large', array( 'class' => 'h-full w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
