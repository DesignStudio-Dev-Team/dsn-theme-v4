<?php
/**
 * No orphan words: the last two words of every heading, paragraph, list
 * item, label and button on a front-end page are joined with a non-breaking
 * space, so no block ever ends with one word alone on its last line.
 *
 * CSS does most of the work (text-wrap: balance / pretty in
 * assets/src/app.css), but it can't fix three-word labels, Chrome skips
 * long paragraphs and Firefox has no "pretty" at all. Joining the words in
 * the HTML works in every browser. Only short pairs are joined, so a joined
 * pair never overflows a narrow card.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Join the last two words of each text block in an HTML string.
 *
 * Only plain-text words are touched: a word containing "<" or ">" (part of
 * a tag or attribute) never matches, and the second word must be followed
 * directly by the block's closing tag (optionally after inline closing tags
 * such as </a> or </strong>).
 *
 * @param string $html HTML.
 * @return string
 */
function dns_v4_no_orphans( $html ) {
	if ( '' === (string) $html || false === strpos( $html, '</' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'~([^\s<>]+)[ \t\r\n]+([^\s<>]+)((?:</(?:a|strong|em|b|i|span|small|mark|abbr|time|cite|q)>)*\s*</(?:p|li|h[1-6]|dd|dt|figcaption|blockquote|legend|label|summary|td|th|button)>)~i',
		function ( $m ) {
			// Count characters as shown (entities as one), and keep the joined pair short.
			$len = function ( $s ) {
				return mb_strlen( html_entity_decode( wp_strip_all_tags( $s ), ENT_QUOTES, 'UTF-8' ) );
			};
			if ( $len( $m[1] ) + $len( $m[2] ) > 18 ) {
				return $m[0];
			}
			return $m[1] . '&nbsp;' . $m[2] . $m[3];
		},
		$html
	);
}

// Whole front-end pages: buffered, then joined once before they're sent.
add_action(
	'template_redirect',
	function () {
		if ( is_admin() || is_feed() || is_embed() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_customize_preview() ) {
			return;
		}
		// Custom HTML (code) pages are sent exactly as written (inc/page-layouts.php).
		if ( function_exists( 'dns_v4_is_code_page' ) && dns_v4_is_code_page() ) {
			return;
		}
		ob_start(
			function ( $html ) {
				// Leave code, scripts, styles and form text exactly as they are.
				$parts = preg_split( '~(<(script|style|pre|textarea|code|svg)\b.*?</\2>)~is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
				if ( ! is_array( $parts ) ) {
					return $html;
				}
				$out = '';
				$n   = count( $parts );
				for ( $i = 0; $i < $n; $i++ ) {
					if ( 0 === $i % 3 ) {
						$out .= dns_v4_no_orphans( $parts[ $i ] );
					} elseif ( 1 === $i % 3 ) {
						$out .= $parts[ $i ];
					}
					// Every third part (2 === $i % 3) is the captured tag name: already part of the protected block.
				}
				return $out;
			}
		);
	},
	PHP_INT_MAX
);
