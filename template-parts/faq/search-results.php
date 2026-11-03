<?php
/**
 * FAQ landing page search results (?q=), grouped by product line, with the
 * company questions last. Rendered on the server, so search works without
 * JavaScript. Used by both landing layouts.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_q       = dns_v4_faq_query();
$dns_v4_url     = get_post_type_archive_link( DNS_V4_FAQ_CPT );
$dns_v4_company = dns_v4_faq_company();
$dns_v4_groups  = dns_v4_faq_group( dns_v4_faq_search( dns_v4_faq_landing_posts(), $dns_v4_q ), array_merge( dns_v4_faq_lines(), $dns_v4_company ? array( $dns_v4_company ) : array() ) );
$dns_v4_n       = 0;
foreach ( $dns_v4_groups as $dns_v4_g ) {
	$dns_v4_n += count( $dns_v4_g['faqs'] );
}
$dns_v4_back = remove_query_arg( 'q' );
?>
<section class="section pt-12 sm:pt-14">
	<div class="container-x mx-auto max-w-4xl">
		<div class="mb-10 flex flex-wrap items-baseline justify-between gap-3">
			<h2 class="font-display text-2xl text-ink sm:text-3xl" aria-live="polite">
				<?php
				/* translators: 1: number of FAQs, 2: search text */
				echo esc_html( sprintf( _n( '%1$d answer for “%2$s”', '%1$d answers for “%2$s”', $dns_v4_n, 'dns-theme-v4' ), $dns_v4_n, $dns_v4_q ) );
				?>
			</h2>
			<a class="text-sm font-semibold text-action hover:underline" href="<?php echo esc_url( $dns_v4_back ); ?>"><?php esc_html_e( 'Clear search', 'dns-theme-v4' ); ?></a>
		</div>

		<?php foreach ( $dns_v4_groups as $dns_v4_g ) : ?>
			<section class="mb-20 last-of-type:mb-0">
				<header class="mb-6 flex items-center justify-between gap-4">
					<h3 class="flex items-center gap-3 font-display text-2xl text-ink">
						<span class="grid h-10 w-10 place-items-center rounded-card bg-primary/10 text-primary"><?php dns_v4_the_icon( dns_v4_faq_icon( $dns_v4_g['term'] ), 'h-5 w-5' ); ?></span>
						<?php echo esc_html( $dns_v4_g['term']->name ); ?>
					</h3>
					<a class="shrink-0 text-sm font-semibold text-action hover:underline" href="<?php echo esc_url( add_query_arg( 'q', rawurlencode( $dns_v4_q ), get_term_link( $dns_v4_g['term'] ) ) ); ?>"><?php esc_html_e( 'Search only here', 'dns-theme-v4' ); ?></a>
				</header>
				<?php dns_v4_faq_render_items( $dns_v4_g['faqs'] ); ?>
			</section>
		<?php endforeach; ?>

		<?php if ( ! $dns_v4_n ) : ?>
			<div class="rounded-card border border-dashed border-ink/20 p-10 text-center">
				<p class="font-display text-2xl text-ink"><?php esc_html_e( 'No matching questions', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 text-ink/60"><?php esc_html_e( 'Try a different word, or ask us directly — we’ll reply fast.', 'dns-theme-v4' ); ?></p>
				<div class="mt-5"><?php echo dns_v4_quote_button( __( 'Ask our team', 'dns-theme-v4' ), 'btn btn-accent', array( 'title' => __( 'Ask our team', 'dns-theme-v4' ), 'source' => 'faq-search' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</div>
		<?php endif; ?>
	</div>
</section>
