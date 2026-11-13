<?php
/**
 * Showroom page (/{slug}/{showroom}/): hero with the address and the ways
 * to reach us, the dealer's text and photos, a map, hours, the towns this
 * showroom serves, the other showrooms and the lead band.
 *
 * Args: location (dns_v4_location() data).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_l      = $args['location'];
$dns_v4_name   = dns_v4_locations_label();
$dns_v4_phone  = $dns_v4_l['phone'] ? $dns_v4_l['phone'] : dns_v4_opt( 'phone' );
$dns_v4_email  = $dns_v4_l['email'] ? $dns_v4_l['email'] : dns_v4_opt( 'email' );
$dns_v4_towns  = dns_v4_location_towns( $dns_v4_l['id'] );
$dns_v4_others = array_values(
	array_filter(
		dns_v4_showrooms(),
		function ( $s ) use ( $dns_v4_l ) {
			return (int) $s['id'] !== (int) $dns_v4_l['id'];
		}
	)
);
$dns_v4_embed  = dns_v4_location_map_embed( $dns_v4_l );
/* translators: %s: showroom name */
$dns_v4_map_title = sprintf( __( 'Map of %s', 'dns-theme-v4' ), $dns_v4_l['name'] );
?>
<article <?php post_class(); ?>>
	<header class="relative isolate overflow-hidden bg-ink text-white">
		<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[560px] w-[560px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
		<div class="container-x grid items-center gap-10 py-12 sm:py-16 lg:grid-cols-[1.05fr_1fr] lg:gap-16">
			<div>
				<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
					<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
					<a class="text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_LOCATION_CPT ) ); ?>"><?php echo esc_html( $dns_v4_name ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
					<span aria-current="page"><?php echo esc_html( $dns_v4_l['name'] ); ?></span>
				</nav>
				<p class="eyebrow mt-6 text-accent">
					<?php
					echo esc_html(
						$dns_v4_l['place']
							/* translators: %s: city, state */
							? sprintf( __( 'Hot tub showroom in %s', 'dns-theme-v4' ), $dns_v4_l['place'] )
							: __( 'Hot tub showroom', 'dns-theme-v4' )
					);
					?>
				</p>
				<h1 class="mt-3 font-display text-4xl leading-[1.06] tracking-tight text-balance sm:text-5xl lg:text-6xl"><?php echo esc_html( $dns_v4_l['name'] ); ?></h1>
				<?php if ( $dns_v4_l['excerpt'] ) : ?>
					<p class="mt-5 max-w-xl text-lg leading-relaxed text-white/80 text-pretty"><?php echo esc_html( $dns_v4_l['excerpt'] ); ?></p>
				<?php endif; ?>
				<ul class="m-0 mt-7 grid list-none gap-3 p-0 text-[15px] text-white/85 sm:grid-cols-2">
					<?php if ( $dns_v4_l['address'] ) : ?>
						<li class="flex gap-2.5"><?php dns_v4_the_icon( 'pin', 'mt-0.5 h-5 w-5 shrink-0 text-accent' ); ?><span><?php echo esc_html( $dns_v4_l['line1'] ); ?><br><?php echo esc_html( $dns_v4_l['line2'] ); ?></span></li>
					<?php endif; ?>
					<?php if ( $dns_v4_l['hours'] ) : ?>
						<li class="flex gap-2.5"><?php dns_v4_the_icon( 'clock', 'mt-0.5 h-5 w-5 shrink-0 text-accent' ); ?><span><?php echo esc_html( $dns_v4_l['hours'][0] ); ?><?php if ( count( $dns_v4_l['hours'] ) > 1 ) : ?><br><a class="text-action underline-offset-4 hover:underline" href="#hours"><?php esc_html_e( 'All hours', 'dns-theme-v4' ); ?></a><?php endif; ?></span></li>
					<?php endif; ?>
				</ul>
				<div class="mt-8 flex flex-wrap gap-3">
					<?php if ( $dns_v4_l['map'] ) : ?>
						<a class="btn btn-accent btn-lg" href="<?php echo esc_url( $dns_v4_l['map'] ); ?>" target="_blank" rel="noopener"><?php dns_v4_the_icon( 'pin', 'h-5 w-5' ); ?><?php esc_html_e( 'Get directions', 'dns-theme-v4' ); ?></a>
					<?php endif; ?>
					<?php if ( $dns_v4_phone ) : ?>
						<a class="btn btn-ghost-light btn-lg" href="<?php echo esc_url( dns_v4_tel( $dns_v4_phone ) ); ?>" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-5 w-5' ); ?><?php echo esc_html( $dns_v4_phone ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( $dns_v4_l['thumb'] ) : ?>
				<figure class="m-0 overflow-hidden rounded-card shadow-lift ring-4 ring-white/10">
					<?php /* translators: %s: showroom name */ echo dns_v4_img( $dns_v4_l['thumb'], 'large', array( 'class' => 'aspect-[4/3] h-auto w-full object-cover', 'alt' => sprintf( __( 'Inside %s', 'dns-theme-v4' ), $dns_v4_l['name'] ), 'loading' => 'eager', 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</figure>
			<?php elseif ( $dns_v4_embed ) : ?>
				<div class="overflow-hidden rounded-card shadow-lift ring-4 ring-white/10">
					<iframe class="block aspect-[4/3] h-auto w-full" src="<?php echo esc_url( $dns_v4_embed ); ?>" title="<?php echo esc_attr( $dns_v4_map_title ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				</div>
			<?php endif; ?>
		</div>
	</header>

	<div class="section">
		<div class="container-x grid gap-12 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-16">
			<div class="min-w-0">
				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<div class="prose-dns-v4 max-w-[760px] !text-lg [&_p]:text-pretty"><?php the_content(); ?></div>
				<?php else : ?>
					<h2 class="font-display text-3xl text-ink"><?php /* translators: %s: showroom name */ echo esc_html( sprintf( __( 'Welcome to %s', 'dns-theme-v4' ), $dns_v4_l['name'] ) ); ?></h2>
					<p class="mt-4 max-w-[760px] text-lg leading-relaxed text-ink/75"><?php esc_html_e( 'Come sit in the spas, compare models side by side and ask all your questions. We’re a locally owned team, not a big-box store: we’ll help you choose, sort out financing, then deliver, set up and service your spa for years.', 'dns-theme-v4' ); ?></p>
				<?php endif; ?>

				<?php if ( $dns_v4_l['gallery'] ) : ?>
					<h2 class="mb-5 mt-12 font-display text-3xl text-ink"><?php esc_html_e( 'Inside the showroom', 'dns-theme-v4' ); ?></h2>
					<ul class="m-0 grid list-none grid-cols-2 gap-3 p-0 sm:grid-cols-3">
						<?php foreach ( $dns_v4_l['gallery'] as $dns_v4_n => $dns_v4_gid ) : ?>
							<li>
								<a href="<?php echo esc_url( wp_get_attachment_image_url( $dns_v4_gid, 'full' ) ); ?>" class="group block aspect-square overflow-hidden rounded-card bg-surface focus-visible:outline focus-visible:outline-4 focus-visible:outline-offset-2 focus-visible:outline-primary">
									<?php /* translators: 1: photo number, 2: showroom name */ echo dns_v4_img( $dns_v4_gid, 'dns-v4-card', array( 'class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-105', 'alt' => sprintf( __( 'Photo %1$d of %2$s', 'dns-theme-v4' ), $dns_v4_n + 1, $dns_v4_l['name'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<?php if ( $dns_v4_embed && $dns_v4_l['thumb'] ) : ?>
					<h2 class="mb-5 mt-12 font-display text-3xl text-ink"><?php esc_html_e( 'Find us', 'dns-theme-v4' ); ?></h2>
					<div class="overflow-hidden rounded-card ring-1 ring-ink/10">
						<iframe class="block aspect-[16/9] h-auto w-full" src="<?php echo esc_url( $dns_v4_embed ); ?>" title="<?php echo esc_attr( $dns_v4_map_title ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
					</div>
				<?php endif; ?>
			</div>

			<div class="grid content-start gap-5 lg:sticky lg:top-[calc(var(--header-h,80px)+1.5rem)] lg:self-start">
				<div class="rounded-card bg-surface p-6 ring-1 ring-ink/5" id="hours">
					<p class="flex items-center gap-2 font-display text-2xl text-ink"><?php dns_v4_the_icon( 'clock', 'h-5 w-5 text-primary' ); ?><?php esc_html_e( 'Showroom hours', 'dns-theme-v4' ); ?></p>
					<?php if ( $dns_v4_l['hours'] ) : ?>
						<ul class="m-0 mt-4 list-none space-y-1.5 p-0 text-[15px] text-ink/75">
							<?php foreach ( $dns_v4_l['hours'] as $dns_v4_h ) : ?>
								<li><?php echo esc_html( $dns_v4_h ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php else : ?>
						<p class="mt-4 text-[15px] text-ink/75"><?php esc_html_e( 'Call us for today’s hours.', 'dns-theme-v4' ); ?></p>
					<?php endif; ?>
					<div class="mt-5 space-y-2 border-t border-ink/10 pt-5 text-[15px]">
						<?php if ( $dns_v4_phone ) : ?>
							<a class="flex items-center gap-2 font-semibold text-action hover:underline" href="<?php echo esc_url( dns_v4_tel( $dns_v4_phone ) ); ?>" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-4 w-4 text-primary' ); ?><?php echo esc_html( $dns_v4_phone ); ?></a>
						<?php endif; ?>
						<?php if ( $dns_v4_email ) : ?>
							<a class="flex items-center gap-2 text-action hover:underline" href="mailto:<?php echo esc_attr( $dns_v4_email ); ?>"><?php dns_v4_the_icon( 'mail', 'h-4 w-4' ); ?><?php echo esc_html( $dns_v4_email ); ?></a>
						<?php endif; ?>
					</div>
				</div>
				<div class="rounded-card bg-ink p-6 text-white">
					<p class="font-display text-2xl leading-tight"><?php esc_html_e( 'Planning a visit?', 'dns-theme-v4' ); ?></p>
					<p class="mt-2 text-[15px] text-white/75"><?php esc_html_e( 'Tell us what you’re looking for and we’ll have pricing and options ready when you arrive.', 'dns-theme-v4' ); ?></p>
					<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent mt-5 w-full', array( 'source' => 'location' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
		</div>
	</div>
</article>

<?php if ( $dns_v4_towns ) : ?>
	<section class="section border-t border-ink/10 bg-white" id="towns">
		<div class="container-x">
			<?php /* translators: %s: showroom name */ dns_v4_section_heading( __( 'Areas we serve', 'dns-theme-v4' ), sprintf( __( 'Towns served by %s', 'dns-theme-v4' ), $dns_v4_l['name'] ), __( 'We deliver, install and service spas in all of these towns.', 'dns-theme-v4' ) ); ?>
			<ul class="m-0 mt-10 flex list-none flex-wrap justify-center gap-2 p-0">
				<?php foreach ( $dns_v4_towns as $dns_v4_t ) : ?>
					<li><a class="chip bg-surface hover:border-current" href="<?php echo esc_url( $dns_v4_t['url'] ); ?>"><?php echo esc_html( $dns_v4_t['name'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( $dns_v4_others ) : ?>
	<section class="section bg-white <?php echo $dns_v4_towns ? 'pt-0' : 'border-t border-ink/10'; ?>">
		<div class="container-x">
			<?php dns_v4_section_heading( $dns_v4_name, __( 'Our other showrooms', 'dns-theme-v4' ) ); ?>
			<ul class="m-0 mt-12 grid list-none gap-6 p-0 sm:grid-cols-2 lg:grid-cols-3">
				<?php foreach ( array_slice( $dns_v4_others, 0, 3 ) as $dns_v4_i => $dns_v4_s ) : ?>
					<li><?php get_template_part( 'template-parts/location/card', null, array( 'location' => $dns_v4_s, 'i' => $dns_v4_i ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part( 'template-parts/location/lead', null, array( 'source' => 'location' ) );
