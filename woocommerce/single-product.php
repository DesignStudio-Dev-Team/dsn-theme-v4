<?php
/**
 * Single product.
 *
 * Quote products (no price — hot tubs) become lead pages: price request,
 * wet-test booking, financing and phone CTAs. Priced products get a fast
 * Store API add-to-cart that also works as a normal form post.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$product = wc_get_product( get_the_ID() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	if ( ! $product ) {
		continue;
	}
	do_action( 'lumina_single_product_schema', $product );

	$lumina_id     = $product->get_id();
	$lumina_quote  = lumina_is_quote_product( $product );
	$lumina_meta   = lumina_tub_meta( $lumina_id );
	$lumina_specs  = lumina_product_specs( $lumina_id );
	$lumina_images = array_values( array_filter( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) ) );
	$lumina_layout = lumina_opt( 'product_layout' );
	$lumina_short  = $product->get_short_description();
	$lumina_desc   = $product->get_description();
	$lumina_video  = get_post_meta( $lumina_id, '_lumina_video', true );
	$lumina_gf     = get_post_meta( $lumina_id, '_dsn_reserve_gf_shortcode', true );
	$lumina_cats   = get_the_terms( $lumina_id, 'product_cat' );
	$lumina_attrs  = array_filter( $product->get_attributes(), function ( $a ) {
		return $a->get_visible();
	} );
	if ( $lumina_quote && ! $lumina_short ) {
		$lumina_short = sprintf(
			/* translators: 1: product, 2: collection */
			__( 'The %1$s%2$s is on display at our showroom — filled, heated and ready for a private wet test. Request today’s price, including current promotions, delivery and setup.', 'lumina' ),
			$product->get_name(),
			$lumina_meta['collection'] ? ' ' . sprintf( __( 'from the %s', 'lumina' ), $lumina_meta['collection'] ) : ''
		);
	}
	?>
	<div class="bg-white">
		<div class="container-x pt-6 sm:pt-8"><?php woocommerce_breadcrumb(); ?></div>

		<section class="container-x grid grid-cols-1 gap-10 py-6 sm:py-8 <?php echo 'sticky' === $lumina_layout ? 'lg:grid-cols-[1.15fr_.85fr] lg:gap-14' : ''; ?>">
			<!-- Gallery -->
			<div class="min-w-0" data-gallery>
				<?php if ( 'stacked' === $lumina_layout && count( $lumina_images ) > 1 ) : ?>
					<div class="grid gap-3 sm:grid-cols-2">
						<?php foreach ( $lumina_images as $lumina_i => $lumina_img ) : ?>
							<button type="button" class="product-stage relative overflow-hidden rounded-card bg-surface <?php echo 0 === $lumina_i ? 'sm:col-span-2 aspect-[16/9]' : 'aspect-[4/3]'; ?>" data-lightbox="<?php echo esc_url( wp_get_attachment_image_url( $lumina_img, 'full' ) ); ?>" aria-label="<?php esc_attr_e( 'Enlarge image', 'lumina' ); ?>">
								<?php echo wp_get_attachment_image( $lumina_img, 'large', false, array( 'class' => 'h-full w-full object-contain p-6', 'loading' => $lumina_i ? 'lazy' : 'eager' ) ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="<?php echo 'sticky' === $lumina_layout ? 'lg:sticky lg:top-[calc(7rem+var(--lumina-adminbar))]' : ''; ?>">
						<button type="button" class="product-stage group relative block aspect-square w-full overflow-hidden rounded-card bg-surface sm:aspect-[5/4]" data-lightbox="<?php echo esc_url( $lumina_images ? wp_get_attachment_image_url( $lumina_images[0], 'full' ) : '' ); ?>" data-gallery-main aria-label="<?php esc_attr_e( 'Enlarge image', 'lumina' ); ?>">
							<div class="absolute inset-[12%] rounded-full bg-white shadow-[0_40px_120px_-40px_rgb(var(--c-ink)/.35)]"></div>
							<?php
							if ( $lumina_images ) {
								echo wp_get_attachment_image( $lumina_images[0], 'large', false, array( 'class' => 'relative h-full w-full object-contain p-6 transition duration-500 group-hover:scale-[1.03] sm:p-10', 'loading' => 'eager', 'fetchpriority' => 'high', 'data-gallery-img' => '1' ) );
							} else {
								echo wc_placeholder_img( 'large', array( 'class' => 'h-full w-full object-cover' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}
							?>
							<span class="absolute bottom-4 right-4 grid h-10 w-10 place-items-center rounded-full bg-white/90 text-ink opacity-0 shadow transition group-hover:opacity-100"><?php lumina_the_icon( 'search', 'h-4 w-4' ); ?></span>
						</button>
						<?php if ( count( $lumina_images ) > 1 ) : ?>
							<div class="no-scrollbar mt-3 flex gap-3 overflow-x-auto">
								<?php foreach ( $lumina_images as $lumina_i => $lumina_img ) : ?>
									<button type="button" class="thumb product-stage h-20 w-20 shrink-0 overflow-hidden rounded-btn bg-surface ring-2 ring-transparent transition aria-[current=true]:ring-primary sm:h-24 sm:w-24" data-gallery-thumb data-full="<?php echo esc_url( wp_get_attachment_image_url( $lumina_img, 'full' ) ); ?>" data-large="<?php echo esc_url( wp_get_attachment_image_url( $lumina_img, 'large' ) ); ?>" aria-current="<?php echo $lumina_i ? 'false' : 'true'; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d image number */ __( 'Show image %d', 'lumina' ), $lumina_i + 1 ) ); ?>">
										<?php echo wp_get_attachment_image( $lumina_img, 'thumbnail', false, array( 'class' => 'h-full w-full object-contain p-1.5' ) ); ?>
									</button>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>

			<!-- Details -->
			<div class="<?php echo 'sticky' === $lumina_layout ? 'lg:sticky lg:top-[calc(7rem+var(--lumina-adminbar))] lg:self-start' : 'grid gap-10 lg:grid-cols-2'; ?>">
				<div>
					<div class="flex items-start justify-between gap-4">
						<div>
							<p class="eyebrow text-primary"><?php echo esc_html( $lumina_meta['collection'] ? $lumina_meta['collection'] : ( $lumina_cats && ! is_wp_error( $lumina_cats ) ? html_entity_decode( $lumina_cats[0]->name ) : '' ) ); ?><?php echo $lumina_meta['tier'] ? ' · ' . esc_html( $lumina_meta['tier'] ) : ''; ?></p>
							<h1 class="mt-2 font-display text-4xl leading-tight tracking-tight text-ink sm:text-5xl"><?php the_title(); ?></h1>
						</div>
						<button type="button" class="save-btn save-btn--lg mt-1 shrink-0" data-save="<?php echo esc_attr( $lumina_id ); ?>" aria-pressed="false" aria-label="<?php esc_attr_e( 'Save to shortlist', 'lumina' ); ?>"><?php lumina_the_icon( 'heart', 'h-5 w-5' ); ?></button>
					</div>

					<?php if ( $product->get_review_count() ) : ?>
						<p class="mt-3 flex items-center gap-2 text-sm text-ink/60"><?php echo wc_get_rating_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( sprintf( /* translators: %d reviews */ _n( '%d review', '%d reviews', $product->get_review_count(), 'lumina' ), $product->get_review_count() ) ); ?></p>
					<?php endif; ?>

					<div class="mt-5 text-2xl text-ink">
						<?php if ( $lumina_quote ) : ?>
							<p class="inline-flex items-center gap-2 rounded-full bg-accent/10 px-4 py-1.5 text-sm font-semibold text-accent"><?php lumina_the_icon( 'gift', 'h-4 w-4' ); ?><?php esc_html_e( 'Ask about current promotions and today’s price', 'lumina' ); ?></p>
						<?php else : ?>
							<?php lumina_price_block( $product ); ?>
						<?php endif; ?>
					</div>

					<?php if ( $lumina_short ) : ?>
						<div class="prose-lumina mt-6 text-ink/70"><?php echo wp_kses_post( wpautop( $lumina_short ) ); ?></div>
					<?php endif; ?>

					<?php if ( $lumina_specs ) : ?>
						<dl class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3">
							<?php foreach ( array_slice( $lumina_specs, 0, 6 ) as $lumina_s ) : ?>
								<div class="rounded-btn bg-surface px-4 py-3">
									<dt class="text-[11px] font-semibold uppercase tracking-[.14em] text-ink/45"><?php echo esc_html( $lumina_s['label'] ); ?></dt>
									<dd class="mt-0.5 font-semibold text-ink"><?php echo esc_html( $lumina_s['value'] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>
				</div>

				<div class="<?php echo 'sticky' === $lumina_layout ? 'mt-8' : ''; ?>">
					<?php if ( $lumina_quote ) : ?>
						<div class="rounded-card border border-ink/10 p-5 sm:p-6">
							<div class="grid gap-3 sm:grid-cols-2">
								<?php echo lumina_quote_button( __( 'Get today’s price', 'lumina' ), 'btn btn-accent btn-lg w-full sm:col-span-2', array( 'product' => $product->get_name(), 'image' => $lumina_images ? wp_get_attachment_image_url( $lumina_images[0], 'thumbnail' ) : '', 'interest' => lumina_interest( 'Hot Tubs' ), 'source' => 'product' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php echo lumina_quote_button( __( 'Book a wet test', 'lumina' ), 'btn btn-outline w-full', array( 'product' => $product->get_name(), 'interest' => lumina_interest( 'Hot Tubs' ), 'source' => 'product-wet-test', 'title' => __( 'Book your private wet test', 'lumina' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php if ( lumina_opt( 'phone' ) ) : ?>
									<a href="<?php echo esc_url( lumina_tel() ); ?>" class="btn btn-outline w-full" data-track="call"><?php lumina_the_icon( 'phone', 'h-4 w-4' ); ?><?php esc_html_e( 'Call now', 'lumina' ); ?></a>
								<?php endif; ?>
							</div>
							<?php if ( lumina_opt( 'financing_enabled' ) ) : ?>
								<a href="<?php echo esc_url( home_url( '/#financing' ) ); ?>" class="mt-4 flex items-center justify-between gap-3 rounded-btn bg-surface px-4 py-3 text-sm">
									<span class="flex items-center gap-2 text-ink/75"><?php lumina_the_icon( 'dollar', 'h-4 w-4 text-primary' ); ?><?php esc_html_e( 'Flexible financing with approved credit', 'lumina' ); ?></span>
									<span class="font-semibold text-primary"><?php esc_html_e( 'Estimate', 'lumina' ); ?> →</span>
								</a>
							<?php endif; ?>
						</div>
						<?php if ( $lumina_gf ) : ?>
							<details class="mt-4 rounded-card border border-ink/10 p-5">
								<summary class="cursor-pointer font-semibold text-ink"><?php esc_html_e( 'Reserve this model', 'lumina' ); ?></summary>
								<div class="mt-4"><?php echo do_shortcode( $lumina_gf ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							</details>
						<?php endif; ?>
					<?php elseif ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) : ?>
						<form class="rounded-card border border-ink/10 p-5 sm:p-6" method="post" action="<?php echo esc_url( $product->get_permalink() ); ?>" data-add-to-cart-form="<?php echo esc_attr( $lumina_id ); ?>">
							<div class="flex gap-3">
								<div class="qty" data-qty>
									<button type="button" data-qty-minus aria-label="<?php esc_attr_e( 'Decrease quantity', 'lumina' ); ?>"><?php lumina_the_icon( 'minus', 'h-4 w-4' ); ?></button>
									<input type="number" name="quantity" value="1" min="1" max="<?php echo esc_attr( $product->get_max_purchase_quantity() > 0 ? $product->get_max_purchase_quantity() : 99 ); ?>" inputmode="numeric" aria-label="<?php esc_attr_e( 'Quantity', 'lumina' ); ?>">
									<button type="button" data-qty-plus aria-label="<?php esc_attr_e( 'Increase quantity', 'lumina' ); ?>"><?php lumina_the_icon( 'plus', 'h-4 w-4' ); ?></button>
								</div>
								<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $lumina_id ); ?>" class="btn btn-accent btn-lg flex-1"><?php lumina_the_icon( 'cart', 'h-5 w-5' ); ?><span><?php esc_html_e( 'Add to cart', 'lumina' ); ?></span></button>
							</div>
							<ul class="mt-5 grid gap-2 text-sm text-ink/65">
								<li class="flex items-center gap-2"><?php lumina_the_icon( 'check', 'h-4 w-4 text-primary', 2.5 ); ?><?php echo $product->get_stock_quantity() && $product->get_stock_quantity() < 10 ? esc_html( sprintf( /* translators: %d stock */ __( 'Only %d left in stock', 'lumina' ), $product->get_stock_quantity() ) ) : esc_html__( 'In stock — ready to ship', 'lumina' ); ?></li>
								<li class="flex items-center gap-2"><?php lumina_the_icon( 'truck', 'h-4 w-4 text-primary' ); ?><?php echo lumina_opt( 'free_ship_threshold' ) ? esc_html( sprintf( /* translators: %s amount */ __( 'Free shipping on orders over $%s', 'lumina' ), lumina_opt( 'free_ship_threshold' ) ) ) : esc_html__( 'Fast local delivery', 'lumina' ); ?></li>
								<li class="flex items-center gap-2"><?php lumina_the_icon( 'pin', 'h-4 w-4 text-primary' ); ?><?php esc_html_e( 'Free in-store pickup', 'lumina' ); ?></li>
							</ul>
						</form>
					<?php elseif ( ! $product->is_type( 'simple' ) ) : ?>
						<div class="wc-legacy-form rounded-card border border-ink/10 p-5"><?php woocommerce_template_single_add_to_cart(); ?></div>
					<?php else : ?>
						<div class="rounded-card border border-ink/10 p-5">
							<p class="font-semibold text-ink"><?php esc_html_e( 'Currently out of stock', 'lumina' ); ?></p>
							<?php echo lumina_quote_button( __( 'Notify me / order in', 'lumina' ), 'btn btn-primary mt-3 w-full', array( 'product' => $product->get_name(), 'interest' => lumina_interest( 'Water Care' ), 'source' => 'out-of-stock' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					<?php endif; ?>

					<ul class="mt-6 grid grid-cols-3 gap-2 text-center text-xs text-ink/60">
						<?php
						$lumina_trust = $lumina_quote ? array_slice( (array) lumina_opt( 'trust_items' ), 0, 3 ) : array(
							array( 'icon' => 'shield', 'text' => __( 'Secure checkout', 'lumina' ) ),
							array( 'icon' => 'truck', 'text' => __( 'Fast local shipping', 'lumina' ) ),
							array( 'icon' => 'droplet', 'text' => __( 'Free water testing in store', 'lumina' ) ),
						);
						foreach ( $lumina_trust as $lumina_t ) :
							?>
							<li class="rounded-btn bg-surface px-2 py-3"><?php lumina_the_icon( $lumina_t['icon'], 'mx-auto mb-1.5 h-5 w-5 text-primary' ); ?><?php echo esc_html( $lumina_t['text'] ); ?></li>
						<?php endforeach; ?>
					</ul>

					<p class="mt-5 text-xs text-ink/45">
						<?php if ( $product->get_sku() ) : ?>
							<?php echo esc_html__( 'SKU:', 'lumina' ) . ' ' . esc_html( $product->get_sku() ); ?> ·
						<?php endif; ?>
						<?php echo wp_kses_post( wc_get_product_category_list( $lumina_id, ', ' ) ); ?>
					</p>
				</div>
			</div>
		</section>
	</div>

	<?php if ( $lumina_desc || $lumina_specs || $lumina_attrs || $lumina_video ) : ?>
		<section class="section bg-surface">
			<div class="container-x grid gap-12 lg:grid-cols-[1.3fr_1fr] lg:gap-16">
				<div>
					<?php if ( $lumina_desc ) : ?>
						<h2 class="font-display text-3xl text-ink"><?php esc_html_e( 'Overview', 'lumina' ); ?></h2>
						<div class="prose-lumina mt-6"><?php echo wp_kses_post( apply_filters( 'the_content', $lumina_desc ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals ?></div>
					<?php endif; ?>
					<?php if ( $lumina_video ) : ?>
						<div class="mt-10 aspect-video overflow-hidden rounded-card bg-ink"><?php echo wp_oembed_get( $lumina_video ) ? wp_oembed_get( $lumina_video ) : '<video controls class="h-full w-full" src="' . esc_url( $lumina_video ) . '"></video>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
				</div>
				<?php if ( $lumina_specs || $lumina_attrs ) : ?>
					<div>
						<h2 class="font-display text-3xl text-ink"><?php esc_html_e( 'Specifications', 'lumina' ); ?></h2>
						<dl class="mt-6 divide-y divide-ink/10 rounded-card bg-white px-6 ring-1 ring-ink/5">
							<?php foreach ( $lumina_specs as $lumina_s ) : ?>
								<div class="flex justify-between gap-6 py-4"><dt class="text-ink/60"><?php echo esc_html( $lumina_s['label'] ); ?></dt><dd class="text-right font-semibold text-ink"><?php echo esc_html( $lumina_s['value'] ); ?></dd></div>
							<?php endforeach; ?>
							<?php foreach ( $lumina_attrs as $lumina_a ) : ?>
								<div class="flex justify-between gap-6 py-4"><dt class="text-ink/60"><?php echo esc_html( wc_attribute_label( $lumina_a->get_name() ) ); ?></dt><dd class="text-right font-semibold text-ink"><?php echo esc_html( implode( ', ', $lumina_a->is_taxonomy() ? wc_get_product_terms( $lumina_id, $lumina_a->get_name(), array( 'fields' => 'names' ) ) : $lumina_a->get_options() ) ); ?></dd></div>
							<?php endforeach; ?>
						</dl>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $lumina_quote ) : ?>
		<?php get_template_part( 'template-parts/home/why' ); ?>
	<?php endif; ?>

	<?php
	// Hot tubs compare against other hot tubs (same brand line); everything else uses WooCommerce's related products.
	if ( $lumina_quote && lumina_has_term( 'hot-spring-spas', $lumina_id ) ) {
		$lumina_related = array_values( array_filter( lumina_hot_tubs( 12 ), function ( $p ) use ( $lumina_id ) {
			return $p->get_id() !== $lumina_id;
		} ) );
		$lumina_coll    = $lumina_meta['collection'];
		usort( $lumina_related, function ( $a, $b ) use ( $lumina_coll ) {
			return (int) ( lumina_tub_meta( $b->get_id() )['collection'] === $lumina_coll ) - (int) ( lumina_tub_meta( $a->get_id() )['collection'] === $lumina_coll );
		} );
		$lumina_related = array_slice( $lumina_related, 0, 8 );
	} else {
		$lumina_related = array_filter( array_map( 'wc_get_product', wc_get_related_products( $lumina_id, 8 ) ) );
	}
	if ( $lumina_related ) :
		?>
		<section class="section bg-white">
			<div class="container-x">
				<h2 class="font-display text-3xl text-ink sm:text-4xl"><?php echo $lumina_quote ? esc_html__( 'Compare similar models', 'lumina' ) : esc_html__( 'Frequently bought together', 'lumina' ); ?></h2>
				<div class="relative mt-10" data-carousel>
					<ul class="no-scrollbar -mx-4 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth px-4 pb-4 lg:mx-0 lg:px-0" data-carousel-track>
						<?php foreach ( $lumina_related as $lumina_r ) : ?>
							<li class="w-[70%] shrink-0 snap-start sm:w-[40%] lg:w-[calc(25%-15px)]"><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $lumina_r ) ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="mt-4 flex justify-end gap-2">
						<button type="button" class="icon-btn border border-ink/15" data-carousel-prev aria-label="<?php esc_attr_e( 'Previous', 'lumina' ); ?>"><?php lumina_the_icon( 'arrow-l' ); ?></button>
						<button type="button" class="icon-btn border border-ink/15" data-carousel-next aria-label="<?php esc_attr_e( 'Next', 'lumina' ); ?>"><?php lumina_the_icon( 'arrow' ); ?></button>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( comments_open() && ! $lumina_quote ) : ?>
		<section class="section border-t border-ink/5">
			<div class="container-x mx-auto max-w-3xl"><?php comments_template(); ?></div>
		</section>
	<?php endif; ?>

	<div class="lightbox" data-lightbox-modal hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Image', 'lumina' ); ?>">
		<button type="button" class="absolute right-4 top-4 grid h-12 w-12 place-items-center rounded-full bg-white/10 text-white hover:bg-white/20" data-lightbox-close aria-label="<?php esc_attr_e( 'Close', 'lumina' ); ?>"><?php lumina_the_icon( 'close', 'h-6 w-6' ); ?></button>
		<img src="" alt="" class="max-h-[90vh] max-w-[92vw] object-contain" data-lightbox-img>
	</div>
	<?php
endwhile;

get_footer();
