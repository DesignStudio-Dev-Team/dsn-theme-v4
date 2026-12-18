<?php
/**
 * Top banners: the title band at the top of inner pages (pages, shop, FAQs, Promotions, Portfolio,
 * Videos, Locations, Careers, About Us …) can wear one of a few looks: classic (each page's own),
 * deep dark, light, brand gradient, warm gradient, a slowly moving aurora, rippling blue water, a
 * custom two-colour gradient, or a custom picture, at a chosen height.
 *
 * The look is chosen for the whole site in Theme Settings → Design → Top banners, and can be changed
 * on a single page, post or content-type item in its "Top banner" box beside the editor. A content
 * type's list page (Promotions, Portfolio …) follows the page made for it, when there is one.
 *
 * Templates open their band with dns_v4_banner_class() and print dns_v4_banner_fx() inside it; the
 * look itself is CSS (assets/src/app.css, "Top banners"). Colours, picture and height reach the CSS
 * as custom properties printed once in the page head by dns_v4_banner_vars().
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * The looks a top banner can have.
 *
 * @return string[] key => label.
 */
function dns_v4_banner_styles() {
	return array(
		'classic'  => __( 'Classic — each page’s own look', 'dns-theme-v4' ),
		'dark'     => __( 'Deep dark', 'dns-theme-v4' ),
		'light'    => __( 'Light', 'dns-theme-v4' ),
		'brand'    => __( 'Brand gradient — your colours, dark to bright', 'dns-theme-v4' ),
		'warm'     => __( 'Warm gradient — dark with a glow of your accent colour', 'dns-theme-v4' ),
		'aurora'   => __( 'Aurora — soft colours drifting slowly', 'dns-theme-v4' ),
		'water'    => __( 'Water — a real water surface that ripples when the pointer moves', 'dns-theme-v4' ),
		'gradient' => __( 'Custom gradient — pick your own two colours', 'dns-theme-v4' ),
		'image'    => __( 'Custom picture — your own photo, softly darkened', 'dns-theme-v4' ),
	);
}

/**
 * Heights a top banner can have.
 *
 * @return string[] key => label.
 */
function dns_v4_banner_heights() {
	return array(
		'auto'   => __( 'Compact — as tall as its text', 'dns-theme-v4' ),
		'medium' => __( 'Medium', 'dns-theme-v4' ),
		'tall'   => __( 'Tall', 'dns-theme-v4' ),
		'xtall'  => __( 'Extra tall', 'dns-theme-v4' ),
	);
}

/**
 * How strongly a custom picture is darkened so the white title stays readable.
 *
 * @return string[] key => label.
 */
function dns_v4_banner_overlays() {
	return array(
		'light'  => __( 'Light', 'dns-theme-v4' ),
		'medium' => __( 'Medium', 'dns-theme-v4' ),
		'strong' => __( 'Strong', 'dns-theme-v4' ),
	);
}

/**
 * Directions of the custom gradient.
 *
 * @return string[] key => label.
 */
function dns_v4_banner_angles() {
	return array(
		'diag'  => __( 'Corner to corner', 'dns-theme-v4' ),
		'down'  => __( 'Top to bottom', 'dns-theme-v4' ),
		'right' => __( 'Left to right', 'dns-theme-v4' ),
	);
}

/**
 * The page behind this request, for reading its own banner choices.
 *
 * @return int Post ID, 0 when there is none.
 */
function dns_v4_banner_post_id() {
	if ( is_singular() ) {
		return (int) get_queried_object_id();
	}
	if ( function_exists( 'dns_v4_landing_page_id' ) ) {
		return (int) dns_v4_landing_page_id();
	}
	return 0;
}

/**
 * Everything about the banner of this page: the page's own choices (the Top banner box) over the
 * site's (Theme Settings → Design → Top banners).
 *
 * @return array { style, height, c1, c2, angle, image (attachment ID), overlay, ripple (bool) }
 */
