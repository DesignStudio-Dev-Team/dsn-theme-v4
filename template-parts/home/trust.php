<?php
/**
 * Home: trust bar.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_items = (array) dns_v4_opt( 'trust_items' );
if ( ! $dns_v4_items ) {
	return;
}
?>
<section class="border-b border-ink/5 bg-white" aria-label="<?php esc_attr_e( 'Why shop with us', 'dns-theme-v4' ); ?>">
	<div class="container-x">
		<ul class="grid grid-cols-2 divide-ink/5 lg:grid-cols-4 lg:divide-x">
			<?php foreach ( $dns_v4_items as $dns_v4_i => $dns_v4_t ) : ?>
				<li class="reveal flex items-center gap-3 py-6 lg:justify-center lg:px-6" style="--d:<?php echo (int) $dns_v4_i * 70; ?>ms">
					<span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( $dns_v4_t['icon'] ? $dns_v4_t['icon'] : 'check', 'h-5 w-5' ); ?></span>
					<span class="text-sm font-semibold leading-snug text-ink sm:text-[15px]"><?php echo esc_html( $dns_v4_t['text'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
