<?php
/**
 * Blog hub markup, shared by the Blog Landing page template and the category
 * pages (category.php): hero with instant search suggestions, a playlist of
 * the newest articles that rotates by itself, a category / sort / view
 * toolbar, saved articles and numbered pagination. Links, pagination and
 * JSON-LD are server rendered, so it works (and is indexed) without
 * JavaScript; assets/js/blog-hub.js adds the interactivity. Data and REST
 * endpoints: inc/blog-hub.php.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

// The articles' starting view follows the Blog setting (Posts → Blog settings); visitors can switch, and their choice is remembered.
$dns_v4_view = 'list' === dns_v4_opt( 'blog_layout' ) ? 'list' : 'grid';

$dns_v4_d     = dns_v4_blog_hub_data();
$dns_v4_top   = $dns_v4_d['top_posts'];
$dns_v4_btn   = 'grid h-10 w-10 place-items-center rounded-full bg-white text-ink shadow-soft transition hover:scale-105';
$dns_v4_glow  = 'absolute rounded-full';
$dns_v4_pagin = 'mt-12 flex flex-wrap justify-center gap-1.5 [&_.page-numbers]:inline-flex [&_.page-numbers]:min-h-[2.6rem] [&_.page-numbers]:min-w-[2.6rem] [&_.page-numbers]:items-center [&_.page-numbers]:justify-center [&_.page-numbers]:gap-1 [&_.page-numbers]:rounded-btn [&_.page-numbers]:border [&_.page-numbers]:border-ink/15 [&_.page-numbers]:bg-white [&_.page-numbers]:px-3 [&_.page-numbers]:text-sm [&_.page-numbers]:font-semibold [&_.page-numbers]:text-ink [&_a.page-numbers:hover]:border-primary [&_a.page-numbers:hover]:text-primary [&_.page-numbers.current]:border-ink [&_.page-numbers.current]:bg-ink [&_.page-numbers.current]:text-white [&_.dots]:border-transparent [&_.dots]:bg-transparent';
?>
<div id="hub" data-hub data-site="<?php echo esc_attr( home_url( '/' ) ); ?>" data-per="<?php echo (int) $dns_v4_d['per_page']; ?>" data-cat="<?php echo esc_attr( $dns_v4_d['cat_slug'] ); ?>" data-confirm="<?php esc_attr_e( 'This article will be removed from your saved items.', 'dns-theme-v4' ); ?>">

	<!-- Hero: headline, intro and instant search -->
	<?php // Only the glow layer clips; the hero itself doesn't, so the search suggestions can open over the playlist below. ?>
	<header class="relative bg-ink text-white">
		<div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
			<div class="<?php echo esc_attr( $dns_v4_glow ); ?> -right-24 -top-32 h-[520px] w-[520px] bg-[radial-gradient(circle,rgb(var(--c-accent)/.35),transparent_65%)]"></div>
			<div class="<?php echo esc_attr( $dns_v4_glow ); ?> -bottom-40 -left-24 h-[460px] w-[460px] bg-[radial-gradient(circle,rgb(var(--c-primary)/.45),transparent_65%)]"></div>
		</div>
		<div class="container-x relative grid grid-cols-[minmax(0,1fr)] gap-8 pb-28 pt-12 sm:pt-16 lg:grid-cols-[1.15fr_1fr] lg:items-end lg:gap-16">
			<div>
				<?php if ( $dns_v4_d['cat_slug'] ) : ?>
					<a class="mb-3 inline-flex items-center gap-1.5 text-sm font-semibold text-action hover:underline" href="<?php echo esc_url( $dns_v4_d['home_url'] ); ?>"><?php dns_v4_the_icon( 'arrow-l', 'h-4 w-4' ); ?><?php esc_html_e( 'All articles', 'dns-theme-v4' ); ?></a>
				<?php endif; ?>
				<p class="eyebrow flex items-center gap-2 text-white"><span class="h-2 w-2 rounded-full bg-accent"></span><?php echo $dns_v4_d['cat_slug'] ? esc_html__( 'Category', 'dns-theme-v4' ) : esc_html__( 'The blog', 'dns-theme-v4' ); ?></p>
				<h1 class="mt-3 font-display text-4xl leading-[1.05] tracking-tight text-white text-balance sm:text-5xl lg:text-6xl">
					<?php echo esc_html( $dns_v4_d['title'] ); ?>
					<?php if ( $dns_v4_d['paged'] > 1 ) : ?>
						<span class="ml-2 whitespace-nowrap text-xl font-semibold text-white/80 sm:text-2xl"><?php echo esc_html( sprintf( /* translators: %d: page number */ __( 'Page %d', 'dns-theme-v4' ), $dns_v4_d['paged'] ) ); ?></span>
					<?php endif; ?>
				</h1>
				<p class="mt-4 max-w-[52ch] text-lg leading-relaxed text-white/85 text-pretty"><?php echo dns_v4_nbsp_tail( $dns_v4_d['intro'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></p>
			</div>

			<form class="relative z-30" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-hub-search-form>
				<label class="mb-2 block text-sm font-semibold text-white" for="hub-q"><?php esc_html_e( 'Search the blog', 'dns-theme-v4' ); ?></label>
				<div class="flex items-center gap-2 rounded-full bg-white p-1.5 pl-5 shadow-lift focus-within:ring-4 focus-within:ring-accent/40">
					<?php dns_v4_the_icon( 'search', 'h-[18px] w-[18px] shrink-0 text-primary' ); ?>
					<input id="hub-q" type="search" name="s" placeholder="<?php esc_attr_e( 'Search articles', 'dns-theme-v4' ); ?>" autocomplete="off" class="h-10 w-full min-w-0 flex-1 border-0 bg-transparent p-0 text-base text-ink placeholder:text-ink/60 focus:outline-none focus:ring-0" role="combobox" aria-expanded="false" aria-controls="hub-suggest" aria-autocomplete="list" data-hub-q>
					<input type="hidden" name="post_type" value="post">
					<button type="submit" class="btn btn-accent btn-sm"><?php esc_html_e( 'Search', 'dns-theme-v4' ); ?></button>
				</div>
				<ul id="hub-suggest" class="absolute inset-x-0 top-full z-40 mt-2 list-none overflow-hidden rounded-card bg-white p-2 text-ink shadow-lift ring-1 ring-ink/10" role="listbox" data-hub-suggest data-none="<?php esc_attr_e( 'No matching articles', 'dns-theme-v4' ); ?>" hidden></ul>
			</form>
		</div>
	</header>

	<div class="bg-surface pb-16 sm:pb-20">
		<div class="container-x">

			<?php if ( $dns_v4_top ) : ?>
				<!-- Playlist: the newest articles, auto-rotating -->
				<section class="group/feature relative z-10 -mt-20 mb-14 grid gap-5 [&[hidden]]:hidden lg:grid-cols-[minmax(0,2.15fr)_minmax(0,1fr)]" data-hub-feature aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Latest articles', 'dns-theme-v4' ); ?>">
					<h2 class="sr-only"><?php esc_html_e( 'Latest articles', 'dns-theme-v4' ); ?></h2>
					<div class="relative isolate min-h-[22rem] overflow-hidden rounded-card bg-ink shadow-lift sm:min-h-[27rem]" data-hub-stage>
						<?php
						foreach ( $dns_v4_top as $dns_v4_i => $dns_v4_tp ) :
							$GLOBALS['post'] = $dns_v4_tp; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
							setup_postdata( $dns_v4_tp );
							$dns_v4_tcats = get_the_category();
							?>
							<div id="hub-slide-<?php echo (int) $dns_v4_i; ?>" class="invisible absolute inset-0 opacity-0 transition-[opacity,visibility] duration-500 data-[active=true]:visible data-[active=true]:z-10 data-[active=true]:opacity-100" data-hub-slide data-active="<?php echo 0 === $dns_v4_i ? 'true' : 'false'; ?>" role="tabpanel" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total slides */ __( '%1$d of %2$d', 'dns-theme-v4' ), $dns_v4_i + 1, count( $dns_v4_top ) ) ); ?>"<?php echo 0 === $dns_v4_i ? '' : ' aria-hidden="true"'; ?>>
								<?php if ( has_post_thumbnail() ) : ?>
									<?php
									the_post_thumbnail(
										'large',
										array(
											'class'         => 'absolute inset-0 -z-20 h-full w-full object-cover',
											'alt'           => '',
											'loading'       => 0 === $dns_v4_i ? 'eager' : 'lazy',
											'fetchpriority' => 0 === $dns_v4_i ? 'high' : 'auto',
											'decoding'      => 'async',
											'sizes'         => '(min-width: 1024px) 760px, 100vw',
										)
									);
									?>
								<?php endif; ?>
								<div class="absolute inset-0 -z-10 bg-gradient-to-t from-ink/95 via-ink/55 to-ink/10"></div>
								<div class="absolute inset-x-0 bottom-0 max-w-3xl p-6 sm:p-8">
									<p class="text-xs font-bold uppercase tracking-[.14em] text-white"><?php echo $dns_v4_tcats ? esc_html( $dns_v4_tcats[0]->name ) : esc_html__( 'Article', 'dns-theme-v4' ); ?> &middot; <?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d min read', 'dns-theme-v4' ), dns_v4_reading_time() ) ); ?></p>
									<h3 class="mt-2 font-display text-2xl leading-tight text-white text-balance sm:text-4xl"><a class="text-white after:absolute after:inset-0 after:z-10 focus-visible:outline focus-visible:outline-4 focus-visible:-outline-offset-4 focus-visible:outline-white" href="<?php the_permalink(); ?>"<?php echo 0 === $dns_v4_i ? '' : ' tabindex="-1"'; ?> data-hub-slide-link><?php the_title(); ?></a></h3>
									<p class="mt-3 hidden text-base leading-relaxed text-white/90 text-pretty sm:block"><?php echo dns_v4_nbsp_tail( wp_trim_words( get_the_excerpt(), 30 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></p>
								</div>
							</div>
							<?php
						endforeach;
						wp_reset_postdata();
						?>
						<div class="absolute right-4 top-4 z-20 flex gap-1.5">
							<button type="button" class="<?php echo esc_attr( $dns_v4_btn ); ?>" data-hub-prev aria-label="<?php esc_attr_e( 'Previous article', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow-l', 'h-4 w-4', 2.25 ); ?></button>
							<button type="button" class="group <?php echo esc_attr( $dns_v4_btn ); ?>" data-hub-pause aria-pressed="false" data-label-pause="<?php esc_attr_e( 'Pause auto-rotate', 'dns-theme-v4' ); ?>" data-label-play="<?php esc_attr_e( 'Resume auto-rotate', 'dns-theme-v4' ); ?>" aria-label="<?php esc_attr_e( 'Pause auto-rotate', 'dns-theme-v4' ); ?>">
								<?php dns_v4_the_icon( 'pause', 'h-4 w-4 group-aria-pressed:hidden', 2 ); ?>
								<?php dns_v4_the_icon( 'play', 'hidden h-4 w-4 group-aria-pressed:block', 2 ); ?>
							</button>
							<button type="button" class="<?php echo esc_attr( $dns_v4_btn ); ?>" data-hub-next aria-label="<?php esc_attr_e( 'Next article', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow', 'h-4 w-4', 2.25 ); ?></button>
						</div>
					</div>

					<ol class="no-scrollbar -mx-4 flex snap-x gap-3 overflow-x-auto px-4 pb-1 sm:-mx-6 sm:px-6 lg:mx-0 lg:flex-col lg:overflow-visible lg:px-0 lg:pb-0" role="tablist" aria-label="<?php esc_attr_e( 'Choose article', 'dns-theme-v4' ); ?>">
						<?php foreach ( $dns_v4_top as $dns_v4_i => $dns_v4_tp ) : ?>
							<li class="flex min-w-[17rem] flex-1 snap-start lg:min-w-0" role="presentation">
								<button type="button" role="tab" class="group relative grid flex-1 grid-cols-[2.25rem_1fr] items-center gap-x-3 overflow-hidden rounded-card border border-ink/10 bg-white p-4 pb-5 text-left text-ink transition hover:border-primary aria-selected:border-primary aria-selected:shadow-soft" data-hub-tab data-i="<?php echo (int) $dns_v4_i; ?>" aria-selected="<?php echo 0 === $dns_v4_i ? 'true' : 'false'; ?>" aria-controls="hub-slide-<?php echo (int) $dns_v4_i; ?>">
									<span class="font-display text-2xl font-bold text-ink/65 group-aria-selected:text-primary"><?php echo esc_html( sprintf( '%02d', $dns_v4_i + 1 ) ); ?></span>
									<span class="line-clamp-2 text-[15px] font-bold leading-snug"><?php echo esc_html( get_the_title( $dns_v4_tp ) ); ?></span>
									<span class="absolute inset-x-0 bottom-0 hidden h-1 bg-primary/15 group-aria-selected:block" aria-hidden="true"><i class="block h-full w-0 animate-hub-fill bg-primary" data-hub-bar></i></span>
								</button>
							</li>
						<?php endforeach; ?>
					</ol>
				</section>
			<?php endif; ?>

			<!-- Listing -->
			<section class="<?php echo $dns_v4_top ? '' : 'pt-12 sm:pt-16'; ?>" aria-labelledby="hub-list-title">
				<div class="mb-4 flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
					<h2 id="hub-list-title" class="font-display text-3xl leading-tight text-ink text-balance" data-hub-list-title><?php echo ( 1 === $dns_v4_d['paged'] && ! $dns_v4_d['cat_slug'] ) ? esc_html__( 'Keep reading', 'dns-theme-v4' ) : esc_html__( 'All articles', 'dns-theme-v4' ); ?></h2>
					<p class="text-sm text-ink/70" role="status" aria-live="polite" data-hub-status data-one="<?php esc_attr_e( '1 article', 'dns-theme-v4' ); ?>" data-many="<?php esc_attr_e( '%d articles', 'dns-theme-v4' ); ?>" data-saved="<?php esc_attr_e( '%d saved', 'dns-theme-v4' ); ?>" data-loading="<?php esc_attr_e( 'Loading…', 'dns-theme-v4' ); ?>"></p>
				</div>

				<div class="mb-8 flex flex-col gap-4 border-y border-ink/10 py-4 lg:flex-row lg:items-start lg:gap-6">
					<div class="relative min-w-0 flex-1">
						<nav class="flex flex-wrap gap-2 p-0.5" aria-label="<?php esc_attr_e( 'Blog categories', 'dns-theme-v4' ); ?>" data-hub-chips>
							<a class="chip<?php echo $dns_v4_d['cat_slug'] ? '' : ' chip--active'; ?>" href="<?php echo esc_url( $dns_v4_d['home_url'] ); ?>" data-cat=""<?php echo $dns_v4_d['cat_slug'] ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All', 'dns-theme-v4' ); ?></a>
							<?php foreach ( $dns_v4_d['cats'] as $dns_v4_c ) : ?>
								<a class="chip<?php echo $dns_v4_c->slug === $dns_v4_d['cat_slug'] ? ' chip--active' : ''; ?>" href="<?php echo esc_url( get_category_link( $dns_v4_c->term_id ) ); ?>" data-cat="<?php echo esc_attr( $dns_v4_c->slug ); ?>"<?php echo $dns_v4_c->slug === $dns_v4_d['cat_slug'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $dns_v4_c->name ); ?></a>
							<?php endforeach; ?>
							<button type="button" class="chip group [&[hidden]]:hidden" data-hub-more aria-expanded="false" aria-controls="hub-morepanel" hidden><?php esc_html_e( 'More', 'dns-theme-v4' ); ?> <?php dns_v4_the_icon( 'chevron', 'h-3.5 w-3.5 transition group-aria-expanded:rotate-180', 2 ); ?></button>
						</nav>
						<div id="hub-morepanel" class="absolute left-0 top-full z-30 mt-2 flex w-[min(46rem,100%)] [&[hidden]]:hidden flex-wrap gap-2 rounded-card bg-white p-4 shadow-lift ring-1 ring-ink/10" data-hub-morepanel hidden></div>
					</div>
					<div class="flex flex-none flex-wrap items-center gap-2.5">
						<label class="sr-only" for="hub-sort"><?php esc_html_e( 'Sort articles', 'dns-theme-v4' ); ?></label>
						<select id="hub-sort" class="input !w-44 !py-2.5" data-hub-sort>
							<option value="desc"><?php esc_html_e( 'Newest first', 'dns-theme-v4' ); ?></option>
							<option value="asc"><?php esc_html_e( 'Oldest first', 'dns-theme-v4' ); ?></option>
						</select>
						<div class="inline-flex overflow-hidden rounded-btn border border-ink/15 bg-white" role="group" aria-label="<?php esc_attr_e( 'Layout', 'dns-theme-v4' ); ?>">
							<button type="button" class="grid h-10 w-10 place-items-center text-ink/70 aria-pressed:bg-ink aria-pressed:text-white" data-hub-view="grid" aria-pressed="<?php echo 'grid' === $dns_v4_view ? 'true' : 'false'; ?>" aria-label="<?php esc_attr_e( 'Grid view', 'dns-theme-v4' ); ?>" title="<?php esc_attr_e( 'Grid view', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'grid', 'h-[18px] w-[18px]', 2 ); ?></button>
							<button type="button" class="grid h-10 w-10 place-items-center text-ink/70 aria-pressed:bg-ink aria-pressed:text-white" data-hub-view="list" aria-pressed="<?php echo 'list' === $dns_v4_view ? 'true' : 'false'; ?>" aria-label="<?php esc_attr_e( 'List view', 'dns-theme-v4' ); ?>" title="<?php esc_attr_e( 'List view', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'list', 'h-[18px] w-[18px]', 2 ); ?></button>
						</div>
						<button type="button" class="btn btn-outline btn-sm group aria-pressed:border-primary aria-pressed:bg-primary aria-pressed:text-white [&[aria-pressed=true]_svg]:fill-current" data-hub-saved aria-pressed="false">
							<?php dns_v4_the_icon( 'heart', 'h-4 w-4', 2 ); ?><?php esc_html_e( 'Saved', 'dns-theme-v4' ); ?>
							<span class="min-w-[1.4rem] rounded-full bg-ink/10 px-1.5 py-0.5 text-center text-xs group-aria-pressed:bg-white/25" data-hub-saved-count>0</span>
						</button>
					</div>
				</div>

				<div id="hub-grid" class="group/grid grid grid-cols-1 gap-x-7 gap-y-10 transition-opacity aria-busy:pointer-events-none aria-busy:opacity-50 sm:grid-cols-2 lg:grid-cols-3 data-[view=list]:!grid-cols-1 data-[view=list]:gap-y-7" data-hub-grid data-view="<?php echo esc_attr( $dns_v4_view ); ?>">
					<?php
					while ( $dns_v4_d['grid_query']->have_posts() ) {
						$dns_v4_d['grid_query']->the_post();
						get_template_part( 'template-parts/blog/hub-card' );
					}
					wp_reset_postdata();
					?>
				</div>

				<p class="py-14 text-center text-lg text-ink/70" data-hub-empty hidden>
					<?php esc_html_e( 'Nothing here yet.', 'dns-theme-v4' ); ?>
					<a class="font-semibold text-action underline underline-offset-4" href="<?php echo esc_url( $dns_v4_d['page_url'] ); ?>" data-hub-reset><?php esc_html_e( 'Reset filters', 'dns-theme-v4' ); ?></a>
				</p>
			</section>

			<nav class="<?php echo esc_attr( $dns_v4_pagin ); ?>" aria-label="<?php esc_attr_e( 'Blog pages', 'dns-theme-v4' ); ?>" data-hub-pager data-prev="<?php esc_attr_e( 'Previous', 'dns-theme-v4' ); ?>" data-next="<?php esc_attr_e( 'Next', 'dns-theme-v4' ); ?>">
				<?php
				if ( $dns_v4_d['total_pages'] > 1 ) {
					echo str_replace( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core pagination markup.
						'page/1/',
						'',
						paginate_links(
							array(
								'base'      => trailingslashit( $dns_v4_d['page_url'] ) . 'page/%#%/',
								'format'    => '',
								'current'   => $dns_v4_d['paged'],
								'total'     => $dns_v4_d['total_pages'],
								'mid_size'  => 1,
								'end_size'  => 1,
								'prev_text' => '<span aria-hidden="true">&larr;</span> ' . esc_html__( 'Previous', 'dns-theme-v4' ),
								'next_text' => esc_html__( 'Next', 'dns-theme-v4' ) . ' <span aria-hidden="true">&rarr;</span>',
								'add_args'  => false,
							)
						)
					);
				}
				?>
			</nav>
		</div>
	</div>

	<button type="button" class="fixed bottom-24 left-4 z-30 grid [&[hidden]]:hidden h-11 w-11 place-items-center rounded-full bg-ink text-white shadow-lift transition hover:bg-primary lg:bottom-6" data-hub-top data-scroll-top aria-label="<?php esc_attr_e( 'Back to top', 'dns-theme-v4' ); ?>" hidden><?php dns_v4_the_icon( 'arrow-up', 'h-5 w-5', 2.25 ); ?></button>
</div>
