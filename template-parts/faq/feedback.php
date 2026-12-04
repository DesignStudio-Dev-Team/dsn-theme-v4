<?php
/**
 * Anonymous feedback on a single FAQ: the pop-up form behind the "Anonymous feedback" button
 * (inc/faq-feedback.php stores it, assets/js/faq.js opens and sends it).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
if ( ! dns_v4_faq_feedback_enabled() ) {
	return;
}
?>
<div class="modal" data-faq-feedback hidden role="dialog" aria-modal="true" aria-labelledby="faq-fb-title" data-faq="<?php echo (int) get_the_ID(); ?>" data-endpoint="<?php echo esc_url( rest_url( 'dns-v4/v1/faq-feedback' ) ); ?>" data-t="<?php echo (int) time(); ?>" data-sending="<?php esc_attr_e( 'Sending…', 'dns-theme-v4' ); ?>" data-short="<?php esc_attr_e( 'Please write a few words of feedback.', 'dns-theme-v4' ); ?>" data-error="<?php esc_attr_e( 'We couldn’t send your feedback. Please try again.', 'dns-theme-v4' ); ?>">
	<div class="absolute inset-0 bg-ink/70 backdrop-blur-sm" data-fb-close></div>
	<div class="modal__panel relative max-h-full w-full max-w-lg overflow-y-auto bg-white p-6 shadow-2xl sm:rounded-card sm:p-8">
		<button type="button" class="absolute right-3 top-3 grid h-10 w-10 place-items-center rounded-full bg-ink/5 text-ink hover:bg-ink/10" data-fb-close aria-label="<?php esc_attr_e( 'Close', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-5 w-5' ); ?></button>

		<div data-fb-form-wrap>
			<h2 id="faq-fb-title" class="m-0 pr-10 font-display text-2xl leading-tight text-ink"><?php esc_html_e( 'Anonymous feedback', 'dns-theme-v4' ); ?></h2>
			<p class="mt-2 text-sm leading-relaxed text-ink/70"><?php esc_html_e( 'Is something unclear, missing or wrong in this answer? Tell us. Your name and email are optional, so you can stay anonymous.', 'dns-theme-v4' ); ?></p>
			<p class="mt-1 text-xs leading-relaxed text-ink/60"><?php esc_html_e( 'Your feedback is shared with our team and with the company that builds our website.', 'dns-theme-v4' ); ?></p>
			<form class="mt-5 grid gap-4" novalidate data-fb-form>
				<div class="field">
					<label for="faq-fb-message" class="mb-1.5 block text-[13px] font-semibold text-ink/75"><?php esc_html_e( 'Your feedback', 'dns-theme-v4' ); ?> <span aria-hidden="true">*</span></label>
					<textarea id="faq-fb-message" name="message" rows="5" maxlength="2000" required class="input" aria-describedby="faq-fb-error"></textarea>
				</div>
				<div class="grid gap-4 sm:grid-cols-2">
					<div class="field">
						<label for="faq-fb-name" class="mb-1.5 block text-[13px] font-semibold text-ink/75"><?php esc_html_e( 'Name (optional)', 'dns-theme-v4' ); ?></label>
						<input id="faq-fb-name" name="name" type="text" maxlength="80" autocomplete="name" class="input">
					</div>
					<div class="field">
						<label for="faq-fb-email" class="mb-1.5 block text-[13px] font-semibold text-ink/75"><?php esc_html_e( 'Email (optional)', 'dns-theme-v4' ); ?></label>
						<input id="faq-fb-email" name="email" type="email" maxlength="120" autocomplete="email" class="input">
					</div>
				</div>
				<?php // A trap for bots: people never see or fill this field. ?>
				<div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<p id="faq-fb-error" class="m-0 text-sm font-medium text-red-600" role="alert" data-fb-error hidden></p>
				<button type="submit" class="btn btn-accent w-full" data-fb-send><?php esc_html_e( 'Send feedback', 'dns-theme-v4' ); ?></button>
			</form>
		</div>

		<div class="py-4 text-center" data-fb-done tabindex="-1" hidden>
			<span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( 'check', 'h-7 w-7', 2.5 ); ?></span>
			<h2 class="mt-4 font-display text-2xl text-ink"><?php esc_html_e( 'Thank you!', 'dns-theme-v4' ); ?></h2>
			<p class="mt-2 text-ink/70"><?php esc_html_e( 'Your feedback helps us make these answers better.', 'dns-theme-v4' ); ?></p>
			<button type="button" class="btn btn-outline mt-6" data-fb-close><?php esc_html_e( 'Close', 'dns-theme-v4' ); ?></button>
		</div>
	</div>
</div>
