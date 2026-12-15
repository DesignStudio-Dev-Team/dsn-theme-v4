<?php
/**
 * Forms: the theme draws no forms of its own. Every form on the site is a
 * form shortcode (Gravity Forms or any other form plugin) chosen under
 * Theme Settings → Forms & Pop-ups:
 *
 * - Slide-out form: opens from every "Explore My Options" button.
 * - Pop-up form: the exit-intent offer.
 * - Hero form: opens in the Cinematic hero's panel, or beside the Split hero (blank = the page form).
 * - Page form: banners, FAQ and footer bands, location pages and lead
 *   pages (a promotion or a page can use its own instead).
 *
 * Without a form chosen, the place shows a short "Talk to our team" block (the
 * phone number, the quote button and, if chosen, its own form), so nothing is
 * ever left empty. The email address is never printed on the site, so it can't
 * be harvested for spam. A form can only be on a page once (duplicate
 * form IDs break forms): the second place that asks for the same shortcode
 * gets the note with an "Explore My Options" button instead, so use a
 * different form for each place.
 *
 * Which product, page or interest a visitor came from is filled in by
 * assets/js/app.js into fields that carry these CSS classes (Gravity Forms:
 * field → Appearance → Custom CSS Class): dns-v4-product, dns-v4-source,
 * dns-v4-interest, dns-v4-notes, dns-v4-utm and dns-v4-referrer.
 *
 * A form can also recommend products (the Hot Tub Finder as a Gravity Form):
 * give a Radio / Drop Down field the class dns-v4-pick-collection or
 * dns-v4-pick-tier, with each choice's value a product category slug; once
 * answered, the matching models are looked up when the form is sent
 * (assets/js/app.js, uses dns-v4/v1/recommend): they show under the
 * confirmation message and their names go into a hidden field with the class
 * dns-v4-recs. The class gfn-auto on a single-choice question moves a
 * multi-page form on to the next step when it is answered.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * A form shortcode as entered: one or more [shortcodes] only, no HTML.
 *
 * @param string $value Entered value.
 * @return string '' when it isn't a shortcode.
 */
function dns_v4_clean_shortcode( $value ) {
	$value = trim( mb_substr( sanitize_textarea_field( (string) $value ), 0, 1000 ) );
	return preg_match( '/^\[[A-Za-z0-9_-]+[\s\]]/', $value ) ? $value : '';
}

/**
 * The form shortcode chosen for a place.
 *
 * @param string $place 'slideout', 'popup', 'hero', 'page', 'quiz' (hot tub finder, before the matches) or 'talk' (the “Talk to our team” block).
 * @return string '' when none is set.
 */
function dns_v4_form_for( $place ) {
	$keys = array(
		'slideout' => 'form_slideout',
		'popup'    => 'form_popup',
		'hero'     => 'form_hero',
		'page'     => 'form_default',
		'talk'     => 'form_talk',
		'quiz'     => 'quiz_form',
	);
	$code = isset( $keys[ $place ] ) ? dns_v4_clean_shortcode( dns_v4_opt( $keys[ $place ] ) ) : '';
	// The hero form falls back to the page form.
	return ( '' === $code && 'hero' === $place ) ? dns_v4_form_for( 'page' ) : $code;
}

/**
 * Draw a form.
 *
 * @param array $args {
 *   @type string $place 'slideout', 'popup', 'hero' or 'page' (default).
 *   @type string $form  A form shortcode to use instead of the place's own.
 *   @type bool   $inline Lead bands (Promotions, Locations): with no page form set, show the
 *                        slide-out's own form right there, so the visitor never meets a band
 *                        with no form. Only a natively drawn Gravity Form can be on a page twice.
 * }
 */
function dns_v4_form( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'place'  => 'page',
			'form'   => '',
			'inline' => false,
		)
	);
	$place = in_array( $args['place'], array( 'slideout', 'popup', 'hero', 'page' ), true ) ? $args['place'] : 'page';
	$code  = dns_v4_clean_shortcode( $args['form'] );
	$code  = '' !== $code ? $code : dns_v4_form_for( $place );
	$html  = dns_v4_form_once( $code );
	if ( '' === $html && '' === $code && 'page' === $place && $args['inline'] ) {
		$slide = dns_v4_form_for( 'slideout' );
		$html  = ( '' !== $slide && dns_v4_form_is_native( $slide ) ) ? (string) do_shortcode( $slide ) : '';
	}
	if ( '' !== $html ) {
		echo '<div class="dns-v4-gf dns-v4-form" data-form-place="' . esc_attr( $place ) . '">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcode's own output.
		return;
	}
	dns_v4_form_fallback( $place );
}

