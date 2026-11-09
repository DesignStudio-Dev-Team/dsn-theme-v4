<?php
/**
 * Video Library card: thumbnail with play button and length, topic, title
 * and summary. The whole card links to the watch page.
 *
 * $args:
 *  - video (array) dns_v4_video() data.
 *  - small (bool)  Compact row for the "Up next" list.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_v = isset( $args['video'] ) ? $args['video'] : array();
if ( ! $dns_v4_v ) {
	return;
}
$dns_v4_small = ! empty( $args['small'] );
$dns_v4_topic = $dns_v4_v['topics'] ? $dns_v4_v['topics'][0]->name : '';
?>
<article class="group relative <?php echo $dns_v4_small ? 'flex items-start gap-3' : 'flex h-full flex-col overflow-hidden rounded-card bg-white shadow-soft ring-1 ring-ink/5 transition duration-300 hover:-translate-y-1 hover:shadow-lift'; ?>">
	<div class="relative shrink-0 overflow-hidden bg-ink <?php echo $dns_v4_small ? 'aspect-video w-36 rounded-btn' : 'aspect-video'; ?>">
		<?php if ( $dns_v4_v['thumb'] ) : ?>
			<?php echo dns_v4_img( $dns_v4_v['thumb'], 'dns-v4-card', array( 'class' => 'absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php else : ?>
			<span class="absolute inset-0 bg-gradient-to-br from-primary to-ink" aria-hidden="true"></span>
		<?php endif; ?>
		<span class="absolute inset-0 grid place-items-center" aria-hidden="true">
			<span class="grid place-items-center rounded-full bg-white/90 text-ink shadow-lift transition group-hover:scale-110 group-hover:bg-white <?php echo $dns_v4_small ? 'h-8 w-8' : 'h-14 w-14'; ?>"><?php dns_v4_the_icon( 'play', $dns_v4_small ? 'ml-0.5 h-3.5 w-3.5 fill-current' : 'ml-1 h-6 w-6 fill-current' ); ?></span>
		</span>
		<?php if ( $dns_v4_v['clock'] ) : ?>
			<span class="absolute bottom-2 right-2 rounded bg-ink/85 px-1.5 py-0.5 text-xs font-semibold tabular-nums text-white"><?php echo esc_html( $dns_v4_v['clock'] ); ?></span>
		<?php endif; ?>
	</div>
	<div class="<?php echo $dns_v4_small ? 'min-w-0' : 'flex flex-1 flex-col p-6'; ?>">
		<?php if ( $dns_v4_topic && ! $dns_v4_small ) : ?>
			<p class="eyebrow text-primary"><?php echo esc_html( $dns_v4_topic ); ?></p>
		<?php endif; ?>
		<h3 class="font-display leading-snug text-ink <?php echo $dns_v4_small ? 'text-base' : 'mt-2 text-xl'; ?>">
			<a class="after:absolute after:inset-0 after:rounded-card focus-visible:outline-none focus-visible:after:ring-4 focus-visible:after:ring-primary/30 group-hover:text-action" href="<?php echo esc_url( $dns_v4_v['url'] ); ?>"><?php echo esc_html( $dns_v4_v['title'] ); ?></a>
		</h3>
		<?php if ( ! $dns_v4_small ) : ?>
			<p class="mt-2 line-clamp-2 text-[15px] leading-relaxed text-ink/65"><?php echo esc_html( $dns_v4_v['description'] ); ?></p>
		<?php elseif ( $dns_v4_v['clock'] ) : ?>
			<p class="mt-1 text-sm text-ink/55"><?php echo esc_html( $dns_v4_v['clock'] ); ?></p>
		<?php endif; ?>
	</div>
</article>
