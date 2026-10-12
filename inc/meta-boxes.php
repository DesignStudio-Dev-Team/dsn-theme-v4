<?php
/**
 * Page & product meta boxes.
 *
 * Uses the same meta keys as the site's previous theme (`_dsn_*`) so existing
 * page content (Interest pages, Two Column pages, E-Store, Blog Template,
 * product specs) keeps working and stays editable.
 *
 * @package Lumina
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field groups per page template.
 *
 * @return array template => [title, fields[]]
 */
function lumina_meta_groups() {
	$align = array( 'left' => __( 'Left', 'lumina' ), 'center' => __( 'Center', 'lumina' ), 'right' => __( 'Right', 'lumina' ) );
	return array(
		'page-templates/split-media-form.php' => array(
			'title'  => __( 'Lead landing page', 'lumina' ),
			'fields' => array(
				'_dsn_split_media_type'      => array( 'type' => 'select', 'label' => __( 'Media type', 'lumina' ), 'options' => array( 'image' => __( 'Image', 'lumina' ), 'video' => __( 'Video', 'lumina' ) ) ),
				'_dsn_split_image'           => array( 'type' => 'media', 'label' => __( 'Image', 'lumina' ) ),
				'_dsn_split_video'           => array( 'type' => 'media', 'label' => __( 'Video (mp4 / webm)', 'lumina' ) ),
				'_dsn_split_logo'            => array( 'type' => 'media', 'label' => __( 'Brand logo over media', 'lumina' ) ),
				'_dsn_split_left_text'       => array( 'type' => 'textarea', 'label' => __( 'Intro text (under media)', 'lumina' ) ),
				'_dsn_split_right_heading'   => array( 'type' => 'text', 'label' => __( 'Form heading', 'lumina' ) ),
				'_dsn_split_right_text'      => array( 'type' => 'textarea', 'label' => __( 'Form intro', 'lumina' ) ),
				'_dsn_split_right_shortcode' => array( 'type' => 'text', 'label' => __( 'Form shortcode (blank = DesignStudio v4 quick form)', 'lumina' ) ),
			),
		),
		'page-templates/two-column.php'       => array(
			'title'  => __( 'Two columns', 'lumina' ),
			'fields' => array(
				'_dsn_two_col_hide_title'      => array( 'type' => 'checkbox', 'label' => __( 'Hide page title', 'lumina' ) ),
				'_dsn_two_col_title_align'     => array( 'type' => 'select', 'label' => __( 'Title alignment', 'lumina' ), 'options' => $align ),
				'_dsn_two_col_1_heading'       => array( 'type' => 'text', 'label' => __( 'Left heading', 'lumina' ) ),
				'_dsn_two_col_1_heading_align' => array( 'type' => 'select', 'label' => __( 'Left heading alignment', 'lumina' ), 'options' => $align ),
				'_dsn_two_col_1_text'          => array( 'type' => 'textarea', 'label' => __( 'Left text (HTML allowed)', 'lumina' ) ),
				'_dsn_two_col_1_image'         => array( 'type' => 'media', 'label' => __( 'Left image', 'lumina' ) ),
				'_dsn_two_col_2_heading'       => array( 'type' => 'text', 'label' => __( 'Right heading', 'lumina' ) ),
				'_dsn_two_col_2_heading_align' => array( 'type' => 'select', 'label' => __( 'Right heading alignment', 'lumina' ), 'options' => $align ),
				'_dsn_two_col_2_text'          => array( 'type' => 'textarea', 'label' => __( 'Right text (HTML allowed)', 'lumina' ) ),
				'_dsn_two_col_2_image'         => array( 'type' => 'media', 'label' => __( 'Right image', 'lumina' ) ),
			),
		),
		'page-templates/shop.php'             => array(
			'title'  => __( 'Store landing', 'lumina' ),
			'fields' => array(
				'_dsn_shop_show_categories'  => array( 'type' => 'checkbox', 'label' => __( 'Show category tiles', 'lumina' ) ),
				'_dsn_shop_grid_categories'  => array( 'type' => 'cats', 'label' => __( 'Category tiles', 'lumina' ) ),
				'_dsn_shop_show_featured'    => array( 'type' => 'checkbox', 'label' => __( 'Show featured products', 'lumina' ) ),
				'_dsn_shop_featured_products' => array( 'type' => 'ids', 'label' => __( 'Featured product IDs (comma separated)', 'lumina' ) ),
				'_dsn_shop_filter_categories' => array( 'type' => 'cats', 'label' => __( 'Categories listed in the product grid', 'lumina' ) ),
				'_dsn_shop_per_page'         => array( 'type' => 'number', 'label' => __( 'Products per page', 'lumina' ) ),
			),
		),
		'page-templates/blog-landing.php'     => array(
			'title'  => __( 'Blog landing', 'lumina' ),
			'fields' => array(
				'_dsn_blog_landing_intro'    => array( 'type' => 'textarea', 'label' => __( 'Intro text', 'lumina' ) ),
				'_dsn_blog_landing_per_page' => array( 'type' => 'number', 'label' => __( 'Posts per page', 'lumina' ) ),
			),
		),
		'page-templates/landing.php'          => array(
			'title'  => __( 'Campaign landing page', 'lumina' ),
			'fields' => array(
				'_lumina_landing_eyebrow'  => array( 'type' => 'text', 'label' => __( 'Eyebrow', 'lumina' ) ),
				'_lumina_landing_subtitle' => array( 'type' => 'textarea', 'label' => __( 'Subtitle', 'lumina' ) ),
				'_lumina_landing_image'    => array( 'type' => 'media', 'label' => __( 'Background image', 'lumina' ) ),
				'_lumina_landing_bullets'  => array( 'type' => 'textarea', 'label' => __( 'Benefit bullets (one per line)', 'lumina' ) ),
				'_lumina_landing_form'     => array( 'type' => 'text', 'label' => __( 'Form shortcode (blank = DesignStudio v4 quick form)', 'lumina' ) ),
			),
		),
	);
}

