<?php
/**
 * Template Name: Blog Landing
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();

$lumina_id    = get_queried_object_id();
$lumina_per   = max( 3, (int) get_post_meta( $lumina_id, '_dsn_blog_landing_per_page', true ) );
$lumina_intro = get_post_meta( $lumina_id, '_dsn_blog_landing_intro', true );
$lumina_cat   = isset( $_GET['topic'] ) ? absint( $_GET['topic'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
$lumina_paged = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		'eyebrow' => __( 'The journal', 'lumina' ),
		// The legacy intro describes the template to editors — only show it if it has been rewritten.
		'text'    => ( $lumina_intro && false === stripos( $lumina_intro, 'template' ) ) ? $lumina_intro : __( 'Buying guides, water care how-tos and backyard inspiration.', 'lumina' ),
	)
);

// Swap the main query so posts-loop.php & pagination work unchanged.
global $wp_query;
$lumina_main = $wp_query;
$wp_query    = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $lumina_per, 'paged' => $lumina_paged, 'cat' => $lumina_cat ) ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
$lumina_cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 8, 'exclude' => array( 1 ) ) );
?>
<section class="section pt-10 sm:pt-12">
	<div class="container-x">
		<nav class="no-scrollbar -mx-4 mb-12 flex gap-2 overflow-x-auto px-4" aria-label="<?php esc_attr_e( 'Topics', 'lumina' ); ?>">
			<a href="<?php echo esc_url( get_permalink( $lumina_id ) ); ?>" class="chip <?php echo $lumina_cat ? '' : 'chip--active'; ?>"><?php esc_html_e( 'All', 'lumina' ); ?></a>
			<?php foreach ( $lumina_cats as $lumina_c ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'topic', $lumina_c->term_id, get_permalink( $lumina_id ) ) ); ?>" class="chip <?php echo $lumina_cat === $lumina_c->term_id ? 'chip--active' : ''; ?>"><?php echo esc_html( $lumina_c->name ); ?></a>
			<?php endforeach; ?>
		</nav>
		<?php get_template_part( 'template-parts/content/posts-loop' ); ?>
	</div>
</section>
<?php
$wp_query = $lumina_main; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
wp_reset_postdata();
get_footer();
