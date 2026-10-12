<?php
/**
 * Home: latest journal posts.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_posts = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish', 'meta_key' => '_thumbnail_id', 'suppress_filters' => false ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( ! $lumina_posts ) {
	return;
}
$lumina_blog = get_option( 'page_for_posts' );
?>
<section class="section bg-surface">
	<div class="container-x">
		<div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
			<?php lumina_section_heading( __( 'The journal', 'lumina' ), __( 'Buying guides & ownership tips.', 'lumina' ), '', 'left' ); ?>
			<?php if ( $lumina_blog ) : ?>
				<a href="<?php echo esc_url( get_permalink( $lumina_blog ) ); ?>" class="btn btn-outline reveal self-start lg:self-auto"><?php esc_html_e( 'All articles', 'lumina' ); ?><?php lumina_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="mt-12 grid gap-6 md:grid-cols-3">
			<?php
			global $post;
			foreach ( $lumina_posts as $lumina_i => $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				setup_postdata( $post );
				?>
				<div class="reveal" style="--d:<?php echo (int) $lumina_i * 80; ?>ms"><?php get_template_part( 'template-parts/content/card' ); ?></div>
				<?php
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
