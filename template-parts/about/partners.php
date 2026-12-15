<?php
/**
 * About Us: local partners (electricians, deck builders, landscapers …).
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id       = isset( $args['id'] ) ? $args['id'] : 'about-partners';
$dns_v4_partners = dns_v4_about_rows( 'partners', 'name' );
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] bg-surface">
	<div class="container-x">
		<?php dns_v4_section_heading( dns_v4_about_title( 'partners', __( 'Better together: the local pros we work with', 'dns-theme-v4' ) ), (string) dns_v4_about( 'partners_text' ) ?: __( 'A great backyard takes more than a hot tub. These neighbours help us do it right.', 'dns-theme-v4' ) ); ?>
		<ul class="m-0 mt-12 grid list-none gap-6 p-0 sm:grid-cols-2 <?php echo 4 === count( $dns_v4_partners ) ? 'lg:grid-cols-4' : 'lg:grid-cols-3'; ?>">
			<?php foreach ( $dns_v4_partners as $dns_v4_i => $dns_v4_p ) : ?>
				<li class="reveal group relative flex flex-col overflow-hidden rounded-card bg-white shadow-soft ring-1 ring-ink/5 transition duration-300 hover:-translate-y-1.5 hover:shadow-lift" style="--d:<?php echo (int) ( $dns_v4_i % 4 ) * 80; ?>ms">
					<div class="grid aspect-[16/10] place-items-center bg-gradient-to-br from-primary/10 to-accent/10 p-5">
						<?php if ( ! empty( $dns_v4_p['logo'] ) ) : ?>
							<?php echo dns_v4_img( (int) $dns_v4_p['logo'], 'medium', array( 'class' => 'h-full max-h-36 w-auto rounded-card bg-white object-contain p-2 shadow-soft transition duration-500 group-hover:scale-105 group-hover:-rotate-2', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<span class="grid h-20 w-20 place-items-center rounded-card bg-primary font-display text-4xl text-white transition duration-500 group-hover:scale-105" aria-hidden="true"><?php echo esc_html( mb_strtoupper( mb_substr( $dns_v4_p['name'], 0, 1 ) ) ); ?></span>
						<?php endif; ?>
					</div>
					<div class="flex flex-1 flex-col p-6">
						<?php if ( ! empty( $dns_v4_p['what'] ) ) : ?>
							<p class="eyebrow text-primary"><?php echo esc_html( $dns_v4_p['what'] ); ?></p>
						<?php endif; ?>
						<h3 class="mt-1 font-display text-xl text-ink"><?php echo esc_html( $dns_v4_p['name'] ); ?></h3>
						<?php if ( ! empty( $dns_v4_p['text'] ) ) : ?>
							<p class="mt-2 text-sm text-ink/75 text-pretty"><?php echo esc_html( $dns_v4_p['text'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $dns_v4_p['url'] ) ) : ?>
							<p class="mt-auto pt-4 text-sm font-semibold"><a class="inline-flex items-center gap-1 text-action hover:underline" href="<?php echo esc_url( $dns_v4_p['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Visit website', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'external', 'h-3.5 w-3.5' ); ?><span class="sr-only"> <?php esc_html_e( '(opens in a new tab)', 'dns-theme-v4' ); ?></span></a></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
