<?php
/**
 * Home: showrooms / visit us.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_locations = dns_v4_locations();
$dns_v4_hours     = array_filter( array_map( 'trim', explode( "\n", (string) dns_v4_opt( 'hours' ) ) ) );
$dns_v4_slides    = (array) dns_v4_opt( 'hero_slides' );
$dns_v4_img       = ! empty( $dns_v4_slides[0]['image'] ) ? (int) $dns_v4_slides[0]['image'] : (int) dns_v4_opt( 'hero_image' );
?>
<section class="section bg-white" id="showrooms">
	<div class="container-x">
		<div class="grid gap-12 lg:grid-cols-[1fr_1.1fr] lg:gap-16">
			<div>
				<?php dns_v4_section_heading( __( 'Visit us', 'dns-theme-v4' ), __( 'Come visit us — we’re right here in town.', 'dns-theme-v4' ), __( 'Sit in the seats, compare models and ask all your questions. We’re a locally owned team, not a big-box store, and we’ll help you find the right fit and a payment plan to match.', 'dns-theme-v4' ), 'left' ); ?>

				<div class="reveal mt-8 grid gap-6 sm:grid-cols-2">
					<?php if ( $dns_v4_hours ) : ?>
						<div>
							<p class="flex items-center gap-2 font-semibold text-ink"><?php dns_v4_the_icon( 'clock', 'h-5 w-5 text-primary' ); ?><?php esc_html_e( 'Showroom hours', 'dns-theme-v4' ); ?></p>
							<ul class="mt-3 space-y-1 text-ink/65">
								<?php foreach ( $dns_v4_hours as $dns_v4_h ) : ?>
									<li><?php echo esc_html( $dns_v4_h ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
					<div>
						<p class="flex items-center gap-2 font-semibold text-ink"><?php dns_v4_the_icon( 'phone', 'h-5 w-5 text-primary' ); ?><?php esc_html_e( 'Talk to us', 'dns-theme-v4' ); ?></p>
						<p class="mt-3 text-ink/65">
							<?php if ( dns_v4_opt( 'phone' ) ) : ?>
								<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="text-lg font-semibold text-action hover:underline" data-track="call"><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a><br>
							<?php endif; ?>
							<?php if ( dns_v4_opt( 'email' ) ) : ?>
								<a href="mailto:<?php echo esc_attr( dns_v4_opt( 'email' ) ); ?>" class="text-action hover:underline"><?php echo esc_html( dns_v4_opt( 'email' ) ); ?></a>
							<?php endif; ?>
						</p>
					</div>
				</div>

				<div class="mt-8 space-y-3">
					<?php foreach ( $dns_v4_locations as $dns_v4_i => $dns_v4_loc ) : ?>
						<div class="reveal flex flex-col gap-4 rounded-card border border-ink/10 p-5 transition hover:border-primary/40 hover:shadow-soft sm:flex-row sm:items-center sm:justify-between" style="--d:<?php echo (int) $dns_v4_i * 70; ?>ms">
							<div class="flex items-start gap-4">
								<span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( 'pin', 'h-5 w-5' ); ?></span>
								<div>
									<p class="font-display text-lg text-ink"><?php echo esc_html( $dns_v4_loc['name'] ); ?></p>
									<p class="text-sm text-ink/60"><?php echo esc_html( trim( $dns_v4_loc['line1'] . ', ' . $dns_v4_loc['line2'], ', ' ) ); ?></p>
								</div>
							</div>
							<div class="flex shrink-0 gap-2">
								<?php if ( $dns_v4_loc['phone'] ) : ?>
									<a href="<?php echo esc_url( dns_v4_tel( $dns_v4_loc['phone'] ) ); ?>" class="icon-btn border border-ink/10" aria-label="<?php echo esc_attr( sprintf( /* translators: %s location */ __( 'Call %s', 'dns-theme-v4' ), $dns_v4_loc['name'] ) ); ?>" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?></a>
								<?php endif; ?>
								<a href="<?php echo esc_url( $dns_v4_loc['map'] ); ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm"><?php esc_html_e( 'Directions', 'dns-theme-v4' ); ?></a>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="reveal relative min-h-[420px] overflow-hidden rounded-card bg-ink" style="--d:120ms">
				<?php echo dns_v4_img( $dns_v4_img, 'large', array( 'class' => 'absolute inset-0 h-full w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/30 to-transparent"></div>
				<div class="absolute inset-x-0 bottom-0 p-6 text-white sm:p-10">
					<p class="eyebrow text-accent"><?php esc_html_e( 'Shop local', 'dns-theme-v4' ); ?></p>
					<p class="mt-2 font-display text-3xl leading-tight sm:text-4xl"><?php esc_html_e( 'Support a local business. Get a team for life.', 'dns-theme-v4' ); ?></p>
					<p class="mt-3 max-w-md text-white/75"><?php esc_html_e( 'Big-box stores sell you a box. We help you choose, sort out financing, then deliver, set up and service your spa for years — an investment in your family’s happiness.', 'dns-theme-v4' ); ?></p>
					<?php echo dns_v4_quote_button( '', 'btn btn-accent btn-lg mt-6', array( 'source' => 'showrooms', 'interest' => dns_v4_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
		</div>
	</div>
</section>
