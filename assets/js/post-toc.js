/**
 * Single post (single.php) and single FAQ (single-dsn_faq.php): the
 * left-column actions and the Sections navigation.
 *
 * - Save / Copy link / Share buttons.
 * - Sections: highlights the section being read in the sticky list (desktop)
 *   and the pinned bar (phones), jumps to sections, previous/next buttons and
 *   the reading-progress line.
 *
 * Vanilla JS. Styling is Tailwind in single.php; this flips aria-* / the
 * theme's chip--active class and sets two CSS variables (where sticky things
 * stick, and the scroll offset for headings). The toast and the "remove from
 * saved" dialog come from the main theme script (window.DnsV4).
 */
( function () {
	'use strict';

	const side = document.querySelector( '[data-post-side]' );
	if ( ! side ) {
		return;
	}
	const L = window.DnsV4 || {};
	const $ = ( s, c = document ) => c.querySelector( s );
	const $$ = ( s, c = document ) => Array.from( c.querySelectorAll( s ) );
	const reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	const say = ( msg ) => L.toast && msg && L.toast( msg );

	/* ------------------------------------------------------------------
	 * Actions: save, copy link, share
	 * ---------------------------------------------------------------- */
	const KEY = 'dns_v4_blog_saved:' + ( side.dataset.site || window.location.origin );
	const postId = parseInt( side.dataset.postId, 10 );
	const readSaved = () => {
		try {
			const v = JSON.parse( window.localStorage.getItem( KEY ) );
			return Array.isArray( v ) ? v.map( Number ).filter( Boolean ) : [];
		} catch ( e ) {
			return [];
		}
	};
	const writeSaved = ( list ) => {
		try {
			window.localStorage.setItem( KEY, JSON.stringify( list ) );
		} catch ( e ) {}
	};

	const saveBtn = $( '[data-post-save]', side );
	if ( saveBtn ) {
		const paint = () => saveBtn.setAttribute( 'aria-pressed', readSaved().includes( postId ) ? 'true' : 'false' );
		paint();
		saveBtn.addEventListener( 'click', () => {
			const list = readSaved();
			if ( ! list.includes( postId ) ) {
				writeSaved( list.concat( postId ) );
				paint();
				say( L.i18n && L.i18n.saved );
				return;
			}
			// Removing a saved item asks first.
			const ask = L.confirmUnsave ? L.confirmUnsave( saveBtn.dataset.title ) : Promise.resolve( true );
			ask.then( ( ok ) => {
				if ( ok ) {
					writeSaved( readSaved().filter( ( id ) => id !== postId ) );
					paint();
					say( L.i18n && L.i18n.unsaved );
				}
			} );
		} );
	}

	// Copy link (single FAQs).
	const copyBtn = $( '[data-post-copy]', side );
	if ( copyBtn ) {
		copyBtn.addEventListener( 'click', () => {
			const url = copyBtn.dataset.url;
			if ( navigator.clipboard && navigator.clipboard.writeText ) {
				navigator.clipboard.writeText( url ).then( () => say( copyBtn.dataset.copied ), () => say( url ) );
			} else {
				say( url );
			}
		} );
	}

	const shareBtn = $( '[data-post-share]', side );
	if ( shareBtn ) {
		shareBtn.addEventListener( 'click', () => {
			const url = shareBtn.dataset.url;
			if ( navigator.share ) {
				navigator.share( { title: shareBtn.dataset.title, url } ).catch( () => {} );
			} else if ( navigator.clipboard && navigator.clipboard.writeText ) {
				navigator.clipboard.writeText( url ).then( () => say( shareBtn.dataset.copied ), () => say( url ) );
			} else {
				say( url );
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * Sections navigation
	 * ---------------------------------------------------------------- */
	const links = $$( '[data-toc-link]' );
	if ( ! links.length ) {
		return;
	}
	const bar = $( '[data-post-toc]' ); // The pinned bar on phones.
	const body = $( '[data-post-body]' ) || document.body;
	const barList = $( '[data-toc-list]' );
	const deskList = $( '[data-post-sections] ol' );
	const progress = $( '[data-toc-progress]' );
	const prev = $( '[data-toc-prev]' );
	const next = $( '[data-toc-next]' );
	const heads = [];
	links.forEach( ( a ) => {
		heads[ Number( a.dataset.i ) ] = document.getElementById( decodeURIComponent( a.getAttribute( 'href' ).slice( 1 ) ) );
	} );
	const total = heads.length;
	let current = -1;

	// Where sticky things stick (under the sticky header) and the heading scroll offset.
	const place = () => {
		const hdr = document.querySelector( '.site-header.is-sticky .header-bar' );
		const top = hdr ? hdr.offsetHeight : 0;
		const admin = parseFloat( getComputedStyle( document.documentElement ).getPropertyValue( '--dns-v4-adminbar' ) ) || 0;
		const barH = bar && bar.offsetParent ? bar.offsetHeight : 0;
		document.documentElement.style.setProperty( '--toc-top', top + 'px' );
		document.documentElement.style.setProperty( '--toc-scroll', top + admin + barH + 16 + 'px' );
	};
	const offset = () => parseFloat( getComputedStyle( document.documentElement ).getPropertyValue( '--toc-scroll' ) ) || 120;

	const setCurrent = ( i ) => {
		if ( i === current ) {
			return;
		}
		current = i;
		links.forEach( ( a ) => {
			const on = Number( a.dataset.i ) === i;
			if ( on ) {
				a.setAttribute( 'aria-current', 'location' );
			} else {
				a.removeAttribute( 'aria-current' );
			}
			if ( a.classList.contains( 'chip' ) ) {
				a.classList.toggle( 'chip--active', on );
			}
		} );
		// Keep the active entry visible inside its own scroller without moving the page.
		const active = links.filter( ( a ) => Number( a.dataset.i ) === i );
		active.forEach( ( a ) => {
			if ( barList && barList.contains( a ) ) {
				barList.scrollTo( { left: a.offsetLeft - barList.clientWidth / 2 + a.offsetWidth / 2, behavior: reduce ? 'auto' : 'smooth' } );
			} else if ( deskList && deskList.contains( a ) ) {
				const li = a.parentElement;
				const top = li.offsetTop - deskList.clientHeight / 2 + li.offsetHeight / 2;
				deskList.scrollTo( { top, behavior: reduce ? 'auto' : 'smooth' } );
			}
		} );
		if ( prev ) {
			prev.disabled = i < 0;
		}
		if ( next ) {
			next.disabled = i >= total - 1;
		}
	};

	const update = () => {
		const y = offset();
		let idx = -1;
		heads.forEach( ( h, n ) => {
			if ( h && h.getBoundingClientRect().top <= y + 2 ) {
				idx = n;
			}
		} );
		setCurrent( idx );
		if ( progress ) {
			const r = body.getBoundingClientRect();
			const len = r.height - window.innerHeight * 0.5;
			progress.style.width = ( len > 0 ? Math.min( 1, Math.max( 0, -r.top / len ) ) : 0 ) * 100 + '%';
		}
	};

	// Jump to a heading. Lazy-loaded images above the target can change the page
	// height while the smooth scroll runs, so once it settles, re-align if it is off.
	const go = ( el ) => {
		if ( ! el ) {
			return;
		}
		el.scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'start' } );
		let tries = 0;
		let lastY = -1;
		const settle = () => {
			const y = window.scrollY;
			if ( y !== lastY ) {
				lastY = y;
				window.setTimeout( settle, 140 ); // Still moving.
				return;
			}
			const off = el.getBoundingClientRect().top - ( el === body ? 0 : offset() );
			if ( el !== body && Math.abs( off ) > 6 && tries++ < 3 ) {
				window.scrollTo( { top: y + off, behavior: 'auto' } );
				lastY = -1;
				window.setTimeout( settle, 140 );
			}
		};
		window.setTimeout( settle, 140 );
	};

	links.forEach( ( a ) =>
		a.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			go( heads[ Number( a.dataset.i ) ] );
			if ( window.history && window.history.replaceState ) {
				window.history.replaceState( null, '', a.getAttribute( 'href' ) );
			}
		} )
	);
	if ( prev ) {
		// Before the first section, "previous" goes back to the top of the article.
		prev.addEventListener( 'click', () => ( current > 0 ? go( heads[ current - 1 ] ) : go( body ) ) );
	}
	if ( next ) {
		next.addEventListener( 'click', () => go( heads[ Math.min( total - 1, current + 1 ) ] ) );
	}

	let ticking = false;
	window.addEventListener(
		'scroll',
		() => {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( () => {
					update();
					ticking = false;
				} );
			}
		},
		{ passive: true }
	);
	window.addEventListener( 'resize', () => {
		place();
		update();
	} );
	place();
	update();
}() );
