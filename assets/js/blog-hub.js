/**
 * Blog hub (page-templates/blog-landing.php): progressive enhancement.
 * Playlist carousel, instant search suggestions, category filter (with a
 * "More" popover), sort, grid/list view, saved articles (localStorage),
 * share, AJAX pagination and back-to-top. Vanilla JS, no jQuery.
 *
 * Styling is Tailwind utilities in the template; this file only flips state
 * through data-* / aria-* attributes (data-active, data-view, aria-pressed,
 * aria-selected) and the theme's own chip--active class. The toast and the
 * "remove from saved items" dialog come from the main theme script.
 */
( function () {
	'use strict';

	const root = document.querySelector( '[data-hub]' );
	if ( ! root || ! window.fetch || ! window.URLSearchParams ) {
		return;
	}

	const L = window.DnsV4 || {};
	const $ = ( s, c = root ) => c.querySelector( s );
	const $$ = ( s, c = root ) => Array.from( c.querySelectorAll( s ) );
	const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const per = parseInt( root.dataset.per, 10 ) || 12;
	// localStorage is shared by every site on the same origin (e.g. localhost), so key it per site.
	const site = root.dataset.site || window.location.origin;
	const KEY_SAVED = 'dns_v4_blog_saved:' + site;
	const KEY_VIEW = 'dns_v4_blog_view:' + site;

	const load = ( key, fallback ) => {
		try {
			const v = JSON.parse( window.localStorage.getItem( key ) );
			return v === null || v === undefined ? fallback : v;
		} catch ( e ) {
			return fallback;
		}
	};
	const save = ( key, val ) => {
		try {
			window.localStorage.setItem( key, JSON.stringify( val ) );
		} catch ( e ) {}
	};
	const say = ( msg ) => L.toast && L.toast( msg );
	const endpoint = ( path, params ) => {
		const qs = new URLSearchParams( params );
		if ( L.lang ) {
			qs.set( 'lang', L.lang );
		}
		return ( L.rest || '/wp-json/dns-v4/v1/' ) + path + '?' + qs.toString();
	};

	/* ------------------------------------------------------------------
	 * Playlist carousel
	 * ---------------------------------------------------------------- */
	const feature = $( '[data-hub-feature]' );
	if ( feature ) {
		const slides = $$( '[data-hub-slide]', feature );
		const tabs = $$( '[data-hub-tab]', feature );
		const stage = $( '[data-hub-stage]', feature );
		const pauseBtn = $( '[data-hub-pause]', feature );
		const DUR = 6000;
		let cur = 0;
		let timer = null;
		let hover = false;
		let userPaused = reduce;
		feature.style.setProperty( '--hub-dur', DUR / 1000 + 's' );

		const bars = () => $$( '[data-hub-bar]', feature );
		const syncPause = () => {
			const paused = hover || userPaused;
			bars().forEach( ( b ) => ( b.style.animationPlayState = paused ? 'paused' : 'running' ) );
		};
		const schedule = () => {
			clearTimeout( timer );
			if ( ! hover && ! userPaused && ! document.hidden ) {
				timer = setTimeout( () => show( cur + 1 ), DUR );
			}
			syncPause();
		};
		const show = ( i ) => {
			cur = ( i + slides.length ) % slides.length;
			slides.forEach( ( s, n ) => {
				const on = n === cur;
				s.dataset.active = on ? 'true' : 'false';
				if ( on ) {
					s.removeAttribute( 'aria-hidden' );
				} else {
					s.setAttribute( 'aria-hidden', 'true' );
				}
				const a = $( '[data-hub-slide-link]', s );
				if ( a ) {
					a.tabIndex = on ? 0 : -1;
				}
			} );
			tabs.forEach( ( t, n ) => t.setAttribute( 'aria-selected', n === cur ? 'true' : 'false' ) );
			schedule();
		};

		tabs.forEach( ( t, n ) => on( t, 'click', () => show( n ) ) );
		on( $( '[data-hub-next]', feature ), 'click', () => show( cur + 1 ) );
		on( $( '[data-hub-prev]', feature ), 'click', () => show( cur - 1 ) );
		on( pauseBtn, 'click', () => {
			userPaused = ! userPaused;
			pauseBtn.setAttribute( 'aria-pressed', userPaused ? 'true' : 'false' );
			pauseBtn.setAttribute( 'aria-label', pauseBtn.dataset[ userPaused ? 'labelPlay' : 'labelPause' ] );
			schedule();
		} );
		on( feature, 'mouseenter', () => {
			hover = true;
			schedule();
		} );
		on( feature, 'mouseleave', () => {
			hover = false;
			schedule();
		} );
		on( feature, 'focusin', () => {
			hover = true;
			schedule();
		} );
		on( feature, 'focusout', () => {
			hover = false;
			schedule();
		} );
		on( document, 'visibilitychange', schedule );
		on( feature, 'keydown', ( e ) => {
			if ( e.key === 'ArrowRight' ) {
				show( cur + 1 );
			} else if ( e.key === 'ArrowLeft' ) {
				show( cur - 1 );
			}
		} );

		// Swipe on touch screens.
		let sx = null;
		on( stage, 'touchstart', ( e ) => ( sx = e.touches[ 0 ].clientX ), { passive: true } );
		on(
			stage,
			'touchend',
			( e ) => {
				if ( sx === null ) {
					return;
				}
				const dx = e.changedTouches[ 0 ].clientX - sx;
				if ( Math.abs( dx ) > 40 ) {
					show( cur + ( dx < 0 ? 1 : -1 ) );
				}
				sx = null;
			},
			{ passive: true }
		);
		schedule();
	}

	/* ------------------------------------------------------------------
	 * Listing state
	 * ---------------------------------------------------------------- */
	const grid = $( '[data-hub-grid]' );
	const status = $( '[data-hub-status]' );
	const empty = $( '[data-hub-empty]' );
	const pager = $( '[data-hub-pager]' );
	const listTitle = $( '[data-hub-list-title]' );
	const originalGrid = grid.innerHTML;
	const originalPager = pager.innerHTML;
	// A category page starts scoped to its own category.
	const startCat = root.dataset.cat || '';
	let state = { cat: startCat, q: '', order: 'desc', saved: false };
	let page = 1;
	let seq = 0;

	const fill = ( tpl, n ) => ( tpl || '' ).replace( '%d', n );
	const summary = ( found ) => {
		status.textContent = state.saved ? fill( status.dataset.saved, found ) : found === 1 ? status.dataset.one : fill( status.dataset.many, found );
	};

	const io =
		'IntersectionObserver' in window && ! reduce
			? new IntersectionObserver(
				( entries ) => {
					entries.forEach( ( e ) => {
						if ( e.isIntersecting ) {
							e.target.classList.add( 'is-in' );
							io.unobserve( e.target );
						}
					} );
				},
				{ rootMargin: '0px 0px -30px 0px' }
			)
			: null;
	const reveal = ( el ) => ( io ? io.observe( el ) : el.classList.add( 'is-in' ) );

	/* ---------- saved articles ---------- */
	let savedIds = load( KEY_SAVED, [] );
	savedIds = ( Array.isArray( savedIds ) ? savedIds : [] ).map( Number ).filter( ( n, i, a ) => n > 0 && a.indexOf( n ) === i );
	const isSaved = ( id ) => savedIds.includes( id );
	const paintSaved = ( scope ) => {
		$$( '[data-hub-card]', scope || grid ).forEach( ( c ) => {
			const is = isSaved( parseInt( c.dataset.id, 10 ) );
			c.dataset.saved = is ? 'true' : 'false';
			const b = $( '[data-hub-save]', c );
			if ( b ) {
				b.setAttribute( 'aria-pressed', is ? 'true' : 'false' );
			}
		} );
		$( '[data-hub-saved-count]' ).textContent = savedIds.length;
	};
	const prep = ( scope ) => {
		$$( '[data-hub-card]:not(.is-in)', scope ).forEach( reveal );
		paintSaved( scope );
	};
	prep( grid );

	const confirmRemove = ( title ) => ( L.confirmUnsave ? L.confirmUnsave( title ) : Promise.resolve( window.confirm( root.dataset.confirm ) ) );
	const unsave = ( card, id ) => {
		savedIds = savedIds.filter( ( x ) => x !== id );
		save( KEY_SAVED, savedIds );
		say( L.i18n && L.i18n.unsaved ? L.i18n.unsaved : '' );
		paintSaved();
		if ( state.saved ) {
			card.remove();
			summary( savedIds.length );
			empty.hidden = savedIds.length > 0;
		}
	};

	on( grid, 'click', ( e ) => {
		const saveBtn = e.target.closest( '[data-hub-save]' );
		const shareBtn = e.target.closest( '[data-hub-share]' );
		const card = e.target.closest( '[data-hub-card]' );
		if ( ! card ) {
			return;
		}
		if ( saveBtn ) {
			const id = parseInt( card.dataset.id, 10 );
			if ( isSaved( id ) ) {
				// Removing asks first; saving is instant.
				confirmRemove( card.dataset.title ).then( ( ok ) => ok && unsave( card, id ) );
			} else {
				savedIds.push( id );
				save( KEY_SAVED, savedIds );
				say( L.i18n && L.i18n.saved ? L.i18n.saved : '' );
				paintSaved();
			}
		} else if ( shareBtn ) {
			const url = card.dataset.url;
			if ( navigator.share ) {
				navigator.share( { title: card.dataset.title, url } ).catch( () => {} );
			} else if ( navigator.clipboard && navigator.clipboard.writeText ) {
				navigator.clipboard.writeText( url ).then( () => say( shareBtn.dataset.copied || url ), () => say( url ) );
			} else {
				say( url );
			}
		}
	} );

	/* ---------- fetching ---------- */
	const query = ( offset ) => {
		const p = { per, offset, cat: state.cat, q: state.q, order: state.order };
		if ( state.saved ) {
			p.ids = savedIds.join( ',' );
		}
		return fetch( endpoint( 'blog', p ), { credentials: 'same-origin' } ).then( ( r ) => r.json() );
	};
	const busy = ( is ) => {
		grid.setAttribute( 'aria-busy', is ? 'true' : 'false' );
		if ( is ) {
			status.textContent = status.dataset.loading;
		}
	};
	const append = ( html ) => {
		const tmp = document.createElement( 'div' );
		tmp.innerHTML = html;
		Array.from( tmp.children ).forEach( ( c ) => grid.appendChild( c ) );
		prep( grid );
	};

	// Numbered pagination for AJAX results (the page-numbers styles come from the <nav>).
	const pagerHTML = ( cur, total ) => {
		if ( total <= 1 ) {
			return '';
		}
		const out = [];
		let last = 0;
		const link = ( n, label, cls ) => `<a class="page-numbers${ cls ? ' ' + cls : '' }" href="#page-${ n }" data-p="${ n }">${ label }</a>`;
		if ( cur > 1 ) {
			out.push( link( cur - 1, `<span aria-hidden="true">←</span><span class="sr-only">${ pager.dataset.prev }</span>`, 'prev' ) );
		}
		for ( let i = 1; i <= total; i++ ) {
			if ( i === 1 || i === total || Math.abs( i - cur ) <= 1 ) {
				if ( last && i - last > 1 ) {
					out.push( '<span class="page-numbers dots">&hellip;</span>' );
				}
				out.push( i === cur ? `<span aria-current="page" class="page-numbers current">${ i }</span>` : link( i, i ) );
				last = i;
			}
		}
		if ( cur < total ) {
			out.push( link( cur + 1, `<span class="sr-only">${ pager.dataset.next }</span><span aria-hidden="true">→</span>`, 'next' ) );
		}
		return out.join( '' );
	};
	const isDefault = () => state.cat === startCat && ! state.q && ! state.saved && state.order === 'desc';

	const refresh = ( keepPage ) => {
		if ( ! keepPage ) {
			page = 1;
		}
		const mine = ++seq;
		// While filtering, the newest-articles playlist steps out of the way.
		if ( feature ) {
			feature.hidden = !! ( state.cat !== startCat || state.q || state.saved );
		}
		if ( isDefault() ) {
			grid.innerHTML = originalGrid;
			$$( '[data-hub-card]', grid ).forEach( ( c ) => c.classList.add( 'is-in' ) );
			paintSaved();
			pager.innerHTML = originalPager;
			empty.hidden = true;
			status.textContent = '';
			return;
		}
		if ( state.saved && ! savedIds.length ) {
			grid.innerHTML = '';
			empty.hidden = false;
			pager.innerHTML = '';
			summary( 0 );
			return;
		}
		busy( true );
		query( ( page - 1 ) * per )
			.then( ( res ) => {
				if ( mine !== seq ) {
					return;
				}
				grid.innerHTML = '';
				append( res.html );
				empty.hidden = res.found > 0;
				pager.innerHTML = pagerHTML( page, Math.ceil( res.found / per ) );
				busy( false );
				summary( res.found );
				if ( keepPage ) {
					listTitle.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'start' } );
				}
			} )
			.catch( () => {
				busy( false );
				status.textContent = '';
			} );
	};

	on( pager, 'click', ( e ) => {
		const a = e.target.closest( 'a[data-p]' );
		if ( ! a ) {
			return; // Server-rendered links navigate normally.
		}
		e.preventDefault();
		page = parseInt( a.dataset.p, 10 ) || 1;
		refresh( true );
	} );

	/* ------------------------------------------------------------------
	 * Categories: one row + a "More" popover for the rest
	 * ---------------------------------------------------------------- */
	const chipBox = $( '[data-hub-chips]' );
	const moreChip = $( '[data-hub-more]' );
	const panel = $( '[data-hub-morepanel]' );
	const allChips = $$( 'a[data-cat]', chipBox );
	chipBox.classList.remove( 'flex-wrap' );
	chipBox.classList.add( 'flex-nowrap', 'overflow-hidden' );

	const closePanel = () => {
		panel.hidden = true;
		moreChip.setAttribute( 'aria-expanded', 'false' );
	};
	const syncMore = () => moreChip.classList.toggle( 'chip--active', !! $( '.chip--active', panel ) );
	const layoutChips = () => {
		closePanel();
		allChips.forEach( ( c ) => chipBox.insertBefore( c, moreChip ) );
		moreChip.hidden = true;
		const avail = chipBox.clientWidth;
		const gap = 8;
		const total = allChips.reduce( ( n, c ) => n + c.offsetWidth + gap, 0 );
		if ( total - gap <= avail ) {
			return;
		}
		moreChip.hidden = false;
		const reserve = moreChip.offsetWidth + gap;
		let used = 0;
		let cut = allChips.length;
		for ( let i = 0; i < allChips.length; i++ ) {
			used += allChips[ i ].offsetWidth + gap;
			if ( used + reserve > avail ) {
				cut = i;
				break;
			}
		}
		cut = Math.max( cut, 1 );
		const hidden = allChips.slice( cut );
		// Keep the active category in the visible row, not tucked inside "More".
		const act = hidden.find( ( c ) => c.classList.contains( 'chip--active' ) );
		if ( act ) {
			const swap = allChips[ cut - 1 ];
			chipBox.insertBefore( act, swap );
			hidden.splice( hidden.indexOf( act ), 1, swap );
		}
		hidden.forEach( ( c ) => panel.appendChild( c ) );
		syncMore();
	};
	on( moreChip, 'click', ( e ) => {
		e.stopPropagation();
		const open = panel.hidden;
		panel.hidden = ! open;
		moreChip.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	} );
	on( document, 'click', ( e ) => {
		if ( ! panel.hidden && ! panel.contains( e.target ) ) {
			closePanel();
		}
	} );
	let rz;
	on( window, 'resize', () => {
		clearTimeout( rz );
		rz = setTimeout( layoutChips, 120 );
	} );
	layoutChips();
	if ( document.fonts && document.fonts.ready ) {
		document.fonts.ready.then( layoutChips );
	}

	const setActiveChip = ( chip ) => {
		allChips.forEach( ( c ) => {
			const is = c === chip;
			c.classList.toggle( 'chip--active', is );
			if ( is ) {
				c.setAttribute( 'aria-current', 'page' );
			} else {
				c.removeAttribute( 'aria-current' );
			}
		} );
		syncMore();
	};
	allChips.forEach( ( chip ) =>
		on( chip, 'click', ( e ) => {
			if ( e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1 ) {
				return;
			}
			e.preventDefault();
			setActiveChip( chip );
			closePanel();
			state.cat = chip.dataset.cat || '';
			refresh();
		} )
	);

	/* ------------------------------------------------------------------
	 * Sort, view, saved filter, reset
	 * ---------------------------------------------------------------- */
	on( $( '[data-hub-sort]' ), 'change', ( e ) => {
		state.order = e.target.value;
		refresh();
	} );

	const viewBtns = $$( '[data-hub-view]' );
	const setView = ( v ) => {
		grid.dataset.view = v;
		viewBtns.forEach( ( b ) => b.setAttribute( 'aria-pressed', b.dataset.hubView === v ? 'true' : 'false' ) );
		save( KEY_VIEW, v );
	};
	viewBtns.forEach( ( b ) => on( b, 'click', () => setView( b.dataset.hubView ) ) );
	// Start with the visitor's own choice, else the site's (Posts → Blog settings, rendered as data-view).
	setView( load( KEY_VIEW, grid.dataset.view || 'grid' ) === 'list' ? 'list' : 'grid' );

	const savedBtn = $( '[data-hub-saved]' );
	on( savedBtn, 'click', () => {
		state.saved = ! state.saved;
		savedBtn.setAttribute( 'aria-pressed', state.saved ? 'true' : 'false' );
		refresh();
		if ( state.saved ) {
			listTitle.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'start' } );
		}
	} );

	const input = $( '[data-hub-q]' );
	on( $( '[data-hub-reset]' ), 'click', ( e ) => {
		e.preventDefault();
		state = { cat: startCat, q: '', order: 'desc', saved: false };
		$( '[data-hub-sort]' ).value = 'desc';
		input.value = '';
		savedBtn.setAttribute( 'aria-pressed', 'false' );
		setActiveChip( allChips.find( ( c ) => ( c.dataset.cat || '' ) === startCat ) || allChips[ 0 ] );
		refresh();
	} );

	/* ------------------------------------------------------------------
	 * Search: instant suggestions + in-page filtering
	 * ---------------------------------------------------------------- */
	const form = $( '[data-hub-search-form]' );
	const list = $( '[data-hub-suggest]' );
	let sugTimer;
	let sugSeq = 0;
	let sel = -1;
	const closeSuggest = () => {
		list.hidden = true;
		input.setAttribute( 'aria-expanded', 'false' );
		input.removeAttribute( 'aria-activedescendant' );
		sel = -1;
	};
	const renderSuggest = ( items ) => {
		list.innerHTML = '';
		if ( ! items.length ) {
			const li = document.createElement( 'li' );
			li.className = 'px-3.5 py-3 text-ink/70';
			li.textContent = list.dataset.none;
			list.appendChild( li );
		}
		items.forEach( ( it, i ) => {
			const li = document.createElement( 'li' );
			li.setAttribute( 'role', 'presentation' );
			const a = document.createElement( 'a' );
			a.href = it.url;
			a.id = 'hub-sg-' + i;
			a.setAttribute( 'role', 'option' );
			a.className = 'block rounded-btn px-3.5 py-2.5 font-semibold leading-snug text-ink hover:bg-primary/10 aria-selected:bg-primary/10';
			a.textContent = it.title;
			if ( it.cat ) {
				const s = document.createElement( 'small' );
				s.className = 'mt-0.5 block text-xs font-bold uppercase tracking-[.08em] text-primary';
				s.textContent = it.cat;
				a.appendChild( s );
			}
			li.appendChild( a );
			list.appendChild( li );
		} );
		list.hidden = false;
		input.setAttribute( 'aria-expanded', 'true' );
		sel = -1;
	};
	on( input, 'input', () => {
		clearTimeout( sugTimer );
		const q = input.value.trim();
		if ( q.length < 2 ) {
			closeSuggest();
			return;
		}
		sugTimer = setTimeout( () => {
			const mine = ++sugSeq;
			fetch( endpoint( 'blog/suggest', { q } ) )
				.then( ( r ) => r.json() )
				.then( ( items ) => mine === sugSeq && renderSuggest( items ) )
				.catch( closeSuggest );
		}, 200 );
	} );
	on( input, 'keydown', ( e ) => {
		const opts = $$( 'a', list );
		if ( e.key === 'Escape' ) {
			closeSuggest();
			return;
		}
		if ( ! opts.length || list.hidden ) {
			return;
		}
		if ( e.key === 'ArrowDown' || e.key === 'ArrowUp' ) {
			e.preventDefault();
			sel = ( sel + ( e.key === 'ArrowDown' ? 1 : -1 ) + opts.length ) % opts.length;
			opts.forEach( ( o, i ) => o.setAttribute( 'aria-selected', i === sel ? 'true' : 'false' ) );
			input.setAttribute( 'aria-activedescendant', opts[ sel ].id );
		} else if ( e.key === 'Enter' && sel > -1 ) {
			e.preventDefault();
			window.location.href = opts[ sel ].href;
		}
	} );
	on( document, 'click', ( e ) => {
		if ( ! form.contains( e.target ) ) {
			closeSuggest();
		}
	} );
	on( form, 'submit', ( e ) => {
		e.preventDefault();
		closeSuggest();
		state.q = input.value.trim();
		refresh();
		if ( state.q ) {
			listTitle.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'start' } );
		}
	} );

	/* ------------------------------------------------------------------
	 * Back to top
	 * ---------------------------------------------------------------- */
	const topBtn = $( '[data-hub-top]' );
	on(
		window,
		'scroll',
		() => {
			topBtn.hidden = window.scrollY < 900;
		},
		{ passive: true }
	);

	function on( el, ev, fn, opts ) {
		if ( el ) {
			el.addEventListener( ev, fn, opts );
		}
	}
}() );
