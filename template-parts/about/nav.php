<?php
/**
 * About Us: the "On this page" bar. Sticks under the header and marks the
 * block being read (assets/js/about.js).
 *
 * $args:
 *  - blocks (array) key => label of the blocks showing.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_blocks = isset( $args['blocks'] ) ? (array) $args['blocks'] : array();
?>
<nav class="sticky top-0 z-30 border-b border-ink/10 bg-white/95 backdrop-blur" aria-label="<?php esc_attr_e( 'On this page', 'dns-theme-v4' ); ?>" data-about-nav>
	<div class="container-x">
		<ul class="m-0 flex list-none gap-2 overflow-x-auto p-0 py-3 [scrollbar-width:none]">
			<?php foreach ( $dns_v4_blocks as $dns_v4_key => $dns_v4_label ) : ?>
				<li class="shrink-0"><a class="chip bg-white" href="#about-<?php echo esc_attr( $dns_v4_key ); ?>" data-about-link="about-<?php echo esc_attr( $dns_v4_key ); ?>"><?php echo esc_html( $dns_v4_label ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<span class="about-progress" data-about-progress aria-hidden="true"></span>
</nav>
