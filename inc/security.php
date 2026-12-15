<?php
/**
 * Login and session hardening.
 *
 * - Real visitor IP (dns_v4_client_ip()): trusts Cloudflare / proxy headers
 *   only when the request really comes from Cloudflare or a configured proxy,
 *   so the IP can't be faked with a request header.
 * - Session IP lock: each staff login session only works from the IP that
 *   logged in. A session cookie used from any other IP is destroyed (only that
 *   session; the user's other devices stay logged in) and the user has to log in
 *   again. Covers wp-admin, the front end, admin-ajax and REST.
 * - All sessions are ended when a password is reset.
 * - Generic login error (doesn't reveal whether a username exists).
 * - Visitors can't list users through ?author=N or the REST users endpoint.
 * - XML-RPC disabled.
 * - Basic security headers on the front end.
 *
 * Emergency switch: define( 'DNS_V4_IP_LOCK', false ); in wp-config.php turns
 * the session IP lock off (for a server whose visitor IP keeps changing).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

// ── Visitor IP ──────────────────────────────────────────────────────────────

/**
 * Cloudflare's published edge ranges (https://www.cloudflare.com/ips/).
 *
 * @return string[] CIDR ranges.
 */
function dns_v4_cloudflare_ranges() {
	return array(
		'173.245.48.0/20',
		'103.21.244.0/22',
		'103.22.200.0/22',
		'103.31.4.0/22',
		'141.101.64.0/18',
		'108.162.192.0/18',
		'190.93.240.0/20',
		'188.114.96.0/20',
		'197.234.240.0/22',
		'198.41.128.0/17',
		'162.158.0.0/15',
		'104.16.0.0/13',
		'104.24.0.0/14',
		'172.64.0.0/13',
		'131.0.72.0/22',
		'2400:cb00::/32',
		'2606:4700::/32',
		'2803:f800::/32',
		'2405:b500::/32',
		'2405:8100::/32',
		'2a06:98c0::/29',
		'2c0f:f248::/32',
	);
}

/**
 * Whether an IP is inside a CIDR range (IPv4 or IPv6).
 *
 * @param string $ip   IP address.
 * @param string $cidr Range such as 10.0.0.0/8 or 2606:4700::/32 (a bare IP matches exactly).
 * @return bool
 */
function dns_v4_ip_in_range( $ip, $cidr ) {
	$parts  = explode( '/', $cidr, 2 );
	$ip_bin = @inet_pton( $ip ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	$net    = @inet_pton( $parts[0] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	if ( false === $ip_bin || false === $net || strlen( $ip_bin ) !== strlen( $net ) ) {
		return false;
	}
	$bits = isset( $parts[1] ) ? (int) $parts[1] : strlen( $net ) * 8;
	$full = intdiv( $bits, 8 );
	if ( substr( $ip_bin, 0, $full ) !== substr( $net, 0, $full ) ) {
		return false;
	}
	$rest = $bits % 8;
	if ( 0 === $rest ) {
		return true;
	}
	$mask = ( 0xff << ( 8 - $rest ) ) & 0xff;
	return ( ord( $ip_bin[ $full ] ) & $mask ) === ( ord( $net[ $full ] ) & $mask );
}

/**
 * Whether an IP is inside any of the given ranges.
 *
 * @param string   $ip     IP address.
 * @param string[] $ranges CIDR ranges.
 * @return bool
 */
function dns_v4_ip_in_ranges( $ip, $ranges ) {
	foreach ( (array) $ranges as $range ) {
		if ( dns_v4_ip_in_range( $ip, $range ) ) {
			return true;
		}
	}
	return false;
}

/**
 * The visitor's real IP address.
 *
 * REMOTE_ADDR is the only value a visitor can't fake. Forwarding headers are
 * read only when REMOTE_ADDR is Cloudflare (CF-Connecting-IP) or a proxy listed
 * through the `dns_v4_trusted_proxies` filter (X-Forwarded-For, read from the
 * right, skipping trusted proxies).
 *
 * @return string IP address, or '0' when unknown.
 */
function dns_v4_client_ip() {
	static $ip = null;
	if ( null !== $ip ) {
		return $ip;
	}

	$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? trim( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) ) : '';
	$ip     = filter_var( $remote, FILTER_VALIDATE_IP ) ? $remote : '0';
	if ( '0' === $ip ) {
		return $ip;
	}

	if ( ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) && dns_v4_ip_in_ranges( $ip, dns_v4_cloudflare_ranges() ) ) {
		$cf = trim( sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) );
		if ( filter_var( $cf, FILTER_VALIDATE_IP ) ) {
			$ip = $cf;
			return $ip;
		}
	}

	/**
	 * Reverse proxies / load balancers (CIDR ranges) whose X-Forwarded-For header is trusted.
	 *
	 * @param string[] $proxies Default none.
	 */
	$proxies = (array) apply_filters( 'dns_v4_trusted_proxies', array() );
	if ( $proxies && ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) && dns_v4_ip_in_ranges( $ip, $proxies ) ) {
		$chain = array_reverse( array_map( 'trim', explode( ',', sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) ) ) );
		foreach ( $chain as $hop ) {
			if ( ! filter_var( $hop, FILTER_VALIDATE_IP ) ) {
				break;
			}
			$ip = $hop;
			if ( ! dns_v4_ip_in_ranges( $hop, $proxies ) ) {
				break;
			}
		}
	}

	return $ip;
}

