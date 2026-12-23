<?php
/**
 * FAQ feedback: an "Anonymous feedback" button on every single FAQ opens a small form (a message;
 * name and email are optional). Dealers share their FAQs with their team and get honest comments
 * back, so the answers improve over time.
 *
 * - Stored as private entries under FAQs → Feedback (never shown on the site); optionally also
 *   emailed (Theme Settings → FAQ settings → Email new feedback to). Every piece is also BCC'd to
 *   DNS_V4_FAQ_FEEDBACK_BCC (filter dns_v4_faq_feedback_bcc), so DesignStudio sees it too.
 * - Bot protection without a CAPTCHA: a hidden trap field, a minimum time on the page, an hourly
 *   limit per visitor, and length limits. The IP address is used for the limit only (hashed, in a
 *   transient) and is never stored with the feedback.
 * - Markup: template-parts/faq/feedback.php; behaviour: "FAQ feedback" in assets/js/faq.js;
 *   endpoint dns-v4/v1/faq-feedback.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

define( 'DNS_V4_FAQ_FEEDBACK_CPT', 'dns_v4_faq_fb' );
define( 'DNS_V4_FAQ_FEEDBACK_BCC', 'faq-feedback@designstudio.com' );

/**
 * Is the feedback button on (Theme Settings → FAQ settings)?
 *
 * @return bool
 */
function dns_v4_faq_feedback_enabled() {
	return dns_v4_faq_enabled() && (bool) dns_v4_opt( 'faq_feedback' );
}

add_action(
	'init',
	function () {
		if ( ! dns_v4_faq_enabled() ) {
			return;
		}
		register_post_type(
			DNS_V4_FAQ_FEEDBACK_CPT,
			array(
				'labels'              => array(
					'name'          => __( 'FAQ feedback', 'dns-theme-v4' ),
					'singular_name' => __( 'Feedback', 'dns-theme-v4' ),
					'menu_name'     => __( 'Feedback', 'dns-theme-v4' ),
					'all_items'     => __( 'Feedback', 'dns-theme-v4' ),
					'edit_item'     => __( 'Feedback', 'dns-theme-v4' ),
					'search_items'  => __( 'Search feedback', 'dns-theme-v4' ),
					'not_found'     => __( 'No feedback yet.', 'dns-theme-v4' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => true,
				'show_in_menu'        => 'edit.php?post_type=' . DNS_V4_FAQ_CPT,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'show_in_rest'        => false,
				'rewrite'             => false,
				'supports'            => array( 'title', 'editor' ),
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
				'capabilities'        => array( 'create_posts' => 'do_not_allow' ), // Only visitors write feedback.
			)
		);
	}
);

// ── Admin list ───────────────────────────────────────────────────────────────

add_filter(
	'manage_' . DNS_V4_FAQ_FEEDBACK_CPT . '_posts_columns',
	function () {
		return array(
			'cb'                => '<input type="checkbox" />',
			'title'             => __( 'Feedback', 'dns-theme-v4' ),
			'dns_v4_fb_faq'     => __( 'About this FAQ', 'dns-theme-v4' ),
			'dns_v4_fb_from'    => __( 'From', 'dns-theme-v4' ),
			'date'              => __( 'Date', 'dns-theme-v4' ),
		);
	}
);
add_action(
	'manage_' . DNS_V4_FAQ_FEEDBACK_CPT . '_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'dns_v4_fb_faq' === $col ) {
			$faq = (int) get_post_meta( $post_id, '_dns_v4_fb_faq', true );
			if ( $faq && get_post( $faq ) ) {
				echo '<a href="' . esc_url( get_edit_post_link( $faq ) ) . '">' . esc_html( get_the_title( $faq ) ) . '</a>';
				if ( 'disapproved' === get_post_meta( $post_id, '_dns_v4_fb_kind', true ) ) {
					echo '<br><strong>' . esc_html__( 'Not approved (review)', 'dns-theme-v4' ) . '</strong>';
				}
			} else {
				echo '<span aria-hidden="true">—</span>';
			}
		} elseif ( 'dns_v4_fb_from' === $col ) {
			$name  = (string) get_post_meta( $post_id, '_dns_v4_fb_name', true );
			$email = (string) get_post_meta( $post_id, '_dns_v4_fb_email', true );
			if ( '' === $name && '' === $email ) {
				esc_html_e( 'Anonymous', 'dns-theme-v4' );
			} else {
				echo esc_html( $name );
				if ( '' !== $email ) {
					echo ' <a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
				}
			}
		}
	},
	10,
	2
);

