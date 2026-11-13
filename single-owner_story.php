<?php
/**
 * One Portfolio story (/{slug}/{product}-owner-in-{town}/): main photo and
 * quote, the full story, the customer's video and photos (lightbox in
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
		<header class="relative isolate overflow-hidden bg-ink text-white">
			<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[560px] w-[560px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
			<div class="container-x grid items-center gap-10 py-12 sm:py-16 lg:grid-cols-[1.05fr_1fr] lg:gap-16">
				<div>
					<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
						<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
						<a class="text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_PORTFOLIO_CPT ) ); ?>"><?php echo esc_html( $dns_v4_name ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
						<span aria-current="page"><?php echo esc_html( $dns_v4_s['name'] ); ?></span>
					</nav>
					<p class="eyebrow mt-6 text-accent"><?php echo esc_html( dns_v4_portfolio_label( 'singular' ) ); ?></p>
					<h1 class="mt-3 font-display text-4xl leading-[1.06] tracking-tight text-balance sm:text-5xl"><?php the_title(); ?></h1>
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
					<?php if ( $dns_v4_s['excerpt'] ) : ?>
						<p class="mt-7 border-l-4 border-accent pl-5 font-display text-xl leading-relaxed text-white text-pretty sm:text-2xl">“<?php echo esc_html( $dns_v4_s['short'] ); ?>”</p>
					<?php endif; ?>
				</div>
				<?php if ( $dns_v4_s['thumb'] ) : ?>
					<figure class="m-0 overflow-hidden rounded-card shadow-lift ring-4 ring-white/10">
						<a href="<?php echo esc_url( wp_get_attachment_image_url( $dns_v4_s['thumb'], 'full' ) ); ?>" class="block" data-gallery-item aria-label="<?php esc_attr_e( 'Open photo', 'dns-theme-v4' ); ?>">
							<?php echo dns_v4_img( $dns_v4_s['thumb'], 'large', array( 'class' => 'aspect-[4/3] h-auto w-full object-cover', 'alt' => $dns_v4_alt, 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</figure>
				<?php endif; ?>
			</div>
		</header>

		<div class="section">
			<div class="container-x grid gap-12 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-16" data-gallery>
				<div class="min-w-0">
					<div class="prose-dns-v4 max-w-[760px] !text-lg [&_p]:text-pretty"><?php the_content(); ?></div>

					<?php if ( $dns_v4_embed ) : ?>
						<div class="mt-10 aspect-video overflow-hidden rounded-card bg-ink shadow-lift [&_iframe]:h-full [&_iframe]:w-full [&_video]:h-full [&_video]:w-full"><?php echo $dns_v4_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- oEmbed / video shortcode markup. ?></div>
					<?php endif; ?>

					<?php if ( $dns_v4_s['gallery'] ) : ?>
						<h2 class="mb-5 mt-12 font-display text-3xl text-ink"><?php esc_html_e( 'More photos', 'dns-theme-v4' ); ?></h2>
						<ul class="m-0 grid list-none grid-cols-2 gap-3 p-0 sm:grid-cols-3">
							<?php foreach ( $dns_v4_s['gallery'] as $dns_v4_n => $dns_v4_gid ) : ?>
								<li>
									<a href="<?php echo esc_url( wp_get_attachment_image_url( $dns_v4_gid, 'full' ) ); ?>" class="group block aspect-square overflow-hidden rounded-card bg-surface focus-visible:outline focus-visible:outline-4 focus-visible:outline-offset-2 focus-visible:outline-primary" data-gallery-item>
										<?php /* translators: 1: photo number, 2: customer name */ echo dns_v4_img( $dns_v4_gid, 'dns-v4-card', array( 'class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-105', 'alt' => sprintf( __( 'Photo %1$d from %2$s’s project', 'dns-theme-v4' ), $dns_v4_n + 2, $dns_v4_s['name'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<div class="grid content-start gap-5 lg:sticky lg:top-[calc(var(--header-h,80px)+1.5rem)] lg:self-start">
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
				<?php /* translators: %s: portfolio name, e.g. Owner Stories */ dns_v4_section_heading( sprintf( __( 'More %s', 'dns-theme-v4' ), $dns_v4_name ), dns_v4_opt( 'stories_title' ) ); ?>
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
