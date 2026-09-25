<?php
/**
 * Search results: products first, then articles & pages.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();

$lumina_q        = get_search_query();
$lumina_products = function_exists( 'wc_get_products' ) ? wc_get_products( array( 's' => $lumina_q, 'status' => 'publish', 'limit' => 8 ) ) : array();

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		/* translators: %s search */
		'title'     => sprintf( __( 'Results for “%s”', 'lumina' ), esc_html( $lumina_q ) ),
		'eyebrow'   => __( 'Search', 'lumina' ),
		'no_crumbs' => true,
	)
);
?>
<section class="section pt-10">
	<div class="container-x">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative mb-14 max-w-2xl">
			<label for="s-page" class="sr-only"><?php esc_html_e( 'Search', 'lumina' ); ?></label>
			<input id="s-page" type="search" name="s" value="<?php echo esc_attr( $lumina_q ); ?>" class="input h-14 pl-12 text-lg">
			<?php lumina_the_icon( 'search', 'pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-ink/40' ); ?>
		</form>

		<?php if ( $lumina_products ) : ?>
			<h2 class="font-display text-2xl text-ink"><?php esc_html_e( 'Products', 'lumina' ); ?></h2>
			<ul class="mt-6 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
				<?php foreach ( $lumina_products as $lumina_p ) : ?>
					<li><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $lumina_p ) ); ?></li>
				<?php endforeach; ?>
			</ul>
			<h2 class="mt-16 font-display text-2xl text-ink"><?php esc_html_e( 'Articles & pages', 'lumina' ); ?></h2>
			<div class="mt-6"></div>
		<?php endif; ?>

		<?php
		if ( have_posts() ) {
			echo '<div class="grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">';
			while ( have_posts() ) {
				the_post();
				if ( 'product' === get_post_type() ) {
					continue;
				}
				get_template_part( 'template-parts/content/card', null, array( 'excerpt' => true ) );
			}
			echo '</div>';
			the_posts_pagination( array( 'class' => 'pager mt-16' ) );
		} elseif ( ! $lumina_products ) {
			get_template_part( 'template-parts/content/none' );
		}
		?>
	</div>
</section>
<?php
get_footer();
