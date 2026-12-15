<?php
/**
 * Year-round offers: the savings that never end (financing, senior and
 * military discounts, trade-ins…), so the Promotions page is never empty.
 * Set under Promotions → Settings; a row with a link goes there, a row without
 * one opens the quote form.
 *
 * Args: bg (section background class, default 'bg-white').
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_items = dns_v4_promotion_evergreen();
if ( ! $dns_v4_items ) {
	return;
}
$dns_v4_bg = isset( $args['bg'] ) ? (string) $args['bg'] : 'bg-white';
?>
<section class="section <?php echo esc_attr( $dns_v4_bg ); ?>" id="year-round" aria-labelledby="year-round-title">
	<div class="container-x">
		<div class="mx-auto max-w-2xl text-center reveal">
			<h2 id="year-round-title" class="font-display text-3xl leading-tight tracking-tight text-balance text-ink sm:text-4xl"><?php echo esc_html( dns_v4_opt( 'promotions_evergreen_title' ) ); ?></h2>
			<?php if ( '' !== trim( (string) dns_v4_opt( 'promotions_evergreen_text' ) ) ) : ?>
				<p class="mt-3 text-lg text-ink/70 text-pretty"><?php echo esc_html( dns_v4_opt( 'promotions_evergreen_text' ) ); ?></p>
			<?php endif; ?>
		</div>
		<ul class="m-0 mt-10 flex list-none flex-wrap justify-center gap-5 p-0">
			<?php foreach ( $dns_v4_items as $dns_v4_i => $dns_v4_it ) : ?>
				<li class="reveal w-full sm:w-[calc(50%-.625rem)] lg:w-[calc(33.333%-.85rem)]" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms">
					<div class="flex h-full flex-col rounded-card bg-surface p-6 ring-1 ring-ink/5">
						<span class="grid h-12 w-12 place-items-center rounded-full bg-accent text-on-accent" aria-hidden="true"><?php dns_v4_the_icon( $dns_v4_it['icon'], 'h-6 w-6' ); ?></span>
						<h3 class="mt-4 font-display text-xl leading-snug text-ink"><?php echo esc_html( $dns_v4_it['title'] ); ?></h3>
						<?php if ( '' !== $dns_v4_it['text'] ) : ?>
							<p class="mt-2 line-clamp-2 text-[15px] leading-relaxed text-ink/70"><?php echo esc_html( $dns_v4_it['text'] ); ?></p>
						<?php endif; ?>
						<p class="mt-auto pt-4">
							<?php if ( '' !== $dns_v4_it['link'] ) : ?>
								<a class="inline-flex items-center gap-1.5 font-semibold text-action hover:underline" href="<?php echo esc_url( $dns_v4_it['link'] ); ?>"><?php esc_html_e( 'Learn more', 'dns-theme-v4' ); ?><span class="sr-only"> <?php echo esc_html( $dns_v4_it['title'] ); ?></span><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></a>
							<?php else : ?>
								<?php echo dns_v4_quote_button( __( 'Ask us about it', 'dns-theme-v4' ), 'inline-flex items-center gap-1.5 font-semibold text-action hover:underline', array( 'source' => 'promotions-year-round' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php endif; ?>
						</p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
