<?php
/**
 * Home: final call to action with inline form.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
// The Conversion footer already carries a full form band.
if ( 'cta' === lumina_opt( 'footer_layout' ) ) {
	return;
}
?>
<section class="section relative isolate overflow-hidden bg-ink text-white">
	<?php lumina_hero_media( 'absolute inset-0 -z-20 h-full w-full object-cover opacity-40' ); ?>
	<div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink via-ink/90 to-ink/60"></div>
	<div class="container-x grid items-center gap-12 lg:grid-cols-2">
		<div>
			<?php lumina_section_heading( __( 'Let’s get you soaking', 'lumina' ), lumina_opt( 'cta_title' ), lumina_opt( 'cta_text' ), 'left', true ); ?>
			<?php if ( lumina_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( lumina_tel() ); ?>" class="reveal mt-8 inline-flex items-center gap-4 text-white" data-track="call">
					<span class="grid h-14 w-14 place-items-center rounded-full bg-white/10 ring-1 ring-white/20"><?php lumina_the_icon( 'phone', 'h-6 w-6 text-accent' ); ?></span>
					<span><span class="block text-sm text-white/60"><?php esc_html_e( 'Prefer to talk? Call us', 'lumina' ); ?></span><span class="font-display text-2xl"><?php echo esc_html( lumina_opt( 'phone' ) ); ?></span></span>
				</a>
			<?php endif; ?>
		</div>
		<div class="reveal rounded-card bg-white p-6 text-ink shadow-2xl sm:p-8" style="--d:120ms">
			<?php lumina_lead_form( array( 'source' => 'home-cta' ) ); ?>
		</div>
	</div>
</section>
