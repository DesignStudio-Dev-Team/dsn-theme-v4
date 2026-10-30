<?php
/**
 * Home: latest blog posts (section key `journal`, kept so saved section
 * order and visibility keep working).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_posts = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish', 'meta_key' => '_thumbnail_id', 'suppress_filters' => false ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( ! $dns_v4_posts ) {
	return;
}
$dns_v4_blog = get_option( 'page_for_posts' );
?>
<section class="section bg-surface">
	<div class="container-x">
		<div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
			<?php dns_v4_section_heading( __( 'The blog', 'dns-theme-v4' ), __( 'Buying guides & ownership tips.', 'dns-theme-v4' ), '', 'left' ); ?>
			<?php if ( $dns_v4_blog ) : ?>
				<a href="<?php echo esc_url( get_permalink( $dns_v4_blog ) ); ?>" class="btn btn-outline reveal self-start lg:self-auto"><?php esc_html_e( 'All articles', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="mt-12 grid gap-6 md:grid-cols-3">
			<?php
			global $post;
			foreach ( $dns_v4_posts as $dns_v4_i => $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				setup_postdata( $post );
				?>
				<div class="reveal" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms"><?php get_template_part( 'template-parts/content/card' ); ?></div>
				<?php
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
