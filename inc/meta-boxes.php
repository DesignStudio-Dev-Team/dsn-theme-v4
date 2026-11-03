<?php
/**
 * Page & product meta boxes.
 *
 * Uses the same meta keys as the site's previous theme (`_dsn_*`) so existing
 * page content (Interest pages, Two Column pages, E-Store, Blog Template,
 * product specs) keeps working and stays editable.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field groups per page template.
 *
 * @return array template => [title, fields[]]
 */
function dns_v4_meta_groups() {
	$align = array( 'left' => __( 'Left', 'dns-theme-v4' ), 'center' => __( 'Center', 'dns-theme-v4' ), 'right' => __( 'Right', 'dns-theme-v4' ) );
	return array(
		'page-templates/split-media-form.php' => array(
			'title'  => __( 'Lead landing page', 'dns-theme-v4' ),
			'fields' => array(
				'_dsn_split_media_type'      => array( 'type' => 'select', 'label' => __( 'Media type', 'dns-theme-v4' ), 'options' => array( 'image' => __( 'Image', 'dns-theme-v4' ), 'video' => __( 'Video', 'dns-theme-v4' ) ) ),
				'_dsn_split_image'           => array( 'type' => 'media', 'label' => __( 'Image', 'dns-theme-v4' ) ),
				'_dsn_split_video'           => array( 'type' => 'media', 'label' => __( 'Video (mp4 / webm)', 'dns-theme-v4' ) ),
				'_dsn_split_logo'            => array( 'type' => 'media', 'label' => __( 'Brand logo over media', 'dns-theme-v4' ) ),
				'_dsn_split_left_text'       => array( 'type' => 'editor', 'label' => __( 'Intro text (under media)', 'dns-theme-v4' ) ),
				'_dsn_split_right_heading'   => array( 'type' => 'text', 'label' => __( 'Form heading', 'dns-theme-v4' ) ),
				'_dsn_split_right_text'      => array( 'type' => 'editor', 'label' => __( 'Form intro', 'dns-theme-v4' ), 'rows' => 5 ),
				'_dsn_split_right_shortcode' => array( 'type' => 'text', 'label' => __( 'Form shortcode (blank = DesignStudio v4 quick form)', 'dns-theme-v4' ) ),
			),
		),
		'page-templates/two-column.php'       => array(
			'title'  => __( 'Two columns', 'dns-theme-v4' ),
			'fields' => array(
				'_dsn_two_col_hide_title'      => array( 'type' => 'checkbox', 'label' => __( 'Hide page title', 'dns-theme-v4' ) ),
				'_dsn_two_col_title_align'     => array( 'type' => 'select', 'label' => __( 'Title alignment', 'dns-theme-v4' ), 'options' => $align ),
				'_dsn_two_col_1_heading'       => array( 'type' => 'text', 'label' => __( 'Left heading', 'dns-theme-v4' ) ),
				'_dsn_two_col_1_heading_align' => array( 'type' => 'select', 'label' => __( 'Left heading alignment', 'dns-theme-v4' ), 'options' => $align ),
				'_dsn_two_col_1_text'          => array( 'type' => 'editor', 'label' => __( 'Left text', 'dns-theme-v4' ) ),
				'_dsn_two_col_1_image'         => array( 'type' => 'media', 'label' => __( 'Left image', 'dns-theme-v4' ) ),
				'_dsn_two_col_2_heading'       => array( 'type' => 'text', 'label' => __( 'Right heading', 'dns-theme-v4' ) ),
				'_dsn_two_col_2_heading_align' => array( 'type' => 'select', 'label' => __( 'Right heading alignment', 'dns-theme-v4' ), 'options' => $align ),
				'_dsn_two_col_2_text'          => array( 'type' => 'editor', 'label' => __( 'Right text', 'dns-theme-v4' ) ),
				'_dsn_two_col_2_image'         => array( 'type' => 'media', 'label' => __( 'Right image', 'dns-theme-v4' ) ),
			),
		),
		'page-templates/shop.php'             => array(
			'title'  => __( 'Store landing', 'dns-theme-v4' ),
			'fields' => array(
				'_dsn_shop_show_categories'  => array( 'type' => 'checkbox', 'label' => __( 'Show category tiles', 'dns-theme-v4' ) ),
				'_dsn_shop_grid_categories'  => array( 'type' => 'cats', 'label' => __( 'Category tiles', 'dns-theme-v4' ) ),
				'_dsn_shop_show_featured'    => array( 'type' => 'checkbox', 'label' => __( 'Show featured products', 'dns-theme-v4' ) ),
				'_dsn_shop_featured_products' => array( 'type' => 'ids', 'label' => __( 'Featured product IDs (comma separated)', 'dns-theme-v4' ) ),
				'_dsn_shop_filter_categories' => array( 'type' => 'cats', 'label' => __( 'Categories listed in the product grid', 'dns-theme-v4' ) ),
				'_dsn_shop_per_page'         => array( 'type' => 'number', 'label' => __( 'Products per page', 'dns-theme-v4' ) ),
			),
		),
		'page-templates/blog-landing.php'     => array(
			'title'  => __( 'Blog landing', 'dns-theme-v4' ),
			'fields' => array(
				'_dsn_blog_landing_intro'    => array( 'type' => 'textarea', 'label' => __( 'Intro text', 'dns-theme-v4' ) ),
				'_dsn_blog_landing_per_page' => array( 'type' => 'number', 'label' => __( 'Posts per page', 'dns-theme-v4' ) ),
			),
		),
		'page-templates/landing.php'          => array(
			'title'  => __( 'Campaign landing page', 'dns-theme-v4' ),
			'fields' => array(
				'_dns_v4_landing_eyebrow'  => array( 'type' => 'text', 'label' => __( 'Eyebrow', 'dns-theme-v4' ) ),
				'_dns_v4_landing_subtitle' => array( 'type' => 'textarea', 'label' => __( 'Subtitle', 'dns-theme-v4' ) ),
				'_dns_v4_landing_image'    => array( 'type' => 'media', 'label' => __( 'Background image', 'dns-theme-v4' ) ),
				'_dns_v4_landing_bullets'  => array( 'type' => 'textarea', 'label' => __( 'Benefit bullets (one per line)', 'dns-theme-v4' ) ),
				'_dns_v4_landing_form'     => array( 'type' => 'text', 'label' => __( 'Form shortcode (blank = DesignStudio v4 quick form)', 'dns-theme-v4' ) ),
			),
		),
		'page-templates/faqs.php'             => array(
			'title'  => __( 'FAQ page texts — blank fields keep the layout’s own text', 'dns-theme-v4' ),
			'fields' => array(
				'_dns_v4_faq_layout'          => array( 'type' => 'select', 'label' => __( 'Layout', 'dns-theme-v4' ), 'options' => array_merge( array( '' => __( 'Site setting (DesignStudio v4 Options → Layouts)', 'dns-theme-v4' ) ), dns_v4_choices()['faq_landing'] ) ),
				'_dns_v4_faq_eyebrow'         => array( 'type' => 'text', 'label' => __( 'Eyebrow (small text above the heading)', 'dns-theme-v4' ) ),
				'_dns_v4_faq_title'           => array( 'type' => 'text', 'label' => __( 'Heading (the main editor above is the intro text under it)', 'dns-theme-v4' ) ),
				'_dns_v4_faq_lines_eyebrow'   => array( 'type' => 'text', 'label' => __( 'Products section: eyebrow', 'dns-theme-v4' ) ),
				'_dns_v4_faq_lines_title'     => array( 'type' => 'text', 'label' => __( 'Products section: heading', 'dns-theme-v4' ) ),
				'_dns_v4_faq_lines_text'      => array( 'type' => 'textarea', 'label' => __( 'Products section: text', 'dns-theme-v4' ) ),
				'_dns_v4_faq_company_eyebrow' => array( 'type' => 'text', 'label' => __( 'Company questions: eyebrow', 'dns-theme-v4' ) ),
				'_dns_v4_faq_company_title'   => array( 'type' => 'text', 'label' => __( 'Company questions: heading', 'dns-theme-v4' ) ),
				'_dns_v4_faq_company_text'    => array( 'type' => 'textarea', 'label' => __( 'Company questions: text', 'dns-theme-v4' ) ),
				'_dns_v4_faq_cta_eyebrow'     => array( 'type' => 'text', 'label' => __( 'Contact band at the bottom: eyebrow (shown on every FAQ page)', 'dns-theme-v4' ) ),
				'_dns_v4_faq_cta_title'       => array( 'type' => 'text', 'label' => __( 'Contact band: heading', 'dns-theme-v4' ) ),
				'_dns_v4_faq_cta_text'        => array( 'type' => 'textarea', 'label' => __( 'Contact band: text', 'dns-theme-v4' ) ),
			),
		),
	);
}

