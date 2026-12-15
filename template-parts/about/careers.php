<?php
/**
 * About Us: careers. The newest open jobs when the Careers content type is
 * on, otherwise a short text and a link or email.
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id    = isset( $args['id'] ) ? $args['id'] : 'about-careers';
$dns_v4_jobs  = dns_v4_career_list( 5 );
$dns_v4_total = dns_v4_career_count();
$dns_v4_text  = (string) dns_v4_about( 'careers_text' );
$dns_v4_link  = dns_v4_about_href( (string) dns_v4_about( 'careers_link' ) );
$dns_v4_all   = dns_v4_careers_enabled() ? get_post_type_archive_link( DNS_V4_CAREER_CPT ) : '';
$dns_v4_crew  = dns_v4_about_rows( 'team', 'name' );
$dns_v4_faces = array_slice( array_filter( $dns_v4_crew, function ( $dns_v4_c ) {
	return ! empty( $dns_v4_c['photo'] );
} ), 0, 5 );
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] bg-white">
	<div class="container-x grid items-start gap-10 <?php echo $dns_v4_jobs ? 'lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-16' : ''; ?>">
		<div class="reveal relative overflow-hidden rounded-card bg-primary p-8 <?php echo $dns_v4_jobs ? 'lg:sticky lg:top-[calc(var(--header-h,80px)+var(--about-nav-h,60px)+1.5rem)]' : ''; ?> text-white shadow-lift sm:p-10 <?php echo $dns_v4_jobs ? '' : 'mx-auto max-w-2xl text-center'; ?>">
			<div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-accent/30 blur-3xl" aria-hidden="true"></div>
			<?php if ( $dns_v4_faces ) : ?>
				<ul class="relative m-0 flex list-none p-0 <?php echo $dns_v4_jobs ? '' : 'justify-center'; ?>" aria-hidden="true">
					<?php foreach ( $dns_v4_faces as $dns_v4_f ) : ?>
						<li class="-ml-3 first:ml-0"><?php echo dns_v4_img( (int) $dns_v4_f['photo'], 'thumbnail', array( 'class' => 'h-12 w-12 rounded-full object-cover ring-2 ring-primary', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
					<?php endforeach; ?>
					<?php if ( count( $dns_v4_crew ) > count( $dns_v4_faces ) ) : ?>
						<li class="-ml-3 grid h-12 w-12 place-items-center rounded-full bg-white text-xs font-bold text-primary ring-2 ring-primary">+<?php echo (int) ( count( $dns_v4_crew ) - count( $dns_v4_faces ) ); ?></li>
					<?php endif; ?>
				</ul>
			<?php endif; ?>
			<h2 class="relative mt-5 font-display text-3xl leading-tight tracking-tight text-balance text-white sm:text-4xl"><?php echo esc_html( dns_v4_about_title( 'careers', __( 'Come grow with us', 'dns-theme-v4' ) ) ); ?></h2>
			<?php if ( '' !== $dns_v4_text ) : ?>
				<p class="relative mt-4 text-lg leading-relaxed text-white/85 text-pretty"><?php echo esc_html( $dns_v4_text ); ?></p>
			<?php endif; ?>
			<p class="relative mt-7 flex flex-wrap gap-3 <?php echo $dns_v4_jobs ? '' : 'justify-center'; ?>">
				<?php if ( $dns_v4_all && $dns_v4_total > count( $dns_v4_jobs ) ) : ?>
					<a class="btn btn-accent" href="<?php echo esc_url( $dns_v4_all ); ?>">
						<?php
						/* translators: %d: number of open jobs */
						echo esc_html( sprintf( _n( 'See the %d opening', 'See all %d openings', $dns_v4_total, 'dns-theme-v4' ), $dns_v4_total ) );
						?>
					</a>
				<?php endif; ?>
				<?php if ( '' !== $dns_v4_link ) : ?>
					<a class="btn <?php echo $dns_v4_jobs ? 'btn-ghost-light' : 'btn-accent'; ?>" href="<?php echo esc_url( $dns_v4_link, array( 'http', 'https', 'mailto' ) ); ?>"><?php echo esc_html( $dns_v4_jobs ? __( 'Send us your details', 'dns-theme-v4' ) : __( 'Get in touch', 'dns-theme-v4' ) ); ?></a>
				<?php endif; ?>
			</p>
		</div>
		<?php if ( $dns_v4_jobs ) : ?>
			<ul class="m-0 grid list-none gap-3 p-0">
				<?php foreach ( $dns_v4_jobs as $dns_v4_i => $dns_v4_job ) : ?>
					<li class="reveal" style="--d:<?php echo (int) $dns_v4_i * 60; ?>ms">
						<article class="group relative flex items-center gap-4 rounded-card bg-surface p-5 ring-1 ring-ink/5 transition duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-lift">
							<div class="min-w-0 flex-1">
								<h3 class="font-display text-lg text-ink"><a class="after:absolute after:inset-0" href="<?php echo esc_url( $dns_v4_job['url'] ); ?>"><?php echo esc_html( $dns_v4_job['title'] ); ?></a></h3>
								<p class="mt-0.5 text-sm text-ink/70"><?php echo esc_html( implode( ' · ', array_filter( array( $dns_v4_job['department'], $dns_v4_job['place'], $dns_v4_job['type_label'] ) ) ) ); ?></p>
								<?php if ( ! empty( $dns_v4_job['summary'] ) ) : ?>
									<p class="mt-2 text-sm text-ink/75 text-pretty"><?php echo esc_html( $dns_v4_job['summary'] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $dns_v4_job['pay'] ) ) : ?>
									<p class="mt-2"><span class="inline-flex rounded-full bg-primary/10 px-3 py-1 text-xs font-bold text-primary"><?php echo esc_html( $dns_v4_job['pay'] ); ?></span></p>
								<?php endif; ?>
							</div>
							<?php dns_v4_the_icon( 'arrow', 'h-9 w-9 shrink-0 rounded-full bg-ink/5 p-2 text-ink transition group-hover:translate-x-1 group-hover:bg-accent group-hover:text-on-accent' ); ?>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
