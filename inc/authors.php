<?php
/**
 * Authors: the details shown in the left-column author block on blog posts
 * and FAQs, all taken from the WordPress profile (Users → Profile):
 *
 *  - Display name, Biographical Info and Website — WordPress's own fields;
 *  - Profile photo and Job title — added by the theme under "Author details".
 *    The photo (a Media Library image) replaces the Gravatar in every
 *    get_avatar() call; without one, Gravatar is used as before;
 *  - Facebook, Instagram, LinkedIn, X and YouTube links — added to Contact
 *    Info. Links saved by an SEO plugin under the same network names (e.g.
 *    Yoast's `facebook`, `linkedin`) are used when the theme's are empty.
 *
 * The same details feed the Person structured data of posts and FAQs.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Social networks offered on the profile, in display order.
 *
 * @return array network => [label, icon, other plugin's meta key].
 */
function dns_v4_author_networks() {
	return array(
		'facebook'  => array( __( 'Facebook', 'dns-theme-v4' ), 'facebook', 'facebook' ),
		'instagram' => array( __( 'Instagram', 'dns-theme-v4' ), 'instagram', 'instagram' ),
		'linkedin'  => array( __( 'LinkedIn', 'dns-theme-v4' ), 'linkedin', 'linkedin' ),
		'x'         => array( __( 'X (Twitter)', 'dns-theme-v4' ), 'x', 'twitter' ),
		'youtube'   => array( __( 'YouTube', 'dns-theme-v4' ), 'youtube', 'youtube' ),
	);
}

// ── Profile fields ────────────────────────────────────────────────────────────

add_filter(
	'user_contactmethods',
	function ( $methods ) {
		foreach ( dns_v4_author_networks() as $key => $n ) {
			/* translators: %s: social network, e.g. Facebook */
			$methods[ 'dns_v4_' . $key ] = sprintf( __( '%s profile URL', 'dns-theme-v4' ), $n[0] );
		}
		return $methods;
	}
);

/**
 * Render the "Author details" section of the profile page.
 *
 * @param WP_User $user User being edited.
 */
function dns_v4_author_profile_fields( $user ) {
	wp_nonce_field( 'dns_v4_author_profile', 'dns_v4_author_nonce' );
	?>
	<h2><?php esc_html_e( 'Author details', 'dns-theme-v4' ); ?></h2>
	<p class="description"><?php esc_html_e( 'Shown with your name on blog posts and FAQs, together with your profile picture, Biographical Info, Website and the social links above.', 'dns-theme-v4' ); ?></p>
	<table class="form-table" role="presentation">
		<?php
		if ( current_user_can( 'upload_files' ) ) :
			$photo = (int) get_user_meta( $user->ID, 'dns_v4_avatar', true );
			$thumb = $photo ? wp_get_attachment_image_url( $photo, 'thumbnail' ) : '';
			?>
			<tr>
				<th><?php esc_html_e( 'Profile photo', 'dns-theme-v4' ); ?></th>
				<td>
					<span class="dns-v4-media" data-media data-media-type="image">
						<input type="hidden" name="dns_v4_avatar" value="<?php echo $photo ? (int) $photo : ''; ?>" data-media-input>
						<span class="dns-v4-media__preview" data-media-preview><?php echo $thumb ? '<img src="' . esc_url( $thumb ) . '" alt="">' : ''; ?></span>
						<button type="button" class="button" data-media-pick><?php esc_html_e( 'Choose photo', 'dns-theme-v4' ); ?></button>
						<button type="button" class="button-link" data-media-clear><?php esc_html_e( 'Remove', 'dns-theme-v4' ); ?></button>
					</span>
					<p class="description"><?php esc_html_e( 'Upload or pick a square photo (at least 300 × 300 px). It replaces your Gravatar everywhere on the site; remove it to use Gravatar again.', 'dns-theme-v4' ); ?></p>
				</td>
			</tr>
		<?php endif; ?>
		<tr>
			<th><label for="dns-v4-job-title"><?php esc_html_e( 'Job title', 'dns-theme-v4' ); ?></label></th>
			<td>
				<input type="text" id="dns-v4-job-title" name="dns_v4_job_title" class="regular-text" maxlength="80" value="<?php echo esc_attr( get_user_meta( $user->ID, 'dns_v4_job_title', true ) ); ?>">
				<p class="description"><?php esc_html_e( 'e.g. Hot Tub Specialist, Water Care Expert, Owner', 'dns-theme-v4' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}
add_action( 'show_user_profile', 'dns_v4_author_profile_fields' );
add_action( 'edit_user_profile', 'dns_v4_author_profile_fields' );

/**
 * Save the "Author details" section.
 *
 * @param int $user_id User ID.
 */
function dns_v4_author_profile_save( $user_id ) {
	if ( ! isset( $_POST['dns_v4_author_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_author_nonce'] ), 'dns_v4_author_profile' ) || ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}
	$title = isset( $_POST['dns_v4_job_title'] ) ? sanitize_text_field( wp_unslash( $_POST['dns_v4_job_title'] ) ) : '';
	update_user_meta( $user_id, 'dns_v4_job_title', mb_substr( $title, 0, 80 ) );

	// The photo field is only on the form for users who can upload files.
	if ( isset( $_POST['dns_v4_avatar'] ) && current_user_can( 'upload_files' ) ) {
		$photo = absint( $_POST['dns_v4_avatar'] );
		if ( $photo && wp_attachment_is_image( $photo ) ) {
			update_user_meta( $user_id, 'dns_v4_avatar', $photo );
		} else {
			delete_user_meta( $user_id, 'dns_v4_avatar' );
		}
	}
}
add_action( 'personal_options_update', 'dns_v4_author_profile_save' );
add_action( 'edit_user_profile_update', 'dns_v4_author_profile_save' );

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( ! in_array( $hook, array( 'profile.php', 'user-edit.php' ), true ) || ! current_user_can( 'upload_files' ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
		wp_add_inline_style( 'common', '.dns-v4-media{display:flex;align-items:center;gap:10px;flex-wrap:wrap}.dns-v4-media__preview img{width:96px;height:96px;border-radius:50%;object-fit:cover;display:block}' );
	}
);

