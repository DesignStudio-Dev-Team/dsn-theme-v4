<?php
/**
 * The catalog's filter panel: category tick boxes and the two-handle price range. The same
 * panel is used on the Store landing page, the shop page and the category pages, so they all
 * look and work alike. Folded away on a phone, open on a computer (assets/js/shop.js).
 *
 * @param WP_Term[] $args['choices']   Categories to tick (empty = no category box).
 * @param int[]     $args['picked']    Ticked category IDs.
 * @param int       $args['ceil']      Highest price (0 = no price box).
 * @param int       $args['lo']        Chosen lowest price.
 * @param int       $args['hi']        Chosen highest price.
 * @param string    $args['min_name']  Input name of the lowest price.
 * @param string    $args['max_name']  Input name of the highest price.
 * @param string    $args['reset_url'] Where "Clear all filters" goes.
 * @param string    $args['layout']    'side' (a column beside the products) or 'bar' (above them).
 * @param bool      $args['help']      Add the "Need a hand?" card under the filters.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_choices = isset( $args['choices'] ) ? (array) $args['choices'] : array();
$dns_v4_picked  = isset( $args['picked'] ) ? array_map( 'intval', (array) $args['picked'] ) : array();
$dns_v4_ceil    = isset( $args['ceil'] ) ? (int) $args['ceil'] : 0;
$dns_v4_bar     = isset( $args['layout'] ) && 'bar' === $args['layout'];
if ( ! $dns_v4_choices && $dns_v4_ceil < 1 ) {
	return;
}
?>
<details class="shop-filters rounded-card bg-surface ring-1 ring-ink/5 <?php echo $dns_v4_bar ? 'shop-filters--bar' : 'lg:bg-transparent lg:ring-0'; ?>" open data-shop-filters>
	<summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 font-display text-lg text-ink <?php echo $dns_v4_bar ? '' : 'lg:hidden'; ?>"><span><?php esc_html_e( 'Filters', 'dns-theme-v4' ); ?></span><?php dns_v4_the_icon( 'chevron', 'h-4 w-4' ); ?></summary>
	<div class="px-5 pb-5 <?php echo $dns_v4_bar ? 'grid gap-7 sm:grid-cols-2' : 'space-y-7 lg:p-0'; ?>">
		<?php if ( $dns_v4_choices ) : ?>
			<fieldset class="m-0 border-0 p-0">
				<legend class="eyebrow mb-3 p-0 text-ink/60"><?php esc_html_e( 'Categories', 'dns-theme-v4' ); ?></legend>
				<ul class="m-0 list-none space-y-1 p-0">
					<?php foreach ( $dns_v4_choices as $dns_v4_t ) : ?>
						<li>
							<label class="shop-check">
								<input type="checkbox" name="shop_cat[]" value="<?php echo (int) $dns_v4_t->term_id; ?>" <?php checked( in_array( (int) $dns_v4_t->term_id, $dns_v4_picked, true ) ); ?>>
								<span class="shop-check__name"><?php echo esc_html( html_entity_decode( $dns_v4_t->name ) ); ?></span>
								<span class="shop-check__count"><?php echo (int) $dns_v4_t->count; ?></span>
							</label>
						</li>
					<?php endforeach; ?>
				</ul>
			</fieldset>
		<?php endif; ?>

		<?php // The price range follows the products: it goes up to the dearest one and is left out when nothing has a price. ?>
		<?php if ( $dns_v4_ceil > 0 ) : ?>
			<fieldset class="m-0 border-0 p-0">
				<legend class="eyebrow mb-3 p-0 text-ink/60"><?php esc_html_e( 'Price', 'dns-theme-v4' ); ?></legend>
				<?php get_template_part( 'template-parts/product/price-range', null, array( 'ceil' => $dns_v4_ceil, 'lo' => isset( $args['lo'] ) ? $args['lo'] : 0, 'hi' => isset( $args['hi'] ) ? $args['hi'] : $dns_v4_ceil, 'min_name' => isset( $args['min_name'] ) ? $args['min_name'] : 'shop_min', 'max_name' => isset( $args['max_name'] ) ? $args['max_name'] : 'shop_max' ) ); ?>
			</fieldset>
		<?php endif; ?>

		<div class="flex flex-wrap items-center gap-3 <?php echo $dns_v4_bar ? 'sm:col-span-2' : ''; ?>">
			<button type="submit" class="btn btn-primary btn-sm [.js_&]:hidden"><?php esc_html_e( 'Apply filters', 'dns-theme-v4' ); ?></button>
			<a href="<?php echo esc_url( isset( $args['reset_url'] ) ? $args['reset_url'] : '' ); ?>" class="text-sm font-semibold text-action hover:underline" data-shop-reset><?php esc_html_e( 'Clear all filters', 'dns-theme-v4' ); ?></a>
		</div>
	</div>
</details>
<?php if ( ! empty( $args['help'] ) ) : ?>
	<div class="mt-8 rounded-card bg-surface p-5">
		<p class="font-display text-lg text-ink"><?php esc_html_e( 'Need a hand?', 'dns-theme-v4' ); ?></p>
		<p class="mt-1 text-sm text-ink/60"><?php esc_html_e( 'Our team will point you to exactly the right product.', 'dns-theme-v4' ); ?></p>
		<?php echo dns_v4_quote_button( __( 'Ask an expert', 'dns-theme-v4' ), 'btn btn-primary btn-sm mt-4 w-full', array( 'source' => 'shop-sidebar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( dns_v4_opt( 'phone' ) ) : ?>
			<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="mt-3 flex items-center justify-center gap-2 text-sm font-semibold text-action hover:underline" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
		<?php endif; ?>
	</div>
<?php endif; ?>
