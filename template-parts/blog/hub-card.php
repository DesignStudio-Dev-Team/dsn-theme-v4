<?php
/**
 * Blog hub card. Works in the grid and list views (the grid container's
 * data-view attribute drives the layout). Expects the post to be current.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_cats   = get_the_category();
$dns_v4_is_new = ( time() - (int) get_post_time( 'U' ) ) < 14 * DAY_IN_SECONDS;
$dns_v4_icon   = 'grid h-9 w-9 place-items-center rounded-full bg-white text-ink shadow-soft transition hover:scale-105 aria-pressed:bg-primary aria-pressed:text-white';
?>
<article class="reveal group relative flex flex-col gap-4 group-data-[view=list]/grid:border-b group-data-[view=list]/grid:border-ink/10 group-data-[view=list]/grid:pb-7 sm:group-data-[view=list]/grid:flex-row sm:group-data-[view=list]/grid:items-center sm:group-data-[view=list]/grid:gap-6" data-hub-card data-id="<?php the_ID(); ?>" data-url="<?php echo esc_url( get_permalink() ); ?>" data-title="<?php echo esc_attr( get_the_title() ); ?>">
	<div class="relative aspect-[4/3] overflow-hidden rounded-card bg-ink/5 sm:group-data-[view=list]/grid:w-72 sm:group-data-[view=list]/grid:shrink-0">
		<a href="<?php the_permalink(); ?>" class="block h-full w-full" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				the_post_thumbnail(
					'medium_large',
					array(
						'class'    => 'h-full w-full object-cover transition duration-700 group-hover:scale-105',
						'alt'      => '',
						'loading'  => 'lazy',
						'decoding' => 'async',
						'sizes'    => '(min-width: 1024px) 380px, (min-width: 640px) 50vw, 100vw',
					)
				);
				?>
			<?php else : ?>
				<span class="grid h-full w-full place-items-center bg-gradient-to-br from-primary/20 to-ink/10 text-primary"><?php dns_v4_the_icon( 'droplet', 'h-10 w-10' ); ?></span>
			<?php endif; ?>
		</a>
		<?php if ( $dns_v4_is_new ) : ?>
			<span class="badge badge-accent absolute left-3 top-3"><?php esc_html_e( 'New', 'dns-theme-v4' ); ?></span>
		<?php endif; ?>
		<div class="absolute right-3 top-3 flex gap-1.5 transition sm:opacity-0 sm:group-focus-within:opacity-100 sm:group-hover:opacity-100 sm:group-data-[saved=true]:opacity-100">
			<button type="button" class="<?php echo esc_attr( $dns_v4_icon ); ?> [&[aria-pressed=true]_svg]:fill-current" data-hub-save aria-pressed="false" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: article title */ __( 'Save for later: %s', 'dns-theme-v4' ), get_the_title() ) ); ?>" title="<?php esc_attr_e( 'Save for later', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'heart', 'h-[18px] w-[18px]', 2 ); ?></button>
			<button type="button" class="<?php echo esc_attr( $dns_v4_icon ); ?>" data-hub-share data-copied="<?php esc_attr_e( 'Link copied', 'dns-theme-v4' ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: article title */ __( 'Copy link: %s', 'dns-theme-v4' ), get_the_title() ) ); ?>" title="<?php esc_attr_e( 'Share', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'share', 'h-[18px] w-[18px]', 2 ); ?></button>
		</div>
	</div>
	<div class="flex min-w-0 flex-col gap-2">
		<p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-bold uppercase tracking-[.12em]">
			<?php if ( $dns_v4_cats ) : ?>
				<a href="<?php echo esc_url( get_category_link( $dns_v4_cats[0]->term_id ) ); ?>" class="relative z-10 text-primary hover:text-accent hover:underline"><?php echo esc_html( $dns_v4_cats[0]->name ); ?></a>
			<?php endif; ?>
			<span class="font-semibold normal-case tracking-normal text-ink/70"><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d min read', 'dns-theme-v4' ), dns_v4_reading_time() ) ); ?></span>
		</p>
		<h3 class="font-display text-xl leading-snug text-ink text-balance sm:text-2xl sm:group-data-[view=list]/grid:text-[1.6rem]">
			<a href="<?php the_permalink(); ?>" class="bg-[linear-gradient(currentColor,currentColor)] bg-[length:0_1px] bg-left-bottom bg-no-repeat transition-[background-size] duration-500 group-hover:bg-[length:100%_1px]"><?php the_title(); ?></a>
		</h3>
		<p class="line-clamp-3 leading-relaxed text-ink/75 text-pretty"><?php echo dns_v4_nbsp_tail( wp_trim_words( get_the_excerpt(), 26 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></p>
		<p class="text-sm text-ink/70"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
	</div>
</article>
