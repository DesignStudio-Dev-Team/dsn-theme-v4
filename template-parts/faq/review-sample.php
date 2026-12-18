<?php
/**
 * Sample FAQs shown on the review page while nothing waits for approval, so the page is never empty
 * and the dealer can see how new FAQs will look. They are plain text from the theme, not real FAQs:
 * nothing here can be approved, published or found on the site.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_samples = array(
	array(
		__( 'How long does a hot tub take to heat up?', 'dns-theme-v4' ),
		__( 'Most hot tubs gain about 3–6°F per hour, so a full tub is usually ready to enjoy in 6 to 24 hours. Once it is up to temperature, a well-insulated tub costs very little to keep warm.', 'dns-theme-v4' ),
	),
	array(
		__( 'What does it cost to run a hot tub each month?', 'dns-theme-v4' ),
		__( 'It depends on the model, your climate and the cover, but most owners spend roughly the same as running a few light bulbs. Ask our team for the real numbers on the model you like.', 'dns-theme-v4' ),
	),
	array(
		__( 'Do you offer financing?', 'dns-theme-v4' ),
		__( 'Yes, we’ll help with financing and flexible payment plans. Tell us what you’re looking for and our team will walk you through the options.', 'dns-theme-v4' ),
	),
);
?>
<section class="mb-8" aria-labelledby="faq-sample-title" data-faq-sample>
	<header class="mb-4 rounded-card border border-dashed border-ink/20 bg-surface p-5">
		<h2 id="faq-sample-title" class="font-display text-xl leading-tight text-ink sm:text-2xl"><?php esc_html_e( 'Sample FAQs (examples only)', 'dns-theme-v4' ); ?></h2>
		<p class="mt-1 text-sm text-ink/70"><?php esc_html_e( 'Nothing is waiting for your approval right now. This is how new FAQs will look when we send some: you will read each one here, then approve it. These samples are not on your site and cannot be approved.', 'dns-theme-v4' ); ?></p>
	</header>
	<ul class="m-0 list-none space-y-3 p-0">
		<?php foreach ( $dns_v4_samples as $dns_v4_s ) : ?>
			<li class="rounded-card border border-ink/10 bg-white">
				<details class="group">
					<summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-display text-lg text-ink">
						<span><span class="mr-2 rounded-full bg-ink/10 px-2 py-0.5 align-middle text-xs font-bold uppercase tracking-wider text-ink/70"><?php esc_html_e( 'Sample', 'dns-theme-v4' ); ?></span><?php echo esc_html( $dns_v4_s[0] ); ?></span>
						<?php dns_v4_the_icon( 'chevron', 'h-5 w-5 shrink-0 transition group-open:rotate-180' ); ?>
					</summary>
					<p class="m-0 px-5 pb-5 leading-relaxed text-ink/75"><?php echo esc_html( $dns_v4_s[1] ); ?></p>
				</details>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
