<?php
/**
 * Home: hot tub finder quiz (lead magnet). Also used by the Hot Tub Finder
 * page template.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

$lumina_steps = array(
	array(
		'key'      => 'use',
		'question' => __( 'How will you use it most?', 'lumina' ),
		'options'  => array(
			array( 'label' => __( 'Unwind & sleep better', 'lumina' ), 'icon' => 'leaf', 'collection' => 'highlife-collection' ),
			array( 'label' => __( 'Soothe sore muscles', 'lumina' ), 'icon' => 'flame', 'collection' => 'highlife-collection' ),
			array( 'label' => __( 'Family time & entertaining', 'lumina' ), 'icon' => 'users', 'collection' => 'limelight-collection' ),
			array( 'label' => __( 'Simple plug-and-play soak', 'lumina' ), 'icon' => 'sparkle', 'collection' => 'freeflow-collection' ),
		),
	),
	array(
		'key'      => 'seats',
		'question' => __( 'How many people will usually soak?', 'lumina' ),
		'options'  => array(
			array( 'label' => __( '2–3 people', 'lumina' ), 'icon' => 'user' ),
			array( 'label' => __( '4–5 people', 'lumina' ), 'icon' => 'users' ),
			array( 'label' => __( '6–7+ people', 'lumina' ), 'icon' => 'users' ),
		),
	),
	array(
		'key'      => 'level',
		'question' => __( 'What matters most to you?', 'lumina' ),
		'options'  => array(
			array( 'label' => __( 'Best value — essential comfort', 'lumina' ), 'icon' => 'dollar', 'tier' => 'value' ),
			array( 'label' => __( 'Great features for the price', 'lumina' ), 'icon' => 'check', 'tier' => 'advanced' ),
			array( 'label' => __( 'Premium jets & efficiency', 'lumina' ), 'icon' => 'star', 'tier' => 'premium' ),
			array( 'label' => __( 'Only the very best', 'lumina' ), 'icon' => 'sparkle', 'tier' => 'luxury' ),
		),
	),
	array(
		'key'      => 'timeline',
		'question' => __( 'When would you like to be soaking?', 'lumina' ),
		'options'  => array(
			array( 'label' => __( 'As soon as possible', 'lumina' ), 'icon' => 'flame' ),
			array( 'label' => __( 'In the next 1–3 months', 'lumina' ), 'icon' => 'calendar' ),
			array( 'label' => __( 'Later this year', 'lumina' ), 'icon' => 'calendar' ),
			array( 'label' => __( 'Just researching', 'lumina' ), 'icon' => 'search' ),
		),
	),
);
$lumina_total = count( $lumina_steps ) + 1;
?>
<section class="section relative isolate overflow-hidden bg-ink text-white" id="finder">
	<div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_bottom_left,rgb(var(--c-primary)/.55),transparent_55%),radial-gradient(ellipse_at_top_right,rgb(var(--c-accent)/.18),transparent_50%)]"></div>
	<div class="container-x grid gap-12 lg:grid-cols-[.8fr_1.2fr] lg:gap-16">
		<div class="lg:pt-6">
			<?php lumina_section_heading( __( 'Hot tub finder', 'lumina' ), lumina_opt( 'quiz_title' ), lumina_opt( 'quiz_text' ), 'left', true ); ?>
			<ul class="reveal mt-8 space-y-3 text-white/75">
				<?php foreach ( array( __( 'Personal model matches', 'lumina' ), __( 'Today’s pricing & promotions', 'lumina' ), __( 'No obligation — ever', 'lumina' ) ) as $lumina_b ) : ?>
					<li class="flex items-center gap-3"><?php lumina_the_icon( 'check', 'h-5 w-5 text-accent', 2.5 ); ?><?php echo esc_html( $lumina_b ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="reveal quiz rounded-card bg-white p-6 text-ink shadow-2xl sm:p-9" data-quiz style="--d:120ms">
			<div class="flex items-center justify-between text-sm text-ink/55">
				<span data-quiz-counter><?php echo esc_html( sprintf( /* translators: 1: step, 2: total */ __( 'Step %1$d of %2$d', 'lumina' ), 1, $lumina_total ) ); ?></span>
				<button type="button" class="font-semibold text-primary disabled:invisible" data-quiz-back disabled>← <?php esc_html_e( 'Back', 'lumina' ); ?></button>
			</div>
			<div class="mt-3 h-1.5 overflow-hidden rounded-full bg-ink/10"><div class="h-full rounded-full bg-accent transition-all duration-500" style="width:<?php echo esc_attr( 100 / $lumina_total ); ?>%" data-quiz-bar></div></div>

			<?php foreach ( $lumina_steps as $lumina_i => $lumina_s ) : ?>
				<fieldset class="quiz-step mt-8" data-quiz-step="<?php echo esc_attr( $lumina_i ); ?>" <?php echo $lumina_i ? 'hidden' : ''; ?>>
					<legend class="font-display text-2xl leading-tight sm:text-3xl"><?php echo esc_html( $lumina_s['question'] ); ?></legend>
					<div class="mt-6 grid gap-3 sm:grid-cols-2">
						<?php foreach ( $lumina_s['options'] as $lumina_o ) : ?>
							<button type="button" class="quiz-option" data-quiz-answer data-key="<?php echo esc_attr( $lumina_s['key'] ); ?>" data-value="<?php echo esc_attr( $lumina_o['label'] ); ?>" <?php echo ! empty( $lumina_o['collection'] ) ? 'data-collection="' . esc_attr( $lumina_o['collection'] ) . '"' : ''; ?> <?php echo ! empty( $lumina_o['tier'] ) ? 'data-tier="' . esc_attr( $lumina_o['tier'] ) . '"' : ''; ?>>
								<span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-primary/10 text-primary"><?php lumina_the_icon( $lumina_o['icon'], 'h-5 w-5' ); ?></span>
								<span class="text-left font-semibold"><?php echo esc_html( $lumina_o['label'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				</fieldset>
			<?php endforeach; ?>

			<div class="quiz-step mt-8" data-quiz-step="<?php echo esc_attr( count( $lumina_steps ) ); ?>" hidden>
				<p class="font-display text-2xl leading-tight sm:text-3xl"><?php esc_html_e( 'Your matches are ready!', 'lumina' ); ?></p>
				<p class="mt-2 text-ink/60"><?php esc_html_e( 'Where should we send your personalized picks and pricing?', 'lumina' ); ?></p>
				<div class="mt-6" data-quiz-form>
					<?php lumina_lead_form( array( 'source' => 'quiz', 'compact' => true, 'button' => __( 'Show my matches', 'lumina' ), 'interest' => lumina_interest( 'Hot Tubs' ) ) ); ?>
				</div>
				<button type="button" class="mt-4 text-sm text-ink/45 underline-offset-4 hover:underline" data-quiz-skip><?php esc_html_e( 'Just show me the results', 'lumina' ); ?></button>
			</div>

			<div class="mt-8" data-quiz-results hidden>
				<p class="eyebrow text-primary"><?php esc_html_e( 'Recommended for you', 'lumina' ); ?></p>
				<p class="mt-2 font-display text-2xl sm:text-3xl"><?php esc_html_e( 'Models that fit your life', 'lumina' ); ?></p>
				<div class="mt-6 grid gap-4 sm:grid-cols-3" data-quiz-list></div>
				<div class="mt-6 flex flex-col gap-3 sm:flex-row">
					<?php echo lumina_quote_button( __( 'Book a wet test', 'lumina' ), 'btn btn-accent flex-1', array( 'source' => 'quiz-results', 'interest' => lumina_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<button type="button" class="btn btn-outline" data-quiz-restart><?php esc_html_e( 'Start over', 'lumina' ); ?></button>
				</div>
			</div>
		</div>
	</div>
</section>