/**
 * Is this shortcode a Gravity Form the theme draws itself (no jQuery)? Such a form can be on a
 * page more than once: every copy gets its own element IDs.
 *
 * @param string $code Cleaned form shortcode.
 * @return bool
 */
function dns_v4_form_is_native( $code ) {
	if ( ! class_exists( 'GFAPI' ) || ! dns_v4_opt( 'gf_native' ) || ! preg_match( '/^\[gravityform\s[^\]]*\bid=["\']?(\d+)/', $code, $m ) ) {
		return false;
	}
	$form = GFAPI::get_form( (int) $m[1] );
	return $form && ! empty( $form['is_active'] ) && '' === dns_v4_gf_unsupported_reason( $form );
}

/**
 * A form shortcode's output, but only the first time per page: the same form
 * twice would repeat its IDs and break it.
 *
 * @param string $code Cleaned form shortcode.
 * @return string '' when there is none or it was already drawn.
 */
function dns_v4_form_once( $code ) {
	static $drawn = array();
	if ( '' === $code ) {
		return '';
	}
	// A form the theme draws itself gives every copy its own element IDs, so it may repeat
	// (e.g. the same form in the page's call to action and in the slide-out).
	if ( isset( $drawn[ $code ] ) && ! dns_v4_form_is_native( $code ) ) {
		return '';
	}
	$drawn[ $code ] = true;
	return (string) do_shortcode( $code );
}

/**
 * What a place shows without its own form: how to reach the team, and (when
 * the slide-out has a form) a button that opens it.
 *
 * @param string $place Place that asked.
 */
function dns_v4_form_fallback( $place = 'page' ) {
	$phone = (string) dns_v4_opt( 'phone' );
	$quote = 'slideout' !== $place && '' !== dns_v4_form_for( 'slideout' );
	// The block's own form (Theme Settings → Forms & Pop-ups), once per page; never inside the slide-out.
	$talk  = 'slideout' !== $place ? dns_v4_form_once( dns_v4_form_for( 'talk' ) ) : '';
	if ( '' === $phone && ! $quote && '' === $talk ) {
		return;
	}
	echo '<div class="rounded-card bg-surface p-6 text-center ring-1 ring-ink/5" data-form-place="' . esc_attr( $place ) . '">';
	echo '<p class="font-display text-xl text-ink">' . esc_html__( 'Talk to our team', 'dns-theme-v4' ) . '</p>';
	echo '<p class="mt-1 text-sm text-ink/70">' . esc_html__( 'We’ll help you find the right fit, and with financing.', 'dns-theme-v4' ) . '</p>';
	if ( '' !== $talk ) {
		echo '<div class="dns-v4-gf dns-v4-form mt-5 text-left" data-form-place="talk">' . $talk . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcode's own output.
	}
	if ( $quote || '' !== $phone ) {
		echo '<div class="mt-4 flex flex-wrap justify-center gap-3">';
		if ( $quote ) {
			echo dns_v4_quote_button( '', 'btn btn-accent', array( 'source' => 'form-fallback' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( '' !== $phone ) {
			echo '<a class="btn ' . ( $quote ? 'btn-outline' : 'btn-accent' ) . '" href="' . esc_url( dns_v4_tel() ) . '" data-track="call">' . esc_html( $phone ) . '</a>';
		}
		echo '</div>';
	}
	echo '</div>';
}

// Sites that used Gravity Forms for the quote form keep it: its shortcode
// becomes the slide-out form (once). Page sections start without a form, so the
// same form isn't drawn twice on a page.
add_action(
	'init',
	function () {
		if ( get_option( 'dns_v4_forms_migrated' ) ) {
			return;
		}
		update_option( 'dns_v4_forms_migrated', DNS_V4_VERSION, false );
		$saved = get_option( 'dns_v4_options', array() );
		$saved = is_array( $saved ) ? $saved : array();
		$code  = dns_v4_clean_shortcode( isset( $saved['gravity_shortcode'] ) ? $saved['gravity_shortcode'] : '' );
		if ( '' !== $code && isset( $saved['lead_form_mode'] ) && 'gravity' === $saved['lead_form_mode'] && empty( $saved['form_slideout'] ) ) {
			$saved['form_slideout'] = $code;
			update_option( 'dns_v4_options', $saved );
		}
	},
	5
);
