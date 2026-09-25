<?php
/**
 * Inner page title band.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_title   = isset( $args['title'] ) ? $args['title'] : get_the_title();
$lumina_eyebrow = isset( $args['eyebrow'] ) ? $args['eyebrow'] : '';
$lumina_text    = isset( $args['text'] ) ? $args['text'] : '';
$lumina_align   = isset( $args['align'] ) ? $args['align'] : 'left';
?>
<section class="relative isolate overflow-hidden bg-surface">
	<div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.14),transparent_65%)]"></div>
	<div class="container-x py-12 sm:py-16 lg:py-20 <?php echo 'center' === $lumina_align ? 'text-center' : ''; ?>">
		<?php if ( function_exists( 'woocommerce_breadcrumb' ) && ! is_front_page() && empty( $args['no_crumbs'] ) ) : ?>
			<div class="mb-5 <?php echo 'center' === $lumina_align ? 'flex justify-center' : ''; ?>"><?php woocommerce_breadcrumb(); ?></div>
		<?php endif; ?>
		<?php if ( $lumina_eyebrow ) : ?>
			<p class="eyebrow text-primary"><?php echo esc_html( $lumina_eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="mt-2 max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-ink text-balance sm:text-5xl lg:text-6xl <?php echo 'center' === $lumina_align ? 'mx-auto' : ''; ?>"><?php echo wp_kses_post( $lumina_title ); ?></h1>
		<?php if ( $lumina_text ) : ?>
			<div class="mt-5 max-w-2xl text-lg leading-relaxed text-ink/65 <?php echo 'center' === $lumina_align ? 'mx-auto' : ''; ?>"><?php echo wp_kses_post( $lumina_text ); ?></div>
		<?php endif; ?>
	</div>
</section>
