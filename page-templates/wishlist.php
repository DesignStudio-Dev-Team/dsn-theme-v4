<?php
/**
 * Template Name: Saved Items (Wishlist)
 *
 * Saved products live in the visitor's browser (hearts on product cards) and
 * are rendered here from the Store API.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/content/page-hero', null, array( 'eyebrow' => __( 'Your shortlist', 'lumina' ), 'text' => __( 'Models and products you’ve saved. Share the list with us for a bundled quote.', 'lumina' ) ) );
?>
<section class="section pt-12">
	<div class="container-x">
		<ul class="grid grid-cols-2 gap-4 sm:gap-5 lg:grid-cols-4" data-saved-list></ul>
		<div class="hidden py-10 text-center" data-saved-empty>
			<div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-primary/10 text-primary"><?php lumina_the_icon( 'heart', 'h-7 w-7' ); ?></div>
			<p class="mt-5 font-display text-3xl text-ink"><?php esc_html_e( 'Nothing saved yet', 'lumina' ); ?></p>
			<p class="mt-2 text-ink/60"><?php esc_html_e( 'Tap the heart on any product to add it here.', 'lumina' ); ?></p>
			<?php $lumina_hs = lumina_cat( 'hot-spring-spas' ); ?>
			<?php if ( $lumina_hs ) : ?>
				<a href="<?php echo esc_url( get_term_link( $lumina_hs ) ); ?>" class="btn btn-primary mt-6"><?php esc_html_e( 'Browse hot tubs', 'lumina' ); ?></a>
			<?php endif; ?>
		</div>
		<div class="mt-12 hidden rounded-card bg-ink p-8 text-center text-white" data-saved-cta>
			<p class="font-display text-2xl"><?php esc_html_e( 'Want pricing on your shortlist?', 'lumina' ); ?></p>
			<?php echo lumina_quote_button( __( 'Quote my saved items', 'lumina' ), 'btn btn-accent mt-5', array( 'source' => 'wishlist' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>
<?php
get_footer();
