<?php
/**
 * Single product.
 *
 * Quote products (no price — hot tubs) become lead pages: price request,
 * financing help and phone CTAs. Priced products get a fast
 * Store API add-to-cart that also works as a normal form post.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$product = wc_get_product( get_the_ID() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	if ( ! $product ) {
		continue;
	}
	do_action( 'dns_v4_single_product_schema', $product );

	$dns_v4_id     = $product->get_id();
	$dns_v4_mode   = dns_v4_product_buy_mode( $product );
	$dns_v4_quote  = 'quote' === $dns_v4_mode;
	$dns_v4_meta   = dns_v4_tub_meta( $dns_v4_id );
	$dns_v4_specs  = dns_v4_product_specs( $dns_v4_id );
	$dns_v4_images = array_values( array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ) );
	$dns_v4_layout = dns_v4_opt( 'product_layout' );
	$dns_v4_short  = $product->get_short_description();
	$dns_v4_desc   = $product->get_description();
	$dns_v4_video  = get_post_meta( $dns_v4_id, '_dns_v4_video', true );
	$dns_v4_gf     = get_post_meta( $dns_v4_id, '_dsn_reserve_gf_shortcode', true );
	$dns_v4_cats   = get_the_terms( $dns_v4_id, 'product_cat' );
	$dns_v4_attrs  = array_filter( $product->get_attributes(), function ( $a ) {
		return $a->get_visible();
	} );
	if ( $dns_v4_quote && ! $dns_v4_short ) {
		$dns_v4_short = sprintf(
			/* translators: 1: product, 2: collection */
			__( 'The %1$s%2$s is an investment in your health and your family’s happiness. Explore your options with our locally owned team: today’s price, current promotions, delivery, setup and help with financing.', 'dns-theme-v4' ),
			$product->get_name(),
			$dns_v4_meta['collection'] ? ' ' . sprintf( __( 'from the %s', 'dns-theme-v4' ), $dns_v4_meta['collection'] ) : ''
		);
	}
	?>
	<div class="bg-white">
		<div class="container-x pt-6 sm:pt-8"><?php woocommerce_breadcrumb(); ?></div>

		<section class="container-x grid grid-cols-1 gap-10 py-6 sm:py-8 <?php echo 'sticky' === $dns_v4_layout ? 'lg:grid-cols-[1.15fr_.85fr] lg:gap-14' : ''; ?>">
			<!-- Gallery -->
			<div class="min-w-0" data-gallery>
				<?php if ( 'stacked' === $dns_v4_layout && count( $dns_v4_images ) > 1 ) : ?>
					<div class="grid gap-3 sm:grid-cols-2">
						<?php foreach ( $dns_v4_images as $dns_v4_i => $dns_v4_img ) : ?>
							<button type="button" class="product-stage relative overflow-hidden rounded-card bg-surface <?php echo 0 === $dns_v4_i ? 'sm:col-span-2 aspect-[16/9]' : 'aspect-[4/3]'; ?>" data-lightbox="<?php echo esc_url( wp_get_attachment_image_url( $dns_v4_img, 'full' ) ); ?>" aria-label="<?php esc_attr_e( 'Enlarge image', 'dns-theme-v4' ); ?>">
								<?php echo wp_get_attachment_image( $dns_v4_img, 'large', false, array( 'class' => 'h-full w-full object-contain p-6', 'loading' => $dns_v4_i ? 'lazy' : 'eager' ) ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="<?php echo 'sticky' === $dns_v4_layout ? 'lg:sticky lg:top-[calc(7rem+var(--dns-v4-adminbar))]' : ''; ?>">
						<button type="button" class="product-stage group relative block aspect-square w-full overflow-hidden rounded-card bg-surface sm:aspect-[5/4]" data-lightbox="<?php echo esc_url( $dns_v4_images ? wp_get_attachment_image_url( $dns_v4_images[0], 'full' ) : '' ); ?>" data-gallery-main aria-label="<?php esc_attr_e( 'Enlarge image', 'dns-theme-v4' ); ?>">
							<div class="absolute inset-[12%] rounded-full bg-white shadow-[0_40px_120px_-40px_rgb(var(--c-ink)/.35)]"></div>
							<?php
							if ( $dns_v4_images ) {
								echo wp_get_attachment_image( $dns_v4_images[0], 'large', false, array( 'class' => 'relative h-full w-full object-contain p-6 transition duration-500 group-hover:scale-[1.03] sm:p-10', 'loading' => 'eager', 'fetchpriority' => 'high', 'data-gallery-img' => '1' ) );
							} else {
								echo wc_placeholder_img( 'large', array( 'class' => 'h-full w-full object-cover' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
							<span class="absolute bottom-4 right-4 grid h-10 w-10 place-items-center rounded-full bg-white/90 text-ink opacity-0 shadow transition group-hover:opacity-100"><?php dns_v4_the_icon( 'search', 'h-4 w-4' ); ?></span>
						</button>
						<?php if ( count( $dns_v4_images ) > 1 ) : ?>
							<div class="no-scrollbar mt-3 flex gap-3 overflow-x-auto">
								<?php foreach ( $dns_v4_images as $dns_v4_i => $dns_v4_img ) : ?>
									<button type="button" class="thumb product-stage h-20 w-20 shrink-0 overflow-hidden rounded-btn bg-surface ring-2 ring-transparent transition aria-[current=true]:ring-primary sm:h-24 sm:w-24" data-gallery-thumb data-full="<?php echo esc_url( wp_get_attachment_image_url( $dns_v4_img, 'full' ) ); ?>" data-large="<?php echo esc_url( wp_get_attachment_image_url( $dns_v4_img, 'large' ) ); ?>" aria-current="<?php echo $dns_v4_i ? 'false' : 'true'; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d image number */ __( 'Show image %d', 'dns-theme-v4' ), $dns_v4_i + 1 ) ); ?>">
										<?php echo wp_get_attachment_image( $dns_v4_img, 'thumbnail', false, array( 'class' => 'h-full w-full object-contain p-1.5' ) ); ?>
									</button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<!-- Details -->
			<div class="<?php echo 'sticky' === $dns_v4_layout ? 'lg:sticky lg:top-[calc(7rem+var(--dns-v4-adminbar))] lg:self-start' : 'grid gap-10 lg:grid-cols-2'; ?>">
				<div>
					<div class="flex items-start justify-between gap-4">
						<div>
							<p class="eyebrow text-primary"><?php echo esc_html( $dns_v4_meta['collection'] ? $dns_v4_meta['collection'] : ( $dns_v4_cats && ! is_wp_error( $dns_v4_cats ) ? html_entity_decode( $dns_v4_cats[0]->name ) : '' ) ); ?><?php echo $dns_v4_meta['tier'] ? ' · ' . esc_html( $dns_v4_meta['tier'] ) : ''; ?></p>
							<h1 class="mt-2 font-display text-4xl leading-tight tracking-tight text-ink sm:text-5xl"><?php the_title(); ?></h1>
						</div>
						<button type="button" class="save-btn save-btn--lg mt-1 shrink-0" data-save="<?php echo esc_attr( $dns_v4_id ); ?>" aria-pressed="false" aria-label="<?php esc_attr_e( 'Save to shortlist', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'heart', 'h-5 w-5' ); ?></button>
					</div>

					<?php if ( $product->get_review_count() ) : ?>
						<p class="mt-3 flex items-center gap-2 text-sm text-ink/60"><?php echo wc_get_rating_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( sprintf( /* translators: %d reviews */ _n( '%d review', '%d reviews', $product->get_review_count(), 'dns-theme-v4' ), $product->get_review_count() ) ); ?></p>
					<?php endif; ?>

					<div class="mt-5 text-2xl text-ink">
						<?php if ( $dns_v4_quote ) : ?>
							<p class="inline-flex items-center gap-2 rounded-full bg-accent/10 px-4 py-1.5 text-sm font-semibold text-accent"><?php dns_v4_the_icon( 'gift', 'h-4 w-4' ); ?><?php esc_html_e( 'Ask about current promotions and today’s price', 'dns-theme-v4' ); ?></p>
						<?php else : ?>
							<?php dns_v4_price_block( $product ); ?>
						<?php endif; ?>
					</div>

					<?php if ( $dns_v4_short ) : ?>
						<div class="prose-dns-v4 mt-6 text-ink/70"><?php echo wp_kses_post( wpautop( $dns_v4_short ) ); ?></div>
					<?php endif; ?>

					<?php if ( $dns_v4_specs ) : ?>
						<dl class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3">
							<?php foreach ( array_slice( $dns_v4_specs, 0, 6 ) as $dns_v4_s ) : ?>
								<div class="rounded-btn bg-surface px-4 py-3">
									<dt class="text-[11px] font-semibold uppercase tracking-[.14em] text-ink/45"><?php echo esc_html( $dns_v4_s['label'] ); ?></dt>
									<dd class="mt-0.5 font-semibold text-ink"><?php echo esc_html( $dns_v4_s['value'] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>
				</div>

				<div class="<?php echo 'sticky' === $dns_v4_layout ? 'mt-8' : ''; ?>">
					<?php if ( $dns_v4_quote ) : ?>
						<div class="rounded-card border border-ink/10 p-5 sm:p-6">
							<div class="grid gap-3 sm:grid-cols-2">
								<?php echo dns_v4_quote_button( '', 'btn btn-accent btn-lg w-full sm:col-span-2', array( 'product' => $product->get_name(), 'image' => $dns_v4_images ? wp_get_attachment_image_url( $dns_v4_images[0], 'thumbnail' ) : '', 'interest' => 'Hot Tubs', 'source' => 'product' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php echo dns_v4_quote_button( __( 'Ask about financing', 'dns-theme-v4' ), 'btn btn-outline w-full', array( 'product' => $product->get_name(), 'interest' => 'Hot Tubs', 'source' => 'product-financing', 'title' => __( 'Let’s talk financing', 'dns-theme-v4' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php if ( dns_v4_opt( 'phone' ) ) : ?>
									<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-outline w-full" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php esc_html_e( 'Call now', 'dns-theme-v4' ); ?></a>
								<?php endif; ?>
							</div>
							<?php if ( dns_v4_opt( 'financing_enabled' ) ) : ?>
								<a href="<?php echo esc_url( home_url( '/#financing' ) ); ?>" class="mt-4 flex items-center justify-between gap-3 rounded-btn bg-surface px-4 py-3 text-sm">
									<span class="flex items-center gap-2 text-ink/75"><?php dns_v4_the_icon( 'dollar', 'h-4 w-4 text-primary' ); ?><?php esc_html_e( 'Make wellness affordable — estimate your monthly payment', 'dns-theme-v4' ); ?></span>
									<span class="font-semibold text-primary"><?php esc_html_e( 'Estimate', 'dns-theme-v4' ); ?> →</span>
								</a>
							<?php endif; ?>
						</div>
						<?php if ( $dns_v4_gf ) : ?>
							<details class="mt-4 rounded-card border border-ink/10 p-5">
								<summary class="cursor-pointer font-semibold text-ink"><?php esc_html_e( 'Reserve this model', 'dns-theme-v4' ); ?></summary>
								<div class="mt-4"><?php echo do_shortcode( $dns_v4_gf ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							</details>
						<?php endif; ?>
					<?php elseif ( 'reserve' === $dns_v4_mode ) : ?>
						<?php // Reserve for pickup: no online payment and no shipping; the visitor reserves it and pays in store. ?>
						<div class="rounded-card border border-ink/10 p-5 sm:p-6">
							<?php echo dns_v4_quote_button( __( 'Reserve for pickup', 'dns-theme-v4' ), 'btn btn-accent btn-lg w-full', array( 'product' => $product->get_name(), 'image' => $dns_v4_images ? wp_get_attachment_image_url( $dns_v4_images[0], 'thumbnail' ) : '', 'interest' => 'Reserve for pickup', 'source' => 'reserve-product', 'title' => __( 'Reserve for pickup', 'dns-theme-v4' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<ul class="mt-5 grid gap-2 text-sm text-ink/65">
								<li class="flex items-center gap-2"><?php dns_v4_the_icon( 'pin', 'h-4 w-4 text-primary' ); ?><?php esc_html_e( 'Free in-store pickup', 'dns-theme-v4' ); ?></li>
								<li class="flex items-center gap-2"><?php dns_v4_the_icon( 'check', 'h-4 w-4 text-primary', 2.5 ); ?><?php esc_html_e( 'Reserve online, pay in store — no online payment', 'dns-theme-v4' ); ?></li>
							</ul>
						</div>
						<?php if ( $dns_v4_gf ) : ?>
							<details class="mt-4 rounded-card border border-ink/10 p-5">
								<summary class="cursor-pointer font-semibold text-ink"><?php esc_html_e( 'Reserve this product', 'dns-theme-v4' ); ?></summary>
								<div class="mt-4"><?php echo do_shortcode( $dns_v4_gf ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							</details>
						<?php endif; ?>
					<?php elseif ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) : ?>
						<form class="rounded-card border border-ink/10 p-5 sm:p-6" method="post" action="<?php echo esc_url( $product->get_permalink() ); ?>" data-add-to-cart-form="<?php echo esc_attr( $dns_v4_id ); ?>">
							<div class="flex gap-3">
								<div class="qty" data-qty>
									<button type="button" data-qty-minus aria-label="<?php esc_attr_e( 'Decrease quantity', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'minus', 'h-4 w-4' ); ?></button>
									<input type="number" name="quantity" value="1" min="1" max="<?php echo esc_attr( $product->get_max_purchase_quantity() > 0 ? $product->get_max_purchase_quantity() : 99 ); ?>" inputmode="numeric" aria-label="<?php esc_attr_e( 'Quantity', 'dns-theme-v4' ); ?>">
									<button type="button" data-qty-plus aria-label="<?php esc_attr_e( 'Increase quantity', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'plus', 'h-4 w-4' ); ?></button>
								</div>
								<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $dns_v4_id ); ?>" class="btn btn-accent btn-lg flex-1"><?php dns_v4_the_icon( 'cart', 'h-5 w-5' ); ?><span><?php esc_html_e( 'Add to cart', 'dns-theme-v4' ); ?></span></button>
							</div>
							<ul class="mt-5 grid gap-2 text-sm text-ink/65">
								<li class="flex items-center gap-2"><?php dns_v4_the_icon( 'check', 'h-4 w-4 text-primary', 2.5 ); ?><?php echo $product->get_stock_quantity() && $product->get_stock_quantity() < 10 ? esc_html( sprintf( /* translators: %d stock */ __( 'Only %d left in stock', 'dns-theme-v4' ), $product->get_stock_quantity() ) ) : esc_html__( 'In stock — ready to ship', 'dns-theme-v4' ); ?></li>
								<li class="flex items-center gap-2"><?php dns_v4_the_icon( 'truck', 'h-4 w-4 text-primary' ); ?><?php echo dns_v4_opt( 'free_ship_threshold' ) ? esc_html( sprintf( /* translators: %s amount */ __( 'Free shipping on orders over $%s', 'dns-theme-v4' ), dns_v4_opt( 'free_ship_threshold' ) ) ) : esc_html__( 'Fast local delivery', 'dns-theme-v4' ); ?></li>
								<li class="flex items-center gap-2"><?php dns_v4_the_icon( 'pin', 'h-4 w-4 text-primary' ); ?><?php esc_html_e( 'Free in-store pickup', 'dns-theme-v4' ); ?></li>
							</ul>
						</form>
					<?php elseif ( ! $product->is_type( 'simple' ) ) : ?>
						<div class="wc-legacy-form rounded-card border border-ink/10 p-5"><?php woocommerce_template_single_add_to_cart(); ?></div>
					<?php else : ?>
						<div class="rounded-card border border-ink/10 p-5">
							<p class="font-semibold text-ink"><?php esc_html_e( 'Currently out of stock', 'dns-theme-v4' ); ?></p>
							<?php echo dns_v4_quote_button( __( 'Notify me / order in', 'dns-theme-v4' ), 'btn btn-primary mt-3 w-full', array( 'product' => $product->get_name(), 'interest' => 'Water Care', 'source' => 'out-of-stock' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php endif; ?>

					<?php if ( dns_v4_opt( 'show_trust_boxes' ) ) : ?>
					<ul class="mt-6 grid grid-cols-3 gap-2 text-center text-xs text-ink/60">
						<?php
						$dns_v4_trust = ( $dns_v4_quote || 'reserve' === $dns_v4_mode ) ? array_slice( (array) dns_v4_opt( 'trust_items' ), 0, 3 ) : array(
							array( 'icon' => 'shield', 'text' => __( 'Secure checkout', 'dns-theme-v4' ) ),
							array( 'icon' => 'truck', 'text' => __( 'Fast local shipping', 'dns-theme-v4' ) ),
							array( 'icon' => 'droplet', 'text' => __( 'Free water testing in store', 'dns-theme-v4' ) ),
						);
						foreach ( $dns_v4_trust as $dns_v4_t ) :
							?>
							<li class="rounded-btn bg-surface px-2 py-3"><?php dns_v4_the_icon( $dns_v4_t['icon'], 'mx-auto mb-1.5 h-5 w-5 text-primary' ); ?><?php echo esc_html( $dns_v4_t['text'] ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>

					<p class="mt-5 text-xs text-ink/45">
						<?php if ( $product->get_sku() ) : ?>
							<?php echo esc_html__( 'SKU:', 'dns-theme-v4' ) . ' ' . esc_html( $product->get_sku() ); ?> ·
						<?php endif; ?>
						<?php echo wp_kses_post( wc_get_product_category_list( $dns_v4_id, ', ' ) ); ?>
					</p>
				</div>
			</div>
		</section>
	</div>

	<?php if ( $dns_v4_desc || $dns_v4_specs || $dns_v4_attrs || $dns_v4_video ) : ?>
		<section class="section bg-surface">
			<div class="container-x grid gap-12 lg:grid-cols-[1.3fr_1fr] lg:gap-16">
				<div>
					<?php if ( $dns_v4_desc ) : ?>
						<h2 class="font-display text-3xl text-ink"><?php esc_html_e( 'Overview', 'dns-theme-v4' ); ?></h2>
						<div class="prose-dns-v4 mt-6"><?php echo wp_kses_post( apply_filters( 'the_content', $dns_v4_desc ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals ?></div>
					<?php endif; ?>
					<?php if ( $dns_v4_video ) : ?>
						<div class="mt-10 aspect-video overflow-hidden rounded-card bg-ink"><?php echo wp_oembed_get( $dns_v4_video ) ? wp_oembed_get( $dns_v4_video ) : '<video controls class="h-full w-full" src="' . esc_url( $dns_v4_video ) . '"></video>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
				</div>
				<?php if ( $dns_v4_specs || $dns_v4_attrs ) : ?>
					<div>
						<h2 class="font-display text-3xl text-ink"><?php esc_html_e( 'Specifications', 'dns-theme-v4' ); ?></h2>
						<dl class="mt-6 divide-y divide-ink/10 rounded-card bg-white px-6 ring-1 ring-ink/5">
							<?php foreach ( $dns_v4_specs as $dns_v4_s ) : ?>
								<div class="flex justify-between gap-6 py-4"><dt class="text-ink/60"><?php echo esc_html( $dns_v4_s['label'] ); ?></dt><dd class="text-right font-semibold text-ink"><?php echo esc_html( $dns_v4_s['value'] ); ?></dd></div>
							<?php endforeach; ?>
							<?php foreach ( $dns_v4_attrs as $dns_v4_a ) : ?>
								<div class="flex justify-between gap-6 py-4"><dt class="text-ink/60"><?php echo esc_html( wc_attribute_label( $dns_v4_a->get_name() ) ); ?></dt><dd class="text-right font-semibold text-ink"><?php echo esc_html( implode( ', ', $dns_v4_a->is_taxonomy() ? wc_get_product_terms( $dns_v4_id, $dns_v4_a->get_name(), array( 'fields' => 'names' ) ) : $dns_v4_a->get_options() ) ); ?></dd></div>
							<?php endforeach; ?>
						</dl>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $dns_v4_quote && dns_v4_opt( 'show_why_block' ) ) : ?>
		<?php get_template_part( 'template-parts/home/why' ); ?>
	<?php endif; ?>

	<?php
	// Hot tubs compare against other hot tubs (same brand line); everything else uses WooCommerce's related products.
	if ( $dns_v4_quote && dns_v4_has_term( 'hot-spring-spas', $dns_v4_id ) ) {
		$dns_v4_related = array_values( array_filter( dns_v4_hot_tubs( 12 ), function ( $p ) use ( $dns_v4_id ) {
			return $p->get_id() !== $dns_v4_id;
		} ) );
		$dns_v4_coll    = $dns_v4_meta['collection'];
		usort( $dns_v4_related, function ( $a, $b ) use ( $dns_v4_coll ) {
			return (int) ( dns_v4_tub_meta( $b->get_id() )['collection'] === $dns_v4_coll ) - (int) ( dns_v4_tub_meta( $a->get_id() )['collection'] === $dns_v4_coll );
		} );
		$dns_v4_related = array_slice( $dns_v4_related, 0, 8 );
	} else {
		$dns_v4_related = array_filter( array_map( 'wc_get_product', wc_get_related_products( $dns_v4_id, 8 ) ) );
	}
	if ( $dns_v4_related ) :
		?>
		<section class="section bg-white">
			<div class="container-x">
				<h2 class="font-display text-3xl text-ink sm:text-4xl"><?php echo $dns_v4_quote ? esc_html__( 'Compare similar models', 'dns-theme-v4' ) : esc_html__( 'Frequently bought together', 'dns-theme-v4' ); ?></h2>
				<div class="relative mt-10" data-carousel>
					<ul class="no-scrollbar -mx-4 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth px-4 pb-4 lg:mx-0 lg:px-0" data-carousel-track>
						<?php foreach ( $dns_v4_related as $dns_v4_r ) : ?>
							<li class="w-[70%] shrink-0 snap-start sm:w-[40%] lg:w-[calc(25%-15px)]"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $dns_v4_r ) ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="mt-4 flex justify-end gap-2">
						<button type="button" class="icon-btn border border-ink/15" data-carousel-prev aria-label="<?php esc_attr_e( 'Previous', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow-l' ); ?></button>
						<button type="button" class="icon-btn border border-ink/15" data-carousel-next aria-label="<?php esc_attr_e( 'Next', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow' ); ?></button>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( comments_open() && ! $dns_v4_quote ) : ?>
		<section class="section border-t border-ink/5">
			<div class="container-x mx-auto max-w-3xl"><?php comments_template(); ?></div>
		</section>
	<?php endif; ?>

	<div class="lightbox" data-lightbox-modal hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Image', 'dns-theme-v4' ); ?>">
		<button type="button" class="absolute right-4 top-4 grid h-12 w-12 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" data-lightbox-close aria-label="<?php esc_attr_e( 'Close', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-6 w-6' ); ?></button>
		<img src="" alt="" class="max-h-[90vh] max-w-[92vw] object-contain" data-lightbox-img>
	</div>
	<?php
endwhile;

get_footer();
