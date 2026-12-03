<?php
/**
 * Single post: Sections navigation (sticky list on desktop, pinned bar on phones) built from the post's H2s.
 *
 * The H2s get anchor IDs server-side (so the links work without JavaScript and
 * can be shared); assets/js/post-toc.js adds the active-section highlight,
 * previous/next section buttons and the reading-progress line.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Give every H2 in the rendered content an ID and collect them.
 *
 * @param string $html Rendered post content.
 * @param bool   $tidy FAQs: headings such as Sources, References and Related questions stay on the page
 *                     as smaller (H3) headings and are not listed as sections.
 * @return array{html:string,items:array[]} Content with IDs, and items (id, text).
 */
function dns_v4_toc_build( $html, $tidy = false ) {
	$items = array();
	$used  = array();
	$html  = preg_replace_callback(
		'/<h2(\s[^>]*)?>(.*?)<\/h2>/is',
		function ( $m ) use ( &$items, &$used, $tidy ) {
			$attrs = isset( $m[1] ) ? $m[1] : '';
			$text  = trim( html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) );
			if ( '' === $text ) {
				return $m[0];
			}
			if ( $tidy && preg_match( '/^(sources?|references?|citations?|further reading|related( questions| articles| faqs)?)\b/i', $text ) ) {
				return '<h3' . $attrs . '>' . $m[2] . '</h3>';
			}
			if ( preg_match( '/\sid=(["\'])(.*?)\1/i', $attrs, $idm ) ) {
				$id = $idm[2];
			} else {
				$base = sanitize_title( $text );
				$base = '' !== $base ? $base : 'section-' . ( count( $items ) + 1 );
				$id   = $base;
				for ( $n = 2; in_array( $id, $used, true ); $n++ ) {
					$id = $base . '-' . $n;
				}
				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}
			$used[]  = $id;
			$items[] = array(
				'id'   => $id,
				'text' => $text,
			);
			return '<h2' . $attrs . '>' . $m[2] . '</h2>';
		},
		$html
	);
	return array(
		'html'  => $html,
		'items' => $items,
	);
}

/**
 * Keep the last two words of every paragraph together with a non-breaking
 * space, so a paragraph never ends with one word alone on its last line (the
 * fallback for browsers without `text-wrap: pretty`).
 *
 * @param string $html Rendered content.
 * @return string
 */
function dns_v4_no_widows( $html ) {
	return preg_replace( '/(\S+)[ 	]+([^\s<>&]+)([ 	]*)<\/p>/u', '$1&nbsp;$2$3</p>', $html );
}

/**
 * The script (tiny, deferred) on single posts and single FAQs.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_singular( array( 'post', DNS_V4_FAQ_CPT ) ) ) {
			return;
		}
		$file = DNS_V4_DIR . '/assets/js/post-toc.js';
		wp_enqueue_script( 'dns-v4-post-toc', DNS_V4_URI . '/assets/js/post-toc.js', array( 'dns-v4' ), file_exists( $file ) ? (string) filemtime( $file ) : DNS_V4_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	},
	20
);
