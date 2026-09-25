<?php
/**
 * Header layout: Classic — logo left, navigation, actions + CTA right.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="site-header <?php echo lumina_opt( 'header_sticky' ) ? 'is-sticky' : ''; ?>" data-header>
	<?php get_template_part( 'template-parts/header/topbar' ); ?>
	<div class="header-bar bg-white/95 backdrop-blur-md">
		<div class="container-x flex h-[76px] items-center justify-between gap-6">
			<?php lumina_logo(); ?>
			<nav class="hidden flex-1 justify-center lg:flex" aria-label="<?php esc_attr_e( 'Main', 'lumina' ); ?>">
				<?php lumina_nav_desktop( lumina_nav_tree() ); ?>
			</nav>
			<?php get_template_part( 'template-parts/header/actions' ); ?>
		</div>
	</div>
</header>
