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
 * doesn't show a quote button and a form at the same time.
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

		<?php get_template_part( 'template-parts/hero/form-panel' ); ?>
	</div>
</section>
