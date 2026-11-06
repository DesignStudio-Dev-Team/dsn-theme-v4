<?php
/**
 * Shared footer columns (brand, shop, company, visit).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_shop = array();
foreach ( array( 'hot-spring-spas', 'hot-tub-value', 'floor-models', 'spa-water-care', 'pool-water-care', 'hot-spring-spas-accessories' ) as $dns_v4_slug ) {
	$dns_v4_t = function_exists( 'dns_v4_cat' ) ? dns_v4_cat( $dns_v4_slug ) : null;
	if ( $dns_v4_t ) {
		$dns_v4_shop[ html_entity_decode( $dns_v4_t->name ) ] = get_term_link( $dns_v4_t );
	}
}
$dns_v4_blog  = get_option( 'page_for_posts' );
$dns_v4_hours = array_filter( array_map( 'trim', explode( "\n", (string) dns_v4_opt( 'hours' ) ) ) );
?>
<div class="grid gap-12 lg:grid-cols-12">
	<div class="lg:col-span-4">
		<?php dns_v4_logo( 'light' ); ?>
		<?php if ( dns_v4_opt( 'footer_tagline' ) ) : ?>
			<p class="mt-5 max-w-sm leading-relaxed text-white/65"><?php echo esc_html( dns_v4_opt( 'footer_tagline' ) ); ?></p>
		<?php endif; ?>
		<?php if ( dns_v4_socials() ) : ?>
			<ul class="mt-6 flex gap-2">
				<?php foreach ( dns_v4_socials() as $dns_v4_net => $dns_v4_url ) : ?>
					<li><a href="<?php echo esc_url( $dns_v4_url ); ?>" class="grid h-10 w-10 place-items-center rounded-full border border-white/15 text-white/80 transition hover:border-accent hover:bg-accent hover:text-on-accent" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $dns_v4_net ) ); ?>"><?php dns_v4_the_icon( $dns_v4_net, 'h-4 w-4' ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

	<div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-8">
		<div>
			<p class="footer-heading"><?php esc_html_e( 'Shop', 'dns-theme-v4' ); ?></p>
			<ul class="mt-4 space-y-3 text-[15px]">
				<?php dns_v4_menu_links( 'footer-shop', 'footer-link', $dns_v4_shop ); ?>
			</ul>
		</div>
		<div>
			<p class="footer-heading"><?php esc_html_e( 'Help & Info', 'dns-theme-v4' ); ?></p>
			<ul class="mt-4 space-y-3 text-[15px]">
				<?php
				dns_v4_menu_links(
					'footer-quicklinks',
					'footer-link',
					array_filter(
						array(
							__( 'Hot tub finder', 'dns-theme-v4' ) => home_url( '/#finder' ),
							__( 'Financing', 'dns-theme-v4' )      => home_url( '/#financing' ),
							__( 'Blog', 'dns-theme-v4' )           => $dns_v4_blog ? get_permalink( $dns_v4_blog ) : '',
							__( 'My account', 'dns-theme-v4' )     => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : '',
						)
					)
				);
				?>
				<li><a href="#quote" data-quote data-source="footer" class="footer-link"><?php esc_html_e( 'Request a quote', 'dns-theme-v4' ); ?></a></li>
			</ul>
		</div>
		<div class="col-span-2 sm:col-span-1">
			<p class="footer-heading"><?php esc_html_e( 'Visit the showroom', 'dns-theme-v4' ); ?></p>
			<ul class="mt-4 space-y-3 text-[15px] text-white/70">
				<?php if ( dns_v4_opt( 'address_line1' ) ) : ?>
					<li><a href="<?php echo esc_url( dns_v4_map_url() ); ?>" target="_blank" rel="noopener" class="footer-link"><?php echo esc_html( dns_v4_opt( 'address_line1' ) ); ?><br><?php echo esc_html( dns_v4_opt( 'address_line2' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( dns_v4_opt( 'phone' ) ) : ?>
					<li><a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="text-lg font-semibold text-white hover:text-accent" data-track="call"><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( dns_v4_opt( 'email' ) ) : ?>
					<li><a href="mailto:<?php echo esc_attr( dns_v4_opt( 'email' ) ); ?>" class="footer-link"><?php echo esc_html( dns_v4_opt( 'email' ) ); ?></a></li>
				<?php endif; ?>
				<?php foreach ( $dns_v4_hours as $dns_v4_h ) : ?>
					<li class="text-sm"><?php echo esc_html( $dns_v4_h ); ?></li>
				<?php endforeach; ?>
				<?php if ( dns_v4_showrooms() ) : ?>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( DNS_V4_LOCATION_CPT ) ); ?>" class="footer-link inline-flex items-center gap-1.5 font-semibold text-white"><?php /* translators: %s: locations name, e.g. Locations */ echo esc_html( sprintf( __( 'All %s', 'dns-theme-v4' ), dns_v4_locations_label() ) ); ?><?php dns_v4_the_icon( 'arrow', 'h-3.5 w-3.5' ); ?></a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
</div>
