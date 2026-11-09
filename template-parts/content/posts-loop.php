<?php
/**
 * Posts loop for author, tag and date pages (archive.php → index.php):
 * magazine layout (newest post featured on page 1, then a grid), plus
 * pagination and an in-feed lead card.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
$dns_v4_paged  = max( 1, get_query_var( 'paged' ) );
$dns_v4_i      = 0;

if ( ! have_posts() ) {
	get_template_part( 'template-parts/content/none' );
	return;
}
?>
<div class="grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
	<?php
	while ( have_posts() ) :
		the_post();
		$dns_v4_feature = ( 0 === $dns_v4_i && 1 === $dns_v4_paged ); // Magazine: the newest post is featured on page 1.
		?>
		<div class="reveal <?php echo $dns_v4_feature ? 'sm:col-span-2 lg:col-span-3' : ''; ?>" style="--d:<?php echo (int) ( $dns_v4_i % 3 ) * 60; ?>ms">
			<?php if ( $dns_v4_feature ) : ?>
				<div class="grid items-center gap-8 lg:grid-cols-[1.4fr_1fr]">
					<?php get_template_part( 'template-parts/content/card', null, array( 'layout' => 'feature', 'excerpt' => true ) ); ?>
				</div>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/card', null, array( 'layout' => 'grid' ) ); ?>
			<?php endif; ?>
		</div>
		<?php
		// In-feed lead card after the 4th post.
		if ( 4 === $dns_v4_i ) :
			?>
			<div class="reveal flex flex-col justify-between rounded-card bg-ink p-7 text-white">
				<div>
					<p class="eyebrow text-accent"><?php esc_html_e( 'Shopping for a hot tub?', 'dns-theme-v4' ); ?></p>
					<p class="mt-3 font-display text-2xl leading-tight"><?php esc_html_e( 'Get honest advice and today’s pricing from a local expert.', 'dns-theme-v4' ); ?></p>
				</div>
				<div class="mt-6 grid gap-2">
					<?php echo dns_v4_quote_button( dns_v4_opt( 'quote_label' ), 'btn btn-accent w-full', array( 'source' => 'blog-feed' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<a href="<?php echo esc_url( home_url( '/#finder' ) ); ?>" class="btn btn-ghost-light w-full"><?php esc_html_e( 'Take the 60-second quiz', 'dns-theme-v4' ); ?></a>
				</div>
			</div>
			<?php
		endif;
		++$dns_v4_i;
	endwhile;
	?>
</div>
<?php
the_posts_pagination(
	array(
		'mid_size'  => 1,
		'prev_text' => dns_v4_icon( 'arrow-l', 'h-4 w-4' ) . '<span class="sr-only">' . __( 'Previous', 'dns-theme-v4' ) . '</span>',
		'next_text' => '<span class="sr-only">' . __( 'Next', 'dns-theme-v4' ) . '</span>' . dns_v4_icon( 'arrow', 'h-4 w-4' ),
		'class'     => 'pager mt-16',
	)
);
