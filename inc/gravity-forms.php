<?php
/**
 * Gravity Forms without jQuery.
 *
 * Gravity Forms' own front end (page navigation, conditional logic, AJAX
 * submission and its inline onclick handlers) is built on jQuery. DesignStudio v4
 * renders supported forms itself — vanilla markup + vanilla JS — and submits
 * them through GFAPI::submit_form(), so Gravity Forms still validates, saves
 * the entry, sends notifications, runs add-on feeds and resolves
 * confirmations exactly as configured in the form editor.
 *
 * Google reCAPTCHA (v2, v3, Enterprise) and Cloudflare Turnstile are drawn too, see
 * inc/gravity-forms-captcha.php. Forms using a feature the renderer doesn't draw itself
 * (other CAPTCHA kinds, credit card, pricing and calculations, repeaters, add-on fields,
 * save & continue…) fall back
 * to Gravity Forms' own output automatically, so nothing breaks. That output is
 * dressed in the theme's look by the "Gravity Forms' own form" block of app.css,
 * and those pages load jQuery as before.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'GFAPI' ) ) {
	return;
}

/**
 * Field types the renderer supports.
 *
 * @return string[]
 */
function dns_v4_gf_supported_types() {
	return array(
		// Standard.
		'text', 'textarea', 'select', 'multiselect', 'number', 'checkbox', 'radio', 'hidden', 'html', 'section', 'page',
		// Advanced.
		'name', 'date', 'time', 'phone', 'address', 'website', 'email', 'fileupload', 'list', 'consent', 'multi_choice', 'image_choice',
		// Post fields (the form creates a post; Gravity Forms does that when the entry is saved).
		'post_title', 'post_content', 'post_excerpt', 'post_tags', 'post_custom_field', 'post_image',
		// The submit button as a field (the button itself is always drawn by the theme).
		'submit',
	);
}

/**
 * The input type a field is drawn as. Post fields and "custom field" style fields
 * carry the kind of box they need in inputType.
 *
 * @param GF_Field $field Field.
 * @return string
 */
function dns_v4_gf_effective_type( $field ) {
	switch ( $field->type ) {
		case 'post_title':
		case 'post_tags':
			return 'text';
		case 'post_content':
		case 'post_excerpt':
			return 'textarea';
		case 'post_custom_field':
			return $field->inputType ? $field->inputType : 'text';
	}
	return $field->type;
}

/**
 * Why a form can't be rendered natively ('' when it can).
 *
 * @param array $form Form.
 * @return string
 */
function dns_v4_gf_unsupported_reason( $form ) {
	foreach ( array( 'requireLogin', 'scheduleForm', 'limitEntries' ) as $flag ) {
		if ( ! empty( $form[ $flag ] ) ) {
			return $flag;
		}
	}
	if ( ! empty( $form['save']['enabled'] ) ) {
		return 'save-and-continue';
	}
	foreach ( $form['fields'] as $field ) {
		// Google reCAPTCHA and Cloudflare Turnstile are drawn here when their keys are set (inc/gravity-forms-captcha.php).
		if ( in_array( $field->type, array( 'captcha', 'recaptcha_checkbox', 'turnstile' ), true ) ) {
			if ( ! function_exists( 'dns_v4_gf_captcha_kind' ) || '' === dns_v4_gf_captcha_kind( $field ) ) {
				return 'field ' . $field->id . ' captcha';
			}
			continue;
		}
		if ( ! in_array( $field->type, dns_v4_gf_supported_types(), true ) ) {
			return 'field type ' . $field->type;
		}
		// A "custom field" post field can be any kind of box; only the ones drawn here are allowed.
		if ( 'post_custom_field' === $field->type && ! in_array( dns_v4_gf_effective_type( $field ), array( 'text', 'textarea', 'select', 'multiselect', 'number', 'checkbox', 'radio', 'hidden', 'list', 'date', 'time', 'phone', 'website', 'email', 'fileupload' ), true ) ) {
			return 'field ' . $field->id . ' custom field type';
		}
		// "Other" only renders on radio-style choices in Gravity Forms; on checkbox-style fields the flag is inert.
		$is_radio = 'radio' === $field->type || ( 'multi_choice' === $field->type && 'radio' === $field->inputType );
		if ( ( $is_radio && ! empty( $field->enableOtherChoice ) ) || ! empty( $field->enableCalculation ) ) {
			return 'field ' . $field->id . ' option';
		}
	}
	return (string) apply_filters( 'dns_v4_gf_unsupported_reason', '', $form );
}

/**
 * Track whether any page element still needs Gravity Forms' own scripts.
 *
 * @param bool|null $set Mark as needed.
 * @return bool
 */
function dns_v4_gf_fallback_used( $set = null ) {
	static $used = false;
	if ( $set ) {
		$used = true;
	}
	return $used;
}

/* ---------------------------------------------------------------------------
 * Intercept [gravityform] shortcodes and the Gravity Forms block.
 * ------------------------------------------------------------------------ */

add_filter(
	'pre_do_shortcode_tag',
	function ( $output, $tag, $attr ) {
		if ( 'gravityform' !== $tag || is_admin() || ! dns_v4_opt( 'gf_native' ) || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return $output;
		}
		$html = dns_v4_gf_render( (array) $attr );
		return false === $html ? $output : $html;
	},
	10,
	3
);

add_filter(
	'pre_render_block',
	function ( $pre, $block ) {
		if ( 'gravityforms/form' !== $block['blockName'] || is_admin() || ! dns_v4_opt( 'gf_native' ) ) {
			return $pre;
		}
		$a    = $block['attrs'];
		$html = dns_v4_gf_render(
			array(
				'id'          => isset( $a['formId'] ) ? $a['formId'] : 0,
				'title'       => isset( $a['title'] ) && $a['title'] ? 'true' : 'false',
				'description' => isset( $a['description'] ) && $a['description'] ? 'true' : 'false',
				'field_values' => isset( $a['fieldValues'] ) ? $a['fieldValues'] : '',
			)
		);
		return false === $html ? $pre : $html;
	},
	10,
	2
);

/**
 * Render a form natively. Returns false to let Gravity Forms render it.
 *
 * @param array $atts Shortcode attributes.
 * @return string|false
 */
