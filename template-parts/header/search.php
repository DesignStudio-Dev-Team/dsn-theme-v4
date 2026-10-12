<?php
/**
 * Search overlay with live product suggestions.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_popular = array();
foreach ( array( 'hot-spring-spas', 'spaguard', 'frog-water-care', 'hot-spring-spas-accessories' ) as $dns_v4_slug ) {
	$dns_v4_t = function_exists( 'dns_v4_cat' ) ? dns_v4_cat( $dns_v4_slug ) : null;
	if ( $dns_v4_t ) {
		$dns_v4_popular[] = $dns_v4_t;
	}
}
?>
<div class="search-overlay" data-search hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search', 'dns-theme-v4' ); ?>">
	<div class="absolute inset-0 bg-ink/60 backdrop-blur-sm" data-search-close></div>
	<div class="relative mx-auto mt-0 w-full max-w-3xl bg-white p-5 shadow-2xl sm:mt-20 sm:rounded-card sm:p-8">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative">
			<label for="site-search" class="sr-only"><?php esc_html_e( 'Search', 'dns-theme-v4' ); ?></label>
			<?php dns_v4_the_icon( 'search', 'pointer-events-none absolute left-0 top-1/2 h-6 w-6 -translate-y-1/2 text-ink/40' ); ?>
			<input id="site-search" type="search" name="s" autocomplete="off" class="w-full border-0 border-b-2 border-ink/10 bg-transparent py-4 pl-10 pr-12 font-display text-2xl text-ink placeholder:text-ink/35 focus:border-primary focus:outline-none focus:ring-0" placeholder="<?php esc_attr_e( 'What are you looking for?', 'dns-theme-v4' ); ?>" data-search-input>
			<button type="button" class="icon-btn absolute right-0 top-1/2 -translate-y-1/2" data-search-close aria-label="<?php esc_attr_e( 'Close search', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-6 w-6' ); ?></button>
		</form>
		<div class="mt-6" data-search-results aria-live="polite"></div>
		<?php if ( $dns_v4_popular ) : ?>
			<div class="mt-6" data-search-popular>
				<p class="eyebrow text-ink/50"><?php esc_html_e( 'Popular', 'dns-theme-v4' ); ?></p>
				<div class="mt-3 flex flex-wrap gap-2">
					<?php foreach ( $dns_v4_popular as $dns_v4_t ) : ?>
						<a href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>" class="chip"><?php echo esc_html( html_entity_decode( $dns_v4_t->name ) ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</div>
