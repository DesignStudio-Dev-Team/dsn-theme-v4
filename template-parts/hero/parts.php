<?php
/**
 * Shared hero pieces: eyebrow, headline, subtitle, buttons, proof row.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_dark  = ! empty( $args['dark'] );
$dns_v4_align = isset( $args['align'] ) ? $args['align'] : 'left';
$dns_v4_size  = isset( $args['size'] ) ? $args['size'] : 'xl';
$dns_v4_cta2  = dns_v4_opt( 'hero_cta2_link' );
?>
<?php if ( dns_v4_opt( 'hero_eyebrow' ) ) : ?>
	<p class="hero-eyebrow hero-in inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold uppercase tracking-[.16em] <?php echo $dns_v4_dark ? 'bg-white/10 text-white ring-1 ring-white/20 backdrop-blur' : 'bg-primary/10 text-primary'; ?>">
		<span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-accent"></span></span>
		<?php echo esc_html( dns_v4_opt( 'hero_eyebrow' ) ); ?>
	</p>
<?php endif; ?>
<h1 class="hero-in mt-5 font-display leading-[1.02] tracking-tight text-balance <?php echo 'xxl' === $dns_v4_size ? 'text-5xl sm:text-6xl lg:text-7xl xl:text-[5.5rem]' : 'text-[2.6rem] sm:text-5xl lg:text-6xl xl:text-7xl'; ?> <?php echo $dns_v4_dark ? 'text-white' : 'text-ink'; ?>" style="--d:80ms">
	<?php echo esc_html( dns_v4_opt( 'hero_title' ) ); ?>
</h1>
<?php if ( dns_v4_opt( 'hero_subtitle' ) ) : ?>
	<p class="hero-in mt-6 max-w-xl text-lg leading-relaxed sm:text-xl <?php echo 'center' === $dns_v4_align ? 'mx-auto' : ''; ?> <?php echo $dns_v4_dark ? 'text-white/80' : 'text-ink/70'; ?>" style="--d:160ms"><?php echo esc_html( dns_v4_opt( 'hero_subtitle' ) ); ?></p>
<?php endif; ?>
<?php if ( empty( $args['no_buttons'] ) ) : ?>
	<div class="hero-in mt-9 flex flex-col gap-3 sm:flex-row <?php echo 'center' === $dns_v4_align ? 'sm:justify-center' : ''; ?>" style="--d:240ms">
		<?php
		// The finder is the hero's one action; the quote button already sits in
		// the header and the floating corner button, so here it is optional.
		?>
		<?php if ( dns_v4_opt( 'hero_cta2_text' ) ) : ?>
			<a href="<?php echo esc_url( $dns_v4_cta2 ); ?>" class="btn btn-accent btn-lg"><?php echo esc_html( dns_v4_opt( 'hero_cta2_text' ) ); ?><?php dns_v4_the_icon( 'arrow', 'h-5 w-5' ); ?></a>
		<?php endif; ?>
		<?php if ( dns_v4_opt( 'hero_cta_text' ) ) : ?>
			<?php echo dns_v4_quote_button( dns_v4_opt( 'hero_cta_text' ), 'btn btn-lg ' . ( $dns_v4_dark ? 'btn-ghost-light' : 'btn-outline' ), array( 'source' => 'hero' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
	</div>
<?php endif; ?>
<?php if ( empty( $args['no_proof'] ) ) : ?>
	<ul class="hero-in mt-10 flex flex-wrap gap-x-7 gap-y-3 text-sm <?php echo 'center' === $dns_v4_align ? 'justify-center' : ''; ?> <?php echo $dns_v4_dark ? 'text-white/75' : 'text-ink/65'; ?>" style="--d:320ms">
		<?php foreach ( array_slice( (array) dns_v4_opt( 'trust_items' ), 0, 3 ) as $dns_v4_t ) : ?>
			<li class="flex items-center gap-2"><?php dns_v4_the_icon( 'check', 'h-4 w-4 text-accent', 2.5 ); ?><?php echo esc_html( $dns_v4_t['text'] ); ?></li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>
