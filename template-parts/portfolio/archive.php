<?php
/**
 * Portfolio archive (/{slug}/) and town pages (/{slug}/town/{town}/): hero,
 * town filter, story cards and pagination ("One of our customers?" sits in the hero).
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
<section class="<?php echo esc_attr( dns_v4_banner_class( 'dark' ) ); ?>">
	<?php dns_v4_banner_fx(); ?>
	<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
	<?php // A compact band so the stories start right away: the path, the title and intro on the left, "One of our customers?" on the right. ?>
	<div class="container-x py-6 sm:py-9">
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
		<div class="mt-4 grid items-end gap-x-12 gap-y-5 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)]">
			<div>
				<h1 class="max-w-3xl font-display text-3xl leading-[1.05] tracking-tight text-balance sm:text-4xl lg:text-5xl">
					<?php
					echo $dns_v4_town
						/* translators: %s: town */
						? esc_html( sprintf( __( 'Our customers in %s', 'dns-theme-v4' ), $dns_v4_town->name ) )
						: esc_html( dns_v4_opt( 'stories_title' ) );
					?>
				</h1>
				<p class="mt-3 line-clamp-2 max-w-2xl text-base leading-relaxed text-white/80 text-pretty sm:text-lg"><?php echo esc_html( dns_v4_opt( 'portfolio_intro' ) ); ?></p>
			</div>
			<?php if ( $dns_v4_share ) : ?>
				<div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 rounded-card bg-white/10 p-5 ring-1 ring-white/15 lg:ml-auto lg:max-w-md">
					<div>
						<p class="font-display text-xl leading-tight"><?php esc_html_e( 'One of our customers?', 'dns-theme-v4' ); ?></p>
						<p class="mt-1 text-sm text-white/75"><?php esc_html_e( 'Share your story and photos. We read every one.', 'dns-theme-v4' ); ?></p>
					</div>
					<a class="btn btn-accent shrink-0" href="<?php echo esc_url( $dns_v4_share ); ?>"><?php esc_html_e( 'Share your story', 'dns-theme-v4' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="bg-surface py-8 sm:py-12">
	<div class="container-x">
		<?php if ( count( $dns_v4_towns ) > 1 ) : ?>
			<nav class="mb-6 flex flex-wrap gap-2" aria-label="<?php esc_attr_e( 'Filter by town', 'dns-theme-v4' ); ?>">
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
			echo dns_v4_pagination( array( 'class' => 'mt-14' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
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
