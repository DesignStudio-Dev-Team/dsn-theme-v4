<?php
/**
 * Town page (/{slug}/{showroom}/{town}/): "your local showroom near
 * {town}". The dealer's local text, the nearest showroom with directions
 * from the town, customer stories from the town (Portfolio), the other
 * towns that showroom serves, and the lead band.
 *
 * Args: location (dns_v4_location() data of the town).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_t       = $args['location'];
$dns_v4_s       = $dns_v4_t['parent'];
$dns_v4_name    = dns_v4_locations_label();
$dns_v4_phone   = $dns_v4_s['phone'] ? $dns_v4_s['phone'] : dns_v4_opt( 'phone' );
$dns_v4_towns   = dns_v4_location_towns( $dns_v4_s['id'], $dns_v4_t['id'] );
$dns_v4_stories = dns_v4_location_stories( $dns_v4_t['name'] );
$dns_v4_embed   = dns_v4_location_map_embed( $dns_v4_s );
/* translators: %s: showroom name */
$dns_v4_map_title = sprintf( __( 'Map of %s', 'dns-theme-v4' ), $dns_v4_s['name'] );
?>
<article <?php post_class(); ?>>
	<header class="relative isolate overflow-hidden bg-ink text-white">
		<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[560px] w-[560px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
		<div class="container-x grid items-center gap-10 py-12 sm:py-16 lg:grid-cols-[1.1fr_1fr] lg:gap-16">
			<div>
				<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>">
					<a class="hover:text-white hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
					<a class="hover:text-white hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_LOCATION_CPT ) ); ?>"><?php echo esc_html( $dns_v4_name ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
					<a class="hover:text-white hover:underline" href="<?php echo esc_url( $dns_v4_s['url'] ); ?>"><?php echo esc_html( $dns_v4_s['name'] ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
					<span aria-current="page"><?php echo esc_html( $dns_v4_t['name'] ); ?></span>
				</nav>
				<p class="eyebrow mt-6 text-accent"><?php /* translators: %s: town, e.g. Eden Prairie, MN */ echo esc_html( sprintf( __( 'Serving %s', 'dns-theme-v4' ), $dns_v4_t['place'] ) ); ?></p>
				<h1 class="mt-3 font-display text-4xl leading-[1.06] tracking-tight text-balance sm:text-5xl"><?php echo esc_html( $dns_v4_t['heading'] ); ?></h1>
				<p class="mt-5 max-w-xl text-lg leading-relaxed text-white/80 text-pretty">
					<?php
					if ( $dns_v4_t['excerpt'] ) {
						echo esc_html( $dns_v4_t['excerpt'] );
					} else {
						/* translators: 1: town, 2: showroom name */
						echo esc_html( sprintf( __( 'Hot tub shoppers in %1$s visit us at %2$s. Come sit in the spas, get honest local advice and help with financing — then let us deliver, set up and service your spa right in %1$s.', 'dns-theme-v4' ), $dns_v4_t['name'], $dns_v4_s['name'] ) );
					}
					?>
				</p>
				<div class="mt-8 flex flex-wrap gap-3">
					<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent btn-lg', array( 'source' => 'town' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( $dns_v4_t['map'] ) : ?>
						<a class="btn btn-ghost-light btn-lg" href="<?php echo esc_url( $dns_v4_t['map'] ); ?>" target="_blank" rel="noopener"><?php dns_v4_the_icon( 'pin', 'h-5 w-5' ); ?><?php /* translators: %s: town */ echo esc_html( sprintf( __( 'Directions from %s', 'dns-theme-v4' ), $dns_v4_t['name'] ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>

			<div class="rounded-card bg-white p-6 text-ink shadow-lift ring-4 ring-white/10 sm:p-7">
				<p class="eyebrow text-primary"><?php esc_html_e( 'Your nearest showroom', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 font-display text-2xl leading-tight"><a class="hover:underline" href="<?php echo esc_url( $dns_v4_s['url'] ); ?>"><?php echo esc_html( $dns_v4_s['name'] ); ?></a></p>
				<ul class="m-0 mt-4 list-none space-y-2.5 p-0 text-[15px] text-ink/75">
					<?php if ( $dns_v4_s['address'] ) : ?>
						<li class="flex gap-2.5"><?php dns_v4_the_icon( 'pin', 'mt-0.5 h-4 w-4 shrink-0 text-primary' ); ?><span><?php echo esc_html( $dns_v4_s['line1'] ); ?><br><?php echo esc_html( $dns_v4_s['line2'] ); ?></span></li>
					<?php endif; ?>
					<?php if ( $dns_v4_t['drive'] ) : ?>
						<li class="flex gap-2.5"><?php dns_v4_the_icon( 'truck', 'mt-0.5 h-4 w-4 shrink-0 text-primary' ); ?><span><?php /* translators: 1: drive time, 2: town */ echo esc_html( sprintf( __( '%1$s from %2$s', 'dns-theme-v4' ), $dns_v4_t['drive'], $dns_v4_t['name'] ) ); ?></span></li>
					<?php endif; ?>
					<?php foreach ( $dns_v4_s['hours'] as $dns_v4_i => $dns_v4_h ) : ?>
						<li class="flex gap-2.5"><?php dns_v4_the_icon( 'clock', 'mt-0.5 h-4 w-4 shrink-0 ' . ( $dns_v4_i ? 'opacity-0' : 'text-primary' ) ); ?><span><?php echo esc_html( $dns_v4_h ); ?></span></li>
					<?php endforeach; ?>
				</ul>
				<?php if ( $dns_v4_phone ) : ?>
					<a class="mt-5 inline-flex items-center gap-2 text-lg font-semibold text-ink hover:text-primary" href="<?php echo esc_url( dns_v4_tel( $dns_v4_phone ) ); ?>" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-5 w-5 text-primary' ); ?><?php echo esc_html( $dns_v4_phone ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<div class="section">
		<div class="container-x grid gap-12 lg:grid-cols-[minmax(0,1fr)_380px] lg:gap-16">
			<div class="min-w-0">
				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<div class="prose-dns-v4 max-w-[760px] !text-lg [&_p]:text-pretty"><?php the_content(); ?></div>
				<?php else : ?>
					<h2 class="font-display text-3xl text-ink"><?php /* translators: %s: town */ echo esc_html( sprintf( __( 'Why %s families shop with us', 'dns-theme-v4' ), $dns_v4_t['name'] ) ); ?></h2>
					<ul class="m-0 mt-6 grid list-none gap-5 p-0">
						<?php
						$dns_v4_points = array(
							/* translators: %s: town */
							array( 'users', __( 'Buy local', 'dns-theme-v4' ), sprintf( __( 'Support a locally owned business instead of a big-box store — and get a team that knows %s.', 'dns-theme-v4' ), $dns_v4_t['name'] ) ),
							array( 'dollar', __( 'We’ll help with financing', 'dns-theme-v4' ), __( 'Flexible payment plans so the right spa fits your budget.', 'dns-theme-v4' ) ),
							/* translators: %s: town */
							array( 'truck', __( 'Delivery, setup & service', 'dns-theme-v4' ), sprintf( __( 'We deliver and set up your spa in %s, and we’re close by when you need service or water care help.', 'dns-theme-v4' ), $dns_v4_t['name'] ) ),
							array( 'heart', __( 'An investment in your family', 'dns-theme-v4' ), __( 'Warm water, better sleep and more time together — right in your own backyard.', 'dns-theme-v4' ) ),
						);
						foreach ( $dns_v4_points as $dns_v4_i => $dns_v4_p ) :
							?>
							<li class="reveal flex gap-4" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms">
								<span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( $dns_v4_p[0], 'h-5 w-5' ); ?></span>
								<span><span class="block font-semibold text-ink"><?php echo esc_html( $dns_v4_p[1] ); ?></span><span class="text-ink/70"><?php echo esc_html( $dns_v4_p[2] ); ?></span></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( $dns_v4_t['zips'] ) : ?>
					<p class="mt-8 text-sm text-ink/60"><?php /* translators: 1: town, 2: ZIP codes */ echo esc_html( sprintf( __( 'Serving %1$s ZIP codes %2$s.', 'dns-theme-v4' ), $dns_v4_t['name'], $dns_v4_t['zips'] ) ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( $dns_v4_embed ) : ?>
				<aside class="lg:sticky lg:top-[calc(var(--header-h,80px)+1.5rem)] lg:self-start">
					<div class="overflow-hidden rounded-card ring-1 ring-ink/10">
						<iframe class="block aspect-square h-auto w-full" src="<?php echo esc_url( $dns_v4_embed ); ?>" title="<?php echo esc_attr( $dns_v4_map_title ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
					</div>
					<?php if ( $dns_v4_t['map'] ) : ?>
						<a class="btn btn-outline mt-4 w-full" href="<?php echo esc_url( $dns_v4_t['map'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get directions', 'dns-theme-v4' ); ?></a>
					<?php endif; ?>
				</aside>
			<?php endif; ?>
		</div>
	</div>
</article>

<?php if ( $dns_v4_stories ) : ?>
	<section class="section bg-surface">
		<div class="container-x">
			<?php /* translators: %s: town */ dns_v4_section_heading( dns_v4_portfolio_label(), sprintf( __( 'Our customers in %s', 'dns-theme-v4' ), $dns_v4_t['name'] ) ); ?>
			<ul class="m-0 mt-12 grid list-none gap-6 p-0 sm:grid-cols-2 lg:grid-cols-3">
				<?php foreach ( $dns_v4_stories as $dns_v4_m ) : ?>
					<li><?php get_template_part( 'template-parts/portfolio/card', null, array( 'story' => $dns_v4_m, 'variant' => 'photo' ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( $dns_v4_towns ) : ?>
	<section class="section border-t border-ink/10 bg-white">
		<div class="container-x">
			<?php /* translators: %s: showroom name */ dns_v4_section_heading( __( 'Areas we serve', 'dns-theme-v4' ), sprintf( __( 'More towns served by %s', 'dns-theme-v4' ), $dns_v4_s['name'] ) ); ?>
			<ul class="m-0 mt-10 flex list-none flex-wrap justify-center gap-2 p-0">
				<?php foreach ( $dns_v4_towns as $dns_v4_o ) : ?>
					<li><a class="chip bg-surface hover:border-current" href="<?php echo esc_url( $dns_v4_o['url'] ); ?>"><?php echo esc_html( $dns_v4_o['name'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/location/lead',
	null,
	array(
		'source' => 'town',
		/* translators: %s: town */
		'title'  => sprintf( __( 'Get pricing for your %s backyard.', 'dns-theme-v4' ), $dns_v4_t['name'] ),
	)
);
