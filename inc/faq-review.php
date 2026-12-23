<?php
/**
 * New FAQs review: a hidden FAQ category (new-faqs) where DesignStudio puts new answers for the
 * dealer to look over before they go live.
 *
 * - A FAQ in the category is invisible everywhere on the site (FAQs page, category pages, search,
 *   related questions, sitemaps, feeds, the REST API) and has an "orphan" address that nothing
 *   links to: /faqs/new-faqs/ (the list) and /faqs/new-faqs/<faq>/. Both ask search engines not
 *   to index them (robots meta, X-Robots-Tag header, no sitemap entry).
 * - Put a FAQ there by ticking "New FAQs (for review)" together with the category it is meant for
 *   (e.g. Hot Tubs › Buyer). The theme remembers the intended categories and keeps the FAQ only in
 *   the review category until it is approved.
 * - Approved by a logged-in editor with the Approve button (on the review page, the FAQ itself,
 *   or FAQs → All FAQs), or automatically after Theme Settings → FAQ settings → "Days you have
 *   to review" (10 by default; 0 = only by approval). Approving moves the FAQ into its intended
 *   categories, so its address changes (the old one redirects).
 * - Optional (Theme Settings → FAQ settings → "private link"): one secret link for the whole review
 *   page (/faqs/new-faqs/?k=…) lets a guest, who has no login, approve too. The key is checked on
 *   every approval, can be replaced at any time, and works only on FAQs in review. Logged-in
 *   approval always works, with or without it.
 * - Each FAQ in review shows a live countdown to its automatic go-live, an "Approve now" button and a
 *   "Disapprove" form (what to change; name and email optional). A disapproval is kept under FAQs →
 *   Feedback, emailed like other feedback, and pauses the countdown for that FAQ until it is edited
 *   (editing restarts the full review time). Whoever may approve may also disapprove: signed-in
 *   editors, the private link, or anyone who typed the review page's password.
 * - The automatic step is a plain schedule (hourly event + a once-a-minute check on page loads),
 *   decided from stored dates, so it needs no extra service.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_FAQ_REVIEW_SLUG', 'new-faqs' );
define( 'DNS_V4_FAQ_REVIEW_START', '_dns_v4_faq_review_start' );   // UTC timestamp the FAQ entered review.
define( 'DNS_V4_FAQ_REVIEW_TARGET', '_dns_v4_faq_review_target' ); // Term IDs it goes live in.
define( 'DNS_V4_FAQ_REVIEW_DONE', '_dns_v4_faq_review_done' );     // array( time, how (dealer|link|auto), user ).
define( 'DNS_V4_FAQ_REVIEW_KEY', 'dns_v4_faq_review_key' );         // Option: the secret in the private review link.
define( 'DNS_V4_FAQ_REVIEW_HOLD', '_dns_v4_faq_review_hold' );     // UTC timestamp of the last "Disapprove" (pauses the countdown).

// ── The category ──────────────────────────────────────────────────────────────

/**
 * The review category, created once (nothing is ever deleted).
 *
 * @return WP_Term|null
 */
function dns_v4_faq_review_term() {
	static $term = null;
	if ( null === $term && taxonomy_exists( DNS_V4_FAQ_TAX ) ) {
		$found = get_term_by( 'slug', DNS_V4_FAQ_REVIEW_SLUG, DNS_V4_FAQ_TAX );
		$term  = $found instanceof WP_Term ? $found : null; // Not remembered while it doesn't exist yet.
	}
	return $term;
}

/**
 * The review category's ID (0 when there is none yet).
 *
 * @return int
 */
function dns_v4_faq_review_id() {
	$term = dns_v4_faq_review_term();
	return $term ? (int) $term->term_id : 0;
}

add_action(
	'init',
	function () {
		if ( ! dns_v4_faq_enabled() || ! taxonomy_exists( DNS_V4_FAQ_TAX ) || get_option( 'dns_v4_faq_review_term' ) ) {
			return;
		}
		update_option( 'dns_v4_faq_review_term', 1, false );
		if ( ! term_exists( DNS_V4_FAQ_REVIEW_SLUG, DNS_V4_FAQ_TAX ) ) {
			wp_insert_term(
				__( 'New FAQs (for review)', 'dns-theme-v4' ),
				DNS_V4_FAQ_TAX,
				array(
					'slug'        => DNS_V4_FAQ_REVIEW_SLUG,
					'description' => __( 'New answers waiting for you to look them over. They are not shown on your site yet.', 'dns-theme-v4' ),
				)
			);
		}
	},
	31
);

/**
 * Is this category the review category?
 *
 * @param WP_Term|object|null $term Category.
 * @return bool
 */
function dns_v4_faq_is_review_term( $term ) {
	return $term && ! empty( $term->term_id ) && dns_v4_faq_review_id() && (int) $term->term_id === dns_v4_faq_review_id();
}

/**
 * Is this FAQ waiting for review?
 *
 * @param int|WP_Post|null $post FAQ.
 * @return bool
 */
function dns_v4_faq_is_staged( $post = null ) {
	$post = get_post( $post );
	$id   = dns_v4_faq_review_id();
	return $post && $id && DNS_V4_FAQ_CPT === $post->post_type && has_term( $id, DNS_V4_FAQ_TAX, $post );
}

/**
 * Days dealers have to review (0 = no automatic go-live).
 *
 * @return int
 */
function dns_v4_faq_review_days() {
	return max( 0, (int) dns_v4_opt( 'faq_review_days' ) );
}

/**
 * When the FAQ entered review (UTC timestamp).
 *
 * @param int $post_id FAQ ID.
 * @return int
 */
function dns_v4_faq_review_start( $post_id ) {
	$start = (int) get_post_meta( $post_id, DNS_V4_FAQ_REVIEW_START, true );
	return $start ? $start : (int) get_post_time( 'U', true, $post_id );
}

/**
 * When the FAQ goes live by itself (UTC timestamp), 0 when it doesn't.
 *
 * @param int $post_id FAQ ID.
 * @return int
 */
function dns_v4_faq_review_due( $post_id ) {
	$days = dns_v4_faq_review_days();
	return $days && ! dns_v4_faq_review_held( $post_id ) && dns_v4_faq_review_target( $post_id ) ? dns_v4_faq_review_start( $post_id ) + $days * DAY_IN_SECONDS : 0;
}

/**
 * Was this FAQ disapproved (its countdown is paused until it is edited)?
 *
 * @param int $post_id FAQ ID.
 * @return bool
 */
function dns_v4_faq_review_held( $post_id ) {
	return (bool) get_post_meta( $post_id, DNS_V4_FAQ_REVIEW_HOLD, true );
}

/**
 * The categories a FAQ in review goes live in.
 *
 * @param int $post_id FAQ ID.
 * @return int[]
 */
function dns_v4_faq_review_target( $post_id ) {
	$ids = array_filter( array_map( 'intval', (array) get_post_meta( $post_id, DNS_V4_FAQ_REVIEW_TARGET, true ) ) );
	$out = array();
	foreach ( $ids as $id ) {
		$term = get_term( $id, DNS_V4_FAQ_TAX );
		if ( $term instanceof WP_Term && ! dns_v4_faq_is_review_term( $term ) ) {
			$out[] = $id;
		}
	}
	return $out;
}

