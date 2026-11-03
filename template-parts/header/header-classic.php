<?php
/**
 * Header layout: Classic — logo left, navigation, actions + CTA right.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="site-header <?php echo dns_v4_opt( 'header_sticky' ) ? 'is-sticky' : ''; ?>" data-header>
	<?php get_template_part( 'template-parts/header/topbar' ); ?>
	<div class="header-bar bg-white/95 backdrop-blur-md">
		<div class="container-x flex h-[76px] items-center justify-between gap-6 lg:max-xl:gap-3">
			<?php dns_v4_logo(); ?>
			<nav class="hidden flex-1 justify-center lg:flex" aria-label="<?php esc_attr_e( 'Main', 'dns-theme-v4' ); ?>">
				<?php dns_v4_nav_desktop( dns_v4_nav_tree() ); ?>
			</nav>
			<?php get_template_part( 'template-parts/header/actions' ); ?>
		</div>
	</div>
</header>