function dns_v4_banner_settings() {
	static $cache = array();
	$id = dns_v4_banner_post_id();
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}
	$own = function ( $key ) use ( $id ) {
		return $id ? trim( (string) get_post_meta( $id, '_dns_v4_banner_' . $key, true ) ) : '';
	};
	$pick = function ( $value, $choices, $fallback ) {
		return isset( $choices[ $value ] ) ? $value : $fallback;
	};
	$site_style  = $pick( (string) dns_v4_opt( 'banner_style' ), dns_v4_banner_styles(), 'classic' );
	$site_height = $pick( (string) dns_v4_opt( 'banner_height' ), dns_v4_banner_heights(), 'auto' );
	$c1          = sanitize_hex_color( $own( 'c1' ) );
	$c2          = sanitize_hex_color( $own( 'c2' ) );
	$out         = array(
		'style'   => $pick( $own( 'style' ), dns_v4_banner_styles(), $site_style ),
		'height'  => $pick( $own( 'height' ), dns_v4_banner_heights(), $site_height ),
		'c1'      => $c1 ? $c1 : ( sanitize_hex_color( (string) dns_v4_opt( 'banner_color_1' ) ) ? sanitize_hex_color( (string) dns_v4_opt( 'banner_color_1' ) ) : '#12231c' ),
		'c2'      => $c2 ? $c2 : ( sanitize_hex_color( (string) dns_v4_opt( 'banner_color_2' ) ) ? sanitize_hex_color( (string) dns_v4_opt( 'banner_color_2' ) ) : '#23503f' ),
		'angle'   => $pick( (string) dns_v4_opt( 'banner_angle' ), dns_v4_banner_angles(), 'diag' ),
		'image'   => absint( $own( 'image' ) ) ? absint( $own( 'image' ) ) : absint( dns_v4_opt( 'banner_image' ) ),
		'overlay' => $pick( (string) dns_v4_opt( 'banner_overlay' ), dns_v4_banner_overlays(), 'medium' ),
		// The page's own On / Off (meta '1' / '0'), else the site tick.
		'ripple'  => in_array( $own( 'ripple' ), array( '0', '1' ), true ) ? '1' === $own( 'ripple' ) : (bool) dns_v4_opt( 'banner_ripple' ),
	);
	// A custom picture look without a picture is simply the deep dark look.
	if ( 'image' === $out['style'] && ! wp_get_attachment_image_url( $out['image'], 'full' ) ) {
		$out['style'] = 'dark';
	}
	$cache[ $id ] = $out;
	return $out;
}

/**
 * The banner look for this page.
 *
 * @return string A key of dns_v4_banner_styles().
 */
function dns_v4_banner_style() {
	$set = dns_v4_banner_settings();
	return $set['style'];
}

/**
 * Do the rings follow the pointer on this page's banner? (The Water look always has them.)
 *
 * @return bool
 */
function dns_v4_banner_ripple() {
	$set = dns_v4_banner_settings();
	return 'water' === $set['style'] || $set['ripple'];
}

/**
 * The look set for the whole site (Theme Settings → Design → Top banners).
 *
 * @return string A key of dns_v4_banner_styles().
 */
function dns_v4_banner_site_style() {
	$site = (string) dns_v4_opt( 'banner_style' );
	return isset( dns_v4_banner_styles()[ $site ] ) ? $site : 'classic';
}

/**
 * Brightness of a #rrggbb colour, 0 (black) to 1 (white).
 *
 * @param string $hex Colour.
 * @return float
 */
function dns_v4_banner_luminance( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return 0.0;
	}
	$lin = function ( $v ) {
		$v = $v / 255;
		return $v <= 0.03928 ? $v / 12.92 : pow( ( $v + 0.055 ) / 1.055, 2.4 );
	};
	return 0.2126 * $lin( hexdec( substr( $hex, 0, 2 ) ) ) + 0.7152 * $lin( hexdec( substr( $hex, 2, 2 ) ) ) + 0.0722 * $lin( hexdec( substr( $hex, 4, 2 ) ) );
}

/**
 * Classes for a banner's opening tag.
 *
 * @param string $tone The band's own tone: 'dark' or 'light' (what "Classic" shows).
 * @param array  $opts overflow (bool, default true: clip the glows; off where a dropdown must hang below).
 * @return string
 */
function dns_v4_banner_class( $tone = 'dark', $opts = array() ) {
	$set   = dns_v4_banner_settings();
	$style = $set['style'];
	$tone  = 'light' === $tone ? 'light' : 'dark';
	if ( 'classic' === $style ) {
		$now = $tone;
	} elseif ( 'gradient' === $style ) {
		// Text colour follows the chosen colours: dark text on a bright gradient, white on a dark one.
		$now = ( dns_v4_banner_luminance( $set['c1'] ) + dns_v4_banner_luminance( $set['c2'] ) ) / 2 > 0.4 ? 'light' : 'dark';
	} else {
		$now = 'light' === $style ? 'light' : 'dark';
	}
	$class = 'page-banner page-banner--' . $style . ' relative isolate';
	if ( 'auto' !== $set['height'] ) {
		$class .= ' page-banner--h-' . $set['height'];
	}
	if ( ! isset( $opts['overflow'] ) || $opts['overflow'] ) {
		$class .= ' overflow-hidden';
	}
	$class .= 'light' === $now ? ' bg-surface page-banner--on-light' : ' bg-ink text-white page-banner--on-dark';
	if ( $now !== $tone ) {
		$class .= ' page-banner--flip'; // The band's text colours were written for the other tone; CSS turns them around.
	}
	return $class;
}

