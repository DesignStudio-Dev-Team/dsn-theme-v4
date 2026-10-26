<?php
/**
 * Sticky mobile action bar: Call · Get price · Visit.
 *
 * Call and Visit only show when the site has a phone number / address; the
 * mobile-bar--{n} class lets the grid fit however many of them are present.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_phone = dns_v4_opt( 'phone' );
$dns_v4_map   = dns_v4_map_url();
$dns_v4_map   = '#' === $dns_v4_map ? '' : $dns_v4_map;
$dns_v4_slots = ( $dns_v4_phone ? 1 : 0 ) + ( $dns_v4_map ? 1 : 0 );
?>
<nav class="mobile-bar mobile-bar--<?php echo (int) $dns_v4_slots; ?> lg:hidden" aria-label="<?php esc_attr_e( 'Quick actions', 'dns-theme-v4' ); ?>" data-mobile-bar>
	<?php if ( $dns_v4_phone ) : ?>
		<a href="<?php echo esc_url( dns_v4_tel() ); ?>" class="mobile-bar__item" data-track="call"><?php dns_v4_the_icon( 'phone' ); ?><span><?php esc_html_e( 'Call', 'dns-theme-v4' ); ?></span></a>
	<?php endif; ?>
	<button type="button" class="mobile-bar__cta" data-quote data-source="mobile-bar"><?php dns_v4_the_icon( 'sparkle' ); ?><span><?php echo esc_html( dns_v4_opt( 'quote_label' ) ); ?></span></button>
	<?php if ( $dns_v4_map ) : ?>
		<a href="<?php echo esc_url( $dns_v4_map ); ?>" target="_blank" rel="noopener" class="mobile-bar__item"><?php dns_v4_the_icon( 'pin' ); ?><span><?php esc_html_e( 'Visit', 'dns-theme-v4' ); ?></span></a>
	<?php endif; ?>
</nav>