add_action(
	'add_meta_boxes_page',
	function ( $post ) {
		$template = get_page_template_slug( $post );
		$groups   = dns_v4_meta_groups();
		if ( ! isset( $groups[ $template ] ) ) {
			return;
		}
		add_meta_box(
			'dns_v4_template_fields',
			$groups[ $template ]['title'],
			function ( $post ) use ( $groups, $template ) {
				wp_nonce_field( 'dns_v4_meta', 'dns_v4_meta_nonce' );
				echo '<div class="dns-v4-meta">';
				foreach ( $groups[ $template ]['fields'] as $key => $f ) {
					dns_v4_meta_field( $post->ID, $key, $f );
				}
				echo '</div>';
			},
			'page',
			'normal',
			'high'
		);
	}
);

/**
 * Render a single meta field.
 *
 * @param int    $post_id Post.
 * @param string $key     Meta key.
 * @param array  $f       Field.
 */
function dns_v4_meta_field( $post_id, $key, $f ) {
	$v    = get_post_meta( $post_id, $key, true );
	$name = 'dns_v4_meta[' . $key . ']';
	if ( 'editor' === $f['type'] ) {
		echo '<div class="dns-v4-meta__row dns-v4-meta__row--editor"><p><strong>' . esc_html( $f['label'] ) . '</strong></p>';
		wp_editor(
			(string) $v,
			'dns_v4_ed_' . preg_replace( '/[^a-z0-9_]/', '', strtolower( $key ) ),
			array(
				'textarea_name' => $name,
				'textarea_rows' => isset( $f['rows'] ) ? (int) $f['rows'] : 9,
				'media_buttons' => true,
				'wpautop'       => true,
				'tinymce'       => array( 'toolbar1' => 'formatselect,bold,italic,underline,bullist,numlist,blockquote,alignleft,aligncenter,alignright,link,unlink,hr,removeformat,undo,redo', 'toolbar2' => '' ),
				'quicktags'     => true,
			)
		);
		echo '</div>';
		return;
	}
	echo '<p class="dns-v4-meta__row"><label><strong>' . esc_html( $f['label'] ) . '</strong><br>';
	switch ( $f['type'] ) {
		case 'textarea':
			echo '<textarea class="widefat" rows="4" name="' . esc_attr( $name ) . '">' . esc_textarea( $v ) . '</textarea>';
			break;
		case 'select':
			echo '<select name="' . esc_attr( $name ) . '">';
			foreach ( $f['options'] as $ok => $ol ) {
				echo '<option value="' . esc_attr( $ok ) . '"' . selected( $v, $ok, false ) . '>' . esc_html( $ol ) . '</option>';
			}
			echo '</select>';
			break;
		case 'checkbox':
			echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="0"><input type="checkbox" name="' . esc_attr( $name ) . '" value="1"' . checked( $v, '1', false ) . '> ' . esc_html__( 'Enabled', 'dns-theme-v4' );
			break;
		case 'media':
			$url = $v ? wp_get_attachment_url( (int) $v ) : '';
			echo '<span class="dns-v4-media" data-media><input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" data-media-input>';
			echo '<span class="dns-v4-media__preview" data-media-preview>' . ( $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '' ) . '</span>';
			echo '<button type="button" class="button" data-media-pick>' . esc_html__( 'Choose', 'dns-theme-v4' ) . '</button> <button type="button" class="button-link" data-media-clear>' . esc_html__( 'Remove', 'dns-theme-v4' ) . '</button></span>';
			break;
		case 'cats':
			$sel = array_map( 'intval', (array) $v );
			echo '<select multiple size="8" style="min-width:320px" name="' . esc_attr( $name ) . '[]">';
			foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) as $t ) {
				echo '<option value="' . esc_attr( $t->term_id ) . '"' . ( in_array( $t->term_id, $sel, true ) ? ' selected' : '' ) . '>' . esc_html( html_entity_decode( $t->name ) ) . '</option>';
			}
			echo '</select><br><small>' . esc_html__( 'Ctrl/Cmd-click to select several.', 'dns-theme-v4' ) . '</small>';
			break;
		case 'ids':
			echo '<input type="text" class="widefat" name="' . esc_attr( $name ) . '" value="' . esc_attr( implode( ',', array_map( 'intval', (array) $v ) ) ) . '">';
			break;
		case 'number':
			echo '<input type="number" min="1" max="60" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '">';
			break;
		default:
			echo '<input type="text" class="widefat" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '">';
	}
	echo '</label></p>';
}

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['dns_v4_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_meta_nonce'] ), 'dns_v4_meta' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		$post_type = get_post_type( $post_id );
		if ( 'product' === $post_type ) {
			$fields = dns_v4_product_meta_fields();
		} else {
			$groups   = dns_v4_meta_groups();
			$template = get_page_template_slug( $post_id );
			$fields   = isset( $groups[ $template ] ) ? $groups[ $template ]['fields'] : array();
		}
		$in = isset( $_POST['dns_v4_meta'] ) ? wp_unslash( $_POST['dns_v4_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $fields as $key => $f ) {
			$raw = isset( $in[ $key ] ) ? $in[ $key ] : '';
			switch ( $f['type'] ) {
				case 'textarea':
				case 'editor':
					$val = wp_kses_post( $raw );
					break;
				case 'media':
				case 'number':
					$val = absint( $raw );
					break;
				case 'checkbox':
					$val = $raw ? '1' : '0';
					break;
				case 'cats':
					$val = array_values( array_filter( array_map( 'absint', (array) $raw ) ) );
					break;
				case 'ids':
					$val = array_values( array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
					break;
				case 'specs':
					$val = array();
					foreach ( preg_split( '/\r\n|\n/', (string) $raw ) as $line ) {
						$parts = array_map( 'trim', explode( '|', $line, 2 ) );
						if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] ) {
							$val[] = array( 'label' => sanitize_text_field( $parts[0] ), 'value' => sanitize_text_field( $parts[1] ) );
						}
					}
					break;
				default:
					$val = sanitize_text_field( $raw );
			}
			if ( '' === $val || array() === $val ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $val );
			}
		}
	}
);

