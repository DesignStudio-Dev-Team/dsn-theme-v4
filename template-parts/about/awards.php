<?php
/**
 * About Us: awards and recognition, as a wall of plaques.
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id     = isset( $args['id'] ) ? $args['id'] : 'about-awards';
$dns_v4_awards = dns_v4_about_rows( 'awards', 'title' );
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] bg-ink text-white">
	<div class="container-x">
		<?php dns_v4_section_heading( dns_v4_about_title( 'awards', __( 'Recognition we’re proud of', 'dns-theme-v4' ) ), (string) dns_v4_about( 'awards_text' ), 'center', true ); ?>
		<ul class="m-0 mt-12 grid list-none gap-5 p-0 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $dns_v4_awards as $dns_v4_i => $dns_v4_a ) : ?>
				<li class="reveal group about-shine flex flex-col items-center rounded-card bg-white/[.06] p-7 text-center ring-1 ring-white/15 transition duration-300 hover:-translate-y-1.5 hover:bg-white/[.1]" style="--d:<?php echo (int) ( $dns_v4_i % 4 ) * 80; ?>ms">
					<?php if ( ! empty( $dns_v4_a['image'] ) ) : ?>
						<?php echo dns_v4_img( (int) $dns_v4_a['image'], 'medium', array( 'class' => 'h-32 w-32 rounded-full bg-white object-contain p-1 shadow-lift ring-4 ring-accent/40 transition duration-500 group-hover:rotate-6 group-hover:scale-105', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<span class="grid h-32 w-32 place-items-center rounded-full bg-accent text-on-accent shadow-lift ring-4 ring-white/20 transition duration-500 group-hover:rotate-6 group-hover:scale-105" aria-hidden="true"><?php dns_v4_the_icon( 'award', 'h-14 w-14', 1.25 ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $dns_v4_a['year'] ) ) : ?>
						<p class="eyebrow mt-5 text-accent"><?php echo esc_html( $dns_v4_a['year'] ); ?></p>
					<?php endif; ?>
					<h3 class="mt-2 font-display text-xl text-white"><?php echo esc_html( $dns_v4_a['title'] ); ?></h3>
					<?php if ( ! empty( $dns_v4_a['issuer'] ) ) : ?>
						<p class="mt-1 text-sm text-white/75"><?php echo esc_html( $dns_v4_a['issuer'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
