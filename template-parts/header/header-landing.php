<?php
/**
 * Distraction-free header for campaign landing pages: logo + phone only.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="site-header" data-header>
	<div class="header-bar bg-white">
		<div class="container-x flex h-[72px] items-center justify-between gap-4">
			<?php dns_v4_logo(); ?>
			<?php if ( dns_v4_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-outline btn-sm" data-track="call">
					<?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><span><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</header>
