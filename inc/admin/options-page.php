<?php
/**
 * Appearance → DesignStudio v4 Options.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

/**
 * Options schema grouped by tab.
 *
 * @return array
 */
function lumina_options_schema() {
	$c = lumina_choices();
	return array(
		'layouts' => array(
			'label'  => __( 'Layouts', 'lumina' ),
			'fields' => array(
				'header_layout'  => array( 'type' => 'cards', 'label' => __( 'Header', 'lumina' ), 'options' => $c['header_layout'] ),
				'hero_layout'    => array( 'type' => 'cards', 'label' => __( 'Homepage hero', 'lumina' ), 'options' => $c['hero_layout'] ),
				'card_style'     => array( 'type' => 'cards', 'label' => __( 'Product cards', 'lumina' ), 'options' => $c['card_style'] ),
				'shop_layout'    => array( 'type' => 'cards', 'label' => __( 'Shop & category pages', 'lumina' ), 'options' => $c['shop_layout'] ),
				'product_layout' => array( 'type' => 'cards', 'label' => __( 'Product page', 'lumina' ), 'options' => $c['product_layout'] ),
				'footer_layout'  => array( 'type' => 'cards', 'label' => __( 'Footer', 'lumina' ), 'options' => $c['footer_layout'] ),
				'blog_layout'    => array( 'type' => 'cards', 'label' => __( 'Blog', 'lumina' ), 'options' => $c['blog_layout'] ),
				'nav_source'     => array( 'type' => 'select', 'label' => __( 'Main navigation', 'lumina' ), 'options' => $c['nav_source'] ),
				'header_sticky'  => array( 'type' => 'checkbox', 'label' => __( 'Sticky header', 'lumina' ) ),
				'topbar'         => array( 'type' => 'checkbox', 'label' => __( 'Top bar with phone & address', 'lumina' ) ),
				'announcements'  => array( 'type' => 'checkbox', 'label' => __( 'Show promotion bars (uses your existing notification bars)', 'lumina' ) ),
			),
		),
		'design'  => array(
			'label'  => __( 'Design', 'lumina' ),
			'fields' => array(
				'color_mode'    => array( 'type' => 'cards', 'label' => __( 'Color mode', 'lumina' ), 'options' => $c['color_mode'] ),
				'mode_toggle'   => array( 'type' => 'checkbox', 'label' => __( 'Let visitors switch light / dark (sun & moon button, remembered per visitor)', 'lumina' ) ),
				'palette'       => array( 'type' => 'palette', 'label' => __( 'Color palette (each has a matching dark version)', 'lumina' ), 'options' => $c['palette'] ),
				'color_primary' => array( 'type' => 'color', 'label' => __( 'Custom: primary', 'lumina' ) ),
				'color_accent'  => array( 'type' => 'color', 'label' => __( 'Custom: accent (buttons)', 'lumina' ) ),
				'color_ink'     => array( 'type' => 'color', 'label' => __( 'Custom: ink (text & dark sections)', 'lumina' ) ),
				'color_surface' => array( 'type' => 'color', 'label' => __( 'Custom: surface (tinted sections)', 'lumina' ) ),
				'font_pair'     => array( 'type' => 'select', 'label' => __( 'Typography', 'lumina' ), 'options' => $c['font_pair'] ),
				'radius'        => array( 'type' => 'select', 'label' => __( 'Corner style', 'lumina' ), 'options' => $c['radius'] ),
				'logo_id'       => array( 'type' => 'media', 'label' => __( 'Logo', 'lumina' ) ),
				'logo_light_id' => array( 'type' => 'media', 'label' => __( 'Logo for dark backgrounds (optional — otherwise the logo is shown in white)', 'lumina' ) ),
				'logo_height'   => array( 'type' => 'number', 'label' => __( 'Logo height (px)', 'lumina' ) ),
			),
		),
		'home'    => array(
			'label'  => __( 'Homepage', 'lumina' ),
			'fields' => array(
				'home_order'      => array( 'type' => 'sections', 'label' => __( 'Sections — drag order & visibility', 'lumina' ) ),
				'hero_eyebrow'    => array( 'type' => 'text', 'label' => __( 'Hero eyebrow', 'lumina' ) ),
				'hero_title'      => array( 'type' => 'text', 'label' => __( 'Hero headline', 'lumina' ) ),
				'hero_subtitle'   => array( 'type' => 'textarea', 'label' => __( 'Hero subtitle', 'lumina' ) ),
				'hero_cta_text'   => array( 'type' => 'text', 'label' => __( 'Primary button (opens quote form)', 'lumina' ) ),
				'hero_cta2_text'  => array( 'type' => 'text', 'label' => __( 'Secondary button', 'lumina' ) ),
				'hero_cta2_link'  => array( 'type' => 'text', 'label' => __( 'Secondary button link', 'lumina' ) ),
				'hero_media_type' => array( 'type' => 'select', 'label' => __( 'Hero media', 'lumina' ), 'options' => array( 'image' => __( 'Image', 'lumina' ), 'video' => __( 'Video', 'lumina' ) ) ),
				'hero_image'      => array( 'type' => 'media', 'label' => __( 'Hero image (also video poster)', 'lumina' ) ),
				'hero_video'      => array( 'type' => 'media', 'label' => __( 'Hero video', 'lumina' ) ),
				'hero_form_title' => array( 'type' => 'text', 'label' => __( 'Split hero: form title', 'lumina' ) ),
				'hero_form_text'  => array( 'type' => 'text', 'label' => __( 'Split hero: form intro', 'lumina' ) ),
				'hero_slides'     => array( 'type' => 'repeater', 'label' => __( 'Editorial / showcase tiles', 'lumina' ), 'rows' => 4, 'sub' => array( 'image' => 'media', 'title' => 'text', 'link' => 'text' ) ),
				'trust_items'     => array( 'type' => 'repeater', 'label' => __( 'Trust bar', 'lumina' ), 'rows' => 4, 'sub' => array( 'icon' => 'icon', 'text' => 'text' ) ),
				'why_title'       => array( 'type' => 'text', 'label' => __( 'Why us: headline', 'lumina' ) ),
				'why_text'        => array( 'type' => 'textarea', 'label' => __( 'Why us: intro', 'lumina' ) ),
				'why_items'       => array( 'type' => 'repeater', 'label' => __( 'Why us: reasons', 'lumina' ), 'rows' => 4, 'sub' => array( 'icon' => 'icon', 'title' => 'text', 'text' => 'text' ) ),
				'offer_eyebrow'   => array( 'type' => 'text', 'label' => __( 'Offer: eyebrow', 'lumina' ) ),
				'offer_title'     => array( 'type' => 'text', 'label' => __( 'Offer: headline', 'lumina' ) ),
				'offer_text'      => array( 'type' => 'textarea', 'label' => __( 'Offer: text', 'lumina' ) ),
				'offer_end'       => array( 'type' => 'date', 'label' => __( 'Offer: countdown end date (optional)', 'lumina' ) ),
				'offer_image'     => array( 'type' => 'media', 'label' => __( 'Offer: image', 'lumina' ) ),
				'testimonials'    => array( 'type' => 'repeater', 'label' => __( 'Testimonials — replace the samples with your real customer reviews', 'lumina' ), 'rows' => 6, 'sub' => array( 'quote' => 'textarea', 'name' => 'text', 'meta' => 'text' ) ),
				'cta_title'       => array( 'type' => 'text', 'label' => __( 'Final CTA: headline', 'lumina' ) ),
				'cta_text'        => array( 'type' => 'textarea', 'label' => __( 'Final CTA: text', 'lumina' ) ),
			),
		),
		'leads'   => array(
			'label'  => __( 'Lead Generation', 'lumina' ),
			'fields' => array(
				'lead_form_mode'    => array( 'type' => 'select', 'label' => __( 'Quote form', 'lumina' ), 'options' => $c['lead_form_mode'] ),
				'gravity_shortcode' => array( 'type' => 'text', 'label' => __( 'Gravity Forms shortcode (when selected above)', 'lumina' ) ),
				'lead_email_to'     => array( 'type' => 'text', 'label' => __( 'Send lead alerts to (comma-separated emails)', 'lumina' ) ),
				'lead_webhook'      => array( 'type' => 'url', 'label' => __( 'CRM webhook URL (optional — JSON POST for every lead)', 'lumina' ) ),
				'quote_label'       => array( 'type' => 'text', 'label' => __( 'Quote button label', 'lumina' ) ),
				'lead_interests'    => array( 'type' => 'textarea', 'label' => __( 'Interest options (one per line)', 'lumina' ) ),
				'lead_thanks'       => array( 'type' => 'textarea', 'label' => __( 'Thank-you message', 'lumina' ) ),
				'lead_consent'      => array( 'type' => 'text', 'label' => __( 'Consent note under forms', 'lumina' ) ),
				'sticky_mobile_bar' => array( 'type' => 'checkbox', 'label' => __( 'Sticky mobile action bar (Call · Quote · Visit)', 'lumina' ) ),
				'floating_quote'    => array( 'type' => 'checkbox', 'label' => __( 'Floating “Get my price” button on desktop', 'lumina' ) ),
				'exit_popup'        => array( 'type' => 'checkbox', 'label' => __( 'Exit-intent offer popup', 'lumina' ) ),
				'exit_title'        => array( 'type' => 'text', 'label' => __( 'Exit offer: headline', 'lumina' ) ),
				'exit_text'         => array( 'type' => 'textarea', 'label' => __( 'Exit offer: text', 'lumina' ) ),
				'exit_button'       => array( 'type' => 'text', 'label' => __( 'Exit offer: button', 'lumina' ) ),
				'exit_image'        => array( 'type' => 'media', 'label' => __( 'Exit offer: image', 'lumina' ) ),
				'quiz_title'        => array( 'type' => 'text', 'label' => __( 'Hot tub finder: headline', 'lumina' ) ),
				'quiz_text'         => array( 'type' => 'textarea', 'label' => __( 'Hot tub finder: intro', 'lumina' ) ),
				'financing_enabled' => array( 'type' => 'checkbox', 'label' => __( 'Show financing estimates', 'lumina' ) ),
				'financing_title'   => array( 'type' => 'text', 'label' => __( 'Financing: headline', 'lumina' ) ),
				'financing_text'    => array( 'type' => 'textarea', 'label' => __( 'Financing: text', 'lumina' ) ),
				'financing_apr'     => array( 'type' => 'text', 'label' => __( 'Financing APR (%)', 'lumina' ) ),
				'financing_months'  => array( 'type' => 'number', 'label' => __( 'Financing term (months)', 'lumina' ) ),
				'financing_price'   => array( 'type' => 'number', 'label' => __( 'Calculator starting price', 'lumina' ) ),
				'financing_disclaimer' => array( 'type' => 'text', 'label' => __( 'Financing disclaimer', 'lumina' ) ),
			),
		),
		'store'   => array(
			'label'  => __( 'Store', 'lumina' ),
			'fields' => array(
				'quote_unpriced'      => array( 'type' => 'checkbox', 'label' => __( 'Products without a price are sold by quote (show “Get My Price” instead of Add to cart)', 'lumina' ) ),
				'mini_cart'           => array( 'type' => 'checkbox', 'label' => __( 'Slide-out cart drawer', 'lumina' ) ),
				'free_ship_threshold' => array( 'type' => 'number', 'label' => __( 'Free-shipping progress bar threshold ($, 0 = off)', 'lumina' ) ),
				'shop_per_page'       => array( 'type' => 'number', 'label' => __( 'Products per page', 'lumina' ) ),
			),
		),
		'contact' => array(
			'label'  => __( 'Contact', 'lumina' ),
			'fields' => array(
				'phone'            => array( 'type' => 'text', 'label' => __( 'Phone', 'lumina' ) ),
				'email'            => array( 'type' => 'text', 'label' => __( 'Email', 'lumina' ) ),
				'address_line1'    => array( 'type' => 'text', 'label' => __( 'Address line 1', 'lumina' ) ),
				'address_line2'    => array( 'type' => 'text', 'label' => __( 'Address line 2', 'lumina' ) ),
				'map_url'          => array( 'type' => 'url', 'label' => __( 'Directions link (blank = Google Maps search)', 'lumina' ) ),
				'hours'            => array( 'type' => 'textarea', 'label' => __( 'Showroom hours', 'lumina' ) ),
				'footer_tagline'   => array( 'type' => 'textarea', 'label' => __( 'Footer tagline', 'lumina' ) ),
				'social_facebook'  => array( 'type' => 'url', 'label' => 'Facebook' ),
				'social_instagram' => array( 'type' => 'url', 'label' => 'Instagram' ),
				'social_youtube'   => array( 'type' => 'url', 'label' => 'YouTube' ),
				'social_pinterest' => array( 'type' => 'url', 'label' => 'Pinterest' ),
				'social_google'    => array( 'type' => 'url', 'label' => __( 'Google Business', 'lumina' ) ),
			),
		),
	);
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'DesignStudio v4 Options', 'lumina' ), __( 'DesignStudio v4 Options', 'lumina' ), 'edit_theme_options', 'lumina-options', 'lumina_render_options_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting( 'lumina_options', 'lumina_options', array( 'sanitize_callback' => 'lumina_sanitize_options' ) );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'appearance_page_lumina-options' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'lumina-admin-options', LUMINA_URI . '/assets/css/admin-options.css', array(), LUMINA_VERSION );
		wp_enqueue_script( 'lumina-admin', LUMINA_URI . '/assets/js/admin.js', array(), LUMINA_VERSION, true );
	}
);

