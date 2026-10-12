<?php
/**
 * Hero: Cinematic — full-bleed video/image, centered statement, quick links.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_links = array();
foreach ( array( 'highlife-collection', 'limelight-collection', 'hot-spot-collection', 'freeflow-collection' ) as $dns_v4_slug ) {
	$dns_v4_t = dns_v4_cat( $dns_v4_slug );
	if ( $dns_v4_t ) {
		$dns_v4_links[] = $dns_v4_t;
	}
}
?>
<section class="hero hero--cinematic relative isolate flex min-h-[88vh] flex-col overflow-hidden bg-ink lg:min-h-[94vh]">
	<?php dns_v4_hero_media( 'absolute inset-0 -z-20 h-full w-full scale-105 object-cover' ); ?>
	<div class="absolute inset-0 -z-10 bg-ink/45"></div>
	<div class="absolute inset-0 -z-10 bg-gradient-to-b from-ink/60 via-transparent to-ink/90"></div>

	<div class="container-x flex flex-1 flex-col items-center justify-center py-24 text-center <?php echo dns_v4_header_is_overlay() ? 'pt-40' : ''; ?>">
		<div class="max-w-4xl">
			<?php get_template_part( 'template-parts/hero/parts', null, array( 'dark' => true, 'align' => 'center', 'size' => 'xxl' ) ); ?>
		</div>
	</div>

	<?php if ( $dns_v4_links ) : ?>
		<div class="relative border-t border-white/15 bg-ink/40 backdrop-blur-md">
			<div class="container-x grid grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $dns_v4_links as $dns_v4_i => $dns_v4_t ) : ?>
					<a href="<?php echo esc_url( get_term_link( $dns_v4_t ) ); ?>" class="group flex items-center justify-between gap-3 border-white/10 px-2 py-5 text-white sm:px-5 <?php echo $dns_v4_i % 2 ? 'border-l' : ''; ?> <?php echo $dns_v4_i > 1 ? 'border-t lg:border-t-0' : ''; ?> <?php echo 2 === $dns_v4_i ? 'lg:border-l' : ''; ?>">
						<span>
							<span class="block text-[11px] uppercase tracking-[.2em] text-white/55"><?php echo esc_html( sprintf( /* translators: %d count */ _n( '%d model', '%d models', $dns_v4_t->count, 'dns-theme-v4' ), $dns_v4_t->count ) ); ?></span>
							<span class="mt-1 block font-display text-lg sm:text-xl"><?php echo esc_html( html_entity_decode( $dns_v4_t->name ) ); ?></span>
						</span>
						<span class="grid h-9 w-9 shrink-0 place-items-center rounded-full border border-white/25 transition group-hover:border-accent group-hover:bg-accent group-hover:text-on-accent"><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
