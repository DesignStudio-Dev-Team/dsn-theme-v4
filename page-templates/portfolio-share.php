<?php
/**
 * Template Name: Share Your Story
 *
 * Customers send their story and photos for the Portfolio (DesignStudio v4
 * Portfolio → Settings). Each one becomes a PENDING story the dealer reviews
 * before anything is public. The page title and content are the intro;
 * the form is template-parts/portfolio/share-form.php.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="relative isolate overflow-hidden bg-ink text-white">
		<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
		<div class="container-x py-14 sm:py-20">
			<?php if ( dns_v4_portfolio_enabled() ) : ?>
				<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
					<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
					<a class="text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_PORTFOLIO_CPT ) ); ?>"><?php echo esc_html( dns_v4_portfolio_label() ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>
			<?php endif; ?>
			<h1 class="mt-6 max-w-3xl font-display text-4xl leading-[1.05] tracking-tight text-balance sm:text-5xl lg:text-6xl"><?php the_title(); ?></h1>
			<div class="mt-5 max-w-2xl text-lg leading-relaxed text-white/80 [&>*+*]:mt-4 [&_a]:text-white [&_a]:underline"><?php the_content(); ?></div>
		</div>
	</section>

	<section class="section bg-surface">
		<div class="container-x grid gap-12 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-16">
			<div>
				<p class="eyebrow text-primary"><?php esc_html_e( 'How it works', 'dns-theme-v4' ); ?></p>
				<h2 class="mt-3 font-display text-3xl leading-tight text-ink sm:text-4xl"><?php esc_html_e( 'Your story, in your words', 'dns-theme-v4' ); ?></h2>
				<ul class="m-0 mt-6 list-none space-y-4 p-0 text-ink/75">
					<?php
					foreach (
						array(
							__( 'Fill in the short form with your story and a few photos.', 'dns-theme-v4' ),
							__( 'We review every story before anything is published.', 'dns-theme-v4' ),
							__( 'If we feature you, we show your first name or nickname and your town only — never your street address or email.', 'dns-theme-v4' ),
						) as $dns_v4_step
					) :
						?>
						<li class="flex gap-3"><?php dns_v4_the_icon( 'check', 'mt-1 h-5 w-5 shrink-0 text-primary', 2.5 ); ?><span><?php echo esc_html( $dns_v4_step ); ?></span></li>
					<?php endforeach; ?>
				</ul>
				<p class="mt-10 font-display text-2xl text-ink"><?php esc_html_e( 'Ideas to get you started', 'dns-theme-v4' ); ?></p>
				<ul class="m-0 mt-4 list-none space-y-3 p-0 text-ink/75">
					<?php
					foreach (
						array(
							__( 'What made you decide to buy?', 'dns-theme-v4' ),
							__( 'What do you love most about it now?', 'dns-theme-v4' ),
							__( 'Who enjoys it with you, and when?', 'dns-theme-v4' ),
						) as $dns_v4_idea
					) :
						?>
						<li class="flex gap-3"><?php dns_v4_the_icon( 'sparkle', 'mt-1 h-4 w-4 shrink-0 text-accent' ); ?><span><?php echo esc_html( $dns_v4_idea ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div id="share" class="scroll-mt-[calc(var(--header-h,80px)+1rem)] rounded-card bg-white p-6 shadow-lift ring-1 ring-ink/5 sm:p-9">
				<?php if ( dns_v4_portfolio_enabled() ) : ?>
					<?php get_template_part( 'template-parts/portfolio/share-form' ); ?>
				<?php else : ?>
					<p class="text-ink/70"><?php esc_html_e( 'Stories can’t be sent right now. Please call or email us.', 'dns-theme-v4' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
