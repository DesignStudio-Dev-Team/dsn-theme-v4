<?php
/**
 * WordPress toolbar on the front end: logged-in users can hide it to see
 * the page as visitors do, and bring it back with a small tab at the top.
 *
 * - "Hide toolbar" sits in the toolbar itself (right-hand side).
 * - When hidden, a small chevron tab in the top-right corner shows it again.
 * - The choice is remembered in that browser (localStorage `dns_v4_adminbar`)
 *   and applied before the page paints, so the toolbar never flashes.
 * - The header, mega menus and skip link follow --dns-v4-adminbar, which
 *   drops to 0 while the toolbar is hidden.
 * Behaviour: "Admin toolbar" in assets/js/app.js; styles in assets/src/app.css.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is the toolbar toggle in play on this request (front end, toolbar showing)?
 *
 * @return bool
 */
function dns_v4_adminbar_toggle_on() {
	return ! is_admin() && is_admin_bar_showing();
}

// Before first paint: hide the toolbar if this browser asked for it.
add_action(
	'wp_head',
	function () {
		if ( dns_v4_adminbar_toggle_on() ) {
			echo "<script>try{if(localStorage.getItem('dns_v4_adminbar')==='hidden'){document.documentElement.classList.add('dns-v4-bar-off')}}catch(e){}</script>\n";
		}
	},
	1
);

// "Edit Page" on a landing page that has its own page (the FAQs page and the lists of the content types).
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		if ( is_admin() || ! is_user_logged_in() ) {
			return;
		}
		$id = dns_v4_landing_page_id();
		if ( ! $id || ! current_user_can( 'edit_post', $id ) || ( is_singular() && (int) get_queried_object_id() === $id ) ) {
			return;
		}
		$bar->add_node(
			array(
				'id'    => 'dns-v4-edit-page',
				'title' => __( 'Edit Page', 'dns-theme-v4' ),
				'href'  => get_edit_post_link( $id, '' ),
			)
		);
	},
	81
);

// "Hide toolbar" in the toolbar, next to the user menu.
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		if ( ! dns_v4_adminbar_toggle_on() ) {
			return;
		}
		$bar->add_node(
			array(
				'parent' => 'top-secondary',
				'id'     => 'dns-v4-hide-bar',
				'title'  => '<span class="ab-icon dashicons dashicons-hidden" aria-hidden="true"></span><span class="ab-label">' . esc_html__( 'Hide toolbar', 'dns-theme-v4' ) . '</span>',
				'href'   => '#hide-toolbar',
				'meta'   => array(
					'title' => __( 'Hide the toolbar to see the page as visitors do', 'dns-theme-v4' ),
				),
			)
		);
	},
	999
);

// Keep the item visible on phones, where WordPress hides most toolbar items.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( dns_v4_adminbar_toggle_on() ) {
			wp_add_inline_style( 'admin-bar', '@media screen and (max-width:782px){#wpadminbar li#wp-admin-bar-dns-v4-hide-bar{display:block}#wpadminbar #wp-admin-bar-dns-v4-hide-bar .ab-label{display:none}#wpadminbar #wp-admin-bar-dns-v4-hide-bar>.ab-item{width:52px;text-align:center}#wpadminbar #wp-admin-bar-dns-v4-hide-bar .ab-icon{margin:0;float:none}}#wpadminbar #wp-admin-bar-dns-v4-hide-bar .ab-icon:before{top:2px}' );
		}
	}
);

// The tab that brings the toolbar back (shown only while it's hidden). Printed
// first in the page so keyboard users reach it right away, like the toolbar.
add_action(
	'wp_body_open',
	function () {
		if ( ! dns_v4_adminbar_toggle_on() ) {
			return;
		}
		?>
		<button type="button" class="adminbar-tab" data-adminbar-show title="<?php esc_attr_e( 'Show the WordPress toolbar', 'dns-theme-v4' ); ?>">
			<?php dns_v4_the_icon( 'chevron', 'h-4 w-4 shrink-0' ); ?><span class="adminbar-tab__label" aria-hidden="true"><?php esc_html_e( 'Toolbar', 'dns-theme-v4' ); ?></span><span class="sr-only"><?php esc_html_e( 'Show the WordPress toolbar', 'dns-theme-v4' ); ?></span>
		</button>
		<?php
	},
	1
);
