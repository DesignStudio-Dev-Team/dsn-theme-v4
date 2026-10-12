<?php
/**
 * Header layout: Boutique — centered logo with navigation split either side.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_tree  = dns_v4_nav_tree();
$dns_v4_half  = (int) ceil( count( $dns_v4_tree ) / 2 );
$dns_v4_left  = array_slice( $dns_v4_tree, 0, $dns_v4_half );
$dns_v4_right = array_slice( $dns_v4_tree, $dns_v4_half );
?>
<header class="site-header <?php echo dns_v4_opt( 'header_sticky' ) ? 'is-sticky' : ''; ?>" data-header>
	<?php get_template_part( 'template-parts/header/topbar' ); ?>
	<div class="header-bar bg-white/95 backdrop-blur-md">
		<div class="container-x grid h-[84px] grid-cols-[auto_1fr_auto] items-center gap-4 lg:grid-cols-[1fr_auto_1fr]">
			<nav class="hidden lg:flex" aria-label="<?php esc_attr_e( 'Main', 'dns-theme-v4' ); ?>">
				<?php dns_v4_nav_desktop( $dns_v4_left ); ?>
			</nav>
			<div class="flex justify-start lg:justify-center"><?php dns_v4_logo(); ?></div>
			<div class="flex items-center justify-end gap-4">
				<nav class="hidden lg:flex" aria-label="<?php esc_attr_e( 'Main (continued)', 'dns-theme-v4' ); ?>">
					<?php dns_v4_nav_desktop( $dns_v4_right ); ?>
				</nav>
				<?php get_template_part( 'template-parts/header/actions', null, array( 'cta' => true ) ); ?>
			</div>
		</div>
	</div>
</header>