/**
 * Product fields.
 *
 * @return array
 */
function dns_v4_product_meta_fields() {
	return array(
		'_dsn_product_specs'         => array( 'type' => 'specs', 'label' => __( 'Specifications — one per line as “Label | Value” (e.g. Seats | 7 adults)', 'dns-theme-v4' ) ),
		'_dns_v4_badge'              => array( 'type' => 'text', 'label' => __( 'Card badge (e.g. Best Seller, Floor Model)', 'dns-theme-v4' ) ),
		'_dns_v4_video'              => array( 'type' => 'text', 'label' => __( 'Product video URL (YouTube / mp4)', 'dns-theme-v4' ) ),
		'_dsn_reserve_gf_shortcode'  => array( 'type' => 'text', 'label' => __( 'Custom quote form shortcode for this product (optional)', 'dns-theme-v4' ) ),
	);
}

add_action(
	'add_meta_boxes_product',
	function () {
		add_meta_box(
			'dns_v4_product_fields',
			__( 'DesignStudio v4 — specs & selling', 'dns-theme-v4' ),
			function ( $post ) {
				wp_nonce_field( 'dns_v4_meta', 'dns_v4_meta_nonce' );
				foreach ( dns_v4_product_meta_fields() as $key => $f ) {
					if ( 'specs' === $f['type'] ) {
						$lines = array();
						foreach ( dns_v4_product_specs( $post->ID ) as $row ) {
							$lines[] = $row['label'] . ' | ' . $row['value'];
						}
						echo '<p><label><strong>' . esc_html( $f['label'] ) . '</strong><br><textarea class="widefat" rows="6" name="dns_v4_meta[' . esc_attr( $key ) . ']">' . esc_textarea( implode( "\n", $lines ) ) . '</textarea></label></p>';
						continue;
					}
					dns_v4_meta_field( $post->ID, $key, $f );
				}
			},
			'product',
			'normal',
			'default'
		);
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'dns-v4-admin', DNS_V4_URI . '/assets/js/admin.js', array(), (string) filemtime( DNS_V4_DIR . '/assets/js/admin.js' ), true );
		wp_add_inline_style( 'common', '.dns-v4-meta__row--editor{margin:16px 0}.dns-v4-meta__row--editor p{margin-bottom:6px}.dns-v4-media{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.dns-v4-media__preview img{max-height:60px;max-width:120px;border-radius:4px;display:block}' );
	}
);

