<?php
/**
 * Popups: every popup meant for this page, in one box that plays them as a slider.
 * Hidden until assets/js/popups.js decides one is due (dates, how often, trigger);
 * that script also removes the slides that are not due for this visitor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_popups = dns_v4_popups_for_page();
if ( ! $dns_v4_popups ) {
	return;
}
$dns_v4_pos     = dns_v4_opt( 'popups_position' );
$dns_v4_pos     = in_array( $dns_v4_pos, array( 'center', 'right', 'left' ), true ) ? $dns_v4_pos : 'center';
$dns_v4_modal   = 'center' === $dns_v4_pos;
$dns_v4_preview = (bool) dns_v4_popup_preview_id();
?>
<div class="popups popups--<?php echo esc_attr( $dns_v4_pos ); ?>" data-popups data-now="<?php echo (int) time(); ?>" data-autoplay="<?php echo (int) dns_v4_opt( 'popups_autoplay' ); ?>" data-modal="<?php echo $dns_v4_modal ? '1' : '0'; ?>"<?php echo $dns_v4_preview ? ' data-preview' : ''; ?> role="dialog" aria-modal="<?php echo $dns_v4_modal ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( dns_v4_popups_label() ); ?>" hidden>
	<?php if ( $dns_v4_modal ) : ?>
		<div class="popups__backdrop" data-popups-close></div>
	<?php endif; ?>
	<div class="popups__panel" tabindex="-1">
		<button type="button" class="popups__close" data-popups-close aria-label="<?php esc_attr_e( 'Close', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-5 w-5' ); ?></button>
		<div class="popups__track" data-popups-track aria-live="off">
			<?php foreach ( $dns_v4_popups as $dns_v4_p ) : ?>
				<?php
				$dns_v4_form  = dns_v4_form_once( $dns_v4_p['form'] );
				$dns_v4_media = $dns_v4_p['image'] ? dns_v4_img( $dns_v4_p['image'], 'dns-v4-card', array( 'class' => 'popup__img', 'alt' => '' ) ) : '';
				$dns_v4_tid   = 'popup-title-' . (int) $dns_v4_p['id'];
				?>
				<section class="popup popup--<?php echo esc_attr( $dns_v4_p['style'] ); ?><?php echo $dns_v4_media ? ' popup--has-media' : ''; ?>"
					data-popup data-id="<?php echo (int) $dns_v4_p['id']; ?>" data-start="<?php echo (int) $dns_v4_p['start_ts']; ?>" data-end="<?php echo (int) $dns_v4_p['end_ts']; ?>"
					data-trigger="<?php echo esc_attr( $dns_v4_p['trigger'] ); ?>" data-value="<?php echo (int) $dns_v4_p['value']; ?>" data-freq="<?php echo esc_attr( $dns_v4_p['freq'] ); ?>" data-days="<?php echo (int) $dns_v4_p['days']; ?>" data-device="<?php echo esc_attr( $dns_v4_p['device'] ); ?>"
					role="group" aria-roledescription="<?php esc_attr_e( 'slide', 'dns-theme-v4' ); ?>"<?php echo '' !== trim( $dns_v4_p['title'] ) ? ' aria-labelledby="' . esc_attr( $dns_v4_tid ) . '"' : ' aria-label="' . esc_attr( dns_v4_popups_label( 'singular' ) ) . '"'; ?>>
					<?php if ( $dns_v4_media ) : ?>
						<div class="popup__media"><?php echo $dns_v4_media; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
					<div class="popup__body">
						<?php if ( '' !== $dns_v4_p['eyebrow'] ) : ?>
							<p class="eyebrow popup__eyebrow"><?php echo esc_html( $dns_v4_p['eyebrow'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== trim( $dns_v4_p['title'] ) ) : ?>
							<h2 id="<?php echo esc_attr( $dns_v4_tid ); ?>" class="popup__title"><?php echo esc_html( $dns_v4_p['title'] ); ?></h2>
						<?php endif; ?>
						<?php if ( '' !== trim( $dns_v4_p['text'] ) ) : ?>
							<div class="popup__text"><?php echo wp_kses_post( wpautop( $dns_v4_p['text'] ) ); ?></div>
						<?php endif; ?>
						<?php if ( '' !== $dns_v4_form ) : ?>
							<div class="dns-v4-gf dns-v4-form popup__form" data-form-place="popup"><?php echo $dns_v4_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcode's own output. ?></div>
						<?php endif; ?>
						<?php if ( '' !== $dns_v4_p['cta_text'] || '' !== $dns_v4_p['cta2_text'] ) : ?>
							<div class="popup__actions">
								<?php if ( '' !== $dns_v4_p['cta_text'] ) : ?>
									<?php if ( '' !== $dns_v4_p['cta_link'] ) : ?>
										<a class="btn btn-accent" href="<?php echo esc_url( $dns_v4_p['cta_link'] ); ?>" data-popup-cta><?php echo esc_html( $dns_v4_p['cta_text'] ); ?></a>
									<?php else : ?>
										<?php echo dns_v4_quote_button( $dns_v4_p['cta_text'], 'btn btn-accent', array( 'source' => 'popup-' . (int) $dns_v4_p['id'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php endif; ?>
								<?php endif; ?>
								<?php if ( '' !== $dns_v4_p['cta2_text'] && '' !== $dns_v4_p['cta2_link'] ) : ?>
									<a class="btn btn-outline" href="<?php echo esc_url( $dns_v4_p['cta2_link'] ); ?>" data-popup-cta><?php echo esc_html( $dns_v4_p['cta2_text'] ); ?></a>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				</section>
			<?php endforeach; ?>
		</div>
		<div class="popups__nav" data-popups-nav hidden>
			<button type="button" class="popups__arrow" data-popups-prev aria-label="<?php esc_attr_e( 'Previous', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow', 'h-4 w-4 rotate-180' ); ?></button>
			<div class="popups__dots" data-popups-dots></div>
			<span class="sr-only" data-popups-count></span>
			<button type="button" class="popups__arrow" data-popups-next aria-label="<?php esc_attr_e( 'Next', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></button>
			<button type="button" class="popups__arrow popups__pause" data-popups-pause aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause the slides', 'dns-theme-v4' ); ?>" hidden><span data-popups-ic-pause><?php dns_v4_the_icon( 'pause', 'h-4 w-4' ); ?></span><span data-popups-ic-play hidden><?php dns_v4_the_icon( 'play', 'h-4 w-4' ); ?></span></button>
		</div>
	</div>
</div>
