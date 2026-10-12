<?php
/**
 * Home: testimonials.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_items = array_values( array_filter( (array) dns_v4_opt( 'testimonials' ), function ( $t ) {
	return ! empty( $t['quote'] );
} ) );
if ( ! $dns_v4_items ) {
	return;
}
?>
<section class="section overflow-hidden bg-surface">
	<div class="container-x">
		<?php dns_v4_section_heading( __( 'Owner stories', 'dns-theme-v4' ), __( 'Neighbors who made the switch.', 'dns-theme-v4' ) ); ?>
		<ul class="no-scrollbar -mx-4 mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-2 lg:mx-0 lg:grid lg:grid-cols-3 lg:overflow-visible lg:px-0">
			<?php foreach ( $dns_v4_items as $dns_v4_i => $dns_v4_t ) : ?>
				<li class="reveal w-[85%] shrink-0 snap-center sm:w-[60%] lg:w-auto" style="--d:<?php echo (int) $dns_v4_i * 90; ?>ms">
					<figure class="flex h-full flex-col rounded-card bg-white p-7 shadow-soft ring-1 ring-ink/5 sm:p-8">
						<?php dns_v4_the_icon( 'quote', 'h-8 w-8 text-accent/80', 1.25 ); ?>
						<p class="mt-2 flex gap-0.5 text-accent" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'dns-theme-v4' ); ?>"><?php for ( $dns_v4_s = 0; $dns_v4_s < 5; $dns_v4_s++ ) { dns_v4_the_icon( 'star', 'h-4 w-4 fill-current', 1 ); } ?></p>
						<blockquote class="mt-5 flex-1 font-display text-xl leading-relaxed text-ink">“<?php echo esc_html( $dns_v4_t['quote'] ); ?>”</blockquote>
						<figcaption class="mt-6 flex items-center gap-3 border-t border-ink/5 pt-5">
							<span class="grid h-11 w-11 place-items-center rounded-full bg-primary text-sm font-bold text-white"><?php echo esc_html( mb_substr( $dns_v4_t['name'], 0, 1 ) ); ?></span>
							<span><strong class="block text-ink"><?php echo esc_html( $dns_v4_t['name'] ); ?></strong><span class="text-sm text-ink/55"><?php echo esc_html( $dns_v4_t['meta'] ); ?></span></span>
						</figcaption>
					</figure>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
