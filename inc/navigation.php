<?php
/**
 * Navigation: builds one normalized tree (from a WP menu or automatically
 * from product categories + pages) and renders desktop mega menus and the
 * mobile drawer from it.
 *
 * Item shape: [ title, url, desc?, image?, quote?, children[] ]. A top item
 * whose children themselves have children renders as a mega panel (columns);
 * otherwise as a simple dropdown.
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
				'title'    => $item->title,
				'url'      => $item->url,
				'desc'     => $item->description,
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
			array( 'title' => __( 'Book a private wet test', 'dns-theme-v4' ), 'url' => '#quote', 'quote' => __( 'Wet test', 'dns-theme-v4' ), 'children' => array() ),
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
				'title' => __( 'Feel it before you buy', 'dns-theme-v4' ),
				'text'  => __( 'Book a private 30-minute wet test at our showroom.', 'dns-theme-v4' ),
				'cta'   => __( 'Book a wet test', 'dns-theme-v4' ),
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

	// Journal.
	$blog = (int) get_option( 'page_for_posts' );
	if ( $blog ) {
		$tree[] = array( 'title' => __( 'Journal', 'dns-theme-v4' ), 'url' => get_permalink( $blog ), 'children' => array() );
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
	$url = isset( $item['url'] ) && $item['url'] ? $item['url'] : '#';
	return 'href="' . esc_url( $url ) . '"' . ( dns_v4_is_current( $url ) ? ' aria-current="page"' : '' );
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
	echo '<ul class="dns-v4-nav flex items-center gap-1 xl:gap-2">';
	foreach ( $items as $i => $item ) {
		$has    = ! empty( $item['children'] );
		$is_mega = $has && count( array_filter( $item['children'], function ( $c ) { return ! empty( $c['children'] ); } ) ) > 0;
		$id     = 'nav-panel-' . sanitize_title( $item['title'] ) . '-' . $i;

		// Mega panels span the header bar, so their <li> must not be the positioning context.
		echo '<li class="' . ( $is_mega ? '' : 'relative' ) . '" data-nav-item>';
		if ( $has ) {
			echo '<button type="button" class="nav-link group" aria-expanded="false" aria-controls="' . esc_attr( $id ) . '" data-nav-toggle>';
			echo esc_html( $item['title'] ) . dns_v4_icon( 'chevron', 'h-4 w-4 transition-transform group-aria-expanded:rotate-180', 2 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</button>';
		} else {
			echo '<a ' . dns_v4_nav_href( $item ) . ' class="nav-link">' . esc_html( $item['title'] ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ( $is_mega ) {
			dns_v4_mega_panel( $item, $id );
		} elseif ( $has ) {
			echo '<div id="' . esc_attr( $id ) . '" class="nav-panel nav-dropdown" hidden><ul class="py-2">';
			foreach ( $item['children'] as $child ) {
				echo '<li><a ' . dns_v4_nav_href( $child ) . ' class="block rounded-btn px-4 py-2.5 text-[15px] text-ink/80 hover:bg-surface hover:text-primary">' . esc_html( $child['title'] ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			if ( ! empty( $item['url'] ) && '#' !== $item['url'] ) {
				echo '<li class="mt-1 border-t border-ink/10 pt-1"><a href="' . esc_url( $item['url'] ) . '" class="flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-primary">' . esc_html__( 'View all', 'dns-theme-v4' ) . dns_v4_icon( 'arrow', 'h-4 w-4' ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</ul></div>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Mega panel for an item with column children.
 *
 * @param array  $item Item.
 * @param string $id   Panel id.
 */
