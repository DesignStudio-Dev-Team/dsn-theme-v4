<?php
/**
 * Home: owner stories / testimonials (section key `testimonials`).
 *
 * With the Portfolio on (DesignStudio v4 Options → Content Types), 3 random
 * published stories: a small photo the quote wraps around, the customer,
 * product and town, linking to the full story. Fewer than 3 stories are
 * topped up with the Testimonials list (Homepage content), so the block is
 * never empty. Headline and intro: Homepage content → Testimonials.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_stories = array_map( 'dns_v4_story', dns_v4_portfolio_stories( 3 ) );
$dns_v4_items   = $dns_v4_stories;
if ( count( $dns_v4_items ) < 3 ) {
	$dns_v4_quotes = array_filter(
		(array) dns_v4_opt( 'testimonials' ),
		function ( $t ) {
			return ! empty( $t['quote'] );
		}
	);
	foreach ( array_slice( array_values( $dns_v4_quotes ), 0, 3 - count( $dns_v4_items ) ) as $dns_v4_t ) {
		$dns_v4_items[] = array(
			'excerpt' => $dns_v4_t['quote'],
			'name'    => $dns_v4_t['name'],
			'meta'    => isset( $dns_v4_t['meta'] ) ? $dns_v4_t['meta'] : '',
		);
	}
}
if ( ! $dns_v4_items ) {
	return;
}
$dns_v4_share = dns_v4_portfolio_enabled() ? dns_v4_portfolio_share_url() : '';
?>
<section class="section overflow-hidden bg-surface">
	<div class="container-x">
		<div class="reveal mx-auto max-w-4xl text-center">
			<p class="eyebrow text-primary"><?php echo esc_html( dns_v4_portfolio_enabled() ? dns_v4_portfolio_label() : __( 'Owner stories', 'dns-theme-v4' ) ); ?></p>
			<h2 class="mt-3 font-display text-3xl leading-tight tracking-tight text-ink text-balance sm:text-4xl lg:text-5xl"><?php echo esc_html( dns_v4_opt( 'stories_title' ) ); ?></h2>
			<?php if ( dns_v4_opt( 'stories_text' ) ) : ?>
				<p class="mx-auto mt-4 max-w-2xl text-lg leading-relaxed text-ink/65"><?php echo esc_html( dns_v4_opt( 'stories_text' ) ); ?></p>
			<?php endif; ?>
		</div>
		<ul class="no-scrollbar -mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-2 lg:mx-0 lg:grid lg:grid-cols-3 lg:overflow-visible lg:px-0">
			<?php foreach ( $dns_v4_items as $dns_v4_i => $dns_v4_s ) : ?>
				<li class="reveal w-[85%] shrink-0 snap-center sm:w-[60%] lg:w-auto" style="--d:<?php echo (int) $dns_v4_i * 90; ?>ms">
					<?php get_template_part( 'template-parts/portfolio/card', null, array( 'story' => $dns_v4_s ) ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $dns_v4_stories || $dns_v4_share ) : ?>
			<p class="mt-10 flex flex-wrap justify-center gap-x-8 gap-y-3">
				<?php if ( $dns_v4_stories ) : ?>
					<a class="inline-flex items-center gap-1.5 font-semibold text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_PORTFOLIO_CPT ) ); ?>">
						<?php /* translators: %s: portfolio name, e.g. Owner Stories */ echo esc_html( sprintf( __( 'See all %s', 'dns-theme-v4' ), dns_v4_portfolio_label() ) ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?>
					</a>
				<?php endif; ?>
				<?php if ( $dns_v4_share ) : ?>
					<a class="inline-flex items-center gap-1.5 font-semibold text-action hover:underline" href="<?php echo esc_url( $dns_v4_share ); ?>"><?php esc_html_e( 'Share your own story', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</section>
