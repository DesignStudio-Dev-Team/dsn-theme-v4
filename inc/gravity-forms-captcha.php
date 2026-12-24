<?php
/**
 * CAPTCHA for natively rendered Gravity Forms: Google reCAPTCHA and Cloudflare Turnstile.
 *
 * Gravity Forms' own front end draws these with jQuery scripts the native renderer
 * (inc/gravity-forms.php) leaves out. This module lets the theme draw them itself:
 *
 * - reCAPTCHA v3 and v3 Enterprise score keys (Gravity Forms reCAPTCHA add-on): a token
 *   is fetched when the visitor sends the form; the add-on scores the entry and marks a
 *   low score as spam, as on its own forms. Google's badge shows unless the add-on's
 *   "Disable badge" setting is on.
 * - reCAPTCHA v3 Enterprise checkbox keys (the add-on's reCAPTCHA field).
 * - reCAPTCHA v2 "I'm not a robot" and invisible (Gravity Forms' CAPTCHA field).
 * - Cloudflare Turnstile (the Gravity Forms Turnstile add-on's field).
 *
 * Gravity Forms and its add-ons still do every check on the server: the theme draws the
 * widget, loads Google's or Cloudflare's script, and passes the token on in the posted
 * names the add-ons read. Other CAPTCHA kinds (Really Simple CAPTCHA, math) and a CAPTCHA
 * without keys leave the form to Gravity Forms, as before.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'GFAPI' ) ) {
	return;
}

/**
 * The Gravity Forms reCAPTCHA add-on, when it is active and connected with v3 or
 * Enterprise keys (null otherwise, also for its "v2" connection, which leaves the
 * checking to Gravity Forms' own CAPTCHA field).
 *
 * @return object|null
 */
function dns_v4_gf_recaptcha_addon() {
	static $addon = false;
	if ( false === $addon ) {
		$addon = null;
		if ( function_exists( 'gf_recaptcha' ) ) {
			$a = gf_recaptcha();
			if ( $a && method_exists( $a, 'initialize_api' ) && method_exists( $a, 'get_connection_type' ) && method_exists( $a, 'get_plugin_settings_instance' ) && $a->initialize_api( false ) ) {
				$addon = $a;
			}
		}
	}
	return $addon;
}

/**
 * How the reCAPTCHA add-on checks forms: 'v3' (classic score key), 'enterprise'
 * (Enterprise score key), 'enterprise-checkbox' (Enterprise checkbox key) or ''.
 *
 * @return string
 */
function dns_v4_gf_recaptcha_mode() {
	static $mode = null;
	if ( null === $mode ) {
		$mode  = '';
		$addon = dns_v4_gf_recaptcha_addon();
		if ( $addon ) {
			if ( 'enterprise' !== $addon->get_connection_type() ) {
				$mode = 'v3';
			} elseif ( ! method_exists( $addon, 'enterprise_keys_configured' ) || $addon->enterprise_keys_configured() ) {
				$mode = ( method_exists( $addon, 'has_enterprise_checkbox_key' ) && $addon->has_enterprise_checkbox_key() ) ? 'enterprise-checkbox' : 'enterprise';
			}
		}
	}
	return $mode;
}

/**
 * The reCAPTCHA add-on's site key ('' when it isn't connected).
 *
 * @return string
 */
function dns_v4_gf_recaptcha_site_key() {
	$mode = dns_v4_gf_recaptcha_mode();
	if ( '' === $mode ) {
		return '';
	}
	$settings = dns_v4_gf_recaptcha_addon()->get_plugin_settings_instance();
	return (string) $settings->get_recaptcha_key( 0 === strpos( $mode, 'enterprise' ) ? 'site_key_v3_enterprise' : 'site_key_v3' );
}

/**
 * The CAPTCHA kind of a field the theme can draw: 'v2', 'v2-invisible',
 * 'enterprise-checkbox', 'turnstile', or '' when it can't (other CAPTCHA kinds,
 * missing keys), which leaves the form to Gravity Forms.
 *
 * @param GF_Field $field Field.
 * @return string
 */
