<?php
/**
 * Search overlay with live product suggestions.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_popular = array();
foreach ( array( 'hot-spring-spas', 'spaguard', 'frog-water-care', 'hot-spring-spas-accessories' ) as $lumina_slug ) {
	$lumina_t = function_exists( 'lumina_cat' ) ? lumina_cat( $lumina_slug ) : null;
	if ( $lumina_t ) {
		$lumina_popular[] = $lumina_t;
	}
}
?>
<div class="search-overlay" data-search hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search', 'lumina' ); ?>">
	<div class="absolute inset-0 bg-ink/60 backdrop-blur-sm" data-search-close></div>
	<div class="relative mx-auto mt-0 w-full max-w-3xl bg-white p-5 shadow-2xl sm:mt-20 sm:rounded-card sm:p-8">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative">
			<label for="site-search" class="sr-only"><?php esc_html_e( 'Search', 'lumina' ); ?></label>
			<?php lumina_the_icon( 'search', 'pointer-events-none absolute left-0 top-1/2 h-6 w-6 -translate-y-1/2 text-ink/40' ); ?>
			<input id="site-search" type="search" name="s" autocomplete="off" class="w-full border-0 border-b-2 border-ink/10 bg-transparent py-4 pl-10 pr-12 font-display text-2xl text-ink placeholder:text-ink/35 focus:border-primary focus:outline-none focus:ring-0" placeholder="<?php esc_attr_e( 'What are you looking for?', 'lumina' ); ?>" data-search-input>
			<button type="button" class="icon-btn absolute right-0 top-1/2 -translate-y-1/2" data-search-close aria-label="<?php esc_attr_e( 'Close search', 'lumina' ); ?>"><?php lumina_the_icon( 'close', 'h-6 w-6' ); ?></button>
		</form>
		<div class="mt-6" data-search-results aria-live="polite"></div>
		<?php if ( $lumina_popular ) : ?>
			<div class="mt-6" data-search-popular>
				<p class="eyebrow text-ink/50"><?php esc_html_e( 'Popular', 'lumina' ); ?></p>
				<div class="mt-3 flex flex-wrap gap-2">
					<?php foreach ( $lumina_popular as $lumina_t ) : ?>
						<a href="<?php echo esc_url( get_term_link( $lumina_t ) ); ?>" class="chip"><?php echo esc_html( html_entity_decode( $lumina_t->name ) ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
