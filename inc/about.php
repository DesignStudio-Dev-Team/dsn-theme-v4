<?php
/**
 * About Us landing page: the "About Us" page template (page-templates/about.php).
 *
 * One page, edited in the page editor, built from blocks that each hide
 * themselves when they are empty: a hero that sets the business up as the
 * regional leader (with numbers that count up), the story (the page text),
 * showrooms and storefront photos, the team (filterable by group or place),
 * a company timeline, social posts and reels, careers, local partners,
 * sponsorships, awards and a customer-support promise. A sticky "On this page"
 * bar jumps between the blocks that are showing.
 *
 * - Showrooms come from Locations (inc/locations.php), or the main address
 *   under Theme Settings → General when Locations is off.
 * - Careers lists the newest open jobs from the Careers content type
 *   (inc/careers.php) when it is on; otherwise it shows a short text and a link.
 * - Lists (team, timeline, social …) are "repeater" fields in the page box
 *   (inc/meta-boxes.php). Markup: template-parts/about/*, script: assets/js/about.js.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

// ── Settings: the page box ────────────────────────────────────────────────────

/**
 * Block order and the name each block has in the "On this page" bar.
 *
 * @return string[] key => label.
 */
function dns_v4_about_blocks() {
	return array(
		'story'     => __( 'Our story', 'dns-theme-v4' ),
		'locations' => __( 'Visit us', 'dns-theme-v4' ),
		'team'      => __( 'Our team', 'dns-theme-v4' ),
		'timeline'  => __( 'Our journey', 'dns-theme-v4' ),
		'social'    => __( 'On social', 'dns-theme-v4' ),
		'careers'   => __( 'Careers', 'dns-theme-v4' ),
		'partners'  => __( 'Partners', 'dns-theme-v4' ),
		'sponsors'  => __( 'Community', 'dns-theme-v4' ),
		'awards'    => __( 'Awards', 'dns-theme-v4' ),
		'support'   => __( 'Support', 'dns-theme-v4' ),
	);
}

/**
 * The About Us page's fields (a group of dns_v4_meta_groups()).
 *
 * @return array title + fields.
 */