add_filter(
	'user_profile_picture_description',
	function ( $description ) {
		return current_user_can( 'upload_files' ) ? esc_html__( 'Upload your own photo under “Author details” below, or change your picture on Gravatar.', 'dns-theme-v4' ) : $description;
	}
);

// ── Profile photo ─────────────────────────────────────────────────────────────

/**
 * The user behind get_avatar()'s argument.
 *
 * @param mixed $id_or_email User ID, email, WP_User, WP_Post or WP_Comment.
 * @return int User ID, 0 when there is none.
 */
function dns_v4_avatar_user_id( $id_or_email ) {
	if ( is_numeric( $id_or_email ) ) {
		return (int) $id_or_email;
	}
	if ( $id_or_email instanceof WP_User ) {
		return (int) $id_or_email->ID;
	}
	if ( $id_or_email instanceof WP_Post ) {
		return (int) $id_or_email->post_author;
	}
	if ( $id_or_email instanceof WP_Comment ) {
		return (int) $id_or_email->user_id;
	}
	if ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
		$user = get_user_by( 'email', $id_or_email );
		return $user ? (int) $user->ID : 0;
	}
	return 0;
}

// A photo uploaded on the profile replaces the Gravatar wherever WordPress
// shows the user's avatar (author blocks, comments, the admin bar…).
add_filter(
	'pre_get_avatar_data',
	function ( $args, $id_or_email ) {
		$user_id = dns_v4_avatar_user_id( $id_or_email );
		$photo   = $user_id ? (int) get_user_meta( $user_id, 'dns_v4_avatar', true ) : 0;
		if ( ! $photo ) {
			return $args;
		}
		// Square crop for small avatars; larger ones need more pixels.
		$size = isset( $args['size'] ) ? (int) $args['size'] : 96;
		$src  = wp_get_attachment_image_src( $photo, $size <= 150 ? 'thumbnail' : 'medium' );
		if ( $src ) {
			$args['url']          = $src[0];
			$args['found_avatar'] = true;
		}
		return $args;
	},
	10,
	2
);

// ── Data ──────────────────────────────────────────────────────────────────────

/**
 * An author's public details from their profile.
 *
 * @param int $user_id User ID.
 * @return array|null id, name, url (author page), job, bio (text), website,
 *                    social (network => [label, icon, url]); null when the
 *                    user doesn't exist.
 */
function dns_v4_author( $user_id ) {
	static $cache = array();
	$user_id = (int) $user_id;
	if ( array_key_exists( $user_id, $cache ) ) {
		return $cache[ $user_id ];
	}
	$user = $user_id ? get_userdata( $user_id ) : false;
	if ( ! $user ) {
		$cache[ $user_id ] = null;
		return null;
	}
	$social = array();
	foreach ( dns_v4_author_networks() as $key => $n ) {
		$url = trim( (string) get_user_meta( $user_id, 'dns_v4_' . $key, true ) );
		if ( '' === $url ) {
			$url = trim( (string) get_user_meta( $user_id, $n[2], true ) );
		}
		// Yoast saves an X/Twitter handle rather than a URL.
		if ( '' !== $url && 'x' === $key && ! preg_match( '#^https?://#i', $url ) ) {
			$url = 'https://x.com/' . ltrim( $url, '@' );
		}
		if ( '' !== $url && wp_http_validate_url( $url ) ) {
			$social[ $key ] = array( $n[0], $n[1], $url );
		}
	}
	$cache[ $user_id ] = array(
		'id'      => $user_id,
		'name'    => $user->display_name,
		'url'     => get_author_posts_url( $user_id ),
		'job'     => trim( (string) get_user_meta( $user_id, 'dns_v4_job_title', true ) ),
		'bio'     => trim( (string) get_the_author_meta( 'description', $user_id ) ),
		'website' => wp_http_validate_url( $user->user_url ) ? $user->user_url : '',
		'social'  => $social,
	);
	return $cache[ $user_id ];
}

/**
 * Person structured data for an author.
 *
 * @param int $user_id User ID.
 * @return array Empty when the user doesn't exist.
 */
function dns_v4_author_schema( $user_id ) {
	$a = dns_v4_author( $user_id );
	if ( ! $a ) {
		return array();
	}
	$person = array(
		'@type' => 'Person',
		'name'  => $a['name'],
		'url'   => $a['url'],
	);
	if ( $a['job'] ) {
		$person['jobTitle'] = $a['job'];
	}
	if ( $a['bio'] ) {
		$person['description'] = wp_strip_all_tags( $a['bio'] );
	}
	$image = get_avatar_url( $a['id'], array( 'size' => 256 ) );
	if ( $image ) {
		$person['image'] = $image;
	}
	$same = array_merge( $a['website'] ? array( $a['website'] ) : array(), wp_list_pluck( $a['social'], 2 ) );
	if ( $same ) {
		$person['sameAs'] = array_values( $same );
	}
	$person['worksFor'] = array(
		'@type' => 'Organization',
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);
	return $person;
}
