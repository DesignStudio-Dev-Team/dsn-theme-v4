<?php
/**
 * "Still have questions?" band with the lead form. Its texts can be edited on
 * the FAQs page (dns_v4_faq_copy()) and apply on every FAQ page.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section relative isolate overflow-hidden bg-ink text-white">
	<div class="pointer-events-none absolute -right-24 -top-24 -z-10 h-[480px] w-[480px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.35),transparent_65%)]"></div>
	<div class="container-x grid items-center gap-12 lg:grid-cols-2">
		<div>
			<?php dns_v4_section_heading( dns_v4_faq_copy( 'cta_eyebrow', __( 'Still curious?', 'dns-theme-v4' ) ), dns_v4_faq_copy( 'cta_title', __( 'Get your answer from a real person', 'dns-theme-v4' ) ), dns_v4_faq_copy( 'cta_text', __( 'Tell us what you’re wondering and one of our specialists will reply fast — no pressure, no obligation.', 'dns-theme-v4' ) ), 'left', true ); ?>
			<?php if ( dns_v4_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="mt-8 inline-flex items-center gap-4 text-action hover:underline" data-track="call">
					<span class="grid h-14 w-14 place-items-center rounded-full bg-white/10 ring-1 ring-white/20"><?php dns_v4_the_icon( 'phone', 'h-6 w-6 text-accent' ); ?></span>
					<span><span class="block text-sm text-white/60"><?php esc_html_e( 'Prefer to talk? Call us', 'dns-theme-v4' ); ?></span><span class="font-display text-2xl"><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></span></span>
				</a>
			<?php endif; ?>
		</div>
		<div class="rounded-card bg-white p-6 text-ink shadow-2xl sm:p-8">
			<?php dns_v4_lead_form( array( 'source' => 'faq-cta' ) ); ?>
		</div>
	</div>
</section>
