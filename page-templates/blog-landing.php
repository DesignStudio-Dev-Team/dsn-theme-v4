<?php
/**
 * Template Name: Blog Landing
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

$dns_v4_id    = get_queried_object_id();
$dns_v4_per   = max( 3, (int) get_post_meta( $dns_v4_id, '_dsn_blog_landing_per_page', true ) );
$dns_v4_intro = get_post_meta( $dns_v4_id, '_dsn_blog_landing_intro', true );
$dns_v4_cat   = isset( $_GET['topic'] ) ? absint( $_GET['topic'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
$dns_v4_paged = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		'eyebrow' => __( 'The journal', 'dns-theme-v4' ),
		// The legacy intro describes the template to editors — only show it if it has been rewritten.
		'text'    => ( $dns_v4_intro && false === stripos( $dns_v4_intro, 'template' ) ) ? $dns_v4_intro : __( 'Buying guides, water care how-tos and backyard inspiration.', 'dns-theme-v4' ),
	)
);

// Swap the main query so posts-loop.php & pagination work unchanged.
global $wp_query;
$dns_v4_main = $wp_query;
$wp_query    = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $dns_v4_per, 'paged' => $dns_v4_paged, 'cat' => $dns_v4_cat ) ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
$dns_v4_cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 8, 'exclude' => array( 1 ) ) );
?>
<section class="section pt-10 sm:pt-12">
	<div class="container-x">
		<nav class="no-scrollbar -mx-4 mb-12 flex gap-2 overflow-x-auto px-4" aria-label="<?php esc_attr_e( 'Topics', 'dns-theme-v4' ); ?>">
			<a href="<?php echo esc_url( get_permalink( $dns_v4_id ) ); ?>" class="chip <?php echo $dns_v4_cat ? '' : 'chip--active'; ?>"><?php esc_html_e( 'All', 'dns-theme-v4' ); ?></a>
			<?php foreach ( $dns_v4_cats as $dns_v4_c ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'topic', $dns_v4_c->term_id, get_permalink( $dns_v4_id ) ) ); ?>" class="chip <?php echo $dns_v4_cat === $dns_v4_c->term_id ? 'chip--active' : ''; ?>"><?php echo esc_html( $dns_v4_c->name ); ?></a>
			<?php endforeach; ?>
		</nav>
		<?php get_template_part( 'template-parts/content/posts-loop' ); ?>
	</div>
</section>
<?php
$wp_query = $dns_v4_main; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
wp_reset_postdata();
get_footer();
