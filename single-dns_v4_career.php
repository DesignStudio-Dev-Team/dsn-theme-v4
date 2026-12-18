<?php
/**
 * One job opening (/{slug}/{opening}/): the job's facts, its description
 * and how to apply. Google "job posting" data is printed in inc/careers.php.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$dns_v4_job   = dns_v4_career( get_the_ID() );
	$dns_v4_facts = array_filter(
		array(
			'building' => $dns_v4_job['department'],
			'pin'      => trim( $dns_v4_job['place'] . ( $dns_v4_job['remote'] ? ( '' !== $dns_v4_job['place'] ? ' · ' : '' ) . __( 'Work from home', 'dns-theme-v4' ) : '' ) ),
			'clock'    => $dns_v4_job['type_label'],
			'dollar'   => $dns_v4_job['pay'],
		)
	);
	?>
	<article <?php post_class(); ?>>
		<section class="<?php echo esc_attr( dns_v4_banner_class( 'dark' ) ); ?>">
			<?php dns_v4_banner_fx(); ?>
			<div class="pointer-events-none absolute -right-32 -top-40 -z-10 h-[520px] w-[520px] rounded-full bg-[radial-gradient(circle,rgb(var(--c-primary)/.5),transparent_65%)]" aria-hidden="true"></div>
			<div class="container-x py-12 sm:py-16">
				<nav class="text-sm text-white/70" aria-label="<?php esc_attr_e( 'Breadcrumb', 'dns-theme-v4' ); ?>" data-breadcrumb>
					<a class="text-action hover:underline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'dns-theme-v4' ); ?></a><span class="mx-1.5" aria-hidden="true">/</span>
					<a class="text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_CAREER_CPT ) ); ?>"><?php echo esc_html( dns_v4_careers_label() ); ?></a>
				</nav>
				<h1 class="mt-6 max-w-4xl font-display text-4xl leading-[1.05] tracking-tight text-balance sm:text-5xl"><?php the_title(); ?></h1>
				<?php if ( $dns_v4_facts ) : ?>
					<ul class="m-0 mt-5 flex list-none flex-wrap gap-x-6 gap-y-2 p-0 text-[15px] text-white/85">
						<?php foreach ( $dns_v4_facts as $dns_v4_icon => $dns_v4_fact ) : ?>
							<li class="inline-flex items-center gap-2"><?php dns_v4_the_icon( $dns_v4_icon, 'h-4 w-4 text-accent' ); ?><?php echo esc_html( $dns_v4_fact ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</section>

		<div class="section">
			<div class="container-x grid gap-12 lg:grid-cols-[minmax(0,1fr)_340px] lg:gap-16">
				<div class="min-w-0">
					<?php if ( $dns_v4_job['closed'] ) : ?>
						<p class="mb-8 rounded-card bg-surface p-5 text-ink ring-1 ring-ink/10" role="status"><?php esc_html_e( 'This opening is closed. Take a look at what else is open.', 'dns-theme-v4' ); ?></p>
					<?php endif; ?>
					<div class="prose-dns-v4 max-w-[760px] !text-lg [&_p]:text-pretty"><?php the_content(); ?></div>
				</div>
				<div class="min-w-0">
					<div class="rounded-card bg-surface p-6 ring-1 ring-ink/5 lg:sticky lg:top-[calc(var(--header-h,80px)+1.5rem)]">
						<p class="font-display text-2xl text-ink"><?php esc_html_e( 'Interested?', 'dns-theme-v4' ); ?></p>
						<?php if ( $dns_v4_job['closes'] && ! $dns_v4_job['closed'] ) : ?>
							<p class="mt-2 text-sm text-ink/75">
								<?php
								/* translators: %s: last day to apply, e.g. June 30, 2027 */
								echo esc_html( sprintf( __( 'Apply by %s.', 'dns-theme-v4' ), mysql2date( get_option( 'date_format' ), $dns_v4_job['closes'] ) ) );
								?>
							</p>
						<?php endif; ?>
						<?php if ( ! $dns_v4_job['closed'] && '' !== $dns_v4_job['apply'] ) : ?>
							<a class="btn btn-accent mt-5 w-full" href="<?php echo esc_url( $dns_v4_job['apply'], array( 'http', 'https', 'mailto' ) ); ?>"><?php echo esc_html( $dns_v4_job['apply_label'] ); ?></a>
						<?php endif; ?>
						<a class="mt-4 inline-block text-action hover:underline" href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_CAREER_CPT ) ); ?>"><?php esc_html_e( 'See all openings', 'dns-theme-v4' ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
