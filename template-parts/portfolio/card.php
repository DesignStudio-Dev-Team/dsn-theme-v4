<?php
/**
 * Portfolio story card.
 *
 * $args:
 *  - story   (array)  dns_v4_story() data — or, for a plain testimonial, an
 *                     array with excerpt, name and place only (no link).
 *  - variant (string) 'quote' (homepage: small thumbnail the text wraps
 *                     around, room for 7–8 lines) or 'photo' (Portfolio
 *                     page: photo on top with the town).
 *
 * The footer shows the customer's avatar (their photo, or the first letter of
 * their name like Google reviews), name and product. The whole card links to the story.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_s = isset( $args['story'] ) ? $args['story'] : array();
if ( ! $dns_v4_s ) {
	return;
}
$dns_v4_variant = isset( $args['variant'] ) && 'photo' === $args['variant'] ? 'photo' : 'quote';
$dns_v4_url     = isset( $dns_v4_s['url'] ) ? $dns_v4_s['url'] : '';
$dns_v4_thumb   = isset( $dns_v4_s['thumb'] ) ? (int) $dns_v4_s['thumb'] : 0;
$dns_v4_model   = isset( $dns_v4_s['model'] ) ? $dns_v4_s['model'] : '';
$dns_v4_place   = isset( $dns_v4_s['place'] ) ? $dns_v4_s['place'] : '';
/* translators: %s: product, e.g. Limelight Pulse */
$dns_v4_meta = array_filter( array( $dns_v4_model ? sprintf( __( '%s owner', 'dns-theme-v4' ), $dns_v4_model ) : '', 'quote' === $dns_v4_variant ? $dns_v4_place : '', isset( $dns_v4_s['meta'] ) ? $dns_v4_s['meta'] : '' ) );
?>
<article class="group relative flex h-full flex-col overflow-hidden rounded-card bg-white shadow-soft ring-1 ring-ink/5 transition duration-300 <?php echo $dns_v4_url ? 'hover:-translate-y-1 hover:shadow-lift' : ''; ?> <?php echo 'quote' === $dns_v4_variant ? 'min-h-[25rem] p-7 sm:p-8' : ''; ?>">
	<?php if ( 'photo' === $dns_v4_variant ) : ?>
		<div class="relative aspect-[4/3] overflow-hidden bg-surface">
			<?php if ( $dns_v4_thumb ) : ?>
				<?php echo dns_v4_img( $dns_v4_thumb, 'dns-v4-card', array( 'class' => 'absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php else : ?>
				<span class="absolute inset-0 bg-gradient-to-br from-primary to-ink" aria-hidden="true"></span>
			<?php endif; ?>
			<?php if ( $dns_v4_place ) : ?>
				<span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-bold text-ink shadow-soft"><?php dns_v4_the_icon( 'pin', 'h-3.5 w-3.5 text-primary' ); ?><?php echo esc_html( $dns_v4_place ); ?></span>
			<?php endif; ?>
		</div>
		<div class="flex flex-1 flex-col p-6 sm:p-7">
			<blockquote class="flex-1 font-display text-lg leading-relaxed text-ink text-pretty">“<?php echo esc_html( $dns_v4_s['short'] ); ?>”</blockquote>
	<?php else : ?>
		<?php dns_v4_the_icon( 'quote', 'h-7 w-7 shrink-0 text-accent/80', 1.25 ); ?>
		<div class="mt-4 flex-1 flow-root">
			<?php if ( $dns_v4_thumb ) : ?>
				<span class="float-left mb-2 mr-4 mt-1 block h-24 w-24 overflow-hidden rounded-btn bg-surface ring-1 ring-ink/5 sm:h-28 sm:w-28">
					<?php echo dns_v4_img( $dns_v4_thumb, 'thumbnail', array( 'class' => 'h-full w-full object-cover', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</span>
			<?php endif; ?>
			<blockquote class="font-display text-[1.15rem] leading-relaxed text-ink text-pretty">“<?php echo esc_html( $dns_v4_s['excerpt'] ); ?>”</blockquote>
		</div>
	<?php endif; ?>
		<footer class="mt-6 flex flex-wrap items-center justify-between gap-x-4 gap-y-3 border-t border-ink/10 pt-5">
			<span class="flex min-w-[11rem] flex-1 items-center gap-3">
				<?php echo dns_v4_story_avatar( $dns_v4_s['name'], isset( $dns_v4_s['avatar'] ) ? (int) $dns_v4_s['avatar'] : 0 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="min-w-0">
					<strong class="block text-ink"><?php echo esc_html( $dns_v4_s['name'] ); ?></strong>
					<?php if ( $dns_v4_meta ) : ?>
						<span class="block text-sm text-ink/60"><?php echo esc_html( implode( ' · ', $dns_v4_meta ) ); ?></span>
					<?php endif; ?>
				</span>
			</span>
			<?php if ( $dns_v4_url ) : ?>
				<a class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-action after:absolute after:inset-0 after:rounded-card hover:underline focus-visible:outline-none focus-visible:after:ring-4 focus-visible:after:ring-primary/30" href="<?php echo esc_url( $dns_v4_url ); ?>">
					<?php esc_html_e( 'Read the story', 'dns-theme-v4' ); ?><span class="sr-only">: <?php echo esc_html( $dns_v4_s['name'] ); ?></span><?php dns_v4_the_icon( 'arrow', 'h-4 w-4 transition group-hover:translate-x-1' ); ?>
				</a>
			<?php endif; ?>
		</footer>
	<?php if ( 'photo' === $dns_v4_variant ) : ?>
		</div>
	<?php endif; ?>
</article>
