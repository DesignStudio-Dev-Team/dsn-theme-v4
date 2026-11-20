<?php
/**
 * Video Library: the dealer's own videos, each on a "watch page" built for
 * Google video indexing (Search Console → Videos).
 *
 * - Turned on, named and given its web address under DesignStudio v4
 *   Theme Settings → Content Types (off by default). Videos are kept when it's off.
 * - Post type `dns_v4_video` at /{slug}/{video}/ (the watch page), the
 *   library at /{slug}/ and topics at /{slug}/topic/{topic}/.
 * - Self-hosted only: each video plays its MP4/WebM from the Media Library,
 *   never a YouTube/Vimeo embed. A video without a file isn't indexed.
 * - Transcript: typed in, or built from the captions (.vtt) file — which
 *   also shows as subtitles in the player. It's on the watch page and in
 *   the structured data.
 * - SEO: VideoObject structured data, a video sitemap at /video-sitemap.xml
 *   (listed in robots.txt) for Search Console.
 * - Admin: "Find embedded videos" lists every YouTube/Vimeo video used on
 *   the site, so the owner can download their originals (YouTube Studio,
 *   Vimeo) and upload them here.
 *
 * Markup: single-dns_v4_video.php, archive-dns_v4_video.php,
 * taxonomy-dns_v4_video_topic.php, template-parts/video/*.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_VIDEO_CPT', 'dns_v4_video' );
define( 'DNS_V4_VIDEO_TAX', 'dns_v4_video_topic' );

// ── Settings ──────────────────────────────────────────────────────────────────

/**
 * Is the Video Library turned on?
 *
 * @return bool
 */
function dns_v4_video_enabled() {
	return (bool) dns_v4_opt( 'video_enabled' );
}

/**
 * The Video Library's name as shown on the site.
 *
 * @param string $which 'name' (e.g. Video Library) or 'singular' (e.g. Video).
 * @return string
 */
function dns_v4_video_label( $which = 'name' ) {
	$value = trim( (string) dns_v4_opt( 'singular' === $which ? 'video_singular' : 'video_name' ) );
	if ( '' !== $value ) {
		return $value;
	}
	return 'singular' === $which ? __( 'Video', 'dns-theme-v4' ) : __( 'Video Library', 'dns-theme-v4' );
}

/**
 * The Video Library's web address (e.g. videos, video-library, watch).
 *
 * @return string
 */
function dns_v4_video_slug() {
	$slug = trim( sanitize_title( (string) dns_v4_opt( 'video_slug' ) ), '-' );
	return '' !== $slug ? $slug : 'videos';
}

// ── Post type, topics and the video sitemap address ───────────────────────────

