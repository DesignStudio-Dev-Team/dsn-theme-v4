<?php
/**
 * About Us: hero. The headline, a short text, the towns served, a photo and
 * numbers that count up when scrolled into view.
 *
 * $args:
 *  - blocks (array) key => label of the blocks showing (for the buttons).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_blocks  = isset( $args['blocks'] ) ? (array) $args['blocks'] : array();
$dns_v4_title   = (string) dns_v4_about( 'hero_title' );
$dns_v4_text    = (string) dns_v4_about( 'hero_text' );
$dns_v4_image   = (int) dns_v4_about( 'hero_image' );
$dns_v4_image   = $dns_v4_image ? $dns_v4_image : (int) get_post_thumbnail_id();
$dns_v4_regions = dns_v4_about_regions();
$dns_v4_stats   = dns_v4_about_rows( 'hero_stats', 'value' );
$dns_v4_main    = isset( $dns_v4_blocks['locations'] ) ? 'locations' : '';
$dns_v4_second  = isset( $dns_v4_blocks['team'] ) ? 'team' : ( isset( $dns_v4_blocks['story'] ) ? 'story' : '' );
?>
<section class="<?php echo esc_attr( dns_v4_banner_class( 'dark' ) ); ?>">
	<?php dns_v4_banner_fx(); ?>
	<div class="pointer-events-none absolute -right-40 -top-40 -z-10 h-[620px] w-[620px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.55),transparent_65%)]" aria-hidden="true"></div>
	<div class="pointer-events-none absolute -bottom-48 -left-32 -z-10 h-[480px] w-[480px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-accent)/.25),transparent_65%)]" aria-hidden="true"></div>
	<div class="container-x grid items-center gap-10 py-14 sm:py-20 lg:py-24 <?php echo $dns_v4_image ? 'lg:grid-cols-[minmax(0,1.1fr)_minmax(0,.9fr)] lg:gap-16' : ''; ?>">
		<div>
			<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
				<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a><span class="mx-1.5" aria-hidden="true">/</span><span aria-current="page"><?php the_title(); ?></span>
			</nav>
			<h1 class="mt-8 max-w-3xl font-display text-[clamp(2.25rem,5.4vw,4.25rem)] leading-[1.04] tracking-tight text-balance"><?php echo esc_html( '' !== $dns_v4_title ? $dns_v4_title : get_the_title() ); ?></h1>
			<?php if ( '' !== $dns_v4_text ) : ?>
				<p class="mt-5 max-w-2xl text-lg leading-relaxed text-white/80 text-pretty"><?php echo esc_html( $dns_v4_text ); ?></p>
			<?php endif; ?>
			<?php if ( $dns_v4_main || $dns_v4_second ) : ?>
				<div class="mt-8 flex flex-wrap gap-3">
					<?php if ( $dns_v4_main ) : ?>
						<a class="btn btn-accent btn-lg" href="#about-<?php echo esc_attr( $dns_v4_main ); ?>"><?php esc_html_e( 'Visit our showroom', 'dns-theme-v4' ); ?></a>
					<?php endif; ?>
					<?php if ( $dns_v4_second ) : ?>
						<a class="btn btn-ghost-light btn-lg" href="#about-<?php echo esc_attr( $dns_v4_second ); ?>"><?php echo esc_html( 'team' === $dns_v4_second ? __( 'Meet the team', 'dns-theme-v4' ) : __( 'Read our story', 'dns-theme-v4' ) ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( $dns_v4_regions ) : ?>
				<div class="mt-9">
					<ul class="m-0 flex list-none flex-wrap gap-2 p-0" aria-label="<?php esc_attr_e( 'Proudly serving', 'dns-theme-v4' ); ?>">
						<?php foreach ( $dns_v4_regions as $dns_v4_region ) : ?>
							<li class="rounded-full bg-white/10 px-3.5 py-1.5 text-sm font-semibold text-white ring-1 ring-white/15"><?php echo esc_html( $dns_v4_region ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $dns_v4_image ) : ?>
			<?php
			$dns_v4_second_img = (int) dns_v4_about( 'story_image' );
			$dns_v4_first_stat = $dns_v4_stats ? $dns_v4_stats[0] : array();
			?>
			<div class="about-tilt relative mx-auto w-full max-w-xl pb-10 pr-4 lg:max-w-none" data-about-tilt>
				<div class="absolute -inset-6 -z-10 rounded-[2.5rem] bg-gradient-to-br from-accent/35 via-primary/30 to-transparent blur-3xl" aria-hidden="true"></div>
				<div class="about-tilt__in relative">
					<div class="about-shine rounded-[1.75rem] shadow-lift ring-1 ring-white/20">
						<?php echo dns_v4_img( $dns_v4_image, 'dns-v4-wide', array( 'class' => 'aspect-[4/3] w-full object-cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<?php if ( $dns_v4_second_img && $dns_v4_second_img !== $dns_v4_image ) : ?>
						<div class="about-float absolute -bottom-10 -right-2 hidden w-1/3 rotate-3 overflow-hidden rounded-card border-4 border-white shadow-lift sm:block" data-parallax="-.06" aria-hidden="true">
							<?php echo dns_v4_img( $dns_v4_second_img, 'dns-v4-card', array( 'class' => 'aspect-[4/5] w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $dns_v4_first_stat['value'] ) ) : ?>
						<div class="absolute -left-3 bottom-6 hidden rounded-card bg-white px-5 py-3 text-ink shadow-lift sm:-left-6 sm:block" data-parallax=".05" aria-hidden="true">
							<p class="m-0 font-display text-3xl leading-none text-primary"><?php echo esc_html( $dns_v4_first_stat['value'] ); ?></p>
							<p class="m-0 mt-1 text-xs font-semibold text-ink/75"><?php echo esc_html( isset( $dns_v4_first_stat['label'] ) ? $dns_v4_first_stat['label'] : '' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $dns_v4_stats ) : ?>
		<div class="container-x pb-12 sm:pb-16">
			<dl class="m-0 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4" data-about-stats>
				<?php foreach ( $dns_v4_stats as $dns_v4_stat ) : ?>
					<?php $dns_v4_parts = dns_v4_about_count_parts( $dns_v4_stat['value'] ); ?>
					<div class="group relative flex flex-col-reverse justify-end gap-1 overflow-hidden rounded-card bg-white/[.07] p-5 ring-1 ring-white/15 transition duration-300 hover:-translate-y-1 hover:bg-white/[.12] sm:p-7">
						<span class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-accent transition duration-500 group-hover:scale-x-100" aria-hidden="true"></span>
						<dt class="text-sm text-white/75"><?php echo esc_html( isset( $dns_v4_stat['label'] ) ? $dns_v4_stat['label'] : '' ); ?></dt>
						<dd class="m-0 font-display text-4xl tabular-nums text-white sm:text-5xl"<?php echo $dns_v4_parts ? ' data-count="' . esc_attr( $dns_v4_parts['number'] ) . '" data-count-decimals="' . (int) $dns_v4_parts['decimals'] . '" data-count-prefix="' . esc_attr( $dns_v4_parts['prefix'] ) . '" data-count-suffix="' . esc_attr( $dns_v4_parts['suffix'] ) . '"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $dns_v4_stat['value'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	<?php endif; ?>
</section>
