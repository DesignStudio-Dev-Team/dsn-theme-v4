<?php
/**
 * About Us: the team. Everyone is in the page; when people are given
 * groups (a department or a showroom), visitors can filter by group
 * (assets/js/about.js shows the filter buttons).
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id     = isset( $args['id'] ) ? $args['id'] : 'about-team';
$dns_v4_people = dns_v4_about_rows( 'team', 'name' );
$dns_v4_groups = array();
foreach ( $dns_v4_people as $dns_v4_p ) {
	if ( ! empty( $dns_v4_p['group'] ) ) {
		$dns_v4_groups[ sanitize_title( $dns_v4_p['group'] ) ] = $dns_v4_p['group'];
	}
}
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] bg-white" data-team>
	<div class="container-x">
		<?php dns_v4_section_heading( dns_v4_about_title( 'team', __( 'The people behind the name', 'dns-theme-v4' ) ), (string) dns_v4_about( 'team_text' ) ?: __( 'Friendly, local and glad to help.', 'dns-theme-v4' ) ); ?>

		<?php if ( count( $dns_v4_groups ) > 1 ) : ?>
			<div class="mt-10 flex flex-wrap justify-center gap-2" role="group" aria-label="<?php esc_attr_e( 'Filter the team', 'dns-theme-v4' ); ?>" data-team-filters hidden>
				<button type="button" class="chip chip--active" data-team-filter="" aria-pressed="true"><?php esc_html_e( 'Everyone', 'dns-theme-v4' ); ?></button>
				<?php foreach ( $dns_v4_groups as $dns_v4_slug => $dns_v4_label ) : ?>
					<button type="button" class="chip bg-white" data-team-filter="<?php echo esc_attr( $dns_v4_slug ); ?>" aria-pressed="false"><?php echo esc_html( $dns_v4_label ); ?></button>
				<?php endforeach; ?>
			</div>
			<p class="sr-only" role="status" aria-live="polite" data-team-status></p>
		<?php endif; ?>

		<ul class="m-0 mt-12 grid list-none gap-x-6 gap-y-10 p-0 grid-cols-2 sm:grid-cols-3 <?php echo count( $dns_v4_people ) <= 4 ? 'max-w-3xl lg:grid-cols-4' : ( 5 === count( $dns_v4_people ) ? 'lg:grid-cols-5' : 'lg:grid-cols-6' ); ?> mx-auto" data-team-list>
			<?php foreach ( $dns_v4_people as $dns_v4_i => $dns_v4_p ) : ?>
				<?php $dns_v4_link = isset( $dns_v4_p['link'] ) ? $dns_v4_p['link'] : ''; ?>
				<li class="reveal group relative" style="--d:<?php echo (int) ( $dns_v4_i % 4 ) * 80; ?>ms" data-team-group="<?php echo esc_attr( ! empty( $dns_v4_p['group'] ) ? sanitize_title( $dns_v4_p['group'] ) : '' ); ?>">
					<div class="relative overflow-hidden rounded-card shadow-soft ring-1 ring-ink/5 transition duration-300 group-hover:-translate-y-1.5 group-hover:shadow-lift">
						<?php if ( ! empty( $dns_v4_p['photo'] ) ) : ?>
							<?php echo dns_v4_img( (int) $dns_v4_p['photo'], 'dns-v4-card', array( 'class' => 'aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-105', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<div class="grid aspect-[4/5] w-full place-items-center bg-gradient-to-br from-primary to-ink font-display text-6xl text-white" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $dns_v4_p['name'], 0, 1 ) ) ); ?></div>
						<?php endif; ?>
						<?php if ( ! empty( $dns_v4_p['group'] ) && count( $dns_v4_groups ) > 1 ) : ?>
							<span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-ink shadow-soft"><?php echo esc_html( $dns_v4_p['group'] ); ?></span>
						<?php endif; ?>
					</div>
					<h3 class="mt-3 font-display text-lg text-ink"><?php echo esc_html( $dns_v4_p['name'] ); ?></h3>
					<?php if ( ! empty( $dns_v4_p['role'] ) ) : ?>
						<p class="mt-0.5 text-sm font-semibold text-primary"><?php echo esc_html( $dns_v4_p['role'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $dns_v4_p['bio'] ) ) : ?>
						<?php // On wide screens the bio slides up over the photo; on a phone it is plain text under the name. ?>
						<p class="mt-2 text-sm text-ink/75 text-pretty lg:pointer-events-none lg:absolute lg:inset-x-0 lg:top-0 lg:mt-0 lg:flex lg:aspect-[4/5] lg:translate-y-3 lg:items-end lg:rounded-card lg:bg-gradient-to-t lg:from-ink/95 lg:via-ink/70 lg:to-transparent lg:p-3 lg:text-xs lg:leading-snug lg:text-white lg:opacity-0 lg:transition lg:duration-300 lg:group-hover:translate-y-0 lg:group-hover:opacity-100 lg:group-focus-within:translate-y-0 lg:group-focus-within:opacity-100"><?php echo esc_html( $dns_v4_p['bio'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $dns_v4_link ) : ?>
						<p class="mt-2 text-sm"><a class="inline-flex items-center gap-1.5 text-action hover:underline" href="<?php echo esc_url( $dns_v4_link ); ?>" target="_blank" rel="noopener"><?php dns_v4_the_icon( 'linkedin', 'h-4 w-4' ); ?><?php
							/* translators: %s: person's name */
							echo esc_html( sprintf( __( 'Connect with %s', 'dns-theme-v4' ), $dns_v4_p['name'] ) );
						?><span class="sr-only"> <?php esc_html_e( '(opens in a new tab)', 'dns-theme-v4' ); ?></span></a></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
