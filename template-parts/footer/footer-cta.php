<?php
/**
 * Footer layout: Conversion — full lead form band above the footer.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="site-footer bg-ink text-white">
	<section class="relative isolate overflow-hidden border-b border-white/10">
		<div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_left,rgb(var(--c-primary)/.55),transparent_60%)]"></div>
		<div class="container-x grid gap-12 py-16 lg:grid-cols-2 lg:py-24">
			<div class="self-center">
				<p class="eyebrow text-accent"><?php esc_html_e( 'No pressure. Just answers.', 'dns-theme-v4' ); ?></p>
				<h2 class="mt-3 font-display text-4xl leading-tight lg:text-5xl"><?php echo esc_html( dns_v4_opt( 'cta_title' ) ); ?></h2>
				<p class="mt-5 max-w-lg text-lg text-white/70"><?php echo esc_html( dns_v4_opt( 'cta_text' ) ); ?></p>
				<ul class="mt-8 space-y-3 text-white/80">
					<?php foreach ( array( __( 'Reply within one business hour', 'dns-theme-v4' ), __( 'Current promotions & floor-model deals', 'dns-theme-v4' ), __( 'Free backyard site consultation', 'dns-theme-v4' ) ) as $dns_v4_b ) : ?>
						<li class="flex items-center gap-3"><span class="grid h-6 w-6 place-items-center rounded-full bg-accent text-on-accent"><?php dns_v4_the_icon( 'check', 'h-3.5 w-3.5', 2.5 ); ?></span><?php echo esc_html( $dns_v4_b ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="rounded-card bg-white p-6 text-ink shadow-2xl sm:p-8">
				<?php dns_v4_lead_form( array( 'source' => 'footer' ) ); ?>
			</div>
		</div>
	</section>
	<div class="container-x py-14">
		<?php get_template_part( 'template-parts/footer/columns' ); ?>
		<?php get_template_part( 'template-parts/footer/bottom' ); ?>
	</div>
</footer>