function dns_v4_mega_panel( $item, $id ) {
	$feature = isset( $item['feature'] ) ? $item['feature'] : null;
	echo '<div id="' . esc_attr( $id ) . '" class="nav-panel nav-mega" hidden>';
	echo '<div class="container-x grid gap-10 py-10 ' . ( $feature ? 'lg:grid-cols-[1fr_320px]' : '' ) . '">';
	echo '<div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-' . esc_attr( min( 4, max( 2, count( $item['children'] ) ) ) ) . '">';
	foreach ( $item['children'] as $col ) {
		echo '<div>';
		if ( ! empty( $col['url'] ) && '#' !== $col['url'] ) {
			echo '<a href="' . esc_url( $col['url'] ) . '" class="eyebrow text-primary hover:text-accent">' . esc_html( $col['title'] ) . '</a>';
		} else {
			echo '<p class="eyebrow text-primary">' . esc_html( $col['title'] ) . '</p>';
		}
		echo '<ul class="mt-4 space-y-1">';
		foreach ( (array) $col['children'] as $link ) {
			$more = ! empty( $link['more'] );
			echo '<li><a ' . dns_v4_nav_href( $link ) . ' class="group/l flex items-center justify-between gap-3 rounded-btn py-2 pr-2 text-[15px] ' . ( $more ? 'font-semibold text-primary' : 'text-ink/80 hover:text-ink' ) . '"><span class="link-underline">' . esc_html( $link['title'] ) . '</span>' . dns_v4_icon( 'arrow', 'h-4 w-4 -translate-x-1 opacity-0 transition group-hover/l:translate-x-0 group-hover/l:opacity-100' ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</ul></div>';
	}
	echo '</div>';

	if ( $feature ) {
		$img = ! empty( $feature['image'] ) ? (int) $feature['image'] : 0;
		echo '<div class="relative isolate flex min-h-[260px] flex-col justify-end overflow-hidden rounded-card bg-ink p-6 text-white">';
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
			echo dns_v4_quote_button( $feature['cta'], 'btn btn-accent btn-sm mt-5 self-start', array( 'source' => 'mega-menu', 'interest' => dns_v4_interest( 'Hot Tubs' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
	}
	echo '</div></div>';
}

/**
 * Mobile drawer navigation (accordion).
 *
 * @param array $items Items.
 */
function dns_v4_nav_mobile( $items ) {
	echo '<ul class="divide-y divide-ink/10">';
	foreach ( $items as $i => $item ) {
		$has = ! empty( $item['children'] );
		echo '<li>';
		if ( ! $has ) {
			echo '<a ' . dns_v4_nav_href( $item ) . ' class="flex items-center justify-between py-4 font-display text-xl text-ink">' . esc_html( $item['title'] ) . dns_v4_icon( 'arrow', 'h-5 w-5 text-ink/30' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			$id = 'm-panel-' . $i;
			echo '<button type="button" class="group flex w-full items-center justify-between py-4 text-left font-display text-xl text-ink" aria-expanded="false" aria-controls="' . esc_attr( $id ) . '" data-accordion>' . esc_html( $item['title'] ) . dns_v4_icon( 'chevron', 'h-5 w-5 text-ink/40 transition-transform group-aria-expanded:rotate-180' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<div id="' . esc_attr( $id ) . '" class="pb-4" hidden>';
			foreach ( $item['children'] as $child ) {
				if ( ! empty( $child['children'] ) ) {
					echo '<p class="eyebrow mt-3 text-primary">' . esc_html( $child['title'] ) . '</p><ul class="mt-1 grid grid-cols-2 gap-x-4">';
					foreach ( $child['children'] as $link ) {
						echo '<li><a ' . dns_v4_nav_href( $link ) . ' class="block py-2 text-[15px] text-ink/75">' . esc_html( $link['title'] ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					echo '</ul>';
				} else {
					echo '<a ' . dns_v4_nav_href( $child ) . ' class="block py-2 text-[15px] text-ink/75">' . esc_html( $child['title'] ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
			}
			if ( ! empty( $item['url'] ) && '#' !== $item['url'] ) {
				echo '<a href="' . esc_url( $item['url'] ) . '" class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-primary">' . esc_html( sprintf( /* translators: %s: menu section, e.g. "Hot Tubs" */ __( 'View all %s', 'dns-theme-v4' ), $item['title'] ) ) . dns_v4_icon( 'arrow', 'h-4 w-4' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo '</div>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Simple list of links from a menu location (footer / top bar).
 *
 * @param string $location Location.
 * @param string $class    Link class.
 * @param array  $fallback Fallback items [title => url].
 */
function dns_v4_menu_links( $location, $class, $fallback = array() ) {
	$locations = get_nav_menu_locations();
	$links     = array();
	if ( ! empty( $locations[ $location ] ) ) {
		foreach ( (array) wp_get_nav_menu_items( $locations[ $location ] ) as $item ) {
			if ( ! $item->menu_item_parent && '#' !== $item->url ) {
				$links[ $item->title ] = $item->url;
			}
		}
	}
	if ( ! $links ) {
		$links = $fallback;
	}
	foreach ( $links as $title => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '" class="' . esc_attr( $class ) . '">' . esc_html( $title ) . '</a></li>';
	}
}