// Settings link on the Themes screen notice after activation.
add_action(
	'after_switch_theme',
	function () {
		lumina_delete_lang_transient( 'lumina_auto_nav' );
	}
);

/**
 * Sanitize the whole options array.
 *
 * @param array $in Input.
 * @return array
 */
function lumina_sanitize_options( $in ) {
	$in  = is_array( $in ) ? $in : array();
	$out = array();
	foreach ( lumina_options_schema() as $tab ) {
		foreach ( $tab['fields'] as $key => $f ) {
			$raw = isset( $in[ $key ] ) ? $in[ $key ] : null;
			switch ( $f['type'] ) {
				case 'checkbox':
					$out[ $key ] = empty( $raw ) ? 0 : 1;
					break;
				case 'cards':
				case 'select':
				case 'palette':
					$out[ $key ] = ( null !== $raw && isset( $f['options'][ $raw ] ) ) ? $raw : lumina_defaults()[ $key ];
					break;
				case 'number':
				case 'media':
					$out[ $key ] = absint( $raw );
					break;
				case 'color':
					$out[ $key ] = sanitize_hex_color( (string) $raw ) ? sanitize_hex_color( (string) $raw ) : lumina_defaults()[ $key ];
					break;
				case 'url':
					$out[ $key ] = esc_url_raw( (string) $raw );
					break;
				case 'textarea':
					$out[ $key ] = sanitize_textarea_field( (string) $raw );
					break;
				case 'date':
					$out[ $key ] = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $raw ) ? $raw : '';
					break;
				case 'sections':
					$valid               = array_keys( lumina_home_sections() );
					$order               = array_intersect( array_map( 'sanitize_key', explode( ',', (string) $raw ) ), $valid );
					$out['home_order']   = implode( ',', $order );
					$enabled             = isset( $in['home_enabled'] ) ? array_map( 'sanitize_key', (array) $in['home_enabled'] ) : array();
					$out['home_disabled'] = array_values( array_diff( $valid, $enabled ) );
					break;
				case 'repeater':
					$rows = array();
					foreach ( (array) $raw as $row ) {
						$clean = array();
						foreach ( $f['sub'] as $sk => $st ) {
							$v            = isset( $row[ $sk ] ) ? $row[ $sk ] : '';
							$clean[ $sk ] = 'media' === $st ? absint( $v ) : ( 'textarea' === $st ? sanitize_textarea_field( $v ) : sanitize_text_field( $v ) );
						}
						if ( array_filter( $clean ) ) {
							$rows[] = $clean;
						}
					}
					$out[ $key ] = $rows;
					break;
				default:
					$out[ $key ] = sanitize_text_field( (string) $raw );
			}
		}
	}
	// Bust caches that depend on options.
	lumina_delete_lang_transient( 'lumina_auto_nav' );
	return $out;
}

