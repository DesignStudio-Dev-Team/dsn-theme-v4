<?php
/**
 * Hero: Split + lead form over full-bleed media (highest converting).
 *
 * The video / image is shown as produced: no darkening layer over it. Only
 * a slim fade at the top keeps a transparent header readable, and the text
 * sits in its own dark glass panel so the rest of the footage stays clear.
 *
 * The form panel starts hidden and slides in from the right after a few
 * seconds on the page (data-hero-form, assets/js/app.js), so the hero
 * doesn't show the "Get my price" button and a form at the same time.
 * Without JavaScript the form is simply shown.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="hero hero--split relative isolate overflow-hidden bg-ink">
	<?php dns_v4_hero_media( 'absolute inset-0 -z-20 h-full w-full object-cover' ); ?>
	<?php if ( dns_v4_header_is_overlay() ) : ?>
		<div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-44 bg-gradient-to-b from-black/55 to-transparent" aria-hidden="true"></div>
	<?php endif; ?>

	<div class="container-x grid items-center gap-10 pb-16 pt-12 lg:min-h-[calc(92vh-var(--header-h,116px))] lg:grid-cols-[1.15fr_.85fr] lg:gap-16 lg:py-20 <?php echo dns_v4_header_is_overlay() ? 'pt-36 lg:pt-40' : ''; ?>">
		<div class="hero-copy hero-in max-w-2xl rounded-card bg-ink/60 p-6 ring-1 ring-white/10 backdrop-blur-md sm:p-9">
			<?php get_template_part( 'template-parts/hero/parts', null, array( 'dark' => true ) ); ?>
		</div>

		<div class="hero-form relative" data-hero-form="10">
			<div class="absolute -inset-4 -z-10 rounded-[calc(var(--radius)+12px)] bg-white/5 blur-2xl"></div>
			<div class="relative rounded-card bg-white p-6 shadow-[0_30px_80px_-20px_rgba(0,0,0,.55)] sm:p-8">
				<button type="button" class="icon-btn absolute right-3 top-3 hidden text-ink/50 hover:text-ink [.js_&]:grid" aria-label="<?php esc_attr_e( 'Close', 'dns-theme-v4' ); ?>" data-hero-form-close><?php dns_v4_the_icon( 'close', 'h-5 w-5' ); ?></button>
				<div class="mb-5 flex items-start justify-between gap-4 pr-8">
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
