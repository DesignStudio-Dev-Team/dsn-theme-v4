<?php
/**
 * Share Your Story form. A real form: without JavaScript it posts to
 * admin-post.php and comes back with ?story=sent (or an error code);
 * assets/js/portfolio.js sends it to dns-v4/v1/portfolio and shows the
 * result in place. Either way it becomes a PENDING story (inc/portfolio.php).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

// Result of a no-JavaScript submission (read-only, only picks a message).
$dns_v4_state = isset( $_GET['story'] ) ? sanitize_key( wp_unslash( $_GET['story'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$dns_v4_msgs  = array(
	'sent'           => __( 'Thank you! We received your story. We read every one and review it before it appears on our website.', 'dns-theme-v4' ),
	'dns_v4_invalid' => __( 'Please fill in your name, email, town and story, and give permission to publish it.', 'dns-theme-v4' ),
	'dns_v4_photos'  => __( 'Please send up to 6 JPG, PNG or WebP photos of up to 10 MB each.', 'dns-theme-v4' ),
	'dns_v4_avatar'  => __( 'Your photo must be a JPG, PNG or WebP file of up to 5 MB.', 'dns-theme-v4' ),
	'dns_v4_rate'    => __( 'Too many stories sent from here. Please try again later or email us.', 'dns-theme-v4' ),
);
$dns_v4_i18n  = array(
	'sending'   => __( 'Sending your story…', 'dns-theme-v4' ),
	'sent'      => $dns_v4_msgs['sent'],
	'error'     => __( 'We couldn’t send your story. Please try again or email us.', 'dns-theme-v4' ),
	'tooMany'   => __( 'Please choose up to 6 photos.', 'dns-theme-v4' ),
	'tooBig'    => __( 'Each photo can be up to 10 MB.', 'dns-theme-v4' ),
	'avatarBig' => __( 'Your photo can be up to 5 MB.', 'dns-theme-v4' ),
	/* translators: %d: number of photos */
	'selected'  => __( '%d photos selected', 'dns-theme-v4' ),
);
$dns_v4_back = remove_query_arg( 'story', get_permalink() );
$dns_v4_msg  = isset( $dns_v4_msgs[ $dns_v4_state ] ) ? $dns_v4_msgs[ $dns_v4_state ] : ( '' !== $dns_v4_state ? $dns_v4_i18n['error'] : '' );
?>
<h2 class="font-display text-2xl text-ink sm:text-3xl"><?php esc_html_e( 'Send us your story', 'dns-theme-v4' ); ?></h2>

<?php if ( $dns_v4_msg ) : ?>
	<p class="mt-4 rounded-btn p-4 <?php echo 'sent' === $dns_v4_state ? 'bg-primary/10 text-ink' : 'bg-red-500/10 text-ink'; ?>" role="status"><?php echo esc_html( $dns_v4_msg ); ?></p>
<?php endif; ?>

<?php if ( 'sent' !== $dns_v4_state ) : ?>
	<form class="mt-6 grid gap-5 sm:grid-cols-2" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-story-form data-rest="<?php echo esc_url( rest_url( 'dns-v4/v1/portfolio' ) ); ?>" data-i18n="<?php echo esc_attr( wp_json_encode( $dns_v4_i18n ) ); ?>">
		<input type="hidden" name="action" value="dns_v4_portfolio">
		<input type="hidden" name="back" value="<?php echo esc_url( $dns_v4_back ); ?>">
		<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

		<div class="field">
			<label for="story-name"><?php esc_html_e( 'Your name, as you’d like it shown', 'dns-theme-v4' ); ?> *</label>
			<input class="input" id="story-name" name="name" type="text" maxlength="80" autocomplete="name" placeholder="<?php esc_attr_e( 'e.g. Megan R. or The Andersons', 'dns-theme-v4' ); ?>" required>
		</div>
		<div class="field">
			<label for="story-email"><?php esc_html_e( 'Your email (never published)', 'dns-theme-v4' ); ?> *</label>
			<input class="input" id="story-email" name="email" type="email" maxlength="120" autocomplete="email" required>
		</div>
		<div class="field">
			<label for="story-town"><?php esc_html_e( 'Town (no street address)', 'dns-theme-v4' ); ?> *</label>
			<input class="input" id="story-town" name="town" type="text" maxlength="80" autocomplete="address-level2" required>
		</div>
		<div class="field">
			<label for="story-state"><?php esc_html_e( 'State', 'dns-theme-v4' ); ?></label>
			<input class="input" id="story-state" name="state" type="text" maxlength="40" autocomplete="address-level1">
		</div>
		<div class="field sm:col-span-2">
			<label for="story-model"><?php esc_html_e( 'What did we do for you? (e.g. the hot tub or pool you bought)', 'dns-theme-v4' ); ?></label>
			<input class="input" id="story-model" name="model" type="text" maxlength="120">
		</div>
		<div class="field sm:col-span-2">
			<label for="story-text"><?php esc_html_e( 'Your story', 'dns-theme-v4' ); ?> *</label>
			<textarea class="input min-h-[10rem]" id="story-text" name="story" rows="7" maxlength="6000" required></textarea>
		</div>
		<div class="field sm:col-span-2">
			<label for="story-photos"><?php esc_html_e( 'Photos (up to 6, JPG, PNG or WebP, 10 MB each)', 'dns-theme-v4' ); ?></label>
			<input class="input file:mr-4 file:rounded-full file:border-0 file:bg-surface file:px-4 file:py-2 file:font-semibold file:text-ink" id="story-photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-story-photos>
			<p class="mt-1.5 text-xs text-ink/55" data-story-photo-note><?php esc_html_e( 'Photos of your backyard are our favorite.', 'dns-theme-v4' ); ?></p>
		</div>
		<div class="field sm:col-span-2">
			<label for="story-avatar"><?php esc_html_e( 'A photo of you (optional, JPG, PNG or WebP, up to 5 MB)', 'dns-theme-v4' ); ?></label>
			<input class="input file:mr-4 file:rounded-full file:border-0 file:bg-surface file:px-4 file:py-2 file:font-semibold file:text-ink" id="story-avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="story-avatar-note">
			<p class="mt-1.5 text-xs text-ink/55" id="story-avatar-note"><?php esc_html_e( 'Shown as a small round picture next to your name. Without one, we show the first letter of your name.', 'dns-theme-v4' ); ?></p>
		</div>
		<div class="field sm:col-span-2">
			<label for="story-video"><?php esc_html_e( 'Video link (optional, YouTube or Vimeo)', 'dns-theme-v4' ); ?></label>
			<input class="input" id="story-video" name="video" type="url" maxlength="300" placeholder="https://">
		</div>
		<div class="field sm:col-span-2">
			<label class="flex items-start gap-3 font-normal">
				<input class="mt-1 h-5 w-5 shrink-0 accent-[rgb(var(--c-primary))]" type="checkbox" name="consent" value="1" required>
				<span class="text-[15px] leading-relaxed text-ink/80"><?php /* translators: %s: business name */ echo esc_html( sprintf( __( 'I give %s permission to publish my story, first name or nickname, town and photos on its website and in its marketing.', 'dns-theme-v4' ), get_bloginfo( 'name' ) ) ); ?></span>
			</label>
		</div>
		<div class="sm:col-span-2">
			<button type="submit" class="btn btn-accent btn-lg w-full sm:w-auto"><?php esc_html_e( 'Send my story', 'dns-theme-v4' ); ?></button>
			<p class="mt-3 text-sm text-ink/70" role="status" aria-live="polite" data-story-status></p>
		</div>
	</form>
<?php endif; ?>