/**
 * Render the options screen.
 */
function lumina_render_options_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$schema = lumina_options_schema();
	$tab    = isset( $_GET['tab'] ) && isset( $schema[ sanitize_key( $_GET['tab'] ) ] ) ? sanitize_key( $_GET['tab'] ) : 'layouts'; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="wrap lumina-admin">
		<header class="lumina-admin__head">
			<div>
				<h1><?php esc_html_e( 'DesignStudio v4 Options', 'lumina' ); ?></h1>
				<p><?php esc_html_e( 'Choose layouts and design, tune lead capture, and manage homepage content. Changes apply instantly across the site.', 'lumina' ); ?></p>
			</div>
			<div class="lumina-admin__links">
				<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=lumina_lead' ) ); ?>"><?php esc_html_e( 'Leads inbox', 'lumina' ); ?></a>
				<a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'View site', 'lumina' ); ?></a>
			</div>
		</header>

		<?php if ( lumina_is_multilingual() ) : ?>
			<?php $lumina_langs = lumina_languages(); ?>
			<div class="notice notice-info inline">
				<p>
					<?php
					printf(
						/* translators: %s: name of the site's default language */
						esc_html__( 'Enter text here in %s, the site’s default language. Translate it in WPML → String Translation (domain “admin_texts_lumina_options”). Sample text you haven’t changed is translated automatically.', 'lumina' ),
						'<strong>' . esc_html( isset( $lumina_langs[ lumina_default_lang() ] ) ? $lumina_langs[ lumina_default_lang() ]['name'] : lumina_default_lang() ) . '</strong>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					);
					?>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpml-string-translation/menu/string-translation.php&context=admin_texts_lumina_options' ) ); ?>"><?php esc_html_e( 'Translate options text', 'lumina' ); ?></a>
				</p>
			</div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'lumina_options' ); ?>
			<nav class="lumina-tabs" role="tablist">
				<?php foreach ( $schema as $key => $t ) : ?>
					<button type="button" role="tab" class="lumina-tab" data-tab="<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo $key === $tab ? 'true' : 'false'; ?>"><?php echo esc_html( $t['label'] ); ?></button>
				<?php endforeach; ?>
			</nav>

			<?php foreach ( $schema as $key => $t ) : ?>
				<section class="lumina-panel" data-panel="<?php echo esc_attr( $key ); ?>" <?php echo $key === $tab ? '' : 'hidden'; ?>>
					<?php
					foreach ( $t['fields'] as $fk => $f ) {
						lumina_render_option_field( $fk, $f );
					}
					?>
				</section>
			<?php endforeach; ?>

			<div class="lumina-save"><?php submit_button( __( 'Save changes', 'lumina' ), 'primary large', 'submit', false ); ?></div>
		</form>
	</div>
	<?php
}

