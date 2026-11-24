<?php
/**
 * FAQ landing page, "Explorer" layout (/faqs/ or the page using the FAQs
 * template; the other layout is landing-concierge.php):
 *
 * - dark hero with an instant-answer search (suggestions with the quick
 *   answer as you type), popular questions and a few numbers;
 * - product explorer: a tab per product line, each with its topics and its
 *   most-asked questions;
 * - the company questions in two columns, next to ways to reach the team.
 *
 * Without JavaScript the search is a plain GET (?q=, results rendered on the
 * server) and every product panel is shown one after the other; all answers
 * are in the HTML. assets/js/faq.js adds the suggestions and the tabs.
 * Headings and intro texts can be edited on the FAQs page (dns_v4_faq_copy()).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_q       = dns_v4_faq_query();
$dns_v4_url     = get_post_type_archive_link( DNS_V4_FAQ_CPT );
$dns_v4_posts   = dns_v4_faq_landing_posts();
$dns_v4_company = dns_v4_faq_company();
$dns_v4_by_line = dns_v4_faq_group( $dns_v4_posts, dns_v4_faq_lines() );
$dns_v4_lines   = wp_list_pluck( $dns_v4_by_line, 'term' );
$dns_v4_topic_n = 0;
foreach ( $dns_v4_lines as $dns_v4_line ) {
	$dns_v4_topic_n += count( dns_v4_faq_topics( $dns_v4_line ) );
}

// Company questions, split into two columns.
$dns_v4_company_faqs = array();
if ( $dns_v4_company ) {
	$dns_v4_cg           = dns_v4_faq_group( $dns_v4_posts, array( $dns_v4_company ) );
	$dns_v4_company_faqs = $dns_v4_cg ? $dns_v4_cg[ $dns_v4_company->term_id ]['faqs'] : array();
}
$dns_v4_half = (int) ceil( count( $dns_v4_company_faqs ) / 2 );

// Popular questions: the first question of each product line, then the first company one.
$dns_v4_popular = array();
foreach ( $dns_v4_by_line as $dns_v4_g ) {
	$dns_v4_popular[] = $dns_v4_g['faqs'][0];
}
if ( $dns_v4_company_faqs ) {
	$dns_v4_popular[] = $dns_v4_company_faqs[0];
}

// Instant search index: question, quick answer, link and product line of every FAQ.
$dns_v4_index = array();
foreach ( $dns_v4_posts as $dns_v4_p ) {
	$dns_v4_terms   = get_the_terms( $dns_v4_p, DNS_V4_FAQ_TAX );
	$dns_v4_index[] = array(
		'q' => dns_v4_faq_text( get_the_title( $dns_v4_p ) ),
		'a' => dns_v4_faq_text( dns_v4_faq_short( $dns_v4_p ) ),
		'u' => get_permalink( $dns_v4_p ),
		'c' => $dns_v4_terms && ! is_wp_error( $dns_v4_terms ) ? dns_v4_faq_text( dns_v4_faq_line_of( $dns_v4_terms[0] )->name ) : '',
	);
}
$dns_v4_hours = array_filter( array_map( 'trim', explode( "\n", (string) dns_v4_opt( 'hours' ) ) ) );
?>
<div class="dns-v4-faq" data-faq-root>

	<?php // The banner's glow shapes are clipped in their own layer, so the search suggestions can drop below the banner (z-20 keeps them over the next section). ?>
	<section class="relative isolate z-20 bg-ink text-white">
		<div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
			<div class="absolute -right-40 -top-40 h-[640px] w-[640px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.55),transparent_65%)]"></div>
			<div class="absolute -bottom-56 -left-40 h-[560px] w-[560px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-accent)/.35),transparent_65%)]"></div>
			<div class="absolute inset-0 bg-[radial-gradient(rgb(255_255_255/.07)_1px,transparent_1px)] [background-size:22px_22px]"></div>
		</div>
		<div class="container-x py-16 text-center sm:py-24">
			<p class="eyebrow text-accent hero-in"><?php echo esc_html( dns_v4_faq_copy( 'eyebrow', __( 'Help center', 'dns-theme-v4' ) ) ); ?></p>
			<h1 class="hero-in mx-auto mt-3 max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-balance sm:text-6xl lg:text-7xl" style="--d:80ms"><?php echo esc_html( dns_v4_faq_copy( 'title', __( 'How can we help?', 'dns-theme-v4' ) ) ); ?></h1>
			<div class="hero-in mx-auto mt-5 max-w-2xl text-lg leading-relaxed text-white/70 [&>*+*]:mt-4 [&_a]:text-white [&_a]:underline" style="--d:160ms"><?php echo dns_v4_faq_intro( __( 'Type a question and get the answer instantly — or explore everything by product below.', 'dns-theme-v4' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>

			<form class="hero-in relative z-30 mx-auto mt-10 max-w-2xl text-left" style="--d:240ms" role="search" action="<?php echo esc_url( $dns_v4_url ); ?>" method="get" data-faq-instant-form>
				<?php dns_v4_faq_layout_field(); ?>
				<label for="dns-v4-faq-instant" class="sr-only"><?php esc_html_e( 'Search all FAQs', 'dns-theme-v4' ); ?></label>
				<div class="relative">
					<span class="pointer-events-none absolute left-5 top-1/2 -translate-y-1/2 text-ink/40"><?php dns_v4_the_icon( 'search', 'h-5 w-5' ); ?></span>
					<input id="dns-v4-faq-instant" name="q" type="search" autocomplete="off" value="<?php echo esc_attr( $dns_v4_q ); ?>" placeholder="<?php esc_attr_e( 'Ask anything — cost, delivery, winter, store hours…', 'dns-theme-v4' ); ?>" class="input !rounded-full !border-transparent !py-5 pr-32 text-base shadow-2xl [padding-left:3.25rem]" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="dns-v4-faq-suggest" data-faq-instant>
					<button type="submit" class="btn btn-accent absolute right-2 top-1/2 -translate-y-1/2 !rounded-full"><?php esc_html_e( 'Search', 'dns-theme-v4' ); ?></button>
				</div>
				<div class="absolute inset-x-0 top-full z-30 mt-3 overflow-hidden rounded-card bg-white text-ink shadow-2xl ring-1 ring-ink/10" data-faq-suggest-box hidden>
					<ul id="dns-v4-faq-suggest" class="m-0 max-h-[60vh] list-none overflow-y-auto p-2" role="listbox" aria-label="<?php esc_attr_e( 'Matching questions', 'dns-theme-v4' ); ?>" data-faq-suggest></ul>
					<p class="m-0 border-t border-ink/10 bg-surface px-5 py-3 text-sm" data-faq-suggest-foot>
						<button type="submit" class="font-semibold text-action hover:underline" data-faq-suggest-all data-label="<?php /* translators: %s: search text */ esc_attr_e( 'Search every answer for “%s” →', 'dns-theme-v4' ); ?>"></button>
					</p>
					<p class="m-0 px-5 py-6 text-center text-sm text-ink/60" data-faq-suggest-empty hidden><?php esc_html_e( 'No matching questions yet — press Enter to search every answer, or ask our team.', 'dns-theme-v4' ); ?></p>
				</div>
				<script type="application/json" data-faq-index><?php echo wp_json_encode( $dns_v4_index, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
			</form>

			<?php if ( $dns_v4_popular && '' === $dns_v4_q ) : ?>
				<div class="hero-in mx-auto mt-6 flex max-w-3xl flex-wrap items-center justify-center gap-2" style="--d:320ms">
					<span class="text-sm font-semibold text-white/55"><?php esc_html_e( 'Popular:', 'dns-theme-v4' ); ?></span>
					<?php foreach ( $dns_v4_popular as $dns_v4_p ) : ?>
						<a href="<?php echo esc_url( get_permalink( $dns_v4_p ) ); ?>" class="rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-sm text-white/85 backdrop-blur transition hover:border-white/40 hover:bg-white/10 hover:text-white"><?php echo esc_html( get_the_title( $dns_v4_p ) ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<dl class="hero-in mx-auto mt-12 grid max-w-3xl grid-cols-3 gap-4 border-t border-white/10 pt-8" style="--d:400ms">
				<?php
				foreach (
					array(
						array( count( $dns_v4_posts ), __( 'answers', 'dns-theme-v4' ) ),
						array( count( $dns_v4_lines ), __( 'products', 'dns-theme-v4' ) ),
						array( $dns_v4_topic_n, __( 'topics', 'dns-theme-v4' ) ),
					) as $dns_v4_stat
				) :
					?>
					<div>
						<dt class="sr-only"><?php echo esc_html( $dns_v4_stat[1] ); ?></dt>
						<dd class="m-0"><span class="block font-display text-3xl sm:text-4xl"><?php echo (int) $dns_v4_stat[0]; ?></span><span class="mt-1 block text-xs font-semibold uppercase tracking-[.18em] text-white/55"><?php echo esc_html( $dns_v4_stat[1] ); ?></span></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>

	<?php if ( '' !== $dns_v4_q ) : ?>

		<?php get_template_part( 'template-parts/faq/search-results' ); ?>

	<?php else : ?>

		<?php if ( $dns_v4_by_line ) : ?>
			<section class="section pt-14 sm:pt-16 lg:pt-20">
				<div class="container-x">
					<?php dns_v4_section_heading( dns_v4_faq_copy( 'lines_eyebrow', __( 'Explore by product', 'dns-theme-v4' ) ), dns_v4_faq_copy( 'lines_title', __( 'Pick a product, find your answer', 'dns-theme-v4' ) ), dns_v4_faq_copy( 'lines_text', __( 'Jump into a topic or open one of the most-asked questions.', 'dns-theme-v4' ) ) ); ?>

					<div class="no-scrollbar -mx-4 mt-10 flex justify-start gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:justify-center sm:px-0" role="tablist" aria-label="<?php esc_attr_e( 'Products', 'dns-theme-v4' ); ?>" data-faq-tabs hidden>
						<?php foreach ( $dns_v4_by_line as $dns_v4_g ) : ?>
							<button type="button" role="tab" id="tab-<?php echo esc_attr( $dns_v4_g['term']->slug ); ?>" class="tab inline-flex items-center gap-2 !px-5 !py-3 text-[15px] ring-1 ring-ink/10 aria-selected:ring-ink" aria-selected="false" aria-controls="line-<?php echo esc_attr( $dns_v4_g['term']->slug ); ?>" tabindex="-1" data-faq-tab="<?php echo esc_attr( $dns_v4_g['term']->slug ); ?>">
								<?php dns_v4_the_icon( dns_v4_faq_icon( $dns_v4_g['term'] ), 'h-5 w-5' ); ?>
								<?php echo esc_html( $dns_v4_g['term']->name ); ?>
								<span class="text-xs opacity-60"><?php echo (int) count( $dns_v4_g['faqs'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>

					<?php
					foreach ( $dns_v4_by_line as $dns_v4_g ) :
						$dns_v4_line   = $dns_v4_g['term'];
						$dns_v4_topics = dns_v4_faq_topics( $dns_v4_line );
						$dns_v4_count  = count( $dns_v4_g['faqs'] );
						?>
						<section id="line-<?php echo esc_attr( $dns_v4_line->slug ); ?>" class="faq-tabpanel mt-12 scroll-mt-[calc(var(--header-h,80px)+1.5rem)] rounded-card bg-surface p-6 ring-1 ring-ink/5 sm:p-10" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr( $dns_v4_line->slug ); ?>" data-faq-panel="<?php echo esc_attr( $dns_v4_line->slug ); ?>">
							<div class="grid gap-10 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-14">
								<div>
									<div class="flex items-center gap-4">
										<span class="grid h-14 w-14 shrink-0 place-items-center rounded-card bg-primary text-white shadow-soft"><?php dns_v4_the_icon( dns_v4_faq_icon( $dns_v4_line ), 'h-7 w-7' ); ?></span>
										<div>
											<h2 class="font-display text-3xl leading-tight text-ink"><?php echo esc_html( $dns_v4_line->name ); ?></h2>
											<p class="text-sm font-semibold text-ink/50"><?php /* translators: %d: number of FAQs */ echo esc_html( sprintf( _n( '%d question', '%d questions', $dns_v4_count, 'dns-theme-v4' ), $dns_v4_count ) ); ?></p>
										</div>
									</div>
									<?php if ( $dns_v4_line->description ) : ?>
										<p class="mt-4 leading-relaxed text-ink/65"><?php echo esc_html( $dns_v4_line->description ); ?></p>
									<?php endif; ?>

									<?php if ( $dns_v4_topics ) : ?>
										<p class="eyebrow mb-3 mt-8 text-ink/50"><?php esc_html_e( 'Topics', 'dns-theme-v4' ); ?></p>
										<ul class="m-0 grid list-none gap-2.5 p-0 sm:grid-cols-2">
											<?php foreach ( $dns_v4_topics as $dns_v4_t ) : ?>
												<li>
													<a href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>" class="group flex h-full items-center gap-3 rounded-btn bg-white p-3.5 ring-1 ring-ink/10 transition hover:-translate-y-0.5 hover:shadow-soft hover:ring-primary/40">
														<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-primary/10 text-primary transition group-hover:bg-primary group-hover:text-white"><?php dns_v4_the_icon( dns_v4_faq_icon( $dns_v4_t ), 'h-4 w-4' ); ?></span>
														<span class="min-w-0 flex-1">
															<span class="block font-semibold leading-snug text-ink"><?php echo esc_html( dns_v4_faq_short_cat( $dns_v4_t->name ) ); ?></span>
															<span class="block text-xs text-ink/50"><?php /* translators: %d: number of FAQs */ echo esc_html( sprintf( _n( '%d question', '%d questions', $dns_v4_t->count, 'dns-theme-v4' ), $dns_v4_t->count ) ); ?></span>
														</span>
														<?php dns_v4_the_icon( 'arrow', 'h-4 w-4 shrink-0 text-action transition group-hover:translate-x-0.5' ); ?>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>

									<a href="<?php echo esc_url( get_term_link( $dns_v4_line ) ); ?>" class="btn btn-primary mt-8">
										<?php
										/* translators: 1: number of FAQs, 2: product line, e.g. Hot Tubs */
										echo esc_html( sprintf( __( 'See all %1$d %2$s FAQs', 'dns-theme-v4' ), $dns_v4_count, $dns_v4_line->name ) );
										?>
										<?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?>
									</a>
								</div>

								<div class="min-w-0">
									<p class="eyebrow mb-4 text-ink/50"><?php esc_html_e( 'Most asked', 'dns-theme-v4' ); ?></p>
									<?php dns_v4_faq_render_items( array_slice( $dns_v4_g['faqs'], 0, 5 ) ); ?>
								</div>
							</div>
						</section>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $dns_v4_company_faqs ) : ?>
			<section id="company" class="section bg-surface">
				<div class="container-x">
					<?php
					dns_v4_section_heading(
						dns_v4_faq_copy( 'company_eyebrow', __( 'Our company', 'dns-theme-v4' ) ),
						/* translators: %s: site name */
						dns_v4_faq_copy( 'company_title', sprintf( __( 'Questions about %s', 'dns-theme-v4' ), get_bloginfo( 'name' ) ) ),
						dns_v4_faq_copy( 'company_text', $dns_v4_company->description )
					);
					?>
					<div class="mt-12 grid gap-4 lg:grid-cols-2 lg:gap-6">
						<div class="min-w-0"><?php dns_v4_faq_render_items( array_slice( $dns_v4_company_faqs, 0, $dns_v4_half ) ); ?></div>
						<div class="min-w-0"><?php dns_v4_faq_render_items( array_slice( $dns_v4_company_faqs, $dns_v4_half ) ); ?></div>
					</div>

					<ul class="m-0 mt-12 grid list-none gap-4 p-0 sm:grid-cols-3">
						<?php if ( dns_v4_opt( 'phone' ) ) : ?>
							<li>
								<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="group flex h-full items-center gap-4 rounded-card bg-white p-5 ring-1 ring-ink/10 transition hover:shadow-soft hover:ring-primary/40" data-track="call">
									<span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( 'phone', 'h-5 w-5' ); ?></span>
									<span><span class="block text-sm text-ink/55"><?php esc_html_e( 'Call us', 'dns-theme-v4' ); ?></span><span class="block font-semibold text-ink"><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></span></span>
								</a>
							</li>
						<?php endif; ?>
						<?php if ( $dns_v4_hours ) : ?>
							<li>
								<a href="<?php echo esc_url( dns_v4_map_url() ); ?>" class="group flex h-full items-center gap-4 rounded-card bg-white p-5 ring-1 ring-ink/10 transition hover:shadow-soft hover:ring-primary/40" target="_blank" rel="noopener">
									<span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( 'clock', 'h-5 w-5' ); ?></span>
									<span><span class="block text-sm text-ink/55"><?php esc_html_e( 'Visit the showroom', 'dns-theme-v4' ); ?></span><span class="block font-semibold text-ink"><?php echo esc_html( reset( $dns_v4_hours ) ); ?></span></span>
								</a>
							</li>
						<?php endif; ?>
						<li>
							<div class="flex h-full items-center gap-4 rounded-card bg-ink p-5 text-white">
								<span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-white/10 text-accent"><?php dns_v4_the_icon( 'mail', 'h-5 w-5' ); ?></span>
								<span class="flex-1"><span class="block text-sm text-white/60"><?php esc_html_e( 'Still wondering?', 'dns-theme-v4' ); ?></span>
								<?php echo dns_v4_quote_button( __( 'Ask our team', 'dns-theme-v4' ), 'mt-0.5 font-semibold text-white underline-offset-4 hover:underline', array( 'title' => __( 'Ask our team', 'dns-theme-v4' ), 'source' => 'faq-company' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</div>
						</li>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! $dns_v4_by_line && ! $dns_v4_company_faqs ) : ?>
			<section class="section">
				<p class="container-x rounded-card bg-surface p-10 text-center text-ink/60"><?php esc_html_e( 'No FAQs have been published yet.', 'dns-theme-v4' ); ?></p>
			</section>
		<?php endif; ?>

	<?php endif; ?>

	<?php get_template_part( 'template-parts/faq/cta' ); ?>
</div>
