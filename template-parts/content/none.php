<?php
/**
 * Nothing found.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="mx-auto max-w-xl py-10 text-center">
	<div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( 'search', 'h-7 w-7' ); ?></div>
	<h2 class="mt-5 font-display text-3xl text-ink"><?php esc_html_e( 'Nothing here yet', 'dns-theme-v4' ); ?></h2>
	<p class="mt-3 text-ink/60"><?php esc_html_e( 'Try a different search, or let us help you directly — we answer fast.', 'dns-theme-v4' ); ?></p>
	<div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
		<?php echo dns_v4_quote_button( __( 'Ask an expert', 'dns-theme-v4' ), 'btn btn-accent', array( 'source' => 'no-results' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Back to home', 'dns-theme-v4' ); ?></a>
	</div>
</div>
