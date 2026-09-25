<?php
/**
 * Blog index / fallback.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();

$lumina_blog = (int) get_option( 'page_for_posts' );
$lumina_cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 8, 'exclude' => array( 1 ) ) );

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		'title'     => is_home() && $lumina_blog ? get_the_title( $lumina_blog ) : get_the_archive_title(),
		'eyebrow'   => __( 'The journal', 'lumina' ),
		'text'      => __( 'Buying guides, water care how-tos and backyard inspiration from our team.', 'lumina' ),
		'no_crumbs' => true,
	)
);
?>
<section class="section pt-10 sm:pt-12">
	<div class="container-x">
		<?php if ( $lumina_cats ) : ?>
			<nav class="no-scrollbar -mx-4 mb-12 flex gap-2 overflow-x-auto px-4" aria-label="<?php esc_attr_e( 'Categories', 'lumina' ); ?>">
				<a href="<?php echo esc_url( $lumina_blog ? get_permalink( $lumina_blog ) : home_url( '/' ) ); ?>" class="chip <?php echo is_home() ? 'chip--active' : ''; ?>"><?php esc_html_e( 'All', 'lumina' ); ?></a>
				<?php foreach ( $lumina_cats as $lumina_c ) : ?>
					<a href="<?php echo esc_url( get_category_link( $lumina_c ) ); ?>" class="chip <?php echo is_category( $lumina_c->term_id ) ? 'chip--active' : ''; ?>"><?php echo esc_html( $lumina_c->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/content/posts-loop' ); ?>
	</div>
</section>
<?php
get_footer();
