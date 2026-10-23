<?php
/**
 * Financing calculator block (homepage section, landing pages and the
 * [dns_v4_financing] shortcode).
 *
 * Product tabs set the "Amount financed" range; the term slider runs over
 * the configured terms; the APR comes from the default rate or an active
 * scheduled rate event. All math happens client-side from the JSON config.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
if ( ! dns_v4_opt( 'financing_enabled' ) && empty( $args['force'] ) ) {
	return;
}

$dns_v4_cfg      = dns_v4_finance_config();
$dns_v4_products = $dns_v4_cfg['products'];
$dns_v4_terms    = $dns_v4_cfg['terms'];
$dns_v4_first    = $dns_v4_products[0];
$dns_v4_term_i   = (int) array_search( $dns_v4_cfg['defaultTerm'], $dns_v4_terms, true );
$dns_v4_benefits = array_filter( array_map( 'trim', explode( "\n", (string) dns_v4_opt( 'financing_benefits' ) ) ) );
$dns_v4_uid      = wp_unique_id( 'fin-' );
$dns_v4_title    = ! empty( $args['title'] ) ? $args['title'] : dns_v4_opt( 'financing_title' );
$dns_v4_text     = ! empty( $args['text'] ) ? $args['text'] : dns_v4_opt( 'financing_text' );
$dns_v4_eyebrow  = ! empty( $args['eyebrow'] ) ? $args['eyebrow'] : dns_v4_opt( 'financing_eyebrow' );

// Never ship the retired "less than a night out" claim, even if it was saved earlier.
if ( false !== stripos( $dns_v4_title, 'night out' ) ) {
	$dns_v4_title = dns_v4_defaults()['financing_title'];
}

$dns_v4_year_label = function ( $months ) {
	return 0 === $months % 12 ? ( 12 === $months ? __( '1 yr', 'dns-theme-v4' ) : sprintf( /* translators: %d years */ __( '%d yrs', 'dns-theme-v4' ), $months / 12 ) ) : sprintf( /* translators: %d months */ __( '%d mo', 'dns-theme-v4' ), $months );
};
?>
<section class="section bg-white" id="financing">
	<div class="container-x grid items-center gap-12 lg:grid-cols-[.95fr_1.05fr] lg:gap-20">
		<div>
			<?php dns_v4_section_heading( $dns_v4_eyebrow, $dns_v4_title, $dns_v4_text, 'left' ); ?>
			<?php if ( $dns_v4_benefits ) : ?>
				<ul class="reveal mt-8 space-y-3.5">
					<?php foreach ( $dns_v4_benefits as $dns_v4_b ) : ?>
						<li class="flex items-start gap-3 text-ink/80"><span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( 'check', 'h-3.5 w-3.5', 2.5 ); ?></span><span><?php echo esc_html( $dns_v4_b ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<div class="reveal mt-9 flex flex-col gap-3 sm:flex-row">
				<?php echo dns_v4_quote_button( dns_v4_opt( 'financing_cta' ), 'btn btn-accent btn-lg', array( 'source' => 'financing', 'interest' => $dns_v4_first['interest'], 'title' => __( 'Let’s find a payment that fits', 'dns-theme-v4' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( dns_v4_opt( 'phone' ) ) : ?>
					<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-outline btn-lg" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-5 w-5' ); ?><?php esc_html_e( 'Talk it through', 'dns-theme-v4' ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<div class="reveal rounded-card bg-surface p-6 ring-1 ring-ink/5 sm:p-8" data-finance data-finance-config="<?php echo esc_attr( wp_json_encode( $dns_v4_cfg ) ); ?>" style="--d:120ms">
			<?php if ( count( $dns_v4_products ) > 1 ) : ?>
				<p id="<?php echo esc_attr( $dns_v4_uid ); ?>-what" class="text-sm font-semibold text-ink/70"><?php esc_html_e( 'What would you like to finance?', 'dns-theme-v4' ); ?></p>
				<div class="no-scrollbar -mx-1 mt-2 flex gap-x-5 gap-y-1 overflow-x-auto border-b border-ink/10 px-1" role="tablist" aria-labelledby="<?php echo esc_attr( $dns_v4_uid ); ?>-what">
					<?php foreach ( $dns_v4_products as $dns_v4_i => $dns_v4_p ) : ?>
						<button type="button" role="tab" class="fin-tab" aria-selected="<?php echo $dns_v4_i ? 'false' : 'true'; ?>" data-finance-product="<?php echo esc_attr( $dns_v4_i ); ?>"><?php echo esc_html( $dns_v4_p['label'] ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="mt-7 flex items-end justify-between gap-4">
				<div>
					<label for="<?php echo esc_attr( $dns_v4_uid ); ?>-amount" class="font-semibold text-ink"><?php esc_html_e( 'Amount financed', 'dns-theme-v4' ); ?></label>
					<p class="text-xs text-ink/50"><?php esc_html_e( 'Price after your down payment', 'dns-theme-v4' ); ?></p>
				</div>
				<div class="flex items-baseline rounded-btn border border-ink/15 bg-white px-3 py-1.5 focus-within:border-primary focus-within:ring-4 focus-within:ring-primary/15">
					<span class="font-display text-xl text-ink/50"><?php echo esc_html( function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol() ) : '$' ); ?></span>
					<input id="<?php echo esc_attr( $dns_v4_uid ); ?>-amount-text" type="text" inputmode="numeric" class="w-28 border-0 bg-transparent p-0 text-right font-display text-2xl text-ink focus:outline-none focus:ring-0" value="<?php echo esc_attr( number_format( $dns_v4_first['default'] ) ); ?>" aria-label="<?php esc_attr_e( 'Amount financed in dollars', 'dns-theme-v4' ); ?>" data-finance-amount-text>
				</div>
			</div>
			<input id="<?php echo esc_attr( $dns_v4_uid ); ?>-amount" type="range" class="range mt-4 w-full" min="<?php echo esc_attr( $dns_v4_first['min'] ); ?>" max="<?php echo esc_attr( $dns_v4_first['max'] ); ?>" step="<?php echo esc_attr( $dns_v4_first['step'] ); ?>" value="<?php echo esc_attr( $dns_v4_first['default'] ); ?>" data-finance-amount>
			<div class="mt-1 flex justify-between text-xs text-ink/45"><span data-finance-min><?php echo esc_html( dns_v4_money( $dns_v4_first['min'] ) ); ?></span><span data-finance-max><?php echo esc_html( dns_v4_money( $dns_v4_first['max'] ) ); ?></span></div>

			<div class="mt-7 flex items-baseline justify-between gap-4">
				<label for="<?php echo esc_attr( $dns_v4_uid ); ?>-term" class="font-semibold text-ink"><?php esc_html_e( 'How long would you like to finance?', 'dns-theme-v4' ); ?></label>
				<output class="whitespace-nowrap font-semibold text-primary" for="<?php echo esc_attr( $dns_v4_uid ); ?>-term" data-finance-term-out></output>
			</div>
			<input id="<?php echo esc_attr( $dns_v4_uid ); ?>-term" type="range" class="range mt-4 w-full" min="0" max="<?php echo esc_attr( count( $dns_v4_terms ) - 1 ); ?>" step="1" value="<?php echo esc_attr( $dns_v4_term_i ); ?>" data-finance-term>
			<div class="mt-1.5 flex justify-between text-xs text-ink/45" aria-hidden="true">
				<?php foreach ( $dns_v4_terms as $dns_v4_t ) : ?>
					<span><?php echo esc_html( $dns_v4_year_label( $dns_v4_t ) ); ?></span>
				<?php endforeach; ?>
			</div>

			<p class="mt-6 hidden items-center gap-2 rounded-btn bg-accent/10 px-3 py-2 text-sm font-semibold text-accent" data-finance-promo><?php dns_v4_the_icon( 'gift', 'h-4 w-4 shrink-0' ); ?><span data-finance-promo-text></span></p>

			<div class="mt-6 rounded-card bg-ink p-6 text-center text-white" aria-live="polite">
				<p class="text-xs uppercase tracking-[.2em] text-white/60"><?php esc_html_e( 'Estimated monthly investment', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 font-display text-5xl sm:text-6xl"><span data-finance-out>$0</span><span class="text-xl text-white/60">/<?php esc_html_e( 'mo', 'dns-theme-v4' ); ?></span></p>
				<p class="mt-2 text-sm text-white/75" data-finance-day></p>
				<p class="mt-1 text-xs text-white/55" data-finance-rate></p>
			</div>
			<p class="mt-4 text-xs leading-relaxed text-ink/50"><?php echo esc_html( dns_v4_opt( 'financing_disclaimer' ) ); ?></p>
		</div>
	</div>
</section>
