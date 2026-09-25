<?php
/**
 * 404.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="relative isolate overflow-hidden bg-surface">
	<div class="container-x flex min-h-[70vh] flex-col items-center justify-center py-20 text-center">
		<p class="font-display text-[8rem] leading-none text-primary/15 sm:text-[12rem]">404</p>
		<h1 class="-mt-6 font-display text-4xl text-ink sm:text-5xl"><?php esc_html_e( 'This page drifted away.', 'lumina' ); ?></h1>
		<p class="mt-4 max-w-md text-lg text-ink/60"><?php esc_html_e( 'Let’s get you back to something relaxing.', 'lumina' ); ?></p>
		<div class="mt-8 flex flex-col gap-3 sm:flex-row">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Back to home', 'lumina' ); ?></a>
			<?php $lumina_hs = function_exists( 'lumina_cat' ) ? lumina_cat( 'hot-spring-spas' ) : null; ?>
			<?php if ( $lumina_hs ) : ?>
				<a href="<?php echo esc_url( get_term_link( $lumina_hs ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Browse hot tubs', 'lumina' ); ?></a>
			<?php endif; ?>
			<?php echo lumina_quote_button( __( 'Ask an expert', 'lumina' ), 'btn btn-accent', array( 'source' => '404' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>
<?php
get_footer();
