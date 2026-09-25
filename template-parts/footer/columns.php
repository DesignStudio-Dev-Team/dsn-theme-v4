<?php
/**
 * Shared footer columns (brand, shop, company, visit).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

$lumina_shop = array();
foreach ( array( 'hot-spring-spas', 'hot-tub-value', 'floor-models', 'spa-water-care', 'pool-water-care', 'hot-spring-spas-accessories' ) as $lumina_slug ) {
	$lumina_t = function_exists( 'lumina_cat' ) ? lumina_cat( $lumina_slug ) : null;
	if ( $lumina_t ) {
		$lumina_shop[ html_entity_decode( $lumina_t->name ) ] = get_term_link( $lumina_t );
	}
}
$lumina_blog  = get_option( 'page_for_posts' );
$lumina_hours = array_filter( array_map( 'trim', explode( "\n", (string) lumina_opt( 'hours' ) ) ) );
?>
<div class="grid gap-12 lg:grid-cols-12">
	<div class="lg:col-span-4">
		<?php lumina_logo( 'light' ); ?>
		<?php if ( lumina_opt( 'footer_tagline' ) ) : ?>
			<p class="mt-5 max-w-sm leading-relaxed text-white/65"><?php echo esc_html( lumina_opt( 'footer_tagline' ) ); ?></p>
		<?php endif; ?>
		<?php if ( lumina_socials() ) : ?>
			<ul class="mt-6 flex gap-2">
				<?php foreach ( lumina_socials() as $lumina_net => $lumina_url ) : ?>
					<li><a href="<?php echo esc_url( $lumina_url ); ?>" class="grid h-10 w-10 place-items-center rounded-full border border-white/15 text-white/80 transition hover:border-accent hover:bg-accent hover:text-on-accent" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $lumina_net ) ); ?>"><?php lumina_the_icon( $lumina_net, 'h-4 w-4' ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

	<div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-8">
		<div>
			<p class="footer-heading"><?php esc_html_e( 'Shop', 'lumina' ); ?></p>
			<ul class="mt-4 space-y-3 text-[15px]">
				<?php lumina_menu_links( 'footer-shop', 'footer-link', $lumina_shop ); ?>
			</ul>
		</div>
		<div>
			<p class="footer-heading"><?php esc_html_e( 'Help & Info', 'lumina' ); ?></p>
			<ul class="mt-4 space-y-3 text-[15px]">
				<?php
				lumina_menu_links(
					'footer-quicklinks',
					'footer-link',
					array_filter(
						array(
							__( 'Hot tub finder', 'lumina' ) => home_url( '/#finder' ),
							__( 'Financing', 'lumina' )      => home_url( '/#financing' ),
							__( 'Journal', 'lumina' )        => $lumina_blog ? get_permalink( $lumina_blog ) : '',
							__( 'My account', 'lumina' )     => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : '',
						)
					)
				);
				?>
				<li><a href="#quote" data-quote data-source="footer" class="footer-link"><?php esc_html_e( 'Request a quote', 'lumina' ); ?></a></li>
			</ul>
		</div>
		<div class="col-span-2 sm:col-span-1">
			<p class="footer-heading"><?php esc_html_e( 'Visit the showroom', 'lumina' ); ?></p>
			<ul class="mt-4 space-y-3 text-[15px] text-white/70">
				<?php if ( lumina_opt( 'address_line1' ) ) : ?>
					<li><a href="<?php echo esc_url( lumina_map_url() ); ?>" target="_blank" rel="noopener" class="footer-link"><?php echo esc_html( lumina_opt( 'address_line1' ) ); ?><br><?php echo esc_html( lumina_opt( 'address_line2' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( lumina_opt( 'phone' ) ) : ?>
					<li><a href="<?php echo esc_url( lumina_tel() ); ?>" class="text-lg font-semibold text-white hover:text-accent" data-track="call"><?php echo esc_html( lumina_opt( 'phone' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( lumina_opt( 'email' ) ) : ?>
					<li><a href="mailto:<?php echo esc_attr( lumina_opt( 'email' ) ); ?>" class="footer-link"><?php echo esc_html( lumina_opt( 'email' ) ); ?></a></li>
				<?php endif; ?>
				<?php foreach ( $lumina_hours as $lumina_h ) : ?>
					<li class="text-sm"><?php echo esc_html( $lumina_h ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</div>
