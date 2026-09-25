<?php
/**
 * Shared hero pieces: eyebrow, headline, subtitle, buttons, proof row.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_dark  = ! empty( $args['dark'] );
$lumina_align = isset( $args['align'] ) ? $args['align'] : 'left';
$lumina_size  = isset( $args['size'] ) ? $args['size'] : 'xl';
$lumina_cta2  = lumina_opt( 'hero_cta2_link' );
?>
<?php if ( lumina_opt( 'hero_eyebrow' ) ) : ?>
	<p class="hero-eyebrow hero-in inline-flex items-center gap-2 rounded-full px-3.5 py-1.5 text-xs font-semibold uppercase tracking-[.16em] <?php echo $lumina_dark ? 'bg-white/10 text-white ring-1 ring-white/20 backdrop-blur' : 'bg-primary/10 text-primary'; ?>">
		<span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent opacity-75"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-accent"></span></span>
		<?php echo esc_html( lumina_opt( 'hero_eyebrow' ) ); ?>
	</p>
<?php endif; ?>
<h1 class="hero-in mt-5 font-display leading-[1.02] tracking-tight text-balance <?php echo 'xxl' === $lumina_size ? 'text-5xl sm:text-6xl lg:text-7xl xl:text-[5.5rem]' : 'text-[2.6rem] sm:text-5xl lg:text-6xl xl:text-7xl'; ?> <?php echo $lumina_dark ? 'text-white' : 'text-ink'; ?>" style="--d:80ms">
	<?php echo esc_html( lumina_opt( 'hero_title' ) ); ?>
</h1>
<?php if ( lumina_opt( 'hero_subtitle' ) ) : ?>
	<p class="hero-in mt-6 max-w-xl text-lg leading-relaxed sm:text-xl <?php echo 'center' === $lumina_align ? 'mx-auto' : ''; ?> <?php echo $lumina_dark ? 'text-white/80' : 'text-ink/70'; ?>" style="--d:160ms"><?php echo esc_html( lumina_opt( 'hero_subtitle' ) ); ?></p>
<?php endif; ?>
<?php if ( empty( $args['no_buttons'] ) ) : ?>
	<div class="hero-in mt-9 flex flex-col gap-3 sm:flex-row <?php echo 'center' === $lumina_align ? 'sm:justify-center' : ''; ?>" style="--d:240ms">
		<?php echo lumina_quote_button( lumina_opt( 'hero_cta_text' ), 'btn btn-accent btn-lg', array( 'source' => 'hero' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php if ( lumina_opt( 'hero_cta2_text' ) ) : ?>
			<a href="<?php echo esc_url( $lumina_cta2 ); ?>" class="btn btn-lg <?php echo $lumina_dark ? 'btn-ghost-light' : 'btn-outline'; ?>"><?php echo esc_html( lumina_opt( 'hero_cta2_text' ) ); ?><?php lumina_the_icon( 'arrow', 'h-5 w-5' ); ?></a>
		<?php endif; ?>
	</div>
<?php endif; ?>
<?php if ( empty( $args['no_proof'] ) ) : ?>
	<ul class="hero-in mt-10 flex flex-wrap gap-x-7 gap-y-3 text-sm <?php echo 'center' === $lumina_align ? 'justify-center' : ''; ?> <?php echo $lumina_dark ? 'text-white/75' : 'text-ink/65'; ?>" style="--d:320ms">
		<?php foreach ( array_slice( (array) lumina_opt( 'trust_items' ), 0, 3 ) as $lumina_t ) : ?>
			<li class="flex items-center gap-2"><?php lumina_the_icon( 'check', 'h-4 w-4 text-accent', 2.5 ); ?><?php echo esc_html( $lumina_t['text'] ); ?></li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>
