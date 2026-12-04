<?php
/**
 * One FAQ expander: the question, then the quick answer, a "Read the full
 * answer" link to the FAQ's own page (where the long answer is) and an "Ask
 * our team" button. Expects the FAQ to be the current post.
 *
 * A native <details> element: it opens without JavaScript and the answers are
 * always in the HTML, so search engines and AI assistants can read them.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id     = get_the_ID();
$dns_v4_short  = dns_v4_faq_short();
$dns_v4_hay    = strtolower( wp_strip_all_tags( get_the_title() . ' ' . $dns_v4_short . ' ' . get_the_content() ) );
$dns_v4_hidden = ! empty( $args['hide'] ) && in_array( $dns_v4_id, $args['hide'], true );
?>
<li id="faq-<?php echo esc_attr( $dns_v4_id ); ?>" class="faq-item" data-faq-item data-search="<?php echo esc_attr( $dns_v4_hay ); ?>"<?php echo $dns_v4_hidden ? ' hidden' : ''; ?>>
	<details class="faq-details rounded-card bg-white shadow-soft ring-1 ring-ink/10 transition hover:ring-ink/20">
		<summary class="flex cursor-pointer list-none items-start justify-between gap-4 rounded-card px-5 py-4 sm:px-6 sm:py-5 [&::-webkit-details-marker]:hidden">
			<h3 class="m-0 font-display text-lg leading-snug text-ink sm:text-xl"><span><?php the_title(); ?></span></h3>
			<span class="faq-icon mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-primary/10 text-primary transition" aria-hidden="true"><?php dns_v4_the_icon( 'plus', 'h-4 w-4', 2.5 ); ?></span>
		</summary>
		<div class="faq-panel px-5 pb-6 sm:px-6">
			<div class="rounded-btn border-l-4 border-accent bg-primary/5 px-4 py-3.5">
				<p class="eyebrow text-primary"><?php esc_html_e( 'Quick answer', 'dns-theme-v4' ); ?></p>
				<p class="mt-1.5 text-base leading-relaxed text-ink"><?php echo esc_html( $dns_v4_short ); ?></p>
			</div>

			<div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-ink/10 pt-5">
				<a class="group inline-flex items-center gap-1.5 text-[15px] font-semibold text-action hover:underline" href="<?php the_permalink(); ?>">
					<?php esc_html_e( 'Read the full answer', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4 transition group-hover:translate-x-0.5' ); ?>
				</a>
				<?php
				echo dns_v4_quote_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
					__( 'Ask our team', 'dns-theme-v4' ),
					'btn btn-accent btn-sm',
					array(
						'title'  => __( 'Ask our team', 'dns-theme-v4' ),
						'source' => 'faq',
					)
				);
				?>
			</div>
			<?php dns_v4_faq_review_controls(); // Only for editors, only for a FAQ waiting for review. ?>
		</div>
	</details>
</li>
