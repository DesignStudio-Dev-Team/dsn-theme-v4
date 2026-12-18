<?php
/**
 * Careers list (/{slug}/): hero and the open job openings.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_name = dns_v4_careers_label();
?>
<section class="<?php echo esc_attr( dns_v4_banner_class( 'dark' ) ); ?>">
	<?php dns_v4_banner_fx(); ?>
	<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
	<div class="container-x py-14 sm:py-20">
		<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
			<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a>
			<span class="mx-1.5" aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( $dns_v4_name ); ?></span>
		</nav>
		<h1 class="mt-6 max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-balance sm:text-5xl lg:text-6xl"><?php echo esc_html( $dns_v4_name ); ?></h1>
		<p class="mt-5 max-w-2xl text-lg leading-relaxed text-white/80 text-pretty"><?php echo esc_html( dns_v4_opt( 'careers_intro' ) ); ?></p>
	</div>
</section>

<section class="section bg-surface">
	<div class="container-x">
		<?php if ( have_posts() ) : ?>
			<ul class="m-0 grid list-none gap-4 p-0 lg:grid-cols-2">
				<?php
				$dns_v4_i = 0;
				while ( have_posts() ) :
					the_post();
					?>
					<li class="reveal" style="--d:<?php echo (int) ( $dns_v4_i++ % 2 ) * 80; ?>ms"><?php get_template_part( 'template-parts/career/card', null, array( 'job' => dns_v4_career( get_the_ID() ) ) ); ?></li>
				<?php endwhile; ?>
			</ul>
			<?php
			echo dns_v4_pagination( array( 'class' => 'mt-14' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		<?php else : ?>
			<div class="mx-auto max-w-xl rounded-card border border-dashed border-ink/20 bg-white p-10 text-center">
				<p class="font-display text-2xl text-ink"><?php esc_html_e( 'No openings right now', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 text-ink/65"><?php esc_html_e( 'We’re always glad to meet good people. Get in touch and tell us about yourself.', 'dns-theme-v4' ); ?></p>
				<?php if ( dns_v4_opt( 'email' ) ) : ?>
					<p class="mt-4"><a class="text-action hover:underline" href="mailto:<?php echo esc_attr( antispambot( dns_v4_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( dns_v4_opt( 'email' ) ) ); ?></a></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
