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
		// The default page: one template, three layouts (one at a time) and extras.
		// The keys are the previous theme's Interest / Two Columns fields, so
		// those pages keep their content (inc/page-layouts.php moves them here).
		''                                    => array(
			'title'  => __( 'Page layout & extras', 'dns-theme-v4' ),
			'fields' => array(
				'_dns_v4_h_layout'             => array( 'type' => 'heading', 'label' => __( 'Layout', 'dns-theme-v4' ) ),
				'_dns_v4_page_layout'          => array(
					'type'    => 'radio',
					'label'   => __( 'Choose one layout. Only its fields show below, and only it is used on the page.', 'dns-theme-v4' ),
					'options' => array(
						'standard' => __( 'Standard page — the title band and your text', 'dns-theme-v4' ),
						'form'     => __( 'Lead page — your text, a photo or video and trust points, with a sticky lead form beside them', 'dns-theme-v4' ),
						'columns'  => __( 'Two columns — your text, then two side-by-side columns and a call-to-action band', 'dns-theme-v4' ),
					),
				),
				'_dns_v4_h_title'              => array( 'type' => 'heading', 'label' => __( 'Title', 'dns-theme-v4' ) ),
				'_dsn_two_col_hide_title'      => array( 'type' => 'checkbox', 'label' => __( 'Hide the page title band', 'dns-theme-v4' ) ),
				'_dsn_two_col_title_align'     => array( 'type' => 'select', 'label' => __( 'Title alignment', 'dns-theme-v4' ), 'options' => $align, 'show_if' => array( '_dsn_two_col_hide_title' => '0', '_dns_v4_page_layout' => array( 'standard', 'columns' ) ) ),
				'_dns_v4_h_form'               => array( 'type' => 'heading', 'label' => __( 'Lead page', 'dns-theme-v4' ), 'desc' => __( 'Your text, a photo or video and trust points on the left, a sticky lead form on the right.', 'dns-theme-v4' ), 'show_if' => array( '_dns_v4_page_layout' => 'form' ) ),
				'_dsn_split_media_type'        => array( 'type' => 'select', 'label' => __( 'Media type', 'dns-theme-v4' ), 'options' => array( 'image' => __( 'Image', 'dns-theme-v4' ), 'video' => __( 'Video', 'dns-theme-v4' ) ) ),
				'_dsn_split_image'             => array( 'type' => 'media', 'label' => __( 'Image (also the video poster; blank = the featured image, then the homepage hero)', 'dns-theme-v4' ) ),
				'_dsn_split_video'             => array( 'type' => 'media', 'label' => __( 'Video (mp4 / webm)', 'dns-theme-v4' ), 'show_if' => array( '_dsn_split_media_type' => 'video' ) ),
				'_dsn_split_logo'              => array( 'type' => 'media', 'label' => __( 'Brand logo over the media', 'dns-theme-v4' ) ),
				'_dsn_split_left_text'         => array( 'type' => 'editor', 'label' => __( 'Intro text (above your page text)', 'dns-theme-v4' ), 'rows' => 6 ),
				'_dsn_split_right_heading'     => array( 'type' => 'text', 'label' => __( 'Form heading (blank = the hero form heading)', 'dns-theme-v4' ) ),
				'_dsn_split_right_text'        => array( 'type' => 'editor', 'label' => __( 'Form intro', 'dns-theme-v4' ), 'rows' => 5 ),
				'_dsn_split_right_shortcode'   => array( 'type' => 'text', 'label' => __( 'Form shortcode (blank = DesignStudio v4 quick form)', 'dns-theme-v4' ) ),
				'_dns_v4_h_cols'               => array( 'type' => 'heading', 'label' => __( 'Two columns', 'dns-theme-v4' ), 'desc' => __( 'A heading, text and image side by side under your page text, with a call-to-action band.', 'dns-theme-v4' ), 'show_if' => array( '_dns_v4_page_layout' => 'columns' ) ),
				'_dsn_two_col_1_heading'       => array( 'type' => 'text', 'label' => __( 'Left heading', 'dns-theme-v4' ) ),
				'_dsn_two_col_1_heading_align' => array( 'type' => 'select', 'label' => __( 'Left heading alignment', 'dns-theme-v4' ), 'options' => $align ),
				'_dsn_two_col_1_text'          => array( 'type' => 'editor', 'label' => __( 'Left text', 'dns-theme-v4' ), 'rows' => 6 ),
				'_dsn_two_col_1_image'         => array( 'type' => 'media', 'label' => __( 'Left image', 'dns-theme-v4' ) ),
				'_dsn_two_col_2_heading'       => array( 'type' => 'text', 'label' => __( 'Right heading', 'dns-theme-v4' ) ),
				'_dsn_two_col_2_heading_align' => array( 'type' => 'select', 'label' => __( 'Right heading alignment', 'dns-theme-v4' ), 'options' => $align ),
				'_dsn_two_col_2_text'          => array( 'type' => 'editor', 'label' => __( 'Right text', 'dns-theme-v4' ), 'rows' => 6 ),
				'_dsn_two_col_2_image'         => array( 'type' => 'media', 'label' => __( 'Right image', 'dns-theme-v4' ) ),
				'_dns_v4_h_extras'             => array( 'type' => 'heading', 'label' => __( 'Extras', 'dns-theme-v4' ), 'open' => '_dns_v4_page_quiz,_dns_v4_page_bare' ),
				'_dns_v4_page_quiz'            => array( 'type' => 'checkbox', 'label' => __( 'Add the Hot Tub Finder quiz under the page', 'dns-theme-v4' ) ),
				'_dns_v4_page_bare'            => array( 'type' => 'checkbox', 'label' => __( 'Campaign mode for ads and emails: logo and phone only in the header, no menu, a short footer, no exit pop-up', 'dns-theme-v4' ) ),
			),
		),
		// "Custom HTML (code)": the Full Width file name is kept, so pages that use it keep working.
		'page-templates/about.php'            => dns_v4_about_group(),
		'page-templates/full-width.php'       => array(
			'title'  => __( 'Custom HTML (code)', 'dns-theme-v4' ),
			'fields' => array(
				'_dns_v4_page_code'   => array( 'type' => 'code', 'label' => __( 'Page code: HTML with its own <style> and <script> (it replaces the page text above; blank = the page text, full width)', 'dns-theme-v4' ) ),
				'_dns_v4_page_chrome' => array( 'type' => 'select', 'label' => __( 'Around the code', 'dns-theme-v4' ), 'options' => array( 'site' => __( 'The site header and footer', 'dns-theme-v4' ), 'blank' => __( 'Nothing: a blank page with only the code (paste a whole HTML document, or just the body)', 'dns-theme-v4' ) ) ),
			),
		),
		'page-templates/shop.php'             => array(
			'title'  => __( 'Store landing', 'dns-theme-v4' ),
			'fields' => array(
				'_dns_v4_h_tiles'             => array( 'type' => 'heading', 'label' => __( 'Category pictures', 'dns-theme-v4' ) ),
				'_dsn_shop_show_categories'   => array( 'type' => 'checkbox', 'default' => '1', 'label' => __( 'Show category pictures at the top', 'dns-theme-v4' ), 'desc' => __( 'Big picture tiles that take shoppers to a category.', 'dns-theme-v4' ) ),
				'_dsn_shop_grid_categories'   => array( 'type' => 'cats', 'label' => __( 'Which categories?', 'dns-theme-v4' ), 'desc' => __( 'Tick the ones to show. None ticked = your first four main categories.', 'dns-theme-v4' ), 'show_if' => array( '_dsn_shop_show_categories' => '1' ) ),
				'_dns_v4_h_picks'             => array( 'type' => 'heading', 'label' => __( 'Staff picks', 'dns-theme-v4' ) ),
				'_dsn_shop_show_featured'     => array( 'type' => 'checkbox', 'default' => '1', 'label' => __( 'Show staff picks', 'dns-theme-v4' ), 'desc' => __( 'A row of products you want to show first.', 'dns-theme-v4' ) ),
				'_dsn_shop_featured_products' => array( 'type' => 'products', 'label' => __( 'Which products?', 'dns-theme-v4' ), 'desc' => __( 'Start typing a product name and click it to add it. Up to 8.', 'dns-theme-v4' ), 'show_if' => array( '_dsn_shop_show_featured' => '1' ) ),
				'_dns_v4_h_catalog'           => array( 'type' => 'heading', 'label' => __( 'Product catalog', 'dns-theme-v4' ) ),
				'_dsn_shop_filter_categories' => array( 'type' => 'cats', 'label' => __( 'Which categories can shoppers browse here?', 'dns-theme-v4' ), 'desc' => __( 'Tick the ones to list. None ticked = every category.', 'dns-theme-v4' ) ),
				'_dns_v4_shop_search'         => array( 'type' => 'checkbox', 'default' => '1', 'label' => __( 'Let shoppers search', 'dns-theme-v4' ), 'desc' => __( 'A search box that updates the products as they type.', 'dns-theme-v4' ) ),
				'_dns_v4_shop_catfilter'      => array( 'type' => 'checkbox', 'default' => '1', 'label' => __( 'Let shoppers pick categories', 'dns-theme-v4' ), 'desc' => __( 'Tick boxes to show products from one or more categories.', 'dns-theme-v4' ) ),
				'_dns_v4_shop_pricefilter'    => array( 'type' => 'checkbox', 'default' => '1', 'label' => __( 'Let shoppers filter by price', 'dns-theme-v4' ), 'desc' => __( 'A price slider. It only appears when some of your products have a price.', 'dns-theme-v4' ) ),
				'_dns_v4_shop_colbtns'        => array( 'type' => 'checkbox', 'default' => '1', 'label' => __( 'Show the 2 / 3 / 4 columns buttons', 'dns-theme-v4' ), 'desc' => __( 'Lets shoppers choose how many products sit side by side.', 'dns-theme-v4' ) ),
				'_dns_v4_shop_cols'           => array( 'type' => 'select', 'default' => '3', 'label' => __( 'Products side by side to start with', 'dns-theme-v4' ), 'options' => array( '2' => __( '2 (bigger pictures)', 'dns-theme-v4' ), '3' => __( '3', 'dns-theme-v4' ), '4' => __( '4 (more at once)', 'dns-theme-v4' ) ) ),
				'_dsn_shop_per_page'          => array( 'type' => 'select', 'default' => '12', 'label' => __( 'Products on each page', 'dns-theme-v4' ), 'options' => array( '6' => '6', '8' => '8', '9' => '9', '10' => '10', '12' => '12', '15' => '15', '16' => '16', '20' => '20', '24' => '24', '30' => '30', '36' => '36' ) ),
			),
		),
		'page-templates/blog-landing.php'     => array(
			'title'  => __( 'Blog page: intro and posts per page', 'dns-theme-v4' ),
			'fields' => array(
				'_dsn_blog_landing_intro'    => array( 'type' => 'textarea', 'label' => __( 'Intro sentence under the page title', 'dns-theme-v4' ), 'desc' => __( 'Shown in the dark banner at the top, under the title, and used as the description in search results. Leave blank to use the text from the main page editor.', 'dns-theme-v4' ) ),
				'_dsn_blog_landing_per_page' => array( 'type' => 'number', 'min' => 3, 'max' => 24, 'label' => __( 'Articles per page', 'dns-theme-v4' ), 'desc' => __( 'How many articles show before the page numbers. Choose 3 to 24; blank = 12.', 'dns-theme-v4' ) ),
			),
		),
		'page-templates/faqs.php'             => array(
			'title'  => __( 'FAQs page: what shows and what it says', 'dns-theme-v4' ),
			'fields' => array(
				'_dns_v4_h_faq_hero'          => array( 'type' => 'heading', 'label' => __( 'Under the search box (Explorer layout only)', 'dns-theme-v4' ), 'desc' => __( 'These three settings only apply when FAQs → Settings uses the Explorer layout. The Concierge layout does not show them.', 'dns-theme-v4' ) ),
				'_dns_v4_faq_popular_mode'    => array( 'type' => 'radio', 'default' => 'auto', 'label' => __( 'Popular questions (shortcuts under the search box)', 'dns-theme-v4' ), 'options' => array( 'auto' => __( 'Automatic — the first question of each product and of your company', 'dns-theme-v4' ), 'chosen' => __( 'The questions I choose', 'dns-theme-v4' ), 'off' => __( 'Don’t show popular questions', 'dns-theme-v4' ) ) ),
				'_dns_v4_faq_popular'         => array( 'type' => 'faqs', 'max' => 8, 'label' => __( 'Your popular questions (up to 8)', 'dns-theme-v4' ), 'desc' => __( 'Type part of a question and click it. They show in this order.', 'dns-theme-v4' ), 'show_if' => array( '_dns_v4_faq_popular_mode' => 'chosen' ) ),
				'_dns_v4_faq_popular_label'   => array( 'type' => 'text', 'prefill' => 'popular_label', 'label' => __( 'Word in front of the shortcuts', 'dns-theme-v4' ), 'desc' => __( 'Change it to use your own word; clear the box to go back to “Popular:”.', 'dns-theme-v4' ), 'show_if' => array( '_dns_v4_faq_popular_mode' => array( 'auto', 'chosen' ) ) ),
				'_dns_v4_faq_stats'           => array( 'type' => 'checkbox', 'default' => '1', 'label' => __( 'Show the numbers (how many answers, products and topics)', 'dns-theme-v4' ) ),
				'_dns_v4_h_faq_lines'         => array( 'type' => 'heading', 'label' => __( 'Products shown', 'dns-theme-v4' ), 'desc' => __( 'The product cards or tabs that sort the questions. Works in both layouts.', 'dns-theme-v4' ) ),
				'_dns_v4_faq_lines'           => array( 'type' => 'faqcats', 'label' => __( 'Which products?', 'dns-theme-v4' ), 'desc' => __( 'Tick the ones to show. None ticked = all of them. Add new products and topics under FAQs → Categories.', 'dns-theme-v4' ) ),
				'_dns_v4_faq_tabs_label'      => array( 'type' => 'text', 'prefill' => 'tabs_label', 'label' => __( 'Words above the product tabs (Explorer layout only)', 'dns-theme-v4' ), 'desc' => __( 'Change it to use your own words; clear the box to go back to the original.', 'dns-theme-v4' ) ),
				'_dns_v4_h_faq_texts'         => array( 'type' => 'heading', 'label' => __( 'Wording on the page', 'dns-theme-v4' ), 'desc' => __( 'Each box shows the wording your page uses now. Change it to use your own; clear it to go back to the original. Works in both layouts.', 'dns-theme-v4' ) ),
				'_dns_v4_faq_title'           => array( 'type' => 'text', 'prefill' => 'title', 'label' => __( 'Page heading', 'dns-theme-v4' ), 'desc' => __( 'The big title at the top. The main editor above is the intro paragraph under it.', 'dns-theme-v4' ) ),
				'_dns_v4_faq_lines_title'     => array( 'type' => 'text', 'prefill' => 'lines_title', 'label' => __( 'Products section: heading', 'dns-theme-v4' ) ),
				'_dns_v4_faq_lines_text'      => array( 'type' => 'textarea', 'prefill' => 'lines_text', 'label' => __( 'Products section: text', 'dns-theme-v4' ) ),
				'_dns_v4_faq_company_title'   => array( 'type' => 'text', 'prefill' => 'company_title', 'label' => __( 'Your company’s questions: heading', 'dns-theme-v4' ) ),
				'_dns_v4_faq_company_text'    => array( 'type' => 'textarea', 'prefill' => 'company_text', 'label' => __( 'Your company’s questions: text', 'dns-theme-v4' ) ),
				'_dns_v4_faq_cta_title'       => array( 'type' => 'text', 'prefill' => 'cta_title', 'label' => __( 'Contact band at the bottom: heading', 'dns-theme-v4' ) ),
				'_dns_v4_faq_cta_text'        => array( 'type' => 'textarea', 'prefill' => 'cta_text', 'label' => __( 'Contact band at the bottom: text', 'dns-theme-v4' ) ),
			),
		),
	);
}

