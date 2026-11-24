<?php
/**
 * Promotions page (/{slug}/): the spotlight offer, every other running offer
 * as a ticket card with filter chips by kind, "coming soon" teasers, and the
 * lead band. Offers appear at their start time and disappear at their end time.
 * A kind's own page (/{slug}/kind/{kind}/, taxonomy-dns_v4_promo_kind.php)
 * is the same page with only that kind's offers.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

$dns_v4_term    = is_tax( DNS_V4_PROMO_KIND_TAX ) ? get_queried_object() : null;
$dns_v4_kind    = $dns_v4_term ? dns_v4_promotion_kind_data( $dns_v4_term ) : null;
$dns_v4_running = dns_v4_promotions();
$dns_v4_soon    = dns_v4_promotions( 'upcoming', 6 );
if ( $dns_v4_kind ) {
	$dns_v4_only    = function ( $p ) use ( $dns_v4_kind ) {
		return $p['kind_id'] === $dns_v4_kind['id'];
	};
	$dns_v4_running = array_values( array_filter( $dns_v4_running, $dns_v4_only ) );
	$dns_v4_soon    = array_values( array_filter( $dns_v4_soon, $dns_v4_only ) );
}
$dns_v4_spot  = $dns_v4_running ? array_shift( $dns_v4_running ) : null;
$dns_v4_name  = dns_v4_promotions_label();
$dns_v4_title = $dns_v4_kind ? $dns_v4_kind['label'] : $dns_v4_name;
$dns_v4_intro = $dns_v4_kind && '' !== trim( $dns_v4_kind['text'] ) ? $dns_v4_kind['text'] : dns_v4_opt( 'promotions_intro' );
// A blank intro (saved empty) still reads well: the theme's own sentence.
if ( '' === trim( wp_strip_all_tags( (string) $dns_v4_intro ) ) ) {
	$dns_v4_intro = dns_v4_defaults()['promotions_intro'];
}
$dns_v4_total = count( $dns_v4_running ) + ( $dns_v4_spot ? 1 : 0 );
// "On sale now" shop block: products with a sale price / in the On Sale Now category (main page only).
$dns_v4_shop  = $dns_v4_kind ? array( 'products' => array() ) : dns_v4_promotion_sale_products( 8 );

// Filter chips: the kinds among the cards, in the order set under Promotions → Kinds.
$dns_v4_chips = array();
if ( ! $dns_v4_kind ) {
	foreach ( $dns_v4_running as $dns_v4_r ) {
		if ( ! isset( $dns_v4_chips[ $dns_v4_r['kind'] ] ) ) {
			$dns_v4_chips[ $dns_v4_r['kind'] ] = array(
				'label' => $dns_v4_r['kind_label'],
				'icon'  => $dns_v4_r['icon'],
				'n'     => 0,
			);
		}
		++$dns_v4_chips[ $dns_v4_r['kind'] ]['n'];
	}
	$dns_v4_order = array_flip( array_keys( dns_v4_promotion_kinds() ) );
	uksort(
		$dns_v4_chips,
		function ( $a, $b ) use ( $dns_v4_order ) {
			return ( isset( $dns_v4_order[ $a ] ) ? $dns_v4_order[ $a ] : 999 ) - ( isset( $dns_v4_order[ $b ] ) ? $dns_v4_order[ $b ] : 999 );
		}
	);
}
?>
<section class="relative isolate overflow-hidden bg-ink text-white">
	<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-accent)/.35),transparent_65%)]" aria-hidden="true"></div>
	<div class="pointer-events-none absolute -bottom-48 -left-24 -z-10 h-[420px] w-[420px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
	<div class="container-x py-6 sm:py-9">
		<?php // One compact band: the path and the offer count in the top row (count top right), the title and the intro side by side below. ?>
		<div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
			<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
				<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a>
				<?php if ( $dns_v4_kind ) : ?>
					<span class="mx-1.5" aria-hidden="true">/</span><a class="text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_PROMO_CPT ) ); ?>"><?php echo esc_html( $dns_v4_name ); ?></a>
				<?php endif; ?>
				<span class="mx-1.5" aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( $dns_v4_title ); ?></span>
			</nav>
			<?php if ( $dns_v4_total ) : ?>
				<ul class="m-0 flex list-none flex-wrap gap-2 p-0 sm:gap-3">
					<li class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[13px] font-semibold ring-1 ring-white/15 sm:text-sm"><?php dns_v4_the_icon( 'tag', 'h-4 w-4 text-accent' ); ?><?php /* translators: %d: number of offers */ echo esc_html( sprintf( _n( '%d offer running now', '%d offers running now', $dns_v4_total, 'dns-theme-v4' ), $dns_v4_total ) ); ?></li>
					<?php if ( $dns_v4_soon ) : ?>
						<li class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[13px] font-semibold ring-1 ring-white/15 sm:text-sm"><?php dns_v4_the_icon( 'calendar', 'h-4 w-4 text-accent' ); ?><a class="text-action hover:underline" href="#coming-soon"><?php /* translators: %d: number of offers */ echo esc_html( sprintf( _n( '%d more coming soon', '%d more coming soon', count( $dns_v4_soon ), 'dns-theme-v4' ), count( $dns_v4_soon ) ) ); ?></a></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>
		<div class="mt-5 grid items-end gap-x-12 gap-y-3 sm:mt-6 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)]">
			<div>
				<p class="eyebrow inline-flex items-center gap-2 text-accent"><?php echo $dns_v4_kind ? dns_v4_icon( $dns_v4_kind['icon'], 'h-4 w-4' ) . esc_html( $dns_v4_name ) : esc_html__( 'Current offers', 'dns-theme-v4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<h1 class="mt-2 max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-balance sm:text-5xl"><?php echo esc_html( $dns_v4_title ); ?></h1>
			</div>
			<?php if ( $dns_v4_intro ) : ?>
				<p class="max-w-2xl text-base leading-relaxed text-white/80 text-pretty sm:text-lg lg:pb-1"><?php echo esc_html( wp_strip_all_tags( $dns_v4_intro ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php if ( $dns_v4_spot ) : ?>
	<section class="bg-white pb-6 pt-6 sm:pb-8 sm:pt-8" aria-label="<?php esc_attr_e( 'Featured offer', 'dns-theme-v4' ); ?>">
		<div class="container-x">
			<?php get_template_part( 'template-parts/promotion/spotlight', null, array( 'promo' => $dns_v4_spot ) ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $dns_v4_running ) : ?>
	<section class="promo-list bg-surface py-8 sm:py-10 lg:py-12<?php echo $dns_v4_soon || $dns_v4_shop['products'] ? '' : ' pb-0'; ?>" id="offers">
		<div class="container-x">
			<div>
				<p class="eyebrow text-primary"><?php esc_html_e( 'Don’t miss out', 'dns-theme-v4' ); ?></p>
				<h2 class="mt-2 font-display text-3xl leading-tight text-ink sm:text-4xl"><?php esc_html_e( 'More offers running now', 'dns-theme-v4' ); ?></h2>
			</div>
			<?php // One row: the kind filters on the left, the 2 / 3 / 4 column buttons beside them on the right. ?>
			<div class="mt-5 flex items-center gap-x-4 gap-y-3">
				<?php if ( count( $dns_v4_chips ) > 1 ) : ?>
					<div class="-mx-4 flex min-w-0 flex-1 gap-2 overflow-x-auto px-4 pb-1 [scrollbar-width:none] sm:mx-0 sm:flex-wrap sm:px-0 [&::-webkit-scrollbar]:hidden" role="group" aria-label="<?php esc_attr_e( 'Show offers by kind', 'dns-theme-v4' ); ?>" data-promo-filters>
						<button type="button" class="chip chip--active" aria-pressed="true" data-promo-filter="all"><?php esc_html_e( 'All', 'dns-theme-v4' ); ?> <span class="tabular-nums"><?php echo (int) count( $dns_v4_running ); ?></span></button>
						<?php foreach ( $dns_v4_chips as $dns_v4_k => $dns_v4_c ) : ?>
							<button type="button" class="chip bg-white" aria-pressed="false" data-promo-filter="<?php echo esc_attr( $dns_v4_k ); ?>"><?php dns_v4_the_icon( $dns_v4_c['icon'], 'h-4 w-4' ); ?><?php echo esc_html( $dns_v4_c['label'] ); ?> <span class="tabular-nums"><?php echo (int) $dns_v4_c['n']; ?></span></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php // The 2 / 3 / 4 column buttons, the same as on the shop pages (a visitor's choice is remembered). ?>
				<div class="ml-auto hidden shrink-0 items-center gap-1 sm:flex" role="group" aria-label="<?php esc_attr_e( 'Offers per row', 'dns-theme-v4' ); ?>">
					<?php foreach ( array( 2, 3, 4 ) as $dns_v4_n ) : ?>
						<button type="button" class="shop-cols" data-promo-cols="<?php echo (int) $dns_v4_n; ?>" aria-pressed="<?php echo dns_v4_masonry_cols( 'promotions' ) === $dns_v4_n ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: number of columns */ _n( '%d column', '%d columns', $dns_v4_n, 'dns-theme-v4' ), $dns_v4_n ) ); ?>">
							<span class="shop-cols__icon" aria-hidden="true"><?php echo str_repeat( '<i></i>', (int) $dns_v4_n ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
			<p class="sr-only" aria-live="polite" data-promo-count></p>
			<ul class="promo-masonry m-0 mt-6 list-none p-0" data-cols="<?php echo (int) dns_v4_masonry_cols( 'promotions' ); ?>" data-promo-grid>
				<?php foreach ( $dns_v4_running as $dns_v4_i => $dns_v4_r ) : ?>
					<li class="mb-6 break-inside-avoid" data-promo-kind="<?php echo esc_attr( $dns_v4_r['kind'] ); ?>"><?php get_template_part( 'template-parts/promotion/card', null, array( 'promo' => $dns_v4_r, 'i' => $dns_v4_i ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( ! $dns_v4_total ) : ?>
	<section class="section bg-white">
		<div class="container-x">
			<div class="mx-auto max-w-2xl rounded-card bg-surface p-8 text-center sm:p-12">
				<span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-accent text-on-accent"><?php dns_v4_the_icon( 'gift', 'h-8 w-8' ); ?></span>
				<h2 class="mt-5 font-display text-2xl text-ink sm:text-3xl"><?php esc_html_e( 'No promotions are running right now.', 'dns-theme-v4' ); ?></h2>
				<p class="mt-3 text-ink/70"><?php esc_html_e( 'New offers come up through the year. Ask our team about today’s pricing and financing — there’s often more we can do than what’s posted.', 'dns-theme-v4' ); ?></p>
				<div class="mt-6 flex flex-wrap justify-center gap-3">
					<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent', array( 'source' => 'promotions' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( $dns_v4_kind ) : ?>
						<?php /* translators: %s: promotions name, e.g. Promotions */ ?>
						<a href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_PROMO_CPT ) ); ?>" class="btn btn-outline"><?php echo esc_html( sprintf( __( 'All %s', 'dns-theme-v4' ), $dns_v4_name ) ); ?></a>
					<?php endif; ?>
					<?php if ( dns_v4_opt( 'phone' ) ) : ?>
						<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-outline" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-5 w-5' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $dns_v4_shop['products'] ) : ?>
	<section class="section bg-white<?php echo $dns_v4_total ? '' : ' border-t border-ink/10'; ?>" id="on-sale" aria-labelledby="on-sale-title">
		<div class="container-x">
			<div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-4">
				<div class="max-w-2xl">
					<p class="eyebrow inline-flex items-center gap-2 text-primary"><?php dns_v4_the_icon( 'cart', 'h-4 w-4' ); ?><?php esc_html_e( 'Shop the sale', 'dns-theme-v4' ); ?></p>
					<h2 id="on-sale-title" class="mt-2 font-display text-3xl leading-tight text-ink sm:text-4xl"><?php echo esc_html( dns_v4_opt( 'promotions_shop_title' ) ); ?></h2>
					<?php if ( dns_v4_opt( 'promotions_shop_text' ) ) : ?>
						<p class="mt-3 text-lg text-ink/70"><?php echo esc_html( dns_v4_opt( 'promotions_shop_text' ) ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $dns_v4_shop['link'] && $dns_v4_shop['more'] ) : ?>
					<a class="inline-flex items-center gap-1.5 font-semibold text-action hover:underline" href="<?php echo esc_url( $dns_v4_shop['link'] ); ?>"><?php esc_html_e( 'Shop all sale items', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
				<?php endif; ?>
			</div>
			<ul class="m-0 mt-10 grid list-none grid-cols-2 gap-4 p-0 sm:gap-6 lg:grid-cols-4">
				<?php foreach ( $dns_v4_shop['products'] as $dns_v4_prod ) : ?>
					<li><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $dns_v4_prod ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( $dns_v4_soon ) : ?>
	<section class="section promo-list bg-surface pb-0<?php echo $dns_v4_running ? ' border-t border-ink/10' : ''; ?>" id="coming-soon">
		<div class="container-x">
			<p class="eyebrow text-primary"><?php esc_html_e( 'Mark your calendar', 'dns-theme-v4' ); ?></p>
			<h2 class="mt-2 font-display text-3xl leading-tight text-ink sm:text-4xl"><?php esc_html_e( 'Coming soon', 'dns-theme-v4' ); ?></h2>
			<ul class="promo-masonry m-0 mt-10 list-none p-0" data-cols="<?php echo (int) dns_v4_masonry_cols( 'promotions' ); ?>" data-promo-masonry>
				<?php foreach ( $dns_v4_soon as $dns_v4_i => $dns_v4_r ) : ?>
					<li class="mb-6 break-inside-avoid"><?php get_template_part( 'template-parts/promotion/card', null, array( 'promo' => $dns_v4_r, 'i' => $dns_v4_i ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/location/lead',
	null,
	array(
		'source' => 'promotions',
		'title'  => __( 'Don’t see the offer you’re after?', 'dns-theme-v4' ),
		'text'   => __( 'Tell us what you’re looking for. A member of our local team will get back to you with today’s pricing, current offers and financing options — no pressure, no obligation.', 'dns-theme-v4' ),
	)
);
get_footer();
