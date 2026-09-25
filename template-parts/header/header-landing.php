<?php
/**
 * Distraction-free header for campaign landing pages: logo + phone only.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="site-header" data-header>
	<div class="header-bar bg-white">
		<div class="container-x flex h-[72px] items-center justify-between gap-4">
			<?php lumina_logo(); ?>
			<?php if ( lumina_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( lumina_tel() ); ?>" class="btn btn-outline btn-sm" data-track="call">
					<?php lumina_the_icon( 'phone', 'h-4 w-4' ); ?><span><?php echo esc_html( lumina_opt( 'phone' ) ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>
