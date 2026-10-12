<?php
/**
 * Shop & product category archive.
 *
 * Layout (sidebar filters / top filter bar) comes from DesignStudio v4 Options.
 * Hot tub categories get lead-focused extras (finder card in the grid,
 * wet-test band); water care categories get shopping extras.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();

$lumina_term    = is_product_category() ? get_queried_object() : null;
$lumina_is_tubs = lumina_archive_is_tubs();
$lumina_layout  = lumina_opt( 'shop_layout' );
$lumina_filters = lumina_shop_filter_terms();
$lumina_desc    = $lumina_term ? wp_strip_all_tags( term_description( $lumina_term ) ) : '';
$lumina_title   = $lumina_term ? html_entity_decode( $lumina_term->name ) : woocommerce_page_title( false );
$lumina_orderby = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$lumina_min     = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$lumina_max     = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$lumina_found   = (int) $GLOBALS['wp_query']->found_posts;
$lumina_base    = $lumina_term ? get_term_link( $lumina_term ) : get_permalink( wc_get_page_id( 'shop' ) );
$lumina_hero    = $lumina_term ? lumina_term_image( $lumina_term ) : 0;

if ( ! $lumina_desc ) {
	$lumina_desc = $lumina_is_tubs
		? __( 'Every model is on our showroom floor, filled and hot. Compare, save your favorites, and request today’s price — we reply within the hour.', 'lumina' )
		: __( 'Genuine water care, parts and accessories — shipped fast or ready for in-store pickup.', 'lumina' );
}
?>
<section class="relative isolate overflow-hidden bg-surface">
	<div class="pointer-events-none absolute -right-40 -top-40 -z-10 h-[620px] w-[620px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.14),transparent_65%)]"></div>
	<div class="container-x grid items-center gap-8 py-10 sm:py-14 <?php echo $lumina_hero && $lumina_is_tubs ? 'lg:grid-cols-[1.2fr_.8fr]' : ''; ?>">
		<div>
			<?php woocommerce_breadcrumb(); ?>
			<h1 class="mt-4 font-display text-4xl leading-[1.05] tracking-tight text-ink sm:text-5xl lg:text-6xl"><?php echo esc_html( $lumina_title ); ?></h1>
			<p class="mt-4 max-w-2xl text-lg leading-relaxed text-ink/65"><?php echo esc_html( $lumina_desc ); ?></p>
			<?php if ( $lumina_is_tubs ) : ?>
				<div class="mt-7 flex flex-col gap-3 sm:flex-row">
					<?php echo lumina_quote_button( __( 'Get pricing on this collection', 'lumina' ), 'btn btn-accent', array( 'source' => 'category-hero', 'interest' => lumina_interest( 'Hot Tubs' ), 'product' => $lumina_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<a href="<?php echo esc_url( home_url( '/#finder' ) ); ?>" class="btn btn-outline"><?php lumina_the_icon( 'sparkle', 'h-4 w-4' ); ?><?php esc_html_e( 'Help me choose', 'lumina' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $lumina_hero && $lumina_is_tubs ) : ?>
			<div class="relative hidden lg:block">
				<div class="absolute inset-[10%] rounded-full bg-white shadow-[0_40px_120px_-30px_rgb(var(--c-ink)/.3)]"></div>
				<?php echo lumina_img( $lumina_hero, 'large', array( 'class' => 'relative mx-auto max-h-[340px] w-auto object-contain drop-shadow-2xl', 'loading' => 'eager', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $lumina_filters['terms'] && ! is_wp_error( $lumina_filters['terms'] ) ) : ?>
		<div class="container-x pb-6">
			<nav class="no-scrollbar -mx-4 flex gap-2 overflow-x-auto px-4" aria-label="<?php esc_attr_e( 'Categories', 'lumina' ); ?>">
				<?php if ( $lumina_filters['parent'] ) : ?>
					<a href="<?php echo esc_url( get_term_link( $lumina_filters['parent'] ) ); ?>" class="chip <?php echo ( $lumina_term && $lumina_term->term_id === $lumina_filters['parent']->term_id ) ? 'chip--active' : 'bg-white'; ?>"><?php esc_html_e( 'All', 'lumina' ); ?></a>
				<?php endif; ?>
				<?php foreach ( $lumina_filters['terms'] as $lumina_t ) : ?>
					<a href="<?php echo esc_url( get_term_link( $lumina_t ) ); ?>" class="chip <?php echo ( $lumina_term && $lumina_term->term_id === $lumina_t->term_id ) ? 'chip--active' : 'bg-white'; ?>"><?php echo esc_html( html_entity_decode( $lumina_t->name ) ); ?> <span class="text-ink/40"><?php echo esc_html( $lumina_t->count ); ?></span></a>
				<?php endforeach; ?>
			</nav>
		</div>
	<?php endif; ?>
</section>

<section class="py-10 sm:py-14">
	<div class="container-x <?php echo 'sidebar' === $lumina_layout ? 'grid gap-10 lg:grid-cols-[260px_1fr]' : ''; ?>">

		<?php if ( 'sidebar' === $lumina_layout ) : ?>
			<aside class="hidden lg:block" aria-label="<?php esc_attr_e( 'Filters', 'lumina' ); ?>">
				<div class="sticky top-[calc(7rem+var(--lumina-adminbar))] space-y-8">
					<?php get_template_part( 'template-parts/product/filters', null, array( 'base' => $lumina_base, 'is_tubs' => $lumina_is_tubs, 'min' => $lumina_min, 'max' => $lumina_max ) ); ?>
				</div>
			</aside>
		<?php endif; ?>

		<div class="min-w-0">
			<div class="mb-8 flex flex-wrap items-center justify-between gap-3 border-b border-ink/10 pb-5">
				<p class="text-sm text-ink/60"><?php echo esc_html( sprintf( /* translators: %d count */ _n( '%d product', '%d products', $lumina_found, 'lumina' ), $lumina_found ) ); ?></p>
				<div class="flex items-center gap-2">
					<button type="button" class="btn btn-outline btn-sm <?php echo 'sidebar' === $lumina_layout ? 'lg:hidden' : ''; ?>" data-drawer-open="filters" aria-controls="filters-drawer"><?php lumina_the_icon( 'filter', 'h-4 w-4' ); ?><?php esc_html_e( 'Filters', 'lumina' ); ?></button>
					<form method="get" class="relative" data-auto-submit>
						<?php foreach ( array( 'min_price' => $lumina_min, 'max_price' => $lumina_max ) as $lumina_k => $lumina_v ) : ?>
							<?php if ( '' !== $lumina_v ) : ?>
								<input type="hidden" name="<?php echo esc_attr( $lumina_k ); ?>" value="<?php echo esc_attr( $lumina_v ); ?>">
							<?php endif; ?>
						<?php endforeach; ?>
						<label for="orderby" class="sr-only"><?php esc_html_e( 'Sort by', 'lumina' ); ?></label>
						<select id="orderby" name="orderby" class="input h-10 py-0 pr-9 text-sm">
							<?php
							$lumina_sorts = array(
								''           => __( 'Featured', 'lumina' ),
								'popularity' => __( 'Most popular', 'lumina' ),
								'date'       => __( 'Newest', 'lumina' ),
								'price'      => __( 'Price: low to high', 'lumina' ),
								'price-desc' => __( 'Price: high to low', 'lumina' ),
							);
							foreach ( $lumina_sorts as $lumina_k => $lumina_l ) :
								?>
								<option value="<?php echo esc_attr( $lumina_k ); ?>" <?php selected( $lumina_orderby, $lumina_k ); ?>><?php echo esc_html( $lumina_l ); ?></option>
							<?php endforeach; ?>
						</select>
						<noscript><button class="btn btn-sm btn-primary" type="submit"><?php esc_html_e( 'Sort', 'lumina' ); ?></button></noscript>
					</form>
				</div>
			</div>

			<?php if ( woocommerce_product_loop() && have_posts() ) : ?>
				<ul class="grid grid-cols-2 gap-4 sm:gap-5 <?php echo 'sidebar' === $lumina_layout ? 'xl:grid-cols-3' : 'lg:grid-cols-3 xl:grid-cols-4'; ?>">
					<?php
					$lumina_n = 0;
					while ( have_posts() ) :
						the_post();
						?>
						<li class="reveal" style="--d:<?php echo (int) ( $lumina_n % 3 ) * 50; ?>ms"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => wc_get_product( get_the_ID() ) ) ); ?></li>
						<?php
						// Lead card inside the grid for hot tub categories.
						if ( $lumina_is_tubs && 2 === $lumina_n ) :
							?>
							<li class="reveal col-span-2 sm:col-span-1">
								<div class="relative flex h-full min-h-[320px] flex-col justify-between overflow-hidden rounded-card bg-ink p-6 text-white">
									<div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgb(var(--c-primary)/.7),transparent_60%)]"></div>
									<div class="relative">
										<p class="eyebrow text-accent"><?php esc_html_e( 'Not sure yet?', 'lumina' ); ?></p>
										<p class="mt-3 font-display text-2xl leading-tight"><?php esc_html_e( 'Find your perfect match in 60 seconds.', 'lumina' ); ?></p>
										<p class="mt-2 text-sm text-white/70"><?php esc_html_e( 'Four quick questions. Personalized picks and pricing.', 'lumina' ); ?></p>
									</div>
									<a href="<?php echo esc_url( home_url( '/#finder' ) ); ?>" class="btn btn-accent relative mt-6 w-full"><?php esc_html_e( 'Take the quiz', 'lumina' ); ?><?php lumina_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
								</div>
							</li>
							<?php
						endif;
						++$lumina_n;
					endwhile;
					?>
				</ul>
				<?php
				$lumina_total = (int) wc_get_loop_prop( 'total_pages' );
				if ( $lumina_total > 1 ) :
					?>
					<nav class="pager mt-14" aria-label="<?php esc_attr_e( 'Pagination', 'lumina' ); ?>">
						<?php
						echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							array(
								'total'     => $lumina_total,
								'current'   => max( 1, (int) wc_get_loop_prop( 'current_page' ) ),
								'mid_size'  => 1,
								'prev_text' => '←',
								'next_text' => '→',
							)
						);
						?>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/none' ); ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( $lumina_is_tubs ) : ?>
	<?php get_template_part( 'template-parts/home/showrooms' ); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/home/trust' ); ?>
<?php endif; ?>

<div id="filters-drawer" class="drawer drawer--left" data-drawer="filters" hidden>
	<div class="drawer__backdrop" data-drawer-close></div>
	<div class="drawer__panel flex flex-col" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Filters', 'lumina' ); ?>">
		<div class="flex items-center justify-between border-b border-ink/10 px-5 py-4">
			<p class="font-display text-2xl text-ink"><?php esc_html_e( 'Filters', 'lumina' ); ?></p>
			<button type="button" class="icon-btn" data-drawer-close aria-label="<?php esc_attr_e( 'Close', 'lumina' ); ?>"><?php lumina_the_icon( 'close', 'h-6 w-6' ); ?></button>
		</div>
		<div class="flex-1 space-y-8 overflow-y-auto px-5 py-6">
			<?php get_template_part( 'template-parts/product/filters', null, array( 'base' => $lumina_base, 'is_tubs' => $lumina_is_tubs, 'min' => $lumina_min, 'max' => $lumina_max ) ); ?>
		</div>
	</div>
</div>
<?php
get_footer();
