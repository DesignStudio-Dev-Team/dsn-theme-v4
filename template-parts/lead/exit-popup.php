<?php
/**
 * Exit-intent offer (desktop: cursor leaves the top of the window; mobile:
 * after 45s engaged + scrolled back up). Shown once per 7 days per visitor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_img = (int) dns_v4_opt( 'exit_image' );
?>
<div class="modal" data-modal="exit" hidden role="dialog" aria-modal="true" aria-labelledby="exit-title">
	<div class="absolute inset-0 bg-ink/70 backdrop-blur-sm" data-modal-close></div>
	<div class="modal__panel relative grid w-full max-w-3xl overflow-hidden bg-white shadow-2xl sm:rounded-card md:grid-cols-[1fr_1.1fr]">
		<button type="button" class="absolute right-3 top-3 z-10 grid h-10 w-10 place-items-center rounded-full bg-white/90 text-ink shadow hover:bg-white" data-modal-close aria-label="<?php esc_attr_e( 'Close', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-5 w-5' ); ?></button>
		<div class="relative hidden min-h-[320px] bg-ink md:block">
			<?php echo dns_v4_img( $dns_v4_img, 'dns-v4-card', array( 'class' => 'absolute inset-0 h-full w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div class="absolute inset-0 bg-gradient-to-t from-ink/80 to-transparent"></div>
			<p class="absolute bottom-5 left-5 right-5 font-display text-2xl leading-tight text-white"><?php esc_html_e( 'Know exactly what to ask before you buy.', 'dns-theme-v4' ); ?></p>
		</div>
		<div class="p-6 sm:p-8">
			<p class="eyebrow text-accent"><?php esc_html_e( 'Free guide', 'dns-theme-v4' ); ?></p>
			<h2 id="exit-title" class="mt-2 font-display text-2xl leading-tight text-ink sm:text-3xl"><?php echo esc_html( dns_v4_opt( 'exit_title' ) ); ?></h2>
			<p class="mt-3 text-ink/65"><?php echo esc_html( dns_v4_opt( 'exit_text' ) ); ?></p>
			<div class="mt-5">
				<?php dns_v4_lead_form( array( 'source' => 'exit-offer', 'compact' => true, 'button' => dns_v4_opt( 'exit_button' ), 'interest' => __( 'Buyer’s guide', 'dns-theme-v4' ) ) ); ?>
			</div>
			<button type="button" class="mt-3 w-full text-center text-sm text-ink/45 underline-offset-4 hover:underline" data-modal-close><?php esc_html_e( 'No thanks, I’ll keep browsing', 'dns-theme-v4' ); ?></button>
		</div>
	</div>
</div>
