<?php
/**
 * Default page.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

$dns_v4_is_wc = function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() );

while ( have_posts() ) :
	the_post();
	if ( $dns_v4_is_wc ) :
		?>
		<section class="bg-surface">
			<div class="container-x py-10 sm:py-14">
				<?php if ( is_checkout() ) : ?>
					<ol class="mb-6 flex items-center gap-3 text-sm font-semibold text-ink/45">
						<li><a class="text-action hover:underline" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'dns-theme-v4' ); ?></a></li>
						<li aria-hidden="true">→</li>
						<li class="text-ink"><?php esc_html_e( 'Details & payment', 'dns-theme-v4' ); ?></li>
						<li aria-hidden="true">→</li>
						<li><?php esc_html_e( 'Confirmation', 'dns-theme-v4' ); ?></li>
					</ol>
				<?php endif; ?>
				<h1 class="font-display text-4xl tracking-tight text-ink sm:text-5xl"><?php the_title(); ?></h1>
				<?php if ( is_cart() || is_checkout() ) : ?>
					<p class="mt-3 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-ink/60">
						<span class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'shield', 'h-4 w-4 text-primary' ); ?><?php esc_html_e( 'Secure, encrypted checkout', 'dns-theme-v4' ); ?></span>
						<span class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'truck', 'h-4 w-4 text-primary' ); ?><?php esc_html_e( 'Fast local delivery or in-store pickup', 'dns-theme-v4' ); ?></span>
						<?php if ( dns_v4_opt( 'phone' ) ) : ?>
							<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="inline-flex items-center gap-2 text-action hover:underline"><?php dns_v4_the_icon( 'phone', 'h-4 w-4 text-primary' ); ?><?php echo esc_html( sprintf( /* translators: %s phone */ __( 'Questions? %s', 'dns-theme-v4' ), dns_v4_opt( 'phone' ) ) ); ?></a>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		</section>
		<section class="wc-page py-10 sm:py-14">
			<div class="container-x"><?php the_content(); ?></div>
		</section>
		<?php
	else :
		get_template_part( 'template-parts/content/page-hero', null, array( 'text' => has_excerpt() ? get_the_excerpt() : '' ) );
		?>
		<section class="section pt-12 sm:pt-16">
			<div class="container-x">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mx-auto mb-12 aspect-[16/7] max-w-6xl overflow-hidden rounded-card"><?php the_post_thumbnail( 'full', array( 'class' => 'h-full w-full object-cover' ) ); ?></div>
				<?php endif; ?>
				<div class="prose-dns-v4 mx-auto max-w-3xl"><?php the_content(); ?></div>
				<?php wp_link_pages(); ?>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
