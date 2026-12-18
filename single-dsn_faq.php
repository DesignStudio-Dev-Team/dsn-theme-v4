<?php
/**
 * Single FAQ, on the single post pattern (single.php):
 *
 * - left column: the author from their profile
 *   (template-parts/content/author-box.php; unless hidden on this FAQ, see
 *   "Quick answer" box), copy-link and share buttons, the "About this article" details and a sticky
 *   "Sections" list built from the page's H2s — Quick answer, The full
 *   answer, every H2 in the answer (Sources and Related questions are small
 *   H3 headings and stay out of the list);
 * - main column: quick answer, full answer, CTA and related questions;
 * - right column (wide screens, a slim 14rem so tables get the room):
 *   "Can't find your answer?" card and the Anonymous feedback button
 *   (template-parts/faq/feedback.php).
 *
 * On phones the Sections list becomes a bar pinned under the header. The H2s
 * get anchor IDs on the server (inc/post-toc.php), so the links work without
 * JavaScript; assets/js/post-toc.js adds the active-section highlight.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	// The category the address is built from, so the breadcrumb matches the URL.
	$dns_v4_term   = dns_v4_permalink_term( get_post(), DNS_V4_FAQ_TAX );
	$dns_v4_line   = $dns_v4_term ? dns_v4_faq_line_of( $dns_v4_term ) : null;
	$dns_v4_author = dns_v4_faq_show_author();
	$dns_v4_aid    = (int) get_the_author_meta( 'ID' );
	$dns_v4_long   = dns_v4_faq_long();
	$dns_v4_round  = 'grid h-10 w-10 place-items-center rounded-full bg-ink text-white ring-1 ring-white/10 transition hover:bg-primary';
	$dns_v4_toc    = dns_v4_toc_build( $dns_v4_long, true );

	$dns_v4_args = array(
		'post_type'      => DNS_V4_FAQ_CPT,
		'posts_per_page' => 4,
		'post__not_in'   => array( get_the_ID() ),
		'orderby'        => 'rand',
		'no_found_rows'  => true,
	);
	if ( $dns_v4_term ) {
		$dns_v4_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => DNS_V4_FAQ_TAX,
				'terms'    => array( $dns_v4_term->term_id ),
			),
		);
	}
	$dns_v4_related = new WP_Query( $dns_v4_args );

	// Sections: the page's own H2s around the H2s inside the answer.
	$dns_v4_items = array(
		array(
			'id'   => 'quick-answer',
			'text' => __( 'Quick answer', 'dns-theme-v4' ),
		),
	);
	if ( '' !== $dns_v4_long ) {
		$dns_v4_items[] = array(
			'id'   => 'full-answer',
			'text' => __( 'The full answer', 'dns-theme-v4' ),
		);
		$dns_v4_items   = array_merge( $dns_v4_items, $dns_v4_toc['items'] );
	}
	$dns_v4_has = count( $dns_v4_items ) >= 2;
	$dns_v4_h2  = 'scroll-mt-[var(--toc-scroll,10rem)]';
	?>
	<div class="dns-v4-faq">
		<section class="<?php echo esc_attr( dns_v4_banner_class( 'light' ) ); ?>">
			<?php dns_v4_banner_fx(); ?>
			<div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-[460px] w-[460px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.14),transparent_65%)]"></div>
			<div class="container-x py-12 sm:py-16">
				<nav class="mb-5 flex flex-wrap items-center gap-2 text-sm font-semibold" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
					<a class="text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_FAQ_CPT ) ); ?>"><?php esc_html_e( 'FAQs', 'dns-theme-v4' ); ?></a>
					<?php
					// Every level of the URL: product line, topic, sub-topics…
					foreach ( $dns_v4_term ? array_reverse( get_ancestors( $dns_v4_term->term_id, DNS_V4_FAQ_TAX, 'taxonomy' ) ) : array() as $dns_v4_crumb_id ) :
						$dns_v4_crumb = get_term( $dns_v4_crumb_id, DNS_V4_FAQ_TAX );
						if ( ! $dns_v4_crumb || is_wp_error( $dns_v4_crumb ) ) {
							continue;
						}
						?>
						<span class="text-ink/35" aria-hidden="true">/</span>
						<a class="text-action hover:underline" href="<?php echo esc_url( get_term_link( $dns_v4_crumb ) ); ?>"><?php echo esc_html( $dns_v4_crumb->parent ? dns_v4_faq_short_cat( $dns_v4_crumb->name ) : $dns_v4_crumb->name ); ?></a>
					<?php endforeach; ?>
					<?php if ( $dns_v4_term ) : ?>
						<span class="text-ink/35" aria-hidden="true">/</span>
						<a class="text-action hover:underline" href="<?php echo esc_url( get_term_link( $dns_v4_term ) ); ?>"><?php echo esc_html( dns_v4_faq_short_cat( $dns_v4_term->name ) ); ?></a>
					<?php endif; ?>
				</nav>
				<h1 class="max-w-4xl font-display text-3xl leading-[1.1] tracking-tight text-ink text-balance sm:text-5xl"><?php the_title(); ?></h1>
				<?php dns_v4_faq_review_notice(); ?>
				<div class="max-w-3xl"><?php dns_v4_faq_review_controls( null, 'single' ); // Editors only, for a FAQ waiting for review. ?></div>
			</div>
		</section>

		<article <?php post_class( 'bg-white' ); ?>>
			<div class="container-x py-10 sm:py-14 md:grid md:grid-cols-12 md:gap-x-8 lg:gap-x-12 xl:grid-cols-[16.5rem_minmax(0,1fr)_14rem]">

				<!-- Left column: author, actions, sections -->
				<div class="md:col-span-3 xl:col-span-1" data-post-side data-post-id="<?php the_ID(); ?>" data-site="<?php echo esc_attr( home_url( '/' ) ); ?>">
					<?php
					if ( $dns_v4_author ) {
						get_template_part(
							'template-parts/content/author-box',
							null,
							array(
								'user'  => $dns_v4_aid,
								'label' => __( 'Answered by', 'dns-theme-v4' ),
							)
						);
					}
					?>

					<div class="flex gap-3 pb-5 md:pb-6">
						<button type="button" class="<?php echo esc_attr( $dns_v4_round ); ?>" data-post-copy data-url="<?php echo esc_url( get_permalink() ); ?>" data-copied="<?php esc_attr_e( 'Link copied', 'dns-theme-v4' ); ?>" aria-label="<?php esc_attr_e( 'Copy link to this answer', 'dns-theme-v4' ); ?>" title="<?php esc_attr_e( 'Copy link', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'link', 'h-[18px] w-[18px]', 2 ); ?></button>
						<button type="button" class="<?php echo esc_attr( $dns_v4_round ); ?>" data-post-share data-url="<?php echo esc_url( get_permalink() ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-copied="<?php esc_attr_e( 'Link copied', 'dns-theme-v4' ); ?>" aria-label="<?php esc_attr_e( 'Share this answer', 'dns-theme-v4' ); ?>" title="<?php esc_attr_e( 'Share', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'share', 'h-[18px] w-[18px]', 2 ); ?></button>
					</div>

					<!-- About this article -->
					<dl class="mb-5 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1.5 rounded-card border border-ink/10 bg-surface p-4 text-sm text-ink/80 md:mb-6" aria-label="<?php esc_attr_e( 'About this article', 'dns-theme-v4' ); ?>">
						<dt class="font-semibold text-ink"><?php esc_html_e( 'Published', 'dns-theme-v4' ); ?></dt><dd><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></dd>
						<?php if ( get_the_modified_date( 'Ymd' ) !== get_the_date( 'Ymd' ) ) : ?>
							<dt class="font-semibold text-ink"><?php esc_html_e( 'Updated', 'dns-theme-v4' ); ?></dt><dd><time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date() ); ?></time></dd>
						<?php endif; ?>
						<?php if ( $dns_v4_line && (int) $dns_v4_line->term_id !== (int) $dns_v4_term->term_id ) : ?>
							<dt class="font-semibold text-ink"><?php esc_html_e( 'Product', 'dns-theme-v4' ); ?></dt><dd><a class="text-action hover:underline" href="<?php echo esc_url( get_term_link( $dns_v4_line ) ); ?>"><?php echo esc_html( $dns_v4_line->name ); ?></a></dd>
						<?php endif; ?>
						<?php if ( $dns_v4_term ) : ?>
							<dt class="font-semibold text-ink"><?php esc_html_e( 'Topic', 'dns-theme-v4' ); ?></dt><dd><a class="text-action hover:underline" href="<?php echo esc_url( get_term_link( $dns_v4_term ) ); ?>"><?php echo esc_html( dns_v4_faq_short_cat( $dns_v4_term->name ) ); ?></a></dd>
						<?php endif; ?>
						<dt class="font-semibold text-ink"><?php esc_html_e( 'Reading time', 'dns-theme-v4' ); ?></dt><dd><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d min read', 'dns-theme-v4' ), dns_v4_reading_time() ) ); ?></dd>
					</dl>

					<?php if ( $dns_v4_has ) : ?>
						<!-- Desktop: sticky Sections list -->
						<nav class="hidden md:sticky md:top-[calc(var(--toc-top,0px)+var(--dns-v4-adminbar)+1rem)] md:block md:pb-8" aria-label="<?php esc_attr_e( 'Sections', 'dns-theme-v4' ); ?>" data-post-sections>
							<p class="mb-2 text-xl text-ink"><?php esc_html_e( 'Sections', 'dns-theme-v4' ); ?></p>
							<ol class="m-0 max-h-[calc(100vh-14rem)] list-none overflow-y-auto rounded-btn border border-ink/15 bg-white p-0">
								<?php foreach ( $dns_v4_items as $dns_v4_n => $dns_v4_t ) : ?>
									<li class="border-b border-ink/10 last:border-b-0"><a class="block px-4 py-2.5 text-[15px] leading-snug text-action transition hover:bg-primary/5 aria-[current=location]:bg-primary/10 aria-[current=location]:font-semibold" href="#<?php echo esc_attr( $dns_v4_t['id'] ); ?>" data-toc-link data-i="<?php echo (int) $dns_v4_n; ?>"><?php echo esc_html( $dns_v4_t['text'] ); ?></a></li>
								<?php endforeach; ?>
							</ol>
						</nav>
					<?php endif; ?>
				</div>

				<!-- Main column -->
				<div class="min-w-0 md:col-span-9 xl:col-span-1" data-post-body>
					<?php if ( $dns_v4_has ) : ?>
						<!-- Phones: Sections bar pinned under the header -->
						<nav class="sticky top-[calc(var(--toc-top,0px)+var(--dns-v4-adminbar))] z-30 -mx-4 mb-6 border-b border-ink/10 bg-white/95 backdrop-blur sm:-mx-6 md:hidden" aria-label="<?php esc_attr_e( 'On this page', 'dns-theme-v4' ); ?>" data-post-toc>
							<div class="flex items-center gap-2 px-4 py-2.5 sm:px-6">
								<ol class="no-scrollbar m-0 flex min-w-0 flex-1 list-none gap-2 overflow-x-auto p-0" data-toc-list>
									<?php foreach ( $dns_v4_items as $dns_v4_n => $dns_v4_t ) : ?>
										<li class="flex"><a class="chip max-w-[15rem]" href="#<?php echo esc_attr( $dns_v4_t['id'] ); ?>" title="<?php echo esc_attr( $dns_v4_t['text'] ); ?>" data-toc-link data-i="<?php echo (int) $dns_v4_n; ?>"><span class="truncate"><?php echo esc_html( $dns_v4_t['text'] ); ?></span></a></li>
									<?php endforeach; ?>
								</ol>
								<div class="flex shrink-0 gap-1">
									<button type="button" class="icon-btn !h-9 !w-9 disabled:opacity-40" data-toc-prev aria-label="<?php esc_attr_e( 'Previous section', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow-up', 'h-4 w-4', 2.25 ); ?></button>
									<button type="button" class="icon-btn !h-9 !w-9 disabled:opacity-40" data-toc-next aria-label="<?php esc_attr_e( 'Next section', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow-down', 'h-4 w-4', 2.25 ); ?></button>
								</div>
							</div>
							<div class="h-0.5 bg-ink/10" aria-hidden="true"><i class="block h-full w-0 bg-accent" data-toc-progress></i></div>
						</nav>
					<?php endif; ?>

					<div class="rounded-card border-l-4 border-accent bg-primary/5 px-6 py-5">
						<h2 id="quick-answer" class="eyebrow <?php echo esc_attr( $dns_v4_h2 ); ?> font-body text-primary"><?php esc_html_e( 'Quick answer', 'dns-theme-v4' ); ?></h2>
						<p class="mt-2 text-xl leading-relaxed text-ink"><?php echo esc_html( dns_v4_faq_short() ); ?></p>
					</div>

					<?php if ( '' !== $dns_v4_long ) : ?>
						<h2 id="full-answer" class="mb-4 mt-12 font-display text-2xl text-ink sm:text-3xl <?php echo esc_attr( $dns_v4_h2 ); ?>"><?php esc_html_e( 'The full answer', 'dns-theme-v4' ); ?></h2>
						<div class="prose-dns-v4 [&_a]:text-action [&_h2]:scroll-mt-[var(--toc-scroll,10rem)] [&_p]:text-pretty"><?php echo dns_v4_no_widows( $dns_v4_toc['html'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content output. ?></div>
					<?php endif; ?>

					<div class="mt-10 flex flex-wrap items-center gap-3 rounded-card bg-surface p-5">
						<p class="mr-auto font-semibold text-ink"><?php esc_html_e( 'Want advice for your home?', 'dns-theme-v4' ); ?></p>
						<?php echo dns_v4_quote_button( __( 'Ask our team', 'dns-theme-v4' ), 'btn btn-accent', array( 'title' => __( 'Ask our team', 'dns-theme-v4' ), 'source' => 'faq-single' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>

					<?php if ( $dns_v4_related->have_posts() ) : ?>
						<h3 class="mb-4 mt-12 font-display text-xl text-ink sm:text-2xl"><?php esc_html_e( 'Related questions', 'dns-theme-v4' ); ?></h3>
						<ul class="m-0 list-none space-y-3 p-0">
							<?php
							while ( $dns_v4_related->have_posts() ) :
								$dns_v4_related->the_post();
								?>
								<li>
									<a href="<?php the_permalink(); ?>" class="group flex items-start justify-between gap-4 rounded-card bg-white p-5 shadow-soft ring-1 ring-ink/10 transition hover:ring-primary">
										<span>
											<span class="block font-display text-lg text-ink"><?php the_title(); ?></span>
											<span class="mt-1 block text-sm text-ink/60"><?php echo esc_html( wp_trim_words( dns_v4_faq_short(), 22 ) ); ?></span>
										</span>
										<span class="mt-1 text-action transition group-hover:translate-x-1"><?php dns_v4_the_icon( 'arrow', 'h-5 w-5' ); ?></span>
									</a>
								</li>
							<?php endwhile; ?>
						</ul>
						<?php wp_reset_postdata(); ?>
					<?php endif; ?>
				</div>

				<!-- Right column (wide screens) -->
				<div class="mt-12 md:col-span-9 md:col-start-4 xl:col-span-1 xl:col-start-auto xl:mt-0">
					<div class="xl:sticky xl:top-[calc(var(--toc-top,0px)+var(--dns-v4-adminbar)+1rem)]">
					<div class="rounded-card bg-ink p-5 text-white">
						<p class="font-display text-xl"><?php esc_html_e( 'Can’t find your answer?', 'dns-theme-v4' ); ?></p>
						<p class="mt-2 text-sm leading-relaxed text-white/70"><?php esc_html_e( 'One of our specialists will get back to you fast.', 'dns-theme-v4' ); ?></p>
						<div class="mt-5 flex flex-col gap-2">
							<?php echo dns_v4_quote_button( __( 'Ask our team', 'dns-theme-v4' ), 'btn btn-accent btn-sm', array( 'title' => __( 'Ask our team', 'dns-theme-v4' ), 'source' => 'faq-single-side' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php if ( dns_v4_opt( 'phone' ) ) : ?>
								<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-ghost-light btn-sm" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
							<?php endif; ?>
						</div>
						<?php if ( $dns_v4_line ) : ?>
							<a class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-action hover:underline" href="<?php echo esc_url( get_term_link( $dns_v4_line ) ); ?>">
								<?php
								/* translators: %s: product line, e.g. Hot Tubs */
								echo esc_html( sprintf( __( 'All %s FAQs', 'dns-theme-v4' ), $dns_v4_line->name ) );
								?>
								<?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?>
							</a>
						<?php endif; ?>
					</div>
					<?php if ( dns_v4_faq_feedback_enabled() ) : ?>
						<button type="button" class="mt-3 flex w-full items-center justify-center gap-2 rounded-btn border border-ink/20 bg-white px-4 py-3 text-sm font-semibold text-ink transition hover:border-ink hover:bg-surface" data-faq-feedback-open aria-haspopup="dialog"><?php dns_v4_the_icon( 'chat', 'h-4 w-4' ); ?><?php esc_html_e( 'Anonymous feedback', 'dns-theme-v4' ); ?></button>
					<?php endif; ?>
					</div>
				</div>
			</div>
		</article>

		<?php get_template_part( 'template-parts/faq/feedback' ); ?>

		<?php get_template_part( 'template-parts/faq/cta' ); ?>
	</div>
	<?php
endwhile;
get_footer();
