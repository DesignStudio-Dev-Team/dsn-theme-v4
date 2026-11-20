<?php
/**
 * Portfolio archive (/{slug}/) and town pages (/{slug}/town/{town}/): hero,
 * town filter, story cards, pagination and a "share your story" band.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_town  = is_tax( DNS_V4_PORTFOLIO_TAX ) ? get_queried_object() : null;
$dns_v4_towns = get_terms(
	array(
		'taxonomy'   => DNS_V4_PORTFOLIO_TAX,
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
	)
);
$dns_v4_towns = is_wp_error( $dns_v4_towns ) ? array() : $dns_v4_towns;
$dns_v4_name  = dns_v4_portfolio_label();
$dns_v4_all   = get_post_type_archive_link( DNS_V4_PORTFOLIO_CPT );
$dns_v4_share = dns_v4_portfolio_share_url();
?>
<section class="relative isolate overflow-hidden bg-ink text-white">
	<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
	<div class="container-x py-14 sm:py-20">
		<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
			<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a>
			<span class="mx-1.5" aria-hidden="true">/</span>
			<?php if ( $dns_v4_town ) : ?>
				<a class="text-action hover:underline" href="<?php echo esc_url( $dns_v4_all ); ?>"><?php echo esc_html( $dns_v4_name ); ?></a>
				<span class="mx-1.5" aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( $dns_v4_town->name ); ?></span>
			<?php else : ?>
				<span aria-current="page"><?php echo esc_html( $dns_v4_name ); ?></span>
			<?php endif; ?>
		</nav>
		<p class="eyebrow mt-6 text-accent"><?php echo esc_html( $dns_v4_name ); ?></p>
		<h1 class="mt-3 max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-balance sm:text-5xl lg:text-6xl">
			<?php
			echo $dns_v4_town
				/* translators: %s: town */
				? esc_html( sprintf( __( 'Our customers in %s', 'dns-theme-v4' ), $dns_v4_town->name ) )
				: esc_html( dns_v4_opt( 'stories_title' ) );
			?>
		</h1>
		<p class="mt-5 max-w-2xl text-lg leading-relaxed text-white/80 text-pretty"><?php echo esc_html( dns_v4_opt( 'portfolio_intro' ) ); ?></p>
		<?php if ( $dns_v4_share ) : ?>
			<a class="btn btn-accent mt-8" href="<?php echo esc_url( $dns_v4_share ); ?>"><?php esc_html_e( 'Share your story', 'dns-theme-v4' ); ?></a>
		<?php endif; ?>
	</div>
</section>

<section class="section bg-surface">
	<div class="container-x">
		<?php if ( count( $dns_v4_towns ) > 1 ) : ?>
			<nav class="mb-10 flex flex-wrap gap-2" aria-label="<?php esc_attr_e( 'Filter by town', 'dns-theme-v4' ); ?>">
				<a class="chip <?php echo $dns_v4_town ? 'bg-white' : 'chip--active'; ?>" href="<?php echo esc_url( $dns_v4_all ); ?>"<?php echo $dns_v4_town ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All towns', 'dns-theme-v4' ); ?></a>
				<?php foreach ( $dns_v4_towns as $dns_v4_t ) : ?>
					<?php $dns_v4_on = $dns_v4_town && (int) $dns_v4_town->term_id === (int) $dns_v4_t->term_id; ?>
					<a class="chip <?php echo $dns_v4_on ? 'chip--active' : 'bg-white'; ?>" href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>"<?php echo $dns_v4_on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $dns_v4_t->name ); ?> <span class="text-xs <?php echo $dns_v4_on ? 'text-white/70' : 'text-ink/60'; ?>"><?php echo (int) $dns_v4_t->count; ?></span></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<ul class="m-0 grid list-none gap-6 p-0 <?php echo esc_attr( dns_v4_grid_class( 'portfolio' ) ); ?>">
				<?php
				$dns_v4_i = 0;
				while ( have_posts() ) :
					the_post();
					?>
					<li class="reveal" style="--d:<?php echo (int) ( $dns_v4_i++ % 3 ) * 80; ?>ms"><?php get_template_part( 'template-parts/portfolio/card', null, array( 'story' => dns_v4_story( get_the_ID() ), 'variant' => 'photo' ) ); ?></li>
				<?php endwhile; ?>
			</ul>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'class'     => 'pager',
					'prev_text' => __( '← Newer', 'dns-theme-v4' ),
					'next_text' => __( 'Older →', 'dns-theme-v4' ),
				)
			);
			?>
		<?php else : ?>
			<div class="mx-auto max-w-xl rounded-card border border-dashed border-ink/20 bg-white p-10 text-center">
				<p class="font-display text-2xl text-ink"><?php esc_html_e( 'Stories are on the way', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 text-ink/65"><?php esc_html_e( 'We’re collecting our customers’ stories right now. Be one of the first to share yours.', 'dns-theme-v4' ); ?></p>
				<?php if ( $dns_v4_share ) : ?>
					<a class="btn btn-accent mt-6" href="<?php echo esc_url( $dns_v4_share ); ?>"><?php esc_html_e( 'Share your story', 'dns-theme-v4' ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $dns_v4_share && have_posts() ) : ?>
	<section class="section">
		<div class="container-x">
			<div class="flex flex-col items-start justify-between gap-6 rounded-card bg-ink p-8 text-white sm:p-12 md:flex-row md:items-center">
				<div>
					<p class="font-display text-3xl leading-tight"><?php esc_html_e( 'One of our customers?', 'dns-theme-v4' ); ?></p>
					<p class="mt-2 max-w-xl text-white/75"><?php esc_html_e( 'Tell us your story and send a few photos. We’d love to feature you and your backyard.', 'dns-theme-v4' ); ?></p>
				</div>
				<a class="btn btn-accent btn-lg shrink-0" href="<?php echo esc_url( $dns_v4_share ); ?>"><?php esc_html_e( 'Share your story', 'dns-theme-v4' ); ?></a>
			</div>
		</div>
	</section>
<?php endif; ?>
