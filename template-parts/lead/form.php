<?php
/**
 * DesignStudio v4 quick lead form, submitted with fetch() to dns-v4/v1/lead. Without
 * JavaScript a <noscript> note points visitors to the phone number.
 *
 * Full name and email are required and marked with *; phone is optional (asking
 * for it up front costs conversions). The timeline starts with nothing picked so
 * the visitor decides. app.js and the dns-v4/v1/lead endpoint enforce the same.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

$dns_v4_a    = wp_parse_args( $args, array( 'source' => 'site', 'product' => '', 'button' => dns_v4_opt( 'quote_label' ), 'theme' => 'light', 'compact' => false, 'interest' => '' ) );
$dns_v4_uid  = wp_unique_id( 'lf-' );
$dns_v4_dark = 'dark' === $dns_v4_a['theme'];
$dns_v4_ints = dns_v4_interests();
$dns_v4_req  = '<span class="font-bold text-action" aria-hidden="true">*</span>';
$dns_v4_opt  = ' <span class="font-normal opacity-60">' . esc_html__( '(optional)', 'dns-theme-v4' ) . '</span>';
?>
<form class="lead-form <?php echo $dns_v4_dark ? 'lead-form--dark' : ''; ?>" data-lead-form novalidate>
	<input type="hidden" name="source" value="<?php echo esc_attr( $dns_v4_a['source'] ); ?>">
	<input type="hidden" name="product" value="<?php echo esc_attr( $dns_v4_a['product'] ); ?>" data-lead-product>
	<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

	<p class="mb-2 text-xs opacity-70"><?php echo $dns_v4_req; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Required', 'dns-theme-v4' ); ?></p>
	<div class="lead-form__fields grid gap-3 sm:grid-cols-2">
		<div class="field sm:col-span-2">
			<label for="<?php echo esc_attr( $dns_v4_uid ); ?>-name"><?php esc_html_e( 'Full name', 'dns-theme-v4' ); ?> <?php echo $dns_v4_req; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></label>
			<input class="input" id="<?php echo esc_attr( $dns_v4_uid ); ?>-name" name="name" type="text" autocomplete="name" required aria-required="true">
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $dns_v4_uid ); ?>-email"><?php esc_html_e( 'Email', 'dns-theme-v4' ); ?> <?php echo $dns_v4_req; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></label>
			<input class="input" id="<?php echo esc_attr( $dns_v4_uid ); ?>-email" name="email" type="email" autocomplete="email" inputmode="email" required aria-required="true">
		</div>
		<div class="field">
			<label for="<?php echo esc_attr( $dns_v4_uid ); ?>-phone"><?php esc_html_e( 'Mobile phone', 'dns-theme-v4' ); ?><?php echo $dns_v4_opt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></label>
			<input class="input" id="<?php echo esc_attr( $dns_v4_uid ); ?>-phone" name="phone" type="tel" autocomplete="tel" inputmode="tel">
		</div>
		<?php if ( ! $dns_v4_a['compact'] ) : ?>
			<div class="field">
				<label for="<?php echo esc_attr( $dns_v4_uid ); ?>-interest"><?php esc_html_e( 'I’m interested in', 'dns-theme-v4' ); ?></label>
				<select class="input" id="<?php echo esc_attr( $dns_v4_uid ); ?>-interest" name="interest" data-lead-interest>
					<?php foreach ( $dns_v4_ints as $dns_v4_int ) : ?>
						<option <?php selected( $dns_v4_a['interest'], $dns_v4_int ); ?>><?php echo esc_html( $dns_v4_int ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field">
				<label for="<?php echo esc_attr( $dns_v4_uid ); ?>-zip"><?php esc_html_e( 'ZIP code', 'dns-theme-v4' ); ?><?php echo $dns_v4_opt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></label>
				<input class="input" id="<?php echo esc_attr( $dns_v4_uid ); ?>-zip" name="zip" type="text" autocomplete="postal-code" inputmode="numeric" maxlength="10">
			</div>
			<fieldset class="field sm:col-span-2">
				<legend><?php esc_html_e( 'When are you hoping to soak?', 'dns-theme-v4' ); ?><?php echo $dns_v4_opt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></legend>
				<div class="mt-1.5 flex flex-wrap gap-2">
					<?php foreach ( dns_v4_timelines() as $dns_v4_t ) : ?>
						<label class="choice"><input type="radio" name="timeline" value="<?php echo esc_attr( $dns_v4_t ); ?>"><span><?php echo esc_html( $dns_v4_t ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<details class="sm:col-span-2 group">
				<summary class="cursor-pointer list-none text-sm font-semibold text-primary"><span class="group-open:hidden">+ <?php esc_html_e( 'Add a question or note', 'dns-theme-v4' ); ?></span><span class="hidden group-open:inline">– <?php esc_html_e( 'Your note', 'dns-theme-v4' ); ?></span></summary>
				<textarea class="input mt-2" name="message" rows="3" aria-label="<?php esc_attr_e( 'Message', 'dns-theme-v4' ); ?>"></textarea>
			</details>
		<?php else : ?>
			<input type="hidden" name="interest" value="<?php echo esc_attr( $dns_v4_a['interest'] ? $dns_v4_a['interest'] : ( $dns_v4_ints ? $dns_v4_ints[0] : '' ) ); ?>" data-lead-interest>
		<?php endif; ?>
	</div>

	<button type="submit" class="btn btn-accent btn-lg mt-5 w-full"><span data-lead-label><?php echo esc_html( $dns_v4_a['button'] ); ?></span><?php dns_v4_the_icon( 'arrow', 'h-5 w-5' ); ?></button>
	<p class="mt-3 flex items-start gap-2 text-xs <?php echo $dns_v4_dark ? 'text-white/55' : 'text-ink/50'; ?>"><?php dns_v4_the_icon( 'shield', 'mt-0.5 h-3.5 w-3.5 shrink-0' ); ?><span><?php echo esc_html( dns_v4_opt( 'lead_consent' ) ); ?></span></p>
	<p class="lead-form__error mt-3 hidden rounded-btn bg-red-50 px-3 py-2 text-sm text-red-700" data-lead-error role="alert"></p>
	<noscript><p class="mt-3 text-sm"><?php esc_html_e( 'Please call us:', 'dns-theme-v4' ); ?> <a href="<?php echo esc_url( dns_v4_tel() ); ?>"><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a></p></noscript>
</form>
<div class="lead-success hidden text-center" data-lead-success>
	<div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-primary/10 text-primary"><?php dns_v4_the_icon( 'check', 'h-7 w-7', 2.5 ); ?></div>
	<p class="mt-4 font-display text-2xl <?php echo $dns_v4_dark ? 'text-white' : 'text-ink'; ?>"><?php esc_html_e( 'You’re all set!', 'dns-theme-v4' ); ?></p>
	<p class="mt-2 <?php echo $dns_v4_dark ? 'text-white/70' : 'text-ink/65'; ?>" data-lead-success-text><?php echo esc_html( dns_v4_opt( 'lead_thanks' ) ); ?></p>
	<?php if ( dns_v4_opt( 'phone' ) ) : ?>
		<p class="mt-4 text-sm <?php echo $dns_v4_dark ? 'text-white/60' : 'text-ink/55'; ?>"><?php esc_html_e( 'Can’t wait?', 'dns-theme-v4' ); ?> <a class="font-semibold text-primary underline" href="<?php echo esc_url( dns_v4_tel() ); ?>"><?php echo esc_html( dns_v4_opt( 'phone' ) ); ?></a></p>
	<?php endif; ?>
</div>
