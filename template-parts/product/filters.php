<?php
/**
 * Shop filters (category tree, price level / price range, help card).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_base    = $args['base'];
$dns_v4_is_tubs = ! empty( $args['is_tubs'] );
$dns_v4_current = is_product_category() ? get_queried_object_id() : 0;

$dns_v4_groups = array(
	__( 'Hot tubs', 'dns-theme-v4' )   => array( 'hot-spring-spas', 'hot-tub-value', 'floor-models' ),
	__( 'Water care', 'dns-theme-v4' ) => array( 'spa-water-care', 'pool-water-care', 'hot-spring-spas-water-care' ),
	__( 'Accessories', 'dns-theme-v4' ) => array( 'hot-spring-spas-accessories', 'snow-tubes' ),
);
?>
<?php foreach ( $dns_v4_groups as $dns_v4_label => $dns_v4_slugs ) : ?>
	<?php
	$dns_v4_terms = array_filter( array_map( 'dns_v4_cat', $dns_v4_slugs ) );
	if ( ! $dns_v4_terms ) {
		continue;
	}
	?>
	<div>
		<p class="eyebrow text-ink/50"><?php echo esc_html( $dns_v4_label ); ?></p>
		<ul class="mt-3 space-y-0.5">
			<?php foreach ( $dns_v4_terms as $dns_v4_t ) : ?>
				<?php $dns_v4_kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $dns_v4_t->term_id, 'hide_empty' => true ) ); ?>
				<li>
					<a href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>" class="filter-link <?php echo $dns_v4_current === $dns_v4_t->term_id ? 'is-active' : ''; ?>"><?php echo esc_html( html_entity_decode( $dns_v4_t->name ) ); ?></a>
					<?php if ( $dns_v4_kids && ! is_wp_error( $dns_v4_kids ) && ( $dns_v4_current === $dns_v4_t->term_id || term_is_ancestor_of( $dns_v4_t, $dns_v4_current, 'product_cat' ) || in_array( $dns_v4_current, wp_list_pluck( $dns_v4_kids, 'term_id' ), true ) ) ) : ?>
						<ul class="ml-3 border-l border-ink/10 pl-3">
							<?php foreach ( $dns_v4_kids as $dns_v4_k ) : ?>
								<li><a href="<?php echo esc_url( get_term_link( $dns_v4_k ) ); ?>" class="filter-link text-sm <?php echo $dns_v4_current === $dns_v4_k->term_id ? 'is-active' : ''; ?>"><?php echo esc_html( html_entity_decode( $dns_v4_k->name ) ); ?> <span class="text-ink/35"><?php echo esc_html( $dns_v4_k->count ); ?></span></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endforeach; ?>

<?php if ( ! $dns_v4_is_tubs ) : ?>
	<div>
		<p class="eyebrow text-ink/50"><?php esc_html_e( 'Price', 'dns-theme-v4' ); ?></p>
		<ul class="mt-3 space-y-0.5">
			<?php
			$dns_v4_ranges = array(
				array( '', '', __( 'Any price', 'dns-theme-v4' ) ),
				array( 0, 25, __( 'Under $25', 'dns-theme-v4' ) ),
				array( 25, 50, __( '$25 – $50', 'dns-theme-v4' ) ),
				array( 50, 100, __( '$50 – $100', 'dns-theme-v4' ) ),
				array( 100, '', __( '$100 & up', 'dns-theme-v4' ) ),
			);
			foreach ( $dns_v4_ranges as $dns_v4_r ) :
				$dns_v4_url    = remove_query_arg( array( 'min_price', 'max_price', 'paged' ), $dns_v4_base );
				$dns_v4_url    = add_query_arg( array_filter( array( 'min_price' => $dns_v4_r[0], 'max_price' => $dns_v4_r[1] ), 'strlen' ), $dns_v4_url );
				$dns_v4_active = (string) $args['min'] === (string) $dns_v4_r[0] && (string) $args['max'] === (string) $dns_v4_r[1];
				?>
				<li><a href="<?php echo esc_url( $dns_v4_url ); ?>" class="filter-link <?php echo $dns_v4_active ? 'is-active' : ''; ?>" rel="nofollow"><?php echo esc_html( $dns_v4_r[2] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<div class="rounded-card bg-surface p-5">
	<p class="font-display text-lg text-ink"><?php esc_html_e( 'Need a hand?', 'dns-theme-v4' ); ?></p>
	<p class="mt-1 text-sm text-ink/60"><?php esc_html_e( 'Our team will point you to exactly the right product.', 'dns-theme-v4' ); ?></p>
	<?php echo dns_v4_quote_button( __( 'Ask an expert', 'dns-theme-v4' ), 'btn btn-primary btn-sm mt-4 w-full', array( 'source' => 'shop-sidebar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php if ( dns_v4_opt( 'phone' ) ) : ?>
		<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="mt-3 flex items-center justify-center gap-2 text-sm font-semibold text-action hover:underline" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
	<?php endif; ?>
</div>