// ── Hidden everywhere else ────────────────────────────────────────────────────

/**
 * Keep FAQs in review out of every public query (lists, search, related, feeds, sitemaps, REST).
 * The review page, a FAQ's own page and the theme's own queries (flag dns_v4_staged) still see them.
 *
 * @param WP_Query $query The query.
 */
function dns_v4_faq_review_hide( $query ) {
	$id = dns_v4_faq_review_id();
	if ( ! $id || is_admin() || $query->get( 'dns_v4_staged' ) || $query->is_singular() || $query->is_tax( DNS_V4_FAQ_TAX, DNS_V4_FAQ_REVIEW_SLUG ) ) {
		return;
	}
	$type = $query->get( 'post_type' );
	if ( $type && 'any' !== $type && ! in_array( DNS_V4_FAQ_CPT, (array) $type, true ) ) {
		return;
	}
	$tax = $query->get( DNS_V4_FAQ_TAX );
	if ( $tax && in_array( DNS_V4_FAQ_REVIEW_SLUG, array_map( 'basename', (array) $tax ), true ) ) {
		return;
	}
	$tq = $query->get( 'tax_query' );
	$tq = is_array( $tq ) ? $tq : array();
	foreach ( $tq as $clause ) {
		if ( is_array( $clause ) && isset( $clause['taxonomy'] ) && DNS_V4_FAQ_TAX === $clause['taxonomy'] && array_intersect( array( $id, DNS_V4_FAQ_REVIEW_SLUG ), (array) $clause['terms'] ) ) {
			return; // Asks for the review category on purpose (related questions on a FAQ in review).
		}
	}
	$tq[] = array(
		'taxonomy' => DNS_V4_FAQ_TAX,
		'field'    => 'term_id',
		'terms'    => array( $id ),
		'operator' => 'NOT IN',
	);
	$query->set( 'tax_query', $tq );
}
add_action( 'pre_get_posts', 'dns_v4_faq_review_hide', 20 );

// The category is not a product line, topic or menu entry, and not in the sitemaps.
add_filter(
	'wp_sitemaps_taxonomies_query_args',
	function ( $args, $taxonomy ) {
		if ( DNS_V4_FAQ_TAX === $taxonomy && dns_v4_faq_review_id() ) {
			$args['exclude'] = array_merge( isset( $args['exclude'] ) ? (array) $args['exclude'] : array(), array( dns_v4_faq_review_id() ) );
		}
		return $args;
	},
	10,
	2
);
add_filter(
	'wpseo_exclude_from_sitemap_by_term_ids',
	function ( $ids ) {
		return dns_v4_faq_review_id() ? array_merge( (array) $ids, array( dns_v4_faq_review_id() ) ) : $ids;
	}
);

// ── Noindex ───────────────────────────────────────────────────────────────────

/**
 * Is this request the review list or a FAQ in review?
 *
 * @return bool
 */
function dns_v4_faq_review_request() {
	return ( is_tax( DNS_V4_FAQ_TAX ) && dns_v4_faq_is_review_term( get_queried_object() ) ) || ( is_singular( DNS_V4_FAQ_CPT ) && dns_v4_faq_is_staged() );
}

add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( dns_v4_faq_review_request() ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
			unset( $robots['index'], $robots['follow'], $robots['max-image-preview'] );
		}
		return $robots;
	},
	20
);
// Yoast SEO and Rank Math print their own robots tag.
add_filter(
	'wpseo_robots',
	function ( $robots ) {
		return dns_v4_faq_review_request() ? 'noindex, nofollow' : $robots;
	}
);
add_filter(
	'rank_math/frontend/robots',
	function ( $robots ) {
		if ( dns_v4_faq_review_request() ) {
			$robots = array( 'index' => 'noindex', 'follow' => 'nofollow' );
		}
		return $robots;
	}
);
// The header works for every crawler, whatever prints the page's tags.
add_action(
	'template_redirect',
	function () {
		if ( dns_v4_faq_review_request() && ! headers_sent() ) {
			header( 'X-Robots-Tag: noindex, nofollow', true );
		}
	},
	20
);

// ── Entering review ───────────────────────────────────────────────────────────

/**
 * Tick "New FAQs (for review)" next to the intended category: the intended categories are
 * remembered and the FAQ stays only in the review category until it is approved. The clock
 * starts the first time it enters review; leaving review (approving, or moving it by hand)
 * stops it.
 */
add_action(
	'set_object_terms',
	function ( $object_id, $terms, $tt_ids, $taxonomy ) {
		static $busy = false;
		$review = dns_v4_faq_review_id();
		if ( $busy || ! $review || DNS_V4_FAQ_TAX !== $taxonomy || DNS_V4_FAQ_CPT !== get_post_type( $object_id ) ) {
			return;
		}
		$ids = wp_get_object_terms( $object_id, DNS_V4_FAQ_TAX, array( 'fields' => 'ids' ) );
		$ids = is_wp_error( $ids ) ? array() : array_map( 'intval', $ids );
		if ( ! in_array( $review, $ids, true ) ) {
			delete_post_meta( $object_id, DNS_V4_FAQ_REVIEW_START );
			return;
		}
		$others = array_values( array_diff( $ids, array( $review ) ) );
		if ( $others ) {
			update_post_meta( $object_id, DNS_V4_FAQ_REVIEW_TARGET, $others );
			$busy = true;
			wp_set_object_terms( $object_id, array( $review ), DNS_V4_FAQ_TAX );
			$busy = false;
		}
		if ( ! get_post_meta( $object_id, DNS_V4_FAQ_REVIEW_START, true ) ) {
			update_post_meta( $object_id, DNS_V4_FAQ_REVIEW_START, time() );
			delete_post_meta( $object_id, DNS_V4_FAQ_REVIEW_HOLD );
		}
		delete_post_meta( $object_id, DNS_V4_FAQ_REVIEW_DONE );
	},
	10,
	4
);

// ── Going live ────────────────────────────────────────────────────────────────

/**
 * Move a FAQ out of review into the categories it was meant for.
 *
 * @param int    $post_id FAQ ID.
 * @param string $how     'dealer' (a signed-in person), 'link' (someone with the private link), 'visitor' (someone who typed the page's password) or 'auto' (the review days ran out).
 * @return bool False when it isn't in review or has no category to go to.
 */
