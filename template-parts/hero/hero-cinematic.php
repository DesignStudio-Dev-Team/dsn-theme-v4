<?php
/**
 * Hero: Cinematic — full-screen video/image (at most 800px tall) with the
 * headline, subtitle and one button in a frosted panel near the bottom. The
 * quote button lives in the header and the floating corner button, so the
 * hero's one action is the finder.
 *
 * "Find My Perfect Hot Tub, Fast" swaps the panel's copy for the finder quiz
 * in place (assets/js/app.js, "Cinematic hero finder"); without JavaScript
 * the link jumps to the #finder section. When a hero form is chosen on the
 * homepage (Hero → Hero form), that Gravity Form opens in the panel instead of
 * the quiz. Styles: .hero-cine* and
 * .quiz--glass in assets/src/app.css.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_finder = dns_v4_opt( 'hero_cta2_text' ) ? dns_v4_opt( 'hero_cta2_text' ) : __( 'Find My Perfect Hot Tub, Fast', 'dns-theme-v4' );
$dns_v4_link   = dns_v4_opt( 'hero_cta2_link' ) ? dns_v4_opt( 'hero_cta2_link' ) : '#finder';
// The finder opens in the panel only when the button points at the finder.
$dns_v4_inline = false !== strpos( $dns_v4_link, '#finder' );
// A form chosen for the hero opens in the panel in place of the quiz.
$dns_v4_hero_form = '' !== dns_v4_form_for( 'hero' );
?>
<section class="hero hero--cinematic hero-cine<?php echo dns_v4_header_is_overlay() ? ' hero-cine--overlay' : ''; ?> relative isolate bg-ink" aria-label="<?php esc_attr_e( 'Welcome', 'dns-theme-v4' ); ?>">
	<?php dns_v4_hero_media( 'absolute inset-0 -z-20 h-full w-full object-cover' ); ?>
	<div class="hero-cine__shade" aria-hidden="true"></div>

	<div class="hero-cine__panel hero-in" style="--d:120ms">
		<div class="hero-cine__intro" data-hero-intro>
			<div class="min-w-0">
				<h1 class="hero-cine__title"><?php echo esc_html( dns_v4_opt( 'hero_title' ) ); ?></h1>
				<?php if ( dns_v4_opt( 'hero_subtitle' ) ) : ?>
					<p class="hero-cine__sub"><?php echo esc_html( dns_v4_opt( 'hero_subtitle' ) ); ?></p>
				<?php endif; ?>
			</div>
			<a href="<?php echo esc_url( $dns_v4_link ); ?>" class="btn btn-accent btn-lg hero-cine__cta" data-track="hero-find"<?php echo $dns_v4_inline ? ' data-hero-finder' : ''; ?>><?php echo esc_html( $dns_v4_finder ); ?><?php dns_v4_the_icon( 'arrow', 'h-5 w-5' ); ?></a>
		</div>
		<?php if ( $dns_v4_inline ) : ?>
			<div class="hero-cine__finder" data-hero-quiz hidden>
				<button type="button" class="hero-cine__close" data-hero-close aria-label="<?php esc_attr_e( 'Close the hot tub finder', 'dns-theme-v4' ); ?>"><?php dns_v4_the_icon( 'close', 'h-5 w-5' ); ?></button>
				<?php if ( $dns_v4_hero_form ) : ?>
					<div class="hero-cine__form">
						<p class="hero-cine__form-title"><?php echo esc_html( dns_v4_opt( 'hero_form_title' ) ); ?></p>
						<p class="hero-cine__form-text"><?php echo esc_html( dns_v4_opt( 'hero_form_text' ) ); ?></p>
						<?php dns_v4_form( array( 'place' => 'hero' ) ); ?>
					</div>
				<?php else : ?>
					<?php get_template_part( 'template-parts/home/quiz', null, array( 'inline' => true ) ); ?>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
