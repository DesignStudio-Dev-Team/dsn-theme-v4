<?php
/**
 * Default page, "lead form beside it" layout (was the Interest / Lead page
 * template): the title, intro and page text with a photo or video and trust
 * points on the left, a sticky lead form on the right. Reads the previous
 * theme's Interest fields (_dsn_split_*), edited under Page layout & extras.
 *
 * Runs inside the loop.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_id    = get_the_ID();
$dns_v4_type  = get_post_meta( $dns_v4_id, '_dsn_split_media_type', true );
$dns_v4_video = (int) get_post_meta( $dns_v4_id, '_dsn_split_video', true );
$dns_v4_image = (int) get_post_meta( $dns_v4_id, '_dsn_split_image', true );
$dns_v4_logo  = (int) get_post_meta( $dns_v4_id, '_dsn_split_logo', true );
$dns_v4_intro = get_post_meta( $dns_v4_id, '_dsn_split_left_text', true );
$dns_v4_head  = get_post_meta( $dns_v4_id, '_dsn_split_right_heading', true );
$dns_v4_text  = get_post_meta( $dns_v4_id, '_dsn_split_right_text', true );
$dns_v4_sc    = get_post_meta( $dns_v4_id, '_dsn_split_right_shortcode', true );
if ( ! $dns_v4_image ) {
	$dns_v4_image = (int) get_post_thumbnail_id();
}
if ( ! $dns_v4_video && ! $dns_v4_image ) {
	$dns_v4_image = (int) dns_v4_opt( 'hero_image' );
	$dns_v4_video = 'video' === dns_v4_opt( 'hero_media_type' ) ? (int) dns_v4_opt( 'hero_video' ) : 0;
	$dns_v4_type  = $dns_v4_video ? 'video' : 'image';
}
// Matched on the default-language title, so translated pages pick the same interest.
$dns_v4_title    = get_the_title( (int) apply_filters( 'wpml_object_id', $dns_v4_id, 'page', true, dns_v4_default_lang() ) );
$dns_v4_interest = dns_v4_interest( false !== stripos( $dns_v4_title, 'sauna' ) ? 'Saunas' : ( false !== stripos( $dns_v4_title, 'plunge' ) ? 'Cold Plunge' : ( false !== stripos( $dns_v4_title, 'swim' ) ? 'Swim Spas' : 'Hot Tubs' ) ) );
$dns_v4_hide     = '1' === get_post_meta( $dns_v4_id, '_dsn_two_col_hide_title', true );
?>
<section class="relative bg-surface">
	<div class="container-x grid gap-10 py-10 lg:grid-cols-[1.1fr_.9fr] lg:gap-14 lg:py-16">
		<div>
			<?php if ( function_exists( 'woocommerce_breadcrumb' ) && ! dns_v4_is_campaign_page() ) : ?>
				<div class="mb-4"><?php woocommerce_breadcrumb(); ?></div>
			<?php endif; ?>
			<h1 class="font-display text-4xl leading-tight tracking-tight text-ink sm:text-5xl<?php echo $dns_v4_hide ? ' sr-only' : ''; ?>"><?php the_title(); ?></h1>
			<?php if ( $dns_v4_intro ) : ?>
				<div class="prose-dns-v4 mt-6 max-w-2xl"><?php echo wp_kses_post( wpautop( $dns_v4_intro ) ); ?></div>
			<?php endif; ?>
			<?php if ( '' !== trim( get_the_content() ) ) : ?>
				<div class="prose-dns-v4 mt-6 max-w-2xl"><?php the_content(); ?></div>
			<?php endif; ?>
			<div class="relative mt-8 aspect-[4/3] overflow-hidden rounded-card bg-ink shadow-lift lg:aspect-[5/4]">
				<?php if ( 'video' === $dns_v4_type && $dns_v4_video ) : ?>
					<video class="absolute inset-0 h-full w-full object-cover" autoplay muted loop playsinline preload="metadata" <?php echo $dns_v4_image ? 'poster="' . esc_url( wp_get_attachment_image_url( $dns_v4_image, 'large' ) ) . '"' : ''; ?>><source src="<?php echo esc_url( wp_get_attachment_url( $dns_v4_video ) ); ?>" type="<?php echo esc_attr( get_post_mime_type( $dns_v4_video ) ); ?>"></video>
				<?php else : ?>
					<?php echo dns_v4_img( $dns_v4_image, 'large', array( 'class' => 'absolute inset-0 h-full w-full object-cover', 'loading' => 'eager', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
				<div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-transparent to-transparent"></div>
				<?php if ( $dns_v4_logo ) : ?>
					<div class="absolute bottom-5 left-5 rounded-btn bg-[#fff]/95 px-4 py-3 shadow-lg"><?php echo dns_v4_img( $dns_v4_logo, 'medium', array( 'class' => 'h-8 w-auto', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
			</div>
			<ul class="mt-8 grid gap-4 sm:grid-cols-3">
				<?php foreach ( array_slice( (array) dns_v4_opt( 'trust_items' ), 0, 3 ) as $dns_v4_t ) : ?>
					<li class="flex items-center gap-3 rounded-card bg-white p-4 text-sm font-semibold text-ink ring-1 ring-ink/5"><?php dns_v4_the_icon( $dns_v4_t['icon'], 'h-5 w-5 shrink-0 text-primary' ); ?><?php echo esc_html( $dns_v4_t['text'] ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="lg:sticky lg:top-[calc(7rem+var(--dns-v4-adminbar))] lg:self-start" id="page-form">
			<div class="rounded-card bg-white p-6 shadow-lift ring-1 ring-ink/5 sm:p-8">
				<p class="eyebrow text-primary"><?php esc_html_e( 'Free consultation', 'dns-theme-v4' ); ?></p>
				<h2 class="mt-2 font-display text-3xl leading-tight text-ink"><?php echo esc_html( $dns_v4_head ? $dns_v4_head : dns_v4_opt( 'hero_form_title' ) ); ?></h2>
				<div class="mt-2 space-y-3 text-ink/60 [&_a]:font-medium [&_a]:text-action [&_a]:underline [&_ul]:list-disc [&_ul]:pl-5"><?php echo $dns_v4_text ? wp_kses_post( wpautop( $dns_v4_text ) ) : '<p>' . esc_html( dns_v4_opt( 'hero_form_text' ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<div class="mt-6">
					<?php
					// A form chosen on the page (e.g. a brand lead-routing Gravity Form) always wins.
					if ( $dns_v4_sc ) {
						dns_v4_lead_form( array( 'gravity' => $dns_v4_sc ) );
					} else {
						dns_v4_lead_form( array( 'source' => 'interest-page', 'interest' => $dns_v4_interest ) );
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>
