<?php
/**
 * Footer layout: Mega — CTA band, showrooms, link columns.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_locations = dns_v4_locations();
?>
<footer class="site-footer relative overflow-hidden bg-ink text-white">
	<div class="container-x relative">
		<div class="relative -mb-px grid items-center gap-8 border-b border-white/10 py-14 lg:grid-cols-[1.2fr_1fr] lg:py-16">
			<div>
				<p class="eyebrow text-accent"><?php esc_html_e( 'Your backyard retreat starts here', 'dns-theme-v4' ); ?></p>
				<p class="mt-3 font-display text-3xl leading-tight sm:text-4xl lg:text-5xl"><?php esc_html_e( 'Get pricing, promos & a free backyard consult.', 'dns-theme-v4' ); ?></p>
			</div>
			<div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
				<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent btn-lg', array( 'source' => 'footer-cta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( dns_v4_opt( 'phone' ) ) : ?>
					<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="btn btn-ghost-light btn-lg" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-5 w-5' ); ?><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( count( $dns_v4_locations ) > 1 ) : ?>
			<div class="grid gap-4 border-b border-white/10 py-10 sm:grid-cols-2 lg:grid-cols-<?php echo esc_attr( min( 4, count( $dns_v4_locations ) ) ); ?>">
				<?php foreach ( $dns_v4_locations as $dns_v4_loc ) : ?>
					<div class="rounded-card border border-white/10 bg-white/[.03] p-5">
						<p class="font-display text-lg">
							<?php if ( $dns_v4_loc['url'] ) : ?>
								<a class="hover:text-accent hover:underline" href="<?php echo esc_url( $dns_v4_loc['url'] ); ?>"><?php echo esc_html( $dns_v4_loc['name'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $dns_v4_loc['name'] ); ?>
							<?php endif; ?>
						</p>
						<p class="mt-2 text-sm text-white/60"><?php echo esc_html( $dns_v4_loc['line1'] ); ?><br><?php echo esc_html( $dns_v4_loc['line2'] ); ?></p>
						<div class="mt-4 flex flex-wrap gap-4 text-sm font-semibold">
							<?php if ( $dns_v4_loc['phone'] ) : ?>
								<a href="<?php echo esc_url( dns_v4_tel( $dns_v4_loc['phone'] ) ); ?>" class="text-white hover:text-accent" data-track="call"><?php echo esc_html( $dns_v4_loc['phone'] ); ?></a>
							<?php endif; ?>
							<a href="<?php echo esc_url( $dns_v4_loc['map'] ); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-accent hover:text-white"><?php esc_html_e( 'Directions', 'dns-theme-v4' ); ?><?php dns_v4_the_icon( 'arrow', 'h-3.5 w-3.5' ); ?></a>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="py-14">
			<?php get_template_part( 'template-parts/footer/columns' ); ?>
			<?php get_template_part( 'template-parts/footer/bottom' ); ?>
		</div>
	</div>
</footer>
