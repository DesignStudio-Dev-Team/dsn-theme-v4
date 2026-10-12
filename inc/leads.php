<?php
/**
 * Leads inbox: every quote request, quiz result and exit-offer signup is
 * saved as a private `lumina_lead` post, emailed to the sales team and
 * optionally forwarded to a CRM webhook.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lead fields (key => label).
 *
 * @return array
 */
function lumina_lead_fields() {
	return array(
		'name'     => __( 'Name', 'lumina' ),
		'email'    => __( 'Email', 'lumina' ),
		'phone'    => __( 'Phone', 'lumina' ),
		'zip'      => __( 'ZIP', 'lumina' ),
		'interest' => __( 'Interest', 'lumina' ),
		'product'  => __( 'Product', 'lumina' ),
		'timeline' => __( 'Timeline', 'lumina' ),
		'message'  => __( 'Message', 'lumina' ),
		'quiz'     => __( 'Quiz answers', 'lumina' ),
		'source'   => __( 'Form', 'lumina' ),
		'language' => __( 'Language', 'lumina' ),
		'page'     => __( 'Page', 'lumina' ),
		'utm'      => __( 'Campaign', 'lumina' ),
		'referrer' => __( 'Referrer', 'lumina' ),
	);
}

add_action(
	'init',
	function () {
		register_post_type(
			'lumina_lead',
			array(
				'labels'          => array(
					'name'          => __( 'Leads', 'lumina' ),
					'singular_name' => __( 'Lead', 'lumina' ),
					'all_items'     => __( 'All Leads', 'lumina' ),
					'edit_item'     => __( 'Lead details', 'lumina' ),
					'search_items'  => __( 'Search leads', 'lumina' ),
					'not_found'     => __( 'No leads yet — they’ll appear here as soon as visitors request a quote.', 'lumina' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_position'   => 3,
				'menu_icon'       => 'dashicons-megaphone',
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}
);

/**
 * Store a lead and notify.
 *
 * @param array $data Sanitized data.
 * @return int|WP_Error Post ID.
 */
function lumina_save_lead( $data ) {
	$title = trim( $data['name'] . ' — ' . ( $data['product'] ? $data['product'] : ( $data['interest'] ? $data['interest'] : ucfirst( $data['source'] ) ) ), ' —' );
	$id    = wp_insert_post(
		array(
			'post_type'   => 'lumina_lead',
			'post_status' => 'publish',
			'post_title'  => $title ? $title : __( 'New lead', 'lumina' ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return $id;
	}
	foreach ( $data as $k => $v ) {
		update_post_meta( $id, '_lead_' . $k, $v );
	}
	update_post_meta( $id, '_lead_status', 'new' );

	// Email + CRM hand-off run after the visitor's response is sent (where the
	// server supports it), so a slow mail server never slows the form down.
	add_action(
		'shutdown',
		function () use ( $id, $data ) {
			if ( function_exists( 'fastcgi_finish_request' ) ) {
				fastcgi_finish_request();
			}
			lumina_notify_lead( $id, $data );
			lumina_send_webhook( $id, $data );
		}
	);

	do_action( 'lumina_lead_saved', $id, $data );
	return $id;
}

/**
 * POST the lead as JSON to the configured CRM webhook.
 *
 * @param int   $id   Lead ID.
 * @param array $data Data.
 */
function lumina_send_webhook( $id, $data ) {
	$hook = lumina_opt( 'lead_webhook' );
	if ( ! $hook || ! wp_http_validate_url( $hook ) ) {
		return;
	}
	wp_remote_post(
		$hook,
		array(
			'timeout' => 5,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( array_merge( $data, array( 'id' => $id, 'site' => home_url(), 'created' => current_time( 'c' ) ) ) ),
		)
	);
}

/**
 * Display name of a lead's language code.
 *
 * @param string $code Language code.
 * @return string
 */
function lumina_lead_language( $code ) {
	$langs = lumina_languages();
	return isset( $langs[ $code ] ) ? $langs[ $code ]['name'] : $code;
}

/**
 * Email the sales team — each recipient in their own profile language when
 * they have a user account, otherwise in the site's default language.
 *
 * @param int   $id   Lead ID.
 * @param array $data Data.
 */
function lumina_notify_lead( $id, $data ) {
	$to = array_filter( array_map( 'trim', explode( ',', (string) lumina_opt( 'lead_email_to' ) ) ), 'is_email' );
	if ( ! $to ) {
		return;
	}
	$by_locale = array();
	foreach ( $to as $email ) {
		$user                   = get_user_by( 'email', $email );
		$locale                 = $user ? get_user_locale( $user ) : lumina_default_locale();
		$by_locale[ $locale ][] = $email;
	}
	foreach ( $by_locale as $locale => $emails ) {
		$switched = switch_to_locale( $locale );
		lumina_send_lead_email( $emails, $id, $data );
		if ( $switched ) {
			restore_previous_locale();
		}
	}
}

/**
 * Build and send the lead alert in the current locale.
 *
 * @param string[] $to   Recipients.
 * @param int      $id   Lead ID.
 * @param array    $data Data.
 */
function lumina_send_lead_email( $to, $id, $data ) {
	if ( ! empty( $data['language'] ) ) {
		$data['language'] = lumina_lead_language( $data['language'] );
	}
	$rows = '';
	foreach ( lumina_lead_fields() as $k => $label ) {
		if ( ! empty( $data[ $k ] ) ) {
			$rows .= '<tr><td style="padding:6px 12px;color:#667;vertical-align:top">' . esc_html( $label ) . '</td><td style="padding:6px 12px;color:#111">' . nl2br( esc_html( $data[ $k ] ) ) . '</td></tr>';
		}
	}
	$subject = sprintf( /* translators: 1: site, 2: lead title */ __( '[%1$s] New lead: %2$s', 'lumina' ), get_bloginfo( 'name' ), get_the_title( $id ) );
	$body    = '<div style="font-family:system-ui,sans-serif"><h2 style="margin:0 0 12px">' . esc_html__( 'New website lead', 'lumina' ) . '</h2><table style="border-collapse:collapse">' . $rows . '</table><p><a href="' . esc_url( admin_url( 'post.php?post=' . $id . '&action=edit' ) ) . '">' . esc_html__( 'Open in Leads inbox', 'lumina' ) . '</a></p></div>';
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( ! empty( $data['email'] ) ) {
		$headers[] = 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>';
	}
	wp_mail( $to, $subject, $body, $headers );
}

/* ---------------------------------------------------------------------------
 * Admin: columns, status, details, export.
 * ------------------------------------------------------------------------ */

/**
 * Status labels.
 *
 * @return array
 */
function lumina_lead_statuses() {
	return array(
		'new'       => __( 'New', 'lumina' ),
		'contacted' => __( 'Contacted', 'lumina' ),
		'quoted'    => __( 'Quoted', 'lumina' ),
		'won'       => __( 'Won', 'lumina' ),
		'lost'      => __( 'Lost', 'lumina' ),
	);
}

add_filter(
	'manage_lumina_lead_posts_columns',
	function () {
		return array(
			'cb'       => '<input type="checkbox" />',
			'title'    => __( 'Lead', 'lumina' ),
			'status'   => __( 'Status', 'lumina' ),
			'contact'  => __( 'Contact', 'lumina' ),
			'interest' => __( 'Interest', 'lumina' ),
			'source'   => __( 'Form / Campaign', 'lumina' ),
			'date'     => __( 'Received', 'lumina' ),
		);
	}
);

add_action(
	'manage_lumina_lead_posts_custom_column',
	function ( $col, $id ) {
		$m = function ( $k ) use ( $id ) {
			return (string) get_post_meta( $id, '_lead_' . $k, true );
		};
		switch ( $col ) {
			case 'status':
				$s = $m( 'status' ) ? $m( 'status' ) : 'new';
				$l = lumina_lead_statuses();
				echo '<span class="lumina-status lumina-status--' . esc_attr( $s ) . '">' . esc_html( isset( $l[ $s ] ) ? $l[ $s ] : $s ) . '</span>';
				break;
			case 'contact':
				if ( $m( 'phone' ) ) {
					echo '<a href="' . esc_url( lumina_tel( $m( 'phone' ) ) ) . '">' . esc_html( $m( 'phone' ) ) . '</a><br>';
				}
				if ( $m( 'email' ) ) {
					echo '<a href="mailto:' . esc_attr( $m( 'email' ) ) . '">' . esc_html( $m( 'email' ) ) . '</a>';
				}
				if ( $m( 'zip' ) ) {
					echo '<br><span style="color:#777">' . esc_html( $m( 'zip' ) ) . '</span>';
				}
				break;
			case 'interest':
				echo esc_html( trim( $m( 'interest' ) . ( $m( 'product' ) ? ' · ' . $m( 'product' ) : '' ), ' ·' ) );
				if ( $m( 'timeline' ) ) {
					echo '<br><span style="color:#777">' . esc_html( $m( 'timeline' ) ) . '</span>';
				}
				break;
			case 'source':
				echo esc_html( ucfirst( $m( 'source' ) ) );
				if ( $m( 'language' ) ) {
					echo ' <span style="color:#777">· ' . esc_html( strtoupper( $m( 'language' ) ) ) . '</span>';
				}
				if ( $m( 'utm' ) ) {
					echo '<br><span style="color:#777">' . esc_html( $m( 'utm' ) ) . '</span>';
				}
				break;
		}
	},
	10,
	2
);

add_action(
	'add_meta_boxes_lumina_lead',
	function () {
		add_meta_box(
			'lumina_lead_details',
			__( 'Lead details', 'lumina' ),
			function ( $post ) {
				wp_nonce_field( 'lumina_lead_status', 'lumina_lead_nonce' );
				$status = get_post_meta( $post->ID, '_lead_status', true );
				echo '<p><label><strong>' . esc_html__( 'Status', 'lumina' ) . '</strong><br><select name="lumina_lead_status">';
				foreach ( lumina_lead_statuses() as $k => $l ) {
					echo '<option value="' . esc_attr( $k ) . '"' . selected( $status, $k, false ) . '>' . esc_html( $l ) . '</option>';
				}
				echo '</select></label></p><table class="widefat striped"><tbody>';
				foreach ( lumina_lead_fields() as $k => $label ) {
					$v = get_post_meta( $post->ID, '_lead_' . $k, true );
					if ( '' === $v ) {
						continue;
					}
					if ( 'email' === $k ) {
						$v = '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
					} elseif ( 'phone' === $k ) {
						$v = '<a href="' . esc_url( lumina_tel( $v ) ) . '">' . esc_html( $v ) . '</a>';
					} elseif ( 'language' === $k ) {
						$v = esc_html( lumina_lead_language( $v ) );
					} elseif ( 'page' === $k || 'referrer' === $k ) {
						$v = '<a href="' . esc_url( $v ) . '" target="_blank" rel="noopener">' . esc_html( $v ) . '</a>';
					} else {
						$v = nl2br( esc_html( $v ) );
					}
					echo '<tr><th style="width:140px">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $v ) . '</td></tr>';
				}
				echo '</tbody></table>';
			},
			'lumina_lead',
			'normal',
			'high'
		);
	}
);

add_action(
	'save_post_lumina_lead',
	function ( $id ) {
		if ( ! isset( $_POST['lumina_lead_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['lumina_lead_nonce'] ), 'lumina_lead_status' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$status = isset( $_POST['lumina_lead_status'] ) ? sanitize_key( $_POST['lumina_lead_status'] ) : 'new';
		if ( isset( lumina_lead_statuses()[ $status ] ) ) {
			update_post_meta( $id, '_lead_status', $status );
		}
	}
);

// Status filter + CSV export button above the list.
add_action(
	'restrict_manage_posts',
	function ( $type ) {
		if ( 'lumina_lead' !== $type ) {
			return;
		}
		$current = isset( $_GET['lead_status'] ) ? sanitize_key( $_GET['lead_status'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="lead_status"><option value="">' . esc_html__( 'All statuses', 'lumina' ) . '</option>';
		foreach ( lumina_lead_statuses() as $k => $l ) {
			echo '<option value="' . esc_attr( $k ) . '"' . selected( $current, $k, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select>';
		echo '<a class="button" style="margin-left:6px" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=lumina_export_leads' ), 'lumina_export' ) ) . '">' . esc_html__( 'Export CSV', 'lumina' ) . '</a>';
	}
);

add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'lumina_lead' === $q->get( 'post_type' ) && ! empty( $_GET['lead_status'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$q->set( 'meta_key', '_lead_status' ); // phpcs:ignore WordPress.DB.SlowDBQuery
			$q->set( 'meta_value', sanitize_key( $_GET['lead_status'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery, WordPress.Security.NonceVerification
		}
	}
);

add_action(
	'admin_post_lumina_export_leads',
	function () {
		if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'lumina_export' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'lumina' ) );
		}
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=leads-' . gmdate( 'Y-m-d' ) . '.csv' );
		$out    = fopen( 'php://output', 'w' );
		$fields = lumina_lead_fields();
		fputcsv( $out, array_merge( array( __( 'Date', 'lumina' ), __( 'Status', 'lumina' ) ), array_values( $fields ) ) );
		$ids = get_posts( array( 'post_type' => 'lumina_lead', 'posts_per_page' => -1, 'fields' => 'ids' ) );
		foreach ( $ids as $id ) {
			$row = array( get_the_date( 'Y-m-d H:i', $id ), get_post_meta( $id, '_lead_status', true ) );
			foreach ( array_keys( $fields ) as $k ) {
				// Neutralize spreadsheet formula injection.
				$row[] = preg_replace( '/^([=+\-@])/', "'$1", (string) get_post_meta( $id, '_lead_' . $k, true ) );
			}
			fputcsv( $out, $row );
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);

// "New" lead count bubble in the admin menu.
add_action(
	'admin_menu',
	function () {
		global $menu;
		$new = get_posts( array( 'post_type' => 'lumina_lead', 'posts_per_page' => 99, 'fields' => 'ids', 'meta_key' => '_lead_status', 'meta_value' => 'new', 'no_found_rows' => true ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( ! $new ) {
			return;
		}
		foreach ( (array) $menu as $i => $item ) {
			if ( 'edit.php?post_type=lumina_lead' === $item[2] ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . count( $new ) . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	},
	99
);

add_action(
	'admin_head',
	function () {
		echo '<style>.lumina-status{display:inline-block;padding:2px 8px;border-radius:99px;font-size:12px;font-weight:600;background:#eef}.lumina-status--new{background:#fde8e1;color:#a2381a}.lumina-status--contacted{background:#e6f0fb;color:#1d4f8a}.lumina-status--quoted{background:#fff4d6;color:#7a5800}.lumina-status--won{background:#dff5e6;color:#17663a}.lumina-status--lost{background:#eee;color:#666}</style>';
	}
);

// Dashboard widget: lead pulse.
add_action(
	'wp_dashboard_setup',
	function () {
		wp_add_dashboard_widget(
			'lumina_leads_widget',
			__( 'Website leads', 'lumina' ),
			function () {
				$count = function ( $days ) {
					$q = new WP_Query( array( 'post_type' => 'lumina_lead', 'posts_per_page' => 1, 'fields' => 'ids', 'date_query' => array( array( 'after' => $days . ' days ago' ) ) ) );
					return (int) $q->found_posts;
				};
				echo '<p style="display:flex;gap:24px;font-size:14px"><span><strong style="font-size:24px;display:block">' . esc_html( $count( 7 ) ) . '</strong>' . esc_html__( 'last 7 days', 'lumina' ) . '</span><span><strong style="font-size:24px;display:block">' . esc_html( $count( 30 ) ) . '</strong>' . esc_html__( 'last 30 days', 'lumina' ) . '</span></p>';
				$recent = get_posts( array( 'post_type' => 'lumina_lead', 'posts_per_page' => 5 ) );
				if ( $recent ) {
					echo '<ul>';
					foreach ( $recent as $p ) {
						echo '<li><a href="' . esc_url( get_edit_post_link( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a> <span style="color:#888">' . esc_html( sprintf( /* translators: %s: time span, e.g. "2 hours" */ __( '%s ago', 'lumina' ), human_time_diff( get_post_time( 'U', true, $p ) ) ) ) . '</span></li>';
					}
					echo '</ul>';
				}
				echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'edit.php?post_type=lumina_lead' ) ) . '">' . esc_html__( 'Open Leads inbox', 'lumina' ) . '</a></p>';
			}
		);
	}
);
