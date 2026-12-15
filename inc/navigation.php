<?php
/**
 * Navigation: builds one normalized tree (from a WP menu or automatically
 * from product categories + pages) and renders desktop mega menus and the
 * mobile drawer from it.
 *
 * Item shape: [ title, url, target?, desc?, media?, quote?, children[] ]. A
 * top item whose children themselves have children renders as a mega panel
 * (one column per child, any number, sized to fit); otherwise as a simple
 * dropdown.
 * `media` holds the menu item options from inc/menu-items.php (logo, slider
 * or video, full width, frame, hidden title, button, column title, icon).
 *
 * Also renders the top bar (left/right) and footer menus, with one level of
 * dropdown in the top bar.
 *
 * @package DNS_V4
 */

defined( 'ABSPATH' ) || exit;

/**
 * Normalized navigation tree.
 *
 * @return array
 */
function dns_v4_nav_tree() {
	static $tree = null;
	if ( null !== $tree ) {
		return $tree;
	}
	$locations = get_nav_menu_locations();
	if ( 'menu' === dns_v4_opt( 'nav_source' ) && ! empty( $locations['primary'] ) ) {
		$tree = dns_v4_nav_from_menu( (int) $locations['primary'] );
	}
	if ( empty( $tree ) ) {
		$tree = get_transient( dns_v4_l10n_key( 'dns_v4_auto_nav' ) );
		if ( false === $tree ) {
			$tree = dns_v4_nav_auto();
			set_transient( dns_v4_l10n_key( 'dns_v4_auto_nav' ), $tree, DAY_IN_SECONDS );
		}
	}
	return $tree;
}

// Rebuild the smart menu when catalog structure changes.
foreach ( array( 'created_product_cat', 'edited_product_cat', 'delete_product_cat', 'save_post_page', 'update_option_dns_v4_options' ) as $dns_v4_hook ) {
	add_action(
		$dns_v4_hook,
		function () {
			dns_v4_delete_lang_transient( 'dns_v4_auto_nav' );
		}
	);
}

/**
 * Tree from a WordPress menu.
 *
 * @param int $menu_id Menu.
 * @return array
 */
function dns_v4_nav_from_menu( $menu_id ) {
	$items = wp_get_nav_menu_items( $menu_id );
	if ( ! $items ) {
		return array();
	}
	$by_parent = array();
	foreach ( $items as $item ) {
		$by_parent[ (int) $item->menu_item_parent ][] = $item;
	}
	$build = function ( $parent ) use ( &$build, $by_parent ) {
		$out = array();
		foreach ( isset( $by_parent[ $parent ] ) ? $by_parent[ $parent ] : array() as $item ) {
			$out[] = array(
				'id'       => (int) $item->ID,
				'title'    => $item->title,
				'url'      => $item->url,
				'target'   => $item->target,
				'desc'     => $item->description,
				'media'    => dns_v4_menu_item_data( $item->ID ),
				'children' => $build( (int) $item->ID ),
			);
		}
		return $out;
	};
	return $build( 0 );
}

/**
 * Product category by its default-language slug, in the current language.
 *
 * @param string $slug Slug.
 * @return WP_Term|null
 */
function dns_v4_cat( $slug ) {
	return dns_v4_term( $slug, 'product_cat' );
}

/**
 * Children of a category as nav items.
 *
 * @param string $slug  Parent slug.
 * @param int    $limit Limit.
 * @return array
 */
function dns_v4_cat_children_items( $slug, $limit = 8 ) {
	$parent = dns_v4_cat( $slug );
	if ( ! $parent ) {
		return array();
	}
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $parent->term_id, 'hide_empty' => true, 'number' => $limit ) );
	$terms = dns_v4_sort_tiers( (array) $terms );
	$out   = array();
	foreach ( (array) $terms as $t ) {
		$out[] = array( 'title' => html_entity_decode( $t->name ), 'url' => get_term_link( $t ), 'children' => array() );
	}
	return $out;
}

/**
 * Order price-level terms Value → Advanced → Premium → Luxury (others keep their order).
 *
 * @param WP_Term[] $terms Terms.
 * @return WP_Term[]
 */
