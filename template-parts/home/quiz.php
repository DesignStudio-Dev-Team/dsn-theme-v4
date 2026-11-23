<?php
/**
 * Home: hot tub finder quiz (lead magnet). Also used by the Hot Tub Finder
 * page template.
 *
 * Pass array( 'inline' => true ) to print only the quiz card (no section,
 * heading or reveal): the Cinematic hero opens it inside its glass panel.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_inline = ! empty( $args['inline'] );
$dns_v4_steps = array(
	array(
		'key'      => 'use',
		'question' => __( 'How will you use it most?', 'dns-theme-v4' ),
		'options'  => array(
			array( 'label' => __( 'Unwind & sleep better', 'dns-theme-v4' ), 'icon' => 'leaf', 'collection' => 'highlife-collection' ),
			array( 'label' => __( 'Soothe sore muscles', 'dns-theme-v4' ), 'icon' => 'flame', 'collection' => 'highlife-collection' ),
			array( 'label' => __( 'Family time & entertaining', 'dns-theme-v4' ), 'icon' => 'users', 'collection' => 'limelight-collection' ),
			array( 'label' => __( 'Simple plug-and-play soak', 'dns-theme-v4' ), 'icon' => 'sparkle', 'collection' => 'freeflow-collection' ),
		),
	),
	array(
		'key'      => 'seats',
		'question' => __( 'How many people will usually soak?', 'dns-theme-v4' ),
		'options'  => array(
			array( 'label' => __( '1–3 people', 'dns-theme-v4' ), 'icon' => 'user' ),
			array( 'label' => __( '4–5 people', 'dns-theme-v4' ), 'icon' => 'users' ),
			array( 'label' => __( '6–7+ people', 'dns-theme-v4' ), 'icon' => 'users' ),
		),
	),
	array(
		'key'      => 'level',
		'question' => __( 'What matters most to you?', 'dns-theme-v4' ),
		'options'  => array(
			array( 'label' => __( 'Best value — essential comfort', 'dns-theme-v4' ), 'icon' => 'dollar', 'tier' => 'value' ),
			array( 'label' => __( 'Great features for the price', 'dns-theme-v4' ), 'icon' => 'check', 'tier' => 'advanced' ),
			array( 'label' => __( 'Premium jets & efficiency', 'dns-theme-v4' ), 'icon' => 'star', 'tier' => 'premium' ),
			array( 'label' => __( 'Only the very best', 'dns-theme-v4' ), 'icon' => 'sparkle', 'tier' => 'luxury' ),
		),
	),
	array(
		'key'      => 'timeline',
		'question' => __( 'When would you like to be soaking?', 'dns-theme-v4' ),
		'options'  => array(
			array( 'label' => __( 'As soon as possible', 'dns-theme-v4' ), 'icon' => 'flame' ),
			array( 'label' => __( 'In the next 1–3 months', 'dns-theme-v4' ), 'icon' => 'calendar' ),
			array( 'label' => __( 'Later this year', 'dns-theme-v4' ), 'icon' => 'calendar' ),
			array( 'label' => __( 'Just researching', 'dns-theme-v4' ), 'icon' => 'search' ),
		),
	),
);
$dns_v4_total = count( $dns_v4_steps );
// Optional lead form shown after the last question, before the matches (the section only: a form can be drawn once per page).
$dns_v4_gate = $dns_v4_inline ? '' : dns_v4_form_once( dns_v4_form_for( 'quiz' ) );
?>
<?php if ( ! $dns_v4_inline ) : ?>
<section class="section relative isolate overflow-hidden bg-ink text-white" id="finder">
	<div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_bottom_left,rgb(var(--c-primary)/.55),transparent_55%),radial-gradient(ellipse_at_top_right,rgb(var(--c-accent)/.18),transparent_50%)]"></div>
	<div class="container-x grid gap-12 lg:grid-cols-[.8fr_1.2fr] lg:gap-16">
		<div class="lg:pt-6">
			<?php dns_v4_section_heading( __( 'Hot tub finder', 'dns-theme-v4' ), dns_v4_opt( 'quiz_title' ), dns_v4_opt( 'quiz_text' ), 'left', true ); ?>
			<ul class="reveal mt-8 space-y-3 text-white/75">
				<?php foreach ( array( __( 'Personal model matches', 'dns-theme-v4' ), __( 'Today’s pricing & promotions', 'dns-theme-v4' ), __( 'No obligation — ever', 'dns-theme-v4' ) ) as $dns_v4_b ) : ?>
					<li class="flex items-center gap-3"><?php dns_v4_the_icon( 'check', 'h-5 w-5 text-accent', 2.5 ); ?><?php echo esc_html( $dns_v4_b ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

<?php endif; ?>
		<div class="<?php echo $dns_v4_inline ? 'quiz quiz--glass' : 'reveal quiz rounded-card bg-white p-6 text-ink shadow-2xl sm:p-9'; ?>" data-quiz<?php echo $dns_v4_inline ? '' : ' style="--d:120ms"'; ?>>
			<div class="flex items-center justify-between text-sm text-ink/55">
				<span data-quiz-counter aria-live="polite"><?php echo esc_html( sprintf( /* translators: 1: step, 2: total */ __( 'Step %1$d of %2$d', 'dns-theme-v4' ), 1, $dns_v4_total ) ); ?></span>
				<button type="button" class="font-semibold text-primary disabled:invisible" data-quiz-back disabled>← <?php esc_html_e( 'Back', 'dns-theme-v4' ); ?></button>
			</div>
			<div class="mt-3 h-1.5 overflow-hidden rounded-full bg-ink/10"><div class="h-full rounded-full bg-accent transition-all duration-500" style="width:<?php echo esc_attr( 100 / $dns_v4_total ); ?>%" data-quiz-bar></div></div>

			<?php foreach ( $dns_v4_steps as $dns_v4_i => $dns_v4_s ) : ?>
				<fieldset class="quiz-step mt-8" data-quiz-step="<?php echo esc_attr( $dns_v4_i ); ?>" <?php echo $dns_v4_i ? 'hidden' : ''; ?>>
					<legend class="font-display text-2xl leading-tight sm:text-3xl"><?php echo esc_html( $dns_v4_s['question'] ); ?></legend>
					<div class="mt-6 grid gap-3 sm:grid-cols-2">
						<?php foreach ( $dns_v4_s['options'] as $dns_v4_o ) : ?>
							<button type="button" class="quiz-option" data-quiz-answer data-key="<?php echo esc_attr( $dns_v4_s['key'] ); ?>" data-value="<?php echo esc_attr( $dns_v4_o['label'] ); ?>" <?php echo ! empty( $dns_v4_o['collection'] ) ? 'data-collection="' . esc_attr( $dns_v4_o['collection'] ) . '"' : ''; ?> <?php echo ! empty( $dns_v4_o['tier'] ) ? 'data-tier="' . esc_attr( $dns_v4_o['tier'] ) . '"' : ''; ?>>
								<span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( $dns_v4_o['icon'], 'h-5 w-5' ); ?></span>
								<span class="text-left font-semibold"><?php echo esc_html( $dns_v4_o['label'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				</fieldset>
			<?php endforeach; ?>

			<?php if ( '' !== $dns_v4_gate ) : ?>
				<div class="mt-8" data-quiz-gate hidden>
					<p class="eyebrow text-primary"><?php esc_html_e( 'Your matches are ready', 'dns-theme-v4' ); ?></p>
					<p class="mt-2 font-display text-2xl leading-tight sm:text-3xl"><?php esc_html_e( 'Where should we send them?', 'dns-theme-v4' ); ?></p>
					<p class="mt-2 text-ink/70"><?php esc_html_e( 'Tell us how to reach you and we’ll show the models that fit, along with today’s pricing.', 'dns-theme-v4' ); ?></p>
					<div class="dns-v4-gf dns-v4-form mt-5" data-form-place="quiz"><?php echo $dns_v4_gate; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcode's own output. ?></div>
				</div>
			<?php endif; ?>

			<div class="mt-8" data-quiz-results hidden>
				<p class="eyebrow text-primary"><?php esc_html_e( 'Recommended for you', 'dns-theme-v4' ); ?></p>
				<p class="mt-2 font-display text-2xl sm:text-3xl"><?php esc_html_e( 'Models that fit your life', 'dns-theme-v4' ); ?></p>
				<div class="mt-6 grid gap-4 sm:grid-cols-3" data-quiz-list></div>
				<div class="mt-6 flex flex-col gap-3 sm:flex-row">
					<?php echo dns_v4_quote_button( '', 'btn btn-accent flex-1', array( 'source' => 'quiz-results', 'interest' => 'Hot Tubs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<button type="button" class="btn btn-outline" data-quiz-restart><?php esc_html_e( 'Start over', 'dns-theme-v4' ); ?></button>
				</div>
			</div>
		</div>
<?php if ( ! $dns_v4_inline ) : ?>
	</div>
</section>
<?php endif; ?>
