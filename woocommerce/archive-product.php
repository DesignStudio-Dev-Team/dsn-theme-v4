<?php
/**
 * Shop & product category archive.
 *
 * Layout (sidebar filters / top filter bar) comes from Theme Settings.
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
					<?php echo dns_v4_quote_button( __( 'Get pricing on this collection', 'dns-theme-v4' ), 'btn btn-accent', array( 'source' => 'category-hero', 'interest' => 'Hot Tubs', 'product' => $dns_v4_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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

<?php
// The same catalog as the Store landing page: filters (category tick boxes, price range) beside the
// products, a row with search, count, sorting and column buttons, then the grid. A GET form that works
// without JavaScript; assets/js/shop.js swaps the results in place (inc/shop-landing.php applies the filters).
$dns_v4_areq    = dns_v4_archive_request();
$dns_v4_achoice = dns_v4_archive_category_choices();
$dns_v4_aceil   = dns_v4_shop_price_ceiling( array( 'cats' => $dns_v4_term ? array( (int) $dns_v4_term->term_id ) : array() ) );
$dns_v4_alo     = '' !== $dns_v4_min ? min( (int) $dns_v4_min, $dns_v4_aceil ) : 0;
$dns_v4_ahi     = '' !== $dns_v4_max ? min( (int) $dns_v4_max, $dns_v4_aceil ) : $dns_v4_aceil;
$dns_v4_side    = 'sidebar' === $dns_v4_layout;
$dns_v4_has_f   = $dns_v4_achoice || $dns_v4_aceil > 0;
$dns_v4_split   = $dns_v4_side && $dns_v4_has_f;
$dns_v4_cols    = 3;
$dns_v4_filters_args = array(
	'choices'   => $dns_v4_achoice,
	'picked'    => $dns_v4_areq['cats'],
	'ceil'      => $dns_v4_aceil,
	'lo'        => $dns_v4_alo,
	'hi'        => $dns_v4_ahi,
	'min_name'  => 'min_price',
	'max_name'  => 'max_price',
	'reset_url' => $dns_v4_base,
	'layout'    => $dns_v4_side ? 'side' : 'bar',
	'help'      => $dns_v4_side,
);
?>
<section class="py-10 sm:py-14">
	<div class="container-x">
		<form method="get" action="<?php echo esc_url( $dns_v4_base ); ?>" class="grid gap-8 <?php echo $dns_v4_split ? 'lg:grid-cols-[260px_minmax(0,1fr)] lg:gap-10' : ''; ?>" data-shop-form data-shop-mode="page" role="search" aria-label="<?php esc_attr_e( 'Search and filter products', 'dns-theme-v4' ); ?>">
			<?php if ( $dns_v4_split ) : ?>
				<div class="min-w-0">
					<div class="lg:sticky lg:top-[calc(7rem+var(--dns-v4-adminbar))]">
						<?php get_template_part( 'template-parts/product/catalog-filters', null, $dns_v4_filters_args ); ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="min-w-0">
				<?php if ( ! $dns_v4_side && $dns_v4_has_f ) : ?>
					<div class="mb-6"><?php get_template_part( 'template-parts/product/catalog-filters', null, $dns_v4_filters_args ); ?></div>
				<?php endif; ?>
				<?php get_template_part( 'template-parts/product/catalog-toolbar', null, array( 'q' => $dns_v4_areq['q'], 'count' => sprintf( /* translators: %d count */ _n( '%d product', '%d products', $dns_v4_found, 'dns-theme-v4' ), $dns_v4_found ), 'cols' => $dns_v4_cols, 'orderby' => $dns_v4_orderby ) ); ?>

				<div data-shop-results>
					<?php if ( woocommerce_product_loop() && have_posts() ) : ?>
						<ul class="shop-grid m-0 mt-6 list-none p-0" data-shop-grid data-cols="<?php echo (int) $dns_v4_cols; ?>" aria-busy="false">
							<?php
							$dns_v4_n = 0;
							while ( have_posts() ) :
								the_post();
								?>
								<li class="reveal" style="--d:<?php echo (int) ( $dns_v4_n % 4 ) * 50; ?>ms"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => wc_get_product( get_the_ID() ) ) ); ?></li>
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
						<?php echo dns_v4_pagination( array( 'total' => (int) wc_get_loop_prop( 'total_pages' ), 'current' => max( 1, (int) wc_get_loop_prop( 'current_page' ) ), 'class' => 'mt-12', 'attrs' => ' data-shop-pager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<div class="mt-6"><?php get_template_part( 'template-parts/content/none' ); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</form>
	</div>
</section>

<?php if ( $dns_v4_is_tubs ) : ?>
	<?php get_template_part( 'template-parts/home/showrooms' ); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/home/trust' ); ?>
<?php endif; ?>
<?php
get_footer();