function dns_v4_sort_tiers( $terms ) {
	$rank = array_flip( array( 'value', 'advanced', 'premium', 'luxury' ) );
	usort(
		$terms,
		function ( $a, $b ) use ( $rank ) {
			$sa = dns_v4_term_slug( $a );
			$sb = dns_v4_term_slug( $b );
			$ra = isset( $rank[ $sa ] ) ? $rank[ $sa ] : 99;
			$rb = isset( $rank[ $sb ] ) ? $rank[ $sb ] : 99;
			return $ra - $rb;
		}
	);
	return $terms;
}

/**
 * Find a page by (default-language) title keyword; returns its translation in
 * the current language.
 *
 * @param string $needle Keyword.
 * @return WP_Post|null
 */
function dns_v4_find_page( $needle ) {
	static $cache = array();
	$key = dns_v4_lang_key( $needle );
	if ( array_key_exists( $key, $cache ) ) {
		return $cache[ $key ];
	}
	$found = dns_v4_in_lang(
		dns_v4_default_lang(),
		function () use ( $needle ) {
			foreach ( get_pages( array( 'post_status' => 'publish' ) ) as $page ) {
				if ( false !== stripos( $page->post_title, $needle ) ) {
					return $page;
				}
			}
			return null;
		}
	);
	if ( $found ) {
		$id    = dns_v4_tr_id( $found->ID, 'page' );
		$found = $id === (int) $found->ID ? $found : get_post( $id );
	}
	$cache[ $key ] = $found ? $found : null;
	return $cache[ $key ];
}

/**
 * Smart navigation built from the store's categories and pages.
 *
 * @return array
 */
function dns_v4_nav_auto() {
	$tree  = array();
	$front = home_url( '/' );

	// Hot tubs mega.
	$tubs = dns_v4_cat( 'hot-tubs' );
	if ( $tubs ) {
		$cols = array();
		$hs   = dns_v4_cat( 'hot-spring-spas' );
		if ( $hs ) {
			$cols[] = array(
				'title'    => sprintf( /* translators: %s: brand / category name */ __( '%s Collections', 'dns-theme-v4' ), html_entity_decode( $hs->name ) ),
				'url'      => get_term_link( $hs ),
				'children' => array_merge( dns_v4_cat_children_items( 'hot-spring-spas' ), array( array( 'title' => __( 'View all models', 'dns-theme-v4' ), 'url' => get_term_link( $hs ), 'children' => array(), 'more' => true ) ) ),
			);
		}
		$val = dns_v4_cat_children_items( 'hot-tub-value' );
		$fm  = dns_v4_cat( 'floor-models' );
		if ( $fm ) {
			$val[] = array( 'title' => __( 'Floor & showroom models', 'dns-theme-v4' ), 'url' => get_term_link( $fm ), 'children' => array() );
		}
		if ( $val ) {
			$cols[] = array( 'title' => __( 'Shop by price level', 'dns-theme-v4' ), 'url' => '', 'children' => $val );
		}
		$help   = array(
			array( 'title' => __( 'Hot tub finder quiz', 'dns-theme-v4' ), 'url' => $front . '#finder', 'children' => array() ),
			array( 'title' => __( 'Explore my options', 'dns-theme-v4' ), 'url' => '#quote', 'children' => array() ),
			array( 'title' => __( 'Financing options', 'dns-theme-v4' ), 'url' => $front . '#financing', 'children' => array() ),
		);
		$hs101  = dns_v4_term( 'hot-tub-101', 'category' );
		if ( $hs101 ) {
			$help[] = array( 'title' => __( 'Hot Tub 101 guides', 'dns-theme-v4' ), 'url' => get_category_link( $hs101 ), 'children' => array() );
		}
		$cols[] = array( 'title' => __( 'Buying help', 'dns-theme-v4' ), 'url' => '', 'children' => $help );

		$tree[] = array(
			'title'    => __( 'Hot Tubs', 'dns-theme-v4' ),
			'url'      => get_term_link( $hs ? $hs : $tubs ),
			'children' => $cols,
			'feature'  => array(
				'image' => dns_v4_opt( 'hero_image' ),
				'title' => __( 'Shop local. We’ll help with financing.', 'dns-theme-v4' ),
				'text'  => __( 'A locally owned team, not a big-box store — come visit us.', 'dns-theme-v4' ),
				'cta'   => dns_v4_opt( 'quote_label' ),
			),
		);
	}

	// Saunas / cold plunge / swim spa interest pages.
	foreach ( array( 'Swim Spa' => __( 'Swim Spas', 'dns-theme-v4' ), 'Sauna' => __( 'Saunas', 'dns-theme-v4' ), 'Plunge' => __( 'Cold Plunge', 'dns-theme-v4' ) ) as $needle => $label ) {
		$page = dns_v4_find_page( $needle );
		if ( $page ) {
			$tree[] = array( 'title' => $label, 'url' => get_permalink( $page ), 'children' => array() );
		}
	}

	// Water care & accessories mega.
	$store = array();
	foreach ( array( 'spa-water-care', 'pool-water-care', 'hot-spring-spas-water-care', 'hot-spring-spas-accessories' ) as $slug ) {
		$t = dns_v4_cat( $slug );
		if ( ! $t ) {
			continue;
		}
		$kids = dns_v4_cat_children_items( $slug, 6 );
		if ( ! $kids ) {
			// Grandchildren (e.g. Spa Water Care → SpaGuard → …) are flattened one level.
			$sub = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $t->term_id, 'hide_empty' => false ) );
			foreach ( (array) $sub as $s ) {
				$kids[] = array( 'title' => html_entity_decode( $s->name ), 'url' => get_term_link( $s ), 'children' => array() );
			}
		}
		$store[] = array( 'title' => html_entity_decode( $t->name ), 'url' => get_term_link( $t ), 'children' => $kids );
	}
	if ( $store ) {
		$estore = dns_v4_page( 'e-store' );
		$tree[] = array(
			'title'    => __( 'Water Care & Shop', 'dns-theme-v4' ),
			'url'      => $estore ? get_permalink( $estore ) : get_permalink( wc_get_page_id( 'shop' ) ),
			'children' => $store,
			'feature'  => array(
				'image' => 0,
				'title' => __( 'Free in-store water testing', 'dns-theme-v4' ),
				'text'  => __( 'Bring a sample — we’ll tell you exactly what your spa needs.', 'dns-theme-v4' ),
				'cta'   => __( 'Shop water care', 'dns-theme-v4' ),
				'url'   => $estore ? get_permalink( $estore ) : get_permalink( wc_get_page_id( 'shop' ) ),
			),
		);
	}

	// Blog.
	$blog = (int) get_option( 'page_for_posts' );
	if ( $blog ) {
		$tree[] = array( 'title' => __( 'Blog', 'dns-theme-v4' ), 'url' => get_permalink( $blog ), 'children' => array() );
	}

	// Visit / contact.
	$contact = dns_v4_page( 'contact' );
	$tree[]  = array( 'title' => __( 'Visit Us', 'dns-theme-v4' ), 'url' => $contact ? get_permalink( $contact ) : $front . '#showrooms', 'children' => array() );

	return $tree;
}

