<?php
/**
 * Utility top bar: phone, showroom, hours, secondary links. The "Top bar —
 * left" and "Top bar — right" menus can have one level of dropdown.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
if ( ! dns_v4_opt( 'topbar' ) ) {
	return;
}
$dns_v4_tone  = isset( $args['tone'] ) ? $args['tone'] : 'dark';
$dns_v4_promo = dns_v4_opt( 'promo_bar_enabled' ) ? dns_v4_promo_slides() : array();
$dns_v4_hours = array_filter( array_map( 'trim', explode( "\n", (string) dns_v4_opt( 'hours' ) ) ) );
?>
<div class="topbar hidden border-b text-[13px] lg:block <?php echo 'light' === $dns_v4_tone ? 'border-white/15 text-white/80' : 'border-ink/5 bg-surface text-ink/70'; ?>">
	<div class="container-x flex h-10 items-center justify-between gap-6">
		<div class="flex items-center gap-6">
			<?php if ( dns_v4_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="inline-flex items-center gap-2 font-semibold text-action hover:underline" data-track="call">
					<?php dns_v4_the_icon( 'phone', 'h-3.5 w-3.5' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?>
				</a>
			<?php endif; ?>
			<?php if ( $dns_v4_promo ) : ?>
				<div class="promo-bar" data-promo-bar data-promo-interval="<?php echo esc_attr( max( 2, min( 60, (int) dns_v4_opt( 'promo_bar_interval' ) ) ) * 1000 ); ?>" aria-label="<?php esc_attr_e( 'Promotions', 'dns-theme-v4' ); ?>">
					<?php foreach ( $dns_v4_promo as $dns_v4_i => $dns_v4_slide ) : ?>
						<span class="promo-slide<?php echo 0 === $dns_v4_i ? ' is-active' : ''; ?>" data-promo-slide>
							<?php dns_v4_the_icon( $dns_v4_slide['icon'], 'h-3.5 w-3.5 shrink-0 text-accent' ); ?>
							<?php if ( $dns_v4_slide['link'] ) : ?>
								<a href="<?php echo esc_url( $dns_v4_slide['link'] ); ?>" class="font-semibold text-action hover:underline"><?php echo esc_html( $dns_v4_slide['text'] ); ?></a>
							<?php else : ?>
								<span><?php echo esc_html( $dns_v4_slide['text'] ); ?></span>
							<?php endif; ?>
						</span>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<?php if ( dns_v4_opt( 'address_line1' ) ) : ?>
					<a href="<?php echo esc_url( dns_v4_map_url() ); ?>" class="inline-flex items-center gap-2 text-action hover:underline" target="_blank" rel="noopener">
						<?php dns_v4_the_icon( 'pin', 'h-3.5 w-3.5' ); ?><?php echo esc_html( trim( dns_v4_opt( 'address_line1' ) . ', ' . dns_v4_opt( 'address_line2' ), ', ' ) ); ?>
					</a>
				<?php endif; ?>
				<?php if ( $dns_v4_hours ) : ?>
					<span class="hidden items-center gap-2 xl:inline-flex"><?php dns_v4_the_icon( 'clock', 'h-3.5 w-3.5' ); ?><?php echo esc_html( $dns_v4_hours[0] ); ?></span>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( has_nav_menu( 'top-bar-left' ) ) : ?>
				<nav aria-label="<?php esc_attr_e( 'Utility navigation, left', 'dns-theme-v4' ); ?>">
					<ul class="flex items-center gap-5"><?php dns_v4_utility_menu( 'top-bar-left', 'left' ); ?></ul>
				</nav>
			<?php endif; ?>
		</div>
		<div class="flex items-center gap-5">
			<ul class="flex items-center gap-5">
				<?php
				dns_v4_utility_menu(
					'top-bar-right',
					'right',
					array_filter(
						array(
							__( 'Financing', 'dns-theme-v4' ) => home_url( '/#financing' ),
							__( 'Service', 'dns-theme-v4' )   => home_url( '/#showrooms' ),
							__( 'Blog', 'dns-theme-v4' )      => get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '',
						)
					)
				);
				?>
				<?php foreach ( dns_v4_opt( 'topbar_social' ) ? dns_v4_socials() : array() as $dns_v4_net => $dns_v4_url ) : ?>
					<li class="hidden xl:block"><a href="<?php echo esc_url( $dns_v4_url ); ?>" target="_blank" rel="noopener" class="hover:text-accent" aria-label="<?php echo esc_attr( ucfirst( $dns_v4_net ) ); ?>"><?php dns_v4_the_icon( $dns_v4_net, 'h-3.5 w-3.5' ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</div>
