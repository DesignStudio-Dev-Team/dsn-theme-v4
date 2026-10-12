<?php
/**
 * Global quote drawer — opened by any [data-quote] element.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="quote" class="drawer drawer--right" data-drawer="quote" hidden>
	<div class="drawer__backdrop" data-drawer-close></div>
	<div class="drawer__panel flex flex-col sm:max-w-[520px]" role="dialog" aria-modal="true" aria-labelledby="quote-title">
		<div class="relative overflow-hidden bg-ink px-6 pb-7 pt-6 text-white sm:px-8">
			<div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgb(var(--c-primary)/.7),transparent_65%)]"></div>
			<div class="relative flex items-start justify-between gap-4">
				<div>
					<p class="eyebrow text-accent" data-quote-eyebrow><?php esc_html_e( 'Fast, no-pressure quote', 'dns-theme-v4' ); ?></p>
					<h2 id="quote-title" class="mt-2 font-display text-3xl leading-tight" data-quote-title><?php echo esc_html( dns_v4_opt( 'hero_form_title' ) ); ?></h2>
				</div>
				<button type="button" class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white/10 hover:bg-white/20" data-drawer-close aria-label="<?php esc_attr_e( 'Close', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-5 w-5' ); ?></button>
			</div>
			<ul class="relative mt-5 grid grid-cols-3 gap-2 text-center text-[11px] font-medium uppercase tracking-wider text-white/75">
				<li class="rounded-btn bg-white/10 px-2 py-2"><?php dns_v4_the_icon( 'clock', 'mx-auto mb-1 h-4 w-4 text-accent' ); ?><?php esc_html_e( '1-hr reply', 'dns-theme-v4' ); ?></li>
				<li class="rounded-btn bg-white/10 px-2 py-2"><?php dns_v4_the_icon( 'gift', 'mx-auto mb-1 h-4 w-4 text-accent' ); ?><?php esc_html_e( 'Current promos', 'dns-theme-v4' ); ?></li>
				<li class="rounded-btn bg-white/10 px-2 py-2"><?php dns_v4_the_icon( 'shield', 'mx-auto mb-1 h-4 w-4 text-accent' ); ?><?php esc_html_e( 'No obligation', 'dns-theme-v4' ); ?></li>
			</ul>
		</div>
		<div class="flex-1 overflow-y-auto px-6 py-6 sm:px-8">
			<p class="mb-5 hidden items-center gap-3 rounded-card bg-surface p-3 text-sm" data-quote-product-wrap>
				<span class="h-12 w-12 shrink-0 overflow-hidden rounded-btn bg-white" data-quote-product-img></span>
				<span><span class="block text-xs uppercase tracking-wider text-ink/50"><?php esc_html_e( 'Asking about', 'dns-theme-v4' ); ?></span><strong class="font-semibold" data-quote-product-name></strong></span>
			</p>
			<?php dns_v4_lead_form( array( 'source' => 'drawer' ) ); ?>
		</div>
	</div>
</div>