function dns_v4_gf_captcha_kind( $field ) {
	switch ( $field->type ) {
		case 'captcha':
			// Gravity Forms' CAPTCHA field set to reCAPTCHA (not Really Simple CAPTCHA or math).
			if ( ! in_array( (string) $field->captchaType, array( '', 'captcha' ), true ) || '' === (string) get_option( 'rg_gforms_captcha_public_key', '' ) ) {
				return '';
			}
			return 'invisible' === get_option( 'rg_gforms_captcha_type' ) ? 'v2-invisible' : 'v2';
		case 'recaptcha_checkbox':
			return 'enterprise-checkbox' === dns_v4_gf_recaptcha_mode() && '' !== dns_v4_gf_recaptcha_site_key() ? 'enterprise-checkbox' : '';
		case 'turnstile':
			if ( ! function_exists( 'gf_turnstile' ) || '' === (string) gf_turnstile()->get_plugin_setting( 'site_key' ) ) {
				return '';
			}
			return ( ! method_exists( gf_turnstile(), 'has_valid_credentials' ) || gf_turnstile()->has_valid_credentials() ) ? 'turnstile' : '';
	}
	return '';
}

/**
 * The posted name of the reCAPTCHA add-on's hidden token box for a form ('' when the
 * form isn't checked by a v3 / Enterprise score key). The add-on decides (its global
 * switch, the form's own setting, the keys); the theme reads its answer from the box
 * the add-on adds to Gravity Forms' form tag.
 *
 * @param array $form Form.
 * @return string
 */
function dns_v4_gf_captcha_v3_input( $form ) {
	if ( ! in_array( dns_v4_gf_recaptcha_mode(), array( 'v3', 'enterprise' ), true ) || ! method_exists( dns_v4_gf_recaptcha_addon(), 'add_recaptcha_input' ) ) {
		return '';
	}
	$html = (string) dns_v4_gf_recaptcha_addon()->add_recaptcha_input( '<form>', $form );
	return preg_match( '/name="(input_[a-f0-9]{32})"/', $html, $m ) ? $m[1] : '';
}

/**
 * The form-level reCAPTCHA v3 settings for the browser (null when the form has none).
 *
 * @param array $form Form.
 * @return array|null
 */
function dns_v4_gf_captcha_form_config( $form ) {
	if ( '' === dns_v4_gf_captcha_v3_input( $form ) || '' === dns_v4_gf_recaptcha_site_key() ) {
		return null;
	}
	$kind = dns_v4_gf_recaptcha_mode();
	dns_v4_gf_captcha_need( $kind );
	return array(
		'kind' => $kind,
		'key'  => dns_v4_gf_recaptcha_site_key(),
	);
}

/**
 * Remember which CAPTCHA kinds this page needs (for the scripts in the footer).
 *
 * @param string $kind Kind to add ('' to only read).
 * @return string[]
 */
function dns_v4_gf_captcha_need( $kind = '' ) {
	static $kinds = array();
	if ( '' !== $kind ) {
		$kinds[ $kind ] = true;
	}
	return array_keys( $kinds );
}

/**
 * Markup for a CAPTCHA field: the widget box (drawn by assets/js/app.js) and the
 * error line. The invisible reCAPTCHA has nothing to show except Google's badge.
 *
 * @param GF_Field $field Field.
 * @param string   $class Field CSS classes.
 * @param string   $attrs Field data attributes.
 * @param string   $style Field inline style (column span).
 * @return string
 */
function dns_v4_gf_captcha_field_html( $field, $class, $attrs, $style ) {
	$kind = dns_v4_gf_captcha_kind( $field );
	if ( '' === $kind ) {
		return '';
	}
	dns_v4_gf_captcha_need( $kind );

	$data = array( 'data-gfn-captcha' => $kind );
	if ( 'turnstile' === $kind ) {
		$data['data-sitekey'] = (string) gf_turnstile()->get_plugin_setting( 'site_key' );
		$data['data-theme']   = $field->turnstileWidgetTheme ? $field->turnstileWidgetTheme : (string) gf_turnstile()->get_plugin_setting( 'theme' );
		$data['data-size']    = $field->turnstileWidgetSize ? $field->turnstileWidgetSize : (string) gf_turnstile()->get_plugin_setting( 'data-size' );
	} else {
		$data['data-sitekey'] = 'enterprise-checkbox' === $kind ? dns_v4_gf_recaptcha_site_key() : (string) get_option( 'rg_gforms_captcha_public_key', '' );
		$data['data-theme']   = in_array( (string) $field->captchaTheme, array( 'dark', 'blackglass' ), true ) ? 'dark' : 'light';
		if ( 'v2-invisible' === $kind ) {
			$data['data-badge'] = $field->captchaBadge ? $field->captchaBadge : 'bottomright';
		}
	}
	$box = '<div class="gfn-captcha"';
	foreach ( $data as $name => $value ) {
		$box .= ' ' . $name . '="' . esc_attr( $value ) . '"';
	}
	$box .= '></div>';

	if ( 'v2-invisible' === $kind ) {
		return '<div class="' . esc_attr( $class ) . ' gfn-field--captcha-invisible"' . $attrs . '>' . $box . '<p class="gfn-error" data-gfn-error hidden></p></div>';
	}
	$label = '<p class="gfn-label' . ( 'hidden_label' === $field->labelPlacement || 'turnstile' === $kind ? ' screen-reader-text' : '' ) . '">' . esc_html( $field->label ) . '</p>';
	return '<div class="' . esc_attr( $class ) . '"' . $attrs . $style . '>' . $label . $box . '<p class="gfn-error" data-gfn-error hidden></p></div>';
}

