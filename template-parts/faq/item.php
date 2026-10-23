<?php
/**
 * One FAQ: question, quick (short) answer and an expandable full (long)
 * answer. Expects the FAQ to be the current post.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id    = get_the_ID();
$dns_v4_short = dns_v4_faq_short();
$dns_v4_long  = dns_v4_faq_long();
$dns_v4_hay   = strtolower( wp_strip_all_tags( get_the_title() . ' ' . $dns_v4_short . ' ' . $dns_v4_long ) );
?>
<li id="faq-<?php echo esc_attr( $dns_v4_id ); ?>" class="faq-item rounded-card bg-white shadow-soft ring-1 ring-ink/10 transition hover:ring-ink/20" data-faq-item data-search="<?php echo esc_attr( $dns_v4_hay ); ?>">
	<h3 class="m-0">
		<button type="button" id="faq-q-<?php echo esc_attr( $dns_v4_id ); ?>" class="flex w-full items-start justify-between gap-4 rounded-card px-5 py-4 text-left font-display text-lg leading-snug text-ink sm:px-6 sm:py-5 sm:text-xl" aria-expanded="false" aria-controls="faq-a-<?php echo esc_attr( $dns_v4_id ); ?>" data-faq-toggle>
			<span><?php the_title(); ?></span>
			<span class="faq-icon mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-primary/10 text-primary transition" aria-hidden="true"><?php dns_v4_the_icon( 'plus', 'h-4 w-4', 2.5 ); ?></span>
		</button>
	</h3>
	<div id="faq-a-<?php echo esc_attr( $dns_v4_id ); ?>" class="faq-panel" role="region" aria-labelledby="faq-q-<?php echo esc_attr( $dns_v4_id ); ?>" hidden>
		<div class="px-5 pb-5 sm:px-6 sm:pb-6">
			<div class="rounded-btn border-l-4 border-accent bg-primary/5 px-4 py-3.5">
				<p class="eyebrow text-primary"><?php esc_html_e( 'Quick answer', 'dns-theme-v4' ); ?></p>
				<p class="mt-1.5 text-base leading-relaxed text-ink"><?php echo esc_html( $dns_v4_short ); ?></p>
			</div>

			<?php if ( '' !== $dns_v4_long ) : ?>
				<div class="faq-long mt-5" hidden>
					<div class="prose-dns-v4"><?php echo $dns_v4_long; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content output. ?></div>
				</div>
			<?php endif; ?>

			<div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-3 text-sm font-semibold">
				<?php if ( '' !== $dns_v4_long ) : ?>
					<button type="button" class="inline-flex items-center gap-1.5 text-primary hover:underline" data-faq-more data-more="<?php esc_attr_e( 'Read the full answer', 'dns-theme-v4' ); ?>" data-less="<?php esc_attr_e( 'Show less', 'dns-theme-v4' ); ?>" aria-expanded="false">
						<span><?php esc_html_e( 'Read the full answer', 'dns-theme-v4' ); ?></span><?php dns_v4_the_icon( 'chevron', 'h-4 w-4 faq-more-icon transition' ); ?>
					</button>
				<?php endif; ?>
				<?php
				echo dns_v4_quote_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
					__( 'Ask our team', 'dns-theme-v4' ),
					'text-ink/70 hover:text-primary hover:underline',
					array(
						'title'  => __( 'Ask our team', 'dns-theme-v4' ),
						'source' => 'faq',
					)
				);
				?>
				<span class="ml-auto flex items-center gap-4">
					<a class="text-ink/50 hover:text-primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Open', 'dns-theme-v4' ); ?></a>
					<button type="button" class="text-ink/50 hover:text-primary" data-faq-copy data-url="<?php echo esc_url( get_permalink() ); ?>" data-copied="<?php esc_attr_e( 'Link copied', 'dns-theme-v4' ); ?>"><?php esc_html_e( 'Copy link', 'dns-theme-v4' ); ?></button>
				</span>
			</div>
		</div>
	</div>
</li>
