<?php
/**
 * Accessibility guard for link colours (WCAG 2.1 AA / ADA).
 *
 * The link (action) colours are computed from the palette in
 * dns_v4_mode_tokens(), which already aims for 4.5:1 on every background in
 * dns_v4_link_backgrounds() and falls back to black or white when the
 * palette can't get there. This module re-checks the result and warns on
 * DesignStudio v4 Options when anything is still below AA, so a palette
 * change can never quietly ship unreadable links.
 *
 * The other two safeguards live elsewhere: links inside running text are
 * always underlined (base styles in assets/src/app.css, WCAG 1.4.1), and
 * tools/link-audit.js checks rendered pages before a release.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Link colour / background pairs below 4.5:1, for the active palette.
 *
 * @return array[] Each: mode ('light'|'dark'), where (background label), ratio (float).
 */
function dns_v4_link_contrast_report() {
	$tokens = dns_v4_mode_tokens();
	$fails  = array();
	foreach ( dns_v4_link_backgrounds() as $mode => $by_token ) {
		foreach ( $by_token as $token => $backgrounds ) {
			foreach ( $backgrounds as $label => $rgb ) {
				$ratio = dns_v4_contrast( $tokens[ $mode ][ $token ], $rgb );
				if ( $ratio < 4.5 ) {
					$fails[] = array(
						'mode'  => $mode,
						'where' => $label,
						'ratio' => $ratio,
					);
				}
			}
		}
	}
	// Accent buttons ("Explore My Options"): their text on the adjusted accent colour.
	$p     = dns_v4_palette();
	$ratio = dns_v4_contrast( dns_v4_hex_to_rgb( $p['on_accent'] ), dns_v4_hex_to_rgb( $p['accent_ui'] ) );
	if ( $ratio < 4.5 ) {
		$fails[] = array(
			'mode'  => 'light',
			'where' => __( 'Accent buttons', 'dns-theme-v4' ),
			'ratio' => $ratio,
		);
	}
	return $fails;
}

/**
 * Warning on DesignStudio v4 Options when a link colour is below AA. Printed
 * inside the page (the options screens hide other notices).
 */
function dns_v4_contrast_notice() {
	$fails = dns_v4_link_contrast_report();
	if ( ! $fails ) {
		return;
	}
	echo '<div class="notice notice-error inline dns-v4-notice"><p><strong>' . esc_html__( 'Some links would be hard to read with these colours (below the ADA / WCAG AA contrast of 4.5:1):', 'dns-theme-v4' ) . '</strong></p><ul style="list-style:disc;margin-left:1.5em">';
	foreach ( $fails as $f ) {
		echo '<li>' . esc_html(
			sprintf(
				/* translators: 1: Light mode / Dark mode, 2: background, e.g. Tinted band, 3: contrast ratio, e.g. 3.9 */
				__( '%1$s, links on: %2$s — %3$s:1', 'dns-theme-v4' ),
				'dark' === $f['mode'] ? __( 'Dark mode', 'dns-theme-v4' ) : __( 'Light mode', 'dns-theme-v4' ),
				$f['where'],
				number_format_i18n( $f['ratio'], 2 )
			)
		) . '</li>';
	}
	echo '</ul><p>' . esc_html__( 'Choose a darker Accent colour, or a palette whose Ink and Surface colours differ more, under Design → Color palette.', 'dns-theme-v4' ) . '</p></div>';
}

// ── Content: images that are a link's only content ────────────────────────────

/**
 * Give an image that is the whole content of a link a description when it
 * has none, so the link has a name screen readers can announce (WCAG 1.1.1,
 * 2.4.4). Uses the image's Media Library alt text, then its title, then a
 * tidied file name. Images with their own description are left alone.
 *
 * @param string $html Post content.
 * @return string
 */
function dns_v4_name_linked_images( $html ) {
	if ( false === stripos( (string) $html, '<a' ) || false === stripos( $html, '<img' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'~(<a\b[^>]*>)((?:\s|<br\s*/?>)*)(<img\b[^>]*>)((?:\s|<br\s*/?>)*</a>)~i', // Editors often leave a <br> around the image.
		function ( $m ) {
			if ( preg_match( '~\baria-label\s*=\s*"[^"]*\S~i', $m[1] ) || preg_match( '~\balt\s*=\s*"[^"]*\S[^"]*"~i', $m[3] ) ) {
				return $m[0];
			}
			$name = '';
			if ( preg_match( '~wp-image-(\d+)~', $m[3], $id ) ) {
				$name = trim( (string) get_post_meta( (int) $id[1], '_wp_attachment_image_alt', true ) );
				if ( '' === $name ) {
					$name = trim( (string) get_the_title( (int) $id[1] ) );
				}
			}
			if ( '' === $name && preg_match( '~\bsrc\s*=\s*"([^"]+)"~i', $m[3], $src ) ) {
				$file = preg_replace( '~-\d+x\d+$~', '', pathinfo( wp_parse_url( $src[1], PHP_URL_PATH ), PATHINFO_FILENAME ) );
				$name = ucfirst( trim( preg_replace( '~[-_]+~', ' ', (string) $file ) ) );
			}
			if ( '' === $name ) {
				return $m[0];
			}
			$img = preg_match( '~\balt\s*=\s*"[^"]*"~i', $m[3] )
				? preg_replace( '~\balt\s*=\s*"[^"]*"~i', 'alt="' . esc_attr( $name ) . '"', $m[3], 1 )
				: preg_replace( '~^<img\b~i', '<img alt="' . esc_attr( $name ) . '"', $m[3], 1 );
			return $m[1] . $m[2] . $img . $m[4];
		},
		$html
	);
}
add_filter( 'the_content', 'dns_v4_name_linked_images', 20 );