add_action(
	'add_meta_boxes_page',
	function ( $post ) {
		$current = dns_v4_page_template_key( $post->ID );
		$groups  = dns_v4_meta_groups();
		// The homepage and the cart / checkout / account pages have their own layouts.
		$special = (int) get_option( 'page_on_front' ) === (int) $post->ID;
		if ( function_exists( 'wc_get_page_id' ) ) {
			$special = $special || in_array( (int) $post->ID, array( (int) wc_get_page_id( 'cart' ), (int) wc_get_page_id( 'checkout' ), (int) wc_get_page_id( 'myaccount' ) ), true );
		}
		// One box per template; only the chosen template's box shows, and it
		// switches as soon as the Template dropdown changes (assets/js/admin.js).
		foreach ( $groups as $template => $group ) {
			if ( '' === $template && $special ) {
				continue;
			}
			$box_id = 'dns_v4_tpl_' . ( '' === $template ? 'default' : sanitize_key( basename( $template, '.php' ) ) );
			add_meta_box(
				$box_id,
				$group['title'],
				function ( $post ) use ( $group, $template ) {
					static $nonce = false;
					if ( ! $nonce ) {
						wp_nonce_field( 'dns_v4_meta', 'dns_v4_meta_nonce' );
						$nonce = true;
					}
					echo '<div class="dns-v4-meta" data-template-box="' . esc_attr( $template ) . '">';
					// "heading" fields start a collapsible section, open when it has content.
					$open = false;
					foreach ( $group['fields'] as $key => $f ) {
						if ( 'heading' === $f['type'] ) {
							if ( $open ) {
								echo '</details>';
							}
							$filled = false;
							foreach ( isset( $f['open'] ) ? explode( ',', $f['open'] ) : array() as $k ) {
								$val    = get_post_meta( $post->ID, $k, true );
								$filled = $filled || ( '' !== $val && '0' !== $val && 'standard' !== $val && array() !== $val );
							}
							// A whole section can depend on another option too (e.g. the chosen layout).
							$cond = '';
							if ( ! empty( $f['show_if'] ) ) {
								$cond = ' data-show-if="' . esc_attr( wp_json_encode( $f['show_if'] ) ) . '"' . ( dns_v4_meta_condition( $post->ID, $f['show_if'], $group['fields'] ) ? '' : ' hidden' );
							}
							echo '<details class="dns-v4-meta__section"' . $cond . ( ! isset( $f['open'] ) || $filled ? ' open' : '' ) . '><summary><strong>' . esc_html( $f['label'] ) . '</strong></summary>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $cond is escaped above.
							if ( ! empty( $f['desc'] ) ) {
								echo '<p class="description">' . esc_html( $f['desc'] ) . '</p>';
							}
							$open = true;
							continue;
						}
						dns_v4_meta_field( $post->ID, $key, $f, $group['fields'] );
					}
					if ( $open ) {
						echo '</details>';
					}
					echo '</div>';
				},
				'page',
				'normal',
				'high'
			);
			if ( $template !== $current ) {
				add_filter(
					'postbox_classes_page_' . $box_id,
					function ( $classes ) {
						$classes[] = 'dns-v4-tpl-off';
						return $classes;
					}
				);
			}
		}
	}
);