function dns_v4_about_group() {
	$p   = '_dns_v4_about_';
	// A section starts open when it already has content (the first two always start open).
	$open = array(
		'locations' => 'locations_title,locations_text,storefronts',
		'team'      => 'team,team_title,team_text',
		'timeline'  => 'timeline,timeline_title,timeline_text',
		'social'    => 'social,social_title,social_text',
		'careers'   => 'careers_title,careers_text,careers_link',
		'partners'  => 'partners,partners_title,partners_text',
		'sponsors'  => 'sponsors,sponsors_title,sponsors_text',
		'awards'    => 'awards,awards_title,awards_text',
		'support'   => 'support,support_title,support_text',
	);
	$h   = function ( $key, $label, $desc = '' ) use ( $p, $open ) {
		$field = array( 'type' => 'heading', 'label' => $label, 'desc' => $desc );
		if ( isset( $open[ $key ] ) ) {
			$field['open'] = implode( ',', array_map( function ( $k ) use ( $p ) {
				return $p . $k;
			}, explode( ',', $open[ $key ] ) ) );
		}
		return array( $p . 'h_' . $key => $field );
	};
	$top = function ( $key, $label_title, $label_text ) use ( $p ) {
		return array(
			$p . $key . '_title' => array( 'type' => 'text', 'label' => $label_title ),
			$p . $key . '_text'  => array( 'type' => 'textarea', 'label' => $label_text ),
		);
	};
	$show = function ( $key, $label ) use ( $p ) {
		return array( $p . $key . '_show' => array( 'type' => 'checkbox', 'label' => $label, 'default' => '1' ) );
	};
	$title_hint = __( 'Heading (blank = the standard one)', 'dns-theme-v4' );
	$text_hint  = __( 'Short intro under the heading (optional)', 'dns-theme-v4' );

	$fields = array();
	$fields = array_merge(
		$fields,
		$h( 'hero', __( 'Top of the page', 'dns-theme-v4' ), __( 'The first thing visitors see: say who you are and why you are the local leader. The page title is the headline unless you write a different one here.', 'dns-theme-v4' ) ),
		array(
			$p . 'hero_title'   => array( 'type' => 'text', 'label' => __( 'Headline (blank = the page title)', 'dns-theme-v4' ) ),
			$p . 'hero_text'    => array( 'type' => 'textarea', 'label' => __( 'Short text under the headline', 'dns-theme-v4' ) ),
			$p . 'hero_image'   => array( 'type' => 'media', 'label' => __( 'Photo (your showroom, your team or a customer’s backyard; blank = the featured image)', 'dns-theme-v4' ) ),
			$p . 'hero_regions' => array( 'type' => 'text', 'label' => __( 'Towns or regions you serve', 'dns-theme-v4' ), 'desc' => __( 'Separate them with commas, for example Minneapolis, St. Paul, Eden Prairie.', 'dns-theme-v4' ) ),
			$p . 'hero_stats'   => array(
				'type'  => 'repeater',
				'rows'  => 4,
				'add'   => __( 'Add a number', 'dns-theme-v4' ),
				'label' => __( 'Your numbers — they count up when visitors scroll to them. Best with 3 or 4 (e.g. 25+ · Years in business, 12,000 · Happy families).', 'dns-theme-v4' ),
				'sub'   => array(
					'value' => 'text:Number (e.g. 25+)',
					'label' => 'text*:What it counts (e.g. Years in business)',
				),
			),
		),
		$h( 'story', __( 'Our story', 'dns-theme-v4' ), __( 'The page text above (the big box) is your story. Add a photo beside it here.', 'dns-theme-v4' ) ),
		array(
			$p . 'story_title' => array( 'type' => 'text', 'label' => $title_hint ),
			$p . 'story_image' => array( 'type' => 'media', 'label' => __( 'Photo beside the story', 'dns-theme-v4' ) ),
		),
		$h( 'locations', __( 'Locations and storefronts', 'dns-theme-v4' ), __( 'Your showrooms come from Locations in the admin menu (or the main address under Theme Settings → General). Add photos of your storefronts and showroom floors here.', 'dns-theme-v4' ) ),
		$show( 'locations', __( 'Show the locations block', 'dns-theme-v4' ) ),
		$top( 'locations', $title_hint, $text_hint ),
		array(
			$p . 'storefronts' => array(
				'type'  => 'repeater',
				'rows'  => 8,
				'add'   => __( 'Add a photo', 'dns-theme-v4' ),
				'label' => __( 'Storefront and showroom photos', 'dns-theme-v4' ),
				'sub'   => array(
					'image'   => 'media:Photo',
					'caption' => 'text*:Caption (e.g. Our Eden Prairie showroom)',
				),
			),
		),
		$h( 'team', __( 'Team', 'dns-theme-v4' ), __( 'Give people a “Group” (a department or a showroom) and visitors can filter the team by it.', 'dns-theme-v4' ) ),
		$top( 'team', $title_hint, $text_hint ),
		array(
			$p . 'team' => array(
				'type'  => 'repeater',
				'rows'  => 48,
				'add'   => __( 'Add a person', 'dns-theme-v4' ),
				'label' => __( 'People', 'dns-theme-v4' ),
				'sub'   => array(
					'photo' => 'media:Photo',
					'name'  => 'text:Name',
					'role'  => 'text:Role (e.g. Owner, Service Manager)',
					'group' => 'text:Group (e.g. Leadership, Eden Prairie, Service)',
					'bio'   => 'textarea*:Short bio (optional)',
					'link'  => 'url*:LinkedIn or other link (optional)',
				),
			),
		),
		$h( 'timeline', __( 'Timeline', 'dns-theme-v4' ), __( 'The milestones of your company: founding, new product lines, new showrooms, new owners or managers.', 'dns-theme-v4' ) ),
		$top( 'timeline', $title_hint, $text_hint ),
		array(
			$p . 'timeline' => array(
				'type'  => 'repeater',
				'rows'  => 24,
				'add'   => __( 'Add a milestone', 'dns-theme-v4' ),
				'label' => __( 'Milestones (any order: they are shown oldest first)', 'dns-theme-v4' ),
				'sub'   => array(
					'year'  => 'text:Year (e.g. 1998)',
					'title' => 'text:Title (e.g. Our first showroom opens)',
					'text'  => 'textarea*:What happened (optional)',
					'image' => 'media:Photo (optional)',
				),
			),
		),
		$h( 'social', __( 'Social media', 'dns-theme-v4' ), __( 'Show your best posts, especially videos and reels. A video file from your Media Library plays right on the page; a YouTube link plays when it is clicked; any other link opens the post.', 'dns-theme-v4' ) ),
		$top( 'social', $title_hint, $text_hint ),
		$show( 'social_follow', __( 'Show “Follow along” buttons with your social profiles (Theme Settings → General)', 'dns-theme-v4' ) ),
		array(
			$p . 'social' => array(
				'type'  => 'repeater',
				'rows'  => 12,
				'add'   => __( 'Add a post', 'dns-theme-v4' ),
				'label' => __( 'Posts and reels', 'dns-theme-v4' ),
				'sub'   => array(
					'network' => 'select:Network (auto=Find out from the link,instagram=Instagram,tiktok=TikTok,youtube=YouTube,facebook=Facebook,other=Other)',
					'url'     => 'url:Link to the post (e.g. https://www.instagram.com/reel/…)',
					'image'   => 'media:Cover picture',
					'video'   => 'media:Video file (optional, mp4)',
					'caption' => 'text*:Caption (optional)',
				),
			),
		),
		$h( 'careers', __( 'Careers', 'dns-theme-v4' ), __( 'With the Careers content type on (Theme Settings → Content Types), your newest open jobs show here by themselves. Without it, write a short text and add a link or an email.', 'dns-theme-v4' ) ),
		$show( 'careers', __( 'Show the careers block', 'dns-theme-v4' ) ),
		$top( 'careers', $title_hint, $text_hint ),
		array(
			$p . 'careers_link' => array( 'type' => 'text', 'label' => __( 'Where to apply or learn more (a link, or an email address)', 'dns-theme-v4' ), 'desc' => __( 'Used for the button when there are no openings listed under Careers.', 'dns-theme-v4' ) ),
		),
		$h( 'partners', __( 'Partners', 'dns-theme-v4' ), __( 'Local businesses you work with: electricians, deck builders, landscapers, concrete crews.', 'dns-theme-v4' ) ),
		$top( 'partners', $title_hint, $text_hint ),
		array(
			$p . 'partners' => array(
				'type'  => 'repeater',
				'rows'  => 24,
				'add'   => __( 'Add a partner', 'dns-theme-v4' ),
				'label' => __( 'Partners', 'dns-theme-v4' ),
				'sub'   => array(
					'name' => 'text:Business name',
					'what' => 'text:What they do (e.g. Electrician)',
					'logo' => 'media:Logo (optional)',
					'url'  => 'url:Website (optional)',
					'text' => 'textarea*:How you work together (optional)',
				),
			),
		),
		$h( 'sponsors', __( 'Sponsorships and community', 'dns-theme-v4' ), __( 'The local causes, teams and events you support.', 'dns-theme-v4' ) ),
		$top( 'sponsors', $title_hint, $text_hint ),
		array(
			$p . 'sponsors' => array(
				'type'  => 'repeater',
				'rows'  => 24,
				'add'   => __( 'Add a cause or team', 'dns-theme-v4' ),
				'label' => __( 'Who you support', 'dns-theme-v4' ),
				'sub'   => array(
					'name'  => 'text:Name (e.g. Eden Prairie Youth Hockey)',
					'what'  => 'text:How you help (e.g. Jersey sponsor since 2015)',
					'image' => 'media:Photo or logo (optional)',
					'url'   => 'url:Website (optional)',
					'text'  => 'textarea*:A line about it (optional)',
				),
			),
		),
		$h( 'awards', __( 'Awards', 'dns-theme-v4' ), __( 'Awards and recognition you are proud of.', 'dns-theme-v4' ) ),
		$top( 'awards', $title_hint, $text_hint ),
		array(
			$p . 'awards' => array(
				'type'  => 'repeater',
				'rows'  => 24,
				'add'   => __( 'Add an award', 'dns-theme-v4' ),
				'label' => __( 'Awards', 'dns-theme-v4' ),
				'sub'   => array(
					'title'  => 'text:Award (e.g. Dealer of the Year)',
					'year'   => 'text:Year',
					'issuer' => 'text:Given by (e.g. Regional Hot Tub Association)',
					'image'  => 'media:Badge or photo (optional)',
				),
			),
		),
		$h( 'support', __( 'Customer support', 'dns-theme-v4' ), __( 'Show that you care about your customers long after the sale.', 'dns-theme-v4' ) ),
		$top( 'support', $title_hint, $text_hint ),
		array(
			$p . 'support'     => array(
				'type'  => 'repeater',
				'rows'  => 6,
				'add'   => __( 'Add a promise', 'dns-theme-v4' ),
				'label' => __( 'Your service promises (3 or 4 work best)', 'dns-theme-v4' ),
				'sub'   => array(
					'icon'  => 'icon:Icon',
					'title' => 'text:Title (e.g. Local service team)',
					'text'  => 'textarea*:A line about it',
				),
			),
			$p . 'support_cta' => array( 'type' => 'checkbox', 'label' => __( 'Show your phone number and the “Explore My Options” button under the promises', 'dns-theme-v4' ), 'default' => '1' ),
		)
	);
	return array(
		'title'  => __( 'About Us page', 'dns-theme-v4' ),
		'fields' => $fields,
	);
}

