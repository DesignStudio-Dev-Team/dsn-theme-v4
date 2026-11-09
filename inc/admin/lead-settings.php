<?php
/**
 * Leads → Settings: every lead setting next to the Leads inbox, grouped and
 * explained in plain words, with "All Leads | Settings" tabs on both screens.
 *
 * The values are the same `dns_v4_options` keys as before (the Leads tab of
 * DesignStudio v4 Options, now hidden there). The form only submits this
 * section; dns_v4_sanitize_options() keeps every other setting as saved.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Address of the Leads → Settings screen.
 *
 * @return string
 */
function dns_v4_lead_settings_url() {
	return admin_url( 'edit.php?post_type=dns_v4_lead&page=dns-v4-lead-settings' );
}

/**
 * The settings screen, grouped. Each group: title, one-line explanation,
 * fields (key => label override or ''), and optional "show only when" rules.
 *
 * @return array[]
 */
function dns_v4_lead_settings_groups() {
	$groups = array(
		array(
			'title'  => __( 'Who gets new leads', 'dns-theme-v4' ),
			'desc'   => __( 'Every new lead is saved under All Leads and emailed to these people right away.', 'dns-theme-v4' ),
			'fields' => array(
				'lead_email_to' => __( 'Email new leads to (separate several addresses with commas)', 'dns-theme-v4' ),
				'lead_webhook'  => __( 'Also send each lead to your CRM — webhook address (optional; leave empty if you don’t use one)', 'dns-theme-v4' ),
			),
		),
		array(
			'title'  => __( 'Your quote form', 'dns-theme-v4' ),
			'desc'   => __( 'The form that opens from every “Explore My Options” button.', 'dns-theme-v4' ),
			'fields' => array(
				'lead_form_mode'    => __( 'Which form to use', 'dns-theme-v4' ),
				'gravity_shortcode' => __( 'Gravity Forms shortcode, e.g. [gravityform id="1"]', 'dns-theme-v4' ),
				'quote_label'       => __( 'Button text', 'dns-theme-v4' ),
				'lead_interests'    => __( '“What are you interested in?” choices (one per line)', 'dns-theme-v4' ),
				'lead_thanks'       => __( 'Message shown after sending', 'dns-theme-v4' ),
				'lead_consent'      => __( 'Small print under the form', 'dns-theme-v4' ),
			),
			'when'   => array(
				'gravity_shortcode' => array( 'lead_form_mode', 'gravity' ),
				'lead_interests'    => array( 'lead_form_mode', 'native' ),
				'lead_thanks'       => array( 'lead_form_mode', 'native' ),
				'lead_consent'      => array( 'lead_form_mode', 'native' ),
			),
		),
		array(
			'title'  => __( 'Where visitors find the form', 'dns-theme-v4' ),
			'desc'   => __( 'Extra buttons and a popup that open the quote form.', 'dns-theme-v4' ),
			'fields' => array(
				'floating_quote'    => __( 'Floating “Explore My Options” button (computers)', 'dns-theme-v4' ),
				'sticky_mobile_bar' => __( 'Bar at the bottom of phones: Call · Quote · Visit', 'dns-theme-v4' ),
				'exit_popup'        => __( 'Special-offer popup when a visitor is about to leave', 'dns-theme-v4' ),
				'exit_title'        => __( 'Popup headline', 'dns-theme-v4' ),
				'exit_text'         => __( 'Popup text', 'dns-theme-v4' ),
				'exit_button'       => __( 'Popup button', 'dns-theme-v4' ),
				'exit_image'        => __( 'Popup image', 'dns-theme-v4' ),
			),
			'when'   => array(
				'exit_title'  => array( 'exit_popup', '1' ),
				'exit_text'   => array( 'exit_popup', '1' ),
				'exit_button' => array( 'exit_popup', '1' ),
				'exit_image'  => array( 'exit_popup', '1' ),
			),
		),
		array(
			'title'  => __( 'Hot Tub Finder quiz', 'dns-theme-v4' ),
			'desc'   => __( 'The short quiz that recommends a hot tub and asks for contact details at the end.', 'dns-theme-v4' ),
			'fields' => array(
				'quiz_title' => __( 'Headline', 'dns-theme-v4' ),
				'quiz_text'  => __( 'Intro text', 'dns-theme-v4' ),
			),
		),
	);
	if ( class_exists( 'GFAPI' ) ) {
		$groups[] = array(
			'title'  => __( 'Gravity Forms', 'dns-theme-v4' ),
			'desc'   => __( 'Leave this on unless a Gravity Form looks or works wrong on the website.', 'dns-theme-v4' ),
			'fields' => array(
				'gf_native' => __( 'Show Gravity Forms in the website’s own style (faster pages; their leads also appear under All Leads)', 'dns-theme-v4' ),
			),
		);
	}
	return $groups;
}

// ── Menu ─────────────────────────────────────────────────────────────────────

add_action(
	'admin_menu',
	function () {
		$GLOBALS['dns_v4_lead_settings_hook'] = add_submenu_page( 'edit.php?post_type=dns_v4_lead', __( 'Lead settings', 'dns-theme-v4' ), __( 'Settings', 'dns-theme-v4' ), 'manage_options', 'dns-v4-lead-settings', 'dns_v4_render_lead_settings' );
	}
);

