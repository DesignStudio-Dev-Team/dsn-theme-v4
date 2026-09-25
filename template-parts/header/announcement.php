<?php
/**
 * Promotion bar — uses the site's existing notification bars (dates,
 * colors, links) and rotates between active ones.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

$lumina_today = current_time( 'Y-m-d' );
$lumina_bars  = array();
foreach ( (array) lumina_legacy( 'notification_bars', array() ) as $lumina_bar ) {
	if ( empty( $lumina_bar['enabled'] ) || empty( $lumina_bar['message'] ) ) {
		continue;
	}
	if ( ! empty( $lumina_bar['start_date'] ) && $lumina_today < $lumina_bar['start_date'] ) {
		continue;
	}
	if ( ! empty( $lumina_bar['end_date'] ) && $lumina_today > $lumina_bar['end_date'] ) {
		continue;
	}
	$lumina_bars[] = $lumina_bar;
}
if ( ! $lumina_bars || ! lumina_legacy( 'notifications_enabled', 1 ) ) {
	return;
}
$lumina_first = $lumina_bars[0];
$lumina_bg    = ! empty( $lumina_first['bg_color'] ) ? $lumina_first['bg_color'] : '';
if ( ! empty( $lumina_first['bg_type'] ) && 'gradient' === $lumina_first['bg_type'] && ! empty( $lumina_first['gradient_color_1'] ) ) {
	$lumina_bg = 'linear-gradient(to ' . ( ! empty( $lumina_first['gradient_direction'] ) ? $lumina_first['gradient_direction'] : 'right' ) . ',' . $lumina_first['gradient_color_1'] . ',' . ( $lumina_first['gradient_color_2'] ? $lumina_first['gradient_color_2'] : $lumina_first['gradient_color_1'] ) . ')';
}
?>
<div class="announce relative z-50 overflow-hidden bg-ink text-white" data-announce style="<?php echo $lumina_bg ? 'background:' . esc_attr( $lumina_bg ) : ''; ?>" role="region" aria-label="<?php esc_attr_e( 'Promotions', 'lumina' ); ?>">
	<div class="container-x relative flex min-h-[40px] items-center justify-center py-2 pr-10 text-center text-[13px] sm:text-sm">
		<?php foreach ( $lumina_bars as $lumina_i => $lumina_bar ) : ?>
			<p class="announce__item flex flex-wrap items-center justify-center gap-x-3 gap-y-1 <?php echo $lumina_i ? 'hidden' : ''; ?>" data-announce-item style="<?php echo ! empty( $lumina_bar['text_color'] ) ? 'color:' . esc_attr( $lumina_bar['text_color'] ) : ''; ?>">
				<span class="font-medium tracking-wide"><?php echo esc_html( $lumina_bar['message'] ); ?></span>
				<?php if ( ! empty( $lumina_bar['link_text'] ) && ! empty( $lumina_bar['link_url'] ) ) : ?>
					<?php if ( ! empty( $lumina_bar['link_as_button'] ) ) : ?>
						<a href="<?php echo esc_url( $lumina_bar['link_url'] ); ?>" class="rounded-btn px-3 py-1 text-xs font-bold uppercase tracking-wider shadow-sm transition hover:brightness-110" style="background:<?php echo esc_attr( $lumina_bar['button_color'] ? $lumina_bar['button_color'] : 'rgb(var(--c-accent))' ); ?>;color:<?php echo esc_attr( $lumina_bar['button_text_color'] ? $lumina_bar['button_text_color'] : '#fff' ); ?>"><?php echo esc_html( $lumina_bar['link_text'] ); ?></a>
					<?php else : ?>
						<a href="<?php echo esc_url( $lumina_bar['link_url'] ); ?>" class="inline-flex items-center gap-1 font-semibold underline decoration-white/40 underline-offset-4 hover:decoration-white"><?php echo esc_html( $lumina_bar['link_text'] ); ?><?php lumina_the_icon( 'arrow', 'h-3.5 w-3.5' ); ?></a>
					<?php endif; ?>
				<?php endif; ?>
			</p>
		<?php endforeach; ?>
		<?php if ( lumina_legacy( 'notifications_dismissible', 1 ) ) : ?>
			<button type="button" class="absolute right-2 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-full text-white/70 hover:bg-white/10 hover:text-white" data-announce-close aria-label="<?php esc_attr_e( 'Dismiss', 'lumina' ); ?>"><?php lumina_the_icon( 'close', 'h-4 w-4' ); ?></button>
		<?php endif; ?>
	</div>
</div>
