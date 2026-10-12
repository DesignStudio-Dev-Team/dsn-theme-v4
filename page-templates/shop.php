<?php
/**
 * Template Name: Store Landing (E-Store)
 *
 * Category tiles, featured products and a product grid — reads the same
 * fields as the previous theme's E-Store template.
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
	$dns_v4_grid     = dns_v4_tr_ids( array_map( 'absint', (array) get_post_meta( $dns_v4_id, '_dsn_shop_filter_categories', true ) ), 'product_cat' );
	$dns_v4_per      = max( 4, (int) get_post_meta( $dns_v4_id, '_dsn_shop_per_page', true ) );
	$dns_v4_intro    = wp_strip_all_tags( get_the_content() );

	get_template_part(
		'template-parts/content/page-hero',
		null,
		array(
			'eyebrow' => __( 'Shop online', 'dns-theme-v4' ),
			'text'    => ( $dns_v4_intro && false === stripos( $dns_v4_intro, 'template' ) ) ? $dns_v4_intro : __( 'Water care, covers, steps and accessories — the same products our service team trusts. Fast local delivery or free in-store pickup.', 'dns-theme-v4' ),
		)
	);

	// Category tiles.
	if ( '0' !== get_post_meta( $dns_v4_id, '_dsn_shop_show_categories', true ) ) :
		$dns_v4_terms = $dns_v4_tiles ? get_terms( array( 'taxonomy' => 'product_cat', 'include' => $dns_v4_tiles, 'hide_empty' => false, 'orderby' => 'include' ) ) : get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => true, 'number' => 4 ) );
		if ( $dns_v4_terms && ! is_wp_error( $dns_v4_terms ) ) :
			?>
			<section class="pt-12 sm:pt-16">
				<div class="container-x grid grid-cols-2 gap-4 lg:grid-cols-4">
					<?php foreach ( $dns_v4_terms as $dns_v4_i => $dns_v4_t ) : ?>
						<a href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>" class="reveal group relative flex aspect-[4/5] flex-col justify-end overflow-hidden rounded-card bg-surface p-5 ring-1 ring-ink/5 sm:aspect-[4/3]" style="--d:<?php echo (int) $dns_v4_i * 70; ?>ms">
							<?php echo dns_v4_img( dns_v4_term_image( $dns_v4_t ), 'dns-v4-card', array( 'class' => 'absolute inset-0 h-full w-full object-contain p-6 pb-16 transition duration-500 group-hover:scale-105', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="relative flex items-end justify-between gap-2">
								<span><span class="block font-display text-xl text-ink"><?php echo esc_html( html_entity_decode( $dns_v4_t->name ) ); ?></span><span class="text-sm text-ink/55"><?php echo esc_html( sprintf( /* translators: %d count */ _n( '%d product', '%d products', $dns_v4_t->count, 'dns-theme-v4' ), $dns_v4_t->count ) ); ?></span></span>
								<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white text-ink shadow transition group-hover:bg-accent group-hover:text-on-accent"><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></span>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
			<?php
		endif;
	endif;

	// Featured products.
	if ( '0' !== get_post_meta( $dns_v4_id, '_dsn_shop_show_featured', true ) && $dns_v4_featured ) :
		$dns_v4_fp = wc_get_products( array( 'include' => $dns_v4_featured, 'status' => 'publish', 'limit' => 8, 'orderby' => 'include' ) );
		if ( $dns_v4_fp ) :
			?>
			<section class="section pb-0">
				<div class="container-x">
					<h2 class="font-display text-3xl text-ink sm:text-4xl"><?php esc_html_e( 'Staff picks', 'dns-theme-v4' ); ?></h2>
					<ul class="mt-8 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
						<?php foreach ( $dns_v4_fp as $dns_v4_p ) : ?>
							<li class="reveal"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $dns_v4_p ) ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
			<?php
		endif;
	endif;

	// Product grid.
	$dns_v4_paged = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
	$dns_v4_query = new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $dns_v4_per,
			'paged'          => $dns_v4_paged,
			'tax_query'      => $dns_v4_grid ? array( array( 'taxonomy' => 'product_cat', 'terms' => $dns_v4_grid, 'include_children' => true ) ) : array(), // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_query'     => array( array( 'key' => '_price', 'value' => '', 'compare' => '!=' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $dns_v4_query->have_posts() ) :
		?>
		<section class="section">
			<div class="container-x">
				<div class="flex items-end justify-between gap-4">
					<h2 class="font-display text-3xl text-ink sm:text-4xl"><?php esc_html_e( 'All products', 'dns-theme-v4' ); ?></h2>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="text-sm font-semibold text-primary hover:text-accent"><?php esc_html_e( 'Filter & sort', 'dns-theme-v4' ); ?> →</a>
				</div>
				<ul class="mt-8 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
					<?php
					while ( $dns_v4_query->have_posts() ) :
						$dns_v4_query->the_post();
						?>
						<li class="reveal"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => wc_get_product( get_the_ID() ) ) ); ?></li>
					<?php endwhile; ?>
				</ul>
				<nav class="pager mt-14">
					<?php
					echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						array(
							'total'     => $dns_v4_query->max_num_pages,
							'current'   => $dns_v4_paged,
							'mid_size'  => 1,
							'prev_text' => '←',
							'next_text' => '→',
						)
					);
					?>
				</nav>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	endif;
endwhile;

get_footer();
