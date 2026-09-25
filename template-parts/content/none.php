<?php
/**
 * Nothing found.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="mx-auto max-w-xl py-10 text-center">
	<div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-primary/10 text-primary"><?php lumina_the_icon( 'search', 'h-7 w-7' ); ?></div>
	<h2 class="mt-5 font-display text-3xl text-ink"><?php esc_html_e( 'Nothing here yet', 'lumina' ); ?></h2>
	<p class="mt-3 text-ink/60"><?php esc_html_e( 'Try a different search, or let us help you directly — we answer fast.', 'lumina' ); ?></p>
	<div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
		<?php echo lumina_quote_button( __( 'Ask an expert', 'lumina' ), 'btn btn-accent', array( 'source' => 'no-results' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Back to home', 'lumina' ); ?></a>
	</div>
</div>
