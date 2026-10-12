<?php
/**
 * LocalBusiness structured data (helps local search → more showroom visits).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
if ( ! is_front_page() ) {
	return;
}
$dns_v4_logo_id = (int) dns_v4_opt( 'logo_id' );
$dns_v4_schema  = array(
	'@context'  => 'https://schema.org',
	'@type'     => 'Store',
	'name'      => get_bloginfo( 'name' ),
	'url'       => home_url( '/' ),
	'telephone' => dns_v4_opt( 'phone' ),
	'email'     => dns_v4_opt( 'email' ),
	'image'     => $dns_v4_logo_id ? wp_get_attachment_url( $dns_v4_logo_id ) : '',
	'address'   => array(
		'@type'         => 'PostalAddress',
		'streetAddress' => dns_v4_opt( 'address_line1' ),
		'addressLocality' => trim( strtok( (string) dns_v4_opt( 'address_line2' ), ',' ) ),
	),
	'sameAs'    => array_values( dns_v4_socials() ),
);
echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $dns_v4_schema ) ) . '</script>';
