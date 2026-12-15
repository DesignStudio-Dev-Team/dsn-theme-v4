<?php
/**
 * About Us: our story. The page text, with an optional photo beside it.
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id    = isset( $args['id'] ) ? $args['id'] : 'about-story';
$dns_v4_image = (int) dns_v4_about( 'story_image' );
$dns_v4_stats = dns_v4_about_rows( 'hero_stats', 'value' );
$dns_v4_since = $dns_v4_stats ? $dns_v4_stats[0] : array();
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] overflow-hidden bg-white">
	<div class="container-x grid items-center gap-12 <?php echo $dns_v4_image ? 'lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] lg:gap-20' : ''; ?>">
		<?php if ( $dns_v4_image ) : ?>
			<div class="reveal about-tilt relative mx-auto w-full max-w-md lg:max-w-none" data-about-tilt>
				<div class="absolute -left-5 top-8 -z-0 h-full w-full rounded-card border-2 border-primary/30" aria-hidden="true"></div>
				<div class="absolute -bottom-6 -right-6 -z-0 h-40 w-40 rounded-full bg-accent/20 blur-2xl" aria-hidden="true"></div>
				<div class="about-tilt__in relative">
					<div class="about-shine rounded-card shadow-lift">
						<?php echo dns_v4_img( $dns_v4_image, 'dns-v4-wide', array( 'class' => 'aspect-[4/5] w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<?php if ( ! empty( $dns_v4_since['value'] ) ) : ?>
						<div class="about-float absolute -bottom-6 left-6 hidden rounded-card bg-primary px-5 py-3 text-white shadow-lift sm:block" aria-hidden="true">
							<p class="m-0 font-display text-3xl leading-none"><?php echo esc_html( $dns_v4_since['value'] ); ?></p>
							<p class="m-0 mt-1 text-xs font-semibold text-white/85"><?php echo esc_html( isset( $dns_v4_since['label'] ) ? $dns_v4_since['label'] : '' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
		<div class="<?php echo $dns_v4_image ? '' : 'mx-auto max-w-3xl'; ?>">
			<div class="reveal">
				<h2 class="font-display text-3xl leading-tight tracking-tight text-balance text-ink sm:text-4xl lg:text-5xl"><?php echo esc_html( dns_v4_about_title( 'story', __( 'Our story', 'dns-theme-v4' ) ) ); ?></h2>
				<span class="mt-5 block h-1 w-16 rounded-full bg-accent" aria-hidden="true"></span>
			</div>
			<div class="prose-dns-v4 reveal mt-7 !text-lg [&_p]:text-pretty [&>p:first-child]:text-2xl [&>p:first-child]:leading-snug [&>p:first-child]:text-ink [&>p:first-child]:font-display"><?php the_content(); ?></div>
		</div>
	</div>
</section>
