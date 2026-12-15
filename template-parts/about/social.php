<?php
/**
 * About Us: social posts and reels as tall cover tiles. A video file from the
 * Media Library plays in the tile; a YouTube link plays when it is clicked (a
 * privacy-friendly embed loaded only then, assets/js/about.js); any other link
 * opens the post in a new tab. Follow buttons come from Theme Settings → General.
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id     = isset( $args['id'] ) ? $args['id'] : 'about-social';
$dns_v4_posts  = dns_v4_about_rows( 'social', array( 'url', 'video' ) );
$dns_v4_names  = array(
	'instagram' => 'Instagram',
	'tiktok'    => 'TikTok',
	'youtube'   => 'YouTube',
	'facebook'  => 'Facebook',
	'pinterest' => 'Pinterest',
	'google'    => 'Google',
	'other'     => '',
);
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] bg-surface">
	<div class="container-x">
		<?php dns_v4_section_heading( dns_v4_about_title( 'social', __( 'See what we’re up to', 'dns-theme-v4' ) ), (string) dns_v4_about( 'social_text' ) ?: __( 'Installs, behind-the-scenes moments and happy backyards, fresh from our feeds.', 'dns-theme-v4' ) ); ?>

		<ul class="m-0 mt-12 grid list-none grid-cols-2 gap-4 p-0 lg:grid-cols-4">
			<?php
			foreach ( $dns_v4_posts as $dns_v4_i => $dns_v4_post ) :
				$dns_v4_url     = isset( $dns_v4_post['url'] ) ? $dns_v4_post['url'] : '';
				$dns_v4_info    = dns_v4_about_social_info( $dns_v4_url );
				$dns_v4_net     = isset( $dns_v4_post['network'], $dns_v4_names[ $dns_v4_post['network'] ] ) && 'other' !== $dns_v4_post['network'] ? $dns_v4_post['network'] : $dns_v4_info['network'];
				$dns_v4_net_ttl = isset( $dns_v4_names[ $dns_v4_net ] ) ? $dns_v4_names[ $dns_v4_net ] : '';
				$dns_v4_cover   = ! empty( $dns_v4_post['image'] ) ? (int) $dns_v4_post['image'] : 0;
				$dns_v4_file    = ! empty( $dns_v4_post['video'] ) ? (int) $dns_v4_post['video'] : 0;
				$dns_v4_src     = $dns_v4_file ? (string) wp_get_attachment_url( $dns_v4_file ) : '';
				$dns_v4_label   = ! empty( $dns_v4_post['caption'] ) ? $dns_v4_post['caption'] : ( '' !== $dns_v4_net_ttl ? $dns_v4_net_ttl : __( 'Social post', 'dns-theme-v4' ) );
				$dns_v4_icon    = in_array( $dns_v4_net, array( 'instagram', 'tiktok', 'youtube', 'facebook' ), true ) ? $dns_v4_net : 'play';
				?>
				<li class="reveal group transition duration-300 hover:-translate-y-2" style="--d:<?php echo (int) ( $dns_v4_i % 4 ) * 80; ?>ms">
					<figure class="m-0 flex h-full flex-col">
						<div class="about-shine relative aspect-[9/14] overflow-hidden rounded-card bg-ink shadow-soft ring-1 ring-ink/5 transition duration-300 group-hover:shadow-lift">
							<?php if ( '' !== $dns_v4_src ) : ?>
								<video class="absolute inset-0 h-full w-full object-cover" controls playsinline preload="none"
									<?php echo $dns_v4_cover ? 'poster="' . esc_url( (string) wp_get_attachment_image_url( $dns_v4_cover, 'dns-v4-card' ) ) . '"' : ''; ?>
									aria-label="<?php echo esc_attr( $dns_v4_label ); ?>">
									<source src="<?php echo esc_url( $dns_v4_src ); ?>" type="<?php echo esc_attr( (string) get_post_mime_type( $dns_v4_file ) ); ?>">
								</video>
							<?php elseif ( '' !== $dns_v4_url ) : ?>
								<a class="group absolute inset-0 block" href="<?php echo esc_url( $dns_v4_url ); ?>" target="_blank" rel="noopener"<?php echo '' !== $dns_v4_info['video'] ? ' data-yt="' . esc_attr( $dns_v4_info['video'] ) . '" data-yt-title="' . esc_attr( $dns_v4_label ) . '"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<?php if ( $dns_v4_cover ) : ?>
										<?php echo dns_v4_img( $dns_v4_cover, 'dns-v4-card', array( 'class' => 'absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php else : ?>
										<span class="absolute inset-0 grid place-items-center bg-gradient-to-br from-primary to-ink text-white/60" aria-hidden="true"><?php dns_v4_the_icon( $dns_v4_icon, 'h-16 w-16', 1.25 ); ?></span>
									<?php endif; ?>
									<span class="absolute inset-0 grid place-items-center" aria-hidden="true"><span class="about-ring grid h-14 w-14 place-items-center rounded-full bg-white/90 text-ink shadow-lift transition group-hover:scale-110"><?php dns_v4_the_icon( 'play', 'ml-1 h-6 w-6 fill-current' ); ?></span></span>
									<?php
									// A look-alike of the network's own screen (name, buttons, caption), drawn on top of the cover picture.
									$dns_v4_acct = (string) get_bloginfo( 'name' );
									$dns_v4_cap  = ! empty( $dns_v4_post['caption'] ) ? (string) $dns_v4_post['caption'] : '';
									?>
									<span class="pointer-events-none absolute inset-0 bg-gradient-to-b from-ink/55 via-transparent to-ink/80" aria-hidden="true"></span>
									<span class="pointer-events-none absolute inset-x-0 top-0 flex items-center gap-2 px-3 pt-3 text-white" aria-hidden="true">
										<?php if ( 'youtube' === $dns_v4_net ) : ?>
											<span class="rounded-md bg-red-600 px-1.5 py-0.5 text-[10px] font-extrabold uppercase leading-none tracking-wide">Shorts</span>
										<?php else : ?>
											<span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-gradient-to-tr from-yellow-400 via-pink-500 to-purple-600 p-[2px]"><span class="grid h-full w-full place-items-center rounded-full bg-ink text-[11px] font-bold"><?php echo esc_html( mb_strtoupper( mb_substr( $dns_v4_acct, 0, 1 ) ) ); ?></span></span>
											<span class="min-w-0 truncate text-xs font-bold"><?php echo esc_html( $dns_v4_acct ); ?></span>
											<?php if ( 'facebook' === $dns_v4_net ) : ?><span class="text-[10px] text-white/80">· 2h</span><?php endif; ?>
										<?php endif; ?>
										<span class="ml-auto shrink-0"><?php dns_v4_the_icon( $dns_v4_icon, 'h-4 w-4' ); ?></span>
									</span>
									<?php if ( in_array( $dns_v4_net, array( 'tiktok', 'instagram', 'youtube' ), true ) ) : ?>
										<span class="pointer-events-none absolute bottom-16 right-2 flex flex-col items-center gap-3 text-white" aria-hidden="true">
											<?php foreach ( array( 'heart' => '4.2K', 'chat' => '128', 'share' => '' ) as $dns_v4_rail => $dns_v4_n ) : ?>
												<span class="flex flex-col items-center gap-0.5"><?php dns_v4_the_icon( $dns_v4_rail, 'h-6 w-6 drop-shadow' ); ?><?php if ( '' !== $dns_v4_n ) : ?><span class="text-[10px] font-bold"><?php echo esc_html( $dns_v4_n ); ?></span><?php endif; ?></span>
											<?php endforeach; ?>
										</span>
									<?php endif; ?>
									<span class="pointer-events-none absolute inset-x-0 bottom-0 px-3 pb-3 text-left text-white" aria-hidden="true">
										<?php if ( '' !== $dns_v4_cap ) : ?><span class="line-clamp-2 block pr-8 text-xs font-semibold leading-snug"><?php echo esc_html( $dns_v4_cap ); ?></span><?php endif; ?>
										<?php if ( 'tiktok' === $dns_v4_net ) : ?>
											<span class="mt-1.5 flex items-center gap-1 text-[10px] text-white/85"><?php dns_v4_the_icon( 'play', 'h-3 w-3 fill-current' ); ?> <?php echo esc_html( $dns_v4_acct ); ?> · original sound</span>
										<?php elseif ( 'facebook' === $dns_v4_net ) : ?>
											<span class="mt-1.5 flex items-center gap-1 text-[10px] text-white/85"><?php dns_v4_the_icon( 'thumbs-up', 'h-3 w-3' ); ?> 312 · 24 comments</span>
										<?php elseif ( 'youtube' === $dns_v4_net ) : ?>
											<span class="mt-2 block h-1 overflow-hidden rounded-full bg-white/30"><span class="block h-full w-2/5 bg-red-600"></span></span>
										<?php endif; ?>
									</span>
									<span class="sr-only"><?php echo esc_html( $dns_v4_label ); ?>, <?php echo esc_html( $dns_v4_net_ttl ); ?> <?php esc_html_e( '(opens in a new tab)', 'dns-theme-v4' ); ?></span>
								</a>
							<?php endif; ?>
							<?php if ( '' !== $dns_v4_net_ttl && '' !== $dns_v4_src ) : ?>
								<span class="pointer-events-none absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-ink/85 px-2.5 py-1 text-xs font-semibold text-white"><?php dns_v4_the_icon( $dns_v4_icon, 'h-3.5 w-3.5' ); ?><?php echo esc_html( $dns_v4_net_ttl ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $dns_v4_post['caption'] ) && '' !== $dns_v4_src ) : ?>
							<figcaption class="mt-3 text-sm text-ink/75 text-pretty"><?php echo esc_html( $dns_v4_post['caption'] ); ?></figcaption>
						<?php endif; ?>
					</figure>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php if ( dns_v4_socials() && dns_v4_about_on( 'social_follow_show' ) ) : ?>
			<div class="mt-12 text-center">
				<p class="font-display text-2xl text-ink"><?php esc_html_e( 'Follow along', 'dns-theme-v4' ); ?></p>
				<ul class="m-0 mt-4 flex list-none flex-wrap justify-center gap-3 p-0">
					<?php foreach ( dns_v4_socials() as $dns_v4_n => $dns_v4_u ) : ?>
						<li><a class="btn btn-outline btn-sm" href="<?php echo esc_url( $dns_v4_u ); ?>" target="_blank" rel="noopener"><?php dns_v4_the_icon( $dns_v4_n, 'h-4 w-4' ); ?><?php echo esc_html( $dns_v4_names[ $dns_v4_n ] ); ?><span class="sr-only"> <?php esc_html_e( '(opens in a new tab)', 'dns-theme-v4' ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>
