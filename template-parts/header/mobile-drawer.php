<?php
/**
 * Mobile navigation drawer.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="mobile-menu" class="drawer drawer--left" data-drawer="menu" hidden>
	<div class="drawer__backdrop" data-drawer-close></div>
	<div class="drawer__panel flex flex-col" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'dns-theme-v4' ); ?>">
		<div class="flex items-center justify-between border-b border-ink/10 px-5 py-4">
			<?php dns_v4_logo(); ?>
			<button type="button" class="icon-btn" data-drawer-close aria-label="<?php esc_attr_e( 'Close menu', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-6 w-6' ); ?></button>
		</div>
		<div class="flex-1 overflow-y-auto px-5 pb-6">
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative my-4">
				<label class="sr-only" for="m-search"><?php esc_html_e( 'Search', 'dns-theme-v4' ); ?></label>
				<input id="m-search" type="search" name="s" class="input pl-11" placeholder="<?php esc_attr_e( 'Search hot tubs, chemicals…', 'dns-theme-v4' ); ?>">
				<?php dns_v4_the_icon( 'search', 'pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-ink/40' ); ?>
			</form>
			<?php dns_v4_nav_mobile( dns_v4_nav_tree() ); ?>
			<?php get_template_part( 'template-parts/header/mode-toggle', null, array( 'class' => 'mt-4 flex w-full items-center gap-3 rounded-card border border-ink/10 px-4 py-3 text-left font-semibold text-ink', 'label' => true ) ); ?>
			<?php get_template_part( 'template-parts/header/language-switcher', null, array( 'style' => 'chips', 'class' => 'mt-4' ) ); ?>

			<div class="mt-6 rounded-card bg-surface p-5">
				<p class="font-display text-xl text-ink"><?php esc_html_e( 'Talk to a local expert', 'dns-theme-v4' ); ?></p>
				<p class="mt-1 text-sm text-ink/65"><?php esc_html_e( 'Pricing, availability and financing help.', 'dns-theme-v4' ); ?></p>
				<div class="mt-4 grid gap-2">
					<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent w-full', array( 'source' => 'mobile-menu' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( dns_v4_opt( 'phone' ) ) : ?>
						<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-outline w-full" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( dns_v4_opt( 'address_line1' ) ) : ?>
				<a href="<?php echo esc_url( dns_v4_map_url() ); ?>" target="_blank" rel="noopener" class="mt-4 flex items-start gap-3 text-sm text-action hover:underline">
					<?php dns_v4_the_icon( 'pin', 'mt-0.5 h-4 w-4 shrink-0 text-primary' ); ?>
					<span><?php echo esc_html( dns_v4_opt( 'address_line1' ) ); ?><br><?php echo esc_html( dns_v4_opt( 'address_line2' ) ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</div>
