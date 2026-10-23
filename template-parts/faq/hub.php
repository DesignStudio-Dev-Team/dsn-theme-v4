<?php
/**
 * FAQ hub: hero with live search, topic navigation and FAQs grouped by
 * category. Used by archive-dsn_faq.php and taxonomy-dsn_faq_category.php.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$dns_v4_term   = is_tax( DNS_V4_FAQ_TAX ) ? get_queried_object() : null;
$dns_v4_terms  = dns_v4_faq_categories();
$dns_v4_url    = get_post_type_archive_link( DNS_V4_FAQ_CPT );
$dns_v4_groups = dns_v4_faq_group( $wp_query->posts, $dns_v4_term );
$dns_v4_total  = 0;
foreach ( $dns_v4_groups as $dns_v4_g ) {
	$dns_v4_total += count( $dns_v4_g['faqs'] );
}

$dns_v4_icons = array(
	'buyer'                 => 'dollar',
	'installation-delivery' => 'truck',
	'water-care-maintenance' => 'droplet',
	'ownership'             => 'shield',
	'health-wellness-usage' => 'leaf',
	'troubleshooting'       => 'wrench',
	'winter-seasonal'       => 'snow',
);
$dns_v4_icon  = function ( $slug ) use ( $dns_v4_icons ) {
	return isset( $dns_v4_icons[ $slug ] ) ? $dns_v4_icons[ $slug ] : 'sparkle';
};

$dns_v4_title = $dns_v4_term ? $dns_v4_term->name : __( 'Frequently asked questions', 'dns-theme-v4' );
$dns_v4_intro = ( $dns_v4_term && $dns_v4_term->description )
	? $dns_v4_term->description
	: __( 'Straight answers from our hot tub experts. Get the quick answer in seconds, or open the full answer when you want the detail.', 'dns-theme-v4' );
?>
<main id="main-content" class="dns-v4-faq" data-faq-root>

	<section class="relative isolate overflow-hidden bg-surface">
		<div class="pointer-events-none absolute -right-32 -top-32 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.16),transparent_65%)]"></div>
		<div class="pointer-events-none absolute -bottom-40 -left-24 -z-10 h-[420px] w-[420px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-accent)/.14),transparent_65%)]"></div>
		<div class="container-x py-14 text-center sm:py-20">
			<?php if ( $dns_v4_term ) : ?>
				<a class="mb-4 inline-flex items-center gap-1.5 text-sm font-semibold text-ink/60 hover:text-primary" href="<?php echo esc_url( $dns_v4_url ); ?>"><?php dns_v4_the_icon( 'arrow-l', 'h-4 w-4' ); ?><?php esc_html_e( 'All FAQs', 'dns-theme-v4' ); ?></a>
			<?php else : ?>
				<p class="eyebrow text-primary"><?php esc_html_e( 'Help center', 'dns-theme-v4' ); ?></p>
			<?php endif; ?>
			<h1 class="mx-auto mt-2 max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-ink text-balance sm:text-5xl lg:text-6xl"><?php echo esc_html( $dns_v4_title ); ?></h1>
			<p class="mx-auto mt-5 max-w-2xl text-lg leading-relaxed text-ink/65"><?php echo esc_html( $dns_v4_intro ); ?></p>

			<form class="mx-auto mt-9 max-w-2xl" role="search" data-faq-search-form>
				<label for="dns-v4-faq-search" class="sr-only"><?php esc_html_e( 'Search FAQs', 'dns-theme-v4' ); ?></label>
				<div class="relative">
					<span class="pointer-events-none absolute left-5 top-1/2 -translate-y-1/2 text-ink/40"><?php dns_v4_the_icon( 'search', 'h-5 w-5' ); ?></span>
					<input id="dns-v4-faq-search" type="search" autocomplete="off" placeholder="<?php esc_attr_e( 'Search questions — heating, cost, winter…', 'dns-theme-v4' ); ?>" class="input !rounded-full !py-4 !pl-13 pr-24 text-base shadow-lift [padding-left:3.25rem]" data-faq-search>
					<button type="button" class="absolute right-4 top-1/2 hidden -translate-y-1/2 rounded-full bg-ink/5 px-3 py-1 text-xs font-semibold text-ink/70 hover:bg-ink/10" data-faq-clear><?php esc_html_e( 'Clear', 'dns-theme-v4' ); ?></button>
				</div>
			</form>
			<p class="mt-4 text-sm text-ink/55" aria-live="polite" data-faq-status data-one="<?php esc_attr_e( '1 question', 'dns-theme-v4' ); ?>" data-many="<?php esc_attr_e( '%d questions', 'dns-theme-v4' ); ?>">
				<?php /* translators: %d: number of FAQs */ echo esc_html( sprintf( _n( '%d question', '%d questions', $dns_v4_total, 'dns-theme-v4' ), $dns_v4_total ) ); ?>
			</p>
		</div>
	</section>

	<section class="section pt-10 sm:pt-12 lg:pt-14">
		<div class="container-x grid grid-cols-1 gap-8 lg:grid-cols-[18rem_minmax(0,1fr)] lg:gap-14">

			<aside class="min-w-0 lg:sticky lg:top-[calc(var(--header-h,80px)+1.5rem)] lg:self-start" aria-label="<?php esc_attr_e( 'FAQ topics', 'dns-theme-v4' ); ?>">
				<p class="eyebrow mb-4 hidden text-ink/50 lg:block"><?php esc_html_e( 'Browse by topic', 'dns-theme-v4' ); ?></p>
				<nav class="no-scrollbar -mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:-mx-6 sm:px-6 lg:mx-0 lg:flex-col lg:gap-1.5 lg:overflow-visible lg:px-0 lg:pb-0">
					<a href="<?php echo esc_url( $dns_v4_url ); ?>" class="chip lg:justify-start lg:!rounded-card lg:!px-4 lg:!py-3 <?php echo $dns_v4_term ? '' : 'chip--active'; ?>">
						<?php dns_v4_the_icon( 'grid', 'h-4 w-4' ); ?><span><?php esc_html_e( 'All topics', 'dns-theme-v4' ); ?></span>
					</a>
					<?php
					foreach ( $dns_v4_terms as $dns_v4_t ) :
						$dns_v4_current = $dns_v4_term && $dns_v4_t->term_id === $dns_v4_term->term_id;
						$dns_v4_href    = $dns_v4_term ? get_term_link( $dns_v4_t ) : '#cat-' . $dns_v4_t->slug;
						?>
						<a href="<?php echo esc_url( $dns_v4_href ); ?>" class="chip lg:justify-start lg:!rounded-card lg:!px-4 lg:!py-3 <?php echo $dns_v4_current ? 'chip--active' : ''; ?>" data-faq-nav="<?php echo esc_attr( $dns_v4_t->slug ); ?>"<?php echo $dns_v4_current ? ' aria-current="page"' : ''; ?>>
							<?php dns_v4_the_icon( $dns_v4_icon( $dns_v4_t->slug ), 'h-4 w-4' ); ?>
							<span><?php echo esc_html( dns_v4_faq_short_cat( $dns_v4_t->name ) ); ?></span>
							<span class="ml-auto hidden rounded-full bg-ink/5 px-2 py-0.5 text-xs lg:inline"><?php echo esc_html( $dns_v4_t->count ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>

				<div class="mt-8 hidden rounded-card bg-ink p-6 text-white lg:block">
					<p class="font-display text-xl"><?php esc_html_e( 'Can’t find your answer?', 'dns-theme-v4' ); ?></p>
					<p class="mt-2 text-sm leading-relaxed text-white/70"><?php esc_html_e( 'A hot tub specialist will get back to you fast.', 'dns-theme-v4' ); ?></p>
					<div class="mt-5 flex flex-col gap-2">
						<?php echo dns_v4_quote_button( __( 'Ask our team', 'dns-theme-v4' ), 'btn btn-accent btn-sm', array( 'title' => __( 'Ask our team', 'dns-theme-v4' ), 'source' => 'faq-sidebar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( dns_v4_opt( 'phone' ) ) : ?>
							<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-ghost-light btn-sm" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</aside>

			<div class="min-w-0">
				<div class="mb-6 flex items-center justify-between gap-3">
					<p class="text-sm text-ink/55"><?php esc_html_e( 'Tap a question to see the quick answer.', 'dns-theme-v4' ); ?></p>
					<button type="button" class="shrink-0 text-sm font-semibold text-primary hover:underline" data-faq-expand-all data-expand="<?php esc_attr_e( 'Expand all', 'dns-theme-v4' ); ?>" data-collapse="<?php esc_attr_e( 'Collapse all', 'dns-theme-v4' ); ?>"><?php esc_html_e( 'Expand all', 'dns-theme-v4' ); ?></button>
				</div>

				<?php foreach ( $dns_v4_groups as $dns_v4_g ) : ?>
					<section id="cat-<?php echo esc_attr( $dns_v4_g['term']->slug ); ?>" class="mb-12 scroll-mt-[calc(var(--header-h,80px)+1.5rem)]" data-faq-group>
						<header class="mb-5 flex items-center gap-4">
							<span class="grid h-12 w-12 shrink-0 place-items-center rounded-card bg-primary/10 text-primary"><?php dns_v4_the_icon( $dns_v4_icon( $dns_v4_g['term']->slug ), 'h-6 w-6' ); ?></span>
							<div>
								<h2 class="font-display text-2xl leading-tight text-ink sm:text-3xl"><?php echo esc_html( $dns_v4_g['term']->name ); ?></h2>
								<?php if ( ! empty( $dns_v4_g['term']->description ) && ! $dns_v4_term ) : ?>
									<p class="mt-1 text-sm text-ink/55"><?php echo esc_html( $dns_v4_g['term']->description ); ?></p>
								<?php endif; ?>
							</div>
						</header>
						<?php dns_v4_faq_render_items( $dns_v4_g['faqs'] ); ?>
					</section>
				<?php endforeach; ?>

				<?php if ( ! $dns_v4_groups ) : ?>
					<p class="rounded-card bg-surface p-10 text-center text-ink/60"><?php esc_html_e( 'No FAQs have been published yet.', 'dns-theme-v4' ); ?></p>
				<?php endif; ?>

				<div class="hidden rounded-card border border-dashed border-ink/20 p-10 text-center" data-faq-empty>
					<p class="font-display text-2xl text-ink"><?php esc_html_e( 'No matching questions', 'dns-theme-v4' ); ?></p>
					<p class="mt-2 text-ink/60"><?php esc_html_e( 'Try a different word, or ask us directly — we’ll reply fast.', 'dns-theme-v4' ); ?></p>
					<div class="mt-5"><?php echo dns_v4_quote_button( __( 'Ask our team', 'dns-theme-v4' ), 'btn btn-accent', array( 'title' => __( 'Ask our team', 'dns-theme-v4' ), 'source' => 'faq-search' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				</div>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/faq/cta' ); ?>
</main>
