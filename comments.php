<?php
/**
 * Comments.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="font-display text-2xl text-ink">
			<?php echo esc_html( sprintf( /* translators: %d count */ _n( '%d comment', '%d comments', get_comments_number(), 'dns-theme-v4' ), get_comments_number() ) ); ?>
		</h2>
		<ol class="mt-6 space-y-6">
			<?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 44, 'short_ping' => true ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php
	comment_form(
		array(
			'class_submit'       => 'btn btn-primary',
			'title_reply_before' => '<h3 id="reply-title" class="mt-10 font-display text-2xl text-ink">',
			'title_reply_after'  => '</h3>',
		)
	);
	?>
</div>
