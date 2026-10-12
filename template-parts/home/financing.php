<?php
/**
 * Home: financing calculator.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
if ( ! lumina_opt( 'financing_enabled' ) ) {
	return;
}
$lumina_price  = max( 2000, (int) lumina_opt( 'financing_price' ) );
$lumina_months = (int) lumina_opt( 'financing_months' );
?>
<section class="section bg-white" id="financing">
	<div class="container-x grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
		<div>
			<?php lumina_section_heading( __( 'Financing', 'lumina' ), lumina_opt( 'financing_title' ), lumina_opt( 'financing_text' ), 'left' ); ?>
			<div class="reveal mt-8 flex flex-col gap-3 sm:flex-row">
				<?php echo lumina_quote_button( __( 'Get pre-qualified', 'lumina' ), 'btn btn-accent btn-lg', array( 'source' => 'financing', 'interest' => lumina_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( lumina_opt( 'phone' ) ) : ?>
					<a href="<?php echo esc_url( lumina_tel() ); ?>" class="btn btn-outline btn-lg" data-track="call"><?php lumina_the_icon( 'phone', 'h-5 w-5' ); ?><?php esc_html_e( 'Talk it through', 'lumina' ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="reveal rounded-card bg-surface p-6 ring-1 ring-ink/5 sm:p-9" data-finance style="--d:120ms">
			<div class="flex items-baseline justify-between gap-4">
				<label for="fin-price" class="font-semibold text-ink"><?php esc_html_e( 'Hot tub price', 'lumina' ); ?></label>
				<output class="font-display text-2xl text-ink" data-finance-price-out><?php echo esc_html( lumina_money( $lumina_price ) ); ?></output>
			</div>
			<input id="fin-price" type="range" min="4000" max="25000" step="500" value="<?php echo esc_attr( $lumina_price ); ?>" class="range mt-4 w-full" data-finance-price>
			<div class="mt-1 flex justify-between text-xs text-ink/45"><span><?php echo esc_html( lumina_money( 4000 ) ); ?></span><span><?php echo esc_html( lumina_money( 25000 ) ); ?></span></div>

			<p class="mt-7 font-semibold text-ink"><?php esc_html_e( 'Term', 'lumina' ); ?></p>
			<div class="mt-3 grid grid-cols-4 gap-2">
				<?php foreach ( array_unique( array( 36, 60, 84, $lumina_months ) ) as $lumina_m ) : ?>
					<label class="choice choice--block"><input type="radio" name="fin-term" value="<?php echo esc_attr( $lumina_m ); ?>" data-finance-term <?php checked( $lumina_m, $lumina_months ); ?>><span><?php echo esc_html( $lumina_m ); ?> <?php esc_html_e( 'mo', 'lumina' ); ?></span></label>
				<?php endforeach; ?>
			</div>

			<div class="mt-8 rounded-card bg-ink p-6 text-center text-white">
				<p class="text-sm uppercase tracking-[.2em] text-white/60"><?php esc_html_e( 'Estimated monthly', 'lumina' ); ?></p>
				<p class="mt-2 font-display text-5xl sm:text-6xl"><span data-finance-out>$0</span><span class="text-xl text-white/60">/<?php esc_html_e( 'mo', 'lumina' ); ?></span></p>
				<p class="mt-2 text-xs text-white/55"><?php echo esc_html( sprintf( /* translators: %s APR */ __( 'at %s%% APR', 'lumina' ), lumina_opt( 'financing_apr' ) ) ); ?> · <?php echo esc_html( lumina_opt( 'financing_disclaimer' ) ); ?></p>
			</div>
		</div>
	</div>
</section>
