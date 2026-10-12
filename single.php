<?php
/**
 * Single post.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$lumina_cat  = get_the_category();
	$lumina_mins = max( 1, (int) round( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 220 ) );
	?>
	<article <?php post_class(); ?>>
		<header class="bg-surface">
			<div class="container-x mx-auto max-w-4xl pb-10 pt-12 text-center sm:pt-16">
				<p class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-xs font-semibold uppercase tracking-[.16em] text-ink/50">
					<?php if ( $lumina_cat ) : ?>
						<a class="text-primary hover:text-accent" href="<?php echo esc_url( get_category_link( $lumina_cat[0] ) ); ?>"><?php echo esc_html( $lumina_cat[0]->name ); ?></a><span aria-hidden="true">·</span>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><span aria-hidden="true">·</span>
					<span><?php echo esc_html( sprintf( /* translators: %d minutes */ __( '%d min read', 'lumina' ), $lumina_mins ) ); ?></span>
				</p>
				<h1 class="mt-4 font-display text-4xl leading-[1.08] tracking-tight text-ink text-balance sm:text-5xl lg:text-[3.6rem]"><?php the_title(); ?></h1>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container-x">
					<div class="relative mx-auto aspect-[16/8] max-w-6xl translate-y-10 overflow-hidden rounded-card bg-ink/5 shadow-lift">
						<?php the_post_thumbnail( 'full', array( 'class' => 'h-full w-full object-cover', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
					</div>
				</div>
			<?php endif; ?>
		</header>

		<div class="container-x grid gap-12 pb-20 pt-24 lg:grid-cols-[1fr_320px] lg:gap-16 <?php echo has_post_thumbnail() ? '' : 'pt-12'; ?> mx-auto max-w-6xl">
			<div class="prose-lumina min-w-0">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
				<?php the_tags( '<div class="not-prose mt-10 flex flex-wrap gap-2">', '', '</div>' ); ?>
			</div>
			<aside class="lg:sticky lg:top-[calc(7rem+var(--lumina-adminbar))] lg:self-start">
				<div class="rounded-card bg-ink p-7 text-white">
					<p class="eyebrow text-accent"><?php esc_html_e( 'Talk to an expert', 'lumina' ); ?></p>
					<p class="mt-3 font-display text-2xl leading-tight"><?php esc_html_e( 'Questions about your backyard, budget or model?', 'lumina' ); ?></p>
					<p class="mt-3 text-sm text-white/70"><?php esc_html_e( 'Get honest answers and today’s pricing — usually within the hour.', 'lumina' ); ?></p>
					<?php echo lumina_quote_button( lumina_opt( 'quote_label' ), 'btn btn-accent mt-6 w-full', array( 'source' => 'article-sidebar' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( lumina_opt( 'phone' ) ) : ?>
						<a href="<?php echo esc_url( lumina_tel() ); ?>" class="btn btn-ghost-light mt-2 w-full" data-track="call"><?php lumina_the_icon( 'phone', 'h-4 w-4' ); ?><?php echo esc_html( lumina_opt( 'phone' ) ); ?></a>
					<?php endif; ?>
				</div>
				<a href="<?php echo esc_url( home_url( '/#finder' ) ); ?>" class="mt-4 flex items-center justify-between gap-3 rounded-card border border-ink/10 p-5 transition hover:border-primary/40 hover:shadow-soft">
					<span><span class="block font-semibold text-ink"><?php esc_html_e( 'Hot tub finder', 'lumina' ); ?></span><span class="text-sm text-ink/55"><?php esc_html_e( 'Your perfect match in 60 seconds', 'lumina' ); ?></span></span>
					<?php lumina_the_icon( 'arrow', 'h-5 w-5 text-primary' ); ?>
				</a>
				<?php if ( is_active_sidebar( 'sidebar-blog' ) ) : ?>
					<div class="mt-8"><?php dynamic_sidebar( 'sidebar-blog' ); ?></div>
				<?php endif; ?>
			</aside>
		</div>
	</article>

	<?php
	$lumina_related = get_posts( array( 'numberposts' => 3, 'post__not_in' => array( get_the_ID() ), 'category__in' => wp_get_post_categories( get_the_ID() ), 'meta_key' => '_thumbnail_id', 'suppress_filters' => false ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $lumina_related ) :
		?>
		<section class="section bg-surface">
			<div class="container-x">
				<h2 class="font-display text-3xl text-ink sm:text-4xl"><?php esc_html_e( 'Keep reading', 'lumina' ); ?></h2>
				<div class="mt-10 grid gap-6 md:grid-cols-3">
					<?php
					global $post;
					foreach ( $lumina_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						get_template_part( 'template-parts/content/card' );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="container-x mx-auto max-w-3xl py-16"><?php comments_template(); ?></div>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
