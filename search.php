<?php
/**
 * Search results: products first, then articles & pages.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

$dns_v4_q        = get_search_query();
$dns_v4_products = function_exists( 'wc_get_products' ) ? wc_get_products( array( 's' => $dns_v4_q, 'status' => 'publish', 'limit' => 8 ) ) : array();

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		/* translators: %s search */
		'title'     => sprintf( __( 'Results for “%s”', 'dns-theme-v4' ), esc_html( $dns_v4_q ) ),
		'eyebrow'   => __( 'Search', 'dns-theme-v4' ),
		'no_crumbs' => true,
	)
);
?>
<section class="section pt-10">
	<div class="container-x">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative mb-14 max-w-2xl">
			<label for="s-page" class="sr-only"><?php esc_html_e( 'Search', 'dns-theme-v4' ); ?></label>
			<input id="s-page" type="search" name="s" value="<?php echo esc_attr( $dns_v4_q ); ?>" class="input h-14 pl-12 text-lg">
			<?php dns_v4_the_icon( 'search', 'pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-ink/40' ); ?>
		</form>

		<?php if ( $dns_v4_products ) : ?>
			<h2 class="font-display text-2xl text-ink"><?php esc_html_e( 'Products', 'dns-theme-v4' ); ?></h2>
			<ul class="mt-6 grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4">
				<?php foreach ( $dns_v4_products as $dns_v4_p ) : ?>
					<li><?php get_template_part( 'template-parts/product/card', null, array( 'product' => $dns_v4_p ) ); ?></li>
				<?php endforeach; ?>
			</ul>
			<h2 class="mt-16 font-display text-2xl text-ink"><?php esc_html_e( 'Articles & pages', 'dns-theme-v4' ); ?></h2>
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
			echo dns_v4_pagination( array( 'class' => 'mt-14' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} elseif ( ! $dns_v4_products ) {
			get_template_part( 'template-parts/content/none' );
		}
		?>
	</div>
</section>
<?php
get_footer();
