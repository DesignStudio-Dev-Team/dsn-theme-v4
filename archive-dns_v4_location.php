<?php
/**
 * Locations page (/{slug}/): every showroom as a card, every town served
 * (grouped by the showroom that serves it), and the lead band.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

$dns_v4_showrooms = dns_v4_showrooms();
$dns_v4_groups    = array();
$dns_v4_town_n    = 0;
foreach ( $dns_v4_showrooms as $dns_v4_s ) {
	$dns_v4_t = dns_v4_location_towns( $dns_v4_s['id'] );
	if ( $dns_v4_t ) {
		$dns_v4_groups[] = array(
			'showroom' => $dns_v4_s,
			'towns'    => $dns_v4_t,
		);
		$dns_v4_town_n  += count( $dns_v4_t );
	}
}
$dns_v4_name = dns_v4_locations_label();
?>
<section class="relative isolate overflow-hidden bg-ink text-white">
	<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
	<div class="container-x py-14 sm:py-20">
		<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
			<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a>
			<span class="mx-1.5" aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( $dns_v4_name ); ?></span>
		</nav>
		<p class="eyebrow mt-6 text-accent"><?php esc_html_e( 'Visit us', 'dns-theme-v4' ); ?></p>
		<h1 class="mt-3 max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-balance sm:text-5xl lg:text-6xl"><?php echo esc_html( $dns_v4_name ); ?></h1>
		<?php if ( dns_v4_opt( 'locations_intro' ) ) : ?>
			<p class="mt-5 max-w-2xl text-lg leading-relaxed text-white/80 text-pretty"><?php echo esc_html( dns_v4_opt( 'locations_intro' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $dns_v4_showrooms ) : ?>
			<ul class="m-0 mt-8 flex list-none flex-wrap gap-x-8 gap-y-3 p-0 text-white/85">
				<li class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'pin', 'h-5 w-5 text-accent' ); ?><?php /* translators: %d: number of showrooms */ echo esc_html( sprintf( _n( '%d showroom', '%d showrooms', count( $dns_v4_showrooms ), 'dns-theme-v4' ), count( $dns_v4_showrooms ) ) ); ?></li>
				<?php if ( $dns_v4_town_n ) : ?>
					<li class="inline-flex items-center gap-2"><?php dns_v4_the_icon( 'truck', 'h-5 w-5 text-accent' ); ?><?php /* translators: %d: number of towns */ echo esc_html( sprintf( _n( 'Serving %d nearby town', 'Serving %d nearby towns', $dns_v4_town_n, 'dns-theme-v4' ), $dns_v4_town_n ) ); ?></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
		<div class="mt-8 flex flex-wrap gap-3">
			<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent btn-lg', array( 'source' => 'locations' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( dns_v4_opt( 'phone' ) ) : ?>
				<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-ghost-light btn-lg" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-5 w-5' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="section bg-white">
	<div class="container-x">
		<?php if ( $dns_v4_showrooms ) : ?>
			<?php dns_v4_section_heading( __( 'Showrooms', 'dns-theme-v4' ), __( 'Come sit in the spas and talk to our team.', 'dns-theme-v4' ) ); ?>
			<ul class="m-0 mt-12 grid list-none gap-6 p-0 <?php echo esc_attr( dns_v4_grid_class( 'locations' ) ); ?>">
				<?php foreach ( $dns_v4_showrooms as $dns_v4_i => $dns_v4_s ) : ?>
					<li><?php get_template_part( 'template-parts/location/card', null, array( 'location' => $dns_v4_s, 'i' => $dns_v4_i ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<div class="mx-auto max-w-xl rounded-card bg-surface p-10 text-center">
				<?php dns_v4_the_icon( 'pin', 'mx-auto h-10 w-10 text-primary' ); ?>
				<p class="mt-4 font-display text-2xl text-ink"><?php esc_html_e( 'Our showroom details are on the way.', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 text-ink/65"><?php esc_html_e( 'Call us or send a message and we’ll help you right away.', 'dns-theme-v4' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php if ( $dns_v4_groups ) : ?>
	<section class="section border-t border-ink/10 bg-white" id="towns">
		<div class="container-x">
			<?php dns_v4_section_heading( __( 'Areas we serve', 'dns-theme-v4' ), __( 'Close to home, wherever home is.', 'dns-theme-v4' ), __( 'We deliver, install and service spas in all of these towns. Pick yours to see your nearest showroom and how to get there.', 'dns-theme-v4' ) ); ?>
			<div class="mt-12 grid gap-10 <?php echo count( $dns_v4_groups ) > 1 ? 'md:grid-cols-2' : ''; ?>">
				<?php foreach ( $dns_v4_groups as $dns_v4_g ) : ?>
					<div class="reveal">
						<h3 class="flex items-center gap-2 font-display text-xl text-ink">
							<?php dns_v4_the_icon( 'pin', 'h-5 w-5 text-primary' ); ?>
							<?php /* translators: %s: showroom name */ echo esc_html( sprintf( __( 'Served by %s', 'dns-theme-v4' ), $dns_v4_g['showroom']['name'] ) ); ?>
						</h3>
						<ul class="m-0 mt-4 flex list-none flex-wrap gap-2 p-0">
							<?php foreach ( $dns_v4_g['towns'] as $dns_v4_t ) : ?>
								<li><a class="chip bg-surface hover:border-current" href="<?php echo esc_url( $dns_v4_t['url'] ); ?>"><?php echo esc_html( $dns_v4_t['name'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part( 'template-parts/location/lead', null, array( 'source' => 'locations' ) );
get_footer();
