<?php
/**
 * Watch page for one Video Library video (/{slug}/{video}/), laid out for
 * Google video indexing: the self-hosted video is the main content, at the
 * top of the page and in full view; then the title, length, date and topics,
 * the description and the transcript (in the HTML, so it's indexed). The
 * VideoObject data and video sitemap are in inc/video-library.php.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_v     = dns_v4_video( get_the_ID() );
	$dns_v4_name  = dns_v4_video_label();
	$dns_v4_topic = $dns_v4_v['topics'] ? $dns_v4_v['topics'][0] : null;
	$dns_v4_next  = array_map( 'dns_v4_video', dns_v4_video_list( 4, array( get_the_ID() ), $dns_v4_topic ? $dns_v4_topic->term_id : 0 ) );
	if ( count( $dns_v4_next ) < 4 ) {
		$dns_v4_more = array_map( 'dns_v4_video', dns_v4_video_list( 4 - count( $dns_v4_next ), array_merge( array( get_the_ID() ), wp_list_pluck( $dns_v4_next, 'id' ) ) ) );
		$dns_v4_next = array_merge( $dns_v4_next, $dns_v4_more );
	}
	$dns_v4_words = '' !== $dns_v4_v['transcript'] ? str_word_count( $dns_v4_v['transcript'] ) : 0;
	?>
	<article <?php post_class(); ?>>
		<section class="<?php echo esc_attr( dns_v4_banner_class( 'dark' ) ); ?>">
			<?php dns_v4_banner_fx(); ?>
			<div class="container-x pb-10 pt-6 sm:pb-12">
				<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
					<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
					<a class="text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_VIDEO_CPT ) ); ?>"><?php echo esc_html( $dns_v4_name ); ?></a>
					<?php if ( $dns_v4_topic ) : ?>
						<span class="mx-1.5" aria-hidden="true">/</span><a class="text-action hover:underline" href="<?php echo esc_url( get_term_link( $dns_v4_topic ) ); ?>"><?php echo esc_html( $dns_v4_topic->name ); ?></a>
					<?php endif; ?>
				</nav>

				<div class="mx-auto mt-5 max-w-5xl">
					<?php if ( $dns_v4_v['src'] ) : ?>
						<div class="overflow-hidden rounded-card bg-ink shadow-lift ring-1 ring-white/10">
							<video class="block aspect-video h-auto w-full bg-ink" controls preload="metadata" playsinline
								<?php echo $dns_v4_v['thumb'] ? 'poster="' . esc_url( wp_get_attachment_image_url( $dns_v4_v['thumb'], 'dns-v4-wide' ) ) . '"' : ''; ?>
								<?php echo $dns_v4_v['width'] ? 'width="' . (int) $dns_v4_v['width'] . '" height="' . (int) $dns_v4_v['height'] . '"' : ''; ?>
								aria-label="<?php echo esc_attr( $dns_v4_v['title'] ); ?>">
								<source src="<?php echo esc_url( $dns_v4_v['src'] ); ?>" type="<?php echo esc_attr( $dns_v4_v['mime'] ); ?>">
								<?php if ( $dns_v4_v['vtt'] ) : ?>
									<track kind="captions" src="<?php echo esc_url( $dns_v4_v['vtt'] ); ?>" srclang="<?php echo esc_attr( substr( get_bloginfo( 'language' ), 0, 2 ) ); ?>" label="<?php esc_attr_e( 'Captions', 'dns-theme-v4' ); ?>">
								<?php endif; ?>
								<a href="<?php echo esc_url( $dns_v4_v['src'] ); ?>"><?php esc_html_e( 'Download the video', 'dns-theme-v4' ); ?></a>
							</video>
						</div>
					<?php else : ?>
						<div class="grid aspect-video place-items-center rounded-card bg-white/5 p-8 text-center text-white/70 ring-1 ring-white/10"><?php esc_html_e( 'This video isn’t available yet.', 'dns-theme-v4' ); ?></div>
					<?php endif; ?>

					<h1 class="mt-7 font-display text-3xl leading-tight tracking-tight text-balance sm:text-4xl lg:text-5xl"><?php the_title(); ?></h1>
					<ul class="m-0 mt-4 flex list-none flex-wrap items-center gap-x-6 gap-y-2 p-0 text-[15px] text-white/80">
						<?php if ( $dns_v4_v['clock'] ) : ?>
							<li class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'clock', 'h-4 w-4 text-accent' ); ?><time datetime="<?php echo esc_attr( $dns_v4_v['iso'] ); ?>"><?php echo esc_html( $dns_v4_v['clock'] ); ?></time></li>
						<?php endif; ?>
						<li class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'calendar', 'h-4 w-4 text-accent' ); ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></li>
						<?php foreach ( $dns_v4_v['topics'] as $dns_v4_t ) : ?>
							<li><a class="rounded-full bg-white/10 px-3 py-1 text-sm font-semibold text-white hover:bg-white/20" href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>"><?php echo esc_html( $dns_v4_t->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</section>

		<div class="section">
			<div class="container-x grid gap-12 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-16">
				<div class="min-w-0">
					<?php if ( '' !== trim( get_the_content() ) ) : ?>
						<div class="prose-dns-v4 max-w-[760px] !text-lg [&_p]:text-pretty"><?php the_content(); ?></div>
					<?php endif; ?>

					<?php if ( $dns_v4_words ) : ?>
						<?php // Short transcripts are open; long ones fold. Either way the text is in the page for search engines. ?>
						<details id="transcript" class="group mt-10 max-w-[760px] rounded-card bg-surface ring-1 ring-ink/5" <?php echo $dns_v4_words <= 250 ? 'open' : ''; ?>>
							<summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 sm:p-6 [&::-webkit-details-marker]:hidden">
								<span>
									<span class="block font-display text-2xl text-ink"><?php esc_html_e( 'Transcript', 'dns-theme-v4' ); ?></span>
									<?php /* translators: %d: number of words */ ?>
									<span class="text-sm text-ink/55"><?php echo esc_html( sprintf( _n( '%d word', '%d words', $dns_v4_words, 'dns-theme-v4' ), $dns_v4_words ) ); ?></span>
								</span>
								<span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white text-ink ring-1 ring-ink/10 transition group-open:rotate-45"><?php dns_v4_the_icon( 'plus', 'h-5 w-5' ); ?></span>
							</summary>
							<div class="space-y-4 border-t border-ink/10 p-5 text-[17px] leading-relaxed text-ink/80 sm:p-6"><?php echo wp_kses_post( wpautop( esc_html( $dns_v4_v['transcript'] ) ) ); ?></div>
						</details>
					<?php endif; ?>
				</div>

				<div class="grid content-start gap-6 lg:sticky lg:top-[calc(var(--header-h,80px)+1.5rem)] lg:self-start">
					<?php if ( $dns_v4_next ) : ?>
						<div>
							<p class="eyebrow text-ink/55"><?php esc_html_e( 'Up next', 'dns-theme-v4' ); ?></p>
							<ul class="m-0 mt-4 list-none space-y-4 p-0">
								<?php foreach ( $dns_v4_next as $dns_v4_n ) : ?>
									<li><?php get_template_part( 'template-parts/video/card', null, array( 'video' => $dns_v4_n, 'small' => true ) ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
					<div class="rounded-card bg-ink p-6 text-white">
						<p class="font-display text-2xl leading-tight"><?php esc_html_e( 'Questions after watching?', 'dns-theme-v4' ); ?></p>
						<p class="mt-2 text-[15px] text-white/75"><?php esc_html_e( 'Our team will help you choose, price and plan.', 'dns-theme-v4' ); ?></p>
						<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent mt-5 w-full', array( 'source' => 'video' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( dns_v4_opt( 'phone' ) ) : ?>
							<a class="mt-4 flex items-center justify-center gap-2 font-semibold text-action hover:underline" href="<?php echo esc_url( dns_v4_tel() ); ?>" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
