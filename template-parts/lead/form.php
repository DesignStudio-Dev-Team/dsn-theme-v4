<?php
/**
 * Lumina quick lead form, submitted with fetch() to lumina/v1/lead. Without
 * JavaScript a <noscript> note points visitors to the phone number.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

$lumina_a    = wp_parse_args( $args, array( 'source' => 'site', 'product' => '', 'button' => lumina_opt( 'quote_label' ), 'theme' => 'light', 'compact' => false, 'interest' => '' ) );
$lumina_uid  = wp_unique_id( 'lf-' );
$lumina_dark = 'dark' === $lumina_a['theme'];
$lumina_ints = lumina_interests();
?>
<form class="lead-form <?php echo $lumina_dark ? 'lead-form--dark' : ''; ?>" data-lead-form novalidate>
	<input type="hidden" name="source" value="<?php echo esc_attr( $lumina_a['source'] ); ?>">
	<input type="hidden" name="product" value="<?php echo esc_attr( $lumina_a['product'] ); ?>" data-lead-product>
	<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

	<div class="lead-form__fields grid gap-3 sm:grid-cols-2">
		<div class="field sm:col-span-2">
			<label for="<?php echo esc_attr( $lumina_uid ); ?>-name"><?php esc_html_e( 'Full name', 'lumina' ); ?></label>
			<input class="input" id="<?php echo esc_attr( $lumina_uid ); ?>-name" name="name" type="text" autocomplete="name" required>
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $lumina_uid ); ?>-phone"><?php esc_html_e( 'Mobile phone', 'lumina' ); ?></label>
			<input class="input" id="<?php echo esc_attr( $lumina_uid ); ?>-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel">
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $lumina_uid ); ?>-email"><?php esc_html_e( 'Email', 'lumina' ); ?></label>
			<input class="input" id="<?php echo esc_attr( $lumina_uid ); ?>-email" name="email" type="email" autocomplete="email" inputmode="email">
		</div>
		<?php if ( ! $lumina_a['compact'] ) : ?>
			<div class="field">
				<label for="<?php echo esc_attr( $lumina_uid ); ?>-interest"><?php esc_html_e( 'I’m interested in', 'lumina' ); ?></label>
				<select class="input" id="<?php echo esc_attr( $lumina_uid ); ?>-interest" name="interest" data-lead-interest>
					<?php foreach ( $lumina_ints as $lumina_int ) : ?>
						<option <?php selected( $lumina_a['interest'], $lumina_int ); ?>><?php echo esc_html( $lumina_int ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="<?php echo esc_attr( $lumina_uid ); ?>-zip"><?php esc_html_e( 'ZIP code', 'lumina' ); ?></label>
				<input class="input" id="<?php echo esc_attr( $lumina_uid ); ?>-zip" name="zip" type="text" autocomplete="postal-code" inputmode="numeric" maxlength="10">
			</div>
			<fieldset class="field sm:col-span-2">
				<legend><?php esc_html_e( 'When are you hoping to soak?', 'lumina' ); ?></legend>
				<div class="mt-1.5 flex flex-wrap gap-2">
					<?php foreach ( array( __( 'ASAP', 'lumina' ), __( '1–3 months', 'lumina' ), __( '3–6 months', 'lumina' ), __( 'Just researching', 'lumina' ) ) as $lumina_i => $lumina_t ) : ?>
						<label class="choice"><input type="radio" name="timeline" value="<?php echo esc_attr( $lumina_t ); ?>" <?php checked( 0 === $lumina_i ); ?>><span><?php echo esc_html( $lumina_t ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<details class="sm:col-span-2 group">
				<summary class="cursor-pointer list-none text-sm font-semibold text-primary"><span class="group-open:hidden">+ <?php esc_html_e( 'Add a question or note', 'lumina' ); ?></span><span class="hidden group-open:inline">– <?php esc_html_e( 'Your note', 'lumina' ); ?></span></summary>
				<textarea class="input mt-2" name="message" rows="3" aria-label="<?php esc_attr_e( 'Message', 'lumina' ); ?>"></textarea>
			</details>
		<?php else : ?>
			<input type="hidden" name="interest" value="<?php echo esc_attr( $lumina_a['interest'] ? $lumina_a['interest'] : ( $lumina_ints ? $lumina_ints[0] : '' ) ); ?>" data-lead-interest>
		<?php endif; ?>
	</div>

	<button type="submit" class="btn btn-accent btn-lg mt-5 w-full"><span data-lead-label><?php echo esc_html( $lumina_a['button'] ); ?></span><?php lumina_the_icon( 'arrow', 'h-5 w-5' ); ?></button>
	<p class="mt-3 flex items-start gap-2 text-xs <?php echo $lumina_dark ? 'text-white/55' : 'text-ink/50'; ?>"><?php lumina_the_icon( 'shield', 'mt-0.5 h-3.5 w-3.5 shrink-0' ); ?><span><?php echo esc_html( lumina_opt( 'lead_consent' ) ); ?></span></p>
	<p class="lead-form__error mt-3 hidden rounded-btn bg-red-50 px-3 py-2 text-sm text-red-700" data-lead-error role="alert"></p>
	<noscript><p class="mt-3 text-sm"><?php esc_html_e( 'Please call us:', 'lumina' ); ?> <a href="<?php echo esc_url( lumina_tel() ); ?>"><?php echo esc_html( lumina_opt( 'phone' ) ); ?></a></p></noscript>
</form>
<div class="lead-success hidden text-center" data-lead-success>
	<div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-primary/10 text-primary"><?php lumina_the_icon( 'check', 'h-7 w-7', 2.5 ); ?></div>
	<p class="mt-4 font-display text-2xl <?php echo $lumina_dark ? 'text-white' : 'text-ink'; ?>"><?php esc_html_e( 'You’re all set!', 'lumina' ); ?></p>
	<p class="mt-2 <?php echo $lumina_dark ? 'text-white/70' : 'text-ink/65'; ?>" data-lead-success-text><?php echo esc_html( lumina_opt( 'lead_thanks' ) ); ?></p>
	<?php if ( lumina_opt( 'phone' ) ) : ?>
		<p class="mt-4 text-sm <?php echo $lumina_dark ? 'text-white/60' : 'text-ink/55'; ?>"><?php esc_html_e( 'Can’t wait?', 'lumina' ); ?> <a class="font-semibold text-primary underline" href="<?php echo esc_url( lumina_tel() ); ?>"><?php echo esc_html( lumina_opt( 'phone' ) ); ?></a></p>
	<?php endif; ?>
</div>