// ── Blog posts: author section ────────────────────────────────────────────────

/**
 * Show the author section on this blog post? Follows DesignStudio v4 Options
 * → Layouts → "Show the author on blog posts" unless the post overrides it.
 *
 * @param int|WP_Post|null $post Post.
 * @return bool
 */
function dns_v4_post_show_author( $post = null ) {
	$post = get_post( $post );
	if ( ! $post || ! $post->post_author ) {
		return false;
	}
	$choice = get_post_meta( $post->ID, '_dns_v4_author_display', true );
	if ( 'show' === $choice || 'hide' === $choice ) {
		return 'show' === $choice;
	}
	return (bool) dns_v4_opt( 'blog_author' );
}

add_action(
	'add_meta_boxes_post',
	function () {
		add_meta_box(
			'dns_v4_author_display',
			__( 'Author', 'dns-theme-v4' ),
			function ( $post ) {
				wp_nonce_field( 'dns_v4_author_display', 'dns_v4_author_nonce' );
				$value   = get_post_meta( $post->ID, '_dns_v4_author_display', true );
				$choices = array(
					''     => dns_v4_opt( 'blog_author' ) ? __( 'Site setting (shown)', 'dns-theme-v4' ) : __( 'Site setting (hidden)', 'dns-theme-v4' ),
					'show' => __( 'Show the author', 'dns-theme-v4' ),
					'hide' => __( 'Hide the author', 'dns-theme-v4' ),
				);
				echo '<p><label class="screen-reader-text" for="dns-v4-author-display">' . esc_html__( 'Author section', 'dns-theme-v4' ) . '</label><select id="dns-v4-author-display" class="widefat" name="dns_v4_author_display">';
				foreach ( $choices as $key => $label ) {
					echo '<option value="' . esc_attr( $key ) . '"' . selected( $value, $key, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select></p>';
			},
			'post',
			'side',
			'default'
		);
	}
);

add_action(
	'save_post_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['dns_v4_author_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['dns_v4_author_nonce'] ), 'dns_v4_author_display' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		$value = isset( $_POST['dns_v4_author_display'] ) ? sanitize_key( wp_unslash( $_POST['dns_v4_author_display'] ) ) : '';
		update_post_meta( $post_id, '_dns_v4_author_display', in_array( $value, array( 'show', 'hide' ), true ) ? $value : '' );
	}
);