// ── Endpoint ─────────────────────────────────────────────────────────────────

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'dns-v4/v1',
			'/faq-feedback',
			array(
				'methods'             => 'POST',
				'callback'            => 'dns_v4_faq_feedback_submit',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Take one piece of feedback.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function dns_v4_faq_feedback_submit( $request ) {
	if ( ! dns_v4_faq_feedback_enabled() ) {
		return new WP_Error( 'dns_v4_fb_off', __( 'Feedback is turned off.', 'dns-theme-v4' ), array( 'status' => 404 ) );
	}
	// A bot fills the hidden field; people never see it. The answer looks like success.
	if ( '' !== trim( (string) $request->get_param( 'website' ) ) ) {
		return rest_ensure_response( array( 'ok' => true ) );
	}
	// Nobody writes feedback in under 3 seconds (the page stamps the time it was built).
	$stamp = (int) $request->get_param( 't' );
	if ( $stamp && time() - $stamp < 3 ) {
		return new WP_Error( 'dns_v4_fb_fast', __( 'Please take a moment to write your feedback, then send it.', 'dns-theme-v4' ), array( 'status' => 400 ) );
	}
	// At most 5 pieces an hour from one visitor.
	$key   = 'dns_v4_fbrl_' . md5( dns_v4_client_ip() );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) {
		return new WP_Error( 'dns_v4_fb_many', __( 'You have sent a lot of feedback. Please try again later.', 'dns-theme-v4' ), array( 'status' => 429 ) );
	}

	$faq     = absint( $request->get_param( 'faq' ) );
	$message = mb_substr( sanitize_textarea_field( (string) $request->get_param( 'message' ) ), 0, 2000 );
	$name    = mb_substr( sanitize_text_field( (string) $request->get_param( 'name' ) ), 0, 80 );
	$email   = mb_substr( sanitize_email( (string) $request->get_param( 'email' ) ), 0, 120 );
	if ( mb_strlen( trim( $message ) ) < 5 ) {
		return new WP_Error( 'dns_v4_fb_short', __( 'Please write a few words of feedback.', 'dns-theme-v4' ), array( 'status' => 400 ) );
	}
	if ( ! $faq || DNS_V4_FAQ_CPT !== get_post_type( $faq ) || 'publish' !== get_post_status( $faq ) ) {
		return new WP_Error( 'dns_v4_fb_faq', __( 'We could not tell which FAQ this is about.', 'dns-theme-v4' ), array( 'status' => 400 ) );
	}

	$id = wp_insert_post(
		array(
			'post_type'    => DNS_V4_FAQ_FEEDBACK_CPT,
			'post_status'  => 'publish',
			'post_title'   => mb_substr( $message, 0, 80 ),
			'post_content' => $message,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return new WP_Error( 'dns_v4_fb_save', __( 'We could not save your feedback. Please try again.', 'dns-theme-v4' ), array( 'status' => 500 ) );
	}
	update_post_meta( $id, '_dns_v4_fb_faq', $faq );
	if ( '' !== $name ) {
		update_post_meta( $id, '_dns_v4_fb_name', $name );
	}
	if ( '' !== $email ) {
		update_post_meta( $id, '_dns_v4_fb_email', $email );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	// Every piece of feedback is also copied (BCC) to DesignStudio, so we can see which answers need work.
	// The dealer's own address (Theme Settings) gets it too; with none set, DesignStudio is the recipient.
	$bcc = sanitize_email( (string) apply_filters( 'dns_v4_faq_feedback_bcc', DNS_V4_FAQ_FEEDBACK_BCC ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	$to  = sanitize_email( (string) dns_v4_opt( 'faq_feedback_email' ) );
	if ( ! $to ) {
		$to  = $bcc;
		$bcc = '';
	}
	if ( $to ) {
		$who = ( '' !== $name || '' !== $email ) ? trim( $name . ' ' . ( '' !== $email ? '<' . $email . '>' : '' ) ) : __( 'Anonymous', 'dns-theme-v4' );
		/* translators: %s: the FAQ's question */
		$subject = sprintf( __( 'Feedback on the FAQ “%s”', 'dns-theme-v4' ), wp_strip_all_tags( get_the_title( $faq ) ) );
		$subject = '[' . wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) . '] ' . $subject;
		$headers = $bcc && strtolower( $bcc ) !== strtolower( $to ) ? array( 'Bcc: ' . $bcc ) : array();
		$body    = $message . "\n\n— " . $who . "\n" . get_permalink( $faq ) . "\n" . admin_url( 'edit.php?post_type=' . DNS_V4_FAQ_FEEDBACK_CPT );
		wp_mail( $to, $subject, $body, $headers );
	}

	return rest_ensure_response( array( 'ok' => true ) );
}