// ── Data ──────────────────────────────────────────────────────────────────────

/**
 * Is this the About Us page template?
 *
 * @return bool
 */
function dns_v4_is_about_page() {
	return is_page() && 'page-templates/about.php' === dns_v4_page_template_key( get_queried_object_id() );
}

/**
 * A field of the About Us page.
 *
 * @param string $key  Field without the prefix, e.g. 'team' or 'hero_title'.
 * @param int    $page Page ID (0 = the page being shown).
 * @return mixed '' or an array of rows when nothing is saved.
 */
function dns_v4_about( $key, $page = 0 ) {
	$page = $page ? (int) $page : (int) get_queried_object_id();
	$v    = get_post_meta( $page, '_dns_v4_about_' . $key, true );
	return is_string( $v ) ? trim( $v ) : $v;
}

/**
 * Rows of a list field, keeping only those that have the column(s) given.
 *
 * @param string          $key     Field.
 * @param string|string[] $need    A row needs at least one of these columns filled in.
 * @param int             $page    Page ID.
 * @return array[]
 */
function dns_v4_about_rows( $key, $need, $page = 0 ) {
	$rows = dns_v4_about( $key, $page );
	$out  = array();
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		foreach ( (array) $need as $col ) {
			if ( ! empty( $row[ $col ] ) ) {
				$out[] = $row;
				break;
			}
		}
	}
	return $out;
}

