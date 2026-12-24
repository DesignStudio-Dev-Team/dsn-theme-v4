/**
 * DesignStudio v4 — front-end behaviour. Vanilla JS, no jQuery, no build step.
 *
 * Modules: header, navigation (mega menus + keyboard, menu media, top bar
 * dropdowns, mobile drill-down), drawers, search, announcements, quote
 * drawer, forms, exit offer, hero form slide-in, quiz, financing,
 * countdown, promotions, sliders & carousels, gallery, Store API cart, saved items,
 * admin toolbar toggle,
 * small UI helpers.
 */
( function () {
	'use strict';

	const L = window.DnsV4 || {};
	const i18n = L.i18n || {};
	const $ = ( s, c = document ) => c.querySelector( s );
	const $$ = ( s, c = document ) => Array.from( c.querySelectorAll( s ) );
	const on = ( el, ev, fn, opts ) => el && el.addEventListener( ev, fn, opts );
	const store = {
		get( k, d = null ) {
			try {
				const v = window.localStorage.getItem( k );
				return v === null ? d : JSON.parse( v );
			} catch ( e ) {
				return d;
			}
		},
		set( k, v ) {
			try {
				window.localStorage.setItem( k, JSON.stringify( v ) );
			} catch ( e ) {}
		},
	};
	const session = {
		get( k ) {
			try {
				return window.sessionStorage.getItem( k );
			} catch ( e ) {
				return null;
			}
		},
		set( k, v ) {
			try {
				window.sessionStorage.setItem( k, v );
			} catch ( e ) {}
		},
	};
	const track = ( event, data = {} ) => {
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push( Object.assign( { event }, data ) );
	};
	// Theme REST calls carry the page's language so replies come back in it.
	const withLang = ( url ) => ( L.lang ? url + ( url.indexOf( '?' ) === -1 ? '?' : '&' ) + 'lang=' + encodeURIComponent( L.lang ) : url );
	const esc = ( s ) => String( s == null ? '' : s ).replace( /[&<>"']/g, ( c ) => ( { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ] ) );
	const money = ( minor, prices ) => {
		const unit = prices && typeof prices.currency_minor_unit === 'number' ? prices.currency_minor_unit : 2;
		const value = Number( minor ) / Math.pow( 10, unit );
		try {
			return new Intl.NumberFormat( L.locale || 'en-US', { style: 'currency', currency: ( prices && prices.currency_code ) || L.currency || 'USD' } ).format( value );
		} catch ( e ) {
			return '$' + value.toFixed( unit );
		}
	};
	const toast = ( msg ) => {
		const t = $( '[data-toast]' );
		if ( ! t ) {
			return;
		}
		t.textContent = msg;
		t.hidden = false;
		clearTimeout( toast.timer );
		toast.timer = setTimeout( () => ( t.hidden = true ), 3200 );
	};

	/* ------------------------------------------------------------------
	 * Light / dark mode. The initial mode is applied by the inline head
	 * script (no flash); this keeps the switch, labels and theme-color in sync.
	 * ---------------------------------------------------------------- */
	const root = document.documentElement;
	const syncMode = () => {
		const dark = root.classList.contains( 'dark' );
		$$( '[data-mode-toggle]' ).forEach( ( b ) => {
			b.setAttribute( 'aria-pressed', dark ? 'true' : 'false' );
			b.setAttribute( 'aria-label', dark ? i18n.toLight : i18n.toDark );
			const label = $( '[data-mode-label]', b );
			if ( label ) {
				label.textContent = dark ? i18n.toLight : i18n.toDark;
			}
		} );
		const meta = $( 'meta[name="theme-color"]' );
		if ( meta && window.DnsV4ModeColors ) {
			meta.setAttribute( 'content', window.DnsV4ModeColors[ dark ? 'dark' : 'light' ] );
		}
	};
	const setMode = ( dark, save ) => {
		root.classList.add( 'mode-switching' );
		root.classList.toggle( 'dark', dark );
		syncMode();
		setTimeout( () => root.classList.remove( 'mode-switching' ), 400 );
		if ( save ) {
			try {
				window.localStorage.setItem( 'dns_v4_mode', dark ? 'dark' : 'light' );
			} catch ( e ) {}
			track( 'dns_v4_color_mode', { mode: dark ? 'dark' : 'light' } );
		}
	};
	on( document, 'click', ( e ) => {
		if ( e.target.closest( '[data-mode-toggle]' ) ) {
			setMode( ! root.classList.contains( 'dark' ), true );
		}
	} );
	// "Auto" follows the device live — until the visitor picks a mode themselves.
	if ( L.colorMode === 'auto' && window.matchMedia ) {
		const mq = window.matchMedia( '(prefers-color-scheme: dark)' );
		const follow = ( ev ) => {
			let saved = null;
			try {
				saved = window.localStorage.getItem( 'dns_v4_mode' );
			} catch ( e ) {}
			if ( ! saved || ! L.modeToggle ) {
				setMode( ev.matches, false );
			}
		};
		if ( mq.addEventListener ) {
			mq.addEventListener( 'change', follow );
		}
	}
	syncMode();

	/* ------------------------------------------------------------------
	 * Header: scrolled state, mega-menu offset
	 * ---------------------------------------------------------------- */
	const header = $( '[data-header]' );
	const setHeaderVars = () => {
		if ( ! header ) {
			return;
		}
		const bar = $( '.header-bar', header ) || header;
		const r = bar.getBoundingClientRect();
		document.documentElement.style.setProperty( '--mega-top', Math.max( 0, r.bottom ) + 'px' );
		document.documentElement.style.setProperty( '--header-h', header.offsetHeight + 'px' );
	};
	// A see-through header needs something dark under it. We find the first block of an inner page that really
	// paints something (its own colour or picture, or a wrapper's first child that does) and, when it is dark, push
	// its content below the header. When the top of the page is light, the header is solid from the start.
	if ( header && document.body.classList.contains( 'has-overlay-inner' ) ) {
		const paint = ( el ) => {
			const cs = window.getComputedStyle( el );
			if ( cs.backgroundImage !== 'none' || $( ':scope > video, :scope > picture, :scope > img.absolute, :scope > .elementor-background-video-container', el ) ) {
				return 'dark';
			}
			const m = cs.backgroundColor.match( /[\d.]+/g );
			if ( m && ( m[ 3 ] === undefined || +m[ 3 ] > 0.5 ) ) {
				return ( 0.2126 * m[ 0 ] + 0.7152 * m[ 1 ] + 0.0722 * m[ 2 ] ) / 255 < 0.5 ? 'dark' : 'light';
			}
			return 'none';
		};
		let topBlock = $( '#main > :first-child' );
		let kind = 'none';
		while ( topBlock ) {
			kind = paint( topBlock );
			if ( kind !== 'none' || ! topBlock.firstElementChild ) {
				break;
			}
			topBlock = topBlock.firstElementChild;
		}
		if ( topBlock && kind === 'dark' ) {
			topBlock.setAttribute( 'data-overlay-pad', '' );
		} else {
			document.body.classList.remove( 'has-overlay-inner', 'has-overlay-header' );
			header.classList.remove( 'site-header--overlay' );
			header.removeAttribute( 'data-overlay' );
			const bar = $( '.header-bar', header );
			if ( bar ) {
				bar.classList.add( 'bg-white/95', 'backdrop-blur-md' );
			}
		}
	}
	const onScroll = () => {
		if ( header ) {
			header.classList.toggle( 'is-scrolled', window.scrollY > 12 );
		}
		setHeaderVars();
	};
	on( window, 'scroll', onScroll, { passive: true } );
	on( window, 'resize', setHeaderVars );
	onScroll();

	// Header fit: when the desktop menu (logo + links + icons) is wider than the
	// header row, first tighten its spacing (.nav-tight, the small-laptop look);
	// only if it still doesn't fit, switch to the menu button and drawer.
	const headerRow = header && $( '.header-bar > .container-x', header );
	const fitHeader = () => {
		if ( ! headerRow ) {
			return;
		}
		root.classList.remove( 'nav-overflow', 'nav-tight' );
		const navs = $$( 'nav', headerRow ).filter( ( n ) => n.offsetParent !== null );
		const tooWide = () => headerRow.scrollWidth > headerRow.clientWidth + 1 || navs.some( ( n ) => n.scrollWidth > n.clientWidth + 1 );
		if ( navs.length && tooWide() ) {
			root.classList.add( 'nav-tight' );
			root.classList.toggle( 'nav-overflow', tooWide() );
		}
		setHeaderVars();
	};
	let fitTimer;
	on( window, 'resize', () => {
		clearTimeout( fitTimer );
		fitTimer = setTimeout( fitHeader, 120 );
	} );
	fitHeader();
	// Web fonts change the text width once they load.
	if ( document.fonts && document.fonts.ready ) {
		document.fonts.ready.then( fitHeader );
	}

	/* ------------------------------------------------------------------
	 * Desktop navigation (click / hover / keyboard)
	 * ---------------------------------------------------------------- */
	const navItems = $$( '[data-nav-item]' );
	// Menu videos (Appearance → Menus → Media → Video) only play while their panel is open.
	const playVideos = ( panel, play ) => {
		$$( '[data-menu-video]', panel ).forEach( ( v ) => {
			// Reduced motion: menu videos stay on their first frame.
			if ( play && ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
				const p = v.play();
				if ( p && p.catch ) {
					p.catch( () => {} );
				}
			} else {
				v.pause();
			}
		} );
	};
	const closeNav = ( except ) => {
		navItems.forEach( ( li ) => {
			const btn = $( '[data-nav-toggle]', li );
			if ( ! btn || li === except ) {
				return;
			}
			btn.setAttribute( 'aria-expanded', 'false' );
			const panel = document.getElementById( btn.getAttribute( 'aria-controls' ) );
			if ( panel && ! panel.hidden ) {
				panel.hidden = true;
				playVideos( panel, false );
			}
		} );
	};
	// A mega panel is as wide as its columns and every one is centered in the window,
	// so all menus (Hot Tubs, Swim Spas, Cold Plunge…) sit in the same place whatever
	// their width or where their menu item is. A panel wider than the window keeps a
	// 16px margin on both sides (CSS caps its width). Also sizes the panel's hover
	// bridge (.nav-panel::before) to the exact gap between the menu button and the
	// panel, measured without the open animation.
	const placePanel = ( btn, panel ) => {
		if ( ! panel.offsetParent ) {
			return;
		}
		const box = panel.offsetParent.getBoundingClientRect();
		const b = btn.getBoundingClientRect();
		const top = box.top + panel.offsetTop; // offsetTop ignores the open animation's offset.
		panel.style.setProperty( '--nav-bridge', Math.max( 8, Math.ceil( top - b.bottom ) + 2 ) + 'px' );
		if ( ! panel.classList.contains( 'nav-mega' ) ) {
			return;
		}
		panel.style.left = '';
		panel.style.transform = '';
		const w = panel.offsetWidth;
		const vw = document.documentElement.clientWidth;
		const left = Math.max( 16, ( vw - w ) / 2 );
		panel.style.left = left - box.left + 'px';
		panel.style.transform = 'none';
	};
	// One shared, cancelable close timer: opening any menu cancels a pending
	// close, so moving from one menu item to the next never shuts the new one.
	let navCloseTimer = 0;
	const cancelClose = () => {
		clearTimeout( navCloseTimer );
		navCloseTimer = 0;
	};
	const closeSoon = () => {
		if ( ! navCloseTimer ) {
			navCloseTimer = setTimeout( () => {
				navCloseTimer = 0;
				closeNav();
			}, 300 );
		}
	};
	const openNav = ( li ) => {
		const btn = $( '[data-nav-toggle]', li );
		if ( ! btn ) {
			return;
		}
		cancelClose();
		closeNav( li );
		setHeaderVars();
		btn.setAttribute( 'aria-expanded', 'true' );
		const panel = document.getElementById( btn.getAttribute( 'aria-controls' ) );
		if ( panel ) {
			panel.hidden = false;
			placePanel( btn, panel );
			playVideos( panel, true );
		}
	};
	on( window, 'resize', () => {
		const btn = $( '[data-nav-toggle][aria-expanded="true"]' );
		if ( btn ) {
			placePanel( btn, document.getElementById( btn.getAttribute( 'aria-controls' ) ) );
		}
	} );
	const panelLinks = ( panel ) => $$( 'a[href], button:not([disabled])', panel ).filter( ( a ) => a.offsetParent !== null );
	const fine = window.matchMedia( '(hover: hover) and (pointer: fine)' );
	navItems.forEach( ( li ) => {
		const btn = $( '[data-nav-toggle]', li );
		if ( ! btn ) {
			on( li, 'mouseenter', () => fine.matches && closeNav() );
			return;
		}
		let openTimer;
		on( btn, 'click', () => ( btn.getAttribute( 'aria-expanded' ) === 'true' ? closeNav() : openNav( li ) ) );
		on( li, 'mouseenter', () => {
			if ( fine.matches ) {
				cancelClose();
				clearTimeout( openTimer );
				openTimer = setTimeout( () => openNav( li ), 90 );
			}
		} );
		on( li, 'mouseleave', () => {
			if ( fine.matches ) {
				clearTimeout( openTimer );
				// A scroll can slide the panel away from a pointer that didn't move: only a real
				// mouse move away closes it (handled below).
				if ( Date.now() - lastNavScroll > 250 ) {
					closeSoon();
				}
			}
		} );
	} );
	let lastNavScroll = 0;
	on(
		window,
		'scroll',
		() => {
			const open = $( '[data-nav-toggle][aria-expanded="true"]' );
			if ( open ) {
				lastNavScroll = Date.now();
				// The sticky header changes height when scrolled: keep the panel and its bridge aligned.
				placePanel( open, document.getElementById( open.getAttribute( 'aria-controls' ) ) );
			}
		},
		{ passive: true }
	);
	on( document, 'mousemove', ( e ) => {
		const open = $( '[data-nav-toggle][aria-expanded="true"]' );
		if ( ! open || ! fine.matches || Date.now() - lastNavScroll < 250 ) {
			return;
		}
		if ( open.closest( '[data-nav-item]' ).contains( e.target ) ) {
			cancelClose();
		} else if ( ! e.target.closest( '[data-nav-item]' ) ) {
			// Over another menu item, its own mouseenter takes over instead.
			closeSoon();
		}
	} );
	on( document, 'click', ( e ) => {
		if ( ! e.target.closest( '[data-nav-item]' ) ) {
			closeNav();
		}
	} );
	// Keyboard: ↓ on a menu button opens it and enters the panel; ↑/↓ move
	// between links, ←/→ jump between mega menu columns, Esc closes and
	// returns to the menu button.
	on( document, 'keydown', ( e ) => {
		const li = e.target.closest( '[data-nav-item]' );
		if ( ! li ) {
			return;
		}
		const btn = $( '[data-nav-toggle]', li );
		const panel = btn && document.getElementById( btn.getAttribute( 'aria-controls' ) );
		if ( ! panel ) {
			return;
		}
		if ( e.key === 'Escape' ) {
			closeNav();
			btn.focus();
			return;
		}
		if ( e.target === btn ) {
			if ( e.key === 'ArrowDown' ) {
				e.preventDefault();
				openNav( li );
				const first = panelLinks( panel )[ 0 ];
				if ( first ) {
					first.focus();
				}
			}
			return;
		}
		if ( ! panel.contains( e.target ) ) {
			return;
		}
		const links = panelLinks( panel );
		const idx = links.indexOf( e.target );
		if ( e.key === 'ArrowDown' || e.key === 'ArrowUp' ) {
			e.preventDefault();
			const next = links[ idx + ( e.key === 'ArrowDown' ? 1 : -1 ) ];
			( next || ( e.key === 'ArrowUp' ? btn : links[ idx ] ) ).focus();
		} else if ( e.key === 'ArrowRight' || e.key === 'ArrowLeft' ) {
			const cols = $$( '[data-mega-col]', panel );
			const col = e.target.closest( '[data-mega-col]' );
			const to = cols[ cols.indexOf( col ) + ( e.key === 'ArrowRight' ? 1 : -1 ) ];
			const target = to && panelLinks( to )[ 0 ];
			if ( target ) {
				e.preventDefault();
				target.focus();
			}
		} else if ( e.key === 'Home' || e.key === 'End' ) {
			e.preventDefault();
			links[ e.key === 'Home' ? 0 : links.length - 1 ].focus();
		}
	} );

	/* ------------------------------------------------------------------
	 * Menu media slideshows (2+ images on a menu item): crossfade
	 * ---------------------------------------------------------------- */
	if ( ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		$$( '[data-menu-slideshow]' ).forEach( ( show ) => {
			const slides = $$( '.menu-slide', show );
			if ( slides.length < 2 ) {
				return;
			}
			let current = 0;
			setInterval( () => {
				// Only advance while visible (its menu panel is open).
				if ( show.offsetParent === null ) {
					return;
				}
				slides[ current ].classList.remove( 'is-active' );
				slides[ current ].setAttribute( 'aria-hidden', 'true' );
				current = ( current + 1 ) % slides.length;
				slides[ current ].classList.add( 'is-active' );
				slides[ current ].setAttribute( 'aria-hidden', 'false' );
			}, 3500 );
		} );
	}

	/* ------------------------------------------------------------------
	 * Top bar menus: dropdowns open on hover / focus (CSS); on touch the
	 * first tap on a parent opens it instead of following the link.
	 * ---------------------------------------------------------------- */
	on( document, 'click', ( e ) => {
		const parent = e.target.closest( '[data-util-menu] > [aria-haspopup]' );
		if ( ! parent || fine.matches ) {
			return;
		}
		const li = parent.parentElement;
		if ( ! li.classList.contains( 'is-open' ) ) {
			e.preventDefault();
			$$( '[data-util-menu].is-open' ).forEach( ( o ) => o.classList.remove( 'is-open' ) );
			li.classList.add( 'is-open' );
		}
	} );

	/* ------------------------------------------------------------------
	 * Header language menu
	 * ---------------------------------------------------------------- */
	const closeLang = ( except ) => {
		$$( '[data-lang-menu]' ).forEach( ( m ) => {
			if ( m === except ) {
				return;
			}
			const btn = $( '[data-lang-toggle]', m );
			btn.setAttribute( 'aria-expanded', 'false' );
			document.getElementById( btn.getAttribute( 'aria-controls' ) ).hidden = true;
		} );
	};
	on( document, 'click', ( e ) => {
		const btn = e.target.closest( '[data-lang-toggle]' );
		if ( ! btn ) {
			if ( ! e.target.closest( '[data-lang-menu]' ) ) {
				closeLang();
			}
			return;
		}
		const open = btn.getAttribute( 'aria-expanded' ) !== 'true';
		closeLang( btn.closest( '[data-lang-menu]' ) );
		btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		document.getElementById( btn.getAttribute( 'aria-controls' ) ).hidden = ! open;
	} );

	/* ------------------------------------------------------------------
	 * Drawers (menu, quote, cart, filters) with focus handling
	 * ---------------------------------------------------------------- */
	let lastFocus = null;
	const focusables = ( el ) => $$( 'a[href],button:not([disabled]),input:not([type=hidden]):not([disabled]),select,textarea,[tabindex]:not([tabindex="-1"])', el ).filter( ( n ) => n.offsetParent !== null );
	const lockScroll = ( lock ) => document.documentElement.classList.toggle( 'overflow-hidden', lock );

	const openDrawer = ( name ) => {
		const d = $( `[data-drawer="${ name }"]` );
		if ( ! d ) {
			return null;
		}
		$$( '.drawer:not([hidden])' ).forEach( ( o ) => o !== d && closeDrawer( o, true ) );
		lastFocus = document.activeElement;
		d.hidden = false;
		lockScroll( true );
		requestAnimationFrame( () => d.classList.add( 'is-open' ) );
		// Keyboard focus moves into the drawer (WCAG 2.4.3). Not tied to the animation frame,
		// which browsers can delay, so focus never stays behind the open panel.
		setTimeout( () => {
			const f = focusables( $( '.drawer__panel', d ) );
			if ( f.length ) {
				f[ 0 ].focus( { preventScroll: true } );
			}
		}, 60 );
		$$( `[data-drawer-open="${ name }"]` ).forEach( ( b ) => b.setAttribute( 'aria-expanded', 'true' ) );
		const bar = $( '[data-mobile-bar]' );
		if ( bar ) {
			bar.classList.add( 'is-hidden' );
		}
		return d;
	};
	const closeDrawer = ( d, silent ) => {
		if ( ! d || d.hidden ) {
			return;
		}
		d.classList.remove( 'is-open' );
		$$( `[data-drawer-open="${ d.dataset.drawer }"]` ).forEach( ( b ) => b.setAttribute( 'aria-expanded', 'false' ) );
		setTimeout( () => ( d.hidden = true ), 300 );
		if ( ! silent ) {
			lockScroll( false );
			const bar = $( '[data-mobile-bar]' );
			if ( bar ) {
				bar.classList.remove( 'is-hidden' );
			}
			if ( lastFocus && lastFocus.focus ) {
				lastFocus.focus( { preventScroll: true } );
			}
		}
	};
	on( document, 'click', ( e ) => {
		const opener = e.target.closest( '[data-drawer-open]' );
		if ( opener ) {
			e.preventDefault();
			openDrawer( opener.dataset.drawerOpen );
		}
		const closer = e.target.closest( '[data-drawer-close]' );
		if ( closer ) {
			closeDrawer( closer.closest( '.drawer' ) );
		}
	} );
	on( document, 'keydown', ( e ) => {
		if ( e.key === 'Escape' ) {
			closeNav();
			closeLang();
			// An open drawer is one that isn't hidden (is-open only drives the slide-in animation).
			$$( '.drawer:not([hidden])' ).forEach( ( d ) => closeDrawer( d ) );
			closeSearch();
			closeModal();
			closeLightbox();
		}
		// Trap focus inside an open drawer / modal.
		if ( e.key === 'Tab' ) {
			const scope = $( '.drawer:not([hidden]) .drawer__panel' ) || $( '.modal:not([hidden]) .modal__panel' ) || $( '[data-search]:not([hidden])' );
			if ( ! scope ) {
				return;
			}
			const f = focusables( scope );
			if ( ! f.length ) {
				return;
			}
			if ( e.shiftKey && document.activeElement === f[ 0 ] ) {
				e.preventDefault();
				f[ f.length - 1 ].focus();
			} else if ( ! e.shiftKey && document.activeElement === f[ f.length - 1 ] ) {
				e.preventDefault();
				f[ 0 ].focus();
			}
		}
	} );

	// Accordions (mobile menu).
	on( document, 'click', ( e ) => {
		const b = e.target.closest( '[data-accordion]' );
		if ( ! b ) {
			return;
		}
		const open = b.getAttribute( 'aria-expanded' ) === 'true';
		b.setAttribute( 'aria-expanded', open ? 'false' : 'true' );
		const p = document.getElementById( b.getAttribute( 'aria-controls' ) );
		if ( p ) {
			p.hidden = open;
		}
	} );

	// Mobile menu drill-down: an item with children shows its own panel; the
	// Back link returns one level. Each level is a [data-drill-panel] (all
	// listed in turn without JavaScript).
	const drill = $( '[data-drill]' );
	const showPanel = ( id, focusSel ) => {
		const target = drill && document.getElementById( id );
		if ( ! target ) {
			return;
		}
		$$( '[data-drill-panel]', drill ).forEach( ( p ) => p.classList.toggle( 'is-active', p === target ) );
		const scroller = drill.closest( '.overflow-y-auto' );
		if ( scroller ) {
			scroller.scrollTop = 0;
		}
		const f = false === focusSel ? null : $( focusSel || '[data-drill-to]', focusSel ? drill : target );
		if ( f ) {
			f.focus();
		}
	};
	on( drill, 'click', ( e ) => {
		const a = e.target.closest( '[data-drill-to]' );
		if ( ! a ) {
			return;
		}
		e.preventDefault();
		const from = a.closest( '[data-drill-panel]' );
		// Going back: focus the item that opened the panel we're leaving.
		const back = a.classList.contains( 'm-nav__back' );
		showPanel( a.getAttribute( 'data-drill-to' ), back ? `[data-drill-to="${ from.id }"]` : null );
	} );
	// Each time the menu opens it starts at the top level.
	on( document, 'click', ( e ) => {
		if ( drill && e.target.closest( '[data-drawer-open="menu"]' ) ) {
			showPanel( 'm-nav-root', false );
		}
	} );

	// Close the mobile menu when an in-page anchor is followed.
	on( document, 'click', ( e ) => {
		const a = e.target.closest( '[data-drawer="menu"] a[href*="#"]' );
		if ( a && ! a.hasAttribute( 'data-quote' ) && ! a.hasAttribute( 'data-drill-to' ) ) {
			closeDrawer( $( '[data-drawer="menu"]' ) );
		}
	} );

	/* ------------------------------------------------------------------
	 * Search overlay with live product suggestions (Store API)
	 * ---------------------------------------------------------------- */
	const search = $( '[data-search]' );
	const searchInput = $( '[data-search-input]' );
	const searchResults = $( '[data-search-results]' );
	let searchOpener = null;
	function closeSearch() {
		if ( search && ! search.hidden ) {
			search.hidden = true;
			lockScroll( false );
			// Back to the button that opened it, so keyboard users don't lose their place (WCAG 2.4.3).
			if ( searchOpener && searchOpener.focus ) {
				searchOpener.focus( { preventScroll: true } );
			}
		}
	}
	on( document, 'click', ( e ) => {
		if ( e.target.closest( '[data-search-open]' ) && search ) {
			searchOpener = e.target.closest( '[data-search-open]' );
			search.hidden = false;
			lockScroll( true );
			setTimeout( () => searchInput && searchInput.focus(), 40 );
		}
		if ( e.target.closest( '[data-search-close]' ) ) {
			closeSearch();
		}
	} );
	let searchTimer;
	let searchCtl;
	on( searchInput, 'input', () => {
		clearTimeout( searchTimer );
		const q = searchInput.value.trim();
		const popular = $( '[data-search-popular]' );
		if ( q.length < 2 ) {
			searchResults.innerHTML = '';
			if ( popular ) {
				popular.hidden = false;
			}
			return;
		}
		searchTimer = setTimeout( async () => {
			if ( searchCtl ) {
				searchCtl.abort();
			}
			searchCtl = new AbortController();
			try {
				const res = await fetch( withLang( `${ L.storeApi }products?search=${ encodeURIComponent( q ) }&per_page=6` ), { signal: searchCtl.signal } );
				const items = await res.json();
				if ( popular ) {
					popular.hidden = true;
				}
				if ( ! Array.isArray( items ) || ! items.length ) {
					searchResults.innerHTML = `<p class="py-6 text-center text-ink/55">${ esc( i18n.noResults ) }</p>`;
					return;
				}
				searchResults.innerHTML =
					'<ul class="grid gap-2 sm:grid-cols-2">' +
					items
						.map(
							( p ) => `<li><a href="${ esc( p.permalink ) }" class="flex items-center gap-4 rounded-btn p-2 transition hover:bg-surface">
						<span class="h-16 w-16 shrink-0 overflow-hidden rounded-btn bg-surface">${ p.images && p.images[ 0 ] ? `<img src="${ esc( p.images[ 0 ].thumbnail ) }" alt="" class="h-full w-full object-contain p-1" loading="lazy">` : '' }</span>
						<span class="min-w-0"><span class="block truncate font-semibold text-ink">${ esc( p.name ) }</span><span class="text-sm text-ink/60">${ p.prices && p.prices.price !== '' && p.prices.price !== '0' ? money( p.prices.price, p.prices ) : esc( i18n.requestPricing ) }</span></span></a></li>`
						)
						.join( '' ) +
					`</ul><a href="${ esc( L.shopUrl ) }?s=${ encodeURIComponent( q ) }&post_type=product" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-primary">${ esc( i18n.viewAll ) } →</a>`;
			} catch ( err ) {}
		}, 220 );
	} );

	/* ------------------------------------------------------------------
	 * Notification bars (Appearance → Notification Bars).
	 * Copied unchanged from the DSN Showcase V4 theme (assets/js/main.js).
	 * ---------------------------------------------------------------- */
	/**
	 * The shared dismiss button (Theme Theme Settings → Notifications → "Visitors
	 * Can Dismiss") — one click hides the WHOLE group of bars together,
	 * since with 2+ bars cycling in the slider there's no single bar left
	 * on screen to dismiss individually once it's moved on. The "was this
	 * already dismissed?" check on page load happens inline, in
	 * template-parts/header/notification-bars.php — before this file
	 * (enqueued in the footer) even loads — so a previously-dismissed group
	 * never flashes visible for a moment. This only handles the click.
	 */
	function initNotificationBars() {
		document.addEventListener( 'click', function ( e ) {
			var closeBtn = e.target.closest( '[data-notification-close]' );
			if ( ! closeBtn ) {
				return;
			}
			var group = closeBtn.closest( '[data-notification-group]' );
			if ( ! group ) {
				return;
			}
			group.style.display = 'none';

			var id = group.getAttribute( 'data-notification-group-id' );
			if ( ! id ) {
				return;
			}
			try {
				var remember = group.getAttribute( 'data-notification-storage' );
				var storage = 'session' === remember ? window.sessionStorage : window.localStorage;
				storage.setItem( 'dsn-notifications-dismissed-' + id, '1' );
			} catch ( err ) {
				// Private browsing / storage disabled — the group still
				// closes for this page view, it just won't stay dismissed
				// on the next one.
			}
		} );
	}

	/**
	 * Notification bars, 2+ active at once (Theme Theme Settings → Notifications):
	 * a simple auto-advancing carousel — one bar visible at a time instead
	 * of stacking every active bar — with prev/next arrows, pausing while
	 * hovered/focused. Switching slides shows/hides them outright (rather
	 * than a single continuous sliding track) specifically so each bar can
	 * play its OWN configured entrance animation (Theme Options →
	 * Notifications → "Entrance Animation" — top/bottom/left/right all
	 * being live options is exactly why a shared horizontal track wouldn't
	 * work here) every time it becomes current, replayed via a reflow
	 * trick since simply re-showing an element doesn't reliably restart a
	 * CSS animation in every browser.
	 *
	 * All slides share one height (matchHeights()) — set from whichever
	 * bar is naturally tallest — so switching between a bar with a button
	 * and one without doesn't visibly jump.
	 */
	function initNotificationSlider() {
		var group = document.querySelector( '[data-notification-slider]' );
		if ( ! group ) {
			return;
		}

		var slides = Array.prototype.slice.call( group.querySelectorAll( '[data-notification-slide]' ) );
		var prevBtn = group.querySelector( '[data-notification-slider-prev]' );
		var nextBtn = group.querySelector( '[data-notification-slider-next]' );

		if ( slides.length < 2 ) {
			return;
		}

		var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var AUTO_MS = 6000;
		var current = 0;
		var timer = null;

		// Pulls a hidden slide fully out of layout flow to measure its
		// natural (unconstrained) height without it ever visibly affecting
		// the currently-shown slide — each is measured on its own, restored
		// immediately after, never more than one at a time. Clears any
		// min-height a previous matchHeights() call already applied first —
		// otherwise re-measuring an already-stretched bar would use that
		// stretched height as the new baseline, ratcheting taller forever
		// each time matchHeights() re-runs (e.g. on window resize).
		function measureHeight( slide ) {
			var bar = slide.querySelector( '[data-notification-bar]' );
			if ( bar ) {
				bar.style.minHeight = '';
			}
			if ( slide === slides[ current ] ) {
				return slide.offsetHeight;
			}
			var prev = { display: slide.style.display, position: slide.style.position, visibility: slide.style.visibility };
			slide.style.position = 'absolute';
			slide.style.visibility = 'hidden';
			slide.style.display = 'block';
			var height = slide.offsetHeight;
			slide.style.display = prev.display;
			slide.style.position = prev.position;
			slide.style.visibility = prev.visibility;
			return height;
		}

		// Sets min-height on the group (so the slider's own box reserves
		// enough room) AND on every individual bar (so whichever one is
		// actually showing fills that room with its own background/content,
		// vertically centered via the flex classes on .dsn-notification-bar,
		// instead of leaving a gap of the group's own background below a
		// naturally-shorter bar).
		function matchHeights() {
			var max = 0;
			slides.forEach( function ( slide ) {
				max = Math.max( max, measureHeight( slide ) );
			} );
			group.style.minHeight = max + 'px';
			slides.forEach( function ( slide ) {
				var bar = slide.querySelector( '[data-notification-bar]' );
				if ( bar ) {
					bar.style.minHeight = max + 'px';
				}
			} );
		}

		function restartAnimation( slide ) {
			var bar = slide.querySelector( '[data-notification-bar]' );
			if ( ! bar ) {
				return;
			}
			bar.style.animation = 'none';
			void bar.offsetWidth; // Force a reflow so re-clearing `animation` below actually restarts it.
			bar.style.animation = '';
		}

		function showSlide( index ) {
			slides.forEach( function ( slide, i ) {
				slide.style.display = i === index ? '' : 'none';
			} );
			restartAnimation( slides[ index ] );
		}

		function goTo( index ) {
			current = ( ( index % slides.length ) + slides.length ) % slides.length;
			showSlide( current );
		}

		function next() {
			goTo( current + 1 );
		}

		function prev() {
			goTo( current - 1 );
		}

		function stopAuto() {
			if ( timer ) {
				window.clearInterval( timer );
				timer = null;
			}
		}

		function startAuto() {
			stopAuto();
			if ( ! reduceMotion ) {
				timer = window.setInterval( next, AUTO_MS );
			}
		}

		if ( prevBtn ) {
			prevBtn.addEventListener( 'click', function () {
				prev();
				startAuto();
			} );
		}
		if ( nextBtn ) {
			nextBtn.addEventListener( 'click', function () {
				next();
				startAuto();
			} );
		}
		group.addEventListener( 'mouseenter', stopAuto );
		group.addEventListener( 'mouseleave', startAuto );
		group.addEventListener( 'focusin', stopAuto );
		group.addEventListener( 'focusout', startAuto );

		var resizeTimer = null;
		window.addEventListener( 'resize', function () {
			window.clearTimeout( resizeTimer );
			resizeTimer = window.setTimeout( matchHeights, 150 );
		} );

		matchHeights();
		startAuto();
	}

	/**
	 * Top-bar promotion bar (Theme Settings → Notification Bars): one
	 * message visible at a time, advancing on the configured timer. Pauses on
	 * hover/focus; with prefers-reduced-motion it leaves the first one showing.
	 */
	function initPromoBar() {
		const bar = $( '[data-promo-bar]' );
		if ( ! bar ) {
			return;
		}
		const slides = $$( '[data-promo-slide]', bar );
		if ( slides.length < 2 ) {
			return;
		}
		const reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		const interval = parseInt( bar.getAttribute( 'data-promo-interval' ), 10 ) || 5000;
		let current = 0;
		let timer = null;
		const goTo = ( i ) => {
			const next = ( ( i % slides.length ) + slides.length ) % slides.length;
			if ( next === current ) {
				return;
			}
			const out = slides[ current ];
			out.classList.remove( 'is-active' );
			out.classList.add( 'is-leaving' );
			window.setTimeout( () => out.classList.remove( 'is-leaving' ), 400 );
			slides[ next ].classList.add( 'is-active' );
			current = next;
		};
		const stop = () => {
			window.clearInterval( timer );
			timer = null;
		};
		const start = () => {
			stop();
			if ( ! reduce ) {
				timer = window.setInterval( () => goTo( current + 1 ), interval );
			}
		};
		on( bar, 'mouseenter', stop );
		on( bar, 'mouseleave', start );
		on( bar, 'focusin', stop );
		on( bar, 'focusout', start );
		start();
	}

	[ initNotificationBars, initNotificationSlider, initPromoBar ].forEach( ( fn ) => {
		try {
			fn();
		} catch ( err ) {
			if ( window.console ) {
				window.console.error( 'DesignStudio v4: ' + fn.name + '() failed:', err );
			}
		}
	} );

	/* ------------------------------------------------------------------
	 * UTM / attribution capture (first touch, per session)
	 * ---------------------------------------------------------------- */
	( () => {
		const params = new URLSearchParams( window.location.search );
		const keys = [ 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'msclkid' ];
		const found = keys.filter( ( k ) => params.get( k ) ).map( ( k ) => `${ k }=${ params.get( k ) }` );
		if ( found.length && ! session.get( 'dns_v4_utm' ) ) {
			session.set( 'dns_v4_utm', found.join( '&' ) );
		}
		if ( ! session.get( 'dns_v4_ref' ) && document.referrer && document.referrer.indexOf( window.location.host ) === -1 ) {
			session.set( 'dns_v4_ref', document.referrer );
		}
	} )();

	// The product, page or interest a visitor came from goes into form fields
	// that carry one of these CSS classes (Gravity Forms: field → Appearance →
	// Custom CSS Class): dns-v4-product, -source, -interest, -notes, -utm,
	// -referrer. Every submission then says where it came from.
	const prefill = ( root, values ) => {
		Object.keys( values ).forEach( ( k ) => {
			$$( `.dns-v4-${ k } input, .dns-v4-${ k } textarea, .dns-v4-${ k } select`, root ).forEach( ( el ) => {
				if ( [ 'checkbox', 'radio', 'file', 'submit', 'button' ].indexOf( el.type ) === -1 && el.value !== values[ k ] ) {
					el.value = values[ k ];
					el.dispatchEvent( new Event( 'input', { bubbles: true } ) );
				}
			} );
		} );
	};
	prefill( document, { utm: session.get( 'dns_v4_utm' ) || '', referrer: session.get( 'dns_v4_ref' ) || '' } );

	/* ------------------------------------------------------------------
	 * Quote drawer (the slide-out form: Theme Settings → Forms & Pop-ups)
	 * ---------------------------------------------------------------- */
	const quoteDrawer = $( '[data-drawer="quote"]' );
	const quoteTitle = quoteDrawer ? $( '[data-quote-title]', quoteDrawer ).textContent : '';
	// Any link to #quote or #explore-my-options (a page button, a menu item, an Elementor or
	// editor link, on this page or as /any-page/#quote) opens the form, like [data-quote] buttons.
	const quoteLink = 'a[href$="#quote"], a[href$="#explore-my-options"]';
	const quoteHash = () => quoteDrawer && ( window.location.hash === '#quote' || window.location.hash === '#explore-my-options' );
	const openQuote = ( b ) => {
		const d = b.dataset;
		const product = d.product || '';
		$( '[data-quote-title]', quoteDrawer ).textContent = d.title || quoteTitle;
		const wrap = $( '[data-quote-product-wrap]', quoteDrawer );
		if ( wrap ) {
			wrap.classList.toggle( 'hidden', ! product );
			wrap.classList.toggle( 'flex', !! product );
			$( '[data-quote-product-name]', quoteDrawer ).textContent = product;
			$( '[data-quote-product-img]', quoteDrawer ).innerHTML = d.image ? `<img src="${ esc( d.image ) }" alt="" class="h-full w-full object-contain p-1">` : '';
		}
		prefill( quoteDrawer, { product, source: d.source || 'drawer', interest: d.interest || '', notes: d.notes || '' } );
		openDrawer( 'quote' );
		track( 'dns_v4_quote_open', { source: d.source || '', product } );
	};
	on( document, 'click', ( e ) => {
		const b = e.target.closest( '[data-quote], ' + quoteLink );
		if ( ! b || ! quoteDrawer ) {
			return;
		}
		// A #quote link to another page just goes there; that page opens the form on load.
		if ( ! b.hasAttribute( 'data-quote' ) && b.pathname.replace( /\/$/, '' ) !== window.location.pathname.replace( /\/$/, '' ) ) {
			return;
		}
		e.preventDefault();
		openQuote( b );
	} );
	// A page opened at /…/#quote shows the form right away.
	if ( quoteHash() ) {
		openQuote( quoteDrawer );
	}
	on( window, 'hashchange', () => {
		if ( quoteHash() ) {
			openQuote( quoteDrawer );
		}
	} );

	/* ------------------------------------------------------------------
	 * Gravity Forms, rendered natively (inc/gravity-forms.php)
	 * Pages, conditional logic and validation in vanilla JS; submission
	 * goes through GFAPI::submit_form() via dns-v4/v1/gf/{id}.
	 * Matching mirrors Gravity Forms: case-insensitive, and a hidden field
	 * counts as empty for other fields' rules.
	 * ---------------------------------------------------------------- */
	$$( '[data-gfn]' ).forEach( ( root ) => {
		let cfg;
		try {
			cfg = JSON.parse( root.dataset.gfn );
		} catch ( e ) {
			return;
		}
		const form = $( '[data-gfn-form]', root );
		const pages = $$( '[data-gfn-page]', form );
		const t = cfg.i18n || {};
		const fieldEls = $$( '.gfn-field[data-gfn-field]', form );
		const byId = {};
		fieldEls.forEach( ( el ) => ( byId[ el.dataset.gfnField ] = el ) );
		let current = 0;

		$$( '[data-gfn-url]', form ).forEach( ( i ) => ( i.value = window.location.href ) );

		// Product matches from the form's own answers (the Hot Tub Finder as a Gravity Form).
		// Give a Radio / Drop Down field the CSS class dns-v4-pick-collection or dns-v4-pick-tier and
		// make each choice's value a product category slug (e.g. highlife-collection, luxury). When the
		// form is sent, the matching models are looked up, their names go into a field with the class
		// dns-v4-recs (so the lead says what the visitor was shown), and they appear under the
		// confirmation message.
		const picks = {
			collection: $( '.dns-v4-pick-collection', form ),
			tier: $( '.dns-v4-pick-tier', form ),
		};
		const answerOf = ( wrap ) => {
			const el = wrap ? $( 'input:checked, select', wrap ) : null;
			return el ? el.value : '';
		};
		const findMatches = async () => {
			if ( ! picks.collection && ! picks.tier ) {
				return [];
			}
			const want = { collection: answerOf( picks.collection ), tier: answerOf( picks.tier ) };
			try {
				const res = await fetch( withLang( L.rest + 'recommend?' + new URLSearchParams( want ).toString() ) );
				const items = await res.json();
				track( 'dns_v4_form_matches', want );
				return Array.isArray( items ) ? items : [];
			} catch ( e ) {
				return [];
			}
		};
		const matchesHtml = ( items ) =>
			items.length
				? '<div class="dns-v4-matches mt-6 text-left"><p class="gfn-label">' + esc( ( L.i18n && L.i18n.yourMatches ) || '' ) + '</p><div class="grid grid-cols-3 gap-3 sm:max-w-xl">'
					+ items
						.map(
							( p ) =>
								'<a href="' + esc( p.url ) + '" class="group block rounded-card bg-surface p-2 text-center transition hover:-translate-y-0.5 hover:shadow-soft">'
								+ '<span class="block aspect-[4/3]">' + ( p.image ? '<img src="' + esc( p.image ) + '" alt="" class="h-full w-full object-contain transition group-hover:scale-105">' : '' ) + '</span>'
								+ '<span class="mt-1 block text-[11px] uppercase tracking-[.16em] text-ink/60">' + esc( p.collection ) + '</span>'
								+ '<span class="block font-display text-base leading-tight text-ink">' + esc( p.name ) + '</span></a>'
						)
						.join( '' )
					+ '</div></div>'
				: '';

		const pageSkipped = ( el ) => {
			const p = el.closest( '[data-gfn-page]' );
			return !! p && p.dataset.gfnSkip === '1';
		};
		const valueOf = ( fid ) => {
			const el = byId[ fid ];
			if ( el && ( el.hidden || pageSkipped( el ) ) ) {
				return '';
			}
			const named = $$( `[name="input_${ fid }"], [name^="input_${ fid }_"]`, form );
			if ( named.some( ( n ) => n.type === 'checkbox' ) ) {
				return named.filter( ( n ) => n.checked ).map( ( n ) => n.value );
			}
			const radio = named.filter( ( n ) => n.type === 'radio' );
			if ( radio.length ) {
				const picked = radio.find( ( n ) => n.checked );
				return picked ? picked.value : '';
			}
			if ( named.length && named[ 0 ].tagName === 'SELECT' && named[ 0 ].multiple ) {
				return Array.from( named[ 0 ].selectedOptions ).map( ( o ) => o.value );
			}
			return named.length ? named[ 0 ].value : '';
		};
		const match =( val, op, target ) => {
			const a = String( val == null ? '' : val ).toLowerCase();
			const b = String( target == null ? '' : target ).toLowerCase();
			switch ( op ) {
				case 'is':
					return a === b;
				case 'isnot':
					return a !== b;
				case '>':
					return parseFloat( a ) > parseFloat( b );
				case '<':
					return parseFloat( a ) < parseFloat( b );
				case 'contains':
					return a.indexOf( b ) !== -1;
				case 'starts_with':
					return a.indexOf( b ) === 0;
				case 'ends_with':
					return b.length <= a.length && a.slice( a.length - b.length ) === b;
			}
			return false;
		};
		const ruleOk = ( r ) => {
			const v = valueOf( String( r.fieldId ).split( '.' )[ 0 ] );
			if ( Array.isArray( v ) ) {
				// Checkbox: "is" = any checked choice matches; "is not" = none does.
				return r.operator === 'isnot' ? ! v.some( ( x ) => match( x, 'is', r.value ) ) : v.some( ( x ) => match( x, r.operator, r.value ) );
			}
			return match( v, r.operator, r.value );
		};
		const visibleBy = ( cl ) => {
			if ( ! cl || ! cl.rules || ! cl.rules.length ) {
				return true;
			}
			const results = cl.rules.map( ruleOk );
			const hit = cl.logicType === 'any' ? results.some( Boolean ) : results.every( Boolean );
			return cl.actionType === 'hide' ? ! hit : hit;
		};
		const visiblePages = () => pages.map( ( p, i ) => i ).filter( ( i ) => pages[ i ].dataset.gfnSkip !== '1' );
		const updateNav = () => {
			const vis = visiblePages();
			const pos = Math.max( 0, vis.indexOf( current ) );
			const isLast = pos === vis.length - 1;
			const page = pages[ current ];
			const next = $( '[data-gfn-next]', page );
			const submit = $( '[data-gfn-submit]', page );
			if ( next ) {
				next.hidden = isLast;
			}
			if ( submit ) {
				submit.hidden = ! isLast;
			}
			const step = $( '[data-gfn-step]', form );
			if ( step ) {
				step.textContent = ( t.step || '%1$s / %2$s' ).replace( '%1$s', pos + 1 ).replace( '%2$s', vis.length );
				$( '[data-gfn-bar]', form ).style.width = ( ( pos + 1 ) / vis.length ) * 100 + '%';
			}
		};
		const applyLogic = () => {
			// Two passes so rules that depend on other conditional fields settle.
			for ( let pass = 0; pass < 2; pass++ ) {
				fieldEls.forEach( ( el ) => {
					let show = true;
					if ( el.dataset.cl ) {
						try {
							show = visibleBy( JSON.parse( el.dataset.cl ) );
						} catch ( e ) {}
					}
					// Fields inside a hidden section are hidden too (as in Gravity Forms).
					if ( show && el.dataset.section && byId[ el.dataset.section ] ) {
						show = ! byId[ el.dataset.section ].hidden;
					}
					el.hidden = ! show;
				} );
				pages.forEach( ( p, i ) => {
					p.dataset.gfnSkip = i && ! visibleBy( ( cfg.pages[ i ] || {} ).cl ) ? '1' : '0';
				} );
			}
			updateNav();
		};
		const showPage = ( i ) => {
			pages.forEach( ( p, k ) => ( p.hidden = k !== i ) );
			current = i;
			updateNav();
			const top = root.getBoundingClientRect().top;
			if ( top < 80 || top > window.innerHeight ) {
				root.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			}
			const first = $( 'input:not([type=hidden]), select, textarea', pages[ i ] );
			if ( first ) {
				first.focus( { preventScroll: true } );
			}
		};
		const setError = ( el, msg ) => {
			const box = $( '[data-gfn-error]', el );
			el.classList.toggle( 'is-invalid', !! msg );
			if ( box ) {
				box.textContent = msg || '';
				box.hidden = ! msg;
			}
		};
		// ----- CAPTCHA: Google reCAPTCHA and Cloudflare Turnstile (inc/gravity-forms-captcha.php) -----
		// The widgets are drawn here; their token goes with the answers and Gravity Forms checks it
		// on the server. Google's / Cloudflare's script loads with defer, so wait for it.
		const captchaApi = ( kind ) =>
			new Promise( ( resolve, reject ) => {
				let tries = 0;
				const tick = () => {
					let api = null;
					if ( kind === 'turnstile' ) {
						api = window.turnstile && window.turnstile.render ? window.turnstile : null;
					} else {
						const g = window.grecaptcha;
						const base = /^enterprise/.test( kind ) ? g && g.enterprise : g;
						api = base && base.ready ? base : null;
					}
					if ( api ) {
						if ( kind === 'turnstile' ) {
							resolve( api );
						} else {
							api.ready( () => resolve( api ) );
						}
						return;
					}
					if ( ++tries > 200 ) {
						reject( new Error( t.captchaLoad ) );
						return;
					}
					setTimeout( tick, 100 );
				};
				tick();
			} );
		const captchas = $$( '[data-gfn-captcha]', form ).map( ( box ) => {
			const w = { box, kind: box.dataset.gfnCaptcha, field: box.closest( '.gfn-field' ), api: null, id: null, wait: null };
			const opts = { sitekey: box.dataset.sitekey };
			[ 'theme', 'size', 'badge' ].forEach( ( k ) => {
				if ( box.dataset[ k ] ) {
					opts[ k ] = box.dataset[ k ];
				}
			} );
			if ( w.kind === 'v2-invisible' ) {
				opts.size = 'invisible';
			}
			if ( w.kind === 'enterprise-checkbox' ) {
				opts.action = 'submit';
			}
			opts.callback = ( token ) => {
				setError( w.field, '' );
				if ( w.wait ) {
					w.wait( token );
					w.wait = null;
				}
			};
			w.ready = captchaApi( w.kind ).then( ( api ) => {
				w.api = api;
				w.id = api.render( box, opts );
				return w;
			} );
			w.ready.catch( () => {} );
			return w;
		} );
		const captchaOf = ( el ) => captchas.find( ( w ) => w.field === el );
		// A checkbox has to be ticked before going on; the invisible kinds and Turnstile work on their own.
		const captchaMissing = ( w ) => {
			if ( w.kind !== 'v2' && w.kind !== 'enterprise-checkbox' ) {
				return '';
			}
			return w.api && w.api.getResponse( w.id ) ? '' : t.captcha;
		};
		const captchaToken = async ( w ) => {
			await w.ready;
			let token = w.api.getResponse( w.id ) || '';
			if ( ! token && ( w.kind === 'v2-invisible' || w.kind === 'turnstile' ) ) {
				token = await new Promise( ( resolve ) => {
					w.wait = resolve;
					// Turnstile usually answers in a second or two; the invisible reCAPTCHA may ask a puzzle.
					setTimeout( () => resolve( '' ), w.kind === 'turnstile' ? 15000 : 120000 );
					if ( w.kind === 'v2-invisible' ) {
						w.api.execute( w.id );
					}
				} );
			}
			return token;
		};
		// The tokens to send: the form-wide reCAPTCHA v3 one, and one per CAPTCHA field the visitor can see.
		const captchaFields = async () => {
			const out = {};
			if ( cfg.captcha ) {
				const api = await captchaApi( cfg.captcha.kind );
				out.dns_v4_captcha_v3 = await api.execute( cfg.captcha.key, { action: 'submit' } );
			}
			for ( const w of captchas ) {
				if ( w.field.hidden || pageSkipped( w.field ) ) {
					continue;
				}
				const token = await captchaToken( w );
				if ( ! token ) {
					const msg = captchaMissing( w ) || t.captchaLoad;
					const p = pages.indexOf( w.field.closest( '[data-gfn-page]' ) );
					if ( p > -1 && p !== current ) {
						showPage( p );
					}
					setError( w.field, msg );
					throw new Error( msg );
				}
				out[ w.kind === 'turnstile' ? 'dns_v4_captcha_turnstile' : 'dns_v4_captcha_recaptcha' ] = token;
			}
			return out;
		};
		// A token works once: after a refused try, the widgets start again.
		const captchaReset = () =>
			captchas.forEach( ( w ) => {
				if ( w.api ) {
					try {
						w.api.reset( w.id );
					} catch ( e ) {}
				}
			} );

		const validatePage = ( page ) => {
			let firstBad = null;
			$$( '.gfn-field', page ).forEach( ( el ) => {
				if ( el.hidden ) {
					setError( el, '' );
					return;
				}
				const cw = captchaOf( el );
				if ( cw ) {
					const cmsg = captchaMissing( cw );
					setError( el, cmsg );
					if ( cmsg && ! firstBad ) {
						firstBad = el;
					}
					return;
				}
				// Address line 2 is never required; a required list needs one filled box, not all of them.
				const inputs = $$( 'input:not([type=hidden]), select, textarea', el ).filter( ( i ) => ! ( el.dataset.type === 'address' && /_2$/.test( i.name ) ) );
				let msg = '';
				if ( el.classList.contains( 'is-required' ) ) {
					const choice = inputs.filter( ( i ) => i.type === 'checkbox' || i.type === 'radio' );
					let empty;
					if ( choice.length ) {
						empty = ! choice.some( ( i ) => i.checked );
					} else if ( el.dataset.type === 'list' ) {
						empty = ! inputs.some( ( i ) => i.value.trim() );
					} else {
						empty = inputs.some( ( i ) => ! i.value.trim() );
					}
					if ( empty ) {
						msg = t.required;
					}
				}
				// Files: the type, size and number are checked before anything is sent.
				if ( ! msg ) {
					const fbox = $( '[data-gfn-file]', el );
					msg = fbox ? fileProblem( fbox ) : '';
				}
				if ( ! msg && el.classList.contains( 'is-required' ) ) {
					const full = $( '[data-gfn-fullname]', el );
					if ( full && ! /\S\s+\S/.test( full.value.trim() ) ) {
						msg = t.fullName || t.required;
					}
				}
				if ( ! msg && el.dataset.type === 'email' ) {
					const mails = inputs.filter( ( i ) => i.type === 'email' );
					if ( mails.some( ( i ) => i.value && ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( i.value.trim() ) ) ) {
						msg = t.email;
					} else if ( mails.length > 1 && mails[ 0 ].value.trim().toLowerCase() !== mails[ 1 ].value.trim().toLowerCase() ) {
						msg = t.match;
					}
				}
				setError( el, msg );
				if ( msg && ! firstBad ) {
					firstBad = el;
				}
			} );
			if ( firstBad ) {
				const i = $( 'input:not([type=hidden]), select, textarea', firstBad );
				if ( i ) {
					i.focus();
				}
			}
			return ! firstBad;
		};

		// ----- File uploads and lists -----
		// The rules sit on the field (data-exts, data-max-mb, data-max-files) so a visitor hears about a wrong file before sending.
		const fileProblem = ( box ) => {
			const input = $( 'input[type=file]', box );
			const files = Array.from( ( input && input.files ) || [] );
			const exts = ( box.dataset.exts || '' ).split( ',' ).filter( Boolean );
			const maxMb = parseFloat( box.dataset.maxMb ) || 0;
			const maxN = parseInt( box.dataset.maxFiles, 10 ) || 0;
			if ( maxN && files.length > maxN ) {
				return ( t.fileMany || '' ).replace( '%d', maxN );
			}
			for ( let k = 0; k < files.length; k++ ) {
				const ext = ( files[ k ].name.split( '.' ).pop() || '' ).toLowerCase();
				if ( exts.length && exts.indexOf( ext ) === -1 ) {
					return t.fileType;
				}
				if ( maxMb && files[ k ].size > maxMb * 1048576 ) {
					return t.fileSize;
				}
			}
			return '';
		};
		const drawFiles = ( box ) => {
			const input = $( 'input[type=file]', box );
			const list = $( '[data-gfn-file-list]', box );
			list.innerHTML = Array.from( input.files || [] )
				.map( ( f, k ) => '<li><span>' + esc( f.name ) + '</span><button type="button" class="gfn-file__del" data-gfn-file-del="' + k + '" aria-label="' + esc( ( t.removeFile || '' ) + ' ' + f.name ) + '">&times;</button></li>' )
				.join( '' );
		};
		const dateOut = ( iso, fmt ) => {
			const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec( iso );
			if ( ! m ) {
				return '';
			}
			const sep = fmt.indexOf( '_dash' ) > -1 ? '-' : fmt.indexOf( '_dot' ) > -1 ? '.' : '/';
			const part = { m: m[ 2 ], d: m[ 3 ], y: m[ 1 ] };
			return fmt.slice( 0, 3 ).split( '' ).map( ( c ) => part[ c ] ).join( sep );
		};
		on( form, 'change', ( e ) => {
			if ( e.target.type !== 'file' ) {
				return;
			}
			const box = e.target.closest( '[data-gfn-file]' );
			if ( e.target.multiple ) {
				// Picking again adds to the files already chosen (a plain file box would replace them).
				const dt = box._dt || ( box._dt = new DataTransfer() );
				Array.from( e.target.files ).forEach( ( f ) => {
					if ( ! Array.from( dt.files ).some( ( x ) => x.name === f.name && x.size === f.size && x.lastModified === f.lastModified ) ) {
						dt.items.add( f );
					}
				} );
				e.target.files = dt.files;
			}
			drawFiles( box );
			setError( e.target.closest( '.gfn-field' ), fileProblem( box ) );
		} );
		on( form, 'click', ( e ) => {
			const del = e.target.closest( '[data-gfn-file-del]' );
			if ( del ) {
				const box = del.closest( '[data-gfn-file]' );
				const input = $( 'input[type=file]', box );
				const drop = parseInt( del.dataset.gfnFileDel, 10 );
				if ( input.multiple ) {
					const dt = new DataTransfer();
					Array.from( input.files ).forEach( ( f, k ) => k !== drop && dt.items.add( f ) );
					box._dt = dt;
					input.files = dt.files;
				} else {
					input.value = '';
				}
				drawFiles( box );
				setError( box.closest( '.gfn-field' ), '' );
				input.focus();
				return;
			}
			const add = e.target.closest( '[data-gfn-list-add]' );
			const rem = e.target.closest( '[data-gfn-list-del]' );
			const list = ( add || rem ) ? ( add || rem ).closest( '[data-gfn-list]' ) : null;
			if ( ! list ) {
				return;
			}
			const rows = $$( '[data-gfn-list-row]', list );
			if ( add ) {
				const max = parseInt( list.dataset.max, 10 ) || 0;
				if ( ! max || rows.length < max ) {
					const row = rows[ rows.length - 1 ].cloneNode( true );
					$$( 'input', row ).forEach( ( i ) => ( i.value = '' ) );
					rows[ rows.length - 1 ].after( row );
					$( 'input', row ).focus();
				}
			} else {
				const row = rem.closest( '[data-gfn-list-row]' );
				if ( rows.length > 1 ) {
					row.remove();
					$( '[data-gfn-list-row] input', list ).focus();
				} else {
					$$( 'input', row ).forEach( ( i ) => ( i.value = '' ) );
				}
			}
		} );

		on( form, 'change', applyLogic );
		on( form, 'input', ( e ) => {
			const el = e.target.closest( '.gfn-field.is-invalid' );
			if ( el ) {
				setError( el, '' );
			}
			if ( e.target.type !== 'checkbox' && e.target.type !== 'radio' ) {
				applyLogic();
			}
		} );
		on( form, 'click', ( e ) => {
			if ( e.target.closest( '[data-gfn-next]' ) && validatePage( pages[ current ] ) ) {
				const vis = visiblePages();
				showPage( vis[ vis.indexOf( current ) + 1 ] );
			}
			if ( e.target.closest( '[data-gfn-prev]' ) ) {
				const vis = visiblePages();
				showPage( vis[ Math.max( 0, vis.indexOf( current ) - 1 ) ] );
			}
		} );
		// A single-choice question with the class gfn-auto moves on by itself once it is answered.
		on( form, 'change', ( e ) => {
			const q = e.target.type === 'radio' ? e.target.closest( '.gfn-auto' ) : null;
			const next = q ? $( '[data-gfn-next]', q.closest( '[data-gfn-page]' ) ) : null;
			if ( next && ! next.hidden ) {
				setTimeout( () => next.click(), 220 );
			}
		} );
		on( form, 'submit', async ( e ) => {
			e.preventDefault();
			if ( ! validatePage( pages[ current ] ) ) {
				return;
			}
			const alertBox = $( '[data-gfn-alert]', form );
			const btn = $( '[data-gfn-submit]', pages[ current ] );
			const label = $( '[data-gfn-submit-label]', btn );
			const orig = label.textContent;
			alertBox.hidden = true;
			btn.disabled = true;
			label.textContent = t.sending;

			// The matches are looked up now: saved with the entry, shown under the confirmation.
			const matches = await findMatches();
			$$( '.dns-v4-recs input', form ).forEach( ( i ) => ( i.value = matches.map( ( p ) => p.name ).join( ', ' ) ) );
			const values = {};
				// name="input_5[]" boxes (date parts, time, list rows, multi-select) travel as one list, in page order.
				const put = ( n, v ) => {
					if ( n.slice( -2 ) === '[]' ) {
						const k = n.slice( 0, -2 );
						( values[ k ] = values[ k ] || [] ).push( v );
					} else {
						values[ n ] = v;
					}
				};
				$$( 'input[name^="input_"], select[name^="input_"], textarea[name^="input_"]', form ).forEach( ( i ) => {
					if ( i.type === 'file' || ( ( i.type === 'checkbox' || i.type === 'radio' ) && ! i.checked ) ) {
						return;
					}
					if ( i.tagName === 'SELECT' && i.multiple ) {
						Array.from( i.selectedOptions ).forEach( ( o ) => put( i.name, o.value ) );
						return;
					}
					put( i.name, i.value );
				} );
				// The browser's date picker gives 2026-03-04; Gravity Forms wants the field's own format.
				$$( '[data-gfn-date]', form ).forEach( ( i ) => ( values[ i.dataset.gfnName ] = dateOut( i.value, i.dataset.gfnDate ) ) );
				// "Full name" goes back to the first and last name Gravity Forms stores.
			$$( '[data-gfn-fullname]', form ).forEach( ( i ) => {
				const fid = i.dataset.gfnFullname;
				const name = i.value.trim().replace( /\s+/g, ' ' );
				const cut = name.indexOf( ' ' );
				values[ i.name ] = undefined;
				values[ `input_${ fid }_3` ] = cut < 0 ? name : name.slice( 0, cut );
				values[ `input_${ fid }_6` ] = cut < 0 ? '' : name.slice( cut + 1 );
			} );
			let sent = false;
			try {
				const hp = ( $( '[name="dns_v4_hp"]', form ) || {} ).value || '';
				const captcha = await captchaFields();
				const chosen = $$( 'input[type=file]', form ).filter( ( i ) => i.files && i.files.length );
				let init;
				if ( chosen.length ) {
					// Files go as multipart, next to the same answers.
					const fd = new FormData();
					Object.keys( values ).forEach( ( k ) => {
						if ( values[ k ] === undefined ) {
							return;
						}
						[].concat( values[ k ] ).forEach( ( v ) => fd.append( Array.isArray( values[ k ] ) ? k + '[]' : k, v ) );
					} );
					fd.append( 'page', window.location.href );
					fd.append( 'dns_v4_hp', hp );
					Object.keys( captcha ).forEach( ( k ) => fd.append( k, captcha[ k ] ) );
					chosen.forEach( ( i ) => Array.from( i.files ).forEach( ( f ) => fd.append( i.name, f ) ) );
					init = { method: 'POST', body: fd };
				} else {
					init = { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify( Object.assign( { values, page: window.location.href, dns_v4_hp: hp }, captcha ) ) };
				}
				const res = await fetch( `${ L.rest }gf/${ cfg.formId }`, init );
				const json = await res.json().catch( () => ( {} ) );
				if ( ! res.ok ) {
					throw new Error( json.message || t.network );
				}
				if ( ! json.is_valid ) {
					let firstPage = null;
					Object.keys( json.messages || {} ).forEach( ( fid ) => {
						const el = byId[ fid ];
						if ( el ) {
							setError( el, json.messages[ fid ] );
							const p = pages.indexOf( el.closest( '[data-gfn-page]' ) );
							firstPage = firstPage === null ? p : Math.min( firstPage, p );
						}
					} );
					if ( firstPage !== null && firstPage !== current ) {
						showPage( firstPage );
					}
					// A message for the whole form (e.g. the reCAPTCHA check failed) says more than the general one.
					alertBox.textContent = json.message || t.error;
					alertBox.hidden = false;
					return;
				}
				sent = true;
				store.set( 'dns_v4_lead', Date.now() );
				track( 'generate_lead', { source: `gravity-form-${ cfg.formId }` } );
				const c = json.confirmation || {};
				if ( c.type === 'redirect' && c.url ) {
					window.location.href = c.url;
					return;
				}
				const box = $( '[data-gfn-confirmation]', root );
				box.innerHTML = ( c.message || '' ) + matchesHtml( matches );
				form.hidden = true;
				box.hidden = false;
				box.focus( { preventScroll: true } );
				box.scrollIntoView( { behavior: 'smooth', block: 'nearest' } );
				root.dispatchEvent( new Event( 'dns-v4:lead', { bubbles: true } ) );
			} catch ( ex ) {
				alertBox.textContent = ex.message || t.network;
				alertBox.hidden = false;
			} finally {
				btn.disabled = false;
				label.textContent = orig;
				if ( ! sent ) {
					captchaReset();
				}
			}
		} );

		applyLogic();
	} );

	/* ------------------------------------------------------------------
	 * Exit-intent offer
	 * ---------------------------------------------------------------- */
	const exitModal = $( '[data-modal="exit"]' );
	function closeModal() {
		if ( exitModal && ! exitModal.hidden ) {
			exitModal.hidden = true;
			lockScroll( false );
		}
	}
	if ( exitModal && L.exitPopup ) {
		const WEEK = 7 * 864e5;
		const seen = store.get( 'dns_v4_exit_seen', 0 );
		const eligible = () => ! store.get( 'dns_v4_lead' ) && Date.now() - seen > WEEK && ! $( '.drawer:not([hidden])' ) && ! $( '[data-popups]:not([hidden])' ) && exitModal.hidden;
		const show = () => {
			if ( ! eligible() ) {
				return;
			}
			exitModal.hidden = false;
			lockScroll( true );
			store.set( 'dns_v4_exit_seen', Date.now() );
			track( 'dns_v4_exit_offer_shown' );
			cleanup();
		};
		const armedAt = Date.now() + 8000;
		const onLeave = ( e ) => {
			if ( e.clientY <= 0 && Date.now() > armedAt ) {
				show();
			}
		};
		// Mobile: after 40s of browsing, the next quick scroll back up triggers it.
		let lastY = window.scrollY;
		let mobileArmed = false;
		const mobileTimer = setTimeout( () => ( mobileArmed = true ), 40000 );
		const onMobileScroll = () => {
			const y = window.scrollY;
			if ( mobileArmed && lastY - y > 120 && y > 400 ) {
				show();
			}
			lastY = y;
		};
		const cleanup = () => {
			document.removeEventListener( 'mouseout', onLeave );
			window.removeEventListener( 'scroll', onMobileScroll );
			clearTimeout( mobileTimer );
		};
		if ( fine.matches ) {
			on( document, 'mouseout', onLeave );
		} else {
			on( window, 'scroll', onMobileScroll, { passive: true } );
		}
		on( exitModal, 'click', ( e ) => {
			if ( e.target.closest( '[data-modal-close]' ) ) {
				closeModal();
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * Hero form: slides in from the right after a few seconds (desktop)
	 * ---------------------------------------------------------------- */
	const heroForm = $( '[data-hero-form]' );
	if ( heroForm ) {
		const wide = window.matchMedia( '(min-width: 1024px)' );
		const delay = ( parseInt( heroForm.getAttribute( 'data-hero-form' ), 10 ) || 10 ) * 1000;
		// Slides in on every page load; nothing is remembered between loads. It only
		// stays away on this page if it was closed or the quote form was opened.
		let skip = false;
		const open = () => {
			if ( skip || ! wide.matches || heroForm.classList.contains( 'is-open' ) ) {
				return;
			}
			heroForm.classList.add( 'is-open' );
			track( 'dns_v4_hero_form_shown' );
		};
		// Wait until the hero is on screen, so the slide-in is actually seen.
		const whenVisible = () => {
			if ( ! ( 'IntersectionObserver' in window ) ) {
				open();
				return;
			}
			const io = new IntersectionObserver(
				( entries ) => {
					if ( entries[ 0 ].isIntersecting ) {
						io.disconnect();
						open();
					}
				},
				{ threshold: 0.4 }
			);
			io.observe( heroForm.closest( '.hero' ) || heroForm );
		};
		setTimeout( whenVisible, delay );
		on( document, 'click', ( e ) => {
			if ( e.target.closest( '[data-quote]' ) ) {
				skip = true;
			}
		} );
		on( $( '[data-hero-form-close]', heroForm ), 'click', () => {
			heroForm.classList.remove( 'is-open' );
			skip = true;
			track( 'dns_v4_hero_form_closed' );
		} );
	}

	/* ------------------------------------------------------------------
	 * Floating quote button (desktop)
	 * ---------------------------------------------------------------- */
	const floatBtn = $( '.floating-quote' );
	if ( floatBtn ) {
		const footer = $( '.site-footer' );
		let footerVisible = false;
		if ( footer && 'IntersectionObserver' in window ) {
			new IntersectionObserver( ( [ en ] ) => {
				footerVisible = en.isIntersecting;
				toggleFloat();
			} ).observe( footer );
		}
		const toggleFloat = () => floatBtn.classList.toggle( 'is-visible', window.scrollY > 700 && ! footerVisible );
		on( window, 'scroll', toggleFloat, { passive: true } );
	}

	/* ------------------------------------------------------------------
	 * Hot tub finder quiz
	 * ---------------------------------------------------------------- */
	$$( '[data-quiz]' ).forEach( ( quiz ) => {
		const steps = $$( '[data-quiz-step]', quiz );
		const bar = $( '[data-quiz-bar]', quiz );
		const counter = $( '[data-quiz-counter]', quiz );
		const back = $( '[data-quiz-back]', quiz );
		const results = $( '[data-quiz-results]', quiz );
		// "Step 1 of 5" → "Step {n} of {t}" (placeholders without digits, so the second replace can't hit the first).
		const counterTpl = counter ? counter.textContent.replace( /\d+/, '{n}' ).replace( /\d+/, '{t}' ) : '';
		let current = 0;
		quiz._answers = {};

		const go = ( n ) => {
			// The answered question disappears: keep keyboard focus in the quiz on the new one (WCAG 2.4.3).
			const hadFocus = quiz.contains( document.activeElement );
			current = n;
			steps.forEach( ( s, i ) => ( s.hidden = i !== n ) );
			results.hidden = true;
			if ( gate ) {
				gate.hidden = true;
			}
			bar.style.width = ( ( n + 1 ) / steps.length ) * 100 + '%';
			if ( counter ) {
				counter.textContent = counterTpl.replace( '{n}', n + 1 ).replace( '{t}', steps.length );
			}
			back.disabled = n === 0;
			if ( hadFocus ) {
				const target = $( '[data-quiz-answer], input:not([type=hidden]), button', steps[ n ] );
				if ( target ) {
					target.focus( { preventScroll: true } );
				}
			}
		};
		// With a lead form set for the finder, the matches wait until the visitor has sent it.
		const gate = $( '[data-quiz-gate]', quiz );
		const showGate = () => {
			steps.forEach( ( s ) => ( s.hidden = true ) );
			results.hidden = true;
			gate.hidden = false;
			bar.style.width = '100%';
			back.disabled = false;
			// Fields with the class dns-v4-notes carry the answers into the lead.
			$$( '.dns-v4-notes input, .dns-v4-notes textarea', gate ).forEach( ( i ) => {
				i.value = Object.entries( quiz._answers ).map( ( [ k, v ] ) => `${ k }: ${ v.value }` ).join( '; ' );
			} );
			const first = $( 'input:not([type=hidden]):not([tabindex="-1"]), select, textarea', gate );
			if ( first ) {
				first.focus( { preventScroll: true } );
			}
			track( 'dns_v4_quiz_gate' );
		};
		const finish = () => ( gate && ! quiz._unlocked ? showGate() : showResults() );
		// The theme's own form announces a sent lead (a redirect confirmation leaves the page instead).
		on( quiz, 'dns-v4:lead', () => {
			if ( gate && ! gate.hidden ) {
				quiz._unlocked = true;
				gate.hidden = true;
				showResults();
			}
		} );
		const showResults = async () => {
			steps.forEach( ( s ) => ( s.hidden = true ) );
			results.hidden = false;
			bar.style.width = '100%';
			back.disabled = true;
			if ( counter ) {
				counter.textContent = '✓';
			}
			const list = $( '[data-quiz-list]', quiz );
			list.innerHTML = '<p class="col-span-3 py-6 text-center text-ink/50">…</p>';
			const a = quiz._answers;
			// The slide-out form can carry the answers (field class dns-v4-notes).
			const ask = $( '[data-quote]', results );
			if ( ask ) {
				ask.dataset.notes = Object.entries( a ).map( ( [ k, v ] ) => `${ k }: ${ v.value }` ).join( '; ' );
			}
			const qs = new URLSearchParams( { tier: ( a.level && a.level.tier ) || '', collection: ( a.use && a.use.collection ) || '' } );
			try {
				const res = await fetch( withLang( L.rest + 'recommend?' + qs.toString() ) );
				const items = await res.json();
				list.innerHTML = items
					.map(
						( p ) => `<a href="${ esc( p.url ) }" class="group block rounded-card bg-surface p-3 text-center transition hover:-translate-y-0.5 hover:shadow-soft">
							<span class="block aspect-square">${ p.image ? `<img src="${ esc( p.image ) }" alt="" class="h-full w-full object-contain transition group-hover:scale-105" loading="lazy">` : '' }</span>
							<span class="mt-2 block text-[11px] uppercase tracking-[.16em] text-ink/45">${ esc( p.collection ) }</span>
							<span class="block font-display text-lg text-ink">${ esc( p.name ) }</span></a>`
					)
					.join( '' );
			} catch ( e ) {
				list.innerHTML = '';
			}
			track( 'dns_v4_quiz_complete', { tier: qs.get( 'tier' ), collection: qs.get( 'collection' ) } );
		};

		on( quiz, 'click', ( e ) => {
			const opt = e.target.closest( '[data-quiz-answer]' );
			if ( opt ) {
				$$( '[data-quiz-answer]', opt.closest( '[data-quiz-step]' ) ).forEach( ( o ) => o.classList.toggle( 'is-active', o === opt ) );
				quiz._answers[ opt.dataset.key ] = { value: opt.dataset.value, tier: opt.dataset.tier, collection: opt.dataset.collection };
				setTimeout( () => ( current >= steps.length - 1 ? finish() : go( current + 1 ) ), 180 );
				if ( current === 0 ) {
					track( 'dns_v4_quiz_start' );
				}
			}
			if ( e.target.closest( '[data-quiz-back]' ) && ! back.disabled ) {
				go( gate && ! gate.hidden ? current : current - 1 );
			}
			if ( e.target.closest( '[data-quiz-restart]' ) ) {
				quiz._answers = {};
				$$( '.is-active', quiz ).forEach( ( o ) => o.classList.remove( 'is-active' ) );
				go( 0 );
			}
		} );
	} );

	/* ------------------------------------------------------------------
	 * No orphan words: inc/typography.php joins each block's last two
	 * words with a non-breaking space. Where that joined pair is wider than
	 * its box (a narrow card on a small phone), let it break again so the
	 * text never runs out of its box.
	 * ---------------------------------------------------------------- */
	const unglue = () => {
		$$( 'h1,h2,h3,h4,h5,h6,p,li,dd,dt,figcaption,blockquote,legend,label,summary,td,th,button' ).forEach( ( el ) => {
			if ( el.scrollWidth <= el.clientWidth + 1 || ! el.textContent.includes( ' ' ) ) {
				return;
			}
			const walker = document.createTreeWalker( el, NodeFilter.SHOW_TEXT );
			let last = null;
			let n;
			while ( ( n = walker.nextNode() ) ) {
				if ( n.data.includes( ' ' ) ) {
					last = n;
				}
			}
			if ( last ) {
				const i = last.data.lastIndexOf( ' ' );
				last.data = last.data.slice( 0, i ) + ' ' + last.data.slice( i + 1 );
			}
		} );
	};
	on( window, 'load', unglue );
	let unglueTimer;
	on( window, 'resize', () => {
		clearTimeout( unglueTimer );
		unglueTimer = setTimeout( unglue, 200 );
	}, { passive: true } );

	/* ------------------------------------------------------------------
	 * Cinematic hero finder: "Find My Perfect Hot Tub, Fast" swaps the
	 * glass panel's copy for the finder quiz in place (the link jumps to
	 * the #finder section without JS).
	 * ---------------------------------------------------------------- */
	const heroCine = $( '.hero-cine' );
	if ( heroCine ) {
		const fit = () => heroCine.style.setProperty( '--hero-top', Math.max( 0, heroCine.getBoundingClientRect().top + window.scrollY ) + 'px' );
		fit();
		on( window, 'resize', fit, { passive: true } );
		on( window, 'load', fit );
	}
	const heroIntro = $( '[data-hero-intro]' );
	const heroQuiz = $( '[data-hero-quiz]' );
	const heroFind = $( '[data-hero-finder]' );
	if ( heroIntro && heroQuiz && heroFind ) {
		on( heroFind, 'click', ( e ) => {
			e.preventDefault();
			const restart = $( '[data-quiz-restart]', heroQuiz );
			if ( restart ) {
				restart.click(); // Start from step 1 each time it opens.
			}
			heroIntro.hidden = true;
			heroQuiz.hidden = false;
			// The panel floats up to the middle of the hero while the visitor is filling it in.
			if ( heroCine ) {
				heroCine.classList.add( 'is-engaged' );
			}
			const first = $( '.quiz-option, input:not([type="hidden"]):not(.gfn-hp input), select, textarea', heroQuiz );
			if ( first ) {
				first.focus( { preventScroll: true } );
			}
			track( 'dns_v4_quiz_open', { place: 'hero' } );
		} );
		on( $( '[data-hero-close]', heroQuiz ), 'click', () => {
			heroQuiz.hidden = true;
			heroIntro.hidden = false;
			if ( heroCine ) {
				heroCine.classList.remove( 'is-engaged' );
			}
			heroFind.focus();
		} );
	}

	/* ------------------------------------------------------------------
	 * Financing calculator
	 * Config (products, terms, default APR, scheduled rate events) comes
	 * from the component's data-finance-config, so the block is portable.
	 * ---------------------------------------------------------------- */
	const wholeMoney = ( value ) => {
		try {
			return new Intl.NumberFormat( L.locale || 'en-US', { style: 'currency', currency: L.currency || 'USD', maximumFractionDigits: 0 } ).format( value );
		} catch ( e ) {
			return '$' + value.toLocaleString();
		}
	};
	$$( '[data-finance]' ).forEach( ( f ) => {
		let cfg;
		try {
			cfg = JSON.parse( f.dataset.financeConfig );
		} catch ( e ) {
			return;
		}
		const t = cfg.i18n || {};
		// Function replacers: amounts like "$12,000" must not be read as replacement patterns.
		const fmt = ( s, ...a ) => a.reduce( ( str, v, i ) => str.replace( `%${ i + 1 }$s`, () => v ).replace( '%s', () => v ), s || '' );
		const amount = $( '[data-finance-amount]', f );
		const amountText = $( '[data-finance-amount-text]', f );
		const term = $( '[data-finance-term]', f );
		const tabs = $$( '[data-finance-product]', f );
		const cta = $( '[data-quote][data-source="financing"]', f.closest( 'section' ) || document );
		const usd = ( v, d = 0 ) => {
			try {
				return new Intl.NumberFormat( L.locale || 'en-US', { style: 'currency', currency: cfg.currency || 'USD', maximumFractionDigits: d, minimumFractionDigits: d } ).format( v );
			} catch ( e ) {
				return '$' + Number( v ).toFixed( d );
			}
		};
		const pct = ( v ) => ( Math.round( v * 100 ) / 100 ).toString() + '%';
		const dateLabel = ( ymd ) => {
			const [ y, m, d ] = ymd.split( '-' ).map( Number );
			return new Date( y, m - 1, d ).toLocaleDateString( L.locale || 'en-US', { month: 'short', day: 'numeric' } );
		};
		// Visitor's own date, so a cached page still switches rates on time.
		const today = ( () => {
			const n = new Date();
			return `${ n.getFullYear() }-${ String( n.getMonth() + 1 ).padStart( 2, '0' ) }-${ String( n.getDate() ).padStart( 2, '0' ) }`;
		} )();
		const activeRules = ( cfg.rules || [] ).filter( ( r ) => today >= r.start && today <= r.end );
		const rateFor = ( months ) => {
			const rule = activeRules.find( ( r ) => ! r.max_term || months <= r.max_term );
			return rule ? { apr: rule.apr, rule } : { apr: cfg.apr, rule: null };
		};
		const termLabel = ( m ) => ( m % 12 === 0 ? ( m === 12 ? t.year : fmt( t.years, m / 12 ) ) : fmt( t.months, m ) );
		let product = cfg.products[ 0 ];

		const paint = ( range ) => {
			const p = ( ( range.value - range.min ) / ( range.max - range.min || 1 ) ) * 100;
			range.style.background = `linear-gradient(90deg, rgb(var(--c-primary)) ${ p }%, var(--range-track) ${ p }%)`;
		};
		const calc = () => {
			const a = Number( amount.value );
			const months = cfg.terms[ Number( term.value ) ] || cfg.defaultTerm;
			const { apr, rule } = rateFor( months );
			const r = apr / 100 / 12;
			const m = r > 0 ? ( a * r ) / ( 1 - Math.pow( 1 + r, -months ) ) : a / months;

			if ( document.activeElement !== amountText ) {
				amountText.value = Math.round( a ).toLocaleString( 'en-US' );
			}
			$( '[data-finance-term-out]', f ).textContent = termLabel( months );
			$( '[data-finance-out]', f ).textContent = usd( Math.round( m ) );
			$( '[data-finance-day]', f ).textContent = fmt( t.perDay, usd( ( m * 12 ) / 365, 2 ) );
			$( '[data-finance-rate]', f ).textContent = fmt( t.at, pct( apr ), months );

			// Active rate event: show it, or say which terms qualify.
			const promo = $( '[data-finance-promo]', f );
			const best = activeRules[ 0 ];
			let msg = '';
			if ( rule ) {
				msg = fmt( t.promo, rule.label ? `${ pct( rule.apr ) } APR · ${ rule.label }` : `${ pct( rule.apr ) } APR`, dateLabel( rule.end ) );
			} else if ( best && best.max_term ) {
				msg = fmt( t.promoTerm, pct( best.apr ), best.max_term );
			}
			$( '[data-finance-promo-text]', f ).textContent = msg;
			promo.classList.toggle( 'hidden', ! msg );
			promo.classList.toggle( 'flex', !! msg );

			paint( amount );
			paint( term );

			// The quote form receives the estimate, so sales knows what the buyer is planning.
			if ( cta ) {
				cta.dataset.product = fmt( t.lead, product.label, usd( a ), months, usd( Math.round( m ) ) );
				cta.dataset.interest = product.interest;
			}
		};

		const selectProduct = ( i ) => {
			product = cfg.products[ i ] || cfg.products[ 0 ];
			amount.min = product.min;
			amount.max = product.max;
			amount.step = product.step;
			amount.value = product.default;
			$( '[data-finance-min]', f ).textContent = usd( product.min );
			$( '[data-finance-max]', f ).textContent = usd( product.max );
			tabs.forEach( ( b ) => b.setAttribute( 'aria-selected', Number( b.dataset.financeProduct ) === i ? 'true' : 'false' ) );
			calc();
		};

		tabs.forEach( ( b ) =>
			on( b, 'click', () => {
				selectProduct( Number( b.dataset.financeProduct ) );
				track( 'dns_v4_finance_product', { product: product.label } );
			} )
		);
		on( amount, 'input', calc );
		on( term, 'input', calc );
		// Typed amounts are clamped to the product's range on commit.
		const commitTyped = () => {
			const v = Number( amountText.value.replace( /[^\d.]/g, '' ) );
			if ( v ) {
				amount.value = Math.min( product.max, Math.max( product.min, v ) );
			}
			amountText.value = Math.round( Number( amount.value ) ).toLocaleString( 'en-US' );
			calc();
		};
		on( amountText, 'change', commitTyped );
		on( amountText, 'blur', commitTyped );
		on( amountText, 'keydown', ( e ) => {
			if ( e.key === 'Enter' ) {
				e.preventDefault();
				commitTyped();
			}
		} );
		calc();
	} );

	/* ------------------------------------------------------------------
	 * Countdown
	 * ---------------------------------------------------------------- */
	$$( '[data-countdown]' ).forEach( ( el ) => {
		const end = new Date( el.dataset.countdown ).getTime();
		if ( isNaN( end ) ) {
			return;
		}
		const parts = { d: $( '[data-cd="d"]', el ), h: $( '[data-cd="h"]', el ), m: $( '[data-cd="m"]', el ), s: $( '[data-cd="s"]', el ) };
		const tick = () => {
			const diff = Math.max( 0, end - Date.now() );
			const v = { d: Math.floor( diff / 864e5 ), h: Math.floor( ( diff / 36e5 ) % 24 ), m: Math.floor( ( diff / 6e4 ) % 60 ), s: Math.floor( ( diff / 1e3 ) % 60 ) };
			Object.keys( parts ).forEach( ( k ) => parts[ k ] && ( parts[ k ].textContent = String( v[ k ] ).padStart( 2, '0' ) ) );
			if ( ! diff ) {
				clearInterval( timer );
				el.hidden = true;
			}
		};
		const timer = setInterval( tick, 1000 );
		tick();
	} );

	/* ------------------------------------------------------------------
	 * Promotions: live countdowns and "time left" pills, progress bars,
	 * offers folding away at their end time, filter chips by kind, and
	 * Copy buttons (promo codes, links) with a toast and a spark burst.
	 * Everything is drawn on the server first; this only keeps it live.
	 * ---------------------------------------------------------------- */
	const fmtStr = ( s, ...a ) => a.reduce( ( str, v, i ) => str.replace( new RegExp( `%${ i + 1 }\\$[sd]` ), () => v ).replace( /%[sd]/, () => v ), s || '' );
	const promoCalm = !! ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches );
	const promoTimers = $$( '[data-promo-timer]' );
	const promoText = ( ms, mode ) => {
		const start = mode === 'start';
		const d = Math.floor( ms / 864e5 );
		const h = Math.floor( ( ms / 36e5 ) % 24 );
		const m = Math.floor( ( ms / 6e4 ) % 60 );
		const s = Math.floor( ( ms / 1e3 ) % 60 );
		if ( d >= 2 ) {
			return fmtStr( start ? i18n.promoStartsDays : i18n.promoEndsDays, d );
		}
		if ( d === 1 || h > 0 ) {
			return fmtStr( start ? i18n.promoStartsHours : i18n.promoEndsHours, d * 24 + h, String( m ).padStart( 2, '0' ) );
		}
		return fmtStr( start ? i18n.promoStartsMins : i18n.promoEndsMins, m, String( s ).padStart( 2, '0' ) );
	};
	// Offers per row: the 2 / 3 / 4 buttons set the masonry columns; the choice is remembered on this device.
	const promoColBtns = $$( '[data-promo-cols]' );
	if ( promoColBtns.length ) {
		const setPromoCols = ( n, remember ) => {
			$$( '.promo-masonry[data-promo-grid], .promo-masonry[data-promo-masonry]' ).forEach( ( g ) => g.setAttribute( 'data-cols', n ) );
			promoColBtns.forEach( ( b ) => b.setAttribute( 'aria-pressed', b.dataset.promoCols === String( n ) ? 'true' : 'false' ) );
			if ( remember ) {
				store.set( 'dns_v4_promo_cols', String( n ) );
			}
			window.requestAnimationFrame( () => promoMasonry() );
		};
		const savedCols = store.get( 'dns_v4_promo_cols', '' );
		if ( [ '2', '3', '4' ].includes( String( savedCols ) ) ) {
			setPromoCols( savedCols, false );
		}
		promoColBtns.forEach( ( b ) => on( b, 'click', () => setPromoCols( b.dataset.promoCols, true ) ) );
	}
	// Masonry: each card spans as many 8px rows as it is tall, and the grid fills the free space in order,
	// so every column gets cards (CSS columns would leave the last one empty when there are few offers).
	const masonries = $$( '.promo-masonry' );
	const promoMasonry = () => {
		masonries.forEach( ( ul ) => {
			ul.classList.add( 'is-grid' );
			$$( ':scope > li', ul ).forEach( ( li ) => {
				const card = li.firstElementChild;
				if ( li.hidden || ! card ) {
					return;
				}
				li.style.gridRowEnd = 'span ' + Math.ceil( ( card.getBoundingClientRect().height + 24 ) / 8 );
			} );
		} );
	};
	if ( masonries.length ) {
		promoMasonry();
		on( window, 'load', promoMasonry );
		on( window, 'resize', promoMasonry, { passive: true } );
		if ( window.ResizeObserver ) {
			// Images arriving, text wrapping, a countdown changing a line: any card growing re-flows the grid.
			const ro = new ResizeObserver( () => window.requestAnimationFrame( promoMasonry ) );
			masonries.forEach( ( ul ) => $$( ':scope > li > *', ul ).forEach( ( card ) => ro.observe( card ) ) );
		}
	}
	const promoGrid = $( '[data-promo-grid]' );
	const promoCount = $( '[data-promo-count]' );
	const promoRefilter = () => {
		if ( ! promoGrid ) {
			return;
		}
		const active = $( '[data-promo-filter][aria-pressed="true"]' );
		const kind = active ? active.dataset.promoFilter : 'all';
		let shown = 0;
		$$( '[data-promo-kind]', promoGrid ).forEach( ( li ) => {
			const show = ! li.dataset.promoGone && ( kind === 'all' || li.dataset.promoKind === kind );
			li.hidden = ! show;
			shown += show ? 1 : 0;
		} );
		promoMasonry();
		// Chip counts follow offers that ended while the page was open.
		$$( '[data-promo-filter]' ).forEach( ( chip ) => {
			const k = chip.dataset.promoFilter;
			const n = $$( '[data-promo-kind]', promoGrid ).filter( ( li ) => ! li.dataset.promoGone && ( k === 'all' || li.dataset.promoKind === k ) ).length;
			const num = $( '.tabular-nums', chip );
			if ( num ) {
				num.textContent = n;
			}
			chip.hidden = k !== 'all' && ! n;
		} );
		if ( promoCount ) {
			promoCount.textContent = fmtStr( shown === 1 ? i18n.promoShown1 : i18n.promoShown, shown );
		}
	};
	const promoEnd = ( el, mode ) => {
		const item = el.closest( '[data-promo-item]' );
		const done = $( '[data-promo-done]', el );
		if ( mode === 'start' ) {
			// A teaser that just started: say so (the offer itself appears on refresh).
			if ( done ) {
				done.textContent = i18n.promoStarted;
				done.classList.remove( 'hidden' );
			} else {
				const left = $( '[data-promo-left]', el );
				if ( left ) {
					left.textContent = i18n.promoStarted;
				}
			}
			return;
		}
		if ( item && item.closest( 'li' ) ) {
			// A card: fold it away and update the filters.
			item.classList.add( 'is-ended' );
			setTimeout( () => {
				const li = item.closest( 'li' );
				li.dataset.promoGone = '1';
				li.hidden = true;
				promoRefilter();
			}, 550 );
		} else if ( done ) {
			// The spotlight or a promotion page: the offer is over.
			$$( '[aria-hidden="true"]', el ).forEach( ( g ) => ( g.hidden = true ) );
			done.textContent = i18n.promoEnded;
			done.classList.remove( 'hidden' );
			// Its code is no longer good.
			$$( '.promo-code', item || el.closest( 'section' ) || document ).forEach( ( c ) => ( c.hidden = true ) );
		}
	};
	promoTimers.forEach( ( el ) => {
		const to = Number( el.dataset.to );
		const mode = el.dataset.mode;
		if ( ! to ) {
			return;
		}
		const short = el.hasAttribute( 'data-short' );
		const left = $( '[data-promo-left]', el );
		const parts = { d: $( '[data-cd="d"]', el ), h: $( '[data-cd="h"]', el ), m: $( '[data-cd="m"]', el ), s: $( '[data-cd="s"]', el ) };
		let timer = 0;
		let fast = false;
		const tick = () => {
			const ms = Math.max( 0, to - Date.now() );
			// Seconds only in the big boxes or a pill's last hour (and when motion is welcome); otherwise every 30s.
			const wantFast = ! promoCalm && ( ! short || ms < 36e5 );
			if ( wantFast !== fast || ! timer ) {
				fast = wantFast;
				clearInterval( timer );
				timer = setInterval( tick, fast ? 1000 : 30000 );
			}
			if ( short && left ) {
				// Whole days stay as the server wrote them; the last day counts down live.
				if ( ms < 2 * 864e5 ) {
					left.textContent = promoText( ms, mode );
				}
				if ( mode === 'end' && ms < 3 * 864e5 && ! el.classList.contains( 'is-soon' ) ) {
					el.classList.add( 'is-soon', 'bg-accent', 'text-on-accent' );
					el.classList.remove( 'bg-ink/85', 'text-white' );
				}
			} else {
				const v = { d: Math.floor( ms / 864e5 ), h: Math.floor( ( ms / 36e5 ) % 24 ), m: Math.floor( ( ms / 6e4 ) % 60 ), s: Math.floor( ( ms / 1e3 ) % 60 ) };
				Object.keys( parts ).forEach( ( k ) => {
					const p = parts[ k ];
					const txt = String( v[ k ] ).padStart( 2, '0' );
					if ( p && p.textContent !== txt ) {
						p.textContent = txt;
						if ( ! promoCalm ) {
							p.classList.remove( 'is-tick' );
							void p.offsetWidth; // Restart the animation.
							p.classList.add( 'is-tick' );
						}
					}
				} );
			}
			if ( ! ms ) {
				clearInterval( timer );
				promoEnd( el, mode );
			}
		};
		tick();
	} );
	$$( '[data-promo-progress]' ).forEach( ( bar ) => {
		const from = Number( bar.dataset.from );
		const to = Number( bar.dataset.to );
		const set = () => ( bar.style.width = Math.max( 0, Math.min( 100, ( ( Date.now() - from ) / ( to - from ) ) * 100 ) ) + '%' );
		if ( from && to > from ) {
			setInterval( set, 60000 );
		}
	} );
	on( document, 'click', ( e ) => {
		const chip = e.target.closest( '[data-promo-filter]' );
		if ( ! chip ) {
			return;
		}
		$$( '[data-promo-filter]' ).forEach( ( c ) => {
			const on2 = c === chip;
			c.setAttribute( 'aria-pressed', on2 ? 'true' : 'false' );
			c.classList.toggle( 'chip--active', on2 );
			c.classList.toggle( 'bg-white', ! on2 );
		} );
		promoRefilter();
		track( 'dns_v4_promo_filter', { kind: chip.dataset.promoFilter } );
	} );

	// Copy buttons ([data-copy="text"]): promo codes and page links.
	// The old way, for browsers (or embedded views) that refuse the Clipboard API.
	const copyOld = ( text ) =>
		new Promise( ( resolve, reject ) => {
			const ta = document.createElement( 'textarea' );
			ta.value = text;
			ta.setAttribute( 'readonly', '' );
			ta.style.cssText = 'position:fixed;top:-100px;opacity:0';
			document.body.appendChild( ta );
			ta.select();
			try {
				document.execCommand( 'copy' ) ? resolve() : reject();
			} catch ( ex ) {
				reject( ex );
			}
			ta.remove();
		} );
	const copyText = ( text ) =>
		navigator.clipboard && window.isSecureContext ? navigator.clipboard.writeText( text ).catch( () => copyOld( text ) ) : copyOld( text );
	on( document, 'click', ( e ) => {
		const btn = e.target.closest( '[data-copy]' );
		if ( ! btn ) {
			return;
		}
		e.preventDefault();
		const label = $( '[data-copy-label]', btn );
		const was = label ? label.textContent : '';
		copyText( btn.dataset.copy ).then( () => {
			toast( btn.dataset.copyDone || i18n.copied );
			btn.classList.add( 'is-copied' );
			const check = $( 'svg.hidden', btn );
			if ( check ) {
				check.classList.remove( 'hidden' );
			}
			if ( label ) {
				label.textContent = i18n.copiedShort;
			}
			if ( ! promoCalm ) {
				for ( let k = 0; k < 10; k++ ) {
					const spark = document.createElement( 'span' );
					spark.className = 'promo-spark';
					spark.setAttribute( 'aria-hidden', 'true' );
					spark.style.setProperty( '--a', k * 36 + 'deg' );
					btn.appendChild( spark );
					setTimeout( () => spark.remove(), 750 );
				}
			}
			setTimeout( () => {
				btn.classList.remove( 'is-copied' );
				if ( check ) {
					check.classList.add( 'hidden' );
				}
				if ( label ) {
					label.textContent = was;
				}
			}, 2200 );
			track( 'dns_v4_promo_copy', { text: btn.closest( '.promo-code' ) ? 'code' : 'link' } );
		} ).catch( () => toast( i18n.copyFailed ) );
	} );

	/* ------------------------------------------------------------------
	 * Fade slider (hero showcase)
	 * ---------------------------------------------------------------- */
	$$( '[data-slider]' ).forEach( ( s ) => {
		const slides = $$( '[data-slide]', s );
		const dots = $$( '[data-slide-dot]', s );
		if ( slides.length < 2 ) {
			return;
		}
		let i = 0;
		let timer;
		const show = ( n ) => {
			i = ( n + slides.length ) % slides.length;
			slides.forEach( ( el, k ) => {
				const active = k === i;
				el.classList.toggle( 'opacity-0', ! active );
				el.classList.toggle( 'translate-x-8', ! active );
				el.classList.toggle( 'pointer-events-none', ! active );
				el.setAttribute( 'aria-hidden', active ? 'false' : 'true' );
			} );
			dots.forEach( ( d, k ) => {
				d.setAttribute( 'aria-current', k === i ? 'true' : 'false' );
				d.classList.toggle( 'w-8', k === i );
				d.classList.toggle( 'w-2', k !== i );
			} );
		};
		const auto = () => {
			clearInterval( timer );
			if ( s.dataset.autoplay && ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
				timer = setInterval( () => show( i + 1 ), Number( s.dataset.autoplay ) );
			}
		};
		// Once a visitor takes control (arrows / dots) the slider stops moving on its own,
		// which also gives touch users a way to stop it (WCAG 2.2.2). Hover and keyboard
		// focus pause it meanwhile.
		let userStopped = false;
		const takeOver = () => {
			userStopped = true;
			clearInterval( timer );
		};
		const resume = () => ! userStopped && auto();
		on( $( '[data-slide-next]', s ), 'click', () => {
			show( i + 1 );
			takeOver();
		} );
		on( $( '[data-slide-prev]', s ), 'click', () => {
			show( i - 1 );
			takeOver();
		} );
		dots.forEach( ( d, k ) =>
			on( d, 'click', () => {
				show( k );
				takeOver();
			} )
		);
		on( s, 'mouseenter', () => clearInterval( timer ) );
		on( s, 'mouseleave', resume );
		on( s, 'focusin', () => clearInterval( timer ) );
		on( s, 'focusout', resume );
		auto();
	} );

	/* ------------------------------------------------------------------
	 * Scroll-snap carousels + collection filter tabs
	 * ---------------------------------------------------------------- */
	$$( '[data-carousel]' ).forEach( ( c ) => {
		const track = $( '[data-carousel-track]', c );
		const progress = $( '[data-carousel-progress]', c );
		const step = () => {
			const item = $( 'li:not([hidden])', track );
			return item ? item.getBoundingClientRect().width + 20 : track.clientWidth * 0.8;
		};
		on( $( '[data-carousel-next]', c ), 'click', () => track.scrollBy( { left: step(), behavior: 'smooth' } ) );
		on( $( '[data-carousel-prev]', c ), 'click', () => track.scrollBy( { left: -step(), behavior: 'smooth' } ) );
		const update = () => {
			if ( ! progress ) {
				return;
			}
			const max = track.scrollWidth - track.clientWidth;
			const ratio = track.scrollWidth ? track.clientWidth / track.scrollWidth : 1;
			progress.style.width = Math.max( 10, ratio * 100 ) + '%';
			progress.style.transform = `translateX(${ max > 0 ? ( track.scrollLeft / max ) * ( ( 1 - ratio ) / ratio ) * 100 : 0 }%)`;
		};
		on( track, 'scroll', update, { passive: true } );
		on( window, 'resize', update );
		c._update = update;
		update();
	} );
	$$( '[data-filter-group]' ).forEach( ( g ) => {
		on( g, 'click', ( e ) => {
			const tab = e.target.closest( '[data-filter]' );
			if ( ! tab ) {
				return;
			}
			$$( '[data-filter]', g ).forEach( ( t ) => t.setAttribute( 'aria-selected', t === tab ? 'true' : 'false' ) );
			$$( '[data-filter-item]', g ).forEach( ( it ) => ( it.hidden = tab.dataset.filter !== 'all' && it.dataset.filterItem !== tab.dataset.filter ) );
			const track = $( '[data-carousel-track]', g );
			if ( track ) {
				track.scrollTo( { left: 0 } );
			}
			const c = $( '[data-carousel]', g );
			if ( c && c._update ) {
				c._update();
			}
		} );
	} );

	/* ------------------------------------------------------------------
	 * Product gallery + lightbox
	 * ---------------------------------------------------------------- */
	const lightbox = $( '[data-lightbox-modal]' );
	function closeLightbox() {
		if ( lightbox && ! lightbox.hidden ) {
			lightbox.hidden = true;
			lockScroll( false );
		}
	}
	on( document, 'click', ( e ) => {
		const thumb = e.target.closest( '[data-gallery-thumb]' );
		if ( thumb ) {
			const g = thumb.closest( '[data-gallery]' );
			const main = $( '[data-gallery-main]', g );
			const img = $( '[data-gallery-img]', g );
			if ( img ) {
				img.removeAttribute( 'srcset' );
				img.src = thumb.dataset.large;
			}
			if ( main ) {
				main.dataset.lightbox = thumb.dataset.full;
			}
			$$( '[data-gallery-thumb]', g ).forEach( ( t ) => t.setAttribute( 'aria-current', t === thumb ? 'true' : 'false' ) );
			return;
		}
		const lb = e.target.closest( '[data-lightbox]' );
		if ( lb && lightbox && lb.dataset.lightbox ) {
			$( '[data-lightbox-img]', lightbox ).src = lb.dataset.lightbox;
			lightbox.hidden = false;
			lockScroll( true );
			return;
		}
		if ( lightbox && ( e.target.closest( '[data-lightbox-close]' ) || e.target === lightbox ) ) {
			closeLightbox();
		}
	} );

	// Quantity steppers.
	on( document, 'click', ( e ) => {
		const b = e.target.closest( '[data-qty-minus],[data-qty-plus]' );
		if ( ! b ) {
			return;
		}
		const input = $( 'input', b.closest( '[data-qty]' ) );
		const v = Math.max( Number( input.min ) || 1, Math.min( Number( input.max ) || 99, ( Number( input.value ) || 1 ) + ( b.hasAttribute( 'data-qty-plus' ) ? 1 : -1 ) ) );
		input.value = v;
	} );

	/* ------------------------------------------------------------------
	 * Cart — WooCommerce Store API
	 * ---------------------------------------------------------------- */
	let nonce = L.storeNonce || '';
	const api = async ( path, method = 'GET', body ) => {
		const res = await fetch( withLang( L.storeApi + path ), {
			method,
			credentials: 'same-origin',
			headers: Object.assign( { 'Content-Type': 'application/json' }, nonce ? { Nonce: nonce } : {} ),
			body: body ? JSON.stringify( body ) : undefined,
		} );
		const n = res.headers.get( 'Nonce' );
		if ( n ) {
			nonce = n;
		}
		const json = await res.json();
		if ( ! res.ok ) {
			throw new Error( ( json && json.message ) || i18n.error );
		}
		return json;
	};
	const setCount = ( n ) =>
		$$( '[data-cart-count]' ).forEach( ( el ) => {
			el.textContent = n;
			el.classList.toggle( 'hidden', ! n );
		} );
	const drawer = $( '[data-drawer="cart"]' );
	const renderCart = ( cart ) => {
		setCount( cart.items_count || 0 );
		if ( ! drawer ) {
			return;
		}
		const list = $( '[data-cart-items]', drawer );
		const foot = $( '[data-cart-footer]', drawer );
		$( '[data-cart-drawer-count]', drawer ).textContent = cart.items_count ? `(${ cart.items_count })` : '';
		if ( ! cart.items || ! cart.items.length ) {
			list.innerHTML = `<div class="py-16 text-center"><p class="text-ink/55">${ esc( i18n.empty ) }</p><a href="${ esc( L.shopUrl ) }" class="btn btn-primary mt-5">${ esc( i18n.shopNow ) }</a></div>`;
			foot.hidden = true;
			$( '[data-free-ship]', drawer ).hidden = true;
			return;
		}
		list.innerHTML =
			'<ul class="divide-y divide-ink/10">' +
			cart.items
				.map(
					( it ) => `<li class="flex gap-4 py-4" data-key="${ esc( it.key ) }">
				<a href="${ esc( it.permalink ) }" class="h-20 w-20 shrink-0 overflow-hidden rounded-btn bg-surface">${ it.images && it.images[ 0 ] ? `<img src="${ esc( it.images[ 0 ].thumbnail ) }" alt="" class="h-full w-full object-contain p-1">` : '' }</a>
				<div class="min-w-0 flex-1">
					<div class="flex items-start justify-between gap-3"><a href="${ esc( it.permalink ) }" class="font-semibold leading-snug text-ink hover:text-primary">${ it.name }</a>
					<strong class="shrink-0 text-ink">${ money( it.totals.line_subtotal, it.totals ) }</strong></div>
					<div class="mt-3 flex items-center justify-between">
						<div class="qty h-10"><button type="button" data-cart-qty="-1" aria-label="-">−</button><input type="number" value="${ it.quantity }" min="1" readonly aria-label="${ esc( i18n.qty ) }" class="w-10"><button type="button" data-cart-qty="1" aria-label="+">+</button></div>
						<button type="button" class="text-sm text-ink/50 underline-offset-4 hover:text-red-600 hover:underline" data-cart-remove>${ esc( i18n.remove ) }</button>
					</div>
				</div></li>`
				)
				.join( '' ) +
			'</ul>';
		foot.hidden = false;
		$( '[data-cart-subtotal]', drawer ).textContent = money( cart.totals.total_items, cart.totals );

		const fs = $( '[data-free-ship]', drawer );
		if ( L.freeShip > 0 ) {
			const unit = cart.totals.currency_minor_unit || 2;
			const sub = Number( cart.totals.total_items ) / Math.pow( 10, unit );
			const left = Math.max( 0, L.freeShip - sub );
			fs.hidden = false;
			$( '[data-free-ship-text]', drawer ).textContent = left > 0 ? ( i18n.awayFrom || '%s' ).replace( '%s', money( left * Math.pow( 10, unit ), cart.totals ) ) : i18n.freeShip;
			$( '[data-free-ship-bar]', drawer ).style.width = Math.min( 100, ( sub / L.freeShip ) * 100 ) + '%';
		}
	};
	const loadCart = () => api( 'cart' ).then( renderCart ).catch( () => {} );
	const addToCart = async ( id, qty, btn ) => {
		if ( btn ) {
			btn.disabled = true;
			btn.classList.add( 'opacity-70' );
		}
		try {
			const cart = await api( 'cart/add-item', 'POST', { id: Number( id ), quantity: Number( qty ) || 1 } );
			renderCart( cart );
			track( 'add_to_cart', { product_id: id, quantity: qty } );
			if ( L.miniCart && drawer ) {
				openDrawer( 'cart' );
			} else {
				toast( i18n.added );
			}
		} catch ( ex ) {
			toast( ex.message || i18n.error );
		} finally {
			if ( btn ) {
				btn.disabled = false;
				btn.classList.remove( 'opacity-70' );
			}
		}
	};
	on( document, 'click', ( e ) => {
		const add = e.target.closest( '[data-add-to-cart]' );
		if ( add && L.storeApi ) {
			e.preventDefault();
			addToCart( add.dataset.addToCart, 1, add );
			return;
		}
		const cartLink = e.target.closest( '[data-cart-open]' );
		if ( cartLink && L.miniCart && drawer ) {
			e.preventDefault();
			openDrawer( 'cart' );
			loadCart();
			return;
		}
		const li = e.target.closest( '[data-cart-items] [data-key]' );
		if ( ! li ) {
			return;
		}
		const key = li.dataset.key;
		const q = e.target.closest( '[data-cart-qty]' );
		if ( q ) {
			const input = $( 'input', li );
			const next = Math.max( 1, Number( input.value ) + Number( q.dataset.cartQty ) );
			li.classList.add( 'opacity-60' );
			api( 'cart/update-item', 'POST', { key, quantity: next } ).then( renderCart ).catch( ( ex ) => toast( ex.message ) );
		}
		if ( e.target.closest( '[data-cart-remove]' ) ) {
			li.classList.add( 'opacity-40' );
			api( 'cart/remove-item', 'POST', { key } ).then( renderCart ).catch( ( ex ) => toast( ex.message ) );
		}
	} );
	on( document, 'submit', ( e ) => {
		const f = e.target.closest( '[data-add-to-cart-form]' );
		if ( ! f || ! L.storeApi ) {
			return;
		}
		e.preventDefault();
		addToCart( f.dataset.addToCartForm, $( '[name="quantity"]', f ).value, $( 'button[type=submit]', f ) );
	} );
	// Page-cache safe: refresh the header count if WooCommerce says there are items.
	if ( L.storeApi && document.cookie.indexOf( 'woocommerce_items_in_cart' ) !== -1 ) {
		loadCart();
	}

	/* ------------------------------------------------------------------
	 * Saved items (hearts) — stored in this browser
	 * ---------------------------------------------------------------- */
	const getSaved = () => ( store.get( 'dns_v4_saved', [] ) || [] ).map( Number ).filter( Boolean );
	/**
	 * Name of the product a heart button belongs to (card title, or the page title on a product page).
	 */
	const productNameFor = ( btn ) => {
		const scope = btn.closest( '.product-card, article, li' );
		const el = ( scope && $( 'h2, h3', scope ) ) || ( ! scope && $( 'h1' ) );
		return el ? el.textContent.trim() : '';
	};
	/**
	 * Ask before a product leaves the saved items. Resolves true to remove it.
	 * Uses the theme's <dialog> (focus is trapped and Esc cancels); falls back to confirm().
	 */
	const confirmUnsave = ( name ) => {
		const dlg = $( '[data-wishlist-confirm]' );
		const text = dlg && $( '[data-wishlist-confirm-text]', dlg );
		if ( ! dlg || typeof dlg.showModal !== 'function' ) {
			return Promise.resolve( window.confirm( ( text && text.dataset.fallback ) || 'Remove this product from your saved items?' ) );
		}
		text.textContent = name && text.dataset.template ? text.dataset.template.replace( '%s', name ) : text.dataset.fallback;
		return new Promise( ( resolve ) => {
			const onClose = () => {
				dlg.removeEventListener( 'close', onClose );
				dlg.removeEventListener( 'click', onBackdrop );
				resolve( dlg.returnValue === 'remove' );
			};
			// A click on the backdrop (the dialog element itself, outside its box) cancels.
			const onBackdrop = ( ev ) => {
				if ( ev.target === dlg ) {
					dlg.close( 'cancel' );
				}
			};
			dlg.returnValue = 'cancel';
			dlg.addEventListener( 'close', onClose );
			dlg.addEventListener( 'click', onBackdrop );
			dlg.showModal();
		} );
	};
	const paintSaved = () => {
		const saved = getSaved();
		$$( '[data-save]' ).forEach( ( b ) => {
			const is = saved.includes( Number( b.dataset.save ) );
			b.classList.toggle( 'is-saved', is );
			b.setAttribute( 'aria-pressed', is ? 'true' : 'false' );
		} );
		$$( '[data-saved-count]' ).forEach( ( el ) => {
			el.textContent = saved.length;
			el.classList.toggle( 'hidden', ! saved.length );
		} );
	};
	on( document, 'click', ( e ) => {
		const b = e.target.closest( '[data-save]' );
		if ( ! b ) {
			return;
		}
		e.preventDefault();
		const id = Number( b.dataset.save );
		const apply = () => {
			let saved = getSaved();
			const wasSaved = saved.includes( id );
			saved = wasSaved ? saved.filter( ( x ) => x !== id ) : saved.concat( id );
			store.set( 'dns_v4_saved', saved );
			paintSaved();
			if ( ! wasSaved ) {
				toast( i18n.saved );
				track( 'add_to_wishlist', { product_id: id } );
			} else if ( i18n.unsaved ) {
				toast( i18n.unsaved );
			}
			if ( $( '[data-saved-list]' ) ) {
				renderSaved();
			}
		};
		// Saving is instant; removing a saved product asks first.
		if ( getSaved().includes( id ) ) {
			confirmUnsave( productNameFor( b ) ).then( ( ok ) => ok && apply() );
		} else {
			apply();
		}
	} );
	// Shared with assets/js/blog-hub.js (saved articles use the same toast and confirmation).
	L.toast = toast;
	L.confirmUnsave = confirmUnsave;
	const renderSaved = async () => {
		const list = $( '[data-saved-list]' );
		if ( ! list ) {
			return;
		}
		const ids = getSaved();
		$( '[data-saved-empty]' ).classList.toggle( 'hidden', !! ids.length );
		$( '[data-saved-cta]' ).classList.toggle( 'hidden', ! ids.length );
		if ( ! ids.length ) {
			list.innerHTML = '';
			return;
		}
		try {
			const items = await api( `products?include=${ ids.join( ',' ) }&per_page=50` );
			list.innerHTML = items
				.map( ( p ) => {
					const priced = p.prices && p.prices.price !== '';
					return `<li><article class="product-card group relative flex h-full flex-col">
						<div class="product-card__media relative overflow-hidden"><a href="${ esc( p.permalink ) }" class="block aspect-square">${ p.images && p.images[ 0 ] ? `<img src="${ esc( p.images[ 0 ].src ) }" alt="" class="h-full w-full object-contain p-5" loading="lazy">` : '' }</a>
						<button type="button" class="save-btn is-saved absolute right-3 top-3" data-save="${ p.id }" aria-pressed="true" aria-label="${ esc( i18n.remove ) }"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.75"><path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7Z"/></svg></button></div>
						<div class="product-card__body flex flex-1 flex-col"><h3 class="font-display text-xl text-ink"><a href="${ esc( p.permalink ) }">${ p.name }</a></h3>
						${ priced ? `<p class="mt-2 flex-1 text-[15px] font-semibold text-ink">${ money( p.prices.price, p.prices ) }</p>` : '<div class="flex-1"></div>' }
						<div class="mt-4">${ priced && p.is_purchasable ? `<a href="${ esc( p.add_to_cart.url ) }" class="btn btn-primary btn-sm w-full" data-add-to-cart="${ p.id }">${ esc( i18n.addToCart ) }</a>` : `<button type="button" class="btn btn-accent btn-sm h-auto w-full whitespace-normal py-2 text-center leading-tight" data-quote data-product="${ esc( p.name ) }" data-source="wishlist">${ esc( i18n.getPrice ).replace( '%s', p.name ) }</button>` }</div></div></article></li>`;
				} )
				.join( '' );
			const cta = $( '[data-saved-cta] [data-quote]' );
			if ( cta ) {
				cta.dataset.product = items.map( ( p ) => p.name ).join( ', ' );
			}
		} catch ( e ) {}
	};
	paintSaved();
	renderSaved();

	/* ------------------------------------------------------------------
	 * Small helpers
	 * ---------------------------------------------------------------- */
	$$( '[data-auto-submit]' ).forEach( ( f ) => on( f, 'change', () => f.submit() ) );
	on( document, 'click', ( e ) => {
		if ( e.target.closest( '[data-scroll-top]' ) ) {
			e.preventDefault();
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		}
		const call = e.target.closest( '[data-track="call"]' );
		if ( call ) {
			track( 'dns_v4_call_click', { href: call.getAttribute( 'href' ) } );
		}
	} );

	// Reveal on scroll.
	const reveals = $$( '.reveal' );
	if ( 'IntersectionObserver' in window ) {
		const io = new IntersectionObserver(
			( entries ) =>
				entries.forEach( ( en ) => {
					if ( en.isIntersecting ) {
						en.target.classList.add( 'is-in' );
						io.unobserve( en.target );
					}
				} ),
			{ rootMargin: '0px 0px -8% 0px', threshold: 0.05 }
		);
		reveals.forEach( ( el ) => io.observe( el ) );
	} else {
		reveals.forEach( ( el ) => el.classList.add( 'is-in' ) );
	}

	// Background video pause button (WCAG 2.2.2 Pause, Stop, Hide). Visitors who ask
	// their device to reduce motion get the video paused from the start.
	const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	$$( '[data-video-toggle]' ).forEach( ( btn ) => {
		const v = btn.parentElement && $( 'video[data-bg-video]', btn.parentElement );
		if ( ! v ) {
			btn.hidden = true;
			return;
		}
		const set = ( paused ) => {
			btn.dataset.paused = paused ? 'true' : 'false';
			btn.setAttribute( 'aria-label', paused ? btn.dataset.labelPlay : btn.dataset.labelPause );
			v.dataset.userPaused = paused ? '1' : '';
			if ( paused ) {
				v.pause();
			} else {
				const p = v.play();
				if ( p && p.catch ) {
					p.catch( () => {} );
				}
			}
		};
		if ( reduceMotion ) {
			set( true );
		}
		on( btn, 'click', () => set( btn.dataset.paused !== 'true' ) );
	} );

	// Pause background videos when off-screen (battery / data); never restart one the visitor paused.
	if ( 'IntersectionObserver' in window ) {
		const vio = new IntersectionObserver( ( entries ) =>
			entries.forEach( ( en ) => {
				if ( en.isIntersecting && en.target.dataset.userPaused !== '1' ) {
					const p = en.target.play();
					if ( p && p.catch ) {
						p.catch( () => {} );
					}
				} else {
					en.target.pause();
				}
			} )
		);
		$$( 'video[autoplay]' ).forEach( ( v ) => vio.observe( v ) );
	}

	/* ------------------------------------------------------------------
	 * Admin toolbar (logged-in users only, inc/admin-bar.php): "Hide
	 * toolbar" in the toolbar hides it; the "Toolbar" tab brings it back.
	 * Remembered in this browser; the head script applies it before paint.
	 * ---------------------------------------------------------------- */
	const barShow = $( '[data-adminbar-show]' );
	const barHide = $( '#wp-admin-bar-dns-v4-hide-bar > .ab-item' );
	if ( barShow && barHide ) {
		const setBar = ( hidden ) => {
			document.documentElement.classList.toggle( 'dns-v4-bar-off', hidden );
			try {
				if ( hidden ) {
					window.localStorage.setItem( 'dns_v4_adminbar', 'hidden' );
				} else {
					window.localStorage.removeItem( 'dns_v4_adminbar' );
				}
			} catch ( ex ) {}
			// Keep keyboard focus on the control that undoes it.
			( hidden ? barShow : barHide ).focus();
		};
		barHide.setAttribute( 'role', 'button' );
		on( barHide, 'click', ( e ) => {
			e.preventDefault();
			setBar( true );
		} );
		on( barShow, 'click', () => setBar( false ) );
	}
}() );
