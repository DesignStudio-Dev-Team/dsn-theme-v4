<?php
/**
 * Home: final call to action with inline form.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
// The Conversion footer already carries a full form band.
if ( 'cta' === dns_v4_opt( 'footer_layout' ) ) {
	return;
}
?>
<section class="section relative isolate overflow-hidden bg-ink text-white">
	<?php dns_v4_hero_media( 'absolute inset-0 -z-20 h-full w-full object-cover opacity-40' ); ?>
	<div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink via-ink/90 to-ink/60"></div>
	<div class="container-x grid items-center gap-12 lg:grid-cols-2">
		<div>
			<?php dns_v4_section_heading( __( 'Let’s get you soaking', 'dns-theme-v4' ), dns_v4_opt( 'cta_title' ), dns_v4_opt( 'cta_text' ), 'left', true ); ?>
			<?php if ( dns_v4_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="reveal mt-8 inline-flex items-center gap-4 text-action hover:underline" data-track="call">
					<span class="grid h-14 w-14 place-items-center rounded-full bg-white/10 ring-1 ring-white/20"><?php dns_v4_the_icon( 'phone', 'h-6 w-6 text-accent' ); ?></span>
					<span><span class="block text-sm text-white/60"><?php esc_html_e( 'Prefer to talk? Call us', 'dns-theme-v4' ); ?></span><span class="font-display text-2xl"><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></span></span>
				</a>
			<?php endif; ?>
		</div>
		<div class="reveal rounded-card bg-white p-6 text-ink shadow-2xl sm:p-8" style="--d:120ms">
			<?php dns_v4_lead_form( array( 'source' => 'home-cta' ) ); ?>
		</div>
	</div>
</section>
