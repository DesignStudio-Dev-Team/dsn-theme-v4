<?php
/**
 * The row above the products: search box, "N products", the 2 / 3 / 4 column buttons and,
 * on the shop and category pages, sorting. Shared by the Store landing page, the shop page and
 * the category pages (assets/js/shop.js).
 *
 * @param bool   $args['search']   Show the search box.
 * @param string $args['q']        Current search words.
 * @param string $args['count']    "N products" text.
 * @param bool   $args['cols_btn'] Show the column buttons.
 * @param int    $args['cols']     Columns to start with (2, 3 or 4).
 * @param string $args['orderby']  Chosen sorting; the sorting drop-down shows only when this key exists.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_search = ! isset( $args['search'] ) || $args['search'];
$dns_v4_cols   = isset( $args['cols'] ) ? (int) $args['cols'] : 3;
?>
<div class="flex flex-wrap items-center gap-3">
	<div class="relative min-w-[220px] flex-1" <?php echo $dns_v4_search ? '' : 'hidden'; ?>>
		<label for="shop-q" class="sr-only"><?php esc_html_e( 'Search products', 'dns-theme-v4' ); ?></label>
		<span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink/50"><?php dns_v4_the_icon( 'search', 'h-5 w-5' ); ?></span>
		<input id="shop-q" type="search" name="shop_q" value="<?php echo esc_attr( isset( $args['q'] ) ? $args['q'] : '' ); ?>" placeholder="<?php esc_attr_e( 'Search products…', 'dns-theme-v4' ); ?>" autocomplete="off" class="input !rounded-full [padding-left:2.9rem]" data-shop-q>
	</div>
	<p class="m-0 text-sm text-ink/60" role="status" aria-live="polite" data-shop-count><?php echo esc_html( isset( $args['count'] ) ? $args['count'] : '' ); ?></p>
	<?php if ( array_key_exists( 'orderby', $args ) ) : ?>
		<div class="ml-auto">
			<label for="orderby" class="sr-only"><?php esc_html_e( 'Sort by', 'dns-theme-v4' ); ?></label>
			<select id="orderby" name="orderby" class="input h-11 w-auto py-0 pr-9 text-sm">
				<?php
				$dns_v4_sorts = array(
					''           => __( 'Featured', 'dns-theme-v4' ),
					'popularity' => __( 'Most popular', 'dns-theme-v4' ),
					'date'       => __( 'Newest', 'dns-theme-v4' ),
					'price'      => __( 'Price: low to high', 'dns-theme-v4' ),
					'price-desc' => __( 'Price: high to low', 'dns-theme-v4' ),
				);
				foreach ( $dns_v4_sorts as $dns_v4_k => $dns_v4_l ) :
					?>
					<option value="<?php echo esc_attr( $dns_v4_k ); ?>" <?php selected( (string) $args['orderby'], (string) $dns_v4_k ); ?>><?php echo esc_html( $dns_v4_l ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	<?php endif; ?>
	<div class="<?php echo array_key_exists( 'orderby', $args ) ? '' : 'ml-auto'; ?> hidden items-center gap-1 <?php echo ! isset( $args['cols_btn'] ) || $args['cols_btn'] ? 'sm:flex' : '!hidden'; ?>" role="group" aria-label="<?php esc_attr_e( 'Products per row', 'dns-theme-v4' ); ?>">
		<?php foreach ( array( 2, 3, 4 ) as $dns_v4_n ) : ?>
			<button type="button" class="shop-cols" data-cols="<?php echo (int) $dns_v4_n; ?>" aria-pressed="<?php echo $dns_v4_cols === $dns_v4_n ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: number of columns */ _n( '%d column', '%d columns', $dns_v4_n, 'dns-theme-v4' ), $dns_v4_n ) ); ?>">
				<span class="shop-cols__icon" aria-hidden="true"><?php echo str_repeat( '<i></i>', (int) $dns_v4_n ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</button>
		<?php endforeach; ?>
	</div>
</div>
