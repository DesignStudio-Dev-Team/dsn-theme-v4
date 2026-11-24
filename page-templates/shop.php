<?php
/**
 * Template Name: Store Landing (E-Store)
 *
 * Category tiles, staff picks and a product catalog — reads the same fields as the previous
 * theme's E-Store template. The catalog (search, category tick boxes, price range, column
 * buttons) is the same one the shop and category pages use: template-parts/product/catalog-*.php,
 * inc/shop-landing.php, assets/js/shop.js.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_id       = get_the_ID();
	$dns_v4_tiles    = dns_v4_tr_ids( array_map( 'absint', (array) get_post_meta( $dns_v4_id, '_dsn_shop_grid_categories', true ) ), 'product_cat' );
	$dns_v4_featured = dns_v4_tr_ids( array_map( 'absint', (array) get_post_meta( $dns_v4_id, '_dsn_shop_featured_products', true ) ), 'product' );
	$dns_v4_intro    = wp_strip_all_tags( get_the_content() );

	get_template_part(
		'template-parts/content/page-hero',
		null,
		array(
			'eyebrow' => __( 'Shop online', 'dns-theme-v4' ),
			'text'    => ( $dns_v4_intro && false === stripos( $dns_v4_intro, 'template' ) ) ? $dns_v4_intro : __( 'Water care, covers, steps and accessories — the same products our service team trusts. Fast local delivery or free in-store pickup.', 'dns-theme-v4' ),
		)
	);

	// Category pictures.
	if ( '0' !== get_post_meta( $dns_v4_id, '_dsn_shop_show_categories', true ) ) :
		$dns_v4_terms = $dns_v4_tiles ? get_terms( array( 'taxonomy' => 'product_cat', 'include' => $dns_v4_tiles, 'hide_empty' => false, 'orderby' => 'include' ) ) : get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'number' => 4 ) );
		if ( $dns_v4_terms && ! is_wp_error( $dns_v4_terms ) ) :
			?>
			<section class="pt-12 sm:pt-16" aria-labelledby="shop-by-category">
				<div class="container-x">
					<div class="reveal flex flex-wrap items-end justify-between gap-3">
						<div>
							<p class="eyebrow text-primary"><?php esc_html_e( 'Shop by category', 'dns-theme-v4' ); ?></p>
							<h2 id="shop-by-category" class="mt-2 font-display text-3xl text-ink sm:text-4xl"><?php esc_html_e( 'Find what you need', 'dns-theme-v4' ); ?></h2>
						</div>
					</div>
					<ul class="m-0 mt-8 grid list-none grid-cols-2 gap-4 p-0 sm:gap-5 lg:grid-cols-4">
						<?php foreach ( $dns_v4_terms as $dns_v4_i => $dns_v4_t ) : ?>
							<?php $dns_v4_pic = dns_v4_term_image( $dns_v4_t ); ?>
							<li class="reveal" style="--d:<?php echo (int) $dns_v4_i * 70; ?>ms">
								<a href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>" class="cat-tile group">
									<span class="cat-tile__media">
										<span class="cat-tile__disc">
											<?php if ( $dns_v4_pic ) : ?>
												<?php echo dns_v4_img( $dns_v4_pic, 'dns-v4-card', array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<?php else : ?>
												<span class="cat-tile__letter" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( html_entity_decode( $dns_v4_t->name ), 0, 1 ) ) ); ?></span>
											<?php endif; ?>
										</span>
									</span>
									<span class="cat-tile__body">
										<span class="min-w-0">
											<span class="cat-tile__name"><?php echo esc_html( html_entity_decode( $dns_v4_t->name ) ); ?></span>
											<span class="cat-tile__count"><?php echo esc_html( sprintf( /* translators: %d count */ _n( '%d product', '%d products', $dns_v4_t->count, 'dns-theme-v4' ), $dns_v4_t->count ) ); ?></span>
										</span>
										<span class="cat-tile__go"><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></span>
									</span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
			<?php
		endif;
	endif;

	// Staff picks.
	if ( '0' !== get_post_meta( $dns_v4_id, '_dsn_shop_show_featured', true ) && $dns_v4_featured ) :
		$dns_v4_fp = wc_get_products( array( 'include' => $dns_v4_featured, 'status' => 'publish', 'limit' => 8, 'orderby' => 'include' ) );
		if ( $dns_v4_fp ) :
			?>
			<section class="section pb-0">
				<div class="container-x">
					<h2 class="font-display text-3xl text-ink sm:text-4xl"><?php esc_html_e( 'Staff picks', 'dns-theme-v4' ); ?></h2>
					<ul class="mt-8 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
						<?php foreach ( $dns_v4_fp as $dns_v4_p ) : ?>
							<li class="reveal"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $dns_v4_p, 'context' => 'store' ) ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
			<?php
		endif;
	endif;

	// The catalog: a plain GET form that works without JavaScript; assets/js/shop.js updates it in place.
	$dns_v4_paged   = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
	$dns_v4_scope   = dns_v4_shop_scope( $dns_v4_id );
	$dns_v4_choices = dns_v4_shop_category_choices( $dns_v4_scope );
	$dns_v4_ceil    = dns_v4_shop_price_ceiling( $dns_v4_scope );
	$dns_v4_feat    = dns_v4_shop_features( $dns_v4_id );
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- a read-only filter form.
	$dns_v4_req = dns_v4_shop_clean_request(
		array(
			'q'     => isset( $_GET['shop_q'] ) ? wp_unslash( $_GET['shop_q'] ) : '',
			'cats'  => isset( $_GET['shop_cat'] ) ? wp_unslash( $_GET['shop_cat'] ) : array(),
			'min'   => isset( $_GET['shop_min'] ) ? wp_unslash( $_GET['shop_min'] ) : '',
			'max'   => isset( $_GET['shop_max'] ) ? wp_unslash( $_GET['shop_max'] ) : '',
			'paged' => isset( $_GET['shop_page'] ) ? absint( $_GET['shop_page'] ) : $dns_v4_paged,
		)
	);
	// phpcs:enable
	$dns_v4_url   = get_permalink( $dns_v4_id );
	$dns_v4_query = dns_v4_shop_query( $dns_v4_id, $dns_v4_req );
	$dns_v4_out   = dns_v4_shop_render( $dns_v4_query, $dns_v4_req, $dns_v4_url );
	$dns_v4_used  = '' !== $dns_v4_req['q'] || $dns_v4_req['cats'] || '' !== $dns_v4_req['min'] || '' !== $dns_v4_req['max'];
	if ( $dns_v4_out['total'] || $dns_v4_used || $dns_v4_ceil ) :
		$dns_v4_lo         = '' !== $dns_v4_req['min'] ? min( (int) $dns_v4_req['min'], $dns_v4_ceil ) : 0;
		$dns_v4_hi         = '' !== $dns_v4_req['max'] ? min( (int) $dns_v4_req['max'], $dns_v4_ceil ) : $dns_v4_ceil;
		$dns_v4_show_cats  = $dns_v4_feat['cats'] && $dns_v4_choices;
		$dns_v4_show_price = $dns_v4_feat['price'] && $dns_v4_ceil > 0;
		$dns_v4_side       = $dns_v4_show_cats || $dns_v4_show_price;
		?>
		<section class="section" id="all-products" data-shop data-shop-page="<?php echo (int) $dns_v4_id; ?>">
			<div class="container-x">
				<h2 class="font-display text-3xl text-ink sm:text-4xl"><?php esc_html_e( 'All products', 'dns-theme-v4' ); ?></h2>
				<form method="get" action="<?php echo esc_url( $dns_v4_url . '#all-products' ); ?>" class="mt-8 grid gap-8 <?php echo $dns_v4_side ? 'lg:grid-cols-[260px_minmax(0,1fr)] lg:gap-10' : ''; ?>" data-shop-form role="search" aria-label="<?php esc_attr_e( 'Search and filter products', 'dns-theme-v4' ); ?>">
					<?php if ( $dns_v4_side ) : ?>
						<div class="min-w-0">
							<?php
							get_template_part(
								'template-parts/product/catalog-filters',
								null,
								array(
									'choices'   => $dns_v4_show_cats ? $dns_v4_choices : array(),
									'picked'    => $dns_v4_req['cats'],
									'ceil'      => $dns_v4_show_price ? $dns_v4_ceil : 0,
									'lo'        => $dns_v4_lo,
									'hi'        => $dns_v4_hi,
									'min_name'  => 'shop_min',
									'max_name'  => 'shop_max',
									'reset_url' => $dns_v4_url . '#all-products',
								)
							);
							?>
						</div>
					<?php endif; ?>

					<div class="min-w-0">
						<?php get_template_part( 'template-parts/product/catalog-toolbar', null, array( 'search' => $dns_v4_feat['search'], 'q' => $dns_v4_req['q'], 'count' => $dns_v4_out['summary'], 'cols_btn' => $dns_v4_feat['cols_buttons'], 'cols' => $dns_v4_feat['cols'] ) ); ?>
						<ul class="shop-grid m-0 mt-6 list-none p-0" data-shop-grid data-cols="<?php echo (int) $dns_v4_feat['cols']; ?>" aria-busy="false"><?php echo $dns_v4_out['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></ul>
						<div class="mt-8 rounded-card bg-surface p-8 text-center" data-shop-empty <?php echo $dns_v4_out['total'] ? 'hidden' : ''; ?>>
							<p class="m-0 font-display text-xl text-ink"><?php esc_html_e( 'No products match your search.', 'dns-theme-v4' ); ?></p>
							<p class="mt-1 text-sm text-ink/70"><?php esc_html_e( 'Try fewer words or clear a filter.', 'dns-theme-v4' ); ?></p>
						</div>
						<div data-shop-pager-wrap><?php echo $dns_v4_out['pager']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					</div>
				</form>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
