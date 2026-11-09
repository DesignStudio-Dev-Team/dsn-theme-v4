<?php
/**
 * Lead band at the foot of every Locations page: why shop local, and the
 * lead form.
 *
 * Args: source (lead source), title, text.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_source = isset( $args['source'] ) ? (string) $args['source'] : 'locations';
$dns_v4_title  = ! empty( $args['title'] ) ? (string) $args['title'] : __( 'Let’s find the right fit for your backyard.', 'dns-theme-v4' );
$dns_v4_text   = ! empty( $args['text'] ) ? (string) $args['text'] : __( 'Tell us a little about what you’re looking for. A member of our local team will get back to you with pricing, current promotions and financing options — no pressure, no obligation.', 'dns-theme-v4' );
$dns_v4_points = array(
	array( 'users', __( 'Locally owned', 'dns-theme-v4' ), __( 'A real team in your community, not a big-box store.', 'dns-theme-v4' ) ),
	array( 'dollar', __( 'Help with financing', 'dns-theme-v4' ), __( 'Flexible payment plans to fit your budget.', 'dns-theme-v4' ) ),
	array( 'wrench', __( 'Delivery & service', 'dns-theme-v4' ), __( 'We deliver, set up and look after your spa for years.', 'dns-theme-v4' ) ),
);
?>
<section class="section bg-surface" id="location-quote">
	<div class="container-x grid gap-12 lg:grid-cols-[1fr_1.05fr] lg:gap-16">
		<div>
			<?php dns_v4_section_heading( __( 'Shop local', 'dns-theme-v4' ), $dns_v4_title, $dns_v4_text, 'left' ); ?>
			<ul class="m-0 mt-8 grid list-none gap-5 p-0">
				<?php foreach ( $dns_v4_points as $dns_v4_i => $dns_v4_p ) : ?>
					<li class="reveal flex gap-4" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms">
						<span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( $dns_v4_p[0], 'h-5 w-5' ); ?></span>
						<span><span class="block font-semibold text-ink"><?php echo esc_html( $dns_v4_p[1] ); ?></span><span class="text-ink/65"><?php echo esc_html( $dns_v4_p[2] ); ?></span></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="reveal rounded-card bg-white p-6 shadow-soft ring-1 ring-ink/5 sm:p-8" style="--d:120ms">
			<?php dns_v4_lead_form( array( 'source' => $dns_v4_source ) ); ?>
		</div>
	</div>
</section>