/**
 * The decorative layers of a banner (gradient glow, aurora, water, picture). Nothing for the plain looks.
 */
function dns_v4_banner_fx() {
	$style  = dns_v4_banner_style();
	$ripple = dns_v4_banner_ripple();
	$layers = in_array( $style, array( 'brand', 'warm', 'aurora', 'water', 'image' ), true );
	if ( ! $layers && ! $ripple ) {
		return;
	}
	echo '<div class="banner-fx' . ( $layers ? ' banner-fx--' . esc_attr( $style ) : '' ) . '" aria-hidden="true">';
	if ( 'aurora' === $style ) {
		echo '<i class="banner-fx__blob banner-fx__blob--a"></i><i class="banner-fx__blob banner-fx__blob--b"></i><i class="banner-fx__blob banner-fx__blob--c"></i>';
	} elseif ( 'water' === $style ) {
		echo '<canvas class="banner-fx__canvas" data-banner-water></canvas>';
	} elseif ( $ripple ) {
		echo '<canvas class="banner-fx__canvas" data-banner-ripple></canvas>';
	}
	echo '</div>';
}

// The ripple script is only loaded where a banner has ripples.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( 'water' !== dns_v4_banner_style() && ! dns_v4_banner_ripple() ) {
			return;
		}
		$file = DNS_V4_DIR . '/assets/js/banner.js';
		wp_enqueue_script(
			'dns-v4-banner',
			DNS_V4_URI . '/assets/js/banner.js',
			array(),
			file_exists( $file ) ? (string) filemtime( $file ) : DNS_V4_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	},
	20
);

// The custom colours, picture and darkening, printed once in the head (every value is checked first).
add_action(
	'wp_head',
	function () {
		$set = dns_v4_banner_settings();
		if ( ! in_array( $set['style'], array( 'gradient', 'image' ), true ) ) {
			return;
		}
		$css = '';
		if ( 'gradient' === $set['style'] ) {
			$angles = array(
				'diag'  => '135deg',
				'down'  => '180deg',
				'right' => '90deg',
			);
			$css    = '--bn-c1:' . $set['c1'] . ';--bn-c2:' . $set['c2'] . ';--bn-angle:' . $angles[ $set['angle'] ] . ';';
		} else {
			$url     = wp_get_attachment_image_url( $set['image'], 'full' );
			$shade   = array(
				'light'  => '.35',
				'medium' => '.55',
				'strong' => '.72',
			);
			$css     = '--bn-img:url("' . esc_url_raw( (string) $url ) . '");--bn-shade:' . $shade[ $set['overlay'] ] . ';';
		}
		echo '<style id="dns-v4-banner-vars">.page-banner{' . $css . '}</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- hex colours, fixed keywords and an escaped URL only.
	},
	30
);

// ── Editor box: a page's own banner ───────────────────────────────────────────

