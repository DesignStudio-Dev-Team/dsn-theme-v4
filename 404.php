<?php
/**
 * 404.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="relative isolate overflow-hidden bg-surface">
	<div class="container-x flex min-h-[70vh] flex-col items-center justify-center py-20 text-center">
		<p class="font-display text-[8rem] leading-none text-primary/15 before:content-[attr(data-n)] sm:text-[12rem]" data-n="404" aria-hidden="true"></p>
		<h1 class="-mt-6 font-display text-4xl text-ink sm:text-5xl"><?php esc_html_e( 'This page drifted away.', 'dns-theme-v4' ); ?></h1>
		<p class="mt-4 max-w-md text-lg text-ink/60"><?php esc_html_e( 'Let’s get you back to something relaxing.', 'dns-theme-v4' ); ?></p>
		<div class="mt-8 flex flex-col gap-3 sm:flex-row">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Back to home', 'dns-theme-v4' ); ?></a>
			<?php $dns_v4_hs = function_exists( 'dns_v4_cat' ) ? dns_v4_cat( 'hot-spring-spas' ) : null; ?>
			<?php if ( $dns_v4_hs ) : ?>
				<a href="<?php echo esc_url( get_term_link( $dns_v4_hs ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Browse hot tubs', 'dns-theme-v4' ); ?></a>
			<?php endif; ?>
			<?php echo dns_v4_quote_button( __( 'Ask an expert', 'dns-theme-v4' ), 'btn btn-accent', array( 'source' => '404' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>
<?php
get_footer();
