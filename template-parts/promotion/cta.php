<?php
/**
 * A promotion's buttons: the main one (its own link; else scrolls to the
 * promotion's form; else opens the quote form with the promotion filled in)
 * and the optional second one.
 *
 * Args: promo (dns_v4_promotion() data), size ('' or 'btn-lg'), second (also print the second button).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_p    = isset( $args['promo'] ) ? $args['promo'] : null;
$dns_v4_size = isset( $args['size'] ) ? (string) $args['size'] : '';
if ( ! $dns_v4_p ) {
	return;
}
$dns_v4_class = trim( 'btn btn-accent ' . $dns_v4_size );
if ( '' === $dns_v4_p['cta_link'] && $dns_v4_p['form_jump'] ) {
	// The promotion has its own form: go to it (on its page, or from a card).
	$dns_v4_here = is_singular( DNS_V4_PROMO_CPT ) && (int) get_queried_object_id() === (int) $dns_v4_p['id'];
	echo '<a href="' . esc_url( ( $dns_v4_here ? '' : $dns_v4_p['url'] ) . '#promo-form' ) . '" class="' . esc_attr( $dns_v4_class ) . '">' . esc_html( $dns_v4_p['cta_text'] ) . '</a>';
} elseif ( '' === $dns_v4_p['cta_link'] || '#quote' === $dns_v4_p['cta_link'] ) {
	echo dns_v4_quote_button( $dns_v4_p['cta_text'], $dns_v4_class, dns_v4_promotion_quote_data( $dns_v4_p ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
} else {
	echo '<a href="' . esc_url( $dns_v4_p['cta_link'] ) . '" class="' . esc_attr( $dns_v4_class ) . '">' . esc_html( $dns_v4_p['cta_text'] ) . '</a>';
}
if ( ! empty( $args['second'] ) && $dns_v4_p['cta2_text'] && $dns_v4_p['cta2_link'] ) {
	echo '<a href="' . esc_url( $dns_v4_p['cta2_link'] ) . '" class="' . esc_attr( trim( 'btn ' . ( $dns_v4_p['dark'] ? 'btn-ghost-light' : 'btn-outline' ) . ' ' . $dns_v4_size ) ) . '">' . esc_html( $dns_v4_p['cta2_text'] ) . '</a>';
}
