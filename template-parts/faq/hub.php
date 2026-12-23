<?php
/**
 * FAQ category page (taxonomy-dsn_faq_category.php): a product line with its
 * FAQs grouped by topic, or a single topic. Hero with search, topic
 * navigation and the expanders.
 *
 * Search works without JavaScript (?q= hides the non-matching FAQs on the
 * server); assets/js/faq.js filters live as you type.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$dns_v4_term    = get_queried_object();
$dns_v4_line    = dns_v4_faq_line_of( $dns_v4_term );
$dns_v4_is_line = (int) $dns_v4_term->term_id === (int) $dns_v4_line->term_id;
$dns_v4_topics  = dns_v4_faq_topics( $dns_v4_line );
$dns_v4_landing = get_post_type_archive_link( DNS_V4_FAQ_CPT );
$dns_v4_q       = dns_v4_faq_query();
$dns_v4_review  = dns_v4_faq_is_review_term( $dns_v4_term ); // The hidden "new FAQs" page dealers approve on.

if ( ! $dns_v4_is_line ) {
	$dns_v4_groups = dns_v4_faq_group( $wp_query->posts, array( $dns_v4_term ) );
} elseif ( $dns_v4_topics ) {
	$dns_v4_groups = dns_v4_faq_group( $wp_query->posts, $dns_v4_topics, $dns_v4_line );
} else {
	$dns_v4_groups = dns_v4_faq_group( $wp_query->posts, array( $dns_v4_line ) );
}

// FAQs not matching ?q= stay in the page (for the live search) but hidden.
$dns_v4_hide = array();
$dns_v4_all  = array();
foreach ( $dns_v4_groups as $dns_v4_g ) {
	foreach ( $dns_v4_g['faqs'] as $dns_v4_f ) {
		$dns_v4_all[ $dns_v4_f->ID ] = $dns_v4_f;
	}
}
$dns_v4_all = array_values( $dns_v4_all );
if ( '' !== $dns_v4_q ) {
	$dns_v4_hide = array_values( array_diff( wp_list_pluck( $dns_v4_all, 'ID' ), wp_list_pluck( dns_v4_faq_search( $dns_v4_all, $dns_v4_q ), 'ID' ) ) );
}
$dns_v4_total = count( $dns_v4_all ) - count( $dns_v4_hide );

$dns_v4_intro = $dns_v4_review
	? sprintf(
		/* translators: %d: number of days */
		_n( 'These new answers are not public yet. Read each one, then approve it, or disapprove it and tell us what to change. If you do nothing, each one is approved automatically after %d day (the countdown is on each answer).', 'These new answers are not public yet. Read each one, then approve it, or disapprove it and tell us what to change. If you do nothing, each one is approved automatically after %d days (the countdown is on each answer).', max( 1, dns_v4_faq_review_days() ), 'dns-theme-v4' ),
		dns_v4_faq_review_days()
	)
	: ( $dns_v4_term->description
	? $dns_v4_term->description
	/* translators: %s: product line or topic, e.g. Hot Tubs */
	: sprintf( __( 'Straight answers about %s from our experts. Get the quick answer in seconds, or read the full answer when you want the detail.', 'dns-theme-v4' ), $dns_v4_term->name ) );