add_action(
	'init',
	function () {
		$slug = dns_v4_video_slug();
		// Rewrite rules follow the switch and the web address, so neither needs "Save permalinks".
		$flag = DNS_V4_VERSION . '-vid1-' . ( dns_v4_video_enabled() ? $slug : 'off' );
		if ( dns_v4_video_enabled() ) {
			$name     = dns_v4_video_label();
			$singular = dns_v4_video_label( 'singular' );
			register_post_type(
				DNS_V4_VIDEO_CPT,
				array(
					'labels'        => array(
						'name'               => $name,
						'singular_name'      => $singular,
						'menu_name'          => $name,
						/* translators: %s: name for one video, e.g. Video */
						'add_new_item'       => sprintf( __( 'Add New %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: name for one video, e.g. Video */
						'edit_item'          => sprintf( __( 'Edit %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: name for one video, e.g. Video */
						'view_item'          => sprintf( __( 'View %s', 'dns-theme-v4' ), $singular ),
						/* translators: %s: Video Library name */
						'all_items'          => sprintf( __( 'All %s', 'dns-theme-v4' ), $name ),
						'not_found'          => __( 'Nothing here yet.', 'dns-theme-v4' ),
						'featured_image'     => __( 'Thumbnail', 'dns-theme-v4' ),
						'set_featured_image' => __( 'Set thumbnail', 'dns-theme-v4' ),
					),
					'public'        => true,
					'show_in_rest'  => true,
					'has_archive'   => $slug,
					'rewrite'       => array(
						'slug'       => $slug,
						'with_front' => false,
					),
					'menu_icon'     => 'dashicons-video-alt3',
					'menu_position' => 23,
					'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				)
			);
			register_taxonomy(
				DNS_V4_VIDEO_TAX,
				DNS_V4_VIDEO_CPT,
				array(
					'labels'            => array(
						'name'          => __( 'Video topics', 'dns-theme-v4' ),
						'singular_name' => __( 'Video topic', 'dns-theme-v4' ),
						'all_items'     => __( 'All topics', 'dns-theme-v4' ),
						'edit_item'     => __( 'Edit topic', 'dns-theme-v4' ),
						'add_new_item'  => __( 'Add new topic', 'dns-theme-v4' ),
					),
					'public'            => true,
					'hierarchical'      => true,
					'show_in_rest'      => true,
					'show_admin_column' => true,
					'rewrite'           => array(
						'slug'       => $slug . '/topic',
						'with_front' => false,
					),
				)
			);
			add_rewrite_rule( '^video-sitemap\.xml$', 'index.php?dns_v4_video_sitemap=1', 'top' );
		}
		if ( get_option( 'dns_v4_video_rewrite' ) !== $flag ) {
			flush_rewrite_rules( false );
			update_option( 'dns_v4_video_rewrite', $flag );
		}
	}
);

add_filter(
	'query_vars',
	function ( $vars ) {
		$vars[] = 'dns_v4_video_sitemap';
		return $vars;
	}
);

// The watch page rules (/{slug}/x/y attachments) would swallow /{slug}/topic/{topic}/: topic rules go first.
add_filter(
	'rewrite_rules_array',
	function ( $rules ) {
		$base = dns_v4_video_slug() . '/topic/';
		$top  = array();
		foreach ( $rules as $regex => $query ) {
			if ( 0 === strpos( $regex, $base ) ) {
				$top[ $regex ] = $query;
				unset( $rules[ $regex ] );
			}
		}
		return $top + $rules;
	}
);

// Library and topic pages: 12 videos a page, newest first.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( DNS_V4_VIDEO_CPT ) || $query->is_tax( DNS_V4_VIDEO_TAX ) ) ) {
			$query->set( 'posts_per_page', 12 );
		}
	}
);

// ── Data ──────────────────────────────────────────────────────────────────────

/**
 * Seconds as "3:45" / "1:02:07".
 *
 * @param int $seconds Seconds.
 * @return string
 */
function dns_v4_video_clock( $seconds ) {
	$seconds = (int) $seconds;
	$h       = (int) floor( $seconds / 3600 );
	$m       = (int) floor( ( $seconds % 3600 ) / 60 );
	$s       = $seconds % 60;
	return $h ? sprintf( '%d:%02d:%02d', $h, $m, $s ) : sprintf( '%d:%02d', $m, $s );
}

/**
 * Everything the templates need about a video.
 *
 * @param int|WP_Post $post Video.
 * @return array Empty when it doesn't exist.
 */
function dns_v4_video( $post ) {
	static $cache = array();
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$id = (int) $post->ID;
	if ( isset( $cache[ $id ] ) ) {
		return $cache[ $id ];
	}
	$file    = absint( get_post_meta( $id, '_dns_v4_video_file', true ) );
	$meta    = $file ? wp_get_attachment_metadata( $file ) : array();
	$meta    = is_array( $meta ) ? $meta : array();
	$seconds = isset( $meta['length'] ) ? (int) $meta['length'] : 0;
	$vtt     = absint( get_post_meta( $id, '_dns_v4_video_vtt', true ) );
	$text    = trim( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
	$topics  = get_the_terms( $id, DNS_V4_VIDEO_TAX );

	$cache[ $id ] = array(
		'id'          => $id,
		'url'         => get_permalink( $id ),
		'title'       => get_the_title( $id ),
		'file'        => $file,
		'src'         => $file ? (string) wp_get_attachment_url( $file ) : '',
		'mime'        => $file ? (string) get_post_mime_type( $file ) : '',
		'width'       => isset( $meta['width'] ) ? (int) $meta['width'] : 0,
		'height'      => isset( $meta['height'] ) ? (int) $meta['height'] : 0,
		'seconds'     => $seconds,
		'clock'       => $seconds ? dns_v4_video_clock( $seconds ) : '',
		'iso'         => $seconds ? 'PT' . ( $seconds >= 3600 ? floor( $seconds / 3600 ) . 'H' : '' ) . ( $seconds >= 60 ? floor( ( $seconds % 3600 ) / 60 ) . 'M' : '' ) . ( $seconds % 60 ) . 'S' : '',
		'thumb'       => has_post_thumbnail( $id ) ? (int) get_post_thumbnail_id( $id ) : 0,
		'vtt'         => $vtt ? (string) wp_get_attachment_url( $vtt ) : '',
		'transcript'  => trim( (string) get_post_meta( $id, '_dns_v4_video_transcript', true ) ),
		// Short description for cards, search results and structured data.
		'description' => has_excerpt( $id ) ? wp_strip_all_tags( get_the_excerpt( $id ) ) : wp_trim_words( '' !== $text ? $text : get_the_title( $id ), 30, '…' ),
		'topics'      => $topics && ! is_wp_error( $topics ) ? $topics : array(),
	);
	return $cache[ $id ];
}

/**
 * Can this video be indexed — a self-hosted file and a thumbnail?
 *
 * @param array $v dns_v4_video() data.
 * @return bool
 */
function dns_v4_video_indexable( $v ) {
	return $v && $v['src'] && $v['thumb'];
}

/**
 * Published videos with a file, newest first.
 *
 * @param int   $count   How many.
 * @param int[] $exclude IDs to leave out.
 * @param int   $topic   Only this topic (term ID; 0 = any).
 * @return WP_Post[]
 */
function dns_v4_video_list( $count = 4, $exclude = array(), $topic = 0 ) {
	if ( ! dns_v4_video_enabled() ) {
		return array();
	}
	$args = array(
		'post_type'        => DNS_V4_VIDEO_CPT,
		'post_status'      => 'publish',
		'numberposts'      => $count,
		'post__not_in'     => array_map( 'absint', (array) $exclude ),
		'meta_key'         => '_dns_v4_video_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'suppress_filters' => false,
	);
	if ( $topic ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => DNS_V4_VIDEO_TAX,
				'terms'    => array( (int) $topic ),
			),
		);
	}
	return get_posts( $args );
}

/**
 * Plain-text transcript from a WebVTT captions file: cue text only, joined
 * into paragraphs (a new one after each pause of 2+ seconds), with the
 * repeats of auto-generated captions removed.
 *
 * @param int $attachment_id The .vtt file.
 * @return string
 */
function dns_v4_video_vtt_to_text( $attachment_id ) {
	$path = $attachment_id ? get_attached_file( $attachment_id ) : '';
	if ( ! $path || ! is_readable( $path ) || filesize( $path ) > 2 * MB_IN_BYTES ) {
		return '';
	}
	$raw   = str_replace( array( "\r\n", "\r" ), "\n", (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local upload.
	$paras = array();
	$words = array();
	$last  = '';
	$end   = 0.0;
	foreach ( preg_split( '/\n{2,}/', $raw ) as $block ) {
		$lines = array_values( array_filter( array_map( 'trim', explode( "\n", $block ) ), 'strlen' ) );
		$cue   = null;
		foreach ( $lines as $i => $line ) {
			if ( preg_match( '/^(?:(\d+):)?(\d{2}):(\d{2})[.,](\d{3})\s+-->\s+(?:(\d+):)?(\d{2}):(\d{2})[.,](\d{3})/', $line, $t ) ) {
				$cue = array(
					'start' => (int) $t[1] * 3600 + (int) $t[2] * 60 + (int) $t[3] + (int) $t[4] / 1000,
					'end'   => (int) $t[5] * 3600 + (int) $t[6] * 60 + (int) $t[7] + (int) $t[8] / 1000,
					'text'  => array_slice( $lines, $i + 1 ),
				);
				break;
			}
		}
		if ( ! $cue ) {
			continue; // WEBVTT header, NOTE, STYLE or REGION blocks.
		}
		if ( $words && $cue['start'] - $end >= 2 ) {
			$paras[] = implode( ' ', $words );
			$words   = array();
		}
		$end = $cue['end'];
		foreach ( $cue['text'] as $line ) {
			$line = trim( html_entity_decode( wp_strip_all_tags( preg_replace( '/<[^>]+>/', ' ', $line ) ), ENT_QUOTES, 'UTF-8' ) );
			$line = preg_replace( '/\s+/', ' ', $line );
			if ( '' === $line || $line === $last ) {
				continue;
			}
			// Rolling auto-captions repeat the previous line at the start of the next one.
			if ( '' !== $last && 0 === strpos( $line, $last ) ) {
				$line = trim( substr( $line, strlen( $last ) ) );
			}
			$last = $line;
			if ( '' !== $line ) {
				$words[] = $line;
			}
		}
	}
	if ( $words ) {
		$paras[] = implode( ' ', $words );
	}
	return trim( implode( "\n\n", $paras ) );
}

// ── Admin: video details ──────────────────────────────────────────────────────

add_action(
	'add_meta_boxes',
	function () {
		if ( dns_v4_video_enabled() ) {
			/* translators: %s: name for one video, e.g. Video */
			add_meta_box( 'dns_v4_video', sprintf( __( '%s file, captions & transcript', 'dns-theme-v4' ), dns_v4_video_label( 'singular' ) ), 'dns_v4_video_meta_box', DNS_V4_VIDEO_CPT, 'normal', 'high' );
		}
	}
);

/**
 * Media Library picker for one file (assets/js/admin.js [data-media]).
 *
 * @param string $name  Input name.
 * @param int    $id    Attachment ID.
 * @param string $type  Library filter (video, text…).
 * @param string $label Button text.
 */
function dns_v4_video_picker( $name, $id, $type, $label ) {
	echo '<span class="dns-v4-media" data-media data-media-type="' . esc_attr( $type ) . '"><input type="hidden" name="' . esc_attr( $name ) . '" value="' . ( $id ? (int) $id : '' ) . '" data-media-input>';
	echo '<span class="dns-v4-media__preview" data-media-preview>' . ( $id ? '<span class="dns-v4-media__file">' . esc_html( basename( (string) get_attached_file( $id ) ) ) . '</span>' : '' ) . '</span>';
	echo '<button type="button" class="button" data-media-pick>' . esc_html( $label ) . '</button> <button type="button" class="button-link" data-media-clear>' . esc_html__( 'Remove', 'dns-theme-v4' ) . '</button></span>';
}

/**
 * Render the video details box.
 *
 * @param WP_Post $post Video.
 */
function dns_v4_video_meta_box( $post ) {
	wp_nonce_field( 'dns_v4_video', 'dns_v4_video_nonce' );
	$v = dns_v4_video( $post );
	if ( ! $v['src'] ) {
		echo '<div class="notice notice-warning inline"><p>' . esc_html__( 'Choose the video file (MP4) below. Without it the watch page shows no video and Google won’t index it.', 'dns-theme-v4' ) . '</p></div>';
	} elseif ( ! $v['thumb'] ) {
		echo '<div class="notice notice-warning inline"><p>' . esc_html__( 'Set a Thumbnail (right-hand box). Google needs it to show the video in search results.', 'dns-theme-v4' ) . '</p></div>';
	}
	echo '<p><strong>' . esc_html__( 'Video file', 'dns-theme-v4' ) . '</strong> <span class="description">(' . esc_html__( 'MP4 (H.264) plays everywhere; upload it to the Media Library. To use a video that’s on YouTube or Vimeo, download your original from YouTube Studio or Vimeo first.', 'dns-theme-v4' ) . ')</span></p>';
	dns_v4_video_picker( 'dns_v4_video[file]', $v['file'], 'video', __( 'Choose video', 'dns-theme-v4' ) );
	if ( $v['clock'] ) {
		/* translators: 1: length, e.g. 3:45, 2: width, 3: height */
		echo '<p class="description">' . esc_html( sprintf( __( 'Length %1$s · %2$d × %3$d', 'dns-theme-v4' ), $v['clock'], $v['width'], $v['height'] ) ) . '</p>';
	}
	echo '<p style="margin-top:18px"><strong>' . esc_html__( 'Captions file (.vtt)', 'dns-theme-v4' ) . '</strong> <span class="description">(' . esc_html__( 'optional — shown as subtitles in the player. YouTube Studio → Subtitles lets you download your video’s captions as .vtt.', 'dns-theme-v4' ) . ')</span></p>';
	dns_v4_video_picker( 'dns_v4_video[vtt]', absint( get_post_meta( $post->ID, '_dns_v4_video_vtt', true ) ), 'text', __( 'Choose captions', 'dns-theme-v4' ) );
	echo '<p style="margin-top:18px"><label for="dns-v4-video-transcript"><strong>' . esc_html__( 'Transcript', 'dns-theme-v4' ) . '</strong> <span class="description">(' . esc_html__( 'everything said in the video, shown on the watch page and given to Google. Leave it empty and save to build it from the captions file.', 'dns-theme-v4' ) . ')</span></label></p>';
	echo '<textarea class="widefat" rows="10" id="dns-v4-video-transcript" name="dns_v4_video[transcript]">' . esc_textarea( $v['transcript'] ) . '</textarea>';
	echo '<p class="description">' . esc_html__( 'The main editor is the description under the video; the Excerpt box is the short summary used on cards and in search results.', 'dns-theme-v4' ) . '</p>';
}

add_action(
	'save_post_' . DNS_V4_VIDEO_CPT,
	function ( $post_id ) {
		if ( ! isset( $_POST['dns_v4_video_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_video_nonce'] ), 'dns_v4_video' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in   = isset( $_POST['dns_v4_video'] ) ? wp_unslash( $_POST['dns_v4_video'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
		$file = absint( isset( $in['file'] ) ? $in['file'] : 0 );
		$vtt  = absint( isset( $in['vtt'] ) ? $in['vtt'] : 0 );
		// Only real video / captions files from the Media Library.
		$file = $file && 0 === strpos( (string) get_post_mime_type( $file ), 'video/' ) ? $file : 0;
		$vtt  = $vtt && preg_match( '/\.vtt$/i', (string) get_attached_file( $vtt ) ) ? $vtt : 0;
		foreach ( array( '_dns_v4_video_file' => $file, '_dns_v4_video_vtt' => $vtt ) as $key => $value ) {
			if ( $value ) {
				update_post_meta( $post_id, $key, $value );
			} else {
				delete_post_meta( $post_id, $key );
			}
		}
		$transcript = trim( sanitize_textarea_field( isset( $in['transcript'] ) ? $in['transcript'] : '' ) );
		if ( '' === $transcript && $vtt ) {
			$transcript = dns_v4_video_vtt_to_text( $vtt );
		}
		update_post_meta( $post_id, '_dns_v4_video_transcript', mb_substr( $transcript, 0, 100000 ) );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		$screen = get_current_screen();
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! $screen || DNS_V4_VIDEO_CPT !== $screen->post_type ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
		wp_add_inline_style( 'common', '.dns-v4-media{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.dns-v4-media__file{font-weight:600}' );
	}
);

// The Media Library accepts captions files.
add_filter(
	'upload_mimes',
	function ( $mimes ) {
		if ( dns_v4_video_enabled() ) {
			$mimes['vtt'] = 'text/vtt';
		}
		return $mimes;
	}
);

// ── SEO: titles, noindex, structured data, video sitemap ──────────────────────

/**
 * Is this request one of the Video Library pages?
 *
 * @return bool
 */
function dns_v4_is_video_page() {
	return dns_v4_video_enabled() && ( is_singular( DNS_V4_VIDEO_CPT ) || is_post_type_archive( DNS_V4_VIDEO_CPT ) || is_tax( DNS_V4_VIDEO_TAX ) );
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( ! dns_v4_is_video_page() ) {
			return $title;
		}
		$site = get_bloginfo( 'name' );
		if ( is_singular( DNS_V4_VIDEO_CPT ) ) {
			/* translators: 1: video title, 2: name for one video, e.g. Video, 3: site name */
			return sprintf( __( '%1$s (%2$s) | %3$s', 'dns-theme-v4' ), single_post_title( '', false ), dns_v4_video_label( 'singular' ), $site );
		}
		if ( is_tax( DNS_V4_VIDEO_TAX ) ) {
			return single_term_title( '', false ) . ' — ' . dns_v4_video_label() . ' | ' . $site;
		}
		return dns_v4_video_label() . ' | ' . $site;
	},
	20
);

// A watch page without a self-hosted video has nothing for Google to index.
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( dns_v4_video_enabled() && is_singular( DNS_V4_VIDEO_CPT ) && ! dns_v4_video( get_queried_object_id() )['src'] ) {
			$robots['noindex'] = true;
		}
		return $robots;
	}
);

/**
 * A video as a schema.org VideoObject (what Google needs to index it).
 *
 * @param array $v    dns_v4_video() data.
 * @param bool  $full Include the transcript.
 * @return array
 */
function dns_v4_video_schema( $v, $full = false ) {
	$data = array(
		'@type'        => 'VideoObject',
		'name'         => wp_strip_all_tags( $v['title'] ),
		'description'  => $v['description'],
		'thumbnailUrl' => array_values( array_filter( array( wp_get_attachment_image_url( $v['thumb'], 'full' ), wp_get_attachment_image_url( $v['thumb'], 'dns-v4-card' ) ) ) ),
		'uploadDate'   => get_the_date( 'c', $v['id'] ),
		'contentUrl'   => $v['src'],
		'url'          => $v['url'],
		'inLanguage'   => get_bloginfo( 'language' ),
		'publisher'    => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
	);
	if ( $v['iso'] ) {
		$data['duration'] = $v['iso'];
	}
	if ( $v['width'] && $v['height'] ) {
		$data['width']  = $v['width'];
		$data['height'] = $v['height'];
	}
	if ( $full && '' !== $v['transcript'] ) {
		$data['transcript'] = $v['transcript'];
	}
	return $data;
}

add_action(
	'wp_head',
	function () {
		if ( ! dns_v4_is_video_page() ) {
			return;
		}
		$data = null;
		if ( is_singular( DNS_V4_VIDEO_CPT ) ) {
			$v = dns_v4_video( get_queried_object_id() );
			if ( dns_v4_video_indexable( $v ) ) {
				$data = array( '@context' => 'https://schema.org' ) + dns_v4_video_schema( $v, true );
			}
		} else {
			global $wp_query;
			$items = array();
			foreach ( (array) $wp_query->posts as $p ) {
				$v = dns_v4_video( $p );
				if ( dns_v4_video_indexable( $v ) ) {
					$items[] = array(
						'@type'    => 'ListItem',
						'position' => count( $items ) + 1,
						'url'      => $v['url'],
					);
				}
			}
			if ( $items ) {
				$data = array(
					'@context'        => 'https://schema.org',
					'@type'           => 'ItemList',
					'itemListElement' => $items,
				);
			}
		}
		if ( $data ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
		}
	},
	30
);

/**
 * The video sitemap's address.
 *
 * @return string
 */
function dns_v4_video_sitemap_url() {
	return home_url( '/video-sitemap.xml' );
}

// Video sitemap (/video-sitemap.xml): every watch page with its video, for Search Console.
add_action(
	'template_redirect',
	function () {
		if ( ! get_query_var( 'dns_v4_video_sitemap' ) ) {
			return;
		}
		if ( ! dns_v4_video_enabled() ) {
			status_header( 404 );
			return;
		}
		$posts = get_posts(
			array(
				'post_type'        => DNS_V4_VIDEO_CPT,
				'post_status'      => 'publish',
				'numberposts'      => 1000,
				'suppress_filters' => false,
			)
		);
		$xml   = function ( $text ) {
			return esc_xml( (string) $text );
		};
		status_header( 200 );
		header( 'Content-Type: application/xml; charset=UTF-8' );
		header( 'X-Robots-Tag: noindex, follow' );
		echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
		echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:video="http://www.google.com/schemas/sitemap-video/1.1">' . "\n";
		foreach ( $posts as $p ) {
			$v = dns_v4_video( $p );
			if ( ! dns_v4_video_indexable( $v ) ) {
				continue;
			}
			echo "\t<url>\n\t\t<loc>" . $xml( $v['url'] ) . "</loc>\n\t\t<video:video>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_xml.
			echo "\t\t\t<video:thumbnail_loc>" . $xml( wp_get_attachment_image_url( $v['thumb'], 'full' ) ) . "</video:thumbnail_loc>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo "\t\t\t<video:title>" . $xml( wp_strip_all_tags( $v['title'] ) ) . "</video:title>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo "\t\t\t<video:description>" . $xml( mb_substr( $v['description'], 0, 2048 ) ) . "</video:description>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo "\t\t\t<video:content_loc>" . $xml( $v['src'] ) . "</video:content_loc>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			if ( $v['seconds'] ) {
				echo "\t\t\t<video:duration>" . (int) $v['seconds'] . "</video:duration>\n";
			}
			echo "\t\t\t<video:publication_date>" . $xml( get_the_date( 'c', $v['id'] ) ) . "</video:publication_date>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo "\t\t</video:video>\n\t</url>\n";
		}
		echo '</urlset>';
		exit;
	},
	1 // Before redirect_canonical, which would add a trailing slash to the .xml address.
);

add_filter(
	'robots_txt',
	function ( $output, $public ) {
		return dns_v4_video_enabled() && $public ? $output . "\nSitemap: " . dns_v4_video_sitemap_url() . "\n" : $output;
	},
	10,
	2
);

// ── Admin: find embedded YouTube / Vimeo videos ───────────────────────────────

add_action(
	'admin_menu',
	function () {
		if ( dns_v4_video_enabled() ) {
			add_submenu_page( 'edit.php?post_type=' . DNS_V4_VIDEO_CPT, __( 'Find embedded videos', 'dns-theme-v4' ), __( 'Find embedded videos', 'dns-theme-v4' ), 'edit_posts', 'dns-v4-find-videos', 'dns_v4_video_find_page' );
		}
	}
);

/**
 * YouTube / Vimeo videos used anywhere on the site (content and fields),
 * grouped by where they appear.
 *
 * @return array[] Each: post (WP_Post), urls (string[]).
 */
function dns_v4_video_find_embeds() {
	global $wpdb;
	$like  = array( '%youtube.com%', '%youtu.be%', '%vimeo.com%' );
	$where = implode( ' OR ', array_fill( 0, count( $like ), 'post_content LIKE %s' ) );
	// phpcs:disable WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- read-only admin report; placeholders built above.
	$from_content = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_status IN ('publish','draft','pending','private','future') AND post_type NOT IN ('revision','nav_menu_item','customize_changeset','oembed_cache') AND ( {$where} ) LIMIT 500", $like ) );
	$from_meta    = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT pm.post_id FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE p.post_status IN ('publish','draft','pending','private','future') AND p.post_type NOT IN ('revision','nav_menu_item','oembed_cache') AND pm.meta_key NOT LIKE '\_oembed%%' AND ( pm.meta_value LIKE %s OR pm.meta_value LIKE %s OR pm.meta_value LIKE %s ) LIMIT 500", $like ) );
	// phpcs:enable
	$out = array();
	foreach ( array_unique( array_map( 'intval', array_merge( $from_content, $from_meta ) ) ) as $id ) {
		$post = get_post( $id );
		if ( ! $post ) {
			continue;
		}
		$hay = $post->post_content;
		foreach ( get_post_meta( $id ) as $key => $values ) {
			if ( 0 !== strpos( $key, '_oembed' ) ) {
				$hay .= ' ' . implode( ' ', array_map( 'maybe_serialize', $values ) );
			}
		}
		preg_match_all( '#(?:https?:)?//(?:www\.|m\.|player\.)?(?:youtube\.com/(?:watch\?v=|embed/|shorts/|live/)|youtu\.be/|vimeo\.com/(?:video/)?)[A-Za-z0-9_\-]{6,}[^\s"\'<>\]]*#i', $hay, $m );
		$urls = array();
		foreach ( $m[0] as $url ) {
			$url          = html_entity_decode( $url, ENT_QUOTES, 'UTF-8' ); // Links in post HTML carry &amp;.
			$url          = 0 === strpos( $url, '//' ) ? 'https:' . $url : $url;
			$urls[ $url ] = true;
		}
		if ( $urls ) {
			$out[] = array(
				'post' => $post,
				'urls' => array_keys( $urls ),
			);
		}
	}
	return $out;
}

/**
 * Render the "Find embedded videos" screen.
 */
function dns_v4_video_find_page() {
	$rows = dns_v4_video_find_embeds();
	echo '<div class="wrap"><h1>' . esc_html__( 'Find embedded videos', 'dns-theme-v4' ) . '</h1>';
	echo '<p style="max-width:780px">' . esc_html__( 'Every YouTube and Vimeo video used on this site. Google indexes a video on your own site only when it plays from your own files, so for each one you own: download the original (YouTube Studio → Content → ⋮ → Download, or Vimeo → Download), upload it to the Media Library, and add it to the Video Library. Then you can replace the embed with a link to its watch page.', 'dns-theme-v4' ) . '</p>';
	if ( ! $rows ) {
		echo '<p><strong>' . esc_html__( 'No YouTube or Vimeo videos found.', 'dns-theme-v4' ) . '</strong></p></div>';
		return;
	}
	/* translators: 1: number of videos, 2: number of places */
	echo '<p><strong>' . esc_html( sprintf( __( '%1$d videos in %2$d places.', 'dns-theme-v4' ), count( array_unique( call_user_func_array( 'array_merge', wp_list_pluck( $rows, 'urls' ) ) ) ), count( $rows ) ) ) . '</strong></p>';
	echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Where', 'dns-theme-v4' ) . '</th><th>' . esc_html__( 'Type', 'dns-theme-v4' ) . '</th><th>' . esc_html__( 'Videos', 'dns-theme-v4' ) . '</th></tr></thead><tbody>';
	foreach ( $rows as $row ) {
		$post = $row['post'];
		$type = get_post_type_object( $post->post_type );
		$edit = get_edit_post_link( $post->ID );
		echo '<tr><td><strong>' . ( $edit ? '<a href="' . esc_url( $edit ) . '">' : '' ) . esc_html( get_the_title( $post ) ? get_the_title( $post ) : '#' . $post->ID ) . ( $edit ? '</a>' : '' ) . '</strong>';
		if ( 'publish' === $post->post_status ) {
			echo ' · <a href="' . esc_url( get_permalink( $post ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'View', 'dns-theme-v4' ) . '</a>';
		}
		echo '</td><td>' . esc_html( $type ? $type->labels->singular_name : $post->post_type ) . '</td><td>';
		foreach ( $row['urls'] as $url ) {
			echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $url ) . '</a><br>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table></div>';
}
