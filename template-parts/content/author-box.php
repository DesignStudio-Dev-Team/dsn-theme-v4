<?php
/**
 * Author block at the top of the left column on blog posts and FAQs:
 * profile picture, name, job title, site name, Biographical Info, social
 * links and Website, all from the author's WordPress profile
 * (inc/authors.php). Empty profile fields are left out; a long bio opens
 * with "Read more".
 *
 * $args:
 *  - user  (int)    Author user ID.
 *  - label (string) Optional eyebrow above the name, e.g. "Answered by".
 *  - links (bool)   Show the social links and Website (default true; FAQs turn them off).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_a = dns_v4_author( isset( $args['user'] ) ? (int) $args['user'] : 0 );
if ( ! $dns_v4_a ) {
	return;
}
$dns_v4_label = isset( $args['label'] ) ? (string) $args['label'] : '';
$dns_v4_btn   = 'grid h-10 w-10 place-items-center rounded-full bg-surface text-ink/70 ring-1 ring-ink/10 transition hover:bg-primary hover:text-white hover:ring-primary';

// Bios over 40 words start as their first 30 (the column is narrow) with "Read more".
$dns_v4_bio_text  = trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $dns_v4_a['bio'] ) ) );
$dns_v4_bio_words = '' === $dns_v4_bio_text ? array() : explode( ' ', $dns_v4_bio_text );
$dns_v4_bio_short = count( $dns_v4_bio_words ) > 40 ? rtrim( implode( ' ', array_slice( $dns_v4_bio_words, 0, 30 ) ), ',;:.' ) . '…' : '';
?>
<div class="pb-5 md:pb-6">
	<div class="flex items-center gap-4 md:block">
		<a href="<?php echo esc_url( $dns_v4_a['url'] ); ?>" class="block shrink-0" tabindex="-1" aria-hidden="true">
			<?php echo get_avatar( $dns_v4_a['id'], 128, '', '', array( 'class' => 'h-16 w-16 rounded-full object-cover ring-1 ring-ink/10 md:h-24 md:w-24' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>
		<div class="min-w-0 md:mt-4">
			<?php if ( '' !== $dns_v4_label ) : ?>
				<p class="eyebrow text-ink/50"><?php echo esc_html( $dns_v4_label ); ?></p>
			<?php endif; ?>
			<a href="<?php echo esc_url( $dns_v4_a['url'] ); ?>" rel="author" class="<?php echo '' !== $dns_v4_label ? 'mt-1 ' : ''; ?>block text-xl font-semibold leading-tight text-action hover:underline"><?php echo esc_html( $dns_v4_a['name'] ); ?></a>
			<?php if ( $dns_v4_a['job'] ) : ?>
				<p class="mt-1 text-[15px] font-semibold leading-snug text-ink/80"><?php echo esc_html( $dns_v4_a['job'] ); ?></p>
			<?php endif; ?>
			<p class="mt-0.5 text-[15px] leading-snug text-ink/60"><?php bloginfo( 'name' ); ?></p>
		</div>
	</div>

	<?php if ( $dns_v4_bio_short ) : ?>
		<?php // A long bio starts as its first words; the native <details> opens the whole bio without JavaScript. ?>
		<details class="group mt-4 text-[15px] leading-relaxed text-ink/70">
			<summary class="cursor-pointer list-none text-pretty group-open:hidden [&::-webkit-details-marker]:hidden">
				<?php echo esc_html( $dns_v4_bio_short ); ?>
				<span class="font-semibold text-action hover:underline"><?php esc_html_e( 'Read more', 'dns-theme-v4' ); ?></span>
			</summary>
			<div class="text-pretty [&>p+p]:mt-2 [&_a]:text-action [&_a]:underline"><?php echo wp_kses_post( wpautop( $dns_v4_a['bio'] ) ); ?></div>
		</details>
	<?php elseif ( $dns_v4_a['bio'] ) : ?>
		<div class="mt-4 text-[15px] leading-relaxed text-ink/70 text-pretty [&>p+p]:mt-2 [&_a]:text-action [&_a]:underline"><?php echo wp_kses_post( wpautop( $dns_v4_a['bio'] ) ); ?></div>
	<?php endif; ?>

	<?php if ( ( ! isset( $args['links'] ) || $args['links'] ) && ( $dns_v4_a['social'] || $dns_v4_a['website'] ) ) : ?>
		<div class="mt-4 flex flex-wrap gap-2">
			<?php foreach ( $dns_v4_a['social'] as $dns_v4_net ) : ?>
				<a href="<?php echo esc_url( $dns_v4_net[2] ); ?>" class="<?php echo esc_attr( $dns_v4_btn ); ?>" target="_blank" rel="noopener me" aria-label="<?php /* translators: 1: author name, 2: social network, e.g. Facebook */ echo esc_attr( sprintf( __( '%1$s on %2$s', 'dns-theme-v4' ), $dns_v4_a['name'], $dns_v4_net[0] ) ); ?>" title="<?php echo esc_attr( $dns_v4_net[0] ); ?>"><?php dns_v4_the_icon( $dns_v4_net[1], 'h-[18px] w-[18px]' ); ?></a>
			<?php endforeach; ?>
			<?php if ( $dns_v4_a['website'] ) : ?>
				<a href="<?php echo esc_url( $dns_v4_a['website'] ); ?>" class="<?php echo esc_attr( $dns_v4_btn ); ?>" target="_blank" rel="noopener me" aria-label="<?php /* translators: %s: author name */ echo esc_attr( sprintf( __( '%s’s website', 'dns-theme-v4' ), $dns_v4_a['name'] ) ); ?>" title="<?php esc_attr_e( 'Website', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'globe', 'h-[18px] w-[18px]' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
