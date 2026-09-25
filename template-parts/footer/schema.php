<?php
/**
 * LocalBusiness structured data (helps local search → more showroom visits).
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
if ( ! is_front_page() ) {
	return;
}
$lumina_logo_id = (int) lumina_opt( 'logo_id' );
$lumina_schema  = array(
	'@context'  => 'https://schema.org',
	'@type'     => 'Store',
	'name'      => get_bloginfo( 'name' ),
	'url'       => home_url( '/' ),
	'telephone' => lumina_opt( 'phone' ),
	'email'     => lumina_opt( 'email' ),
	'image'     => $lumina_logo_id ? wp_get_attachment_url( $lumina_logo_id ) : '',
	'address'   => array(
		'@type'         => 'PostalAddress',
		'streetAddress' => lumina_opt( 'address_line1' ),
		'addressLocality' => trim( strtok( (string) lumina_opt( 'address_line2' ), ',' ) ),
	),
	'sameAs'    => array_values( lumina_socials() ),
);
echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $lumina_schema ) ) . '</script>';
