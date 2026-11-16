<?php
/**
 * Shop & product category archive.
 *
 * Layout (sidebar filters / top filter bar) comes from DesignStudio v4 Options.
 * Hot tub categories get lead-focused extras (finder card in the grid,
 * visit-us band); water care categories get shopping extras.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

$dns_v4_term    = is_product_category() ? get_queried_object() : null;
$dns_v4_is_tubs = dns_v4_archive_is_tubs();
$dns_v4_layout  = dns_v4_opt( 'shop_layout' );
$dns_v4_filters = dns_v4_shop_filter_terms();
$dns_v4_desc    = $dns_v4_term ? wp_strip_all_tags( term_description( $dns_v4_term ) ) : '';
$dns_v4_title   = $dns_v4_term ? html_entity_decode( $dns_v4_term->name ) : woocommerce_page_title( false );
$dns_v4_orderby = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$dns_v4_min     = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$dns_v4_max     = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$dns_v4_found   = (int) $GLOBALS['wp_query']->found_posts;
$dns_v4_base    = $dns_v4_term ? get_term_link( $dns_v4_term ) : get_permalink( wc_get_page_id( 'shop' ) );
$dns_v4_hero    = $dns_v4_term ? dns_v4_term_image( $dns_v4_term ) : 0;

if ( ! $dns_v4_desc ) {
	$dns_v4_desc = $dns_v4_is_tubs
		? __( 'Compare models, save your favorites and explore your options with a locally owned team. We’ll help with financing.', 'dns-theme-v4' )
		: __( 'Genuine water care, parts and accessories — shipped fast or ready for in-store pickup.', 'dns-theme-v4' );
}
?>
<section class="relative isolate overflow-hidden bg-surface">
	<div class="pointer-events-none absolute -right-40 -top-40 -z-10 h-[620px] w-[620px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.14),transparent_65%)]"></div>
	<div class="container-x grid items-center gap-8 py-10 sm:py-14 <?php echo $dns_v4_hero && $dns_v4_is_tubs ? 'lg:grid-cols-[1.2fr_.8fr]' : ''; ?>">
		<div>
			<?php woocommerce_breadcrumb(); ?>
			<h1 class="mt-4 font-display text-4xl leading-[1.05] tracking-tight text-ink sm:text-5xl lg:text-6xl"><?php echo esc_html( $dns_v4_title ); ?></h1>
			<p class="mt-4 max-w-2xl text-lg leading-relaxed text-ink/65"><?php echo esc_html( $dns_v4_desc ); ?></p>
			<?php if ( $dns_v4_is_tubs ) : ?>
				<div class="mt-7 flex flex-col gap-3 sm:flex-row">
					<?php echo dns_v4_quote_button( __( 'Get pricing on this collection', 'dns-theme-v4' ), 'btn btn-accent', array( 'source' => 'category-hero', 'interest' => dns_v4_interest( 'Hot Tubs' ), 'product' => $dns_v4_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<a href="<?php echo esc_url( home_url( '/#finder' ) ); ?>" class="btn btn-outline"><?php dns_v4_the_icon( 'sparkle', 'h-4 w-4' ); ?><?php esc_html_e( 'Help me choose', 'dns-theme-v4' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $dns_v4_hero && $dns_v4_is_tubs ) : ?>
			<div class="relative hidden lg:block">
				<div class="absolute inset-[10%] rounded-full bg-white shadow-[0_40px_120px_-30px_rgb(var(--c-ink)/.3)]"></div>
				<?php echo dns_v4_img( $dns_v4_hero, 'large', array( 'class' => 'relative mx-auto max-h-[340px] w-auto object-contain drop-shadow-2xl', 'loading' => 'eager', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $dns_v4_filters['terms'] && ! is_wp_error( $dns_v4_filters['terms'] ) ) : ?>
		<div class="container-x pb-6">
			<nav class="no-scrollbar -mx-4 flex gap-2 overflow-x-auto px-4" aria-label="<?php esc_attr_e( 'Categories', 'dns-theme-v4' ); ?>">
				<?php if ( $dns_v4_filters['parent'] ) : ?>
					<a href="<?php echo esc_url( get_term_link( $dns_v4_filters['parent'] ) ); ?>" class="chip <?php echo ( $dns_v4_term && $dns_v4_term->term_id === $dns_v4_filters['parent']->term_id ) ? 'chip--active' : 'bg-white'; ?>"><?php esc_html_e( 'All', 'dns-theme-v4' ); ?></a>
				<?php endif; ?>
				<?php foreach ( $dns_v4_filters['terms'] as $dns_v4_t ) : ?>
					<?php $dns_v4_on = $dns_v4_term && $dns_v4_term->term_id === $dns_v4_t->term_id; ?>
					<a href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>" class="chip <?php echo $dns_v4_on ? 'chip--active' : 'bg-white'; ?>"<?php echo $dns_v4_on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( html_entity_decode( $dns_v4_t->name ) ); ?> <span class="<?php echo $dns_v4_on ? 'text-white/70' : 'text-ink/60'; ?>"><?php echo esc_html( $dns_v4_t->count ); ?></span></a>
				<?php endforeach; ?>
			</nav>
		</div>
	<?php endif; ?>
</section>

<section class="py-10 sm:py-14">
	<div class="container-x <?php echo 'sidebar' === $dns_v4_layout ? 'grid gap-10 lg:grid-cols-[260px_1fr]' : ''; ?>">

		<?php if ( 'sidebar' === $dns_v4_layout ) : ?>
			<section class="hidden lg:block" aria-label="<?php esc_attr_e( 'Filters', 'dns-theme-v4' ); ?>">
				<div class="sticky top-[calc(7rem+var(--dns-v4-adminbar))] space-y-8">
					<?php get_template_part( 'template-parts/product/filters', null, array( 'base' => $dns_v4_base, 'is_tubs' => $dns_v4_is_tubs, 'min' => $dns_v4_min, 'max' => $dns_v4_max ) ); ?>
				</div>
			</section>
		<?php endif; ?>

		<div class="min-w-0">
			<div class="mb-8 flex flex-wrap items-center justify-between gap-3 border-b border-ink/10 pb-5">
				<p class="text-sm text-ink/60"><?php echo esc_html( sprintf( /* translators: %d count */ _n( '%d product', '%d products', $dns_v4_found, 'dns-theme-v4' ), $dns_v4_found ) ); ?></p>
				<div class="flex items-center gap-2">
					<button type="button" class="btn btn-outline btn-sm <?php echo 'sidebar' === $dns_v4_layout ? 'lg:hidden' : ''; ?>" data-drawer-open="filters" aria-controls="filters-drawer"><?php dns_v4_the_icon( 'filter', 'h-4 w-4' ); ?><?php esc_html_e( 'Filters', 'dns-theme-v4' ); ?></button>
					<form method="get" class="relative" data-auto-submit>
						<?php foreach ( array( 'min_price' => $dns_v4_min, 'max_price' => $dns_v4_max ) as $dns_v4_k => $dns_v4_v ) : ?>
							<?php if ( '' !== $dns_v4_v ) : ?>
								<input type="hidden" name="<?php echo esc_attr( $dns_v4_k ); ?>" value="<?php echo esc_attr( $dns_v4_v ); ?>">
							<?php endif; ?>
						<?php endforeach; ?>
						<label for="orderby" class="sr-only"><?php esc_html_e( 'Sort by', 'dns-theme-v4' ); ?></label>
						<select id="orderby" name="orderby" class="input h-10 py-0 pr-9 text-sm">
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
								<option value="<?php echo esc_attr( $dns_v4_k ); ?>" <?php selected( $dns_v4_orderby, $dns_v4_k ); ?>><?php echo esc_html( $dns_v4_l ); ?></option>
							<?php endforeach; ?>
						</select>
						<noscript><button class="btn btn-sm btn-primary" type="submit"><?php esc_html_e( 'Sort', 'dns-theme-v4' ); ?></button></noscript>
					</form>
				</div>
			</div>

			<?php if ( woocommerce_product_loop() && have_posts() ) : ?>
				<ul class="grid grid-cols-2 gap-4 sm:gap-5 <?php echo 'sidebar' === $dns_v4_layout ? 'xl:grid-cols-3' : 'lg:grid-cols-3 xl:grid-cols-4'; ?>">
					<?php
					$dns_v4_n = 0;
					while ( have_posts() ) :
						the_post();
						?>
						<li class="reveal" style="--d:<?php echo (int) ( $dns_v4_n % 3 ) * 50; ?>ms"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => wc_get_product( get_the_ID() ) ) ); ?></li>
						<?php
						// Lead card inside the grid for hot tub categories.
						if ( $dns_v4_is_tubs && 2 === $dns_v4_n ) :
							?>
							<li class="reveal col-span-2 sm:col-span-1">
								<div class="relative flex h-full min-h-[320px] flex-col justify-between overflow-hidden rounded-card bg-ink p-6 text-white">
									<div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgb(var(--c-primary)/.7),transparent_60%)]"></div>
									<div class="relative">
										<p class="eyebrow text-accent"><?php esc_html_e( 'Not sure yet?', 'dns-theme-v4' ); ?></p>
										<p class="mt-3 font-display text-2xl leading-tight"><?php esc_html_e( 'Find your perfect match in 60 seconds.', 'dns-theme-v4' ); ?></p>
										<p class="mt-2 text-sm text-white/70"><?php esc_html_e( 'Four quick questions. Personalized picks and pricing.', 'dns-theme-v4' ); ?></p>
									</div>
									<a href="<?php echo esc_url( home_url( '/#finder' ) ); ?>" class="btn btn-accent relative mt-6 w-full"><?php esc_html_e( 'Take the quiz', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
								</div>
							</li>
							<?php
						endif;
						++$dns_v4_n;
					endwhile;
					?>
				</ul>
				<?php
				$dns_v4_total = (int) wc_get_loop_prop( 'total_pages' );
				if ( $dns_v4_total > 1 ) :
					?>
					<nav class="pager mt-14" aria-label="<?php esc_attr_e( 'Pagination', 'dns-theme-v4' ); ?>">
						<?php
						echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							array(
								'total'     => $dns_v4_total,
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

<?php if ( $dns_v4_is_tubs ) : ?>
	<?php get_template_part( 'template-parts/home/showrooms' ); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/home/trust' ); ?>
<?php endif; ?>

<div id="filters-drawer" class="drawer drawer--left" data-drawer="filters" hidden>
	<div class="drawer__backdrop" data-drawer-close></div>
	<div class="drawer__panel flex flex-col" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Filters', 'dns-theme-v4' ); ?>">
		<div class="flex items-center justify-between border-b border-ink/10 px-5 py-4">
			<p class="font-display text-2xl text-ink"><?php esc_html_e( 'Filters', 'dns-theme-v4' ); ?></p>
			<button type="button" class="icon-btn" data-drawer-close aria-label="<?php esc_attr_e( 'Close', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-6 w-6' ); ?></button>
		</div>
		<div class="flex-1 space-y-8 overflow-y-auto px-5 py-6">
			<?php get_template_part( 'template-parts/product/filters', null, array( 'base' => $dns_v4_base, 'is_tubs' => $dns_v4_is_tubs, 'min' => $dns_v4_min, 'max' => $dns_v4_max ) ); ?>
		</div>
	</div>
</div>
<?php
get_footer();