/**
 * Is a URL the current page?
 *
 * @param string $url URL.
 * @return bool
 */
function dns_v4_is_current( $url ) {
	if ( ! $url || '#' === $url[0] ) {
		return false;
	}
	$current = trailingslashit( strtok( home_url( add_query_arg( array() ) ), '?' ) );
	return trailingslashit( strtok( $url, '?' ) ) === $current;
}

/**
 * Link attributes for a nav item ("#quote" opens the quote drawer).
 *
 * @param array $item Item.
 * @return string
 */
function dns_v4_nav_href( $item ) {
	if ( isset( $item['url'] ) && '#quote' === $item['url'] ) {
		return 'href="#quote" data-quote data-source="menu"';
	}
	$url    = isset( $item['url'] ) && $item['url'] ? $item['url'] : '#';
	$target = isset( $item['target'] ) && '_blank' === $item['target'] ? ' target="_blank" rel="noopener"' : '';
	return 'href="' . esc_url( $url ) . '"' . $target . ( dns_v4_is_current( $url ) ? ' aria-current="page"' : '' );
}

/**
 * Has the item a real destination (not empty or "#")?
 *
 * @param array $item Item.
 * @return bool
 */
function dns_v4_nav_has_url( $item ) {
	return ! empty( $item['url'] ) && '#' !== $item['url'];
}

/**
 * The item's menu options (inc/menu-items.php), or empty ones.
 *
 * @param array $item Item.
 * @return array
 */
function dns_v4_nav_media( $item ) {
	return isset( $item['media'] ) ? $item['media'] : dns_v4_menu_item_defaults();
}

/**
 * Item label: optional media, then the title (left out when "Hide
 * navigation title" is on — the media then carries it as alt text).
 *
 * @param array  $item       Item.
 * @param string $media      'image' (logo only) | 'full' (logo, slider or video) | '' (none).
 * @param string $class      Media classes.
 * @param string $title_wrap Classes for a <span> around the title ('' = none).
 * @return string HTML.
 */
