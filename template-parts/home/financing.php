<?php
/**
 * Home: financing calculator.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
if ( ! dns_v4_opt( 'financing_enabled' ) ) {
	return;
}
$dns_v4_price  = max( 2000, (int) dns_v4_opt( 'financing_price' ) );
$dns_v4_months = (int) dns_v4_opt( 'financing_months' );
?>
<section class="section bg-white" id="financing">
	<div class="container-x grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
		<div>
			<?php dns_v4_section_heading( __( 'Financing', 'dns-theme-v4' ), dns_v4_opt( 'financing_title' ), dns_v4_opt( 'financing_text' ), 'left' ); ?>
			<div class="reveal mt-8 flex flex-col gap-3 sm:flex-row">
				<?php echo dns_v4_quote_button( __( 'Get pre-qualified', 'dns-theme-v4' ), 'btn btn-accent btn-lg', array( 'source' => 'financing', 'interest' => dns_v4_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( dns_v4_opt( 'phone' ) ) : ?>
					<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-outline btn-lg" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-5 w-5' ); ?><?php esc_html_e( 'Talk it through', 'dns-theme-v4' ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="reveal rounded-card bg-surface p-6 ring-1 ring-ink/5 sm:p-9" data-finance style="--d:120ms">
			<div class="flex items-baseline justify-between gap-4">
				<label for="fin-price" class="font-semibold text-ink"><?php esc_html_e( 'Hot tub price', 'dns-theme-v4' ); ?></label>
				<output class="font-display text-2xl text-ink" data-finance-price-out><?php echo esc_html( dns_v4_money( $dns_v4_price ) ); ?></output>
			</div>
			<input id="fin-price" type="range" min="4000" max="25000" step="500" value="<?php echo esc_attr( $dns_v4_price ); ?>" class="range mt-4 w-full" data-finance-price>
			<div class="mt-1 flex justify-between text-xs text-ink/45"><span><?php echo esc_html( dns_v4_money( 4000 ) ); ?></span><span><?php echo esc_html( dns_v4_money( 25000 ) ); ?></span></div>

			<p class="mt-7 font-semibold text-ink"><?php esc_html_e( 'Term', 'dns-theme-v4' ); ?></p>
			<div class="mt-3 grid grid-cols-4 gap-2">
				<?php foreach ( array_unique( array( 36, 60, 84, $dns_v4_months ) ) as $dns_v4_m ) : ?>
					<label class="choice choice--block"><input type="radio" name="fin-term" value="<?php echo esc_attr( $dns_v4_m ); ?>" data-finance-term <?php checked( $dns_v4_m, $dns_v4_months ); ?>><span><?php echo esc_html( $dns_v4_m ); ?> <?php esc_html_e( 'mo', 'dns-theme-v4' ); ?></span></label>
				<?php endforeach; ?>
			</div>

			<div class="mt-8 rounded-card bg-ink p-6 text-center text-white">
				<p class="text-sm uppercase tracking-[.2em] text-white/60"><?php esc_html_e( 'Estimated monthly', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 font-display text-5xl sm:text-6xl"><span data-finance-out>$0</span><span class="text-xl text-white/60">/<?php esc_html_e( 'mo', 'dns-theme-v4' ); ?></span></p>
				<p class="mt-2 text-xs text-white/55"><?php echo esc_html( sprintf( /* translators: %s APR */ __( 'at %s%% APR', 'dns-theme-v4' ), dns_v4_opt( 'financing_apr' ) ) ); ?> · <?php echo esc_html( dns_v4_opt( 'financing_disclaimer' ) ); ?></p>
			</div>
		</div>
	</div>
</section>
