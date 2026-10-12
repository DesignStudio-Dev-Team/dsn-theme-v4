<?php
/**
 * Promotion bar — uses the site's existing notification bars (dates,
 * colors, links) and rotates between active ones.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_today = current_time( 'Y-m-d' );
$dns_v4_bars  = array();
foreach ( (array) dns_v4_legacy( 'notification_bars', array() ) as $dns_v4_bar ) {
	if ( empty( $dns_v4_bar['enabled'] ) || empty( $dns_v4_bar['message'] ) ) {
		continue;
	}
	if ( ! empty( $dns_v4_bar['start_date'] ) && $dns_v4_today < $dns_v4_bar['start_date'] ) {
		continue;
	}
	if ( ! empty( $dns_v4_bar['end_date'] ) && $dns_v4_today > $dns_v4_bar['end_date'] ) {
		continue;
	}
	$dns_v4_bars[] = $dns_v4_bar;
}
if ( ! $dns_v4_bars || ! dns_v4_legacy( 'notifications_enabled', 1 ) ) {
	return;
}
$dns_v4_first = $dns_v4_bars[0];
$dns_v4_bg    = ! empty( $dns_v4_first['bg_color'] ) ? $dns_v4_first['bg_color'] : '';
if ( ! empty( $dns_v4_first['bg_type'] ) && 'gradient' === $dns_v4_first['bg_type'] && ! empty( $dns_v4_first['gradient_color_1'] ) ) {
	$dns_v4_bg = 'linear-gradient(to ' . ( ! empty( $dns_v4_first['gradient_direction'] ) ? $dns_v4_first['gradient_direction'] : 'right' ) . ',' . $dns_v4_first['gradient_color_1'] . ',' . ( $dns_v4_first['gradient_color_2'] ? $dns_v4_first['gradient_color_2'] : $dns_v4_first['gradient_color_1'] ) . ')';
}
?>
<div class="announce relative z-50 overflow-hidden bg-ink text-white" data-announce style="<?php echo $dns_v4_bg ? 'background:' . esc_attr( $dns_v4_bg ) : ''; ?>" role="region" aria-label="<?php esc_attr_e( 'Promotions', 'dns-theme-v4' ); ?>">
	<div class="container-x relative flex min-h-[40px] items-center justify-center py-2 pr-10 text-center text-[13px] sm:text-sm">
		<?php foreach ( $dns_v4_bars as $dns_v4_i => $dns_v4_bar ) : ?>
			<p class="announce__item flex flex-wrap items-center justify-center gap-x-3 gap-y-1 <?php echo $dns_v4_i ? 'hidden' : ''; ?>" data-announce-item style="<?php echo ! empty( $dns_v4_bar['text_color'] ) ? 'color:' . esc_attr( $dns_v4_bar['text_color'] ) : ''; ?>">
				<span class="font-medium tracking-wide"><?php echo esc_html( $dns_v4_bar['message'] ); ?></span>
				<?php if ( ! empty( $dns_v4_bar['link_text'] ) && ! empty( $dns_v4_bar['link_url'] ) ) : ?>
					<?php if ( ! empty( $dns_v4_bar['link_as_button'] ) ) : ?>
						<a href="<?php echo esc_url( $dns_v4_bar['link_url'] ); ?>" class="rounded-btn px-3 py-1 text-xs font-bold uppercase tracking-wider shadow-sm transition hover:brightness-110" style="background:<?php echo esc_attr( $dns_v4_bar['button_color'] ? $dns_v4_bar['button_color'] : 'rgb(var(--c-accent))' ); ?>;color:<?php echo esc_attr( $dns_v4_bar['button_text_color'] ? $dns_v4_bar['button_text_color'] : '#fff' ); ?>"><?php echo esc_html( $dns_v4_bar['link_text'] ); ?></a>
					<?php else : ?>
						<a href="<?php echo esc_url( $dns_v4_bar['link_url'] ); ?>" class="inline-flex items-center gap-1 font-semibold underline decoration-white/40 underline-offset-4 hover:decoration-white"><?php echo esc_html( $dns_v4_bar['link_text'] ); ?><?php dns_v4_the_icon( 'arrow', 'h-3.5 w-3.5' ); ?></a>
					<?php endif; ?>
				<?php endif; ?>
			</p>
		<?php endforeach; ?>
		<?php if ( dns_v4_legacy( 'notifications_dismissible', 1 ) ) : ?>
			<button type="button" class="absolute right-2 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-full text-white/70 hover:bg-white/10 hover:text-white" data-announce-close aria-label="<?php esc_attr_e( 'Dismiss', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-4 w-4' ); ?></button>
		<?php endif; ?>
	</div>
</div>