// ── Session IP lock ─────────────────────────────────────────────────────────

/**
 * Whether this request comes from the web server itself. WordPress and plugins
 * call the site from the server with the visitor's login cookie (Action
 * Scheduler's async queue runner, Site Health, the theme/plugin editor check),
 * so those requests arrive from the server's IP, not the IP that logged in.
 *
 * Behind a local proxy (RunCloud's NGINX + Apache stack) SERVER_ADDR is a
 * loopback address and NGINX passes the address the request came in on as
 * X-Server-Addr, replacing any value the visitor sent; the header is read only
 * in that case.
 *
 * @return bool
 */
function dns_v4_is_loopback_request() {
	static $result = null;
	if ( null !== $result ) {
		return $result;
	}

	$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? trim( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) ) : '';
	$server = isset( $_SERVER['SERVER_ADDR'] ) ? trim( sanitize_text_field( wp_unslash( $_SERVER['SERVER_ADDR'] ) ) ) : '';
	if ( ! filter_var( $remote, FILTER_VALIDATE_IP ) ) {
		$result = false;
		return $result;
	}

	$is_local = function ( $ip ) {
		return '::1' === $ip || 0 === strpos( $ip, '127.' ) || 0 === strpos( $ip, '::ffff:127.' );
	};

	$own = array();
	if ( '' !== $server ) {
		$own[] = $server;
	}
	if ( $is_local( $server ) && ! empty( $_SERVER['HTTP_X_SERVER_ADDR'] ) ) {
		$own[] = trim( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_SERVER_ADDR'] ) ) );
	}

	/**
	 * IP addresses of this server (requests from them skip the session IP lock).
	 *
	 * @param string[] $own Default: SERVER_ADDR, plus X-Server-Addr behind a local proxy.
	 */
	$own = (array) apply_filters( 'dns_v4_server_ips', $own );

	$result = $is_local( $remote ) || in_array( $remote, $own, true );
	return $result;
}

/**
 * Whether the session IP lock is switched on for this site.
 *
 * @return bool
 */
function dns_v4_ip_lock_enabled() {
	if ( defined( 'DNS_V4_IP_LOCK' ) && ! DNS_V4_IP_LOCK ) {
		return false;
	}
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return false;
	}
	return ! wp_doing_cron() && ! dns_v4_is_loopback_request();
}