/**
 * Put the CAPTCHA tokens sent with a native form where Gravity Forms and its add-ons
 * read them ($_POST), under the names they expect.
 *
 * @param array $form Form.
 * @param array $body Request body.
 */
function dns_v4_gf_captcha_to_post( $form, $body ) {
	$token = function ( $key ) use ( $body ) {
		$v = isset( $body[ $key ] ) && is_string( $body[ $key ] ) ? $body[ $key ] : '';
		// Google and Cloudflare tokens are letters, digits, - _ and . only.
		return substr( preg_replace( '/[^A-Za-z0-9_.\-]/', '', $v ), 0, 8192 );
	};
	$v3 = dns_v4_gf_captcha_v3_input( $form );
	if ( $v3 ) {
		$_POST[ $v3 ] = $token( 'dns_v4_captcha_v3' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- public form endpoint; the add-on verifies the token with Google.
	}
	$recaptcha = $token( 'dns_v4_captcha_recaptcha' );
	if ( '' !== $recaptcha ) {
		$_POST['g-recaptcha-response'] = $recaptcha;
	}
	$turnstile = $token( 'dns_v4_captcha_turnstile' );
	if ( '' !== $turnstile ) {
		$_POST[ 'cf-turnstile-response_' . (int) $form['id'] ] = $turnstile;
	}
}

/**
 * Google's and Cloudflare's scripts, once, for the CAPTCHA kinds drawn on this page.
 * When a form on the page fell back to Gravity Forms, the add-on's own copy is already
 * there and is used instead (loading Google's script twice breaks it).
 */
function dns_v4_gf_captcha_scripts() {
	$need = dns_v4_gf_captcha_need();
	if ( ! $need ) {
		return;
	}
	$args   = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);
	$google = array_values( array_diff( $need, array( 'turnstile' ) ) );
	if ( $google && ! wp_script_is( 'gforms_recaptcha_recaptcha', 'enqueued' ) && ! wp_script_is( 'gform_recaptcha', 'enqueued' ) ) {
		if ( in_array( 'enterprise', $google, true ) ) {
			$src = add_query_arg( 'render', rawurlencode( dns_v4_gf_recaptcha_site_key() ), 'https://www.google.com/recaptcha/enterprise.js' );
		} elseif ( in_array( 'enterprise-checkbox', $google, true ) ) {
			$src = 'https://www.google.com/recaptcha/enterprise.js?render=explicit';
		} elseif ( in_array( 'v3', $google, true ) ) {
			$src = add_query_arg( 'render', rawurlencode( dns_v4_gf_recaptcha_site_key() ), 'https://www.google.com/recaptcha/api.js' );
		} else {
			$src = 'https://www.google.com/recaptcha/api.js?render=explicit';
		}
		wp_enqueue_script( 'dns-v4-recaptcha', $src, array(), null, $args ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google's script, versioned by Google.
	}
	if ( in_array( 'turnstile', $need, true ) && ! wp_script_is( 'gform_turnstile_vendor_script', 'enqueued' ) ) {
		wp_enqueue_script( 'dns-v4-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit', array(), null, $args ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Cloudflare's script, versioned by Cloudflare.
	}
	// The add-on's "Disable badge" setting (Google then asks for its notice in the form text instead).
	if ( array_intersect( $need, array( 'v3', 'enterprise' ) ) && '1' === (string) dns_v4_gf_recaptcha_addon()->get_plugin_setting( 'disable_badge_v3' ) ) {
		echo '<style>.grecaptcha-badge{visibility:hidden}</style>';
	}
}
// After the Gravity Forms clean-up (priority 1), before WordPress prints the footer scripts (10).
add_action( 'wp_print_footer_scripts', 'dns_v4_gf_captcha_scripts', 2 );
