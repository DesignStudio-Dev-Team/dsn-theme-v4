<?php
/**
 * Inner page title band.
 *
 * Args: title, text, align (left|center), no_crumbs, compact (tighter band: the title and the
 * intro side by side on large screens, used by the E-Store page).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_title   = isset( $args['title'] ) ? $args['title'] : get_the_title();
$dns_v4_text    = isset( $args['text'] ) ? $args['text'] : '';
$dns_v4_align   = isset( $args['align'] ) ? $args['align'] : 'left';
$dns_v4_compact = ! empty( $args['compact'] );
$dns_v4_center  = 'center' === $dns_v4_align;
?>
<section class="<?php echo esc_attr( dns_v4_banner_class( 'light' ) ); ?>">
	<?php dns_v4_banner_fx(); ?>
	<div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.14),transparent_65%)]"></div>
	<?php if ( $dns_v4_compact ) : ?>
		<?php // Tight band: path and title on the left, the intro on the right, both centred on one line. ?>
		<div class="container-x grid items-center gap-x-12 gap-y-2 py-5 sm:py-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]">
			<div class="min-w-0">
				<?php if ( function_exists( 'woocommerce_breadcrumb' ) && ! is_front_page() && empty( $args['no_crumbs'] ) ) : ?>
					<div class="mb-2"><?php woocommerce_breadcrumb(); ?></div>
				<?php endif; ?>
				<h1 class="font-display text-3xl leading-[1.05] tracking-tight text-ink text-balance sm:text-4xl lg:text-5xl"><?php echo wp_kses_post( $dns_v4_title ); ?></h1>
			</div>
			<?php if ( $dns_v4_text ) : ?>
				<div class="banner-col max-w-2xl text-base leading-relaxed text-ink/65 text-pretty sm:text-lg lg:pl-10"><?php echo wp_kses_post( $dns_v4_text ); ?></div>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<div class="container-x py-12 sm:py-16 lg:py-20 <?php echo $dns_v4_center ? 'text-center' : ''; ?>">
			<?php if ( function_exists( 'woocommerce_breadcrumb' ) && ! is_front_page() && empty( $args['no_crumbs'] ) ) : ?>
				<div class="mb-5 <?php echo $dns_v4_center ? 'flex justify-center' : ''; ?>"><?php woocommerce_breadcrumb(); ?></div>
			<?php endif; ?>
			<h1 class="max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-ink text-balance sm:text-5xl lg:text-6xl <?php echo $dns_v4_center ? 'mx-auto' : ''; ?>"><?php echo wp_kses_post( $dns_v4_title ); ?></h1>
			<?php if ( $dns_v4_text ) : ?>
				<div class="mt-5 max-w-2xl text-lg leading-relaxed text-ink/65 <?php echo $dns_v4_center ? 'mx-auto' : ''; ?>"><?php echo wp_kses_post( $dns_v4_text ); ?></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
