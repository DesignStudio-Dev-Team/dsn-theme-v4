<?php
/**
 * About Us: the customer-support promise, with phone and quote buttons.
 *
 * $args: id (string) block anchor.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id    = isset( $args['id'] ) ? $args['id'] : 'about-support';
$dns_v4_items = dns_v4_about_rows( 'support', 'title' );
$dns_v4_phone = (string) dns_v4_opt( 'phone' );
?>
<section id="<?php echo esc_attr( $dns_v4_id ); ?>" class="section scroll-mt-[calc(var(--header-h,80px)+5.5rem)] bg-primary text-white">
	<div class="container-x">
		<?php dns_v4_section_heading( dns_v4_about_title( 'support', __( 'We’re here long after the sale', 'dns-theme-v4' ) ), (string) dns_v4_about( 'support_text' ) ?: __( 'Questions, service or a little advice: our local team is happy to help, for as long as you own your spa.', 'dns-theme-v4' ), 'center', true ); ?>
		<?php if ( $dns_v4_items ) : ?>
			<ul class="m-0 mt-12 grid list-none gap-5 p-0 sm:grid-cols-2 <?php echo count( $dns_v4_items ) >= 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3'; ?>">
				<?php foreach ( $dns_v4_items as $dns_v4_i => $dns_v4_item ) : ?>
					<li class="reveal group rounded-card bg-white/10 p-6 ring-1 ring-white/20 transition duration-300 hover:-translate-y-1.5 hover:bg-white/[.16]" style="--d:<?php echo (int) $dns_v4_i * 80; ?>ms">
						<span class="grid h-14 w-14 place-items-center rounded-full bg-white text-primary shadow-soft transition duration-500 group-hover:-rotate-12 group-hover:scale-110" aria-hidden="true"><?php dns_v4_the_icon( ! empty( $dns_v4_item['icon'] ) ? $dns_v4_item['icon'] : 'shield', 'h-6 w-6' ); ?></span>
						<h3 class="mt-4 font-display text-xl text-white"><?php echo esc_html( $dns_v4_item['title'] ); ?></h3>
						<?php if ( ! empty( $dns_v4_item['text'] ) ) : ?>
							<p class="mt-2 text-sm text-white/85 text-pretty"><?php echo esc_html( $dns_v4_item['text'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( dns_v4_about_on( 'support_cta' ) && ( '' !== $dns_v4_phone || '' !== dns_v4_form_for( 'slideout' ) ) ) : ?>
			<p class="mt-10 flex flex-wrap justify-center gap-3">
				<?php if ( '' !== dns_v4_form_for( 'slideout' ) ) : ?>
					<?php echo dns_v4_quote_button( '', 'btn btn-accent btn-lg', array( 'source' => 'about-support' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
				<?php if ( '' !== $dns_v4_phone ) : ?>
					<a class="btn btn-ghost-light btn-lg" href="<?php echo esc_url( dns_v4_tel() ); ?>" data-track="call"><?php dns_v4_the_icon( 'phone', 'h-5 w-5' ); ?><?php echo esc_html( $dns_v4_phone ); ?></a>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</section>
