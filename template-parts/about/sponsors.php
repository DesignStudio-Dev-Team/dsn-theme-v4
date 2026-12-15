<?php
/**
 * About Us: sponsorships and community: local causes, teams and events.
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id       = isset( $args['id'] ) ? $args['id'] : 'about-sponsors';
$dns_v4_sponsors = dns_v4_about_rows( 'sponsors', 'name' );
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] bg-white">
	<div class="container-x">
		<?php dns_v4_section_heading( dns_v4_about_title( 'sponsors', __( 'Giving back close to home', 'dns-theme-v4' ) ), (string) dns_v4_about( 'sponsors_text' ) ?: __( 'We live and work here too. These are some of the causes and teams we’re proud to support.', 'dns-theme-v4' ) ); ?>
		<ul class="m-0 mt-12 grid list-none gap-8 p-0 md:grid-cols-2">
			<?php foreach ( $dns_v4_sponsors as $dns_v4_i => $dns_v4_s ) : ?>
				<li class="reveal group" style="--d:<?php echo (int) ( $dns_v4_i % 2 ) * 80; ?>ms">
					<div class="overflow-hidden rounded-card shadow-soft">
						<?php if ( ! empty( $dns_v4_s['image'] ) ) : ?>
							<?php echo dns_v4_img( (int) $dns_v4_s['image'], 'dns-v4-wide', array( 'class' => 'aspect-[16/9] w-full object-cover transition duration-700 group-hover:scale-105', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<span class="grid aspect-[16/9] w-full place-items-center bg-gradient-to-br from-primary to-ink text-white" aria-hidden="true"><?php dns_v4_the_icon( 'heart', 'h-14 w-14', 1.25 ); ?></span>
						<?php endif; ?>
					</div>
					<div class="relative z-10 -mt-14 mx-5 rounded-card bg-white p-6 shadow-lift ring-1 ring-ink/5 transition duration-300 group-hover:-translate-y-1">
						<?php if ( ! empty( $dns_v4_s['what'] ) ) : ?>
							<p class="eyebrow text-primary"><?php echo esc_html( $dns_v4_s['what'] ); ?></p>
						<?php endif; ?>
						<h3 class="mt-1 font-display text-xl text-ink sm:text-2xl"><?php echo esc_html( $dns_v4_s['name'] ); ?></h3>
						<?php if ( ! empty( $dns_v4_s['text'] ) ) : ?>
							<p class="mt-2 text-ink/75 text-pretty"><?php echo esc_html( $dns_v4_s['text'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $dns_v4_s['url'] ) ) : ?>
							<p class="mt-3 text-sm font-semibold"><a class="inline-flex items-center gap-1 text-action hover:underline" href="<?php echo esc_url( $dns_v4_s['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Learn more', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'external', 'h-3.5 w-3.5' ); ?><span class="sr-only"> <?php esc_html_e( '(opens in a new tab)', 'dns-theme-v4' ); ?></span></a></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