function dns_v4_gf_render( $atts ) {
	$atts = shortcode_atts( array( 'id' => 0, 'title' => 'true', 'description' => 'true', 'field_values' => '', 'action' => '' ), $atts );
	if ( $atts['action'] ) {
		return false;
	}
	$form = GFAPI::get_form( absint( $atts['id'] ) );
	if ( ! $form || empty( $form['is_active'] ) || ! empty( $form['is_trash'] ) ) {
		return false;
	}
	$form   = gf_apply_filters( array( 'gform_pre_render', $form['id'] ), $form, false, array() );
	$reason = dns_v4_gf_unsupported_reason( $form );
	if ( $reason ) {
		dns_v4_gf_fallback_used( true );
		return false;
	}

	$field_values = array();
	if ( $atts['field_values'] ) {
		wp_parse_str( html_entity_decode( $atts['field_values'] ), $field_values );
	}

	// Split fields into pages.
	$pages    = array( array( 'cl' => null, 'prev' => '', 'next' => '', 'fields' => array() ) );
	$fields   = array();
	foreach ( $form['fields'] as $field ) {
		if ( 'page' === $field->type ) {
			$pages[ count( $pages ) - 1 ]['next'] = ! empty( $field->nextButton['text'] ) ? $field->nextButton['text'] : __( 'Next', 'dns-theme-v4' );
			$pages[] = array(
				'cl'     => $field->conditionalLogic ? $field->conditionalLogic : null,
				'prev'   => ! empty( $field->previousButton['text'] ) ? $field->previousButton['text'] : __( 'Previous', 'dns-theme-v4' ),
				'next'   => '',
				'fields' => array(),
			);
			continue;
		}
		$pages[ count( $pages ) - 1 ]['fields'][] = $field;
		$fields[] = $field;
	}
	$last                  = count( $pages ) - 1;
	$pages[ $last ]['prev'] = $last ? ( ! empty( $form['lastPageButton']['text'] ) ? $form['lastPageButton']['text'] : $pages[ $last ]['prev'] ) : '';

	// A form drawn twice on a page (the slide-out's form again in a lead band) gets its own element IDs.
	static $copies = array();
	$copies[ $form['id'] ] = isset( $copies[ $form['id'] ] ) ? $copies[ $form['id'] ] + 1 : 0;
	$form['dns_copy'] = $copies[ $form['id'] ] ? '-' . $copies[ $form['id'] ] : '';
	$uid     = 'gfn-' . $form['id'] . '-' . wp_unique_id();
	$config  = array(
		'formId' => (int) $form['id'],
		'pages'  => array_map( function ( $p ) { return array( 'cl' => $p['cl'] ); }, $pages ),
		'i18n'   => array(
			'required' => __( 'This field is required.', 'dns-theme-v4' ),
			'fullName' => __( 'Please enter your first and last name.', 'dns-theme-v4' ),
			'email'    => __( 'Please enter a valid email address.', 'dns-theme-v4' ),
			'match'    => __( 'Your emails do not match.', 'dns-theme-v4' ),
			'error'    => __( 'There was a problem with your submission. Please review the highlighted fields.', 'dns-theme-v4' ),
			'network'  => __( 'We couldn’t send your request. Please try again or call us.', 'dns-theme-v4' ),
			'sending'  => __( 'Sending…', 'dns-theme-v4' ),
			/* translators: 1: current step, 2: total steps */
			'step'     => __( 'Step %1$s of %2$s', 'dns-theme-v4' ),
			'fileType' => __( 'This file type is not allowed.', 'dns-theme-v4' ),
			'fileSize' => __( 'The file is too big.', 'dns-theme-v4' ),
			/* translators: %d: number of files */
			'fileMany' => __( 'You can upload up to %d files.', 'dns-theme-v4' ),
			'removeFile' => __( 'Remove', 'dns-theme-v4' ),
			'captcha'     => __( 'Please confirm you’re not a robot.', 'dns-theme-v4' ),
			'captchaLoad' => __( 'The spam check didn’t load. Please reload the page and try again, or call us.', 'dns-theme-v4' ),
		),
	);
	// reCAPTCHA v3 / Enterprise score keys: a token is fetched when the form is sent (inc/gravity-forms-captcha.php).
	$captcha = function_exists( 'dns_v4_gf_captcha_form_config' ) ? dns_v4_gf_captcha_form_config( $form ) : null;
	if ( $captcha ) {
		$config['captcha'] = $captcha;
	}
	$button  = ! empty( $form['button']['text'] ) ? $form['button']['text'] : __( 'Submit', 'dns-theme-v4' );
	$label_pos = ! empty( $form['labelPlacement'] ) ? $form['labelPlacement'] : 'top_label';
	$desc_pos  = ! empty( $form['descriptionPlacement'] ) ? $form['descriptionPlacement'] : 'below';

	ob_start();
	?>
	<div class="gfn" id="<?php echo esc_attr( $uid ); ?>" data-gfn="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
		<?php if ( 'false' !== $atts['title'] && ! empty( $form['title'] ) ) : ?>
			<h3 class="gfn-title"><?php echo esc_html( $form['title'] ); ?></h3>
		<?php endif; ?>
		<?php if ( 'false' !== $atts['description'] && ! empty( $form['description'] ) ) : ?>
			<div class="gfn-description"><?php echo wp_kses_post( $form['description'] ); ?></div>
		<?php endif; ?>

		<form class="gfn-form <?php echo esc_attr( 'gfn--' . $label_pos ); ?>" novalidate data-gfn-form>
			<?php if ( $last && ( empty( $form['pagination']['type'] ) || 'none' !== $form['pagination']['type'] ) ) : ?>
				<div class="gfn-progress" data-gfn-progress>
					<p class="gfn-progress__label"><span data-gfn-step></span></p>
					<div class="gfn-progress__track"><div class="gfn-progress__bar" data-gfn-bar></div></div>
				</div>
			<?php endif; ?>

			<div class="gfn-hp" aria-hidden="true"><label>Website<input type="text" name="dns_v4_hp" tabindex="-1" autocomplete="off"></label></div>

			<?php foreach ( $pages as $pi => $page ) : ?>
				<fieldset class="gfn-page" data-gfn-page="<?php echo esc_attr( $pi ); ?>" <?php echo $pi ? 'hidden' : ''; ?>>
					<legend class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %d page */ __( 'Page %d', 'dns-theme-v4' ), $pi + 1 ) ); ?></legend>
					<div class="gfn-fields">
						<?php
						$section = 0;
						foreach ( $page['fields'] as $field ) {
							if ( 'section' === $field->type ) {
								$section = (int) $field->id;
							}
							echo dns_v4_gf_field_html( $field, $form, $field_values, $section, $desc_pos ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>
					</div>
					<div class="gfn-nav">
						<?php if ( $pi ) : ?>
							<button type="button" class="btn btn-outline" data-gfn-prev><?php echo esc_html( $page['prev'] ); ?></button>
						<?php endif; ?>
						<?php if ( $pi < $last ) : ?>
							<button type="button" class="btn btn-accent" data-gfn-next><?php echo esc_html( $page['next'] ); ?><?php dns_v4_the_icon( 'arrow', 'h-4 w-4' ); ?></button>
						<?php endif; ?>
						<button type="submit" class="btn btn-accent" data-gfn-submit <?php echo $pi < $last ? 'hidden' : ''; ?>><span data-gfn-submit-label><?php echo esc_html( $button ); ?></span></button>
					</div>
				</fieldset>
			<?php endforeach; ?>
			<p class="gfn-alert" data-gfn-alert role="alert" hidden></p>
		</form>
		<div class="gfn-confirmation" data-gfn-confirmation tabindex="-1" hidden></div>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Markup for one field.
 *
 * @param GF_Field $field        Field.
 * @param array    $form         Form.
 * @param array    $field_values Shortcode field values.
 * @param int      $section      Current section field id (0 = none).
 * @param string   $desc_pos     Form description placement.
 * @return string
 */
function dns_v4_gf_field_html( $field, $form, $field_values, $section, $desc_pos ) {
	// Admin-only fields are never shown to visitors (same as Gravity Forms).
	if ( 'administrative' === $field->visibility || 'submit' === $field->type ) {
		return '';
	}
	$fid   = (int) $field->id;
	$id    = 'gfn_' . $form['id'] . ( isset( $form['dns_copy'] ) ? $form['dns_copy'] : '' ) . '_' . $fid;
	$type  = dns_v4_gf_effective_type( $field );
	$value = dns_v4_gf_field_value( $field, $field_values );

	if ( 'hidden' === $type || 'hidden' === $field->visibility ) {
		$fill = in_array( strtolower( (string) $field->inputName ), array( 'current_page_url', 'page_url', 'embed_url', 'source_url' ), true ) && '' === $value;
		$input = '<input type="hidden" name="input_' . $fid . '" value="' . esc_attr( is_array( $value ) ? '' : $value ) . '"' . ( $fill ? ' data-gfn-url' : '' ) . ' data-gfn-field="' . $fid . '">';
		// A CSS class on a hidden field (dns-v4-source …) stays findable for the pre-fill in app.js.
		return $field->cssClass ? '<span class="' . esc_attr( $field->cssClass ) . '" hidden>' . $input . '</span>' : $input;
	}

	$attrs = ' data-gfn-field="' . $fid . '" data-type="' . esc_attr( $type ) . '"';
	if ( $field->conditionalLogic ) {
		$attrs .= ' data-cl="' . esc_attr( wp_json_encode( $field->conditionalLogic ) ) . '"';
	}
	if ( $section && 'section' !== $type ) {
		$attrs .= ' data-section="' . $section . '"';
	}
	$span  = (int) $field->layoutGridColumnSpan;
	$style = $span && $span < 12 ? ' style="--span:' . $span . '"' : '';
	$class = 'gfn-field gfn-field--' . $type . ( $span && $span < 12 ? ' gfn-field--part' : '' ) . ( $field->isRequired ? ' is-required' : '' ) . ( $field->cssClass ? ' ' . esc_attr( $field->cssClass ) : '' );

	if ( in_array( $type, array( 'captcha', 'recaptcha_checkbox', 'turnstile' ), true ) ) {
		return dns_v4_gf_captcha_field_html( $field, $class, $attrs, $style );
	}
	if ( 'html' === $type ) {
		return '<div class="' . $class . '"' . $attrs . $style . '>' . wp_kses_post( GFCommon::replace_variables_prepopulate( $field->content ) ) . '</div>';
	}
	if ( 'section' === $type ) {
		return '<div class="' . $class . '"' . $attrs . '><h3 class="gfn-section__title">' . esc_html( $field->label ) . '</h3>' . ( $field->description ? '<p class="gfn-desc">' . wp_kses_post( $field->description ) . '</p>' : '' ) . '</div>';
	}

	$req   = $field->isRequired ? ' <span class="gfn-req" aria-hidden="true">*</span>' : '';
	$desc  = $field->description ? '<p class="gfn-desc" id="' . $id . '_desc">' . wp_kses_post( $field->description ) . '</p>' : '';
	$aria  = ( $field->description ? ' aria-describedby="' . $id . '_desc"' : '' ) . ( $field->isRequired ? ' aria-required="true"' : '' );
	$label_hidden = 'hidden_label' === $field->labelPlacement ? ' screen-reader-text' : '';
	$ph    = $field->placeholder ? ' placeholder="' . esc_attr( $field->placeholder ) . '"' : '';
	// An address: only the parts that are not hidden (a ZIP-only address is one plain box).
	$addr = array();
	if ( 'address' === $type ) {
		foreach ( (array) $field->inputs as $in ) {
			if ( empty( $in['isHidden'] ) ) {
				$addr[] = $in;
			}
		}
	}
	$is_group = in_array( $type, array( 'radio', 'checkbox', 'multi_choice', 'image_choice', 'name', 'time', 'list', 'consent' ), true )
		|| ( 'address' === $type && count( $addr ) > 1 )
		|| ( 'date' === $type && 'datepicker' !== $field->dateType )
		|| ( 'post_image' === $field->type && ( $field->displayTitle || $field->displayCaption || $field->displayDescription ) )
		|| ( 'email' === $type && is_array( $field->inputs ) );
	$label_text = (string) $field->label;

	// A name field with only a first and a last name is one "Full name" box (shorter form); the
	// script splits it back into the two parts when the form is sent (assets/js/app.js).
	$full_name = false;
	if ( 'name' === $type ) {
		$parts = array();
		foreach ( (array) $field->inputs as $in ) {
			if ( empty( $in['isHidden'] ) ) {
				$parts[] = substr( (string) $in['id'], -1 );
			}
		}
		sort( $parts );
		$full_name = array( '3', '6' ) === $parts;
		if ( $full_name ) {
			$is_group = false;
			if ( in_array( strtolower( trim( $label_text ) ), array( 'name', 'your name' ), true ) ) {
				$label_text = __( 'Full name', 'dns-theme-v4' );
			}
		}
	}
	// Phone is optional on most forms: say so next to the word Phone, so nobody has to guess.
	if ( 'phone' === $type && ! $field->isRequired && false === stripos( $label_text, 'optional' ) ) {
		$req = ' <span class="gfn-optional">' . esc_html__( '(optional)', 'dns-theme-v4' ) . '</span>';
	}

	$control = '';
	switch ( $type ) {
		case 'textarea':
			$control = '<textarea class="input" id="' . $id . '" name="input_' . $fid . '" rows="4"' . $ph . $aria . ( $field->maxLength ? ' maxlength="' . (int) $field->maxLength . '"' : '' ) . '>' . esc_textarea( $value ) . '</textarea>';
			break;
		case 'select':
			$control = '<select class="input" id="' . $id . '" name="input_' . $fid . '"' . $aria . '>';
			if ( $field->placeholder ) {
				$control .= '<option value="">' . esc_html( $field->placeholder ) . '</option>';
			}
			foreach ( (array) $field->choices as $c ) {
				$v        = '' !== (string) $c['value'] ? $c['value'] : $c['text'];
				$control .= '<option value="' . esc_attr( $v ) . '"' . selected( $value ? $value === $v : ! empty( $c['isSelected'] ), true, false ) . '>' . esc_html( html_entity_decode( $c['text'] ) ) . '</option>';
			}
			$control .= '</select>';
			break;
		case 'radio':
		case 'checkbox':
		case 'multi_choice':
		case 'image_choice':
			$multi    = 'checkbox' === $type || ( in_array( $type, array( 'multi_choice', 'image_choice' ), true ) && 'radio' !== $field->inputType );
			$inputs   = array_values( (array) $field->inputs );
			// Gravity Forms links inputs to choices by `key` (their order can differ); fall back to position.
			$by_key = array();
			foreach ( $inputs as $in ) {
				if ( ! empty( $in['key'] ) ) {
					$by_key[ $in['key'] ] = $in;
				}
			}
			$control  = '<div class="gfn-choices' . ( count( (array) $field->choices ) > 4 ? ' gfn-choices--cols' : '' ) . '">';
			foreach ( array_values( (array) $field->choices ) as $i => $c ) {
				$v    = '' !== (string) $c['value'] ? $c['value'] : $c['text'];
				$in   = ( ! empty( $c['key'] ) && isset( $by_key[ $c['key'] ] ) ) ? $by_key[ $c['key'] ] : ( isset( $inputs[ $i ] ) ? $inputs[ $i ] : null );
				$name = $multi && $in ? 'input_' . str_replace( '.', '_', $in['id'] ) : 'input_' . $fid;
				$on   = is_array( $value ) ? in_array( $v, $value, true ) : ( '' !== (string) $value ? $value === $v : ! empty( $c['isSelected'] ) );
				// An image choice shows its picture above the words (a choice without a picture shows the words only).
				$pic = '';
				if ( 'image_choice' === $type && ! empty( $c['attachment_id'] ) ) {
					$pic = wp_get_attachment_image( (int) $c['attachment_id'], 'medium', false, array( 'class' => 'gfn-choice__img', 'alt' => '', 'loading' => 'lazy' ) );
				}
				$text = ( 'image_choice' === $type && 'hide' === $field->imageChoiceLabelVisibility ) ? '<span class="screen-reader-text">' . wp_kses_post( html_entity_decode( $c['text'] ) ) . '</span>' : '<span>' . wp_kses_post( html_entity_decode( $c['text'] ) ) . '</span>';
				$control .= '<label class="gfn-choice' . ( $pic ? ' gfn-choice--image' : '' ) . '"><input type="' . ( $multi ? 'checkbox' : 'radio' ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '"' . checked( $on, true, false ) . '>' . $pic . $text . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			$control .= '</div>';
			break;
		case 'multiselect':
			$control = '<select class="input gfn-multi" multiple size="' . (int) min( 7, max( 4, count( (array) $field->choices ) ) ) . '" id="' . $id . '" name="input_' . $fid . '[]"' . $aria . '>';
			$picked  = is_array( $value ) ? $value : ( '' !== (string) $value ? array_map( 'trim', explode( ',', (string) $value ) ) : array() );
			foreach ( (array) $field->choices as $c ) {
				$v        = '' !== (string) $c['value'] ? $c['value'] : $c['text'];
				$control .= '<option value="' . esc_attr( $v ) . '"' . selected( $picked ? in_array( $v, $picked, true ) : ! empty( $c['isSelected'] ), true, false ) . '>' . esc_html( html_entity_decode( $c['text'] ) ) . '</option>';
			}
			$control .= '</select>';
			break;
		case 'date':
			$control = dns_v4_gf_date_control( $field, $id, $aria, $value );
			break;
		case 'time':
			$control = dns_v4_gf_time_control( $field, $id, $value );
			break;
		case 'fileupload':
			$control = dns_v4_gf_file_control( $field, $id, $aria );
			break;
		case 'list':
			$control = dns_v4_gf_list_control( $field, $id, $value );
			break;
		case 'consent':
			$rev     = (string) GFFormsModel::get_latest_form_revisions_id( (int) $form['id'] );
			$control = '<label class="gfn-choice gfn-consent"><input type="checkbox" id="' . $id . '" name="input_' . $fid . '_1" value="1"' . $aria . '><span>' . wp_kses_post( $field->checkboxLabel ) . '</span></label>'
				. '<input type="hidden" name="input_' . $fid . '_2" value="' . esc_attr( trim( (string) $field->checkboxLabel ) ) . '">'
				. '<input type="hidden" name="input_' . $fid . '_3" value="' . esc_attr( $rev ) . '">';
			break;
		case 'name':
			if ( $full_name ) {
				$control = '<input class="input" type="text" autocomplete="name" id="' . $id . '" name="input_' . $fid . '_fullname" data-gfn-fullname="' . $fid . '"' . $ph . $aria . '>';
				break;
			}
			$control = '<div class="gfn-sub">';
			foreach ( (array) $field->inputs as $in ) {
				if ( ! empty( $in['isHidden'] ) ) {
					continue;
				}
				$sfx      = substr( (string) $in['id'], -1 );
				$control .= dns_v4_gf_sub_input( $in, '3' === $sfx ? 'given-name' : ( '6' === $sfx ? 'family-name' : ( '2' === $sfx ? 'honorific-prefix' : ( '8' === $sfx ? 'honorific-suffix' : 'off' ) ) ) );
			}
			$control .= '</div>';
			break;
		case 'address':
			$control = dns_v4_gf_address_control( $field, $form, $addr, $id, $ph, $aria, $value );
			break;
		case 'email':
			if ( is_array( $field->inputs ) && count( $field->inputs ) > 1 ) {
				$in0     = $field->inputs[0];
				$in1     = $field->inputs[1];
				$control = '<div class="gfn-sub" data-gfn-confirm-email>'
					. '<label class="gfn-sub__item"><input class="input" type="email" inputmode="email" autocomplete="email" name="input_' . $fid . '"><span class="gfn-sub__label">' . esc_html( ! empty( $in0['customLabel'] ) ? $in0['customLabel'] : $in0['label'] ) . '</span></label>'
					. '<label class="gfn-sub__item"><input class="input" type="email" inputmode="email" autocomplete="email" name="input_' . $fid . '_2"><span class="gfn-sub__label">' . esc_html( ! empty( $in1['customLabel'] ) ? $in1['customLabel'] : $in1['label'] ) . '</span></label></div>';
				break;
			}
			$control = '<input class="input" type="email" inputmode="email" autocomplete="email" id="' . $id . '" name="input_' . $fid . '" value="' . esc_attr( $value ) . '"' . $ph . $aria . '>';
			break;
		case 'phone':
			$control = '<input class="input" type="tel" inputmode="tel" autocomplete="tel" id="' . $id . '" name="input_' . $fid . '" value="' . esc_attr( $value ) . '"' . $ph . $aria . '>';
			break;
		case 'number':
			$zip     = false !== stripos( $field->label, 'zip' );
			$control = '<input class="input" type="text" inputmode="' . ( $zip ? 'numeric' : 'decimal' ) . '"' . ( $zip ? ' autocomplete="postal-code" maxlength="10"' : '' ) . ' id="' . $id . '" name="input_' . $fid . '" value="' . esc_attr( $value ) . '"' . $ph . $aria . '>';
			break;
		case 'website':
			$control = '<input class="input" type="url" inputmode="url" id="' . $id . '" name="input_' . $fid . '" value="' . esc_attr( $value ) . '"' . $ph . $aria . '>';
			break;
		default:
			$auto    = array( 'first name' => 'given-name', 'last name' => 'family-name' );
			$ac      = isset( $auto[ strtolower( trim( $field->label ) ) ] ) ? ' autocomplete="' . $auto[ strtolower( trim( $field->label ) ) ] . '"' : '';
			$fill    = in_array( strtolower( (string) $field->inputName ), array( 'current_page_url', 'page_url', 'embed_url', 'source_url' ), true ) && '' === $value;
			$pw      = ! empty( $field->enablePasswordInput );
				$control = '<input class="input" type="' . ( $pw ? 'password' : 'text' ) . '"' . ( $pw ? ' autocomplete="new-password"' : '' ) . ' id="' . $id . '" name="input_' . $fid . '" value="' . esc_attr( is_array( $value ) ? '' : $value ) . '"' . $ph . $aria . $ac . ( $field->maxLength ? ' maxlength="' . (int) $field->maxLength . '"' : '' ) . ( $fill ? ' data-gfn-url' : '' ) . '>';
	}

	$label = $is_group
		? '<legend class="gfn-label' . $label_hidden . '">' . esc_html( $label_text ) . $req . '</legend>'
		: '<label class="gfn-label' . $label_hidden . '" for="' . $id . '">' . esc_html( $label_text ) . $req . '</label>';
	$inner = $label . ( 'above' === $desc_pos ? $desc . $control : $control . $desc ) . '<p class="gfn-error" data-gfn-error hidden></p>';
	$tag   = $is_group ? 'fieldset' : 'div';
	return '<' . $tag . ' class="' . $class . '"' . $attrs . $style . '>' . $inner . '</' . $tag . '>';
}

/* ---------------------------------------------------------------------------
 * Field controls that are more than one box.
 * ------------------------------------------------------------------------ */

/**
 * One labelled part of a compound field (a name part, an address part): a text
 * box, or a drop-down when it has choices (name prefix) or an option list.
 *
 * @param array      $in      Input definition from the field's inputs.
 * @param string     $auto    Autocomplete token.
 * @param array|null $options Drop-down options (value => text), or null for a text box.
 * @param string     $picked  Pre-selected option value.
 * @return string
 */
function dns_v4_gf_sub_input( $in, $auto = 'off', $options = null, $picked = '' ) {
	$name  = 'input_' . str_replace( '.', '_', (string) $in['id'] );
	$label = ! empty( $in['customLabel'] ) ? $in['customLabel'] : ( isset( $in['label'] ) ? $in['label'] : '' );
	// A prefix (Mr., Ms. …) comes with its own choices.
	if ( null === $options && ! empty( $in['choices'] ) && is_array( $in['choices'] ) ) {
		$options = array();
		foreach ( $in['choices'] as $c ) {
			$v = '' !== (string) $c['value'] ? $c['value'] : $c['text'];
			$options[ (string) $v ] = $c['text'];
			if ( '' === $picked && ! empty( $c['isSelected'] ) ) {
				$picked = (string) $v;
			}
		}
	}
	if ( is_array( $options ) ) {
		$box = '<select class="input" name="' . esc_attr( $name ) . '" autocomplete="' . esc_attr( $auto ) . '">';
		if ( ! array_key_exists( '', $options ) ) {
			$box .= '<option value="">' . esc_html( ! empty( $in['placeholder'] ) ? $in['placeholder'] : '' ) . '</option>';
		}
		foreach ( $options as $v => $text ) {
			$box .= '<option value="' . esc_attr( (string) $v ) . '"' . selected( (string) $v === (string) $picked && '' !== (string) $v, true, false ) . '>' . esc_html( html_entity_decode( (string) $text ) ) . '</option>';
		}
		$box .= '</select>';
	} else {
		$box = '<input class="input" type="text" name="' . esc_attr( $name ) . '" autocomplete="' . esc_attr( $auto ) . '"' . ( ! empty( $in['placeholder'] ) ? ' placeholder="' . esc_attr( $in['placeholder'] ) . '"' : '' ) . ' value="' . esc_attr( $picked ) . '">';
	}
	return '<label class="gfn-sub__item">' . $box . '<span class="gfn-sub__label">' . esc_html( $label ) . '</span></label>';
}

/**
 * An address: street, line 2, city, state / province (a drop-down for the US and
 * Canada), ZIP / postal code and country (a drop-down). Only the parts the form
 * shows are drawn; a form that fixes the country (United States, Canadian) sends it
 * without asking.
 *
 * @param GF_Field $field Field.
 * @param array    $form  Form.
 * @param array    $addr  Visible input definitions.
 * @param string   $id    Element id.
 * @param string   $ph    Placeholder attribute.
 * @param string   $aria  Aria attributes.
 * @param mixed    $value Pre-filled value.
 * @return string
 */
function dns_v4_gf_address_control( $field, $form, $addr, $id, $ph, $aria, $value ) {
	$fid    = (int) $field->id;
	$types  = $field->get_address_types( (int) $form['id'] );
	$atype  = $field->addressType ? $field->addressType : $field->get_default_address_type( (int) $form['id'] );
	$def    = isset( $types[ $atype ] ) ? $types[ $atype ] : array();
	$fixed  = ! empty( $def['country'] ) ? (string) $def['country'] : '';
	$ac_map = array( '1' => 'address-line1', '2' => 'address-line2', '3' => 'address-level2', '4' => 'address-level1', '5' => 'postal-code', '6' => 'country-name' );

	// Parts the form hides still have to be sent: Gravity Forms checks the state and country against the field's
	// settings and rejects a blank one ("Please enter a valid value"), which is what a ZIP-only address would hit.
	// Gravity Forms 3 identifies countries by their two-letter code (US, CA…), so that is what is sent.
	// Older versions (before 3.0.3) use the country's name instead.
	$by_code    = method_exists( $field, 'is_country_code' );
	$fixed_code = $fixed ? ( $by_code ? $field->get_country_code( $fixed ) : $fixed ) : '';
	$default_c  = (string) $field->defaultCountry;
	if ( $by_code && '' !== $default_c ) {
		$default_c = (string) $field->get_country_code( $default_c );
	}
	$kept       = '';
	$shown      = array();
	foreach ( $addr as $in ) {
		$shown[ substr( (string) $in['id'], -1 ) ] = true;
	}
	if ( ! isset( $shown['6'] ) ) {
		$kept .= '<input type="hidden" name="input_' . $fid . '_6" value="' . esc_attr( $fixed_code ? $fixed_code : $default_c ) . '">';
	}
	if ( ! isset( $shown['4'] ) && ! empty( $def['states'] ) ) {
		$dstate = ( 'canadian' === $atype && $field->defaultProvince ) ? (string) $field->defaultProvince : (string) $field->defaultState;
		$kept  .= '<input type="hidden" name="input_' . $fid . '_4" value="' . esc_attr( $dstate ) . '">';
	}

	// A single visible part is one plain box (a ZIP-only address).
	if ( 1 === count( $addr ) ) {
		$sfx = substr( (string) $addr[0]['id'], -1 );
		return $kept . '<input class="input" type="text"' . ( '5' === $sfx ? ' inputmode="numeric" maxlength="10"' : '' ) . ' autocomplete="' . esc_attr( isset( $ac_map[ $sfx ] ) ? $ac_map[ $sfx ] : 'off' ) . '" id="' . $id . '" name="input_' . esc_attr( str_replace( '.', '_', $addr[0]['id'] ) ) . '"' . $ph . $aria . '>';
	}

	$out = '<div class="gfn-sub gfn-sub--address">' . $kept;
	foreach ( $addr as $in ) {
		$sfx = substr( (string) $in['id'], -1 );
		if ( '6' === $sfx ) {
			// The country: fixed by the address type, hidden in the form, or chosen from the list.
			if ( $fixed || $field->hideCountry ) {
				$out .= '<input type="hidden" name="input_' . $fid . '_6" value="' . esc_attr( $fixed_code ? $fixed_code : $default_c ) . '">';
				continue;
			}
			$list = array( '' => '' );
			foreach ( $field->get_countries() as $country ) {
				$code = $by_code ? $field->get_country_code( $country ) : $country;
				if ( '' !== $code ) {
					$list[ $code ] = $country;
				}
			}
			$out .= dns_v4_gf_sub_input( $in, $ac_map['6'], $list, $default_c );
			continue;
		}
		if ( '4' === $sfx && ! empty( $def['states'] ) && is_array( $def['states'] ) ) {
			$list = array( '' => '' );
			foreach ( $def['states'] as $code => $state ) {
				if ( is_array( $state ) || '' === (string) $state ) {
					continue;
				}
				$list[ (string) $state ] = $state;
			}
			$picked = (string) $field->defaultState;
			if ( 'canadian' === $atype && $field->defaultProvince ) {
				$picked = (string) $field->defaultProvince;
			}
			$out .= dns_v4_gf_sub_input( $in, $ac_map['4'], $list, $picked );
			continue;
		}
		$out .= dns_v4_gf_sub_input( $in, isset( $ac_map[ $sfx ] ) ? $ac_map[ $sfx ] : 'off' );
	}
	return $out . '</div>';
}

/**
 * A date: a date picker (the browser's own), three boxes or three drop-downs, in
 * the order of the field's date format. The picker is sent in the field's format.
 *
 * @param GF_Field $field Field.
 * @param string   $id    Element id.
 * @param string   $aria  Aria attributes.
 * @param mixed    $value Pre-filled value.
 * @return string
 */
function dns_v4_gf_date_control( $field, $id, $aria, $value ) {
	$fid   = (int) $field->id;
	$fmt   = $field->dateFormat ? (string) $field->dateFormat : 'mdy';
	$dtype = $field->dateType ? (string) $field->dateType : 'datefield';
	$parts = ( is_string( $value ) && '' !== $value ) ? GFCommon::parse_date( $value, $fmt ) : array();
	if ( 'datepicker' === $dtype ) {
		$iso = ! empty( $parts ) ? sprintf( '%04d-%02d-%02d', (int) $parts['year'], (int) $parts['month'], (int) $parts['day'] ) : '';
		return '<input class="input" type="date" id="' . $id . '" name="gfn_date_' . $fid . '" data-gfn-date="' . esc_attr( $fmt ) . '" data-gfn-name="input_' . $fid . '" value="' . esc_attr( $iso ) . '"' . $aria . '>';
	}
	$map    = array( 'm' => '1', 'd' => '2', 'y' => '3' );
	$labels = array( 'm' => __( 'Month', 'dns-theme-v4' ), 'd' => __( 'Day', 'dns-theme-v4' ), 'y' => __( 'Year', 'dns-theme-v4' ) );
	$keys   = array( 'm' => 'month', 'd' => 'day', 'y' => 'year' );
	$ins    = array();
	foreach ( (array) $field->inputs as $in ) {
		$ins[ substr( (string) $in['id'], -1 ) ] = $in;
	}
	$out = '<div class="gfn-sub gfn-sub--date">';
	foreach ( str_split( substr( $fmt, 0, 3 ) ) as $pos => $o ) {
		if ( ! isset( $map[ $o ] ) ) {
			continue;
		}
		$in    = isset( $ins[ $map[ $o ] ] ) ? $ins[ $map[ $o ] ] : array();
		$label = ! empty( $in['customLabel'] ) ? $in['customLabel'] : $labels[ $o ];
		$ph    = ! empty( $in['placeholder'] ) ? $in['placeholder'] : '';
		$val   = '';
		if ( ! empty( $parts ) ) {
			$val = (string) (int) $parts[ $keys[ $o ] ];
		} elseif ( is_array( $value ) && isset( $value[ $pos ] ) ) {
			$val = (string) $value[ $pos ];
		}
		if ( 'datedropdown' === $dtype ) {
			if ( 'm' === $o ) {
				$range = range( 1, 12 );
			} elseif ( 'd' === $o ) {
				$range = range( 1, 31 );
			} else {
				$range = range( (int) gmdate( 'Y' ) + 5, 1920 );
			}
			$box = '<select class="input" name="input_' . $fid . '[]" autocomplete="off"><option value="">' . esc_html( $ph ? $ph : $label ) . '</option>';
			foreach ( $range as $n ) {
				$box .= '<option value="' . (int) $n . '"' . selected( (string) $n === $val, true, false ) . '>' . (int) $n . '</option>';
			}
			$box .= '</select>';
		} else {
			$box = '<input class="input" type="text" inputmode="numeric" maxlength="' . ( 'y' === $o ? 4 : 2 ) . '" name="input_' . $fid . '[]" placeholder="' . esc_attr( $ph ? $ph : ( 'y' === $o ? 'YYYY' : ( 'm' === $o ? 'MM' : 'DD' ) ) ) . '" value="' . esc_attr( $val ) . '" autocomplete="off">';
		}
		$out .= '<label class="gfn-sub__item">' . $box . '<span class="gfn-sub__label">' . esc_html( $label ) . '</span></label>';
	}
	return $out . '</div>';
}

/**
 * A time: hour, minute and (in 12-hour format) AM / PM.
 *
 * @param GF_Field $field Field.
 * @param string   $id    Element id.
 * @param mixed    $value Pre-filled value.
 * @return string
 */
function dns_v4_gf_time_control( $field, $id, $value ) {
	$fid  = (int) $field->id;
	$h24  = '24' === (string) $field->timeFormat;
	$h    = '';
	$m    = '';
	$ap   = '';
	if ( is_array( $value ) ) {
		$h  = isset( $value[0] ) ? (string) $value[0] : '';
		$m  = isset( $value[1] ) ? (string) $value[1] : '';
		$ap = isset( $value[2] ) ? strtolower( (string) $value[2] ) : '';
	} elseif ( is_string( $value ) && preg_match( '/^(\d{1,2}):(\d{2})\s*(am|pm)?$/i', trim( $value ), $mm ) ) {
		$h  = $mm[1];
		$m  = $mm[2];
		$ap = isset( $mm[3] ) ? strtolower( $mm[3] ) : '';
	}
	$ins = array();
	foreach ( (array) $field->inputs as $in ) {
		$ins[ substr( (string) $in['id'], -1 ) ] = $in;
	}
	$hl = ! empty( $ins['1']['customLabel'] ) ? $ins['1']['customLabel'] : __( 'Hour', 'dns-theme-v4' );
	$ml = ! empty( $ins['2']['customLabel'] ) ? $ins['2']['customLabel'] : __( 'Minute', 'dns-theme-v4' );
	$out = '<div class="gfn-sub gfn-sub--time' . ( $h24 ? ' gfn-sub--time24' : '' ) . '">'
		. '<label class="gfn-sub__item"><input class="input" type="number" inputmode="numeric" min="' . ( $h24 ? 0 : 1 ) . '" max="' . ( $h24 ? 23 : 12 ) . '" step="1" id="' . esc_attr( $id ) . '" name="input_' . $fid . '[]" placeholder="' . esc_attr( ! empty( $ins['1']['placeholder'] ) ? $ins['1']['placeholder'] : __( 'HH', 'dns-theme-v4' ) ) . '" value="' . esc_attr( $h ) . '"><span class="gfn-sub__label">' . esc_html( $hl ) . '</span></label>'
		. '<label class="gfn-sub__item"><input class="input" type="number" inputmode="numeric" min="0" max="59" step="1" name="input_' . $fid . '[]" placeholder="' . esc_attr( ! empty( $ins['2']['placeholder'] ) ? $ins['2']['placeholder'] : _x( 'MM', 'Abbreviation: Minutes', 'dns-theme-v4' ) ) . '" value="' . esc_attr( $m ) . '"><span class="gfn-sub__label">' . esc_html( $ml ) . '</span></label>';
	if ( ! $h24 ) {
		$out .= '<label class="gfn-sub__item"><select class="input" name="input_' . $fid . '[]"><option value="am"' . selected( 'pm' !== $ap, true, false ) . '>AM</option><option value="pm"' . selected( 'pm', $ap, false ) . '>PM</option></select><span class="gfn-sub__label">' . esc_html__( 'AM / PM', 'dns-theme-v4' ) . '</span></label>';
	}
	return $out . '</div>';
}

/**
 * A file upload: one file, or several when the field allows it. The rules (types,
 * size, how many) are read by the script so a visitor is told before sending.
 *
 * @param GF_Field $field Field.
 * @param string   $id    Element id.
 * @param string   $aria  Aria attributes.
 * @return string
 */
function dns_v4_gf_file_control( $field, $id, $aria ) {
	$fid   = (int) $field->id;
	$multi = ! empty( $field->multipleFiles );
	$exts  = array();
	if ( ! empty( $field->allowedExtensions ) ) {
		foreach ( explode( ',', strtolower( (string) $field->allowedExtensions ) ) as $e ) {
			$e = trim( $e, " .\t\n\r" );
			if ( '' !== $e ) {
				$exts[] = $e;
			}
		}
	}
	$max_mb = ! empty( $field->maxFileSize ) ? (float) $field->maxFileSize : round( wp_max_upload_size() / 1048576, 1 );
	$max_n  = $multi && ! empty( $field->maxFiles ) ? (int) $field->maxFiles : ( $multi ? 0 : 1 );
	$rules  = array();
	if ( $exts ) {
		/* translators: %s: file types such as jpg, png */
		$rules[] = sprintf( __( 'Allowed: %s', 'dns-theme-v4' ), implode( ', ', $exts ) );
	}
	/* translators: %s: size such as 5 */
	$rules[] = sprintf( __( 'Max size: %s MB', 'dns-theme-v4' ), rtrim( rtrim( number_format( $max_mb, 1, '.', '' ), '0' ), '.' ) );
	if ( $max_n > 1 ) {
		/* translators: %d: number of files */
		$rules[] = sprintf( __( 'Up to %d files', 'dns-theme-v4' ), $max_n );
	}
	$out = '<div class="gfn-file" data-gfn-file data-max-mb="' . esc_attr( $max_mb ) . '" data-max-files="' . (int) $max_n . '" data-exts="' . esc_attr( implode( ',', $exts ) ) . '">'
		. '<input class="gfn-file__input" type="file" id="' . esc_attr( $id ) . '" name="' . ( $multi ? 'gfn_files_' . $fid . '[]' : 'input_' . $fid ) . '"' . ( $multi ? ' multiple' : '' ) . ( $exts ? ' accept="' . esc_attr( '.' . implode( ',.', $exts ) ) . '"' : '' ) . $aria . '>'
		. '<p class="gfn-file__rules">' . esc_html( implode( ' · ', $rules ) ) . '</p>'
		. '<ul class="gfn-file__list" data-gfn-file-list></ul></div>';
	// The post image's title / caption / description boxes.
	if ( 'post_image' === $field->type ) {
		$out .= '<div class="gfn-sub gfn-sub--post-image">';
		foreach ( array( '1' => array( 'displayTitle', __( 'Title', 'dns-theme-v4' ) ), '4' => array( 'displayCaption', __( 'Caption', 'dns-theme-v4' ) ), '7' => array( 'displayDescription', __( 'Description', 'dns-theme-v4' ) ) ) as $n => $spec ) {
			if ( $field->{$spec[0]} ) {
				$out .= '<label class="gfn-sub__item"><input class="input" type="text" name="input_' . $fid . '_' . $n . '"><span class="gfn-sub__label">' . esc_html( $spec[1] ) . '</span></label>';
			}
		}
		$out .= '</div>';
	}
	return $out;
}

/**
 * A list: rows of one or more boxes with add / remove buttons. The values are sent
 * as one flat list in row order, as Gravity Forms expects.
 *
 * @param GF_Field $field Field.
 * @param string   $id    Element id.
 * @param mixed    $value Pre-filled value.
 * @return string
 */
function dns_v4_gf_list_control( $field, $id, $value ) {
	$fid  = (int) $field->id;
	$cols = ( $field->enableColumns && is_array( $field->choices ) && $field->choices ) ? array_values( $field->choices ) : array();
	$n    = max( 1, count( $cols ) );
	$max  = (int) $field->maxRows;
	$rows = 1;
	$vals = ( is_array( $value ) && $value ) ? array_values( $value ) : array();
	if ( $vals ) {
		$rows = max( 1, (int) ceil( count( $vals ) / $n ) );
	}
	$out = '<div class="gfn-list" data-gfn-list data-cols="' . (int) $n . '" data-max="' . $max . '" id="' . esc_attr( $id ) . '">';
	if ( $cols ) {
		$out .= '<div class="gfn-list__head" aria-hidden="true" style="--cols:' . (int) $n . '">';
		foreach ( $cols as $c ) {
			$out .= '<span>' . esc_html( $c['text'] ) . '</span>';
		}
		$out .= '</div>';
	}
	for ( $r = 0; $r < $rows; $r++ ) {
		$out .= '<div class="gfn-list__row" data-gfn-list-row style="--cols:' . (int) $n . '">';
		for ( $c = 0; $c < $n; $c++ ) {
			$label = $cols ? $cols[ $c ]['text'] : $field->label;
			$out  .= '<input class="input" type="text" name="input_' . $fid . '[]" aria-label="' . esc_attr( $label ) . '" value="' . esc_attr( isset( $vals[ $r * $n + $c ] ) && is_scalar( $vals[ $r * $n + $c ] ) ? (string) $vals[ $r * $n + $c ] : '' ) . '">';
		}
		$out .= '<span class="gfn-list__actions">'
			. '<button type="button" class="icon-btn" data-gfn-list-add aria-label="' . esc_attr__( 'Add a row', 'dns-theme-v4' ) . '">' . dns_v4_icon( 'plus', 'h-4 w-4' ) . '</button>'
			. '<button type="button" class="icon-btn" data-gfn-list-del aria-label="' . esc_attr__( 'Remove this row', 'dns-theme-v4' ) . '">' . dns_v4_icon( 'minus', 'h-4 w-4' ) . '</button>'
			. '</span></div>';
	}
	return $out . '</div>';
}

/**
 * Initial value: dynamic population, then the field's default value (merge
 * tags such as {date_mdy} are replaced the same way Gravity Forms does).
 *
 * @param GF_Field $field        Field.
 * @param array    $field_values Shortcode field values.
 * @return string|array
 */
function dns_v4_gf_field_value( $field, $field_values ) {
	if ( $field->allowsPrepopulate && $field->inputName ) {
		$v = GFFormsModel::get_parameter_value( $field->inputName, $field_values, $field );
		if ( '' !== $v && null !== $v && array() !== $v ) {
			return is_array( $v ) ? array_map( 'strval', $v ) : (string) $v;
		}
	}
	$default = (string) $field->defaultValue;
	return '' !== $default ? GFCommon::replace_variables_prepopulate( $default ) : '';
}

/* ---------------------------------------------------------------------------
 * Submission endpoint → GFAPI::submit_form().
 * ------------------------------------------------------------------------ */

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'dns-v4/v1',
			'/gf/(?P<id>\d+)',
			array(
				'methods'             => 'POST',
				'callback'            => 'dns_v4_gf_rest_submit',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Submit a natively rendered form through Gravity Forms.
 *
 * @param WP_REST_Request $req Request.
 * @return WP_REST_Response|WP_Error
 */
function dns_v4_gf_rest_submit( WP_REST_Request $req ) {
	$form_id = absint( $req['id'] );
	$form    = GFAPI::get_form( $form_id );
	// Judge the form as the visitor saw it: add-ons change it before it is drawn (e.g. a reCAPTCHA
	// v2 field without keys is taken out), and the check must match the one in dns_v4_gf_render().
	$shown = $form ? gf_apply_filters( array( 'gform_pre_render', $form_id ), $form, false, array() ) : $form;
	if ( ! $form || empty( $form['is_active'] ) || ! empty( $form['is_trash'] ) || dns_v4_gf_unsupported_reason( $shown ) ) {
		return new WP_Error( 'dns_v4_gf_form', __( 'This form is not available.', 'dns-theme-v4' ), array( 'status' => 404 ) );
	}

	// Plain forms are sent as JSON; forms with a file go as multipart (the files ride along).
	$ctype     = $req->get_content_type();
	$multipart = ! empty( $ctype['value'] ) && 0 === strpos( strtolower( (string) $ctype['value'] ), 'multipart/' );
	$body      = $multipart ? $req->get_body_params() : $req->get_json_params();
	if ( ! is_array( $body ) ) {
		$body = array();
	}
	if ( ! empty( $body['dns_v4_hp'] ) ) {
		// Honeypot tripped: pretend success.
		return rest_ensure_response( array( 'is_valid' => true, 'confirmation' => array( 'type' => 'message', 'message' => '' ) ) );
	}
	$ip  = dns_v4_client_ip();
	$key = 'dns_v4_gfrl_' . md5( $ip );
	if ( (int) get_transient( $key ) >= 8 ) {
		return new WP_Error( 'dns_v4_rate', __( 'Too many requests. Please call us instead.', 'dns-theme-v4' ), array( 'status' => 429 ) );
	}
	set_transient( $key, (int) get_transient( $key ) + 1, 10 * MINUTE_IN_SECONDS );

	// Only pass inputs that belong to this form (input_12, input_43_2…).
	$sent   = $multipart ? $body : (array) ( isset( $body['values'] ) ? $body['values'] : array() );
	$values = array();
	foreach ( $sent as $name => $v ) {
		if ( preg_match( '/^input_\d+(_\d+)?$/', (string) $name ) ) {
			$values[ $name ] = is_array( $v ) ? array_map( 'sanitize_textarea_field', array_map( 'strval', array_filter( $v, 'is_scalar' ) ) ) : sanitize_textarea_field( (string) $v );
		}
	}
	// The posted values travel in $values only (merged again by Gravity Forms); files keep their $_FILES entry.
	$_POST = array();
	// CAPTCHA tokens go where Gravity Forms and its add-ons read them.
	if ( function_exists( 'dns_v4_gf_captcha_to_post' ) ) {
		dns_v4_gf_captcha_to_post( $form, $body );
	}
	$upload_error = dns_v4_gf_prepare_uploads( $form );
	if ( is_wp_error( $upload_error ) ) {
		return rest_ensure_response( array( 'is_valid' => false, 'messages' => array( (string) $upload_error->get_error_data() => $upload_error->get_error_message() ) ) );
	}

	// Count pages so the final page is the "source" — on the last page
	// Gravity Forms validates fields from every page.
	$pages = 1;
	foreach ( $form['fields'] as $f ) {
		if ( 'page' === $f->type ) {
			++$pages;
		}
	}

	// Make {embed_url} and similar merge tags resolve to the page the visitor was on.
	$page = esc_url_raw( isset( $body['page'] ) ? (string) $body['page'] : '' );
	// Same site only: compare the host, not the start of the text (https://site.com.evil.com).
	$page_host = $page ? wp_parse_url( $page, PHP_URL_HOST ) : '';
	$home_host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! $page_host || strtolower( (string) $page_host ) !== strtolower( (string) $home_host ) ) {
		$page = '';
	}
	if ( $page ) {
		$parts                  = wp_parse_url( $page );
		$_SERVER['REQUEST_URI'] = ( isset( $parts['path'] ) ? $parts['path'] : '/' ) . ( isset( $parts['query'] ) ? '?' . $parts['query'] : '' );
	}

	$result = GFAPI::submit_form( $form_id, $values, array(), 0, $pages );
	if ( is_wp_error( $result ) ) {
		return new WP_Error( 'dns_v4_gf_submit', $result->get_error_message(), array( 'status' => 500 ) );
	}

	if ( empty( $result['is_valid'] ) ) {
		$messages = array();
		foreach ( (array) $result['validation_messages'] as $fid => $msg ) {
			$messages[ (string) $fid ] = wp_strip_all_tags( $msg );
		}
		// A message for the whole form (e.g. "The reCAPTCHA response was missing or invalid.").
		$form_error = isset( GFFormDisplay::$submission[ $form_id ]['form_level_error'] ) ? wp_strip_all_tags( (string) GFFormDisplay::$submission[ $form_id ]['form_level_error'] ) : '';
		return rest_ensure_response( array( 'is_valid' => false, 'messages' => $messages, 'message' => $form_error ) );
	}

	if ( ! empty( $result['entry_id'] ) && $page ) {
		GFAPI::update_entry_property( $result['entry_id'], 'source_url', $page );
	}

	$confirmation = array( 'type' => 'message', 'message' => '' );
	if ( ! empty( $result['confirmation_redirect'] ) ) {
		$confirmation = array( 'type' => 'redirect', 'url' => esc_url_raw( $result['confirmation_redirect'] ) );
	} elseif ( ! empty( $result['confirmation_message'] ) ) {
		$confirmation['message'] = wp_kses_post( preg_replace( '#<script\b[^>]*>.*?</script>#is', '', $result['confirmation_message'] ) );
	}
	if ( 'message' === $confirmation['type'] && '' === trim( wp_strip_all_tags( $confirmation['message'] ) ) ) {
		// e.g. a "page" confirmation pointing at a page that no longer exists.
		$confirmation['message'] = '<p>' . esc_html__( 'Thank you! We’ll be in touch soon.', 'dns-theme-v4' ) . '</p>';
	}
	return rest_ensure_response( array( 'is_valid' => true, 'confirmation' => $confirmation ) );
}

/**
 * Several files in one upload field. Gravity Forms' own page sends them one at a
 * time in the background; here they arrive together with the form, so each one is
 * checked (type, size, count) and put where Gravity Forms looks for finished
 * background uploads. Single-file fields need nothing: Gravity Forms reads $_FILES.
 *
 * @param array $form Form.
 * @return true|WP_Error WP_Error carries the field id as its data.
 */
function dns_v4_gf_prepare_uploads( $form ) {
	$uploaded = array();
	$uid      = wp_generate_password( 13, false, false );
	foreach ( $form['fields'] as $field ) {
		if ( 'fileupload' !== dns_v4_gf_effective_type( $field ) || empty( $field->multipleFiles ) ) {
			continue;
		}
		$key = 'gfn_files_' . (int) $field->id;
		if ( empty( $_FILES[ $key ]['name'] ) || ! is_array( $_FILES[ $key ]['name'] ) ) {
			continue;
		}
		$f       = $_FILES[ $key ]; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- public form endpoint, bot-protected above.
		$allowed = ! empty( $field->allowedExtensions ) ? GFCommon::clean_extensions( explode( ',', strtolower( (string) $field->allowedExtensions ) ) ) : array();
		$max     = ! empty( $field->maxFileSize ) ? (float) $field->maxFileSize * 1048576 : wp_max_upload_size();
		$count   = 0;
		$dir     = GFFormsModel::get_upload_path( (int) $form['id'] ) . '/tmp/';
		wp_mkdir_p( $dir );
		GFCommon::recursive_add_index_file( $dir );
		foreach ( $f['name'] as $i => $name ) {
			if ( '' === (string) $name || UPLOAD_ERR_NO_FILE === (int) $f['error'][ $i ] ) {
				continue;
			}
			++$count;
			$name = sanitize_file_name( wp_basename( (string) $name ) );
			if ( UPLOAD_ERR_OK !== (int) $f['error'][ $i ] || ! is_uploaded_file( $f['tmp_name'][ $i ] ) ) {
				return new WP_Error( 'dns_v4_gf_upload', __( 'The file could not be uploaded.', 'dns-theme-v4' ), (string) $field->id );
			}
			if ( ! empty( $field->maxFiles ) && $count > (int) $field->maxFiles ) {
				/* translators: %d: number of files */
				return new WP_Error( 'dns_v4_gf_upload', sprintf( __( 'You can upload up to %d files.', 'dns-theme-v4' ), (int) $field->maxFiles ), (string) $field->id );
			}
			if ( (float) $f['size'][ $i ] > $max ) {
				return new WP_Error( 'dns_v4_gf_upload', __( 'The file is too big.', 'dns-theme-v4' ), (string) $field->id );
			}
			if ( GFCommon::file_name_has_disallowed_extension( $name ) || ( $allowed && ! GFCommon::match_file_extension( $name, $allowed ) ) ) {
				return new WP_Error( 'dns_v4_gf_upload', __( 'This file type is not allowed.', 'dns-theme-v4' ), (string) $field->id );
			}
			$valid = GFCommon::check_type_and_ext( array( 'name' => $name, 'tmp_name' => $f['tmp_name'][ $i ] ), $name );
			if ( is_wp_error( $valid ) ) {
				return new WP_Error( 'dns_v4_gf_upload', $valid->get_error_message(), (string) $field->id );
			}
			$temp = sanitize_file_name( $uid . '_input_' . (int) $field->id . '_' . GFCommon::random_str( 16 ) . '_' . $name );
			if ( ! move_uploaded_file( $f['tmp_name'][ $i ], $dir . $temp ) ) {
				return new WP_Error( 'dns_v4_gf_upload', __( 'The file could not be uploaded.', 'dns-theme-v4' ), (string) $field->id );
			}
			$entry = array( 'temp_filename' => $temp, 'uploaded_filename' => $name );
			// Newer Gravity Forms signs each finished upload; the signing method is private, so it is called by reflection.
			if ( method_exists( 'GF_Field_FileUpload', 'get_tmp_file_hash' ) ) {
				$sign = new ReflectionMethod( 'GF_Field_FileUpload', 'get_tmp_file_hash' );
				$sign->setAccessible( true );
				$entry['hash'] = $sign->invoke( null, $temp, $name );
			}
			$uploaded[ 'input_' . (int) $field->id ][] = $entry;
		}
	}
	if ( $uploaded ) {
		$_POST['gform_uploaded_files'] = wp_json_encode( $uploaded );
		$_POST['gform_unique_id']      = $uid;
	}
	return true;
}

/* ---------------------------------------------------------------------------
 * Assets: keep Gravity Forms' jQuery scripts and theme CSS off the page unless
 * a fallback (non-native) form actually rendered.
 * ------------------------------------------------------------------------ */

/**
 * Remove Gravity Forms front-end scripts/styles. This runs twice: in the head (before
 * the page's forms are drawn) and in the footer. When a form on the page fell back to
 * Gravity Forms' own output after the first run, what the first run removed is put back:
 * add-ons enqueue some scripts once per page rather than per form (the reCAPTCHA add-on's
 * Google script and token code), and the fallback form needs them.
 */
function dns_v4_gf_dequeue_assets() {
	static $removed = array(
		'script' => array(),
		'style'  => array(),
	);
	if ( is_admin() || ! dns_v4_opt( 'gf_native' ) ) {
		return;
	}
	if ( dns_v4_gf_fallback_used() ) {
		foreach ( $removed['script'] as $handle ) {
			wp_enqueue_script( $handle );
		}
		foreach ( $removed['style'] as $handle ) {
			wp_enqueue_style( $handle );
		}
		$removed = array(
			'script' => array(),
			'style'  => array(),
		);
		return;
	}
	foreach ( array( wp_scripts(), wp_styles() ) as $deps ) {
		foreach ( (array) $deps->queue as $handle ) {
			if ( 0 === strpos( $handle, 'gform_' ) || 0 === strpos( $handle, 'gforms_' ) || 0 === strpos( $handle, 'gravity_forms' ) || 0 === strpos( $handle, 'gravityforms' ) ) {
				if ( $deps instanceof WP_Scripts ) {
					wp_dequeue_script( $handle );
					$removed['script'][] = $handle;
				} else {
					wp_dequeue_style( $handle );
					$removed['style'][] = $handle;
				}
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'dns_v4_gf_dequeue_assets', 999 );
add_action( 'wp_print_footer_scripts', 'dns_v4_gf_dequeue_assets', 1 );

// Gravity Forms' "disable CSS" switch for natively rendered pages.
add_filter(
	'gform_disable_css',
	function ( $disable ) {
		return ( dns_v4_opt( 'gf_native' ) && ! dns_v4_gf_fallback_used() ) ? true : $disable;
	}
);

/* ---------------------------------------------------------------------------
 * Page URL: every form records the page it was filled in on, as a hidden
 * "Page URL" field. It shows in the entry, the entries list, exports, {all_fields}
 * in notification emails and add-on feeds.
 * ------------------------------------------------------------------------ */

/**
 * Dynamic population names that mean "the page URL". current_page_url is the
 * one the theme adds; the others are honoured on fields made by hand.
 *
 * @return string[]
 */
function dns_v4_gf_page_url_names() {
	return array( 'current_page_url', 'page_url', 'embed_url', 'source_url' );
}

/**
 * Whether a field is a Page URL field.
 *
 * @param GF_Field $field Field.
 * @return bool
 */
function dns_v4_gf_is_page_url_field( $field ) {
	return is_object( $field ) && in_array( strtolower( (string) $field->inputName ), dns_v4_gf_page_url_names(), true );
}

/**
 * Add the hidden Page URL field to a form once, and save it in the form.
 *
 * The form is marked (dns_v4_page_url) when the field is added, so an
 * administrator who deletes the field in the form editor doesn't get it back.
 * Forms that already have one (e.g. the field the previous theme added) are only
 * marked.
 *
 * @param array $form Form.
 * @return array Form, with the field when it was added.
 */
function dns_v4_gf_ensure_page_url_field( $form ) {
	if ( ! is_array( $form ) || empty( $form['id'] ) || ! empty( $form['dns_v4_page_url'] ) || ! isset( $form['fields'] ) || ! is_array( $form['fields'] ) ) {
		return $form;
	}
	$has = false;
	foreach ( $form['fields'] as $field ) {
		if ( dns_v4_gf_is_page_url_field( $field ) ) {
			$has = true;
			break;
		}
	}
	if ( ! $has ) {
		array_unshift(
			$form['fields'],
			GF_Fields::create(
				array(
					'type'              => 'hidden',
					'id'                => GFFormsModel::get_next_field_id( $form['fields'] ),
					'formId'            => (int) $form['id'],
					'label'             => __( 'Page URL', 'dns-theme-v4' ),
					'inputName'         => 'current_page_url',
					'allowsPrepopulate' => true,
				)
			)
		);
	}
	$form['dns_v4_page_url'] = 1;
	GFAPI::update_form( $form );
	return $form;
}

// Existing forms get the field the first time they're shown (native or
// Gravity Forms' own rendering); new forms as soon as they're saved.
add_filter( 'gform_pre_render', 'dns_v4_gf_ensure_page_url_field', 1 );

add_action(
	'gform_after_save_form',
	function ( $form ) {
		static $running = false;
		if ( $running ) {
			return;
		}
		$running = true;
		dns_v4_gf_ensure_page_url_field( GFAPI::get_form( (int) $form['id'] ) );
		$running = false;
	}
);

/**
 * Hosts that count as this website (all WPML language domains included).
 *
 * @return string[]
 */
function dns_v4_gf_site_hosts() {
	static $hosts = null;
	if ( null !== $hosts ) {
		return $hosts;
	}
	$urls = array( home_url( '/' ), site_url( '/' ) );
	foreach ( (array) apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) ) as $lang ) {
		if ( ! empty( $lang['url'] ) ) {
			$urls[] = $lang['url'];
		}
	}
	$hosts = array();
	foreach ( $urls as $url ) {
		$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
		if ( $host ) {
			$hosts[] = preg_replace( '/^www\./', '', $host );
		}
	}
	$hosts = array_values( array_unique( $hosts ) );
	return $hosts;
}

/**
 * Clean a page URL for the entry: only pages of this website (never wp-admin,
 * admin-ajax or the REST API), without #fragment and ad-tracking parameters.
 * Meaningful query parameters (e.g. ?model=…) are kept.
 *
 * @param string $url URL.
 * @return string Clean URL, or '' when it isn't a page of this site.
 */
function dns_v4_gf_clean_page_url( $url ) {
	$url   = trim( (string) $url );
	$parts = wp_parse_url( $url );
	if ( '' === $url || empty( $parts['host'] ) || empty( $parts['scheme'] ) || ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
		return '';
	}
	if ( ! in_array( preg_replace( '/^www\./', '', strtolower( $parts['host'] ) ), dns_v4_gf_site_hosts(), true ) ) {
		return '';
	}
	$path = isset( $parts['path'] ) ? $parts['path'] : '/';
	if ( preg_match( '#/(wp-admin|wp-json|wp-login\.php|xmlrpc\.php)(/|$)#', $path ) ) {
		return '';
	}
	$query = array();
	if ( ! empty( $parts['query'] ) ) {
		wp_parse_str( $parts['query'], $query );
		foreach ( array_keys( $query ) as $key ) {
			if ( 0 === strpos( $key, 'utm_' ) || in_array( $key, array( 'gclid', 'gbraid', 'wbraid', 'dclid', 'fbclid', 'msclkid', 'ttclid', 'twclid', 'li_fat_id', 'mc_cid', 'mc_eid', '_ga', '_gl', '_ke', 'srsltid', 'rest_route' ), true ) ) {
				unset( $query[ $key ] );
			}
		}
	}
	$clean = $parts['scheme'] . '://' . $parts['host'] . ( isset( $parts['port'] ) ? ':' . $parts['port'] : '' ) . $path;
	if ( $query ) {
		$clean = add_query_arg( rawurlencode_deep( $query ), $clean );
	}
	return esc_url_raw( $clean );
}

// Fill the field while the page is drawn (Gravity Forms' own rendering and the
// theme's). Inside AJAX / REST the request URL isn't the page, so it's left
// empty there; the browser fills it (native forms) or it's worked out on save.
foreach ( dns_v4_gf_page_url_names() as $dns_v4_name ) {
	add_filter(
		'gform_field_value_' . $dns_v4_name,
		function ( $value ) {
			if ( '' !== (string) $value || is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || empty( $_SERVER['REQUEST_URI'] ) || empty( $_SERVER['HTTP_HOST'] ) ) {
				return $value;
			}
			// The host is checked against the site's own domains in dns_v4_gf_clean_page_url().
			return dns_v4_gf_clean_page_url( ( is_ssl() ? 'https://' : 'http://' ) . wp_unslash( $_SERVER['HTTP_HOST'] ) . wp_unslash( $_SERVER['REQUEST_URI'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		}
	);
}
unset( $dns_v4_name );

// What gets saved is checked on the server: a URL of this website only. A
// missing or foreign value (a spammer could post a phishing link that then shows
// in the notification email) is replaced with the page Gravity Forms recorded,
// or the page the visitor came from.
add_filter(
	'gform_save_field_value',
	function ( $value, $entry, $field ) {
		if ( ! dns_v4_gf_is_page_url_field( $field ) || is_array( $value ) ) {
			return $value;
		}
		$candidates = array( $value, isset( $entry['source_url'] ) ? $entry['source_url'] : '', wp_get_referer() );
		foreach ( $candidates as $candidate ) {
			$clean = dns_v4_gf_clean_page_url( (string) $candidate );
			if ( '' !== $clean ) {
				return $clean;
			}
		}
		return '';
	},
	10,
	3
);
