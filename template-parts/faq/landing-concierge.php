<?php
/**
 * FAQ landing page, "Concierge" layout (/faqs/ or the page using the FAQs
 * template; the other layout is landing-explorer.php):
 *
 * - a guided, chat-style answer finder: the visitor picks a product, then a
 *   topic, then a question, and gets the quick answer as a reply, with links
 *   to the full answer and the team. They can also type a question and get
 *   the best match;
 * - a card for each product line (its number of questions and topics),
 *   linking to that line's FAQ page;
 * - the company questions as cards with their quick answers.
 *
 * Headings and intro texts can be edited on the FAQs page (dns_v4_faq_copy()).
 * Without JavaScript the chat shows its first message with links to each
 * product line, the typed question is a plain GET search (?q=), and the
 * product and company cards are complete HTML. assets/js/faq.js runs the chat.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_q       = dns_v4_faq_query();
$dns_v4_url     = get_post_type_archive_link( DNS_V4_FAQ_CPT );
$dns_v4_posts   = dns_v4_faq_landing_posts();
$dns_v4_company = dns_v4_faq_company();
$dns_v4_by_line = dns_v4_faq_group( $dns_v4_posts, dns_v4_faq_lines() );

$dns_v4_company_faqs = array();
if ( $dns_v4_company ) {
	$dns_v4_cg           = dns_v4_faq_group( $dns_v4_posts, array( $dns_v4_company ) );
	$dns_v4_company_faqs = $dns_v4_cg ? $dns_v4_cg[ $dns_v4_company->term_id ]['faqs'] : array();
}

// The chat's data: every FAQ once, and the product → topic → question tree.
$dns_v4_tree = array(
	'faqs'    => array(),
	'lines'   => array(),
	'company' => null,
);
$dns_v4_add  = function ( $faqs ) use ( &$dns_v4_tree ) {
	$ids = array();
	foreach ( $faqs as $f ) {
		$dns_v4_tree['faqs'][ $f->ID ] = array(
			'q' => dns_v4_faq_text( get_the_title( $f ) ),
			'a' => dns_v4_faq_text( dns_v4_faq_short( $f ) ),
			'u' => get_permalink( $f ),
		);
		$ids[]                         = $f->ID;
	}
	return $ids;
};
$dns_v4_map = array();
foreach ( $dns_v4_by_line as $dns_v4_g ) {
	$dns_v4_line   = $dns_v4_g['term'];
	$dns_v4_topics = dns_v4_faq_topics( $dns_v4_line );
	$dns_v4_groups = $dns_v4_topics ? dns_v4_faq_group( $dns_v4_g['faqs'], $dns_v4_topics, $dns_v4_line ) : array( array( 'term' => $dns_v4_line, 'faqs' => $dns_v4_g['faqs'] ) );
	$dns_v4_node   = array(
		'name'   => dns_v4_faq_text( $dns_v4_line->name ),
		'icon'   => dns_v4_icon( dns_v4_faq_icon( $dns_v4_line ), 'h-4 w-4' ),
		'url'    => get_term_link( $dns_v4_line ),
		'top'    => $dns_v4_add( array_slice( $dns_v4_g['faqs'], 0, 6 ) ),
		'topics' => array(),
	);
	foreach ( $dns_v4_groups as $dns_v4_tg ) {
		$dns_v4_node['topics'][] = array(
			'name' => dns_v4_faq_text( dns_v4_faq_short_cat( $dns_v4_tg['term']->name ) ),
			'icon' => dns_v4_icon( dns_v4_faq_icon( $dns_v4_tg['term'] ), 'h-4 w-4' ),
			'url'  => empty( $dns_v4_tg['term']->term_id ) ? get_term_link( $dns_v4_line ) : get_term_link( $dns_v4_tg['term'] ),
			'faqs' => $dns_v4_add( $dns_v4_tg['faqs'] ),
		);
	}
	$dns_v4_tree['lines'][] = $dns_v4_node;
	$dns_v4_map[]           = array(
		'line'  => $dns_v4_line,
		'count' => count( $dns_v4_g['faqs'] ),
	);
}
if ( $dns_v4_company_faqs ) {
	$dns_v4_tree['company'] = array(
		'name' => __( 'Our store & policies', 'dns-theme-v4' ),
		'icon' => dns_v4_icon( 'users', 'h-4 w-4' ),
		'faqs' => $dns_v4_add( $dns_v4_company_faqs ),
	);
}
// Every FAQ, so a typed question can match any of them.
$dns_v4_add( $dns_v4_posts );

// Product cards: up to 3 lines share a row, 4 or more go 4 across.
$dns_v4_cols = array(
	1 => 'lg:grid-cols-2',
	2 => 'lg:grid-cols-2',
	3 => 'lg:grid-cols-3',
);
$dns_v4_cols = isset( $dns_v4_cols[ count( $dns_v4_map ) ] ) ? $dns_v4_cols[ count( $dns_v4_map ) ] : 'lg:grid-cols-4';

$dns_v4_i18n = array(
	/* translators: %s: product line, e.g. Hot Tubs */
	'askTopic'  => __( 'Good choice. What would you like to know about %s?', 'dns-theme-v4' ),
	'mostAsked' => __( 'Most asked', 'dns-theme-v4' ),
	/* translators: %s: topic, e.g. Buyer */
	'pickQ'     => __( 'Here’s what people ask about %s:', 'dns-theme-v4' ),
	'pickCo'    => __( 'Here’s what people ask about us:', 'dns-theme-v4' ),
	'answer'    => __( 'Here’s the quick answer:', 'dns-theme-v4' ),
	'best'      => __( 'This looks like your answer:', 'dns-theme-v4' ),
	'related'   => __( 'You might also mean:', 'dns-theme-v4' ),
	'none'      => __( 'I couldn’t find that one — but our team can answer it for you.', 'dns-theme-v4' ),
	'readFull'  => __( 'Read the full answer', 'dns-theme-v4' ),
	'ask'       => __( 'Ask our team', 'dns-theme-v4' ),
	'next'      => __( 'Anything else?', 'dns-theme-v4' ),
	/* translators: %s: topic, e.g. Buyer */
	'more'      => __( 'More about %s', 'dns-theme-v4' ),
	'restart'   => __( 'Pick another product', 'dns-theme-v4' ),
	'seeAll'    => __( 'Browse by product', 'dns-theme-v4' ),
	'typing'    => __( 'Typing…', 'dns-theme-v4' ),
);
?>
<div class="dns-v4-faq" data-faq-root>

	<section class="relative isolate overflow-hidden bg-surface">
		<div class="pointer-events-none absolute -left-32 -top-40 -z-10 h-[560px] w-[560px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.16),transparent_65%)]"></div>
		<div class="pointer-events-none absolute -bottom-48 -right-24 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-accent)/.14),transparent_65%)]"></div>
		<div class="container-x grid items-center gap-12 py-14 sm:py-20 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-16">
			<div class="hero-in">
				<p class="eyebrow text-primary"><?php echo esc_html( dns_v4_faq_copy( 'eyebrow', __( 'FAQ concierge', 'dns-theme-v4' ) ) ); ?></p>
				<h1 class="mt-3 font-display text-4xl leading-[1.05] tracking-tight text-ink text-balance sm:text-5xl lg:text-6xl"><?php echo esc_html( dns_v4_faq_copy( 'title', __( 'Answers, the way you’d ask a person', 'dns-theme-v4' ) ) ); ?></h1>
				<div class="mt-5 max-w-xl text-lg leading-relaxed text-ink/65 [&>*+*]:mt-4 [&_a]:text-action [&_a]:underline"><?php echo dns_v4_faq_intro( __( 'Tell our concierge what you’re thinking about and it walks you to the answer in three taps — or just type your question.', 'dns-theme-v4' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<ol class="m-0 mt-8 grid list-none gap-3 p-0">
					<?php foreach ( array( __( 'Pick a product', 'dns-theme-v4' ), __( 'Choose a topic', 'dns-theme-v4' ), __( 'Get the answer instantly', 'dns-theme-v4' ) ) as $dns_v4_i => $dns_v4_step ) : ?>
						<li class="flex items-center gap-3 font-semibold text-ink">
							<span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-ink font-display text-sm text-white"><?php echo (int) $dns_v4_i + 1; ?></span>
							<?php echo esc_html( $dns_v4_step ); ?>
						</li>
					<?php endforeach; ?>
				</ol>
				<?php if ( dns_v4_opt( 'phone' ) ) : ?>
					<p class="mt-8 text-sm text-ink/60">
						<?php esc_html_e( 'Rather talk?', 'dns-theme-v4' ); ?>
						<a class="font-semibold text-action hover:underline" href="<?php echo esc_url( dns_v4_tel() ); ?>" data-track="call"><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
					</p>
				<?php endif; ?>
			</div>

			<div class="hero-in overflow-hidden rounded-[calc(var(--radius)+6px)] bg-white shadow-lift ring-1 ring-ink/10" style="--d:120ms" data-faq-concierge data-i18n="<?php echo esc_attr( wp_json_encode( $dns_v4_i18n ) ); ?>">
				<div class="flex items-center gap-3 border-b border-ink/10 px-5 py-4">
					<span class="relative grid h-11 w-11 shrink-0 place-items-center rounded-full bg-primary text-white">
						<?php dns_v4_the_icon( 'sparkle', 'h-5 w-5' ); ?>
						<span class="absolute bottom-0 right-0 h-3 w-3 rounded-full bg-emerald-500 ring-2 ring-white" aria-hidden="true"></span>
					</span>
					<div class="min-w-0 flex-1">
						<p class="truncate font-semibold text-ink">
							<?php
							/* translators: %s: site name */
							echo esc_html( sprintf( __( '%s concierge', 'dns-theme-v4' ), get_bloginfo( 'name' ) ) );
							?>
						</p>
						<p class="text-xs text-ink/55"><?php esc_html_e( 'Online · answers instantly', 'dns-theme-v4' ); ?></p>
					</div>
					<button type="button" class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-semibold text-action hover:bg-surface" data-cc-restart hidden><?php dns_v4_the_icon( 'arrow-l', 'h-4 w-4' ); ?><?php esc_html_e( 'Start over', 'dns-theme-v4' ); ?></button>
				</div>

				<ol class="cc-log m-0 h-[26rem] list-none space-y-4 overflow-y-auto bg-[linear-gradient(rgb(var(--c-surface)/.5),transparent_40%)] p-5 sm:h-[30rem] sm:p-6" aria-live="polite" aria-label="<?php esc_attr_e( 'Conversation', 'dns-theme-v4' ); ?>" data-cc-log>
					<li class="cc-bot">
						<p class="cc-bubble"><?php esc_html_e( 'Hi! I can find your answer in seconds. What are you thinking about?', 'dns-theme-v4' ); ?></p>
					</li>
					<li class="cc-choices" data-cc-first>
						<?php foreach ( $dns_v4_tree['lines'] as $dns_v4_n => $dns_v4_node ) : ?>
							<a href="<?php echo esc_url( $dns_v4_node['url'] ); ?>" class="cc-chip" data-cc-line="<?php echo (int) $dns_v4_n; ?>"><?php echo $dns_v4_node['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG. ?><?php echo esc_html( $dns_v4_node['name'] ); ?></a>
						<?php endforeach; ?>
						<?php if ( $dns_v4_tree['company'] ) : ?>
							<a href="#company" class="cc-chip" data-cc-company><?php echo $dns_v4_tree['company']['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline SVG. ?><?php echo esc_html( $dns_v4_tree['company']['name'] ); ?></a>
						<?php endif; ?>
					</li>
				</ol>

				<form class="flex items-center gap-2 border-t border-ink/10 p-3" role="search" action="<?php echo esc_url( $dns_v4_url ); ?>" method="get" data-cc-form>
					<?php dns_v4_faq_layout_field(); ?>
					<label for="dns-v4-cc-input" class="sr-only"><?php esc_html_e( 'Type your question', 'dns-theme-v4' ); ?></label>
					<input id="dns-v4-cc-input" name="q" type="search" autocomplete="off" value="<?php echo esc_attr( $dns_v4_q ); ?>" placeholder="<?php esc_attr_e( 'Or type your question…', 'dns-theme-v4' ); ?>" class="input !rounded-full !border-transparent !bg-surface !py-3" data-cc-input>
					<button type="submit" class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-accent text-on-accent transition hover:brightness-110" aria-label="<?php esc_attr_e( 'Send', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow', 'h-5 w-5', 2 ); ?></button>
				</form>
				<script type="application/json" data-cc-tree><?php echo wp_json_encode( $dns_v4_tree, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
			</div>
		</div>
	</section>

	<?php if ( '' !== $dns_v4_q ) : ?>

		<?php get_template_part( 'template-parts/faq/search-results' ); ?>

	<?php else : ?>

		<?php if ( $dns_v4_map ) : ?>
			<section id="products" class="section scroll-mt-[calc(var(--header-h,80px)+1rem)] pt-14 sm:pt-16 lg:pt-20">
				<div class="container-x">
					<?php dns_v4_section_heading( dns_v4_faq_copy( 'lines_eyebrow', __( 'Browse by product', 'dns-theme-v4' ) ), dns_v4_faq_copy( 'lines_title', __( 'What can we help you with?', 'dns-theme-v4' ) ), dns_v4_faq_copy( 'lines_text', __( 'Every product has its own questions, grouped by topic — from buying and delivery to care and everyday use.', 'dns-theme-v4' ) ) ); ?>
					<ul class="m-0 mt-12 grid list-none gap-6 p-0 sm:grid-cols-2 <?php echo esc_attr( $dns_v4_cols ); ?>">
						<?php
						foreach ( $dns_v4_map as $dns_v4_i => $dns_v4_col ) :
							$dns_v4_line   = $dns_v4_col['line'];
							$dns_v4_topics = dns_v4_faq_topics( $dns_v4_line );
							?>
							<li class="reveal" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms">
								<article class="group relative flex h-full flex-col rounded-card bg-white p-6 shadow-soft ring-1 ring-ink/10 transition duration-300 hover:-translate-y-1 hover:shadow-lift hover:ring-primary/40 sm:p-7">
									<span class="grid h-14 w-14 place-items-center rounded-card bg-primary/10 text-primary transition group-hover:bg-primary group-hover:text-white"><?php dns_v4_the_icon( dns_v4_faq_icon( $dns_v4_line ), 'h-7 w-7' ); ?></span>
									<h3 class="mt-5 font-display text-2xl text-ink">
										<a class="after:absolute after:inset-0 after:rounded-card focus:outline-none" href="<?php echo esc_url( get_term_link( $dns_v4_line ) ); ?>"><?php echo esc_html( $dns_v4_line->name ); ?></a>
									</h3>
									<p class="mt-1 text-sm font-semibold text-ink/50">
										<?php /* translators: %d: number of FAQs */ echo esc_html( sprintf( _n( '%d question', '%d questions', $dns_v4_col['count'], 'dns-theme-v4' ), $dns_v4_col['count'] ) ); ?>
									</p>
									<?php if ( $dns_v4_line->description ) : ?>
										<p class="mt-3 leading-relaxed text-ink/65"><?php echo esc_html( $dns_v4_line->description ); ?></p>
									<?php endif; ?>
									<?php if ( $dns_v4_topics ) : ?>
										<?php $dns_v4_more = count( $dns_v4_topics ) - 5; ?>
										<ul class="relative z-10 m-0 mt-5 flex list-none flex-wrap gap-2 p-0" aria-label="<?php /* translators: %s: product line, e.g. Hot Tubs */ echo esc_attr( sprintf( __( '%s topics', 'dns-theme-v4' ), $dns_v4_line->name ) ); ?>">
											<?php foreach ( array_slice( $dns_v4_topics, 0, 5 ) as $dns_v4_t ) : ?>
												<li><a class="faq-topic" href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>"><?php dns_v4_the_icon( dns_v4_faq_icon( $dns_v4_t ), 'h-3.5 w-3.5 shrink-0' ); ?><?php echo esc_html( dns_v4_faq_short_cat( $dns_v4_t->name ) ); ?></a></li>
											<?php endforeach; ?>
											<?php if ( $dns_v4_more > 0 ) : ?>
												<li><a class="faq-topic faq-topic--more" href="<?php echo esc_url( get_term_link( $dns_v4_line ) ); ?>"><?php /* translators: %d: number of other topics */ echo esc_html( sprintf( __( '+%d more', 'dns-theme-v4' ), $dns_v4_more ) ); ?></a></li>
											<?php endif; ?>
										</ul>
									<?php endif; ?>
									<p class="mt-auto inline-flex items-center gap-1.5 pt-6 text-[15px] font-semibold text-action">
										<?php
										/* translators: %s: product line, e.g. Hot Tubs */
										echo esc_html( sprintf( __( 'See %s FAQs', 'dns-theme-v4' ), $dns_v4_line->name ) );
										?>
										<?php dns_v4_the_icon( 'arrow', 'h-4 w-4 transition group-hover:translate-x-1' ); ?>
									</p>
								</article>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $dns_v4_company_faqs ) : ?>
			<section id="company" class="section scroll-mt-[calc(var(--header-h,80px)+1rem)] bg-ink text-white">
				<div class="container-x">
					<?php
					dns_v4_section_heading(
						dns_v4_faq_copy( 'company_eyebrow', __( 'Our company', 'dns-theme-v4' ) ),
						/* translators: %s: site name */
						dns_v4_faq_copy( 'company_title', sprintf( __( 'Questions about %s', 'dns-theme-v4' ), get_bloginfo( 'name' ) ) ),
						dns_v4_faq_copy( 'company_text', $dns_v4_company->description ),
						'center',
						true
					);
					?>
					<ul class="m-0 mt-12 grid list-none gap-5 p-0 sm:grid-cols-2 lg:grid-cols-3">
						<?php foreach ( $dns_v4_company_faqs as $dns_v4_i => $dns_v4_f ) : ?>
							<li class="reveal" style="--d:<?php echo (int) $dns_v4_i * 60; ?>ms">
								<article class="group relative flex h-full flex-col rounded-card bg-white/[.06] p-6 ring-1 ring-white/10 transition hover:-translate-y-1 hover:bg-white/10 hover:ring-white/25">
									<span class="font-display text-4xl leading-none text-accent" aria-hidden="true">“</span>
									<h3 class="mt-2 font-display text-xl leading-snug text-white">
										<a class="after:absolute after:inset-0 after:rounded-card" href="<?php echo esc_url( get_permalink( $dns_v4_f ) ); ?>"><?php echo esc_html( get_the_title( $dns_v4_f ) ); ?></a>
									</h3>
									<p class="mt-3 leading-relaxed text-white/70"><?php echo esc_html( dns_v4_faq_short( $dns_v4_f ) ); ?></p>
									<span class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-semibold text-white/90"><?php esc_html_e( 'Read the full answer', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4 transition group-hover:translate-x-1' ); ?></span>
								</article>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

	<?php endif; ?>

	<?php get_template_part( 'template-parts/faq/cta' ); ?>
</div>
