<?php
/**
 * Single post, built on the knowledge-base article pattern:
 *
 * - left column: author block, three round action buttons (save, about this
 *   article, share) and a sticky "Sections" list built from the post's H2s;
 * - main column: large title, rule, bold lead (the excerpt), rule, featured
 *   image, the article, tags and comments;
 * - right column (wide screens): "Talk to an expert" card, hot tub finder and
 *   the blog widgets. They drop under the article on narrower screens.
 *
 * On phones the Sections list becomes a bar that stays pinned under the
 * header. The H2s get anchor IDs on the server (inc/post-toc.php);
 * assets/js/post-toc.js adds the active-section highlight and the actions.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_cat    = get_the_category();
	$dns_v4_mins   = dns_v4_reading_time();
	$dns_v4_author = get_the_author_meta( 'display_name' );
	$dns_v4_city   = trim( (string) dns_v4_opt( 'address_line2' ) );
	// The post body with an anchor ID on every H2, for the Sections navigation.
	$dns_v4_toc   = dns_v4_toc_build( str_replace( ']]>', ']]&gt;', apply_filters( 'the_content', get_the_content() ) ) );
	$dns_v4_items = $dns_v4_toc['items'];
	$dns_v4_body  = dns_v4_no_widows( $dns_v4_toc['html'] );
	$dns_v4_has   = count( $dns_v4_items ) >= 2;
	$dns_v4_round = 'grid h-10 w-10 place-items-center rounded-full bg-ink text-white ring-1 ring-white/10 transition hover:bg-primary';
	?>
	<article <?php post_class( 'bg-white' ); ?>>
		<div class="container-x py-10 sm:py-14 md:grid md:grid-cols-12 md:gap-x-8 lg:gap-x-12">

			<!-- Left column: author, actions, sections -->
			<div class="md:col-span-3" data-post-side data-post-id="<?php the_ID(); ?>" data-site="<?php echo esc_attr( home_url( '/' ) ); ?>">
				<div class="flex items-center gap-4 pb-5 md:block md:pb-6">
					<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" class="block shrink-0" tabindex="-1" aria-hidden="true">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 128, '', '', array( 'class' => 'h-16 w-16 rounded-full object-cover ring-1 ring-ink/10 md:h-24 md:w-24' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<div class="min-w-0 md:mt-4">
						<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" class="block text-xl font-semibold leading-tight text-primary hover:text-accent hover:underline"><?php echo esc_html( $dns_v4_author ); ?></a>
						<p class="mt-1 text-[15px] leading-snug text-ink/80"><?php bloginfo( 'name' ); ?></p>
						<?php if ( $dns_v4_city ) : ?>
							<p class="mt-1 flex items-center gap-1.5 text-[15px] leading-snug text-ink/80"><?php echo esc_html( $dns_v4_city ); ?><?php dns_v4_the_icon( 'pin', 'h-4 w-4 shrink-0' ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<div class="flex gap-3 pb-5 md:pb-6">
					<button type="button" class="<?php echo esc_attr( $dns_v4_round ); ?> [&[aria-pressed=true]]:bg-accent [&[aria-pressed=true]_svg]:fill-current" data-post-save aria-pressed="false" aria-label="<?php esc_attr_e( 'Save this article', 'dns-theme-v4' ); ?>" title="<?php esc_attr_e( 'Save for later', 'dns-theme-v4' ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>"><?php dns_v4_the_icon( 'star', 'h-[18px] w-[18px]', 2 ); ?></button>
					<button type="button" class="<?php echo esc_attr( $dns_v4_round ); ?>" data-post-info-btn aria-expanded="false" aria-controls="post-info" aria-label="<?php esc_attr_e( 'About this article', 'dns-theme-v4' ); ?>" title="<?php esc_attr_e( 'About this article', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'info', 'h-[18px] w-[18px]', 2 ); ?></button>
					<button type="button" class="<?php echo esc_attr( $dns_v4_round ); ?>" data-post-share data-url="<?php echo esc_url( get_permalink() ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>" data-copied="<?php esc_attr_e( 'Link copied', 'dns-theme-v4' ); ?>" aria-label="<?php esc_attr_e( 'Share this article', 'dns-theme-v4' ); ?>" title="<?php esc_attr_e( 'Share', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'share', 'h-[18px] w-[18px]', 2 ); ?></button>
				</div>

				<dl id="post-info" class="mb-5 grid grid-cols-[auto_1fr] gap-x-4 gap-y-1.5 rounded-card border border-ink/10 bg-surface p-4 text-sm text-ink/80 md:mb-6" data-post-info hidden>
					<dt class="font-semibold text-ink"><?php esc_html_e( 'Published', 'dns-theme-v4' ); ?></dt><dd><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></dd>
					<?php if ( get_the_modified_date( 'Ymd' ) !== get_the_date( 'Ymd' ) ) : ?>
						<dt class="font-semibold text-ink"><?php esc_html_e( 'Updated', 'dns-theme-v4' ); ?></dt><dd><time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date() ); ?></time></dd>
					<?php endif; ?>
					<?php if ( $dns_v4_cat ) : ?>
						<dt class="font-semibold text-ink"><?php esc_html_e( 'Category', 'dns-theme-v4' ); ?></dt><dd><a class="text-primary hover:underline" href="<?php echo esc_url( get_category_link( $dns_v4_cat[0] ) ); ?>"><?php echo esc_html( $dns_v4_cat[0]->name ); ?></a></dd>
					<?php endif; ?>
					<dt class="font-semibold text-ink"><?php esc_html_e( 'Reading time', 'dns-theme-v4' ); ?></dt><dd><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d min read', 'dns-theme-v4' ), $dns_v4_mins ) ); ?></dd>
				</dl>

				<?php if ( $dns_v4_has ) : ?>
					<!-- Desktop: sticky Sections list -->
					<nav class="hidden md:sticky md:top-[calc(var(--toc-top,0px)+var(--dns-v4-adminbar)+1rem)] md:block md:pb-8" aria-label="<?php esc_attr_e( 'Sections', 'dns-theme-v4' ); ?>" data-post-sections>
						<p class="mb-2 text-xl text-ink"><?php esc_html_e( 'Sections', 'dns-theme-v4' ); ?></p>
						<ol class="m-0 max-h-[calc(100vh-14rem)] list-none overflow-y-auto rounded-btn border border-ink/15 bg-white p-0">
							<?php foreach ( $dns_v4_items as $dns_v4_n => $dns_v4_t ) : ?>
								<li class="border-b border-ink/10 last:border-b-0"><a class="block px-4 py-2.5 text-[15px] leading-snug text-primary transition hover:bg-primary/5 aria-[current=location]:bg-primary/10 aria-[current=location]:font-semibold" href="#<?php echo esc_attr( $dns_v4_t['id'] ); ?>" data-toc-link data-i="<?php echo (int) $dns_v4_n; ?>"><?php echo esc_html( $dns_v4_t['text'] ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>
			</div>

			<!-- Main column -->
			<div class="min-w-0 md:col-span-9 xl:col-span-6">
				<h1 class="border-b border-ink/10 pb-5 font-display text-4xl font-normal leading-[1.1] tracking-tight text-ink text-balance sm:text-5xl"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="border-b border-ink/10 py-5 text-xl font-bold leading-snug text-ink text-pretty sm:text-2xl"><?php echo dns_v4_nbsp_tail( get_the_excerpt() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></p>
				<?php endif; ?>

				<?php if ( $dns_v4_has ) : ?>
					<!-- Phones: Sections bar pinned under the header -->
					<nav class="sticky top-[calc(var(--toc-top,0px)+var(--dns-v4-adminbar))] z-30 -mx-4 mt-6 border-b border-ink/10 bg-white/95 backdrop-blur sm:-mx-6 md:hidden" aria-label="<?php esc_attr_e( 'In this article', 'dns-theme-v4' ); ?>" data-post-toc>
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

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mt-6 overflow-hidden rounded-card bg-ink/5">
						<?php the_post_thumbnail( 'large', array( 'class' => 'h-auto w-full object-cover', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="prose-dns-v4 mt-8 !text-[19px] !leading-[1.7] [&_h2]:scroll-mt-[var(--toc-scroll,10rem)] [&_h2]:text-4xl [&_h2]:mt-12 [&_h2:first-child]:mt-0 [&_p]:text-pretty [&_h2]:text-balance [&_h3]:text-balance" data-post-body>
					<?php echo $dns_v4_body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content output. ?>
					<?php wp_link_pages(); ?>
					<?php the_tags( '<div class="not-prose mt-10 flex flex-wrap gap-2">', '', '</div>' ); ?>
				</div>

				<?php if ( comments_open() || get_comments_number() ) : ?>
					<div class="mt-14 border-t border-ink/10 pt-10"><?php comments_template(); ?></div>
				<?php endif; ?>
			</div>

			<!-- Right column on wide screens, under the article otherwise -->
			<aside class="mt-12 md:col-span-9 md:col-start-4 xl:col-span-3 xl:col-start-10 xl:mt-0 xl:self-start xl:sticky xl:top-[calc(var(--toc-top,0px)+var(--dns-v4-adminbar)+1rem)]">
				<div class="rounded-card bg-ink p-7 text-white">
					<p class="eyebrow text-white"><?php esc_html_e( 'Talk to an expert', 'dns-theme-v4' ); ?></p>
					<p class="mt-3 font-display text-2xl leading-tight text-balance"><?php esc_html_e( 'Questions about your backyard, budget or model?', 'dns-theme-v4' ); ?></p>
					<p class="mt-3 text-sm text-white/80"><?php esc_html_e( 'Get honest answers and today’s pricing — usually within the hour.', 'dns-theme-v4' ); ?></p>
					<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent mt-6 w-full', array( 'source' => 'article-sidebar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( dns_v4_opt( 'phone' ) ) : ?>
						<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-ghost-light mt-2 w-full" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
					<?php endif; ?>
				</div>
				<a href="<?php echo esc_url( home_url( '/#finder' ) ); ?>" class="mt-4 flex items-center justify-between gap-3 rounded-card border border-ink/10 bg-white p-5 transition hover:border-primary/40 hover:shadow-soft">
					<span><span class="block font-semibold text-ink"><?php esc_html_e( 'Hot tub finder', 'dns-theme-v4' ); ?></span><span class="text-sm text-ink/70"><?php esc_html_e( 'Your perfect match in 60 seconds', 'dns-theme-v4' ); ?></span></span>
					<?php dns_v4_the_icon( 'arrow', 'h-5 w-5 text-primary' ); ?>
				</a>
				<?php if ( is_active_sidebar( 'sidebar-blog' ) ) : ?>
					<div class="mt-8"><?php dynamic_sidebar( 'sidebar-blog' ); ?></div>
				<?php endif; ?>
			</aside>
		</div>
	</article>

	<?php
	$dns_v4_related = get_posts( array( 'numberposts' => 3, 'post__not_in' => array( get_the_ID() ), 'category__in' => wp_get_post_categories( get_the_ID() ), 'meta_key' => '_thumbnail_id', 'suppress_filters' => false ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
	if ( $dns_v4_related ) :
		?>
		<section class="section bg-surface">
			<div class="container-x">
				<h2 class="font-display text-3xl text-ink sm:text-4xl"><?php esc_html_e( 'Keep reading', 'dns-theme-v4' ); ?></h2>
				<div class="mt-10 grid gap-6 md:grid-cols-3">
					<?php
					global $post;
					foreach ( $dns_v4_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						get_template_part( 'template-parts/content/card' );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