/**
 * Is a field's "show_if" condition met with the saved values? Fields can
 * depend on others in their group: array( key => value or values ). A select
 * with nothing saved counts as its first choice, a checkbox as '0'.
 *
 * @param int   $post_id Post.
 * @param array $show_if key => value(s).
 * @param array $fields  The group's fields.
 * @return bool
 */
function dns_v4_meta_condition( $post_id, $show_if, $fields ) {
	foreach ( $show_if as $key => $want ) {
		$have = (string) get_post_meta( $post_id, $key, true );
		if ( '' === $have && isset( $fields[ $key ] ) ) {
			if ( isset( $fields[ $key ]['default'] ) ) {
				$have = (string) $fields[ $key ]['default'];
			} elseif ( in_array( $fields[ $key ]['type'], array( 'select', 'radio' ), true ) ) {
				$have = (string) key( $fields[ $key ]['options'] );
			} elseif ( 'checkbox' === $fields[ $key ]['type'] ) {
				$have = '0';
			}
		}
		if ( ! in_array( $have, (array) $want, true ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Render a single meta field.
 *
 * @param int    $post_id Post.
 * @param string $key     Meta key.
 * @param array  $f       Field ('show_if' => array( key => value(s) ) shows it only then).
 * @param array  $fields  The field's group, for show_if defaults.
 */
function dns_v4_meta_field( $post_id, $key, $f, $fields = array() ) {
	$v    = get_post_meta( $post_id, $key, true );
	if ( ( '' === $v || array() === $v ) && isset( $f['default'] ) ) {
		$v = $f['default'];
	}
	// A field with 'prefill' starts with the wording the site shows now, so a dealer sees what the box controls.
	if ( ! empty( $f['prefill'] ) && '' === trim( (string) $v ) ) {
		$v = dns_v4_faq_default( $f['prefill'] );
	}
	$name = 'dns_v4_meta[' . $key . ']';
	// Fields that only apply with another option on (assets/js/admin.js keeps them in step).
	$cond = '';
	if ( ! empty( $f['show_if'] ) ) {
		$cond = ' data-show-if="' . esc_attr( wp_json_encode( $f['show_if'] ) ) . '"' . ( dns_v4_meta_condition( $post_id, $f['show_if'], $fields ) ? '' : ' hidden' );
	}
	list( $dns_v4_title, $dns_v4_hint ) = dns_v4_field_label_parts( $f['label'], isset( $f['desc'] ) ? $f['desc'] : '' );
	$dns_v4_hint_html = '' !== $dns_v4_hint ? '<span class="description dns-v4-field__desc">' . esc_html( $dns_v4_hint ) . '</span>' : '';
	if ( 'editor' === $f['type'] ) {
		echo '<div class="dns-v4-meta__row dns-v4-meta__row--editor"' . $cond . '><p><strong>' . esc_html( $dns_v4_title ) . '</strong></p>';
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
		echo '' !== $dns_v4_hint ? '<p class="description">' . esc_html( $dns_v4_hint ) . '</p>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</div>';
		return;
	}
	if ( 'code' === $f['type'] ) {
		// WordPress's own code editor (syntax colours, line numbers) when the user has it on.
		$settings = function_exists( 'wp_enqueue_code_editor' ) ? wp_enqueue_code_editor( array( 'type' => 'text/html' ) ) : false;
		echo '<div class="dns-v4-meta__row dns-v4-meta__row--code"' . $cond . '><p><label for="dns-v4-code"><strong>' . esc_html( $dns_v4_title ) . '</strong></label></p>';
		echo '' !== $dns_v4_hint ? '<p class="description">' . esc_html( $dns_v4_hint ) . '</p>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<textarea id="dns-v4-code" class="widefat code" rows="24" spellcheck="false" name="' . esc_attr( $name ) . '"' . ( $settings ? ' data-code-editor="' . esc_attr( wp_json_encode( $settings ) ) . '"' : '' ) . '>' . esc_textarea( (string) $v ) . '</textarea>';
		if ( ! current_user_can( 'unfiltered_html' ) ) {
			echo '<p class="description">' . esc_html__( 'Your account can’t save scripts, so <script> tags and some code are removed when you save. Ask an administrator to paste code that needs them.', 'dns-theme-v4' ) . '</p>';
		}
		echo '</div>';
		return;
	}
	if ( 'radio' === $f['type'] ) {
		// One choice from a list; nothing saved = the first choice.
		$current = '' !== (string) $v ? (string) $v : (string) key( $f['options'] );
		echo '<fieldset class="dns-v4-meta__row dns-v4-meta__radios"' . $cond . '><legend><strong>' . esc_html( $dns_v4_title ) . '</strong></legend>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $cond is escaped above.
		foreach ( $f['options'] as $ok => $ol ) {
			echo '<label><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $ok ) . '"' . checked( $current, (string) $ok, false ) . '> ' . esc_html( $ol ) . '</label>';
		}
		echo '</fieldset>';
		return;
	}
	if ( 'repeater' === $f['type'] ) {
		// A list the dealer adds rows to (team, timeline, awards …): saved as one array.
		$rows = is_array( $v ) ? array_values( $v ) : array();
		$max  = isset( $f['rows'] ) ? (int) $f['rows'] : 12;
		echo '<div class="dns-v4-meta__row dns-v4-meta__repeater"' . $cond . '><p><strong>' . esc_html( $dns_v4_title ) . '</strong>' . ( '' !== $dns_v4_hint ? '<br>' . $dns_v4_hint_html : '' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		echo '<div class="dns-v4-repeater is-dynamic" data-repeater data-max="' . (int) $max . '" data-next="' . (int) max( 1, count( $rows ) ) . '">';
		echo '<div class="dns-v4-repeater__rows" data-repeater-rows>';
		foreach ( $rows ? $rows : array( array() ) as $i => $row ) {
			echo dns_v4_admin_repeater_row( $name, $i, is_array( $row ) ? $row : array(), $f['sub'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
		}
		echo '</div>';
		echo '<template data-repeater-template>' . dns_v4_admin_repeater_row( $name, '__i__', array(), $f['sub'] ) . '</template>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<button type="button" class="button dns-v4-repeater__add" data-repeater-add>+ ' . esc_html( ! empty( $f['add'] ) ? $f['add'] : __( 'Add row', 'dns-theme-v4' ) ) . '</button> ';
		/* translators: %d: maximum number of rows */
		echo '<span class="dns-v4-repeater__limit" data-repeater-limit hidden>' . esc_html( sprintf( __( 'Maximum of %d reached.', 'dns-theme-v4' ), $max ) ) . '</span>';
		echo '</div></div>';
		return;
	}
	echo '<p class="dns-v4-meta__row"' . $cond . '><label><strong>' . esc_html( $dns_v4_title ) . '</strong><br>';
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
			echo '<span class="dns-v4-checklist" data-checklist>';
			dns_v4_meta_category_checks( $name . '[]', $sel );
			echo '</span>';
			break;
		case 'products':
			dns_v4_meta_product_picker( $name . '[]', array_map( 'intval', (array) $v ), isset( $f['max'] ) ? (int) $f['max'] : 8 );
			break;
		case 'faqs':
			dns_v4_meta_product_picker( $name . '[]', array_map( 'intval', (array) $v ), isset( $f['max'] ) ? (int) $f['max'] : 8, DNS_V4_FAQ_CPT );
			break;
		case 'faqcats':
			echo '<span class="dns-v4-checklist" data-checklist>';
			foreach ( dns_v4_faq_lines() as $line ) {
				echo '<label class="dns-v4-checklist__row"><input type="checkbox" name="' . esc_attr( $name ) . '[]" value="' . (int) $line->term_id . '"' . checked( in_array( (int) $line->term_id, array_map( 'intval', (array) $v ), true ), true, false ) . '> ' . esc_html( $line->name ) . '</label>';
			}
			echo '</span>';
			break;
		case 'ids':
			echo '<input type="text" class="widefat" name="' . esc_attr( $name ) . '" value="' . esc_attr( implode( ',', array_map( 'intval', (array) $v ) ) ) . '">';
			break;
		case 'number':
			echo '<input type="number" min="' . (int) ( isset( $f['min'] ) ? $f['min'] : 1 ) . '" max="' . (int) ( isset( $f['max'] ) ? $f['max'] : 60 ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '">';
			break;
		default:
			echo '<input type="text" class="widefat" name="' . esc_attr( $name ) . '" value="' . esc_attr( $v ) . '">';
	}
	echo '</label>' . ( '' !== $dns_v4_hint ? '<br>' . $dns_v4_hint_html : '' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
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
			$template = dns_v4_page_template_key( $post_id );
			$fields   = isset( $groups[ $template ] ) ? $groups[ $template ]['fields'] : array();
		}
		$in = isset( $_POST['dns_v4_meta'] ) ? wp_unslash( $_POST['dns_v4_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( $fields as $key => $f ) {
			// Only fields that were on the form: switching templates keeps the other template's content.
			if ( 'heading' === $f['type'] || ( ! array_key_exists( $key, $in ) && ! in_array( $f['type'], array( 'cats', 'products', 'faqs', 'faqcats' ), true ) ) ) {
				continue;
			}
			$raw = isset( $in[ $key ] ) ? $in[ $key ] : '';
			switch ( $f['type'] ) {
				case 'radio':
					$val = array_key_exists( (string) $raw, $f['options'] ) ? (string) $raw : (string) key( $f['options'] );
					break;
				case 'select':
					$val = array_key_exists( (string) $raw, $f['options'] ) ? (string) $raw : '';
					break;
				case 'code':
					// Code runs as written for users allowed to post HTML and scripts
					// (administrators); for anyone else it is cleaned like post text.
					$val = current_user_can( 'unfiltered_html' ) ? (string) $raw : wp_kses_post( (string) $raw );
					break;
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
				case 'products':
					$val = array_slice( array_values( array_unique( array_filter( array_map( 'absint', (array) $raw ) ) ) ), 0, 8 );
					break;
				case 'faqs':
					// Only real FAQs, in the order picked.
					$val = array();
					foreach ( array_values( array_unique( array_filter( array_map( 'absint', (array) $raw ) ) ) ) as $faq_id ) {
						if ( DNS_V4_FAQ_CPT === get_post_type( $faq_id ) ) {
							$val[] = $faq_id;
						}
					}
					$val = array_slice( $val, 0, isset( $f['max'] ) ? (int) $f['max'] : 8 );
					break;
				case 'faqcats':
					$val = array_values( array_filter( array_map( 'absint', (array) $raw ) ) );
					break;
				case 'ids':
					$val = array_values( array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
					break;
				case 'repeater':
					$val = dns_v4_sanitize_repeater( $raw, $f['sub'], isset( $f['rows'] ) ? (int) $f['rows'] : 12 );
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
			// Untouched pre-filled wording is not stored, so it keeps following the layout and the language.
			if ( ! empty( $f['prefill'] ) && is_string( $val ) && trim( wp_strip_all_tags( $val ) ) === trim( wp_strip_all_tags( dns_v4_faq_default( $f['prefill'] ) ) ) ) {
				$val = '';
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
 * The choices of a repeater "select" column, written "value=Label,value=Label".
 *
 * @param string $text Choice list.
 * @return string[] value => label.
 */
function dns_v4_repeater_choices( $text ) {
	$out = array();
	foreach ( explode( ',', (string) $text ) as $pair ) {
		$bits = array_map( 'trim', explode( '=', $pair, 2 ) );
		if ( '' !== $bits[0] ) {
			$out[ $bits[0] ] = isset( $bits[1] ) && '' !== $bits[1] ? $bits[1] : $bits[0];
		}
	}
	return $out;
}

/**
 * Clean the rows of a repeater field before saving. Column types follow
 * dns_v4_admin_repeater_row(): text, textarea, url, media (attachment ID), number,
 * date, select. Rows with nothing in them are dropped.
 *
 * @param mixed    $raw  Posted rows.
 * @param string[] $sub  Column specs, "type:Label (hint)".
 * @param int      $max  Most rows kept.
 * @return array[] Clean rows (empty array = nothing to save).
 */
function dns_v4_sanitize_repeater( $raw, $sub, $max = 12 ) {
	$rows = array();
	foreach ( is_array( $raw ) ? $raw : array() as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$clean = array();
		foreach ( $sub as $sk => $spec ) {
			$parts = explode( ':', $spec, 2 );
			$type  = rtrim( $parts[0], '*' );
			$v     = isset( $row[ $sk ] ) ? $row[ $sk ] : '';
			$v     = is_array( $v ) ? '' : $v;
			if ( 'media' === $type ) {
				$clean[ $sk ] = absint( $v );
			} elseif ( 'number' === $type ) {
				$clean[ $sk ] = '' === trim( (string) $v ) ? '' : absint( preg_replace( '/[^\d]/', '', (string) $v ) );
			} elseif ( 'date' === $type ) {
				$clean[ $sk ] = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $v ) ? (string) $v : '';
			} elseif ( 'url' === $type ) {
				$clean[ $sk ] = esc_url_raw( trim( (string) $v ) );
			} elseif ( 'textarea' === $type ) {
				$clean[ $sk ] = sanitize_textarea_field( $v );
			} elseif ( 'select' === $type ) {
				$hint         = isset( $parts[1] ) && preg_match( '/\((.*)\)$/u', $parts[1], $m ) ? $m[1] : '';
				$choices      = dns_v4_repeater_choices( $hint );
				$clean[ $sk ] = isset( $choices[ (string) $v ] ) ? (string) $v : (string) key( $choices );
			} else {
				$clean[ $sk ] = sanitize_text_field( $v );
			}
		}
		// A row that only holds a default choice (e.g. a platform) is empty.
		$filled = false;
		foreach ( $clean as $sk => $cv ) {
			$type = rtrim( (string) strtok( $sub[ $sk ], ':' ), '*' );
			if ( 'select' !== $type && '' !== $cv && 0 !== $cv ) {
				$filled = true;
			}
		}
		if ( $filled ) {
			$rows[] = $clean;
		}
	}
	return array_slice( $rows, 0, max( 1, (int) $max ) );
}

/**
 * Product fields.
 *
 * @return array
 */
function dns_v4_product_meta_fields() {
	return array(
		'_dsn_product_specs'         => array( 'type' => 'specs', 'label' => __( 'Specifications — one per line as “Label | Value” (e.g. Seats | 7 adults)', 'dns-theme-v4' ) ),
		'_dns_v4_badge'              => array( 'type' => 'text', 'label' => __( 'Card badge (e.g. Best Seller, Floor Model)', 'dns-theme-v4' ) ),
		'_dns_v4_buy_mode'           => array( 'type' => 'select', 'label' => __( 'Main button for this product', 'dns-theme-v4' ), 'options' => array( '' => __( 'Follow the site setting (Theme Settings → Shop)', 'dns-theme-v4' ) ) + dns_v4_buy_mode_choices() ),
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
		wp_add_inline_style( 'common', '.dns-v4-meta__row--editor{margin:16px 0}.dns-v4-meta__row--editor p{margin-bottom:6px}.dns-v4-media{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.dns-v4-media__preview img{max-height:60px;max-width:120px;border-radius:4px;display:block}.dns-v4-repeater__row{display:flex;gap:10px;align-items:flex-start;margin:0 0 10px;padding:10px;background:#f6f7f7;border:1px solid #e2e4e7;border-radius:6px}.dns-v4-repeater__fields{flex:1;display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:8px 12px}.dns-v4-repeater__fld{display:flex;flex-direction:column;gap:2px;font-size:12px;color:#50575e}.dns-v4-repeater__fld.is-wide{grid-column:span 2}.dns-v4-repeater__fld input[type=text],.dns-v4-repeater__fld input[type=url],.dns-v4-repeater__fld input[type=number],.dns-v4-repeater__fld input[type=date],.dns-v4-repeater__fld select,.dns-v4-repeater__fld textarea{width:100%;max-width:none}.dns-v4-repeater__remove{border:0;background:none;font-size:22px;line-height:1;cursor:pointer;color:#a00}.dns-v4-repeater__n{display:none}' );
	}
);

// ── Header: each page and post chooses its own ───────────────────────────────

/**
 * The header choices, for the Header box.
 *
 * @return string[] key => label ('' = the site's setting).
 */
function dns_v4_header_choices() {
	return array(
		''         => __( 'Site setting', 'dns-theme-v4' ),
		'classic'  => __( 'Classic — logo left, menu, CTA right', 'dns-theme-v4' ),
		'centered' => __( 'Boutique — centered logo, split navigation', 'dns-theme-v4' ),
		'overlay'  => __( 'Cinematic — transparent over the top of the page', 'dns-theme-v4' ),
	);
}

add_action(
	'add_meta_boxes',
	function ( $post_type ) {
		$types = get_post_types( array( 'public' => true ) );
		unset( $types['attachment'] );
		if ( ! isset( $types[ $post_type ] ) ) {
			return;
		}
		add_meta_box(
			'dns_v4_header_box',
			__( 'Header', 'dns-theme-v4' ),
			function ( $post ) {
				wp_nonce_field( 'dns_v4_header_box', 'dns_v4_header_nonce' );
				$value = (string) get_post_meta( $post->ID, '_dns_v4_header', true );
				echo '<p><label class="screen-reader-text" for="dns-v4-header">' . esc_html__( 'Header layout', 'dns-theme-v4' ) . '</label><select id="dns-v4-header" class="widefat" name="dns_v4_header">';
				foreach ( dns_v4_header_choices() as $key => $label ) {
					echo '<option value="' . esc_attr( $key ) . '"' . selected( $value, $key, false ) . '>' . esc_html( $label ) . '</option>';
				}
				$fade = (string) get_post_meta( $post->ID, '_dns_v4_header_gradient', true );
				echo '</select></p><p><label for="dns-v4-header-gradient"><strong>' . esc_html__( 'Dark fade behind the transparent header', 'dns-theme-v4' ) . '</strong></label><select id="dns-v4-header-gradient" class="widefat" name="dns_v4_header_gradient"><option value="">' . esc_html__( 'Site setting', 'dns-theme-v4' ) . '</option>';
				foreach ( dns_v4_header_gradient_choices() as $key => $label ) {
					echo '<option value="' . esc_attr( $key ) . '"' . selected( $fade, $key, false ) . '>' . esc_html( $label ) . '</option>';
				}
				echo '</select></p><p class="description">' . esc_html__( 'Cinematic is see-through over a dark picture or banner at the top of the page and turns solid when scrolling; on a page that starts light it turns solid by itself.', 'dns-theme-v4' ) . '</p>';
			},
			null,
			'side',
			'default'
		);
	}
);

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['dns_v4_header_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['dns_v4_header_nonce'] ) ), 'dns_v4_header_box' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
			return;
		}
		$value = isset( $_POST['dns_v4_header'] ) ? sanitize_key( wp_unslash( $_POST['dns_v4_header'] ) ) : '';
		if ( in_array( $value, array( 'classic', 'centered', 'overlay' ), true ) ) {
			update_post_meta( $post_id, '_dns_v4_header', $value );
		} else {
			delete_post_meta( $post_id, '_dns_v4_header' );
		}
		$fade = isset( $_POST['dns_v4_header_gradient'] ) ? sanitize_key( wp_unslash( $_POST['dns_v4_header_gradient'] ) ) : '';
		if ( in_array( $fade, array_keys( dns_v4_header_gradient_choices() ), true ) ) {
			update_post_meta( $post_id, '_dns_v4_header_gradient', $fade );
		} else {
			delete_post_meta( $post_id, '_dns_v4_header_gradient' );
		}
	}
);

// ── Blog posts: author section ────────────────────────────────────────────────

/**
 * Show the author section on this blog post? Follows Theme Settings
 * → Blog settings → "Show the author" unless the post overrides it.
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

/**
 * Product categories as a list of tick boxes (sub-categories indented).
 *
 * @param string $name     Input name (ends with []).
 * @param int[]  $selected Ticked term IDs.
 * @param int    $parent   Parent term (0 = top level).
 * @param int    $depth    Indent level.
 */
function dns_v4_meta_category_checks( $name, $selected, $parent = 0, $depth = 0 ) {
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $parent, 'hide_empty' => false, 'exclude' => $parent ? array() : array( (int) get_option( 'default_product_cat' ) ) ) );
	if ( ! $terms || is_wp_error( $terms ) ) {
		if ( ! $depth && ! $parent ) {
			echo '<em>' . esc_html__( 'No product categories yet.', 'dns-theme-v4' ) . '</em>';
		}
		return;
	}
	foreach ( $terms as $t ) {
		echo '<label class="dns-v4-checklist__row" style="padding-left:' . (int) ( $depth * 18 ) . 'px"><input type="checkbox" name="' . esc_attr( $name ) . '" value="' . (int) $t->term_id . '"' . checked( in_array( (int) $t->term_id, $selected, true ), true, false ) . '> ' . esc_html( html_entity_decode( $t->name ) ) . ' <small>(' . (int) $t->count . ')</small></label>';
		dns_v4_meta_category_checks( $name, $selected, (int) $t->term_id, $depth + 1 );
	}
}

/**
 * A product picker: type a name, click a result, it becomes a removable chip.
 * assets/js/admin.js talks to the dns_v4_product_search action below.
 *
 * @param string $name  Input name (ends with []).
 * @param int[]  $ids   Chosen IDs.
 * @param int    $max   Most items that can be chosen.
 * @param string $type  'product' (default) or the FAQ post type.
 */
function dns_v4_meta_product_picker( $name, $ids, $max = 8, $type = 'product' ) {
	$label = DNS_V4_FAQ_CPT === $type ? __( 'Type part of a question…', 'dns-theme-v4' ) : __( 'Type a product name…', 'dns-theme-v4' );
	echo '<span class="dns-v4-picker" data-product-picker data-post-type="' . esc_attr( $type ) . '" data-name="' . esc_attr( $name ) . '" data-max="' . (int) $max . '" data-nonce="' . esc_attr( wp_create_nonce( 'dns_v4_product_search' ) ) . '">';
	echo '<span class="dns-v4-picker__chips" data-picker-chips>';
	foreach ( array_filter( array_map( 'intval', (array) $ids ) ) as $id ) {
		$title = get_the_title( $id );
		if ( '' === $title ) {
			continue;
		}
		echo '<span class="dns-v4-picker__chip" data-id="' . (int) $id . '">' . esc_html( html_entity_decode( $title ) ) . '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . (int) $id . '"><button type="button" aria-label="' . esc_attr( sprintf( /* translators: %s: product name */ __( 'Remove %s', 'dns-theme-v4' ), html_entity_decode( $title ) ) ) . '" data-picker-remove>×</button></span>';
	}
	echo '</span>';
	echo '<input type="search" class="widefat" placeholder="' . esc_attr( $label ) . '" autocomplete="off" data-picker-search aria-label="' . esc_attr( $label ) . '">';
	echo '<span class="dns-v4-picker__results" data-picker-results hidden></span>';
	echo '</span>';
}

// Product search for the picker: editors only, with a nonce, a few results at a time.
add_action(
	'wp_ajax_dns_v4_product_search',
	function () {
		check_ajax_referer( 'dns_v4_product_search', 'nonce' );
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( null, 403 );
		}
		$q    = isset( $_GET['q'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_GET['q'] ) ), 0, 60 ) : '';
		$type = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : 'product';
		$type = in_array( $type, array( 'product', DNS_V4_FAQ_CPT ), true ) ? $type : 'product';
		$out  = array();
		if ( '' !== $q ) {
			$ids = get_posts(
				array(
					'post_type'      => $type,
					'post_status'    => 'publish',
					'posts_per_page' => 10,
					's'              => $q,
					'search_columns' => array( 'post_title' ), // Names only, so a word in an answer doesn't list the question.
					'fields'         => 'ids',
				)
			);
			foreach ( $ids as $id ) {
				$out[] = array( 'id' => (int) $id, 'title' => html_entity_decode( get_the_title( $id ) ) );
			}
		}
		wp_send_json_success( $out );
	}
);