/**
 * Is a yes/no block switch on? Never saved = on.
 *
 * @param string $key Field, e.g. 'careers_show'.
 * @return bool
 */
function dns_v4_about_on( $key ) {
	return '0' !== (string) dns_v4_about( $key );
}

/**
 * The blocks that have something to show, in order.
 *
 * @param int $page Page ID.
 * @return string[] key => label.
 */
function dns_v4_about_visible( $page = 0 ) {
	$page = $page ? (int) $page : (int) get_queried_object_id();
	$has  = array(
		'story'     => '' !== trim( wp_strip_all_tags( (string) get_post_field( 'post_content', $page ) ) ),
		'locations' => dns_v4_about_on( 'locations_show' ) && ( (bool) dns_v4_locations() || (bool) dns_v4_about_rows( 'storefronts', 'image', $page ) ),
		'team'      => (bool) dns_v4_about_rows( 'team', 'name', $page ),
		'timeline'  => (bool) dns_v4_about_rows( 'timeline', array( 'year', 'title' ), $page ),
		'social'    => (bool) dns_v4_about_rows( 'social', array( 'url', 'video' ), $page ),
		'careers'   => dns_v4_about_on( 'careers_show' ) && ( dns_v4_career_count() > 0 || '' !== (string) dns_v4_about( 'careers_text', $page ) ),
		'partners'  => (bool) dns_v4_about_rows( 'partners', 'name', $page ),
		'sponsors'  => (bool) dns_v4_about_rows( 'sponsors', 'name', $page ),
		'awards'    => (bool) dns_v4_about_rows( 'awards', 'title', $page ),
		'support'   => (bool) dns_v4_about_rows( 'support', 'title', $page ) || '' !== (string) dns_v4_about( 'support_title', $page ) || '' !== (string) dns_v4_about( 'support_text', $page ),
	);
	$out  = array();
	foreach ( dns_v4_about_blocks() as $key => $label ) {
		if ( ! empty( $has[ $key ] ) ) {
			$out[ $key ] = $label;
		}
	}
	return $out;
}

/**
 * A block's heading: what the dealer wrote, or the standard one.
 *
 * @param string $key     Block.
 * @param string $default Standard heading.
 * @return string
 */
function dns_v4_about_title( $key, $default ) {
	$v = (string) dns_v4_about( $key . '_title' );
	return '' !== $v ? $v : $default;
}

/**
 * Split the "regions served" line into chips.
 *
 * @return string[]
 */
function dns_v4_about_regions() {
	$list = array_filter( array_map( 'trim', explode( ',', (string) dns_v4_about( 'hero_regions' ) ) ) );
	return array_slice( array_values( array_unique( $list ) ), 0, 16 );
}

/**
 * What a social post's link points to, so a YouTube link can play on the page.
 *
 * @param string $url Post link.
 * @return array network (youtube | instagram | tiktok | facebook | other), host label, video (YouTube ID or '').
 */
