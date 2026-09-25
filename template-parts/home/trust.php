<?php
/**
 * Home: trust bar.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_items = (array) lumina_opt( 'trust_items' );
if ( ! $lumina_items ) {
	return;
}
?>
<section class="border-b border-ink/5 bg-white" aria-label="<?php esc_attr_e( 'Why shop with us', 'lumina' ); ?>">
	<div class="container-x">
		<ul class="grid grid-cols-2 divide-ink/5 lg:grid-cols-4 lg:divide-x">
			<?php foreach ( $lumina_items as $lumina_i => $lumina_t ) : ?>
				<li class="reveal flex items-center gap-3 py-6 lg:justify-center lg:px-6" style="--d:<?php echo (int) $lumina_i * 70; ?>ms">
					<span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php lumina_the_icon( $lumina_t['icon'] ? $lumina_t['icon'] : 'check', 'h-5 w-5' ); ?></span>
					<span class="text-sm font-semibold leading-snug text-ink sm:text-[15px]"><?php echo esc_html( $lumina_t['text'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