add_action(
	'add_meta_boxes',
	function ( $post_type ) {
		$types = get_post_types( array( 'public' => true ) );
		unset( $types['attachment'] );
		if ( ! isset( $types[ $post_type ] ) ) {
			return;
		}
		add_meta_box(
			'dns_v4_banner_box',
			__( 'Top banner', 'dns-theme-v4' ),
			function ( $post ) {
				wp_nonce_field( 'dns_v4_banner_box', 'dns_v4_banner_nonce' );
				$val = function ( $key ) use ( $post ) {
					return (string) get_post_meta( $post->ID, '_dns_v4_banner_' . $key, true );
				};
				$site   = dns_v4_banner_site_style();
				$select = function ( $name, $label, $choices, $current ) use ( $site ) {
					echo '<p><label><strong>' . esc_html( $label ) . '</strong><select class="widefat" name="dns_v4_banner[' . esc_attr( $name ) . ']"' . ( 'style' === $name ? ' data-banner-look data-site="' . esc_attr( $site ) . '"' : '' ) . '><option value="">' . esc_html__( 'Site setting', 'dns-theme-v4' ) . '</option>';
					foreach ( $choices as $key => $text ) {
						echo '<option value="' . esc_attr( $key ) . '"' . selected( $current, $key, false ) . '>' . esc_html( $text ) . '</option>';
					}
					echo '</select></label></p>';
				};
				$select( 'style', __( 'Look', 'dns-theme-v4' ), dns_v4_banner_styles(), $val( 'style' ) );
				$select( 'height', __( 'Height', 'dns-theme-v4' ), dns_v4_banner_heights(), $val( 'height' ) );
				$select(
					'ripple',
					__( 'Ripples that follow the mouse', 'dns-theme-v4' ),
					array(
						'1' => __( 'On', 'dns-theme-v4' ),
						'0' => __( 'Off', 'dns-theme-v4' ),
					),
					$val( 'ripple' )
				);
				// Only the fields of the look in use are shown: the gradient colours for Custom gradient, the picture for Custom picture.
				$now = '' !== $val( 'style' ) && isset( dns_v4_banner_styles()[ $val( 'style' ) ] ) ? $val( 'style' ) : $site;
				echo '<div data-banner-for="gradient"' . ( 'gradient' === $now ? '' : ' hidden' ) . '><p class="description">' . esc_html__( 'Left on “Use the site’s”, the colours from Theme Settings are used.', 'dns-theme-v4' ) . '</p>';
				foreach ( array(
					'c1' => __( 'Gradient: first colour', 'dns-theme-v4' ),
					'c2' => __( 'Gradient: second colour', 'dns-theme-v4' ),
				) as $key => $label ) {
					$color = sanitize_hex_color( $val( $key ) );
					echo '<p><label><strong>' . esc_html( $label ) . '</strong><br><input type="color" name="dns_v4_banner[' . esc_attr( $key ) . ']" value="' . esc_attr( $color ? $color : '#12231c' ) . '"></label> <label><input type="checkbox" name="dns_v4_banner[' . esc_attr( $key ) . '_off]" value="1"' . checked( ! $color, true, false ) . '> ' . esc_html__( 'Use the site’s', 'dns-theme-v4' ) . '</label></p>';
				}
				echo '</div><div data-banner-for="image"' . ( 'image' === $now ? '' : ' hidden' ) . '><p><strong>' . esc_html__( 'Picture', 'dns-theme-v4' ) . '</strong><br>';
				dns_v4_admin_media_input( 'dns_v4_banner[image]', (int) $val( 'image' ) );
				echo '</p><p class="description">' . esc_html__( 'Left empty, the picture from Theme Settings is used.', 'dns-theme-v4' ) . '</p></div>';
				?>
				<script>
				( function () {
					var look = document.querySelector( '[data-banner-look]' );
					if ( ! look ) { return; }
					function show() {
						var now = look.value || look.getAttribute( 'data-site' );
						Array.prototype.forEach.call( document.querySelectorAll( '#dns_v4_banner_box [data-banner-for]' ), function ( box ) {
							box.hidden = box.getAttribute( 'data-banner-for' ) !== now;
						} );
					}
					look.addEventListener( 'change', show );
					show();
				}() );
				</script>
				<?php
			},
			null,
			'side',
			'default'
		);
	}
);

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['dns_v4_banner_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['dns_v4_banner_nonce'] ) ), 'dns_v4_banner_box' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
			return;
		}
		$in    = isset( $_POST['dns_v4_banner'] ) ? (array) wp_unslash( $_POST['dns_v4_banner'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
		$field = function ( $key ) use ( $in ) {
			return isset( $in[ $key ] ) && ! is_array( $in[ $key ] ) ? trim( (string) $in[ $key ] ) : '';
		};
		$save  = function ( $key, $value ) use ( $post_id ) {
			if ( '' === $value || 0 === $value ) {
				delete_post_meta( $post_id, '_dns_v4_banner_' . $key );
			} else {
				update_post_meta( $post_id, '_dns_v4_banner_' . $key, $value );
			}
		};
		$style  = sanitize_key( $field( 'style' ) );
		$height = sanitize_key( $field( 'height' ) );
		$save( 'style', isset( dns_v4_banner_styles()[ $style ] ) ? $style : '' );
		$save( 'height', isset( dns_v4_banner_heights()[ $height ] ) ? $height : '' );
		foreach ( array( 'c1', 'c2' ) as $key ) {
			$color = sanitize_hex_color( $field( $key ) );
			$save( $key, ! empty( $in[ $key . '_off' ] ) || ! $color ? '' : $color );
		}
		$ripple = $field( 'ripple' );
		$save( 'ripple', in_array( $ripple, array( '0', '1' ), true ) ? $ripple : '' );
		$save( 'image', absint( $field( 'image' ) ) );
	}
);