function dns_v4_nav_label( $item, $media, $class, $title_wrap = '' ) {
	$m    = dns_v4_nav_media( $item );
	$alt  = $m['hide_title'] ? $item['title'] : '';
	$html = '';
	if ( 'full' === $media ) {
		$html = dns_v4_menu_media_html( $m, $class, $alt );
	} elseif ( 'image' === $media ) {
		$html = dns_v4_menu_image_html( $m, $class, $alt );
	}
	$price = dns_v4_menu_price_html( $m );
	// Only a large image carries the badge on its corner; a small logo keeps it beside it.
	$big   = false !== strpos( $class, 'h-auto' );
	$badge = dns_v4_menu_badge_html( $m, $html && $big );
	if ( $html && $badge && $big ) {
		// With an image or video the badge sits on its bottom-right corner instead of after the title.
		$html = '<span class="relative block w-fit max-w-full">' . $html . $badge . '</span>';
		$badge = '';
	}
	if ( ! $html && ! $price && $m['hide_title'] ) {
		$m['hide_title'] = false; // Never leave a link without a name.
	}
	if ( ! $m['hide_title'] ) {
		$html .= $title_wrap ? '<span class="' . esc_attr( $title_wrap ) . '">' . esc_html( $item['title'] ) . '</span>' : esc_html( $item['title'] );
	} elseif ( ! $html ) {
		// Only the price signs show: the title stays for screen readers.
		$html .= '<span class="sr-only">' . esc_html( $item['title'] ) . '</span>';
	}
	if ( ! empty( $m['subtle'] ) && ! $m['button'] && ! $m['column_title'] ) {
		// A secondary choice: smaller and lighter than its neighbours (the link keeps its colour).
		$html = '<span class="text-[13px] font-normal">' . $html . '</span>';
	}
	return $html . $price . $badge;
}

/**
 * Light grey divider line before a link with "Divider line above this item"
 * on (mega menu columns and dropdowns). Decorative, so hidden from screen readers.
 *
 * @param array  $m     Item options.
 * @param string $space Padding classes around the line.
 * @return string HTML ('' when the item has no divider).
 */
function dns_v4_nav_divider( $m, $space ) {
	// Padding, not margin: the list's space-y rule would override a margin.
	return empty( $m['divider'] ) ? '' : '<li class="' . esc_attr( $space ) . '" aria-hidden="true"><span class="block h-px bg-ink/15"></span></li>';
}

/**
 * Size classes for media in a mega column: full width or compact.
 *
 * @param array  $item    Item.
 * @param string $compact Compact classes.
 * @return string
 */
function dns_v4_nav_media_class( $item, $compact ) {
	return dns_v4_nav_media( $item )['full'] ? 'block h-auto w-[300px] max-w-full rounded-btn' : $compact;
}

/**
 * Size classes for an image in a mega menu link list. A logo on a light tile (the "Background behind
 * image" option) always gets the same box, with the picture fitted inside it, so a brand logo that
 * is square or very wide can't make its tile taller than the others. A photo keeps its own shape.
 *
 * @param array $item Menu item.
 * @return string Classes.
 */
function dns_v4_nav_logo_class( $item ) {
	$m = dns_v4_nav_media( $item );
	if ( $m['bg'] && 1 === count( $m['images'] ) && ! $m['video'] ) {
		return 'block h-14 w-[170px] max-w-full object-contain';
	}
	return dns_v4_nav_media_class( $item, 'block h-auto w-[170px] max-w-full' );
}

/**
 * Desktop navigation.
 *
 * @param array  $items Items.
 * @param string $tone  'dark' text on light header | 'light' text on transparent.
 */