function dns_v4_faq_review_approve( $post_id, $how ) {
	$target = dns_v4_faq_review_target( $post_id );
	if ( ! dns_v4_faq_is_staged( $post_id ) || ! $target ) {
		return false;
	}
	wp_set_object_terms( $post_id, $target, DNS_V4_FAQ_TAX );
	delete_post_meta( $post_id, DNS_V4_FAQ_REVIEW_START );
	delete_post_meta( $post_id, DNS_V4_FAQ_REVIEW_TARGET );
	delete_post_meta( $post_id, DNS_V4_FAQ_REVIEW_HOLD );
	update_post_meta(
		$post_id,
		DNS_V4_FAQ_REVIEW_DONE,
		array(
			'time' => time(),
			'how'  => in_array( $how, array( 'dealer', 'link', 'visitor' ), true ) ? $how : 'auto',
			'user' => 'dealer' === $how ? get_current_user_id() : 0,
		)
	);
	clean_post_cache( $post_id );
	do_action( 'dns_v4_faq_approved', $post_id, $how ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	return true;
}

/**
 * Every FAQ in review.
 *
 * @return int[] IDs.
 */
function dns_v4_faq_review_ids() {
	$id = dns_v4_faq_review_id();
	if ( ! $id ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'     => DNS_V4_FAQ_CPT,
			'post_status'   => 'publish',
			'numberposts'   => -1,
			'fields'        => 'ids',
			'dns_v4_staged' => true,
			'tax_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => DNS_V4_FAQ_TAX,
					'terms'    => array( $id ),
				),
			),
		)
	);
}

/**
 * Publish every FAQ whose review days have run out.
 */
function dns_v4_faq_review_sweep() {
	if ( ! dns_v4_faq_enabled() || ! dns_v4_faq_review_days() ) {
		return;
	}
	foreach ( dns_v4_faq_review_ids() as $post_id ) {
		$due = dns_v4_faq_review_due( $post_id );
		if ( $due && $due <= time() ) {
			dns_v4_faq_review_approve( $post_id, 'auto' );
		}
	}
}
add_action( 'dns_v4_faq_review_sweep', 'dns_v4_faq_review_sweep' );

// An hourly event, plus a check at most once a minute on page loads, so a FAQ goes live on time
// even when the site's scheduler runs late (and a cached site still gets it within the hour).
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'dns_v4_faq_review_sweep' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'hourly', 'dns_v4_faq_review_sweep' );
		}
		if ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || false !== get_transient( 'dns_v4_faq_review_checked' ) ) {
			return;
		}
		set_transient( 'dns_v4_faq_review_checked', 1, MINUTE_IN_SECONDS );
		dns_v4_faq_review_sweep();
	},
	40
);

// ── Private link (approve without logging in) ─────────────────────────────────

/**
 * The secret in the private review link. Made once, replaced by "Make a new link".
 *
 * @return string
 */
function dns_v4_faq_review_key() {
	$key = (string) get_option( DNS_V4_FAQ_REVIEW_KEY, '' );
	if ( strlen( $key ) < 32 ) {
		$key = wp_generate_password( 32, false, false );
		update_option( DNS_V4_FAQ_REVIEW_KEY, $key, false );
	}
	return $key;
}

/**
 * Is the private link switched on?
 *
 * @return bool
 */
function dns_v4_faq_review_link_on() {
	return dns_v4_faq_enabled() && (bool) dns_v4_opt( 'faq_review_link' );
}

/**
 * Does this text match the secret? (constant-time compare)
 *
 * @param string $given Submitted key.
 * @return bool
 */
function dns_v4_faq_review_key_ok( $given ) {
	return dns_v4_faq_review_link_on() && is_string( $given ) && '' !== $given && hash_equals( dns_v4_faq_review_key(), $given );
}

/**
 * The private link to the review page.
 *
 * @return string Empty when the review page doesn't exist yet.
 */
function dns_v4_faq_review_link() {
	$term = dns_v4_faq_review_term();
	$url  = $term ? get_term_link( $term ) : '';
	return is_string( $url ) && '' !== $url ? add_query_arg( 'k', dns_v4_faq_review_key(), $url ) : '';
}

/**
 * Is this visitor looking at the review page (or a FAQ in review) with the right key in the address?
 * Only then are the guest Approve buttons shown.
 *
 * @return bool
 */
