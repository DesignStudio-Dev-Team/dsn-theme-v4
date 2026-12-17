<?php
/**
 * Theme updates from GitHub releases: WordPress shows "update available" for the theme and updates it with one click.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * GitHub repository that holds the theme's releases ("owner/name").
 *
 * A site can point somewhere else by defining DNS_V4_UPDATE_REPO in wp-config.php.
 *
 * @return string
 */
function dns_v4_update_repo() {
	return defined( 'DNS_V4_UPDATE_REPO' ) ? (string) DNS_V4_UPDATE_REPO : 'DesignStudio-Dev-Team/dsn-theme-v4';
}

/**
 * Are theme updates from GitHub switched on? (Add `define( 'DNS_V4_UPDATES', false );` to wp-config.php, or use the filter, to turn them off on a site.)
 *
 * @return bool
 */
function dns_v4_updates_enabled() {
	$on = ! defined( 'DNS_V4_UPDATES' ) || DNS_V4_UPDATES;
	return (bool) apply_filters( 'dns_v4_updates_enabled', $on );
}

// ── Latest release ────────────────────────────────────────────────────────────

/**
 * The newest published release (not a draft or pre-release), cached so a site asks GitHub only a few times a day.
 * A failed check is remembered for an hour so a slow or blocked connection never slows the dashboard down.
 * Only the repository's public release list is requested: nothing about the site is sent.
 *
 * @param bool $force Ignore the cache (the "Check again" button on Dashboard → Updates).
 * @return array{version:string,package:string,url:string,notes:string}|null Null when nothing could be found.
 */
function dns_v4_latest_release( $force = false ) {
	$key = 'dns_v4_latest_release';
	if ( ! $force ) {
		$cached = get_site_transient( $key );
		if ( false !== $cached ) {
			return is_array( $cached ) ? $cached : null;
		}
	}
	$response = wp_remote_get(
		'https://api.github.com/repos/' . dns_v4_update_repo() . '/releases/latest',
		array(
			'timeout' => 8,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'dns-theme-v4-updater',
			),
		)
	);
	$release = null;
	if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( is_array( $data ) && ! empty( $data['tag_name'] ) && empty( $data['draft'] ) && empty( $data['prerelease'] ) ) {
			$package = '';
			// A zip attached to the release (named like the theme) wins; otherwise GitHub's own zip of the tag.
			foreach ( isset( $data['assets'] ) ? (array) $data['assets'] : array() as $asset ) {
				if ( ! empty( $asset['name'] ) && ! empty( $asset['browser_download_url'] ) && preg_match( '/^dsn-theme-v4.*\.zip$/i', (string) $asset['name'] ) ) {
					$package = (string) $asset['browser_download_url'];
					break;
				}
			}
			if ( '' === $package && ! empty( $data['zipball_url'] ) ) {
				$package = (string) $data['zipball_url'];
			}
			if ( '' !== $package ) {
				$release = array(
					'version' => ltrim( (string) $data['tag_name'], 'vV' ),
					'package' => esc_url_raw( $package ),
					'url'     => ! empty( $data['html_url'] ) ? esc_url_raw( (string) $data['html_url'] ) : '',
					'notes'   => isset( $data['body'] ) ? (string) $data['body'] : '',
				);
			}
		}
	}
	set_site_transient( $key, $release ? $release : 0, $release ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
	return $release;
}

// ── Tell WordPress about it ───────────────────────────────────────────────────

add_filter(
	'pre_set_site_transient_update_themes',
	function ( $transient ) {
		if ( ! dns_v4_updates_enabled() || ! is_object( $transient ) ) {
			return $transient;
		}
		$slug    = get_template();
		$current = (string) wp_get_theme( $slug )->get( 'Version' );
		$force   = is_admin() && isset( $_GET['force-check'] ) && current_user_can( 'update_themes' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only skips a cache.
		$release = dns_v4_latest_release( $force );
		if ( ! $release || '' === $current ) {
			return $transient;
		}
		$update = array(
			'theme'        => $slug,
			'new_version'  => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires'     => '',
			'requires_php' => '',
		);
		if ( version_compare( $release['version'], $current, '>' ) ) {
			$transient->response[ $slug ] = $update;
			unset( $transient->no_update[ $slug ] );
		} else {
			$transient->no_update[ $slug ] = $update;
			unset( $transient->response[ $slug ] );
		}
		return $transient;
	}
);

// ── Install it cleanly ────────────────────────────────────────────────────────

/**
 * GitHub's zip unpacks into a folder named like "Owner-repo-1a2b3c"; WordPress needs it to be the theme's own
 * folder. Also stamps the release number into style.css, so the installed version always matches the release
 * and WordPress doesn't offer the same update again if the number in the file was forgotten.
 */
add_filter(
	'upgrader_source_selection',
	function ( $source, $remote_source, $upgrader, $hook_extra ) {
		$slug = get_template();
		if ( empty( $hook_extra['theme'] ) || $slug !== $hook_extra['theme'] || ! dns_v4_updates_enabled() ) {
			return $source;
		}
		global $wp_filesystem;
		$source = untrailingslashit( $source );
		$want   = trailingslashit( $remote_source ) . $slug;
		if ( $source !== $want && $wp_filesystem ) {
			if ( ! $wp_filesystem->move( $source, $want, true ) ) {
				return new WP_Error( 'dns_v4_update_rename', __( 'The theme update could not be unpacked. Nothing was changed.', 'dns-theme-v4' ) );
			}
			$source = $want;
		}
		$release = dns_v4_latest_release();
		$file    = trailingslashit( $source ) . 'style.css';
		if ( $release && $wp_filesystem && $wp_filesystem->exists( $file ) ) {
			$css = (string) $wp_filesystem->get_contents( $file );
			$new = preg_replace( '/^(\s*Version:\s*).*$/mi', '${1}' . $release['version'], $css, 1 );
			if ( is_string( $new ) && $new !== $css ) {
				$wp_filesystem->put_contents( $file, $new );
			}
		}
		return trailingslashit( $source );
	},
	10,
	4
);

// A fresh check right after an update, so the "update available" notice goes away.
add_action(
	'upgrader_process_complete',
	function ( $upgrader, $options ) {
		if ( isset( $options['type'], $options['themes'] ) && 'theme' === $options['type'] && in_array( get_template(), (array) $options['themes'], true ) ) {
			delete_site_transient( 'dns_v4_latest_release' );
		}
	},
	10,
	2
);