function dns_v4_nav_desktop( $items, $tone = 'dark' ) {
	if ( ! $items ) {
		return;
	}
	echo '<ul class="dns-v4-nav flex items-center gap-1 lg:max-xl:gap-0 xl:gap-2">';
	foreach ( $items as $i => $item ) {
		$has     = ! empty( $item['children'] );
		$is_mega = $has && count( array_filter( $item['children'], function ( $c ) { return ! empty( $c['children'] ); } ) ) > 0;
		$id      = 'nav-panel-' . sanitize_title( $item['title'] ) . '-' . $i;
		$m       = dns_v4_nav_media( $item );
		$label   = dns_v4_nav_label( $item, 'image', 'h-5 w-auto' );

		// Mega panels span the header bar, so their <li> must not be the positioning context.
		echo '<li class="' . ( $is_mega ? '' : 'relative' ) . '" data-nav-item>';
		if ( $has ) {
			echo '<button type="button" class="nav-link group" aria-expanded="false" aria-controls="' . esc_attr( $id ) . '" data-nav-toggle' . ( $m['hide_title'] ? ' aria-label="' . esc_attr( $item['title'] ) . '"' : '' ) . '>';
			echo $label . dns_v4_icon( 'chevron', 'h-4 w-4 transition-transform group-aria-expanded:rotate-180', 2 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</button>';
		} else {
			echo '<a ' . dns_v4_nav_href( $item ) . ' class="' . ( $m['button'] ? 'btn btn-accent btn-sm' : 'nav-link' ) . '">' . $label . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ( $is_mega ) {
			dns_v4_mega_panel( $item, $id );
		} elseif ( $has ) {
			echo '<div id="' . esc_attr( $id ) . '" class="nav-panel nav-dropdown" hidden><ul class="py-2">';
			foreach ( $item['children'] as $child ) {
				$cm = dns_v4_nav_media( $child );
				echo dns_v4_nav_divider( $cm, 'px-4 py-1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				if ( $cm['button'] ) {
					echo '<li class="px-2 py-1"><a ' . dns_v4_nav_href( $child ) . ' class="btn btn-accent btn-sm w-full">' . dns_v4_nav_label( $child, 'image', 'h-5 w-auto' ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				} else {
					// A "full width" image is shown large here too (the badge then sits on its corner).
					$big = $cm['full'] && $cm['images'];
					echo '<li><a ' . dns_v4_nav_href( $child ) . ' class="' . ( $big ? 'block' : 'flex items-center gap-2' ) . ' rounded-btn px-4 py-2.5 text-[15px] text-ink/80 hover:bg-surface hover:text-primary">' . dns_v4_nav_label( $child, 'image', $big ? 'block h-auto w-[170px] max-w-full' : 'h-6 w-auto' ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
			}
			if ( dns_v4_nav_has_url( $item ) ) {
				echo '<li class="mt-1 border-t border-ink/10 pt-1"><a href="' . esc_url( $item['url'] ) . '" class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-action hover:underline">' . esc_html__( 'View all', 'dns-theme-v4' ) . dns_v4_icon( 'arrow', 'h-4 w-4' ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</ul></div>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Mega panel for an item with column children. The panel is as wide as its
 * columns need — one column per child, any number of them, in one row
 * while they fit the window — and sits centered under its menu item
 * (assets/js/app.js keeps it on screen).
 *
 * @param array  $item Item.
 * @param string $id   Panel id.
 */
function dns_v4_mega_panel( $item, $id ) {
	$feature = isset( $item['feature'] ) ? $item['feature'] : null;
	echo '<div id="' . esc_attr( $id ) . '" class="nav-panel nav-mega" hidden>';
	echo '<div class="nav-mega__body flex items-start gap-10 px-8 py-9">';
	// All columns sit in one row while they fit the window; more wrap onto a second row.
	echo '<div class="flex min-w-0 flex-wrap gap-x-10 gap-y-8">';
	foreach ( $item['children'] as $col ) {
		$cm = dns_v4_nav_media( $col );
		echo '<div class="w-max min-w-[9rem] max-w-[19rem]" data-mega-col>';
		// A heading with block media (full width, slider or video) stacks it above the title.
		$block = $cm['full'] || $cm['video'] || count( $cm['images'] ) > 1;
		$label = dns_v4_nav_label( $col, 'full', dns_v4_nav_media_class( $col, $block ? 'block h-auto w-[170px] max-w-full' : 'h-6 w-auto' ) );
		$wrap  = $block ? 'grid justify-items-start gap-3' : 'inline-flex items-center gap-2';
		if ( $cm['button'] && dns_v4_nav_has_url( $col ) ) {
			echo '<a ' . dns_v4_nav_href( $col ) . ' class="btn btn-accent btn-sm">' . $label . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} elseif ( dns_v4_nav_has_url( $col ) ) {
			echo '<a ' . dns_v4_nav_href( $col ) . ' class="eyebrow ' . esc_attr( $wrap ) . ' text-ink hover:underline">' . $label . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			echo '<p class="eyebrow ' . esc_attr( $wrap ) . ' text-ink">' . $label . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( ! empty( $col['children'] ) ) {
			dns_v4_mega_links( $col['children'], 'mt-4 space-y-1' );
		}
		echo '</div>';
	}
	echo '</div>';

	if ( $feature ) {
		$img = ! empty( $feature['image'] ) ? (int) $feature['image'] : 0;
		echo '<div class="relative isolate flex min-h-[260px] w-[300px] shrink-0 flex-col justify-end overflow-hidden rounded-card bg-ink p-6 text-white">';
		if ( $img ) {
			echo dns_v4_img( $img, 'dns-v4-card', array( 'class' => 'absolute inset-0 -z-10 h-full w-full object-cover opacity-70', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			echo '<div class="absolute inset-0 -z-10 bg-gradient-to-br from-primary to-ink"></div>';
		}
		echo '<div class="absolute inset-0 -z-10 bg-gradient-to-t from-ink via-ink/40 to-transparent"></div>';
		echo '<p class="font-display text-2xl leading-tight">' . esc_html( $feature['title'] ) . '</p>';
		echo '<p class="mt-2 text-sm text-white/75">' . esc_html( $feature['text'] ) . '</p>';
		if ( ! empty( $feature['url'] ) ) {
			echo '<a href="' . esc_url( $feature['url'] ) . '" class="btn btn-accent btn-sm mt-5 self-start">' . esc_html( $feature['cta'] ) . '</a>';
		} else {
			echo dns_v4_quote_button( $feature['cta'], 'btn btn-accent btn-sm mt-5 self-start', array( 'source' => 'mega-menu', 'interest' => 'Hot Tubs' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
	}
	echo '</div></div>';
}

/**
 * Links inside a mega column, at any depth: plain links, links with media
 * (stacked above the title), buttons and "column title" headings. Deeper
 * levels nest under their parent link.
 *
 * @param array  $links Items.
 * @param string $class List classes.
 */
function dns_v4_mega_links( $links, $class ) {
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $links as $link ) {
		$lm   = dns_v4_nav_media( $link );
		$more = ! empty( $link['more'] );
		echo dns_v4_nav_divider( $lm, 'py-1.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $lm['column_title'] ) {
			// A second heading further down the column; padding (not margin) so space-y can't cancel it.
			echo '<li class="pt-5">';
			$label = dns_v4_nav_label( $link, 'full', dns_v4_nav_media_class( $link, 'h-6 w-auto' ) );
			if ( dns_v4_nav_has_url( $link ) ) {
				echo '<a ' . dns_v4_nav_href( $link ) . ' class="eyebrow inline-flex items-center gap-2 text-ink hover:underline">' . $label . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				echo '<p class="eyebrow inline-flex items-center gap-2 text-ink">' . $label . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		} elseif ( $lm['button'] ) {
			echo '<li class="py-1.5"><a ' . dns_v4_nav_href( $link ) . ' class="btn btn-accent btn-sm min-h-[4.5rem] w-full text-center">' . dns_v4_nav_label( $link, 'image', 'h-5 w-auto' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} elseif ( $lm['images'] || $lm['video'] ) {
			echo '<li><a ' . dns_v4_nav_href( $link ) . ' class="group/l grid justify-items-start gap-1.5 py-2 text-[15px] text-action">' . dns_v4_nav_label( $link, 'full', dns_v4_nav_logo_class( $link ), 'link-underline' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			// The arrow follows the text directly, so link and arrow read as one.
			echo '<li><a ' . dns_v4_nav_href( $link ) . ' class="group/l inline-flex items-center gap-1.5 rounded-btn py-2 text-[15px] text-action' . ( $more ? ' font-semibold' : '' ) . '"><span class="' . ( $lm['hide_title'] ? 'sr-only' : 'link-underline' ) . '">' . esc_html( $link['title'] ) . '</span>' . dns_v4_menu_price_html( $lm ) . dns_v4_icon( 'arrow', 'h-4 w-4 shrink-0 -translate-x-1 opacity-0 transition group-hover/l:translate-x-0 group-hover/l:opacity-100 group-focus-visible/l:translate-x-0 group-focus-visible/l:opacity-100' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( ! empty( $link['children'] ) ) {
			dns_v4_mega_links( $link['children'], 'mt-1 space-y-1' );
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Mobile drawer navigation: a drill-down. Tapping an item with children
 * shows just its children, with a "Back" bar to return one level, however
 * deep the menu goes. Every level is its own panel; without JavaScript all
 * panels are listed one after another and parent links jump to them.
 *
 * @param array $items Items.
 */
function dns_v4_nav_mobile( $items ) {
	$queue = array(
		array(
			'id'    => 'm-nav-root',
			'items' => $items,
			'item'  => null,
			'back'  => '',
			'up'    => '',
		),
	);
	$n     = 0;
	echo '<div class="m-nav" data-drill>';
	while ( $queue ) {
		$panel = array_shift( $queue );
		$root  = null === $panel['item'];
		echo '<div id="' . esc_attr( $panel['id'] ) . '" class="m-nav__panel' . ( $root ? ' is-active' : '' ) . '" data-drill-panel>';
		if ( ! $root ) {
			$parent = $panel['item'];
			/* translators: %s: parent menu item, e.g. "Hot Tubs" */
			$back = '' === $panel['up'] ? __( 'Back to Menu', 'dns-theme-v4' ) : sprintf( __( 'Back to %s', 'dns-theme-v4' ), $panel['up'] );
			echo '<a href="#' . esc_attr( $panel['back'] ) . '" class="m-nav__back flex items-center gap-2 border-b border-ink/10 py-4 text-sm font-semibold text-action" data-drill-to="' . esc_attr( $panel['back'] ) . '">' . dns_v4_icon( 'arrow-l', 'h-4 w-4' ) . esc_html( $back ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<p class="pt-5 font-display text-2xl text-ink">' . esc_html( $parent['title'] ) . '</p>';
			if ( dns_v4_nav_has_url( $parent ) ) {
				/* translators: %s: menu section, e.g. "Hot Tubs" */
				echo '<a ' . dns_v4_nav_href( $parent ) . ' class="mt-1 inline-flex items-center gap-2 text-sm font-semibold text-action hover:underline">' . esc_html( sprintf( __( 'View all %s', 'dns-theme-v4' ), $parent['title'] ) ) . dns_v4_icon( 'arrow', 'h-4 w-4' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}
		$text = $root ? 'font-display text-xl text-ink' : 'text-[17px] text-ink/85';
		echo '<ul class="' . ( $root ? '' : 'mt-3 ' ) . 'divide-y divide-ink/10">';
		foreach ( $panel['items'] as $item ) {
			$m     = dns_v4_nav_media( $item );
			$label = dns_v4_nav_label( $item, 'image', 'h-7 w-auto max-w-[140px]', '' );
			echo '<li>';
			if ( ! empty( $item['children'] ) ) {
				$child   = 'm-nav-' . ( ++$n );
				$queue[] = array(
					'id'    => $child,
					'items' => $item['children'],
					'item'  => $item,
					'back'  => $panel['id'],
					'up'    => $root ? '' : $panel['item']['title'],
				);
				// The link keeps its own page for no-JS visitors when it has one; JS drills down instead.
				$href = dns_v4_nav_has_url( $item ) ? 'href="' . esc_url( $item['url'] ) . '"' : 'href="#' . esc_attr( $child ) . '"';
				echo '<a ' . $href . ' class="flex items-center justify-between gap-3 py-4 ' . esc_attr( $text ) . '" data-drill-to="' . esc_attr( $child ) . '" aria-controls="' . esc_attr( $child ) . '"' . ( $m['hide_title'] ? ' aria-label="' . esc_attr( $item['title'] ) . '"' : '' ) . '><span class="flex items-center gap-3">' . $label . '</span>' . dns_v4_icon( 'chevron', 'h-5 w-5 shrink-0 -rotate-90 text-ink/40' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} elseif ( $m['button'] ) {
				echo '<div class="py-3"><a ' . dns_v4_nav_href( $item ) . ' class="btn btn-accent w-full">' . $label . '</a></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				echo '<a ' . dns_v4_nav_href( $item ) . ' class="flex items-center justify-between gap-3 py-4 ' . esc_attr( $text ) . '"><span class="flex items-center gap-3">' . $label . '</span>' . dns_v4_icon( 'arrow', 'h-5 w-5 shrink-0 text-ink/30' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</li>';
		}
		echo '</ul></div>';
	}
	echo '</div>';
}

/**
 * Top-level items of a menu location (with one level of children), or the
 * fallback links.
 *
 * @param string $location Location.
 * @param array  $fallback Fallback items [title => url].
 * @return array Items.
 */
function dns_v4_menu_location_items( $location, $fallback = array() ) {
	$locations = get_nav_menu_locations();
	$items     = array();
	if ( ! empty( $locations[ $location ] ) ) {
		foreach ( dns_v4_nav_from_menu( (int) $locations[ $location ] ) as $item ) {
			// "#" placeholders are kept when they open a dropdown of real links.
			if ( dns_v4_nav_has_url( $item ) || ! empty( $item['children'] ) ) {
				$items[] = $item;
			}
		}
	}
	if ( ! $items ) {
		foreach ( $fallback as $title => $url ) {
			$items[] = array(
				'title'    => $title,
				'url'      => $url,
				'children' => array(),
			);
		}
	}
	return $items;
}

/**
 * One small link (footer / top bar): icon or logo, title, or a button.
 *
 * @param array  $item  Item.
 * @param string $class Link class.
 * @param string $after HTML after the label (e.g. a chevron).
 * @return string HTML.
 */
function dns_v4_menu_link_html( $item, $class, $after = '' ) {
	$m     = dns_v4_nav_media( $item );
	$label = dns_v4_nav_label( $item, 'image', 'h-4 w-auto' );
	if ( $m['icon'] ) {
		$label = dns_v4_icon( $m['icon'], 'h-3.5 w-3.5 shrink-0' ) . $label;
	}
	$classes = $m['button'] ? 'inline-flex items-center gap-1.5 rounded-full bg-accent px-3 py-1 font-semibold text-on-accent transition hover:brightness-110' : ( $m['icon'] || $after ? 'inline-flex items-center gap-1.5 ' : '' ) . $class;
	$aria    = $m['hide_title'] ? ' aria-label="' . esc_attr( $item['title'] ) . '"' : '';
	if ( ! dns_v4_nav_has_url( $item ) ) {
		return '<button type="button" class="' . esc_attr( $classes ) . '" aria-haspopup="true"' . $aria . '>' . $label . $after . '</button>';
	}
	return '<a ' . dns_v4_nav_href( $item ) . ' class="' . esc_attr( $classes ) . '"' . $aria . '>' . $label . $after . '</a>';
}

/**
 * Simple list of links from a menu location (footer / bottom bar), with
 * each item's icon, logo or button style.
 *
 * @param string $location Location.
 * @param string $class    Link class.
 * @param array  $fallback Fallback items [title => url].
 */
function dns_v4_menu_links( $location, $class, $fallback = array() ) {
	foreach ( dns_v4_menu_location_items( $location, $fallback ) as $item ) {
		if ( dns_v4_nav_has_url( $item ) ) {
			echo '<li>' . dns_v4_menu_link_html( $item, $class ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
}

/**
 * Top bar menu (left or right): links, and one level of dropdown under an
 * item with children (opens on hover, keyboard focus or tap).
 *
 * @param string $location Location.
 * @param string $align    Dropdown alignment: 'left' | 'right'.
 * @param array  $fallback Fallback items [title => url].
 */
function dns_v4_utility_menu( $location, $align, $fallback = array() ) {
	foreach ( dns_v4_menu_location_items( $location, $fallback ) as $i => $item ) {
		if ( empty( $item['children'] ) ) {
			echo '<li>' . dns_v4_menu_link_html( $item, 'text-action hover:underline' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			continue;
		}
		$id = 'util-' . sanitize_key( $location ) . '-' . $i;
		echo '<li class="group relative" data-util-menu>';
		echo str_replace( '<a ', '<a aria-haspopup="true" aria-controls="' . esc_attr( $id ) . '" ', dns_v4_menu_link_html( $item, 'text-action hover:underline', dns_v4_icon( 'chevron', 'h-3 w-3 transition-transform group-hover:rotate-180 group-focus-within:rotate-180', 2 ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<ul id="' . esc_attr( $id ) . '" class="util-menu absolute top-full z-50 hidden min-w-[13rem] rounded-card bg-white p-2 text-[14px] text-ink shadow-lift ring-1 ring-ink/5 group-hover:block group-focus-within:block ' . ( 'right' === $align ? 'right-0' : 'left-0' ) . '">';
		foreach ( $item['children'] as $child ) {
			if ( dns_v4_nav_has_url( $child ) ) {
				echo '<li>' . dns_v4_menu_link_html( $child, 'flex rounded-btn px-3 py-2 text-ink/80 hover:bg-surface hover:text-primary' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}
		echo '</ul></li>';
	}
}
