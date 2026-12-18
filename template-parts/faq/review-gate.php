<?php
/**
 * Password page for the FAQ review page: shown instead of the list (or a FAQ in review) until the
 * visitor types the password set in Theme Settings → FAQ settings. Nothing of the FAQs is printed here.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_back  = is_singular() ? get_permalink() : ( dns_v4_faq_review_term() ? get_term_link( dns_v4_faq_review_term() ) : home_url( '/' ) );
$dns_v4_back  = is_string( $dns_v4_back ) ? $dns_v4_back : home_url( '/' );
$dns_v4_wrong = isset( $_GET['faq_pw'] ) && '0' === (string) wp_unslash( $_GET['faq_pw'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
get_header();
?>
<section class="section bg-surface">
	<div class="container-x">
		<div class="mx-auto max-w-md rounded-card bg-white p-6 text-center shadow-lift sm:p-8">
			<span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-accent text-on-accent"><?php dns_v4_the_icon( 'shield', 'h-6 w-6' ); ?></span>
			<h1 class="mt-4 font-display text-2xl leading-tight text-ink sm:text-3xl"><?php esc_html_e( 'FAQs to review and approve', 'dns-theme-v4' ); ?></h1>
			<p class="mt-2 text-ink/70"><?php esc_html_e( 'This page is private and these FAQs are not public yet. Enter the password to read them.', 'dns-theme-v4' ); ?></p>
			<form class="mt-5 text-left" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="dns_v4_faq_review_unlock">
				<input type="hidden" name="back" value="<?php echo esc_url( $dns_v4_back ); ?>">
				<label for="dns-v4-faq-review-pw" class="field-label mb-1 block text-sm font-semibold text-ink"><?php esc_html_e( 'Password', 'dns-theme-v4' ); ?></label>
				<input id="dns-v4-faq-review-pw" name="pw" type="password" class="input" autocomplete="current-password" required<?php echo $dns_v4_wrong ? ' aria-invalid="true" aria-describedby="dns-v4-faq-review-err"' : ''; ?>>
				<?php if ( $dns_v4_wrong ) : ?>
					<p id="dns-v4-faq-review-err" class="mt-2 text-sm font-semibold text-ink" role="alert"><?php esc_html_e( 'That password isn’t right. Please try again.', 'dns-theme-v4' ); ?></p>
				<?php endif; ?>
				<button type="submit" class="btn btn-accent mt-4 w-full"><?php esc_html_e( 'Show the FAQs', 'dns-theme-v4' ); ?></button>
			</form>
		</div>
	</div>
</section>
<?php
get_footer();