/**
 * Whether a user's sessions are locked to their login IP.
 *
 * Default: staff accounts (anyone who can edit posts or manage the shop).
 * Shop customers are left out: phone IPs change often and they'd keep losing
 * their cart / account login.
 *
 * @param int $user_id User ID.
 * @return bool
 */
function dns_v4_ip_lock_applies( $user_id ) {
	$applies = user_can( $user_id, 'edit_posts' ) || user_can( $user_id, 'manage_woocommerce' );
	/**
	 * Whether this user's sessions are locked to their login IP.
	 *
	 * @param bool $applies Default: staff accounts.
	 * @param int  $user_id User ID.
	 */
	return (bool) apply_filters( 'dns_v4_ip_lock_applies', $applies, $user_id );
}

/**
 * The part of an IP that has to match: the full IPv4 address, or the /64
 * network for IPv6 (devices rotate the last half of their IPv6 address for
 * privacy, while the /64 stays the same household / office).
 *
 * @param string $ip IP address.
 * @return string
 */
function dns_v4_ip_lock_key( $ip ) {
	$bin = @inet_pton( $ip ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	if ( false === $bin ) {
		return (string) $ip;
	}
	if ( 16 === strlen( $bin ) ) {
		// IPv4-mapped IPv6 (::ffff:1.2.3.4) compares as the plain IPv4 address.
		if ( 0 === strpos( $bin, str_repeat( "\0", 10 ) . "\xff\xff" ) ) {
			return inet_ntop( substr( $bin, 12 ) );
		}
		return inet_ntop( substr( $bin, 0, 8 ) . str_repeat( "\0", 8 ) ) . '/64';
	}
	return inet_ntop( $bin );
}

// Store the real login IP in the session itself (WordPress's own 'ip' field is
// the raw REMOTE_ADDR, which is a Cloudflare server when the site is behind it).
add_filter(
	'attach_session_information',
	function ( $info ) {
		$info['dns_v4_ip'] = dns_v4_client_ip();
		return $info;
	}
);

/**
 * Check the current session cookie against the IP that logged in. When the IP
 * doesn't match, that one session is destroyed.
 *
 * @param int $user_id User the session cookie belongs to.
 * @return bool True when the session may be used.
 */
function dns_v4_ip_lock_check( $user_id ) {
	static $checked = array();
	$user_id = (int) $user_id;
	if ( $user_id <= 0 || ! dns_v4_ip_lock_enabled() ) {
		return true;
	}

	// Cookie logins only: application passwords and other API logins have no session token.
	$token = wp_get_session_token();
	if ( '' === $token ) {
		return true;
	}
	if ( isset( $checked[ $token ] ) ) {
		return $checked[ $token ];
	}
	if ( ! dns_v4_ip_lock_applies( $user_id ) ) {
		$checked[ $token ] = true;
		return true;
	}

	$manager = WP_Session_Tokens::get_instance( $user_id );
	$session = $manager->get( $token );
	if ( ! is_array( $session ) ) {
		// Unknown / expired session: WordPress itself rejects it.
		$checked[ $token ] = true;
		return true;
	}

	// Sessions created before this module only have WordPress's own 'ip' field.
	$login_ip = isset( $session['dns_v4_ip'] ) ? $session['dns_v4_ip'] : ( isset( $session['ip'] ) ? $session['ip'] : '' );
	$now_ip   = dns_v4_client_ip();

	$now_key = dns_v4_ip_lock_key( $now_ip );
	if ( '' !== $login_ip && dns_v4_ip_lock_key( $login_ip ) === $now_key ) {
		$checked[ $token ] = true;
		return true;
	}

	// A device on both IPv4 and IPv6 sends some requests over one and some over the other
	// (page loads, admin-ajax, the heartbeat), so the address "changes" every few minutes
	// without the visitor moving. The session may therefore also hold one address of the
	// other family, remembered the first time it is seen. A different address in the
	// same family still ends the session.
	$family = function ( $ip ) {
		return false !== strpos( (string) $ip, ':' ) ? 6 : 4;
	};
	if ( '' !== $login_ip && $family( $login_ip ) !== $family( $now_ip ) ) {
		$alt = isset( $session['dns_v4_ip_alt'] ) ? $session['dns_v4_ip_alt'] : '';
		if ( '' === $alt ) {
			$session['dns_v4_ip_alt'] = $now_ip;
			$manager->update( $token, $session );
			$checked[ $token ] = true;
			return true;
		}
		if ( dns_v4_ip_lock_key( $alt ) === $now_key ) {
			$checked[ $token ] = true;
			return true;
		}
	}

	// Keep the last few mismatches so a server whose IP detection is wrong can be diagnosed.
	$log   = get_option( 'dns_v4_ip_lock_log', array() );
	$log   = is_array( $log ) ? $log : array();
	$log[] = array(
		'time'   => time(),
		'user'   => $user_id,
		'login'  => $login_ip,
		'now'    => $now_ip,
		'remote' => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
		'url'    => isset( $_SERVER['REQUEST_URI'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), 0, 120 ) : '',
	);
	update_option( 'dns_v4_ip_lock_log', array_slice( $log, -20 ), false );

	$manager->destroy( $token );
	$checked[ $token ] = false;

	/**
	 * Fires when a session cookie was used from a different IP and was ended.
	 *
	 * @param int    $user_id  User ID.
	 * @param string $login_ip IP that logged in.
	 * @param string $now_ip   IP that tried to use the session.
	 */
	do_action( 'dns_v4_ip_lock_mismatch', $user_id, $login_ip, $now_ip );

	if ( ! headers_sent() ) {
		wp_clear_auth_cookie();
		// Short-lived flag so the login screen can say why the user was logged out.
		setcookie( 'dns_v4_ip_lock', '1', time() + 5 * MINUTE_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
	}
	return false;
}

// Every logged-in request (pages, wp-admin, admin-ajax, REST with cookie) passes
// through determine_current_user, so the check runs there.
add_filter(
	'determine_current_user',
	function ( $user_id ) {
		// A user_has_cap filter that asks for the current user would loop back here.
		static $running = false;
		if ( ! $user_id || $running ) {
			return $user_id;
		}
		$running = true;
		$ok      = dns_v4_ip_lock_check( $user_id );
		$running = false;
		return $ok ? $user_id : false;
	},
	99
);

// A plugin can load the current user before the theme (and the filter above)
// is loaded, so check once more as soon as the theme is ready.
add_action(
	'after_setup_theme',
	function () {
		$user_id = get_current_user_id();
		if ( $user_id && ! dns_v4_ip_lock_check( $user_id ) ) {
			wp_set_current_user( 0 );
		}
	},
	0
);

add_filter(
	'login_message',
	function ( $message ) {
		if ( empty( $_COOKIE['dns_v4_ip_lock'] ) ) {
			return $message;
		}
		if ( ! headers_sent() ) {
			setcookie( 'dns_v4_ip_lock', '', time() - YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
		}
		return $message . '<div id="login_error" class="notice notice-error"><p>' . esc_html__( 'You were logged out because your login session was used from a different internet connection (IP address). Please log in again.', 'dns-theme-v4' ) . '</p></div>';
	}
);

// ── Passwords & login errors ────────────────────────────────────────────────

// A password reset ends every session of that user, on every device.
add_action(
	'after_password_reset',
	function ( $user ) {
		WP_Session_Tokens::get_instance( $user->ID )->destroy_all();
	}
);

// "Unknown username" vs "wrong password" tells an attacker which usernames exist.
add_filter(
	'authenticate',
	function ( $user ) {
		if ( is_wp_error( $user ) && array_intersect( $user->get_error_codes(), array( 'invalid_username', 'invalid_email', 'incorrect_password' ) ) ) {
			return new WP_Error( 'dns_v4_login_failed', __( '<strong>Error:</strong> The username, email address or password is incorrect.', 'dns-theme-v4' ) );
		}
		return $user;
	},
	99
);

// ── User enumeration ────────────────────────────────────────────────────────

// ?author=1, ?author=2 … redirects reveal every username. Author pages keep
// working through their normal /author/name/ links.
add_action(
	'template_redirect',
	function () {
		if ( is_user_logged_in() || ! isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	},
	0
);

// The REST users list is only for logged-in staff (WordPress itself still
// limits what each role can see there).
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return $endpoints;
		}
		foreach ( array( '/wp/v2/users', '/wp/v2/users/(?P<id>[\d]+)' ) as $route ) {
			unset( $endpoints[ $route ] );
		}
		return $endpoints;
	}
);

// ── XML-RPC ─────────────────────────────────────────────────────────────────

/**
 * Whether XML-RPC is turned off. A site that needs it (for example the
 * Jetpack plugin or a mobile app) can turn it back on with
 * add_filter( 'dns_v4_disable_xmlrpc', '__return_false' );
 *
 * @return bool
 */
function dns_v4_xmlrpc_disabled() {
	return (bool) apply_filters( 'dns_v4_disable_xmlrpc', true );
}

add_filter(
	'xmlrpc_enabled',
	function ( $enabled ) {
		return dns_v4_xmlrpc_disabled() ? false : $enabled;
	}
);

// xmlrpc_enabled only covers logged-in methods; pingbacks and system.multicall
// (used for password guessing) need the method list emptied too.
add_filter(
	'xmlrpc_methods',
	function ( $methods ) {
		return dns_v4_xmlrpc_disabled() ? array() : $methods;
	},
	PHP_INT_MAX
);

// WordPress still answers system.* methods after the list is emptied, so
// requests to xmlrpc.php are refused outright.
add_action(
	'init',
	function () {
		if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST && dns_v4_xmlrpc_disabled() ) {
			status_header( 403 );
			nocache_headers();
			exit;
		}
	},
	0
);