if ( $dns_v4_review && ! dns_v4_faq_review_days() ) {
	$dns_v4_intro = __( 'These new answers are not public yet. Read each one, then approve it, or disapprove it and tell us what to change. Each goes live on your site once you approve it.', 'dns-theme-v4' );
}
?>
<div class="dns-v4-faq" data-faq-root>

	<?php // The glow shapes are clipped in their own layer, so the search suggestions can drop below the banner (z-20 keeps them over the next section). ?>
	<section class="<?php echo esc_attr( dns_v4_banner_class( 'light', array( 'overflow' => false ) ) ); ?> z-20">
		<?php dns_v4_banner_fx(); ?>
		<div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
			<div class="absolute -right-32 -top-32 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.16),transparent_65%)]"></div>
			<div class="absolute -bottom-40 -left-24 h-[420px] w-[420px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-accent)/.14),transparent_65%)]"></div>
		</div>
		<div class="container-x text-center <?php echo $dns_v4_review ? 'py-5 sm:py-7' : 'py-14 sm:py-20'; ?>">
			<nav class="<?php echo $dns_v4_review ? 'mb-2' : 'mb-4'; ?> flex flex-wrap items-center justify-center gap-2 text-sm font-semibold" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
				<a class="inline-flex items-center gap-1.5 text-action hover:underline" href="<?php echo esc_url( $dns_v4_landing ); ?>"><?php dns_v4_the_icon( 'arrow-l', 'h-4 w-4' ); ?><?php esc_html_e( 'All FAQs', 'dns-theme-v4' ); ?></a>
				<?php if ( ! $dns_v4_is_line ) : ?>
					<span class="text-ink/35" aria-hidden="true">/</span>
					<a class="text-action hover:underline" href="<?php echo esc_url( get_term_link( $dns_v4_line ) ); ?>"><?php echo esc_html( $dns_v4_line->name ); ?></a>
				<?php endif; ?>
			</nav>
			<h1 class="mx-auto max-w-4xl font-display leading-[1.05] tracking-tight text-ink text-balance <?php echo $dns_v4_review ? 'text-3xl sm:text-4xl' : 'mt-2 text-4xl sm:text-5xl lg:text-6xl'; ?>">
				<?php
				/* translators: %s: product line or topic, e.g. Hot Tubs */
				echo esc_html( $dns_v4_review ? __( 'FAQs to review and approve', 'dns-theme-v4' ) : ( $dns_v4_is_line ? sprintf( __( '%s FAQs', 'dns-theme-v4' ), $dns_v4_term->name ) : $dns_v4_term->name ) );
				?>
			</h1>
			<?php if ( $dns_v4_review ) : ?>
					<p class="mx-auto mt-3 inline-flex items-center gap-2 rounded-full bg-accent/10 px-3 py-1 text-sm font-semibold text-ink"><?php dns_v4_the_icon( 'shield', 'h-4 w-4' ); ?><?php esc_html_e( 'Not public yet — only people with this private page can see these', 'dns-theme-v4' ); ?></p>
				<?php endif; ?>
				<p class="mx-auto max-w-2xl leading-relaxed text-ink/65 <?php echo $dns_v4_review ? 'mt-3 text-base' : 'mt-5 text-lg'; ?>"><?php echo esc_html( $dns_v4_intro ); ?></p>
			<?php dns_v4_faq_review_notice(); ?>

			<?php // The review page has no search: it only lists what waits for approval. ?>
				<?php if ( ! $dns_v4_review ) : ?>
				<form class="relative z-30 mx-auto mt-9 max-w-2xl text-left" role="search" action="<?php echo esc_url( get_term_link( $dns_v4_term ) ); ?>" method="get" data-faq-search-form>
				<label for="dns-v4-faq-search" class="sr-only"><?php esc_html_e( 'Search FAQs', 'dns-theme-v4' ); ?></label>
				<div class="relative">
					<span class="pointer-events-none absolute left-5 top-1/2 -translate-y-1/2 text-ink/40"><?php dns_v4_the_icon( 'search', 'h-5 w-5' ); ?></span>
					<input id="dns-v4-faq-search" name="q" type="search" autocomplete="off" value="<?php echo esc_attr( $dns_v4_q ); ?>" placeholder="<?php esc_attr_e( 'Search questions — heating, cost, winter…', 'dns-theme-v4' ); ?>" class="input !rounded-full !py-4 pr-24 text-base shadow-lift [padding-left:3.25rem]" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="dns-v4-faq-suggest" data-faq-search data-faq-instant>
					<button type="button" class="absolute right-4 top-1/2 hidden -translate-y-1/2 rounded-full bg-ink/5 px-3 py-1 text-xs font-semibold text-ink/70 hover:bg-ink/10" data-faq-clear><?php esc_html_e( 'Clear', 'dns-theme-v4' ); ?></button>
				</div>
				<?php // Matching questions from every FAQ appear under the box as you type, like on the FAQs page. ?>
				<div class="absolute inset-x-0 top-full z-30 mt-3 overflow-hidden rounded-card bg-white text-left text-ink shadow-2xl ring-1 ring-ink/10" data-faq-suggest-box data-search-url="<?php echo esc_url( add_query_arg( 'q', '', $dns_v4_landing ) ); ?>" hidden>
					<ul id="dns-v4-faq-suggest" class="m-0 max-h-[60vh] list-none overflow-y-auto p-2" role="listbox" aria-label="<?php esc_attr_e( 'Matching questions', 'dns-theme-v4' ); ?>" data-faq-suggest></ul>
					<p class="m-0 border-t border-ink/10 bg-surface px-5 py-3 text-sm" data-faq-suggest-foot>
						<button type="button" class="font-semibold text-action hover:underline" data-faq-suggest-all data-label="<?php /* translators: %s: search text */ esc_attr_e( 'Search every answer for “%s” →', 'dns-theme-v4' ); ?>"></button>
					</p>
					<p class="m-0 px-5 py-6 text-center text-sm text-ink/60" data-faq-suggest-empty hidden><?php esc_html_e( 'No matching questions yet — try other words, or ask our team.', 'dns-theme-v4' ); ?></p>
				</div>
				<script type="application/json" data-faq-index><?php echo wp_json_encode( dns_v4_faq_index( $dns_v4_review ? $dns_v4_all : dns_v4_faq_landing_posts() ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
			</form>
			<?php endif; ?>
			<?php if ( ! $dns_v4_review || $dns_v4_total ) : ?>
			<p class="<?php echo $dns_v4_review ? 'mt-3' : 'mt-4'; ?> text-sm text-ink/55" aria-live="polite" data-faq-status data-one="<?php esc_attr_e( '1 question', 'dns-theme-v4' ); ?>" data-many="<?php esc_attr_e( '%d questions', 'dns-theme-v4' ); ?>">
				<?php /* translators: %d: number of FAQs */ echo esc_html( sprintf( _n( '%d question', '%d questions', $dns_v4_total, 'dns-theme-v4' ), $dns_v4_total ) ); ?>
			</p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section pt-12 sm:pt-14 lg:pt-16">
		<div class="container-x grid grid-cols-1 gap-10 lg:grid-cols-[18rem_minmax(0,1fr)] lg:gap-20">

			<section class="min-w-0 lg:sticky lg:top-[calc(var(--header-h,80px)+1.5rem)] lg:self-start" aria-label="<?php esc_attr_e( 'FAQ topics', 'dns-theme-v4' ); ?>">
				<?php if ( $dns_v4_topics ) : ?>
					<p class="eyebrow mb-4 hidden text-ink/50 lg:block"><?php esc_html_e( 'Browse by topic', 'dns-theme-v4' ); ?></p>
					<nav class="no-scrollbar -mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:-mx-6 sm:px-6 lg:mx-0 lg:flex-col lg:gap-1.5 lg:overflow-visible lg:px-0 lg:pb-0">
						<a href="<?php echo esc_url( get_term_link( $dns_v4_line ) ); ?>" class="chip lg:justify-start lg:!rounded-card lg:!px-4 lg:!py-3 <?php echo $dns_v4_is_line ? 'chip--active' : ''; ?>" data-faq-nav-all>
							<?php dns_v4_the_icon( 'grid', 'h-4 w-4' ); ?><span><?php esc_html_e( 'All topics', 'dns-theme-v4' ); ?></span>
						</a>
						<?php
						foreach ( $dns_v4_topics as $dns_v4_t ) :
							$dns_v4_current = (int) $dns_v4_t->term_id === (int) $dns_v4_term->term_id;
							$dns_v4_href    = $dns_v4_is_line ? '#cat-' . $dns_v4_t->slug : get_term_link( $dns_v4_t );
							?>
							<a href="<?php echo esc_url( $dns_v4_href ); ?>" class="chip lg:justify-start lg:!rounded-card lg:!px-4 lg:!py-3 <?php echo $dns_v4_current ? 'chip--active' : ''; ?>" data-faq-nav="<?php echo esc_attr( $dns_v4_t->slug ); ?>"<?php echo $dns_v4_current ? ' aria-current="page"' : ''; ?>>
								<?php dns_v4_the_icon( dns_v4_faq_icon( $dns_v4_t ), 'h-4 w-4' ); ?>
								<span><?php echo esc_html( dns_v4_faq_short_cat( $dns_v4_t->name ) ); ?></span>
								<span class="ml-auto hidden rounded-full bg-ink/5 px-2 py-0.5 text-xs lg:inline"><?php echo esc_html( $dns_v4_t->count ); ?></span>
							</a>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>

				<div class="mt-8 hidden rounded-card bg-ink p-6 text-white lg:block <?php echo $dns_v4_topics ? '' : 'lg:mt-0'; ?>">
					<p class="font-display text-xl"><?php esc_html_e( 'Can’t find your answer?', 'dns-theme-v4' ); ?></p>
					<p class="mt-2 text-sm leading-relaxed text-white/70"><?php esc_html_e( 'One of our specialists will get back to you fast.', 'dns-theme-v4' ); ?></p>
					<div class="mt-5 flex flex-col gap-2">
						<?php echo dns_v4_quote_button( __( 'Ask our team', 'dns-theme-v4' ), 'btn btn-accent btn-sm', array( 'title' => __( 'Ask our team', 'dns-theme-v4' ), 'source' => 'faq-sidebar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( dns_v4_opt( 'phone' ) ) : ?>
							<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-ghost-light btn-sm" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</section>

			<div class="min-w-0">
				<div class="mb-8 flex items-center justify-between gap-3">
					<p class="text-sm text-ink/55"><?php esc_html_e( 'Tap a question to see the answer.', 'dns-theme-v4' ); ?></p>
					<button type="button" class="shrink-0 text-sm font-semibold text-action hover:underline" data-faq-expand-all data-expand="<?php esc_attr_e( 'Expand all', 'dns-theme-v4' ); ?>" data-collapse="<?php esc_attr_e( 'Collapse all', 'dns-theme-v4' ); ?>" hidden><?php esc_html_e( 'Expand all', 'dns-theme-v4' ); ?></button>
				</div>

				<?php
				foreach ( $dns_v4_groups as $dns_v4_g ) :
					$dns_v4_shown = array_diff( wp_list_pluck( $dns_v4_g['faqs'], 'ID' ), $dns_v4_hide );
					?>
					<section id="cat-<?php echo esc_attr( $dns_v4_g['term']->slug ); ?>" class="mb-20 scroll-mt-[calc(var(--header-h,80px)+1.5rem)] last-of-type:mb-0 lg:mb-24" data-faq-group<?php echo $dns_v4_shown ? '' : ' hidden'; ?>>
						<header class="mb-6 flex items-center gap-4">
							<span class="grid h-12 w-12 shrink-0 place-items-center rounded-card bg-primary/10 text-primary"><?php dns_v4_the_icon( dns_v4_faq_icon( $dns_v4_g['term'] ), 'h-6 w-6' ); ?></span>
							<div>
								<h2 class="font-display text-2xl leading-tight text-ink sm:text-3xl"><?php echo esc_html( $dns_v4_g['term']->name ); ?></h2>
								<?php if ( ! empty( $dns_v4_g['term']->description ) && $dns_v4_is_line ) : ?>
									<p class="mt-1 text-sm text-ink/55"><?php echo esc_html( $dns_v4_g['term']->description ); ?></p>
								<?php endif; ?>
							</div>
						</header>
						<?php dns_v4_faq_render_items( $dns_v4_g['faqs'], $dns_v4_hide ); ?>
					</section>
				<?php endforeach; ?>

				<?php if ( ! $dns_v4_groups && $dns_v4_review ) : ?>
					<p class="rounded-card bg-surface p-10 text-center text-ink/60"><?php esc_html_e( 'Nothing is waiting for review right now. New answers from our team will appear here.', 'dns-theme-v4' ); ?></p>
				<?php elseif ( ! $dns_v4_groups ) : ?>
					<p class="rounded-card bg-surface p-10 text-center text-ink/60"><?php esc_html_e( 'No FAQs have been published yet.', 'dns-theme-v4' ); ?></p>
				<?php endif; ?>

				<div class="rounded-card border border-dashed border-ink/20 p-10 text-center <?php echo $dns_v4_groups && ! $dns_v4_total ? '' : 'hidden'; ?>" data-faq-empty>
					<p class="font-display text-2xl text-ink"><?php esc_html_e( 'No matching questions', 'dns-theme-v4' ); ?></p>
					<p class="mt-2 text-ink/60"><?php esc_html_e( 'Try a different word, or ask us directly — we’ll reply fast.', 'dns-theme-v4' ); ?></p>
					<div class="mt-5"><?php echo dns_v4_quote_button( __( 'Ask our team', 'dns-theme-v4' ), 'btn btn-accent', array( 'title' => __( 'Ask our team', 'dns-theme-v4' ), 'source' => 'faq-search' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				</div>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/faq/cta' ); ?>
</div>