// The old address (DesignStudio v4 Options → Lead Generation) forwards here.
add_action(
	'admin_init',
	function () {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['page'], $_GET['tab'] ) && 'dns-v4-options' === $_GET['page'] && 'leads' === $_GET['tab'] ) {
			wp_safe_redirect( dns_v4_lead_settings_url() );
			exit;
		}
		// phpcs:enable
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( empty( $GLOBALS['dns_v4_lead_settings_hook'] ) || $GLOBALS['dns_v4_lead_settings_hook'] !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'dns-v4-admin-options', DNS_V4_URI . '/assets/css/admin-options.css', array(), (string) filemtime( DNS_V4_DIR . '/assets/css/admin-options.css' ) );
		wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
	}
);

/**
 * "All Leads | Settings" tabs.
 *
 * @param string $current 'inbox' or 'settings'.
 * @return void
 */
function dns_v4_lead_tabs( $current ) {
	$tabs = array( 'inbox' => array( __( 'All Leads', 'dns-theme-v4' ), admin_url( 'edit.php?post_type=dns_v4_lead' ) ) );
	if ( current_user_can( 'manage_options' ) ) {
		$tabs['settings'] = array( __( 'Settings', 'dns-theme-v4' ), dns_v4_lead_settings_url() );
	}
	if ( count( $tabs ) < 2 ) {
		return;
	}
	echo '<nav class="nav-tab-wrapper" style="margin:8px 0 16px">';
	foreach ( $tabs as $key => $tab ) {
		echo '<a class="nav-tab' . ( $key === $current ? ' nav-tab-active' : '' ) . '" href="' . esc_url( $tab[1] ) . '"' . ( $key === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $tab[0] ) . '</a>';
	}
	echo '</nav>';
}

// Tabs above the inbox (before the "what are Leads?" note).
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( $screen && 'edit-dns_v4_lead' === $screen->id ) {
			dns_v4_lead_tabs( 'inbox' );
		}
	},
	1
);

// ── Screen ───────────────────────────────────────────────────────────────────

/**
 * Render Leads → Settings.
 *
 * @return void
 */
function dns_v4_render_lead_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$schema = dns_v4_options_schema();
	$fields = $schema['leads']['fields'];
	?>
	<div class="wrap dns-v4-admin dns-v4-lead-settings">
		<?php dns_v4_lead_tabs( 'settings' ); // Above the title, as on All Leads. ?>
		<h1><?php esc_html_e( 'Lead settings', 'dns-theme-v4' ); ?></h1>

		<?php if ( isset( $_GET['settings-updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible dns-v4-notice"><p><?php esc_html_e( 'Settings saved.', 'dns-theme-v4' ); ?></p></div>
		<?php endif; ?>
		<?php if ( dns_v4_is_multilingual() ) : ?>
			<div class="notice notice-info inline dns-v4-notice"><p>
				<?php esc_html_e( 'Type texts in the site’s main language.', 'dns-theme-v4' ); ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpml-string-translation/menu/string-translation.php&context=admin_texts_dns_v4_options' ) ); ?>"><?php esc_html_e( 'Translate them', 'dns-theme-v4' ); ?></a>
			</p></div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'dns_v4_options' ); ?>
			<input type="hidden" name="dns_v4_options[_dns_v4_tabs]" value="leads">
			<?php foreach ( dns_v4_lead_settings_groups() as $group ) : ?>
				<section class="dns-v4-panel" style="margin-bottom:20px">
					<div class="dns-v4-section"><h3><?php echo esc_html( $group['title'] ); ?></h3><p><?php echo esc_html( $group['desc'] ); ?></p></div>
					<?php
					foreach ( $group['fields'] as $key => $label ) {
						if ( ! isset( $fields[ $key ] ) ) {
							continue;
						}
						$field = $fields[ $key ];
						if ( '' !== $label ) {
							$field['label'] = $label;
						}
						$when = isset( $group['when'][ $key ] ) ? $group['when'][ $key ] : null;
						echo '<div' . ( $when ? ' data-dns-v4-when="' . esc_attr( $when[0] ) . '" data-dns-v4-is="' . esc_attr( $when[1] ) . '"' : '' ) . '>';
						dns_v4_render_option_field( $key, $field );
						echo '</div>';
					}
					?>
				</section>
			<?php endforeach; ?>
			<div class="dns-v4-save"><?php submit_button( __( 'Save settings', 'dns-theme-v4' ), 'primary large', 'submit', false ); ?></div>
		</form>
	</div>
	<script>
	( function () {
		'use strict';
		// Show a field only while the setting it depends on has the right value.
		const rows = document.querySelectorAll( '[data-dns-v4-when]' );
		const value = ( key ) => {
			const inputs = document.querySelectorAll( '[name="dns_v4_options[' + key + ']"]' );
			let v = '';
			inputs.forEach( ( el ) => {
				if ( 'checkbox' === el.type || 'radio' === el.type ) {
					if ( el.checked ) {
						v = 'checkbox' === el.type ? '1' : el.value;
					}
				} else {
					v = el.value;
				}
			} );
			return v;
		};
		const update = () => rows.forEach( ( row ) => {
			row.hidden = value( row.dataset.dnsV4When ) !== row.dataset.dnsV4Is;
		} );
		document.addEventListener( 'change', update );
		update();
	} )();
	</script>
	<?php
}
