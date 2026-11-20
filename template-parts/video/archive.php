<?php
/**
 * Video Library (/{slug}/) and topic pages (/{slug}/topic/{topic}/): hero,
 * topic filter, video cards and pagination.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_topic  = is_tax( DNS_V4_VIDEO_TAX ) ? get_queried_object() : null;
$dns_v4_topics = get_terms(
	array(
		'taxonomy'   => DNS_V4_VIDEO_TAX,
		'hide_empty' => true,
	)
);
$dns_v4_topics = is_wp_error( $dns_v4_topics ) ? array() : $dns_v4_topics;
$dns_v4_name   = dns_v4_video_label();
$dns_v4_all    = get_post_type_archive_link( DNS_V4_VIDEO_CPT );
?>
<section class="relative isolate overflow-hidden bg-ink text-white">
	<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
	<div class="container-x py-14 sm:py-20">
		<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
			<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a>
			<span class="mx-1.5" aria-hidden="true">/</span>
			<?php if ( $dns_v4_topic ) : ?>
				<a class="text-action hover:underline" href="<?php echo esc_url( $dns_v4_all ); ?>"><?php echo esc_html( $dns_v4_name ); ?></a>
				<span class="mx-1.5" aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( $dns_v4_topic->name ); ?></span>
			<?php else : ?>
				<span aria-current="page"><?php echo esc_html( $dns_v4_name ); ?></span>
			<?php endif; ?>
		</nav>
		<p class="eyebrow mt-6 text-accent"><?php echo esc_html( $dns_v4_topic ? $dns_v4_name : dns_v4_video_label( 'singular' ) ); ?></p>
		<h1 class="mt-3 max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-balance sm:text-5xl lg:text-6xl"><?php echo esc_html( $dns_v4_topic ? $dns_v4_topic->name : $dns_v4_name ); ?></h1>
		<p class="mt-5 max-w-2xl text-lg leading-relaxed text-white/80 text-pretty"><?php echo esc_html( $dns_v4_topic && $dns_v4_topic->description ? $dns_v4_topic->description : dns_v4_opt( 'video_intro' ) ); ?></p>
	</div>
</section>

<section class="section bg-surface">
	<div class="container-x">
		<?php if ( count( $dns_v4_topics ) > 1 ) : ?>
			<nav class="mb-10 flex flex-wrap gap-2" aria-label="<?php esc_attr_e( 'Filter by topic', 'dns-theme-v4' ); ?>">
				<a class="chip <?php echo $dns_v4_topic ? 'bg-white' : 'chip--active'; ?>" href="<?php echo esc_url( $dns_v4_all ); ?>"<?php echo $dns_v4_topic ? '' : ' aria-current="page"'; ?>><?php esc_html_e( 'All videos', 'dns-theme-v4' ); ?></a>
				<?php foreach ( $dns_v4_topics as $dns_v4_t ) : ?>
					<?php $dns_v4_on = $dns_v4_topic && (int) $dns_v4_topic->term_id === (int) $dns_v4_t->term_id; ?>
					<a class="chip <?php echo $dns_v4_on ? 'chip--active' : 'bg-white'; ?>" href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>"<?php echo $dns_v4_on ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $dns_v4_t->name ); ?> <span class="text-xs <?php echo $dns_v4_on ? 'text-white/70' : 'text-ink/60'; ?>"><?php echo (int) $dns_v4_t->count; ?></span></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<ul class="m-0 grid list-none gap-6 p-0 <?php echo esc_attr( dns_v4_grid_class( 'video' ) ); ?>">
				<?php
				$dns_v4_i = 0;
				while ( have_posts() ) :
					the_post();
					?>
					<li class="reveal" style="--d:<?php echo (int) ( $dns_v4_i++ % 3 ) * 80; ?>ms"><?php get_template_part( 'template-parts/video/card', null, array( 'video' => dns_v4_video( get_the_ID() ) ) ); ?></li>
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
				<p class="font-display text-2xl text-ink"><?php esc_html_e( 'Videos are on the way', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 text-ink/65"><?php esc_html_e( 'We’re putting our first videos together. Check back soon.', 'dns-theme-v4' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
