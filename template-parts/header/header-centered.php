<?php
/**
 * Header layout: Boutique — centered logo with navigation split either side.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_tree  = lumina_nav_tree();
$lumina_half  = (int) ceil( count( $lumina_tree ) / 2 );
$lumina_left  = array_slice( $lumina_tree, 0, $lumina_half );
$lumina_right = array_slice( $lumina_tree, $lumina_half );
?>
<header class="site-header <?php echo lumina_opt( 'header_sticky' ) ? 'is-sticky' : ''; ?>" data-header>
	<?php get_template_part( 'template-parts/header/topbar' ); ?>
	<div class="header-bar bg-white/95 backdrop-blur-md">
		<div class="container-x grid h-[84px] grid-cols-[auto_1fr_auto] items-center gap-4 lg:grid-cols-[1fr_auto_1fr]">
			<nav class="hidden lg:flex" aria-label="<?php esc_attr_e( 'Main', 'lumina' ); ?>">
				<?php lumina_nav_desktop( $lumina_left ); ?>
			</nav>
			<div class="flex justify-start lg:justify-center"><?php lumina_logo(); ?></div>
			<div class="flex items-center justify-end gap-4">
				<nav class="hidden lg:flex" aria-label="<?php esc_attr_e( 'Main (continued)', 'lumina' ); ?>">
					<?php lumina_nav_desktop( $lumina_right ); ?>
				</nav>
				<?php get_template_part( 'template-parts/header/actions', null, array( 'cta' => true ) ); ?>
			</div>
		</div>
	</div>
</header>
