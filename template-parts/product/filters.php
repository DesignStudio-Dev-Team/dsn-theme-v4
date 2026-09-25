<?php
/**
 * Shop filters (category tree, price level / price range, help card).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_base    = $args['base'];
$lumina_is_tubs = ! empty( $args['is_tubs'] );
$lumina_current = is_product_category() ? get_queried_object_id() : 0;

$lumina_groups = array(
	__( 'Hot tubs', 'lumina' )   => array( 'hot-spring-spas', 'hot-tub-value', 'floor-models' ),
	__( 'Water care', 'lumina' ) => array( 'spa-water-care', 'pool-water-care', 'hot-spring-spas-water-care' ),
	__( 'Accessories', 'lumina' ) => array( 'hot-spring-spas-accessories', 'snow-tubes' ),
);
?>
<?php foreach ( $lumina_groups as $lumina_label => $lumina_slugs ) : ?>
	<?php
	$lumina_terms = array_filter( array_map( 'lumina_cat', $lumina_slugs ) );
	if ( ! $lumina_terms ) {
		continue;
	}
	?>
	<div>
		<p class="eyebrow text-ink/50"><?php echo esc_html( $lumina_label ); ?></p>
		<ul class="mt-3 space-y-0.5">
			<?php foreach ( $lumina_terms as $lumina_t ) : ?>
				<?php $lumina_kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $lumina_t->term_id, 'hide_empty' => true ) ); ?>
				<li>
					<a href="<?php echo esc_url( get_term_link( $lumina_t ) ); ?>" class="filter-link <?php echo $lumina_current === $lumina_t->term_id ? 'is-active' : ''; ?>"><?php echo esc_html( html_entity_decode( $lumina_t->name ) ); ?></a>
					<?php if ( $lumina_kids && ! is_wp_error( $lumina_kids ) && ( $lumina_current === $lumina_t->term_id || term_is_ancestor_of( $lumina_t, $lumina_current, 'product_cat' ) || in_array( $lumina_current, wp_list_pluck( $lumina_kids, 'term_id' ), true ) ) ) : ?>
						<ul class="ml-3 border-l border-ink/10 pl-3">
							<?php foreach ( $lumina_kids as $lumina_k ) : ?>
								<li><a href="<?php echo esc_url( get_term_link( $lumina_k ) ); ?>" class="filter-link text-sm <?php echo $lumina_current === $lumina_k->term_id ? 'is-active' : ''; ?>"><?php echo esc_html( html_entity_decode( $lumina_k->name ) ); ?> <span class="text-ink/35"><?php echo esc_html( $lumina_k->count ); ?></span></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endforeach; ?>

<?php if ( ! $lumina_is_tubs ) : ?>
	<div>
		<p class="eyebrow text-ink/50"><?php esc_html_e( 'Price', 'lumina' ); ?></p>
		<ul class="mt-3 space-y-0.5">
			<?php
			$lumina_ranges = array(
				array( '', '', __( 'Any price', 'lumina' ) ),
				array( 0, 25, __( 'Under $25', 'lumina' ) ),
				array( 25, 50, __( '$25 – $50', 'lumina' ) ),
				array( 50, 100, __( '$50 – $100', 'lumina' ) ),
				array( 100, '', __( '$100 & up', 'lumina' ) ),
			);
			foreach ( $lumina_ranges as $lumina_r ) :
				$lumina_url    = remove_query_arg( array( 'min_price', 'max_price', 'paged' ), $lumina_base );
				$lumina_url    = add_query_arg( array_filter( array( 'min_price' => $lumina_r[0], 'max_price' => $lumina_r[1] ), 'strlen' ), $lumina_url );
				$lumina_active = (string) $args['min'] === (string) $lumina_r[0] && (string) $args['max'] === (string) $lumina_r[1];
				?>
				<li><a href="<?php echo esc_url( $lumina_url ); ?>" class="filter-link <?php echo $lumina_active ? 'is-active' : ''; ?>" rel="nofollow"><?php echo esc_html( $lumina_r[2] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
<?php endif; ?>

<div class="rounded-card bg-surface p-5">
	<p class="font-display text-lg text-ink"><?php esc_html_e( 'Need a hand?', 'lumina' ); ?></p>
	<p class="mt-1 text-sm text-ink/60"><?php esc_html_e( 'Our team will point you to exactly the right product.', 'lumina' ); ?></p>
	<?php echo lumina_quote_button( __( 'Ask an expert', 'lumina' ), 'btn btn-primary btn-sm mt-4 w-full', array( 'source' => 'shop-sidebar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php if ( lumina_opt( 'phone' ) ) : ?>
		<a href="<?php echo esc_url( lumina_tel() ); ?>" class="mt-3 flex items-center justify-center gap-2 text-sm font-semibold text-primary" data-track="call"><?php lumina_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( lumina_opt( 'phone' ) ); ?></a>
	<?php endif; ?>
</div>
