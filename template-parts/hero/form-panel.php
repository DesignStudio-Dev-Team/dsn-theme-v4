<?php
/**
 * The hero's form panel: a white card with a title, intro and the form chosen
 * for the hero (set on the homepage; blank = the page form). It starts hidden
 * and slides in after a few seconds (data-hero-form, assets/js/app.js).
 * Without JavaScript the form is simply shown.
 *
 * @param string $args['class'] Extra classes for the wrapper (positioning).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_class = isset( $args['class'] ) ? (string) $args['class'] : '';
?>
<div class="hero-form <?php echo esc_attr( '' === $dns_v4_class ? 'relative' : $dns_v4_class ); ?>" data-hero-form="10">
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
		<?php dns_v4_form( array( 'place' => 'hero' ) ); ?>
	</div>
</div>
