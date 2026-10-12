<?php
/**
 * Hero: Split + lead form over full-bleed media (highest converting).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="hero hero--split relative isolate overflow-hidden bg-ink">
	<?php dns_v4_hero_media( 'absolute inset-0 -z-20 h-full w-full object-cover' ); ?>
	<div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink/95 via-ink/75 to-ink/30"></div>
	<div class="absolute inset-x-0 bottom-0 -z-10 h-40 bg-gradient-to-t from-ink/60 to-transparent"></div>

	<div class="container-x grid items-center gap-10 pb-16 pt-12 lg:min-h-[calc(92vh-var(--header-h,116px))] lg:grid-cols-[1.15fr_.85fr] lg:gap-16 lg:py-20 <?php echo dns_v4_header_is_overlay() ? 'pt-36 lg:pt-40' : ''; ?>">
		<div class="max-w-2xl">
			<?php get_template_part( 'template-parts/hero/parts', null, array( 'dark' => true ) ); ?>
		</div>

		<div class="hero-in relative" style="--d:200ms">
			<div class="absolute -inset-4 -z-10 rounded-[calc(var(--radius)+12px)] bg-white/5 blur-2xl"></div>
			<div class="rounded-card bg-white p-6 shadow-[0_30px_80px_-20px_rgba(0,0,0,.55)] sm:p-8">
				<div class="mb-5 flex items-start justify-between gap-4">
					<div>
						<p class="font-display text-2xl leading-tight text-ink sm:text-[1.7rem]"><?php echo esc_html( dns_v4_opt( 'hero_form_title' ) ); ?></p>
						<p class="mt-1.5 text-sm text-ink/60"><?php echo esc_html( dns_v4_opt( 'hero_form_text' ) ); ?></p>
					</div>
					<span class="hidden shrink-0 rounded-full bg-accent/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-accent sm:inline"><?php esc_html_e( 'Free', 'dns-theme-v4' ); ?></span>
				</div>
				<?php dns_v4_lead_form( array( 'source' => 'hero', 'interest' => dns_v4_interest( 'Hot Tubs' ) ) ); ?>
			</div>
		</div>
	</div>
</section>