add_filter(
	'wp_headers',
	function ( $headers ) {
		if ( dns_v4_xmlrpc_disabled() ) {
			unset( $headers['X-Pingback'] );
		}
		return $headers;
	}
);

// ── Long staff logins ───────────────────────────────────────────────────────

/**
 * How long a staff login lasts. Safe to make this long because every staff
 * session only works from the IP that logged in (see the session IP lock).
 *
 * @return int Seconds.
 */
function dns_v4_staff_login_length() {
	/**
	 * Staff login length in seconds.
	 *
	 * @param int $seconds Default 5 years.
	 */
	return (int) apply_filters( 'dns_v4_staff_login_length', 5 * YEAR_IN_SECONDS );
}

/**
 * Whether a user gets the long staff login.
 *
 * @param int $user_id User ID.
 * @return bool
 */
function dns_v4_long_login_applies( $user_id ) {
	return $user_id > 0 && dns_v4_ip_lock_enabled() && dns_v4_ip_lock_applies( $user_id );
}

add_filter(
	'auth_cookie_expiration',
	function ( $length, $user_id ) {
		return dns_v4_long_login_applies( (int) $user_id ) ? dns_v4_staff_login_length() : $length;
	},
	10,
	2
);

// Without "Remember Me" WordPress makes a cookie that's deleted when the browser
// closes, so staff logging in on wp-login.php are always remembered.
add_action(
	'login_init',
	function () {
		if ( empty( $_POST['log'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return;
		}
		$login = sanitize_user( wp_unslash( $_POST['log'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$user  = is_email( $login ) ? get_user_by( 'email', $login ) : get_user_by( 'login', $login );
		if ( $user && dns_v4_long_login_applies( $user->ID ) ) {
			$_POST['rememberme'] = 'forever';
		}
	}
);

// Browsers cap a cookie at about 400 days, so the login cookie is renewed
// monthly. The session itself still ends 5 years after logging in.
add_action(
	'init',
	function () {
		$user_id = get_current_user_id();
		$token   = wp_get_session_token();
		if ( ! $user_id || '' === $token || headers_sent() || ! dns_v4_long_login_applies( $user_id ) ) {
			return;
		}
		$manager = WP_Session_Tokens::get_instance( $user_id );
		$session = $manager->get( $token );
		$renewed = isset( $session['dns_v4_renewed'] ) ? (int) $session['dns_v4_renewed'] : (int) ( isset( $session['login'] ) ? $session['login'] : 0 );
		if ( ! is_array( $session ) || $renewed > time() - 30 * DAY_IN_SECONDS ) {
			return;
		}
		wp_set_auth_cookie( $user_id, true, '', $token );
		$session['dns_v4_renewed'] = time();
		$manager->update( $token, $session );
	}
);

// ── Security plugins can't be switched off ──────────────────────────────────

/**
 * Plugin folders that can't be deactivated or deleted from wp-admin.
 *
 * @return string[]
 */
function dns_v4_protected_plugin_dirs() {
	/**
	 * Plugin folders that can't be deactivated or deleted from wp-admin.
	 *
	 * @param string[] $dirs Wordfence and WP Activity Log (free and premium).
	 */
	return (array) apply_filters( 'dns_v4_protected_plugins', array( 'wordfence', 'wp-security-audit-log', 'wp-security-audit-log-premium' ) );
}

/**
 * Whether a plugin file (folder/file.php) is protected.
 *
 * @param string $plugin Plugin file.
 * @return bool
 */
function dns_v4_is_protected_plugin( $plugin ) {
	return in_array( dirname( (string) $plugin ), dns_v4_protected_plugin_dirs(), true );
}

/**
 * Whether protected plugins may be changed in this request: from WP-CLI, or when
 * define( 'DNS_V4_ALLOW_SECURITY_PLUGIN_CHANGES', true ); is in wp-config.php
 * (both need server access, which an attacker with only a login doesn't have).
 *
 * @return bool
 */
function dns_v4_security_plugin_changes_allowed() {
	return ( defined( 'WP_CLI' ) && WP_CLI ) || ( defined( 'DNS_V4_ALLOW_SECURITY_PLUGIN_CHANGES' ) && DNS_V4_ALLOW_SECURITY_PLUGIN_CHANGES );
}

/**
 * Report a blocked attempt to DesignStudio (no passwords or permissions are sent).
 *
 * @param string $plugin Plugin file.
 * @param string $what   'deactivate' or 'delete'.
 * @return void
 */
function dns_v4_security_alert( $plugin, $what ) {
	$user    = wp_get_current_user();
	$message = sprintf(
		"%s\n\nSomeone tried to %s the security plugin %s. It was blocked.\n\nUser: %s (ID %d, %s)\nRoles: %s\nIP: %s\nPage: %s\nTime: %s",
		home_url(),
		$what,
		$plugin,
		$user->exists() ? $user->user_login : '(not logged in)',
		$user->ID,
		$user->exists() ? $user->user_email : '-',
		implode( ', ', (array) $user->roles ),
		dns_v4_client_ip(),
		isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '',
		gmdate( 'Y-m-d H:i:s' ) . ' UTC'
	);

	/**
	 * Fires when a protected plugin change was blocked.
	 *
	 * @param string  $plugin  Plugin file.
	 * @param string  $what    'deactivate' or 'delete'.
	 * @param WP_User $user    Current user.
	 * @param string  $message Alert text.
	 */
	do_action( 'dns_v4_security_plugin_blocked', $plugin, $what, $user, $message );

	/**
	 * Where blocked attempts are reported ('' turns the report off).
	 *
	 * @param string $url Default the DesignStudio alert address.
	 */
	$url = (string) apply_filters( 'dns_v4_security_alert_url', 'https://console.syndified.com/emailmark' );
	if ( '' !== $url ) {
		// Same ?message= format the alert address has always received.
		wp_remote_get(
			add_query_arg( 'message', rawurlencode( $message ), $url ),
			array(
				'timeout'  => 5,
				'blocking' => false,
			)
		);
	}
}

/**
 * Stop the request when a protected plugin is about to be deactivated or deleted.
 *
 * @param string $plugin Plugin file.
 * @param string $what   'deactivate' or 'delete'.
 * @return void
 */
function dns_v4_block_security_plugin_change( $plugin, $what ) {
	if ( ! dns_v4_is_protected_plugin( $plugin ) || dns_v4_security_plugin_changes_allowed() ) {
		return;
	}
	dns_v4_security_alert( $plugin, $what );
	wp_die(
		esc_html__( 'This security plugin protects the website and can’t be turned off or deleted. Please contact DesignStudio if it needs to change.', 'dns-theme-v4' ),
		esc_html__( 'Security plugin is protected', 'dns-theme-v4' ),
		array(
			'response'  => 403,
			'back_link' => true,
		)
	);
}

// Fires before anything is saved, so a bulk action that includes a protected
// plugin changes nothing at all. Also covers the REST plugins endpoint.
add_action(
	'deactivate_plugin',
	function ( $plugin ) {
		dns_v4_block_security_plugin_change( $plugin, 'deactivate' );
	}
);

add_action(
	'delete_plugin',
	function ( $plugin ) {
		dns_v4_block_security_plugin_change( $plugin, 'delete' );
	}
);

// Backstop for code that edits the active plugin list directly, or deactivates
// "silently" (which skips the deactivate_plugin hook). WordPress's own silent
// deactivation during a plugin update is allowed; it reactivates afterwards.
add_filter(
	'pre_update_option_active_plugins',
	function ( $new_value, $old_value ) {
		if ( dns_v4_security_plugin_changes_allowed() || doing_filter( 'upgrader_pre_install' ) || ! is_array( $new_value ) || ! is_array( $old_value ) ) {
			return $new_value;
		}
		foreach ( $old_value as $plugin ) {
			if ( dns_v4_is_protected_plugin( $plugin ) && ! in_array( $plugin, $new_value, true ) && file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
				$new_value[] = $plugin;
				dns_v4_security_alert( $plugin, 'deactivate' );
			}
		}
		return $new_value;
	},
	10,
	2
);

// Hide the Deactivate / Delete links so nobody tries.
add_filter(
	'plugin_action_links',
	function ( $actions, $plugin ) {
		if ( dns_v4_is_protected_plugin( $plugin ) && ! dns_v4_security_plugin_changes_allowed() ) {
			unset( $actions['deactivate'], $actions['delete'] );
			$actions['dns_v4_protected'] = esc_html__( 'Protected', 'dns-theme-v4' );
		}
		return $actions;
	},
	10,
	2
);

// ── Raw HTML / scripts only for administrators ──────────────────────────────

// Editors and other roles can't save <script>, <iframe> or event attributes in
// posts, widgets or comments; WordPress strips them on save. A stolen editor
// login therefore can't plant code that runs when an administrator views it.
add_filter(
	'map_meta_cap',
	function ( $caps, $cap, $user_id ) {
		if ( 'unfiltered_html' === $cap && ! user_can( $user_id, 'manage_options' ) ) {
			$caps[] = 'do_not_allow';
		}
		return $caps;
	},
	10,
	3
);

// ── Headers ─────────────────────────────────────────────────────────────────

add_action(
	'send_headers',
	function () {
		header( 'X-Content-Type-Options: nosniff' );
		// Other sites can't put this one inside a frame (clickjacking). Elementor's editor preview
		// and the Customizer frame the site from the same address, which SAMEORIGIN allows.
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	}
);