add_action(
	'add_meta_boxes_page',
	function ( $post ) {
		$template = get_page_template_slug( $post );
		$groups   = lumina_meta_groups();
		if ( ! isset( $groups[ $template ] ) ) {
			return;
		}
		add_meta_box(
			'lumina_template_fields',
			$groups[ $template ]['title'],
			function ( $post ) use ( $groups, $template ) {
				wp_nonce_field( 'lumina_meta', 'lumina_meta_nonce' );
				echo '<div class="lumina-meta">';
				foreach ( $groups[ $template ]['fields'] as $key => $f ) {
					lumina_meta_field( $post->ID, $key, $f );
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
function lumina_meta_field( $post_id, $key, $f ) {
	$v    = get_post_meta( $post_id, $key, true );
	$name = 'lumina_meta[' . $key . ']';
	echo '<p class="lumina-meta__row"><label><strong>' . esc_html( $f['label'] ) . '</strong><br>';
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
			echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="0"><input type="checkbox" name="' . esc_attr( $name ) . '" value="1"' . checked( $v, '1', false ) . '> ' . esc_html__( 'Enabled', 'lumina' );
			break;
		case 'media':
			$url = $v ? wp_get_attachment_url( (int) $v ) : '';
			echo '<span class="lumina-media" data-media><input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '" data-media-input>';
			echo '<span class="lumina-media__preview" data-media-preview>' . ( $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '' ) . '</span>';
			echo '<button type="button" class="button" data-media-pick>' . esc_html__( 'Choose', 'lumina' ) . '</button> <button type="button" class="button-link" data-media-clear>' . esc_html__( 'Remove', 'lumina' ) . '</button></span>';
			break;
		case 'cats':
			$sel = array_map( 'intval', (array) $v );
			echo '<select multiple size="8" style="min-width:320px" name="' . esc_attr( $name ) . '[]">';
			foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) as $t ) {
				echo '<option value="' . esc_attr( $t->term_id ) . '"' . ( in_array( $t->term_id, $sel, true ) ? ' selected' : '' ) . '>' . esc_html( html_entity_decode( $t->name ) ) . '</option>';
			}
			echo '</select><br><small>' . esc_html__( 'Ctrl/Cmd-click to select several.', 'lumina' ) . '</small>';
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
		if ( ! isset( $_POST['lumina_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['lumina_meta_nonce'] ), 'lumina_meta' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		$post_type = get_post_type( $post_id );
		if ( 'product' === $post_type ) {
			$fields = lumina_product_meta_fields();
		} else {
			$groups   = lumina_meta_groups();
			$template = get_page_template_slug( $post_id );
			$fields   = isset( $groups[ $template ] ) ? $groups[ $template ]['fields'] : array();
		}
		$in = isset( $_POST['lumina_meta'] ) ? wp_unslash( $_POST['lumina_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $fields as $key => $f ) {
			$raw = isset( $in[ $key ] ) ? $in[ $key ] : '';
			switch ( $f['type'] ) {
				case 'textarea':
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
function lumina_product_meta_fields() {
	return array(
		'_dsn_product_specs'         => array( 'type' => 'specs', 'label' => __( 'Specifications — one per line as “Label | Value” (e.g. Seats | 7 adults)', 'lumina' ) ),
		'_lumina_badge'              => array( 'type' => 'text', 'label' => __( 'Card badge (e.g. Best Seller, Floor Model)', 'lumina' ) ),
		'_lumina_video'              => array( 'type' => 'text', 'label' => __( 'Product video URL (YouTube / mp4)', 'lumina' ) ),
		'_dsn_reserve_gf_shortcode'  => array( 'type' => 'text', 'label' => __( 'Custom quote form shortcode for this product (optional)', 'lumina' ) ),
	);
}

add_action(
	'add_meta_boxes_product',
	function () {
		add_meta_box(
			'lumina_product_fields',
			__( 'DesignStudio v4 — specs & selling', 'lumina' ),
			function ( $post ) {
				wp_nonce_field( 'lumina_meta', 'lumina_meta_nonce' );
				foreach ( lumina_product_meta_fields() as $key => $f ) {
					if ( 'specs' === $f['type'] ) {
						$lines = array();
						foreach ( lumina_product_specs( $post->ID ) as $row ) {
							$lines[] = $row['label'] . ' | ' . $row['value'];
						}
						echo '<p><label><strong>' . esc_html( $f['label'] ) . '</strong><br><textarea class="widefat" rows="6" name="lumina_meta[' . esc_attr( $key ) . ']">' . esc_textarea( implode( "\n", $lines ) ) . '</textarea></label></p>';
						continue;
					}
					lumina_meta_field( $post->ID, $key, $f );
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
		wp_enqueue_script( 'lumina-admin', LUMINA_URI . '/assets/js/admin.js', array(), LUMINA_VERSION, true );
		wp_add_inline_style( 'common', '.lumina-media{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.lumina-media__preview img{max-height:60px;max-width:120px;border-radius:4px;display:block}' );
	}
);