/**
 * Render one option field.
 *
 * @param string $key Key.
 * @param array  $f   Field.
 */
function lumina_render_option_field( $key, $f ) {
	$v    = lumina_opt_source( $key );
	$name = 'lumina_options[' . $key . ']';
	echo '<div class="lumina-field lumina-field--' . esc_attr( $f['type'] ) . '">';
	echo '<div class="lumina-field__label">' . esc_html( $f['label'] ) . '</div><div class="lumina-field__control">';

	switch ( $f['type'] ) {
		case 'cards':
			echo '<div class="lumina-cards">';
			foreach ( $f['options'] as $ok => $ol ) {
				$parts = explode( ' — ', $ol, 2 );
				echo '<label class="lumina-card"><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $ok ) . '"' . checked( $v, $ok, false ) . '>';
				echo '<span class="lumina-card__thumb lumina-thumb--' . esc_attr( $key . '-' . $ok ) . '"><i></i><i></i><i></i><i></i></span>';
				echo '<span class="lumina-card__title">' . esc_html( $parts[0] ) . '</span>';
				if ( isset( $parts[1] ) ) {
					echo '<span class="lumina-card__desc">' . esc_html( $parts[1] ) . '</span>';
				}
				echo '</label>';
			}
			echo '</div>';
			break;

		case 'palette':
			$swatches = array(
				'brand'     => array( lumina_legacy( 'color_primary', '#006a7a' ), lumina_legacy( 'color_accent', '#c1481f' ), lumina_legacy( 'color_footer_bg', '#0f2e33' ), '#f6f4ef' ),
				'midnight'  => array( '#1c3a52', '#c9a45c', '#0b1522', '#f7f4ee' ),
				'coastal'   => array( '#0b6e8f', '#ea6a2a', '#0c1f33', '#f4f8fa' ),
				'evergreen' => array( '#23503f', '#b56a34', '#12231c', '#f4f1ea' ),
				'custom'    => array( lumina_opt_source( 'color_primary' ), lumina_opt_source( 'color_accent' ), lumina_opt_source( 'color_ink' ), lumina_opt_source( 'color_surface' ) ),
			);
			echo '<div class="lumina-cards">';
			foreach ( $f['options'] as $ok => $ol ) {
				$parts = explode( ' — ', $ol, 2 );
				echo '<label class="lumina-card"><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $ok ) . '"' . checked( $v, $ok, false ) . '><span class="lumina-swatches">';
				foreach ( $swatches[ $ok ] as $sw ) {
					echo '<b style="background:' . esc_attr( $sw ) . '"></b>';
				}
				echo '</span><span class="lumina-card__title">' . esc_html( $parts[0] ) . '</span>';
				if ( isset( $parts[1] ) ) {
					echo '<span class="lumina-card__desc">' . esc_html( $parts[1] ) . '</span>';
				}
				echo '</label>';
			}
			echo '</div>';
			break;

		case 'select':
			echo '<select name="' . esc_attr( $name ) . '">';
			foreach ( $f['options'] as $ok => $ol ) {
				echo '<option value="' . esc_attr( $ok ) . '"' . selected( $v, $ok, false ) . '>' . esc_html( $ol ) . '</option>';
			}
			echo '</select>';
			break;

		case 'checkbox':
			echo '<label class="lumina-switch"><input type="checkbox" name="' . esc_attr( $name ) . '" value="1"' . checked( (int) $v, 1, false ) . '><span></span></label>';
			break;

		case 'textarea':
			echo '<textarea name="' . esc_attr( $name ) . '" rows="3" class="large-text">' . esc_textarea( $v ) . '</textarea>';
			break;

		case 'number':
			echo '<input type="number" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="small-text" min="0">';
			break;

		case 'color':
			echo '<input type="color" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '"> <code>' . esc_html( $v ) . '</code>';
			break;

		case 'date':
			echo '<input type="date" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '">';
			break;

		case 'media':
			lumina_admin_media_input( $name, (int) $v );
			break;

		case 'sections':
			$sections = lumina_home_sections();
			$all      = array_keys( $sections );
			$order    = array_values( array_unique( array_merge( array_intersect( array_filter( explode( ',', (string) $v ) ), $all ), $all ) ) );
			$disabled = (array) lumina_opt_source( 'home_disabled' );
			echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( implode( ',', $order ) ) . '" data-sections-input>';
			echo '<ol class="lumina-sections" data-sections>';
			foreach ( $order as $s ) {
				echo '<li draggable="true" data-key="' . esc_attr( $s ) . '"><span class="lumina-sections__grip" aria-hidden="true">⋮⋮</span>';
				echo '<label><input type="checkbox" name="lumina_options[home_enabled][]" value="' . esc_attr( $s ) . '"' . ( in_array( $s, $disabled, true ) ? '' : ' checked' ) . '> ' . esc_html( $sections[ $s ] ) . '</label>';
				echo '<span class="lumina-sections__btns"><button type="button" class="button-link" data-move="-1" aria-label="' . esc_attr__( 'Move up', 'lumina' ) . '">↑</button><button type="button" class="button-link" data-move="1" aria-label="' . esc_attr__( 'Move down', 'lumina' ) . '">↓</button></span></li>';
			}
			echo '</ol>';
			break;

		case 'repeater':
			$rows  = array_values( (array) $v );
			$icons = array_keys( lumina_icon_paths() );
			echo '<div class="lumina-repeater">';
			for ( $i = 0; $i < $f['rows']; $i++ ) {
				$row = isset( $rows[ $i ] ) ? $rows[ $i ] : array();
				echo '<div class="lumina-repeater__row"><span class="lumina-repeater__n">' . esc_html( $i + 1 ) . '</span>';
				foreach ( $f['sub'] as $sk => $st ) {
					$sv    = isset( $row[ $sk ] ) ? $row[ $sk ] : '';
					$sname = $name . '[' . $i . '][' . $sk . ']';
					if ( 'media' === $st ) {
						lumina_admin_media_input( $sname, (int) $sv );
					} elseif ( 'icon' === $st ) {
						echo '<select name="' . esc_attr( $sname ) . '">';
						foreach ( $icons as $ic ) {
							echo '<option' . selected( $sv, $ic, false ) . '>' . esc_html( $ic ) . '</option>';
						}
						echo '</select>';
					} elseif ( 'textarea' === $st ) {
						echo '<textarea name="' . esc_attr( $sname ) . '" rows="2" placeholder="' . esc_attr( $sk ) . '">' . esc_textarea( $sv ) . '</textarea>';
					} else {
						echo '<input type="text" name="' . esc_attr( $sname ) . '" value="' . esc_attr( $sv ) . '" placeholder="' . esc_attr( $sk ) . '">';
					}
				}
				echo '</div>';
			}
			echo '</div>';
			break;

		default:
			echo '<input type="' . ( 'url' === $f['type'] ? 'url' : 'text' ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" class="regular-text">';
	}
	echo '</div></div>';
}

/**
 * Media picker input.
 *
 * @param string $name Field name.
 * @param int    $id   Attachment.
 */
function lumina_admin_media_input( $name, $id ) {
	$url = $id ? wp_get_attachment_image_url( $id, 'thumbnail' ) : '';
	if ( $id && ! $url ) {
		$url = includes_url( 'images/media/video.png' );
	}
	echo '<span class="lumina-media" data-media><input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $id ? $id : '' ) . '" data-media-input>';
	echo '<span class="lumina-media__preview" data-media-preview>' . ( $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '' ) . '</span>';
	echo '<button type="button" class="button" data-media-pick>' . esc_html__( 'Choose', 'lumina' ) . '</button><button type="button" class="button-link" data-media-clear>' . esc_html__( 'Remove', 'lumina' ) . '</button></span>';
}