function dns_v4_faq_review_guest() {
	static $ok = null;
	if ( null !== $ok ) {
		return $ok;
	}
	if ( is_admin() || ! did_action( 'wp' ) ) {
		return false; // Too early to know; not remembered.
	}
	$given = isset( $_GET['k'] ) ? sanitize_text_field( wp_unslash( $_GET['k'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the secret key is the check.
	$ok    = dns_v4_faq_review_key_ok( $given ) && dns_v4_faq_review_request();
	return $ok;
}

// A page opened with the key is never cached or shared: the key stays out of the Referer header
// and the page is private to that visitor.
add_action(
	'template_redirect',
	function () {
		if ( dns_v4_faq_review_guest() && ! headers_sent() ) {
			nocache_headers();
			header( 'Referrer-Policy: no-referrer', true );
			if ( ! defined( 'DONOTCACHEPAGE' ) ) {
				define( 'DONOTCACHEPAGE', true );
			}
		}
	},
	21
);

// Links from the review page to a FAQ in review carry the key, so the guest can approve there too.
add_filter(
	'post_type_link',
	function ( $link, $post ) {
		if ( DNS_V4_FAQ_CPT === $post->post_type && dns_v4_faq_review_guest() && dns_v4_faq_is_staged( $post ) ) {
			$link = add_query_arg( 'k', dns_v4_faq_review_key(), $link );
		}
		return $link;
	},
	10,
	2
);

/**
 * Too many wrong keys from this address in the last hour? (a guess is never worth trying)
 *
 * @param bool $count Add one wrong try.
 * @return bool True when blocked.
 */
function dns_v4_faq_review_blocked( $count = false ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$tkn = 'dns_v4_faq_rk_' . md5( wp_hash( $ip ) ); // The address itself is never stored.
	$n   = (int) get_transient( $tkn );
	if ( $count ) {
		set_transient( $tkn, $n + 1, HOUR_IN_SECONDS );
		++$n;
	}
	return $n >= 10;
}

/**
 * Handle an approval from someone with the private link: no login, so the key is the check.
 * POST only (so an email scanner opening a link can't approve anything).
 */
function dns_v4_faq_review_handle_guest_approve() {
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
	$given  = isset( $_POST['k'] ) ? sanitize_text_field( wp_unslash( $_POST['k'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- the secret key is the check.
	if ( 'POST' !== $method || dns_v4_faq_review_blocked() ) {
		wp_die( esc_html__( 'This link has expired. Please go back and try again.', 'dns-theme-v4' ), '', array( 'response' => 403 ) );
	}
	if ( ! dns_v4_faq_review_key_ok( $given ) ) {
		dns_v4_faq_review_blocked( true );
		wp_die( esc_html__( 'This link has expired. Please go back and try again.', 'dns-theme-v4' ), '', array( 'response' => 403 ) );
	}
	$post_id = isset( $_POST['post'] ) ? absint( $_POST['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$done    = $post_id && dns_v4_faq_is_staged( $post_id ) && dns_v4_faq_review_approve( $post_id, 'link' );
	wp_safe_redirect( add_query_arg( 'faq_approved', $done ? '1' : '0', dns_v4_faq_review_link() ) );
	exit;
}
add_action( 'admin_post_nopriv_dns_v4_faq_guest_approve', 'dns_v4_faq_review_handle_guest_approve' );
add_action( 'admin_post_dns_v4_faq_guest_approve', 'dns_v4_faq_review_handle_guest_approve' );

/**
 * "Make a new link": the old one stops working at once.
 */
add_action(
	'admin_post_dns_v4_faq_review_newkey',
	function () {
		check_admin_referer( 'dns_v4_faq_review_newkey' );
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_die( esc_html__( 'You are not allowed to approve this FAQ.', 'dns-theme-v4' ), '', array( 'response' => 403 ) );
		}
		update_option( DNS_V4_FAQ_REVIEW_KEY, wp_generate_password( 32, false, false ), false );
		$ref = wp_get_referer();
		wp_safe_redirect( $ref ? $ref : admin_url( 'edit.php?post_type=' . DNS_V4_FAQ_CPT . '&page=dns-v4-faq-settings' ) );
		exit;
	}
);

/**
 * The box on Theme Settings → FAQ settings: the link, a Copy button and "Make a new link".
 */
function dns_v4_faq_review_link_box() {
	$url = dns_v4_faq_review_link();
	if ( '' === $url ) {
		return;
	}
	$new = wp_nonce_url( admin_url( 'admin-post.php?action=dns_v4_faq_review_newkey' ), 'dns_v4_faq_review_newkey' );
	echo '<div class="dns-v4-copy" data-copy>';
	echo '<input type="text" readonly class="large-text code" value="' . esc_attr( $url ) . '" data-copy-source aria-label="' . esc_attr__( 'Private review link', 'dns-theme-v4' ) . '">';
	echo '<button type="button" class="button button-primary" data-copy-button data-done="' . esc_attr__( 'Copied', 'dns-theme-v4' ) . '">' . esc_html__( 'Copy link', 'dns-theme-v4' ) . '</button> ';
	echo '<a class="button" href="' . esc_url( $new ) . '">' . esc_html__( 'Make a new link', 'dns-theme-v4' ) . '</a>';
	echo '</div>';
	echo '<p class="description dns-v4-field__desc">' . esc_html__( 'Send this link to whoever should approve the new FAQs. Anyone who has it can approve, so make a new link (the old one stops working) if it reaches the wrong person. It works once you save.', 'dns-theme-v4' ) . '</p>';
}

// ── Approve (button on the site, link in the admin) ──────────────────────────

/**
 * Handle an approval: signed-in editors only, nonce per FAQ.
 */
function dns_v4_faq_review_handle_approve() {
	$post_id = isset( $_REQUEST['post'] ) ? absint( $_REQUEST['post'] ) : 0;
	if ( ! $post_id || ! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( $_REQUEST['_wpnonce'] ), 'dns_v4_faq_approve_' . $post_id ) ) {
		wp_die( esc_html__( 'This link has expired. Please go back and try again.', 'dns-theme-v4' ), '', array( 'response' => 403 ) );
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( esc_html__( 'You are not allowed to approve this FAQ.', 'dns-theme-v4' ), '', array( 'response' => 403 ) );
	}
	$done = dns_v4_faq_review_approve( $post_id, 'dealer' );
	$to   = isset( $_REQUEST['to'] ) ? sanitize_key( $_REQUEST['to'] ) : '';
	if ( $done && 'single' === $to ) {
		$url = get_permalink( $post_id );
	} elseif ( 'admin' === $to ) {
		$url = admin_url( 'edit.php?post_type=' . DNS_V4_FAQ_CPT );
	} else {
		$ref = wp_get_referer();
		$url = $ref ? $ref : home_url( '/' );
	}
	wp_safe_redirect( add_query_arg( 'faq_approved', $done ? '1' : '0', remove_query_arg( 'faq_approved', $url ) ) );
	exit;
}
add_action( 'admin_post_dns_v4_faq_approve', 'dns_v4_faq_review_handle_approve' );

/**
 * The seconds left as "9 days 04:12:33" (the page's script keeps it ticking).
 *
 * @param int $left Seconds.
 * @return string
 */
function dns_v4_faq_review_left_text( $left ) {
	$left = max( 0, (int) $left );
	$days = (int) floor( $left / DAY_IN_SECONDS );
	$out  = $days ? sprintf( /* translators: %d: number of days */ _n( '%d day', '%d days', $days, 'dns-theme-v4' ), $days ) . ' ' : '';
	return $out . sprintf( '%02d:%02d:%02d', floor( ( $left % DAY_IN_SECONDS ) / HOUR_IN_SECONDS ), floor( ( $left % HOUR_IN_SECONDS ) / MINUTE_IN_SECONDS ), $left % MINUTE_IN_SECONDS );
}

/**
 * The hidden fields that prove who is acting: a nonce for a signed-in editor, the key for the private
 * link, the token for someone who typed the password.
 *
 * @param WP_Post $post FAQ.
 * @param string  $who  Actor from dns_v4_faq_review_actor().
 */
function dns_v4_faq_review_auth_fields( $post, $who ) {
	echo '<input type="hidden" name="action" value="dns_v4_faq_review_act"><input type="hidden" name="post" value="' . (int) $post->ID . '">';
	if ( 'link' === $who ) {
		echo '<input type="hidden" name="k" value="' . esc_attr( dns_v4_faq_review_key() ) . '">';
	} elseif ( 'visitor' === $who ) {
		echo '<input type="hidden" name="t" value="' . esc_attr( dns_v4_faq_review_token( $post->ID ) ) . '">';
	} else {
		wp_nonce_field( 'dns_v4_faq_review_act_' . $post->ID, '_wpnonce', false );
	}
}

/**
 * The review bar of a FAQ in review: the live countdown to its automatic go-live, "Approve now" and
 * "Disapprove" (a short form: what to change, name and email optional). Shown only to people who may
 * act (signed-in editors, the private link, the review page's password). Nothing for any other FAQ.
 *
 * @param int|WP_Post|null $post FAQ (default: the current post).
 * @param string           $to   Where to go afterwards: 'single' (the FAQ's own page) or '' (the review page).
 */
function dns_v4_faq_review_controls( $post = null, $to = '' ) {
	$post = get_post( $post );
	if ( ! $post || ! dns_v4_faq_is_staged( $post ) ) {
		return;
	}
	$who = dns_v4_faq_review_actor( $post->ID );
	if ( '' === $who ) {
		return;
	}
	$target = dns_v4_faq_review_target( $post->ID );
	$due    = dns_v4_faq_review_due( $post->ID );
	$held   = dns_v4_faq_review_held( $post->ID );
	$names  = array();
	foreach ( $target as $tid ) {
		$t       = get_term( $tid, DNS_V4_FAQ_TAX );
		$names[] = $t instanceof WP_Term ? dns_v4_faq_short_cat( $t->name ) : '';
	}
	$id = (int) $post->ID;
	echo '<div class="mt-5 grid gap-3 rounded-btn bg-accent/10 px-4 py-3 text-sm text-ink" role="group" aria-label="' . esc_attr__( 'Review this FAQ', 'dns-theme-v4' ) . '">';
	echo '<p class="m-0">';
	if ( ! $target ) {
		echo '<strong>' . esc_html__( 'Waiting for review.', 'dns-theme-v4' ) . '</strong> ';
		if ( 'dealer' === $who ) {
			echo '<a class="text-action hover:underline" href="' . esc_url( get_edit_post_link( $id, '' ) ) . '">' . esc_html__( 'Choose where it should go live', 'dns-theme-v4' ) . '</a>';
		}
	} else {
		echo '<strong>' . esc_html( $held ? __( 'Changes requested.', 'dns-theme-v4' ) : __( 'Waiting for your review.', 'dns-theme-v4' ) ) . '</strong> ';
		/* translators: %s: category names, e.g. Hot Tubs, Buyer */
		echo esc_html( sprintf( __( 'It goes live in: %s.', 'dns-theme-v4' ), implode( ', ', array_filter( $names ) ) ) ) . ' ';
		if ( $held ) {
			esc_html_e( 'Thank you for your feedback. The automatic go-live is paused while we make the changes. You can still approve it any time.', 'dns-theme-v4' );
		} elseif ( $due ) {
			$left = max( 0, $due - time() );
			echo esc_html__( 'It will be approved automatically in', 'dns-theme-v4' ) . ' <strong class="whitespace-nowrap tabular-nums" data-review-countdown data-due="' . (int) $due . '" data-now="' . (int) time() . '" data-day="' . esc_attr__( 'day', 'dns-theme-v4' ) . '" data-days="' . esc_attr__( 'days', 'dns-theme-v4' ) . '" data-live="' . esc_attr__( 'Going live now…', 'dns-theme-v4' ) . '">' . esc_html( dns_v4_faq_review_left_text( $left ) ) . '</strong> ';
			/* translators: %s: date */
			echo esc_html( sprintf( __( '(on %s).', 'dns-theme-v4' ), wp_date( get_option( 'date_format' ), $due ) ) ) . ' ';
			esc_html_e( 'Approve it now to skip the wait, or disapprove it and tell us what to change.', 'dns-theme-v4' );
		}
	}
	echo '</p>';
	if ( $target ) {
		echo '<div class="flex flex-wrap items-start gap-2">';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="m-0">';
		dns_v4_faq_review_auth_fields( $post, $who );
		echo '<input type="hidden" name="do" value="approve"><input type="hidden" name="to" value="' . esc_attr( $to ) . '">';
		echo '<button type="submit" class="btn btn-accent btn-sm">' . esc_html__( 'Approve now', 'dns-theme-v4' ) . '</button>';
		echo '</form>';
		echo '<details class="open:w-full">';
		echo '<summary class="btn btn-outline btn-sm cursor-pointer list-none [&::-webkit-details-marker]:hidden">' . esc_html__( 'Disapprove', 'dns-theme-v4' ) . '</summary>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="mt-3 grid gap-3 rounded-card bg-white p-4 text-left">';
		dns_v4_faq_review_auth_fields( $post, $who );
		echo '<input type="hidden" name="do" value="disapprove"><input type="hidden" name="to" value="' . esc_attr( $to ) . '">';
		echo '<p class="m-0 text-ink/70">' . esc_html__( 'What should change so you can approve it? Your feedback goes to our team, and the automatic go-live is paused for this FAQ until we have updated it. Your name and email are optional.', 'dns-theme-v4' ) . '</p>';
		echo '<div class="field"><label for="faq-dis-msg-' . $id . '" class="mb-1.5 block text-[13px] font-semibold text-ink/75">' . esc_html__( 'Your feedback', 'dns-theme-v4' ) . ' <span aria-hidden="true">*</span></label>';
		echo '<textarea id="faq-dis-msg-' . $id . '" name="message" rows="4" maxlength="2000" required class="input"></textarea></div>';
		echo '<div class="grid gap-3 sm:grid-cols-2">';
		echo '<div class="field"><label for="faq-dis-name-' . $id . '" class="mb-1.5 block text-[13px] font-semibold text-ink/75">' . esc_html__( 'Name (optional)', 'dns-theme-v4' ) . '</label><input id="faq-dis-name-' . $id . '" name="name" type="text" maxlength="80" autocomplete="name" class="input"></div>';
		echo '<div class="field"><label for="faq-dis-email-' . $id . '" class="mb-1.5 block text-[13px] font-semibold text-ink/75">' . esc_html__( 'Email (optional)', 'dns-theme-v4' ) . '</label><input id="faq-dis-email-' . $id . '" name="email" type="email" maxlength="120" autocomplete="email" class="input"></div>';
		echo '</div>';
		echo '<div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
		echo '<div><button type="submit" class="btn btn-accent btn-sm">' . esc_html__( 'Send feedback', 'dns-theme-v4' ) . '</button></div>';
		echo '</form>';
		echo '</details>';
		echo '</div>';
	}
	echo '</div>';
}

/**
 * Prove who is acting on a POSTed review form.
 *
 * @param int $post_id FAQ ID.
 * @return string 'dealer', 'link', 'visitor', or '' when the proof is missing or wrong.
 */
function dns_v4_faq_review_authorize( $post_id ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- each branch checks its own proof (nonce, secret key or token).
	if ( is_user_logged_in() && current_user_can( 'edit_post', $post_id ) ) {
		return isset( $_POST['_wpnonce'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_wpnonce'] ) ), 'dns_v4_faq_review_act_' . $post_id ) ? 'dealer' : '';
	}
	$key = isset( $_POST['k'] ) ? sanitize_text_field( wp_unslash( $_POST['k'] ) ) : '';
	if ( '' !== $key ) {
		return dns_v4_faq_review_key_ok( $key ) ? 'link' : '';
	}
	$token = isset( $_POST['t'] ) ? sanitize_text_field( wp_unslash( $_POST['t'] ) ) : '';
	// phpcs:enable
	if ( '' !== $token && dns_v4_faq_review_cookie_ok() && hash_equals( dns_v4_faq_review_token( $post_id ), $token ) ) {
		return 'visitor';
	}
	return '';
}

/**
 * Approve or disapprove from the review bar. POST only; the proof of who is acting is checked first.
 */
function dns_v4_faq_review_handle_act() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- dns_v4_faq_review_authorize() checks the proof.
	$method  = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
	$post_id = isset( $_POST['post'] ) ? absint( $_POST['post'] ) : 0;
	$do      = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
	$to      = isset( $_POST['to'] ) ? sanitize_key( wp_unslash( $_POST['to'] ) ) : '';
	// phpcs:enable
	if ( 'POST' !== $method || dns_v4_faq_review_blocked() ) {
		wp_die( esc_html__( 'This link has expired. Please go back and try again.', 'dns-theme-v4' ), '', array( 'response' => 403 ) );
	}
	$who = $post_id ? dns_v4_faq_review_authorize( $post_id ) : '';
	if ( '' === $who ) {
		dns_v4_faq_review_blocked( true );
		wp_die( esc_html__( 'This link has expired. Please go back and try again.', 'dns-theme-v4' ), '', array( 'response' => 403 ) );
	}

	$term = dns_v4_faq_review_term();
	$list = $term ? get_term_link( $term ) : home_url( '/' );
	$list = is_string( $list ) ? $list : home_url( '/' );
	$base = 'single' === $to ? get_permalink( $post_id ) : $list;
	if ( 'link' === $who ) {
		$base = add_query_arg( 'k', dns_v4_faq_review_key(), $base );
	}
	$args = array();
	if ( ! dns_v4_faq_is_staged( $post_id ) ) {
		$args['faq_approved'] = '0';
	} elseif ( 'approve' === $do ) {
		$done = dns_v4_faq_review_approve( $post_id, $who );
		if ( $done && 'single' === $to ) {
			$base = get_permalink( $post_id ); // Live now: its new address, no key.
		}
		$args['faq_approved'] = $done ? '1' : '0';
	} elseif ( 'disapprove' === $do ) {
		$args['faq_disapproved'] = dns_v4_faq_review_disapprove( $post_id );
	}
	wp_safe_redirect( add_query_arg( $args, remove_query_arg( array( 'faq_approved', 'faq_disapproved' ), $base ) ) );
	exit;
}
add_action( 'admin_post_nopriv_dns_v4_faq_review_act', 'dns_v4_faq_review_handle_act' );
add_action( 'admin_post_dns_v4_faq_review_act', 'dns_v4_faq_review_handle_act' );

/**
 * Record a disapproval: kept under FAQs → Feedback, emailed like other feedback, and the countdown for
 * this FAQ is paused. The caller has already proven who is acting.
 *
 * @param int $post_id FAQ in review.
 * @return string '1' sent, 'short' message too short, '0' could not be saved.
 */
function dns_v4_faq_review_disapprove( $post_id ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- the caller proved who is acting.
	// A bot fills the hidden field; people never see it. The answer looks like success.
	if ( isset( $_POST['website'] ) && '' !== trim( (string) wp_unslash( $_POST['website'] ) ) ) {
		return '1';
	}
	$message = isset( $_POST['message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['message'] ) ), 0, 2000 ) : '';
	$name    = isset( $_POST['name'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['name'] ) ), 0, 80 ) : '';
	$email   = isset( $_POST['email'] ) ? mb_substr( sanitize_email( wp_unslash( $_POST['email'] ) ), 0, 120 ) : '';
	// phpcs:enable
	if ( mb_strlen( trim( $message ) ) < 5 ) {
		return 'short';
	}
	$key   = 'dns_v4_fbrl_' . md5( dns_v4_client_ip() ); // Shared with the anonymous feedback limit.
	$count = (int) get_transient( $key );
	if ( $count >= 10 || ! defined( 'DNS_V4_FAQ_FEEDBACK_CPT' ) || ! post_type_exists( DNS_V4_FAQ_FEEDBACK_CPT ) ) {
		return '0';
	}
	/* translators: %s: the feedback text */
	$title = mb_substr( sprintf( __( 'Not approved: %s', 'dns-theme-v4' ), $message ), 0, 80 );
	$id    = wp_insert_post(
		array(
			'post_type'    => DNS_V4_FAQ_FEEDBACK_CPT,
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => $message,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return '0';
	}
	update_post_meta( $id, '_dns_v4_fb_faq', $post_id );
	update_post_meta( $id, '_dns_v4_fb_kind', 'disapproved' );
	if ( '' !== $name ) {
		update_post_meta( $id, '_dns_v4_fb_name', $name );
	}
	if ( '' !== $email ) {
		update_post_meta( $id, '_dns_v4_fb_email', $email );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );
	update_post_meta( $post_id, DNS_V4_FAQ_REVIEW_HOLD, time() );

	// Same recipients as the anonymous feedback: the dealer's address, with DesignStudio in Bcc (or alone when none is set).
	$bcc = sanitize_email( (string) apply_filters( 'dns_v4_faq_feedback_bcc', defined( 'DNS_V4_FAQ_FEEDBACK_BCC' ) ? DNS_V4_FAQ_FEEDBACK_BCC : '' ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	$to  = sanitize_email( (string) dns_v4_opt( 'faq_feedback_email' ) );
	if ( ! $to ) {
		$to  = $bcc;
		$bcc = '';
	}
	if ( $to ) {
		$from = ( '' !== $name || '' !== $email ) ? trim( $name . ' ' . ( '' !== $email ? '<' . $email . '>' : '' ) ) : __( 'Anonymous', 'dns-theme-v4' );
		/* translators: %s: the FAQ's question */
		$subject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . sprintf( __( 'FAQ not approved: “%s”', 'dns-theme-v4' ), wp_strip_all_tags( get_the_title( $post_id ) ) );
		$headers = $bcc && strtolower( $bcc ) !== strtolower( $to ) ? array( 'Bcc: ' . $bcc ) : array();
		wp_mail( $to, $subject, $message . "\n\n— " . $from . "\n" . admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' ), $headers );
	}
	return '1';
}

// Editing a disapproved FAQ ends the pause and starts a full review period again.
add_action(
	'save_post_' . DNS_V4_FAQ_CPT,
	function ( $post_id ) {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! is_admin() || ! current_user_can( 'edit_post', $post_id ) || ! dns_v4_faq_review_held( $post_id ) ) {
			return;
		}
		delete_post_meta( $post_id, DNS_V4_FAQ_REVIEW_HOLD );
		update_post_meta( $post_id, DNS_V4_FAQ_REVIEW_START, time() );
	},
	30
);

/**
 * "Approved" / "Thank you" message after pressing a review button.
 */
function dns_v4_faq_review_notice() {
	if ( ! ( current_user_can( 'edit_posts' ) || dns_v4_faq_review_guest() || dns_v4_faq_review_cookie_ok() ) ) {
		return;
	}
	$text = '';
	if ( isset( $_GET['faq_approved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		$text = '1' === (string) wp_unslash( $_GET['faq_approved'] ) ? __( 'Approved. The FAQ is now live in its category.', 'dns-theme-v4' ) : __( 'That FAQ could not be approved. Check that it has a category to go live in.', 'dns-theme-v4' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	} elseif ( isset( $_GET['faq_disapproved'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$flag = sanitize_key( wp_unslash( $_GET['faq_disapproved'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '1' === $flag ) {
			$text = __( 'Thank you. Your feedback was sent to our team. This FAQ stays hidden, and its automatic go-live is paused until we have updated it.', 'dns-theme-v4' );
		} elseif ( 'short' === $flag ) {
			$text = __( 'Please write a few words about what should change, then send it again.', 'dns-theme-v4' );
		} else {
			$text = __( 'We could not send your feedback. Please try again.', 'dns-theme-v4' );
		}
	}
	if ( '' !== $text ) {
		echo '<p class="mx-auto mt-6 max-w-2xl rounded-btn bg-accent/10 px-4 py-3 text-sm font-semibold text-ink" role="status">' . esc_html( $text ) . '</p>';
	}
}

// ── Password for the review page ──────────────────────────────────────────────

/**
 * The password asked for before the review page (or a FAQ in review) is shown. Theme Settings → FAQ
 * settings → "Password for the review page" (FAQ by default). Blank = no password.
 *
 * @return string
 */
function dns_v4_faq_review_password() {
	return trim( (string) dns_v4_opt( 'faq_review_password' ) );
}

/**
 * The value kept in the visitor's cookie once the password was typed. It is derived from the password, so
 * changing the password signs everyone out, and the password itself never sits in the browser.
 *
 * @return string
 */
function dns_v4_faq_review_cookie_value() {
	return hash_hmac( 'sha256', 'dns_v4_faq_review|' . dns_v4_faq_review_password(), wp_salt( 'auth' ) );
}

/**
 * May this visitor see the review page? Yes when there is no password, for signed-in editors, for someone
 * with the private link (?k=), and for anyone who typed the password (cookie).
 *
 * @return bool
 */
function dns_v4_faq_review_unlocked() {
	if ( '' === dns_v4_faq_review_password() ) {
		return true;
	}
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return true;
	}
	if ( dns_v4_faq_review_guest() ) {
		return true;
	}
	return dns_v4_faq_review_cookie_ok();
}

/**
 * Did this visitor type the review page's password (valid cookie)? False when there is no password.
 *
 * @return bool
 */
function dns_v4_faq_review_cookie_ok() {
	if ( '' === dns_v4_faq_review_password() ) {
		return false;
	}
	$cookie = isset( $_COOKIE['dns_v4_faq_review'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['dns_v4_faq_review'] ) ) : '';
	return '' !== $cookie && hash_equals( dns_v4_faq_review_cookie_value(), $cookie );
}

/**
 * A per-FAQ token for visitors who typed the password: the cookie is HttpOnly, so the form carries
 * this proof instead (it can only be made from the cookie's value).
 *
 * @param int $post_id FAQ ID.
 * @return string
 */
function dns_v4_faq_review_token( $post_id ) {
	return hash_hmac( 'sha256', 'dns_v4_faq_act|' . (int) $post_id, dns_v4_faq_review_cookie_value() );
}

/**
 * Who is looking, as far as acting on this FAQ goes: 'dealer' (signed in, may edit it), 'link' (has the
 * private link), 'visitor' (typed the review page's password) or '' (may read at most).
 *
 * @param int $post_id FAQ ID.
 * @return string
 */
function dns_v4_faq_review_actor( $post_id ) {
	if ( current_user_can( 'edit_post', $post_id ) ) {
		return 'dealer';
	}
	if ( dns_v4_faq_review_guest() ) {
		return 'link';
	}
	return dns_v4_faq_review_cookie_ok() ? 'visitor' : '';
}

/**
 * Is this request for the review page while the password has not been given?
 *
 * @return bool
 */
function dns_v4_faq_review_gated() {
	return did_action( 'wp' ) && dns_v4_faq_enabled() && dns_v4_faq_review_request() && ! dns_v4_faq_review_unlocked();
}

// A page that asks for the password is private to the visitor: never cached.
add_action(
	'template_redirect',
	function () {
		if ( dns_v4_faq_review_gated() && ! headers_sent() ) {
			nocache_headers();
			if ( ! defined( 'DONOTCACHEPAGE' ) ) {
				define( 'DONOTCACHEPAGE', true );
			}
		}
	},
	22
);

// The password page replaces the review page's own template (nothing of the FAQs is printed).
add_filter(
	'template_include',
	function ( $template ) {
		if ( dns_v4_faq_review_gated() ) {
			$gate = locate_template( 'template-parts/faq/review-gate.php' );
			return $gate ? $gate : $template;
		}
		return $template;
	},
	99
);

/**
 * Where the visitor goes after typing the password: the page they came from, only when it is on this site.
 *
 * @param string $given Submitted address.
 * @return string
 */
function dns_v4_faq_review_back( $given ) {
	$term = dns_v4_faq_review_term();
	$home = $term ? get_term_link( $term ) : home_url( '/' );
	$home = is_string( $home ) ? $home : home_url( '/' );
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$to   = esc_url_raw( $given );
	// Compare hosts (never the start of the text): only an address on this site is trusted.
	return $to && wp_parse_url( $to, PHP_URL_HOST ) === $host ? remove_query_arg( 'faq_pw', $to ) : $home;
}

/**
 * The password form was sent. Ten wrong tries an hour from one address are the most (shared with the
 * private-link check); the address itself is never stored.
 */
function dns_v4_faq_review_handle_unlock() {
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
	$back   = dns_v4_faq_review_back( isset( $_POST['back'] ) ? wp_unslash( $_POST['back'] ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- the address is validated by dns_v4_faq_review_back(); the password is the check.
	if ( 'POST' !== $method || dns_v4_faq_review_blocked() ) {
		wp_die( esc_html__( 'Too many tries. Please wait an hour and try again.', 'dns-theme-v4' ), '', array( 'response' => 429 ) );
	}
	$given = isset( $_POST['pw'] ) ? mb_substr( trim( (string) wp_unslash( $_POST['pw'] ) ), 0, 100 ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared, never stored or printed.
	$right = dns_v4_faq_review_password();
	if ( '' !== $right && hash_equals( $right, $given ) ) {
		setcookie(
			'dns_v4_faq_review',
			dns_v4_faq_review_cookie_value(),
			array(
				'expires'  => time() + 7 * DAY_IN_SECONDS,
				'path'     => '/',
				'secure'   => is_ssl(),
				'httponly' => true,
				'samesite' => 'Lax',
			)
		);
		wp_safe_redirect( $back );
		exit;
	}
	dns_v4_faq_review_blocked( true );
	wp_safe_redirect( add_query_arg( 'faq_pw', '0', $back ) );
	exit;
}
add_action( 'admin_post_nopriv_dns_v4_faq_review_unlock', 'dns_v4_faq_review_handle_unlock' );
add_action( 'admin_post_dns_v4_faq_review_unlock', 'dns_v4_faq_review_handle_unlock' );

// ── Admin ─────────────────────────────────────────────────────────────────────

add_action(
	'add_meta_boxes_' . DNS_V4_FAQ_CPT,
	function ( $post ) {
		if ( dns_v4_faq_is_staged( $post ) ) {
			add_meta_box( 'dns_v4_faq_review', __( 'New FAQ in review', 'dns-theme-v4' ), 'dns_v4_faq_review_box', DNS_V4_FAQ_CPT, 'side', 'high' );
		}
	}
);

/**
 * The review box: when it goes live, where, and an Approve link.
 *
 * @param WP_Post $post FAQ.
 */
function dns_v4_faq_review_box( $post ) {
	wp_nonce_field( 'dns_v4_faq_review', 'dns_v4_faq_review_nonce' );
	$target = dns_v4_faq_review_target( $post->ID );
	$due    = dns_v4_faq_review_due( $post->ID );
	echo '<p style="margin-top:0">' . esc_html__( 'This FAQ is hidden from your site until it is approved.', 'dns-theme-v4' ) . '</p>';
	if ( $due ) {
		/* translators: %s: date */
		echo '<p>' . esc_html( sprintf( __( 'It goes live by itself on %s.', 'dns-theme-v4' ), wp_date( get_option( 'date_format' ), $due ) ) ) . '</p>';
	} elseif ( ! $target ) {
		echo '<p><strong>' . esc_html__( 'Tick the category it should go live in.', 'dns-theme-v4' ) . '</strong></p>';
	}
	echo '<p style="margin-bottom:4px"><strong>' . esc_html__( 'Goes live in', 'dns-theme-v4' ) . '</strong></p>';
	echo '<div style="max-height:200px;overflow:auto;border:1px solid #dcdcde;padding:6px 8px">';
	foreach ( dns_v4_faq_review_choices() as $row ) {
		echo '<label style="display:block;margin:2px 0 2px ' . (int) $row['depth'] * 14 . 'px"><input type="checkbox" name="dns_v4_faq_review_target[]" value="' . (int) $row['term']->term_id . '"' . checked( in_array( (int) $row['term']->term_id, $target, true ), true, false ) . '> ' . esc_html( $row['term']->name ) . '</label>';
	}
	echo '</div>';
	if ( $target && current_user_can( 'edit_post', $post->ID ) ) {
		$url = wp_nonce_url( admin_url( 'admin-post.php?action=dns_v4_faq_approve&post=' . (int) $post->ID . '&to=admin' ), 'dns_v4_faq_approve_' . $post->ID );
		echo '<p style="margin-bottom:0"><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Approve and publish now', 'dns-theme-v4' ) . '</a></p>';
	}
}

/**
 * Categories a FAQ can go live in: the company and product lines, with their topics.
 *
 * @return array[] Each: term, depth.
 */
function dns_v4_faq_review_choices() {
	$rows = array();
	$all  = get_terms(
		array(
			'taxonomy'   => DNS_V4_FAQ_TAX,
			'hide_empty' => false,
			'exclude'    => array( dns_v4_faq_review_id() ),
		)
	);
	if ( is_wp_error( $all ) ) {
		return $rows;
	}
	$walk = function ( $parent, $depth ) use ( &$walk, &$rows, $all ) {
		foreach ( $all as $t ) {
			if ( (int) $t->parent === (int) $parent ) {
				$rows[] = array(
					'term'  => $t,
					'depth' => $depth,
				);
				$walk( $t->term_id, $depth + 1 );
			}
		}
	};
	$walk( 0, 0 );
	return $rows;
}

add_action(
	'save_post_' . DNS_V4_FAQ_CPT,
	function ( $post_id ) {
		if ( ! isset( $_POST['dns_v4_faq_review_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_faq_review_nonce'] ), 'dns_v4_faq_review' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) || ! dns_v4_faq_is_staged( $post_id ) ) {
			return;
		}
		$ids = isset( $_POST['dns_v4_faq_review_target'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['dns_v4_faq_review_target'] ) ) : array();
		$ids = array_values(
			array_filter(
				$ids,
				function ( $id ) {
					$t = get_term( $id, DNS_V4_FAQ_TAX );
					return $t instanceof WP_Term && ! dns_v4_faq_is_review_term( $t );
				}
			)
		);
		update_post_meta( $post_id, DNS_V4_FAQ_REVIEW_TARGET, $ids );
	},
	20
);

// FAQs → All FAQs: a "Review" column, an "In review" view and an Approve row action.
add_filter(
	'manage_' . DNS_V4_FAQ_CPT . '_posts_columns',
	function ( $cols ) {
		$cols['dns_v4_review'] = __( 'Review', 'dns-theme-v4' );
		return $cols;
	}
);
add_action(
	'manage_' . DNS_V4_FAQ_CPT . '_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'dns_v4_review' !== $col ) {
			return;
		}
		if ( dns_v4_faq_is_staged( $post_id ) ) {
			$due = dns_v4_faq_review_due( $post_id );
			echo '<strong>' . esc_html__( 'In review', 'dns-theme-v4' ) . '</strong><br>';
			if ( dns_v4_faq_review_held( $post_id ) ) {
				esc_html_e( 'Not approved: changes requested (countdown paused)', 'dns-theme-v4' );
			} elseif ( $due ) {
				/* translators: %s: date */
				echo esc_html( sprintf( __( 'Live on %s', 'dns-theme-v4' ), wp_date( get_option( 'date_format' ), $due ) ) );
			} elseif ( ! dns_v4_faq_review_target( $post_id ) ) {
				esc_html_e( 'Needs a category to go live in', 'dns-theme-v4' );
			}
		} else {
			$done = get_post_meta( $post_id, DNS_V4_FAQ_REVIEW_DONE, true );
			if ( is_array( $done ) && ! empty( $done['time'] ) ) {
				/* translators: %s: date */
				echo esc_html( sprintf( 'auto' !== $done['how'] ? __( 'Approved %s', 'dns-theme-v4' ) : __( 'Went live %s', 'dns-theme-v4' ), wp_date( get_option( 'date_format' ), (int) $done['time'] ) ) );
			}
		}
	},
	10,
	2
);
add_filter(
	'post_row_actions',
	function ( $actions, $post ) {
		if ( DNS_V4_FAQ_CPT === $post->post_type && dns_v4_faq_is_staged( $post ) && dns_v4_faq_review_target( $post->ID ) && current_user_can( 'edit_post', $post->ID ) ) {
			$url                       = wp_nonce_url( admin_url( 'admin-post.php?action=dns_v4_faq_approve&post=' . (int) $post->ID . '&to=admin' ), 'dns_v4_faq_approve_' . $post->ID );
			$actions['dns_v4_approve'] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Approve', 'dns-theme-v4' ) . '</a>';
		}
		return $actions;
	},
	10,
	2
);
add_filter(
	'views_edit-' . DNS_V4_FAQ_CPT,
	function ( $views ) {
		$term = dns_v4_faq_review_term();
		if ( $term && $term->count ) {
			/* translators: %d: number of FAQs */
			$views['dns_v4_review'] = '<a href="' . esc_url( admin_url( 'edit.php?post_type=' . DNS_V4_FAQ_CPT . '&' . DNS_V4_FAQ_TAX . '=' . DNS_V4_FAQ_REVIEW_SLUG ) ) . '">' . esc_html( sprintf( __( 'In review (%d)', 'dns-theme-v4' ), (int) $term->count ) ) . '</a>';
		}
		return $views;
	}
);
// FAQs → "Review page": the hidden page dealers approve on (nothing on the site links to it).
add_action(
	'admin_menu',
	function () {
		$term = dns_v4_faq_review_term();
		if ( dns_v4_faq_enabled() && $term ) {
			add_submenu_page( 'edit.php?post_type=' . DNS_V4_FAQ_CPT, __( 'New FAQs review page', 'dns-theme-v4' ), __( 'Review page ↗', 'dns-theme-v4' ), 'edit_posts', esc_url( get_term_link( $term ) ) );
		}
	},
	99
);
