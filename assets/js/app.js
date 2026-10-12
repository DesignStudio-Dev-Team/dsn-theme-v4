/**
 * DesignStudio v4 — front-end behaviour. Vanilla JS, no jQuery, no build step.
 *
 * Modules: header, navigation, drawers, search, announcements, quote drawer,
 * lead forms, exit offer, quiz, financing, countdown, sliders & carousels,
 * gallery, Store API cart, saved items, small UI helpers.
 */
( function () {
	'use strict';

	const L = window.Lumina || {};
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
		if ( meta && window.LuminaModeColors ) {
			meta.setAttribute( 'content', window.LuminaModeColors[ dark ? 'dark' : 'light' ] );
		}
	};
	const setMode = ( dark, save ) => {
		root.classList.add( 'mode-switching' );
		root.classList.toggle( 'dark', dark );
		syncMode();
		setTimeout( () => root.classList.remove( 'mode-switching' ), 400 );
		if ( save ) {
			try {
				window.localStorage.setItem( 'lumina_mode', dark ? 'dark' : 'light' );
			} catch ( e ) {}
			track( 'lumina_color_mode', { mode: dark ? 'dark' : 'light' } );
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
				saved = window.localStorage.getItem( 'lumina_mode' );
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
	const onScroll = () => {
		if ( header ) {
			header.classList.toggle( 'is-scrolled', window.scrollY > 12 );
		}
		setHeaderVars();
	};
	on( window, 'scroll', onScroll, { passive: true } );
	on( window, 'resize', setHeaderVars );
	onScroll();

	/* ------------------------------------------------------------------
	 * Desktop navigation (click / hover / keyboard)
	 * ---------------------------------------------------------------- */
	const navItems = $$( '[data-nav-item]' );
	const closeNav = ( except ) => {
		navItems.forEach( ( li ) => {
			const btn = $( '[data-nav-toggle]', li );
			if ( ! btn || li === except ) {
				return;
			}
			btn.setAttribute( 'aria-expanded', 'false' );
			const panel = document.getElementById( btn.getAttribute( 'aria-controls' ) );
			if ( panel ) {
				panel.hidden = true;
			}
		} );
	};
	const openNav = ( li ) => {
		const btn = $( '[data-nav-toggle]', li );
		if ( ! btn ) {
			return;
		}
		closeNav( li );
		setHeaderVars();
		btn.setAttribute( 'aria-expanded', 'true' );
		const panel = document.getElementById( btn.getAttribute( 'aria-controls' ) );
		if ( panel ) {
			panel.hidden = false;
		}
	};
	const fine = window.matchMedia( '(hover: hover) and (pointer: fine)' );
	navItems.forEach( ( li ) => {
		const btn = $( '[data-nav-toggle]', li );
		if ( ! btn ) {
			on( li, 'mouseenter', () => fine.matches && closeNav() );
			return;
		}
		let timer;
		on( btn, 'click', () => ( btn.getAttribute( 'aria-expanded' ) === 'true' ? closeNav() : openNav( li ) ) );
		on( li, 'mouseenter', () => {
			if ( fine.matches ) {
				clearTimeout( timer );
				timer = setTimeout( () => openNav( li ), 90 );
			}
		} );
		on( li, 'mouseleave', () => {
			if ( fine.matches ) {
				clearTimeout( timer );
				timer = setTimeout( () => closeNav(), 180 );
			}
		} );
	} );
	on( document, 'click', ( e ) => {
		if ( ! e.target.closest( '[data-nav-item]' ) ) {
			closeNav();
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
		$$( '.drawer.is-open' ).forEach( ( o ) => o !== d && closeDrawer( o, true ) );
		lastFocus = document.activeElement;
		d.hidden = false;
		lockScroll( true );
		requestAnimationFrame( () => {
			d.classList.add( 'is-open' );
			const f = focusables( $( '.drawer__panel', d ) );
			if ( f.length ) {
				setTimeout( () => f[ 0 ].focus( { preventScroll: true } ), 60 );
			}
		} );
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
			$$( '.drawer.is-open' ).forEach( ( d ) => closeDrawer( d ) );
			closeSearch();
			closeModal();
			closeLightbox();
		}
		// Trap focus inside an open drawer / modal.
		if ( e.key === 'Tab' ) {
			const scope = $( '.drawer.is-open .drawer__panel' ) || $( '.modal:not([hidden]) .modal__panel' );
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

	// Close the mobile menu when an in-page anchor is followed.
	on( document, 'click', ( e ) => {
		const a = e.target.closest( '[data-drawer="menu"] a[href*="#"]' );
		if ( a && ! a.hasAttribute( 'data-quote' ) ) {
			closeDrawer( $( '[data-drawer="menu"]' ) );
		}
	} );

	/* ------------------------------------------------------------------
	 * Search overlay with live product suggestions (Store API)
	 * ---------------------------------------------------------------- */
	const search = $( '[data-search]' );
	const searchInput = $( '[data-search-input]' );
	const searchResults = $( '[data-search-results]' );
	function closeSearch() {
		if ( search && ! search.hidden ) {
			search.hidden = true;
			lockScroll( false );
		}
	}
	on( document, 'click', ( e ) => {
		if ( e.target.closest( '[data-search-open]' ) && search ) {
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
	 * Announcement bar (rotate + dismiss for the session)
	 * ---------------------------------------------------------------- */
	const announce = $( '[data-announce]' );
	if ( announce ) {
		if ( session.get( 'lumina_announce' ) === 'closed' ) {
			announce.hidden = true;
		}
		const items = $$( '[data-announce-item]', announce );
		let idx = 0;
		if ( items.length > 1 ) {
			setInterval( () => {
				items[ idx ].classList.add( 'hidden' );
				idx = ( idx + 1 ) % items.length;
				items[ idx ].classList.remove( 'hidden' );
			}, 5000 );
		}
		on( $( '[data-announce-close]', announce ), 'click', () => {
			announce.hidden = true;
			session.set( 'lumina_announce', 'closed' );
			setHeaderVars();
		} );
	}

	/* ------------------------------------------------------------------
	 * UTM / attribution capture (first touch, per session)
	 * ---------------------------------------------------------------- */
	( () => {
		const params = new URLSearchParams( window.location.search );
		const keys = [ 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'msclkid' ];
		const found = keys.filter( ( k ) => params.get( k ) ).map( ( k ) => `${ k }=${ params.get( k ) }` );
		if ( found.length && ! session.get( 'lumina_utm' ) ) {
			session.set( 'lumina_utm', found.join( '&' ) );
		}
		if ( ! session.get( 'lumina_ref' ) && document.referrer && document.referrer.indexOf( window.location.host ) === -1 ) {
			session.set( 'lumina_ref', document.referrer );
		}
	} )();

	/* ------------------------------------------------------------------
	 * Quote drawer
	 * ---------------------------------------------------------------- */
	const quoteDrawer = $( '[data-drawer="quote"]' );
	const quoteTitle = quoteDrawer ? $( '[data-quote-title]', quoteDrawer ).textContent : '';
	on( document, 'click', ( e ) => {
		const b = e.target.closest( '[data-quote]' );
		if ( ! b || ! quoteDrawer ) {
			return;
		}
		e.preventDefault();
		const form = $( '[data-lead-form]', quoteDrawer );
		const success = form && form.nextElementSibling;
		// Fresh form each time it's opened after a successful submission.
		if ( form && form.hidden ) {
			form.hidden = false;
			form.reset();
			if ( success ) {
				success.classList.add( 'hidden' );
			}
		}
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
		if ( form ) {
			$( '[data-lead-product]', form ).value = product;
			$( '[name="source"]', form ).value = d.source || 'drawer';
			const interest = $( '[data-lead-interest]', form );
			if ( interest && d.interest ) {
				const opt = Array.from( interest.options || [] ).find( ( o ) => o.value === d.interest );
				if ( opt || interest.tagName !== 'SELECT' ) {
					interest.value = d.interest;
				}
			}
		}
		openDrawer( 'quote' );
		track( 'lumina_quote_open', { source: d.source || '', product } );
	} );

	/* ------------------------------------------------------------------
	 * Lead forms → lumina/v1/lead
	 * ---------------------------------------------------------------- */
	on( document, 'submit', async ( e ) => {
		const form = e.target.closest( '[data-lead-form]' );
		if ( ! form ) {
			return;
		}
		e.preventDefault();
		const data = Object.fromEntries( new FormData( form ).entries() );
		const err = $( '[data-lead-error]', form );
		$$( '.field.is-invalid', form ).forEach( ( f ) => f.classList.remove( 'is-invalid' ) );

		// Client-side validation: name + (email or phone).
		const bad = [];
		if ( ! ( data.name || '' ).trim() ) {
			bad.push( 'name' );
		}
		const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( data.email || '' );
		const phoneOk = ( data.phone || '' ).replace( /\D/g, '' ).length >= 7;
		if ( ! emailOk && ! phoneOk ) {
			bad.push( data.email ? 'email' : 'phone' );
			if ( ! data.email && ! data.phone ) {
				bad.push( 'email' );
			}
		}
		if ( bad.length ) {
			bad.forEach( ( n ) => {
				const f = $( `[name="${ n }"]`, form );
				if ( f && f.closest( '.field' ) ) {
					f.closest( '.field' ).classList.add( 'is-invalid' );
				}
			} );
			err.textContent = i18n.required;
			err.classList.remove( 'hidden' );
			const first = $( '.is-invalid .input', form );
			if ( first ) {
				first.focus();
			}
			return;
		}

		const quiz = form.closest( '[data-quiz]' );
		if ( quiz && quiz._answers ) {
			data.quiz = Object.entries( quiz._answers )
				.map( ( [ k, v ] ) => `${ k }: ${ v.value }` )
				.join( '\n' );
		}
		data.page = window.location.href;
		data.utm = session.get( 'lumina_utm' ) || '';
		data.referrer = session.get( 'lumina_ref' ) || '';

		const btn = $( 'button[type=submit]', form );
		const label = $( '[data-lead-label]', form );
		const orig = label ? label.textContent : '';
		btn.disabled = true;
		if ( label ) {
			label.textContent = i18n.sending;
		}
		err.classList.add( 'hidden' );

		try {
			const res = await fetch( withLang( L.rest + 'lead' ), { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify( data ) } );
			const json = await res.json().catch( () => ( {} ) );
			if ( ! res.ok ) {
				throw new Error( json.message || i18n.error );
			}
			store.set( 'lumina_lead', Date.now() );
			track( 'generate_lead', { source: data.source, interest: data.interest || '', product: data.product || '' } );
			form.dispatchEvent( new CustomEvent( 'lumina:lead', { bubbles: true, detail: data } ) );
			const success = form.nextElementSibling;
			if ( success && success.hasAttribute( 'data-lead-success' ) && ! quiz ) {
				form.hidden = true;
				success.classList.remove( 'hidden' );
				success.scrollIntoView( { block: 'nearest', behavior: 'smooth' } );
			}
		} catch ( ex ) {
			err.textContent = ex.message || i18n.error;
			err.classList.remove( 'hidden' );
		} finally {
			btn.disabled = false;
			if ( label ) {
				label.textContent = orig;
			}
		}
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
		const seen = store.get( 'lumina_exit_seen', 0 );
		const eligible = () => ! store.get( 'lumina_lead' ) && Date.now() - seen > WEEK && ! $( '.drawer.is-open' ) && exitModal.hidden;
		const show = () => {
			if ( ! eligible() ) {
				return;
			}
			exitModal.hidden = false;
			lockScroll( true );
			store.set( 'lumina_exit_seen', Date.now() );
			track( 'lumina_exit_offer_shown' );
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
		const counterTpl = counter ? counter.textContent.replace( /\d+/, '%1' ).replace( /\d+/, '%2' ) : '';
		let current = 0;
		quiz._answers = {};

		const go = ( n ) => {
			current = n;
			steps.forEach( ( s, i ) => ( s.hidden = i !== n ) );
			results.hidden = true;
			bar.style.width = ( ( n + 1 ) / steps.length ) * 100 + '%';
			if ( counter ) {
				counter.textContent = counterTpl.replace( '%1', n + 1 ).replace( '%2', steps.length );
			}
			back.disabled = n === 0;
		};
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
			track( 'lumina_quiz_complete', { tier: qs.get( 'tier' ), collection: qs.get( 'collection' ) } );
		};

		on( quiz, 'click', ( e ) => {
			const opt = e.target.closest( '[data-quiz-answer]' );
			if ( opt ) {
				$$( '[data-quiz-answer]', opt.closest( '[data-quiz-step]' ) ).forEach( ( o ) => o.classList.toggle( 'is-active', o === opt ) );
				quiz._answers[ opt.dataset.key ] = { value: opt.dataset.value, tier: opt.dataset.tier, collection: opt.dataset.collection };
				setTimeout( () => go( Math.min( current + 1, steps.length - 1 ) ), 180 );
				if ( current === 0 ) {
					track( 'lumina_quiz_start' );
				}
			}
			if ( e.target.closest( '[data-quiz-back]' ) && current > 0 ) {
				go( current - 1 );
			}
			if ( e.target.closest( '[data-quiz-skip]' ) ) {
				showResults();
			}
			if ( e.target.closest( '[data-quiz-restart]' ) ) {
				quiz._answers = {};
				$$( '.is-active', quiz ).forEach( ( o ) => o.classList.remove( 'is-active' ) );
				go( 0 );
			}
		} );
		on( quiz, 'lumina:lead', showResults );
	} );

	/* ------------------------------------------------------------------
	 * Financing calculator
	 * ---------------------------------------------------------------- */
	const wholeMoney = ( value ) => {
		try {
			return new Intl.NumberFormat( L.locale || 'en-US', { style: 'currency', currency: L.currency || 'USD', maximumFractionDigits: 0 } ).format( value );
		} catch ( e ) {
			return '$' + value.toLocaleString();
		}
	};
	$$( '[data-finance]' ).forEach( ( f ) => {
		const price = $( '[data-finance-price]', f );
		const priceOut = $( '[data-finance-price-out]', f );
		const out = $( '[data-finance-out]', f );
		const calc = () => {
			const p = Number( price.value );
			const termEl = $( '[data-finance-term]:checked', f );
			const n = termEl ? Number( termEl.value ) : L.months || 120;
			const r = ( L.apr || 0 ) / 100 / 12;
			const m = r > 0 ? ( p * r ) / ( 1 - Math.pow( 1 + r, -n ) ) : p / n;
			priceOut.textContent = wholeMoney( p );
			out.textContent = wholeMoney( Math.round( m ) );
			price.style.background = `linear-gradient(90deg, rgb(var(--c-primary)) ${ ( ( p - price.min ) / ( price.max - price.min ) ) * 100 }%, rgb(var(--c-ink) / .1) 0)`;
		};
		on( f, 'input', calc );
		on( f, 'change', calc );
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
		on( $( '[data-slide-next]', s ), 'click', () => {
			show( i + 1 );
			auto();
		} );
		on( $( '[data-slide-prev]', s ), 'click', () => {
			show( i - 1 );
			auto();
		} );
		dots.forEach( ( d, k ) =>
			on( d, 'click', () => {
				show( k );
				auto();
			} )
		);
		on( s, 'mouseenter', () => clearInterval( timer ) );
		on( s, 'mouseleave', auto );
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
	const getSaved = () => ( store.get( 'lumina_saved', [] ) || [] ).map( Number ).filter( Boolean );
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
		let saved = getSaved();
		saved = saved.includes( id ) ? saved.filter( ( x ) => x !== id ) : saved.concat( id );
		store.set( 'lumina_saved', saved );
		paintSaved();
		if ( saved.includes( id ) ) {
			toast( i18n.saved );
			track( 'add_to_wishlist', { product_id: id } );
		}
		if ( $( '[data-saved-list]' ) ) {
			renderSaved();
		}
	} );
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
						<p class="mt-2 flex-1 text-[15px] font-semibold ${ priced ? 'text-ink' : 'text-primary' }">${ priced ? money( p.prices.price, p.prices ) : esc( i18n.requestPrice ) }</p>
						<div class="mt-4">${ priced && p.is_purchasable ? `<a href="${ esc( p.add_to_cart.url ) }" class="btn btn-primary btn-sm w-full" data-add-to-cart="${ p.id }">${ esc( i18n.addToCart ) }</a>` : `<button type="button" class="btn btn-accent btn-sm w-full" data-quote data-product="${ esc( p.name ) }" data-source="wishlist">${ esc( i18n.getPrice ) }</button>` }</div></div></article></li>`;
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
			track( 'lumina_call_click', { href: call.getAttribute( 'href' ) } );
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

	// Pause background videos when off-screen (battery / data).
	if ( 'IntersectionObserver' in window ) {
		const vio = new IntersectionObserver( ( entries ) =>
			entries.forEach( ( en ) => {
				if ( en.isIntersecting ) {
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
}() );