function dns_v4_about_social_info( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$host = preg_replace( '/^(www|m)\./', '', $host );
	$out  = array(
		'network' => 'other',
		'video'   => '',
	);
	if ( in_array( $host, array( 'youtube.com', 'youtu.be', 'youtube-nocookie.com' ), true ) ) {
		$out['network'] = 'youtube';
		$path           = (string) wp_parse_url( $url, PHP_URL_PATH );
		$query          = array();
		wp_parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $query );
		$id = '';
		if ( 'youtu.be' === $host ) {
			$id = trim( $path, '/' );
		} elseif ( preg_match( '#^/(?:shorts|embed|live)/([\w-]{6,15})#', $path, $m ) ) {
			$id = $m[1];
		} elseif ( isset( $query['v'] ) ) {
			$id = (string) $query['v'];
		}
		$out['video'] = preg_match( '/^[\w-]{6,15}$/', $id ) ? $id : '';
	} elseif ( 'instagram.com' === $host ) {
		$out['network'] = 'instagram';
	} elseif ( 'tiktok.com' === $host || '.tiktok.com' === substr( $host, -11 ) ) {
		$out['network'] = 'tiktok';
	} elseif ( 'facebook.com' === $host || 'fb.watch' === $host ) {
		$out['network'] = 'facebook';
	}
	return $out;
}

// ── Assets ────────────────────────────────────────────────────────────────────

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! dns_v4_is_about_page() ) {
			return;
		}
		$file = DNS_V4_DIR . '/assets/js/about.js';
		wp_enqueue_script( 'dns-v4-about', DNS_V4_URI . '/assets/js/about.js', array(), file_exists( $file ) ? (string) filemtime( $file ) : DNS_V4_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_localize_script(
			'dns-v4-about',
			'DnsV4About',
			array(
				'close' => __( 'Close', 'dns-theme-v4' ),
				'prev'  => __( 'Previous photo', 'dns-theme-v4' ),
				'next'  => __( 'Next photo', 'dns-theme-v4' ),
				'photo' => __( 'Photo viewer', 'dns-theme-v4' ),
			)
		);
	}
);

// ── Search engines: AboutPage with the company's awards ───────────────────────

add_action(
	'wp_head',
	function () {
		if ( ! dns_v4_is_about_page() ) {
			return;
		}
		$org = array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		);
		$awards = array();
		foreach ( dns_v4_about_rows( 'awards', 'title' ) as $a ) {
			$awards[] = trim( $a['title'] . ( ! empty( $a['year'] ) ? ' (' . $a['year'] . ')' : '' ) . ( ! empty( $a['issuer'] ) ? ', ' . $a['issuer'] : '' ) );
		}
		if ( $awards ) {
			$org['award'] = $awards;
		}
		$people = array();
		foreach ( dns_v4_about_rows( 'team', 'name' ) as $t ) {
			$person = array(
				'@type' => 'Person',
				'name'  => $t['name'],
			);
			if ( ! empty( $t['role'] ) ) {
				$person['jobTitle'] = $t['role'];
			}
			$people[] = $person;
		}
		if ( $people ) {
			$org['employee'] = $people;
		}
		$data = array(
			'@context'   => 'https://schema.org',
			'@type'      => 'AboutPage',
			'name'       => get_the_title(),
			'url'        => get_permalink(),
			'mainEntity' => $org,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
	},
	20
);

/**
 * A link a dealer typed: a web address, or an email address (becomes mailto:).
 *
 * @param string $value Link or email.
 * @return string Safe URL ('' when it is neither).
 */
function dns_v4_about_href( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( is_email( $value ) ) {
		return 'mailto:' . antispambot( sanitize_email( $value ) );
	}
	return esc_url_raw( $value );
}

/**
 * Split a number such as "12,000+" or "$2.5M" into prefix, number and suffix, so
 * it can count up in the browser. The text itself stays in the page.
 *
 * @param string $text What the dealer typed.
 * @return array|null prefix, number (float), decimals (int), suffix; null when it is not a number.
 */
function dns_v4_about_count_parts( $text ) {
	if ( ! preg_match( '/^(\D*?)(\d[\d,.]*)(.*)$/u', trim( (string) $text ), $m ) ) {
		return null;
	}
	$digits = str_replace( ',', '', $m[2] );
	if ( ! is_numeric( $digits ) ) {
		return null;
	}
	$dot = strpos( $digits, '.' );
	return array(
		'prefix'   => $m[1],
		'number'   => (float) $digits,
		'decimals' => false === $dot ? 0 : min( 2, strlen( $digits ) - $dot - 1 ),
		'suffix'   => $m[3],
	);
}
