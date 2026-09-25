<?php
/**
 * Header layout: Cinematic — transparent over the homepage hero, turns solid
 * on scroll. On inner pages it behaves like the classic header.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_overlay = lumina_header_is_overlay();
?>
<header class="site-header <?php echo $lumina_overlay ? 'site-header--overlay' : ''; ?> <?php echo lumina_opt( 'header_sticky' ) ? 'is-sticky' : ''; ?>" data-header <?php echo $lumina_overlay ? 'data-overlay' : ''; ?>>
	<?php get_template_part( 'template-parts/header/topbar', null, array( 'tone' => $lumina_overlay ? 'light' : 'dark' ) ); ?>
	<div class="header-bar <?php echo $lumina_overlay ? '' : 'bg-white/95 backdrop-blur-md'; ?>">
		<div class="container-x flex h-[80px] items-center justify-between gap-6">
			<span class="logo-default"><?php lumina_logo(); ?></span>
			<?php if ( $lumina_overlay ) : ?>
				<span class="logo-light"><?php lumina_logo( 'light' ); ?></span>
			<?php endif; ?>
			<nav class="hidden flex-1 justify-center lg:flex" aria-label="<?php esc_attr_e( 'Main', 'lumina' ); ?>">
				<?php lumina_nav_desktop( lumina_nav_tree() ); ?>
			</nav>
			<?php get_template_part( 'template-parts/header/actions' ); ?>
		</div>
	</div>
</header>
