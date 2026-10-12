<?php
/**
 * Blog index / fallback.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

$dns_v4_blog = (int) get_option( 'page_for_posts' );
$dns_v4_cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 8, 'exclude' => array( 1 ) ) );

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		'title'     => is_home() && $dns_v4_blog ? get_the_title( $dns_v4_blog ) : get_the_archive_title(),
		'eyebrow'   => __( 'The journal', 'dns-theme-v4' ),
		'text'      => __( 'Buying guides, water care how-tos and backyard inspiration from our team.', 'dns-theme-v4' ),
		'no_crumbs' => true,
	)
);
?>
<section class="section pt-10 sm:pt-12">
	<div class="container-x">
		<?php if ( $dns_v4_cats ) : ?>
			<nav class="no-scrollbar -mx-4 mb-12 flex gap-2 overflow-x-auto px-4" aria-label="<?php esc_attr_e( 'Categories', 'dns-theme-v4' ); ?>">
				<a href="<?php echo esc_url( $dns_v4_blog ? get_permalink( $dns_v4_blog ) : home_url( '/' ) ); ?>" class="chip <?php echo is_home() ? 'chip--active' : ''; ?>"><?php esc_html_e( 'All', 'dns-theme-v4' ); ?></a>
				<?php foreach ( $dns_v4_cats as $dns_v4_c ) : ?>
					<a href="<?php echo esc_url( get_category_link( $dns_v4_c ) ); ?>" class="chip <?php echo is_category( $dns_v4_c->term_id ) ? 'chip--active' : ''; ?>"><?php echo esc_html( $dns_v4_c->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/content/posts-loop' ); ?>
	</div>
</section>
<?php
get_footer();
