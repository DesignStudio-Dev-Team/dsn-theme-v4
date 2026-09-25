<?php
/**
 * Posts loop in the chosen blog layout (magazine / grid / list), plus
 * pagination and an in-feed lead card.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;
$lumina_layout = lumina_opt( 'blog_layout' );
$lumina_paged  = max( 1, get_query_var( 'paged' ) );
$lumina_i      = 0;

if ( ! have_posts() ) {
	get_template_part( 'template-parts/content/none' );
	return;
}
?>
<div class="<?php echo 'list' === $lumina_layout ? 'mx-auto grid max-w-4xl gap-10' : 'grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3'; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		$lumina_feature = ( 'magazine' === $lumina_layout && 0 === $lumina_i && 1 === $lumina_paged );
		?>
		<div class="reveal <?php echo $lumina_feature ? 'sm:col-span-2 lg:col-span-3' : ''; ?>" style="--d:<?php echo (int) ( $lumina_i % 3 ) * 60; ?>ms">
			<?php if ( $lumina_feature ) : ?>
				<div class="grid items-center gap-8 lg:grid-cols-[1.4fr_1fr]">
					<?php get_template_part( 'template-parts/content/card', null, array( 'layout' => 'feature', 'excerpt' => true ) ); ?>
				</div>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/card', null, array( 'layout' => 'list' === $lumina_layout ? 'list' : 'grid' ) ); ?>
			<?php endif; ?>
		</div>
		<?php
		// In-feed lead card after the 4th post.
		if ( 4 === $lumina_i && 'list' !== $lumina_layout ) :
			?>
			<div class="reveal flex flex-col justify-between rounded-card bg-ink p-7 text-white">
				<div>
					<p class="eyebrow text-accent"><?php esc_html_e( 'Shopping for a hot tub?', 'lumina' ); ?></p>
					<p class="mt-3 font-display text-2xl leading-tight"><?php esc_html_e( 'Get honest advice and today’s pricing from a local expert.', 'lumina' ); ?></p>
				</div>
				<div class="mt-6 grid gap-2">
					<?php echo lumina_quote_button( lumina_opt( 'quote_label' ), 'btn btn-accent w-full', array( 'source' => 'blog-feed' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<a href="<?php echo esc_url( home_url( '/#finder' ) ); ?>" class="btn btn-ghost-light w-full"><?php esc_html_e( 'Take the 60-second quiz', 'lumina' ); ?></a>
				</div>
			</div>
			<?php
		endif;
		++$lumina_i;
	endwhile;
	?>
</div>
<?php
the_posts_pagination(
	array(
		'mid_size'  => 1,
		'prev_text' => lumina_icon( 'arrow-l', 'h-4 w-4' ) . '<span class="sr-only">' . __( 'Previous', 'lumina' ) . '</span>',
		'next_text' => '<span class="sr-only">' . __( 'Next', 'lumina' ) . '</span>' . lumina_icon( 'arrow', 'h-4 w-4' ),
		'class'     => 'pager mt-16',
	)
);
