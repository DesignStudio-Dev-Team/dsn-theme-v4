<?php
/**
 * Header layout: Cinematic — transparent over the homepage hero, turns solid
 * on scroll. On inner pages it behaves like the classic header.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_overlay  = dns_v4_header_is_overlay();
$dns_v4_gradient = $dns_v4_overlay ? dns_v4_header_gradient() : 'off';
?>
<header class="site-header <?php echo $dns_v4_overlay ? 'site-header--overlay' : ''; ?> <?php echo 'off' !== $dns_v4_gradient ? 'header-fade header-fade--' . esc_attr( $dns_v4_gradient ) : ''; ?> <?php echo dns_v4_opt( 'header_sticky' ) ? 'is-sticky' : ''; ?>" data-header <?php echo $dns_v4_overlay ? 'data-overlay' : ''; ?>>
	<?php get_template_part( 'template-parts/header/topbar', null, array( 'tone' => $dns_v4_overlay ? 'light' : 'dark' ) ); ?>
	<div class="header-bar <?php echo $dns_v4_overlay ? '' : 'bg-white/95 backdrop-blur-md'; ?>">
		<div class="container-x flex h-[80px] items-center justify-between gap-6 lg:max-xl:gap-3">
			<span class="logo-default"><?php dns_v4_logo(); ?></span>
			<?php if ( $dns_v4_overlay ) : ?>
				<span class="logo-light"><?php dns_v4_logo( 'light' ); ?></span>
			<?php endif; ?>
			<nav class="hidden flex-1 justify-center lg:flex" aria-label="<?php esc_attr_e( 'Main', 'dns-theme-v4' ); ?>">
				<?php dns_v4_nav_desktop( dns_v4_nav_tree() ); ?>
			</nav>
			<?php get_template_part( 'template-parts/header/actions' ); ?>
		</div>
	</div>
</header>
