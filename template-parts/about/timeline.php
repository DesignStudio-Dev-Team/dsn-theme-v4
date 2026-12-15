<?php
/**
 * About Us: the company timeline, oldest first. A line runs down the page with
 * the milestones alternating on either side from tablet width up.
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id    = isset( $args['id'] ) ? $args['id'] : 'about-timeline';
$dns_v4_items = dns_v4_about_rows( 'timeline', array( 'year', 'title' ) );
// Oldest first by the number in the year; equal years keep the order they were typed in.
$dns_v4_order = array();
foreach ( $dns_v4_items as $dns_v4_n => $dns_v4_item ) {
	$dns_v4_order[ $dns_v4_n ] = (int) preg_replace( '/\D/', '', isset( $dns_v4_item['year'] ) ? $dns_v4_item['year'] : '' );
}
asort( $dns_v4_order, SORT_NUMERIC );
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] overflow-hidden bg-ink text-white">
	<div class="container-x">
		<?php dns_v4_section_heading( dns_v4_about_title( 'timeline', __( 'How we got here', 'dns-theme-v4' ) ), (string) dns_v4_about( 'timeline_text' ), 'center', true ); ?>
		<ol class="about-tl relative m-0 mt-14 list-none p-0" data-timeline>
			<?php
			$dns_v4_pos = 0;
			foreach ( array_keys( $dns_v4_order ) as $dns_v4_n ) :
				$dns_v4_item = $dns_v4_items[ $dns_v4_n ];
				$dns_v4_odd  = 0 === $dns_v4_pos % 2;
				++$dns_v4_pos;
				?>
				<li class="about-tl__item reveal is-reached relative pb-12 pl-12 last:pb-0 lg:grid lg:grid-cols-2 lg:gap-x-24 lg:pl-0" data-timeline-item>
					<span class="about-tl__dot absolute left-0 top-2 h-6 w-6 rounded-full border-4 border-ink bg-accent ring-1 ring-white/30 lg:left-1/2 lg:-ml-3" aria-hidden="true"></span>
					<div class="about-tl__card <?php echo $dns_v4_odd ? 'lg:col-start-1' : 'lg:col-start-2'; ?>">
						<div class="rounded-card bg-white/[.06] p-6 ring-1 ring-white/15 transition duration-300 hover:-translate-y-1 hover:bg-white/[.1] <?php echo $dns_v4_odd ? 'lg:text-right' : ''; ?>">
							<?php if ( ! empty( $dns_v4_item['year'] ) ) : ?>
								<p class="font-display text-5xl leading-none text-accent sm:text-6xl"><?php echo esc_html( $dns_v4_item['year'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $dns_v4_item['title'] ) ) : ?>
								<h3 class="mt-3 font-display text-xl text-white sm:text-2xl"><?php echo esc_html( $dns_v4_item['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $dns_v4_item['text'] ) ) : ?>
								<p class="mt-2 text-white/75 text-pretty"><?php echo esc_html( $dns_v4_item['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $dns_v4_item['image'] ) ) : ?>
								<div class="about-shine mt-5 overflow-hidden rounded-card ring-1 ring-white/15 <?php echo $dns_v4_odd ? 'lg:ml-auto' : ''; ?>">
									<?php echo dns_v4_img( (int) $dns_v4_item['image'], 'dns-v4-card', array( 'class' => 'aspect-[16/9] w-full object-cover transition duration-700 hover:scale-105', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
