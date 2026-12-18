<?php
/**
 * One Portfolio story (/{slug}/{product}-owner-in-{town}/): the banner holds the title, details,
 * the review (two lines + Read more) and the photos one at a time; below: the customer's video (photo lightbox in
 * assets/js/portfolio.js), the town (linked to its page), ways to share a
 * story or get a price, and more stories.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_s     = dns_v4_story( get_the_ID() );
	$dns_v4_name  = dns_v4_portfolio_label();
	$dns_v4_share = dns_v4_portfolio_share_url();
	$dns_v4_more  = array_map( 'dns_v4_story', dns_v4_portfolio_stories( 3, array( get_the_ID() ) ) );
	$dns_v4_embed = '';
	if ( $dns_v4_s['video'] ) {
		$dns_v4_embed = wp_oembed_get( $dns_v4_s['video'], array( 'width' => 960 ) );
		if ( ! $dns_v4_embed && preg_match( '/\.(mp4|webm|mov)(\?.*)?$/i', $dns_v4_s['video'] ) ) {
			$dns_v4_embed = wp_video_shortcode( array( 'src' => $dns_v4_s['video'] ) );
		}
	}
	/* translators: 1: customer name, 2: town, or "their backyard" */
	$dns_v4_alt = sprintf( __( '%1$s’s project in %2$s', 'dns-theme-v4' ), $dns_v4_s['name'], $dns_v4_s['place'] ? $dns_v4_s['place'] : __( 'their backyard', 'dns-theme-v4' ) );
	?>
	<article <?php post_class(); ?>>
	<?php
	// All the photos sit in the banner, one at a time with previous / next buttons.
	$dns_v4_photos = array_values( array_unique( array_filter( array_merge( array( (int) $dns_v4_s['thumb'] ), array_map( 'intval', $dns_v4_s['gallery'] ) ) ) ) );
	$dns_v4_np     = count( $dns_v4_photos );
	?>
		<header class="<?php echo esc_attr( dns_v4_banner_class( 'dark' ) ); ?>">
			<?php dns_v4_banner_fx(); ?>
			<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[560px] w-[560px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
			<div class="container-x grid items-center gap-8 py-10 sm:py-12<?php echo $dns_v4_np ? ' lg:grid-cols-[1.05fr_1fr] lg:gap-14' : ''; ?>">
				<div class="min-w-0">
					<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
						<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
						<a class="text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_PORTFOLIO_CPT ) ); ?>"><?php echo esc_html( $dns_v4_name ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
						<span aria-current="page"><?php echo esc_html( $dns_v4_s['name'] ); ?></span>
					</nav>
					<h1 class="mt-6 font-display text-4xl leading-[1.06] tracking-tight text-balance sm:text-5xl"><?php the_title(); ?></h1>
					<ul class="m-0 mt-6 flex list-none flex-wrap gap-x-6 gap-y-2 p-0 text-[15px] text-white/85">
						<?php if ( $dns_v4_s['place'] ) : ?>
							<li class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'pin', 'h-4 w-4 text-accent' ); ?>
								<?php if ( $dns_v4_s['town_url'] ) : ?>
									<a class="text-action underline-offset-4 hover:underline" href="<?php echo esc_url( $dns_v4_s['town_url'] ); ?>"><?php echo esc_html( $dns_v4_s['place'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $dns_v4_s['place'] ); ?>
								<?php endif; ?>
							</li>
						<?php endif; ?>
						<?php if ( $dns_v4_s['model'] ) : ?>
							<li class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'droplet', 'h-4 w-4 text-accent' ); ?><?php /* translators: %s: product */ echo esc_html( sprintf( __( '%s owner', 'dns-theme-v4' ), $dns_v4_s['model'] ) ); ?></li>
						<?php endif; ?>
						<li class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'calendar', 'h-4 w-4 text-accent' ); ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></li>
					</ul>
					<?php // The review: two lines, then "Read more" unfolds all of it (the whole text is in the page; JavaScript only folds it). ?>
					<div class="mt-7 max-w-2xl" data-readmore>
						<div class="story-text text-lg leading-relaxed text-white/90 text-pretty [&_a]:text-action [&_a]:underline [&_p+p]:mt-4" data-readmore-text><?php the_content(); ?></div>
						<button type="button" class="mt-3 inline-flex items-center gap-1.5 font-semibold text-action hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary" data-readmore-toggle aria-expanded="false" hidden><span data-readmore-more><?php esc_html_e( 'Read more', 'dns-theme-v4' ); ?></span><span data-readmore-less hidden><?php esc_html_e( 'Show less', 'dns-theme-v4' ); ?></span><?php dns_v4_the_icon( 'arrow-down', 'h-4 w-4 transition' ); ?></button>
					</div>
				</div>
				<?php if ( $dns_v4_np ) : ?>
		<div class="min-w-0" data-story-carousel role="region" aria-roledescription="carousel" aria-label="<?php /* translators: %s: customer name */ echo esc_attr( sprintf( __( 'Photos from %s', 'dns-theme-v4' ), $dns_v4_s['name'] ) ); ?>">
			<ul class="m-0 flex list-none snap-x snap-mandatory gap-0 overflow-x-auto scroll-smooth p-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" data-carousel-track>
				<?php foreach ( $dns_v4_photos as $dns_v4_n => $dns_v4_gid ) : ?>
					<li class="shrink-0 snap-start w-full">
						<a href="<?php echo esc_url( wp_get_attachment_image_url( $dns_v4_gid, 'full' ) ); ?>" class="group block overflow-hidden rounded-card bg-surface shadow-lift ring-4 ring-white/10 focus-visible:outline focus-visible:outline-4 focus-visible:outline-offset-2 focus-visible:outline-primary" data-gallery-item aria-label="<?php esc_attr_e( 'Open photo', 'dns-theme-v4' ); ?>">
							<?php /* translators: 1: photo number, 2: customer name */ echo dns_v4_img( $dns_v4_gid, 'large', array( 'class' => 'aspect-[4/3] h-auto w-full object-cover transition duration-500 group-hover:scale-105', 'alt' => 0 === $dns_v4_n ? $dns_v4_alt : sprintf( __( 'Photo %1$d from %2$s', 'dns-theme-v4' ), $dns_v4_n + 1, $dns_v4_s['name'] ), 'loading' => 0 === $dns_v4_n ? 'eager' : 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $dns_v4_np > 1 ) : ?>
				<div class="mt-3 flex items-center justify-between gap-3" data-carousel-nav hidden>
					<p class="m-0 text-sm text-white/80" aria-live="polite" data-carousel-count></p>
					<div class="flex gap-2">
						<button type="button" class="icon-btn bg-white/15 text-white ring-1 ring-white/25 hover:bg-white/25" data-carousel-prev aria-label="<?php esc_attr_e( 'Previous photo', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow-l', 'h-5 w-5' ); ?></button>
						<button type="button" class="icon-btn bg-white/15 text-white ring-1 ring-white/25 hover:bg-white/25" data-carousel-next aria-label="<?php esc_attr_e( 'Next photo', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'arrow', 'h-5 w-5' ); ?></button>
					</div>
				</div>
			<?php endif; ?>
		</div>
				<?php endif; ?>
			</div>
		</header>

		<div class="section">
			<div class="container-x grid gap-8 <?php echo $dns_v4_embed ? 'lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-16' : 'sm:grid-cols-2 lg:max-w-3xl'; ?>" data-gallery>
				<?php if ( $dns_v4_embed ) : ?>
					<?php if ( $dns_v4_embed ) : ?>
						<div class="mt-10 aspect-video overflow-hidden rounded-card bg-ink shadow-lift [&_iframe]:h-full [&_iframe]:w-full [&_video]:h-full [&_video]:w-full"><?php echo $dns_v4_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- oEmbed / video shortcode markup. ?></div>
					<?php endif; ?>
				<?php endif; ?>
				<div class="grid content-start gap-5 <?php echo $dns_v4_embed ? 'lg:sticky lg:top-[calc(var(--header-h,80px)+1.5rem)] lg:self-start' : 'sm:contents'; ?>">
					<?php if ( $dns_v4_share ) : ?>
						<div class="rounded-card bg-surface p-6 ring-1 ring-ink/5">
							<p class="font-display text-2xl leading-tight text-ink"><?php esc_html_e( 'One of our customers?', 'dns-theme-v4' ); ?></p>
							<p class="mt-2 text-[15px] text-ink/65"><?php esc_html_e( 'Share your story and photos. We read every one.', 'dns-theme-v4' ); ?></p>
							<a class="btn btn-outline mt-5 w-full" href="<?php echo esc_url( $dns_v4_share ); ?>"><?php esc_html_e( 'Share your story', 'dns-theme-v4' ); ?></a>
						</div>
					<?php endif; ?>
					<div class="rounded-card bg-ink p-6 text-white">
						<p class="font-display text-2xl leading-tight"><?php esc_html_e( 'Ready for your own?', 'dns-theme-v4' ); ?></p>
						<p class="mt-2 text-[15px] text-white/75"><?php esc_html_e( 'Get pricing and a free consultation from our team.', 'dns-theme-v4' ); ?></p>
						<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent mt-5 w-full', array( 'source' => 'portfolio', 'product' => $dns_v4_s['model'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( dns_v4_opt( 'phone' ) ) : ?>
							<a class="mt-4 flex items-center justify-center gap-2 font-semibold text-action hover:underline" href="<?php echo esc_url( dns_v4_tel() ); ?>" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</article>

	<?php if ( $dns_v4_more ) : ?>
		<section class="section bg-surface">
			<div class="container-x">
				<?php /* translators: %s: portfolio name, e.g. Owner Stories */ dns_v4_section_heading( dns_v4_opt( 'stories_title' ) ); ?>
				<ul class="m-0 mt-12 grid list-none gap-6 p-0 sm:grid-cols-2 lg:grid-cols-3">
					<?php foreach ( $dns_v4_more as $dns_v4_m ) : ?>
						<li><?php get_template_part( 'template-parts/portfolio/card', null, array( 'story' => $dns_v4_m, 'variant' => 'photo' ) ); ?></li>
					<?php endforeach; ?>
				</ul>
				<p class="mt-10 text-center"><a class="inline-flex items-center gap-1.5 font-semibold text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_PORTFOLIO_CPT ) ); ?>"><?php /* translators: %s: portfolio name */ echo esc_html( sprintf( __( 'See all %s', 'dns-theme-v4' ), $dns_v4_name ) ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></a></p>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;
get_footer();
