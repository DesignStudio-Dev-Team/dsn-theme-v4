<?php
/**
 * Post card.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_layout = isset( $args['layout'] ) ? $args['layout'] : 'grid';
$dns_v4_cat    = get_the_category();
$dns_v4_mins   = max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) );
?>
<article <?php post_class( 'post-card group relative flex h-full ' . ( 'list' === $dns_v4_layout ? 'flex-col gap-5 sm:flex-row' : 'flex-col' ) ); ?>>
	<a href="<?php the_permalink(); ?>" class="relative block overflow-hidden rounded-card bg-ink/5 <?php echo 'list' === $dns_v4_layout ? 'aspect-[4/3] sm:w-80 sm:shrink-0' : ( 'feature' === $dns_v4_layout ? 'aspect-[16/10]' : 'aspect-[3/2]' ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'feature' === $dns_v4_layout ? 'large' : 'dns-v4-card', array( 'class' => 'h-full w-full object-cover transition duration-700 group-hover:scale-105', 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="absolute inset-0 grid place-items-center bg-gradient-to-br from-primary/20 to-ink/10 text-primary"><?php dns_v4_the_icon( 'droplet', 'h-10 w-10' ); ?></span>
		<?php endif; ?>
	</a>
	<div class="<?php echo 'list' === $dns_v4_layout ? 'flex-1 sm:py-2' : 'pt-5'; ?>">
		<p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-semibold uppercase tracking-[.14em] text-ink/45">
			<?php if ( $dns_v4_cat ) : ?>
				<a href="<?php echo esc_url( get_category_link( $dns_v4_cat[0] ) ); ?>" class="relative z-10 text-primary hover:text-accent"><?php echo esc_html( $dns_v4_cat[0]->name ); ?></a>
			<?php endif; ?>
			<span><?php echo esc_html( sprintf( /* translators: %d minutes */ __( '%d min read', 'dns-theme-v4' ), $dns_v4_mins ) ); ?></span>
		</p>
		<h3 class="mt-2 font-display leading-snug text-ink <?php echo 'feature' === $dns_v4_layout ? 'text-3xl sm:text-4xl' : 'text-xl sm:text-[1.4rem]'; ?>">
			<a href="<?php the_permalink(); ?>" class="bg-[linear-gradient(currentColor,currentColor)] bg-[length:0_1px] bg-left-bottom bg-no-repeat transition-[background-size] duration-500 group-hover:bg-[length:100%_1px]"><?php the_title(); ?></a>
		</h3>
		<?php if ( 'grid' !== $dns_v4_layout || ! empty( $args['excerpt'] ) ) : ?>
			<p class="mt-3 line-clamp-3 leading-relaxed text-ink/60"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
</article>
