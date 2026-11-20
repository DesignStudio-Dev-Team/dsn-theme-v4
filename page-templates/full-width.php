<?php
/**
 * Template Name: Custom HTML (code)
 *
 * A page built from code: the HTML (with its own <style> and <script>) in the
 * page's "Custom HTML (code)" box runs as written, full width. "Around the
 * code" puts it inside the site header and footer, or on a blank page with
 * nothing else (a whole HTML document is sent exactly as pasted). Only users
 * allowed to post scripts (administrators) can save code that runs scripts;
 * see inc/meta-boxes.php. With no code, the page text is shown full width
 * with no title band (what this template — then "Full Width" — always did).
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

the_post();
$dns_v4_code   = (string) get_post_meta( get_the_ID(), '_dns_v4_page_code', true );
$dns_v4_chrome = 'blank' === get_post_meta( get_the_ID(), '_dns_v4_page_chrome', true ) ? 'blank' : 'site';
rewind_posts();

if ( '' !== trim( $dns_v4_code ) && 'blank' === $dns_v4_chrome ) {
	// A blank page: a whole document as pasted, or the code in a bare page shell.
	if ( preg_match( '/^\s*(<!doctype|<html)/i', $dns_v4_code ) ) {
		echo $dns_v4_code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- saved only by users allowed unfiltered HTML (otherwise cleaned on save).
		return;
	}
	?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo esc_html( wp_get_document_title() ); ?></title>
</head>
<body>
<?php echo $dns_v4_code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- saved only by users allowed unfiltered HTML (otherwise cleaned on save). ?>
</body>
</html>
	<?php
	return;
}

get_header();
while ( have_posts() ) :
	the_post();
	if ( '' !== trim( $dns_v4_code ) ) {
		echo '<div class="dns-v4-code-page">' . $dns_v4_code . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- saved only by users allowed unfiltered HTML (otherwise cleaned on save).
	} else {
		echo '<div class="prose-dns-v4 prose-full">';
		the_content();
		echo '</div>';
	}
endwhile;
get_footer();
