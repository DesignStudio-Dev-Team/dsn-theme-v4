/**
 * Link colour audit (WCAG 2.1 AA / ADA) — a release check, never loaded by
 * the theme.
 *
 * How to run: open a page of the site in Chrome, press F12, paste this whole
 * file into the Console and press Enter. Run it on the homepage, a blog
 * post, a product, a showroom page and the FAQs, in light and dark mode
 * (add `document.documentElement.classList.add('dark')` first for dark).
 *
 * It lists every visible text link that
 *   1. isn't in the theme's action (link) colour, or
 *   2. is below 4.5:1 contrast against the background behind it, or
 *   3. sits inside running text without an underline (WCAG 1.4.1).
 * Buttons, chips, icon-only links, the logo, menus and card titles are
 * skipped (CLAUDE.md lists them as exceptions). Links placed over a photo or
 * video (the see-through header, heroes, or anything marked
 * data-over-media) can't be measured: they're listed separately to check by
 * eye. Don't put text links on photos without a solid or shaded background
 * behind them.
 */
( () => {
	'use strict';

	const rgb = ( s ) => s.replace( 'rgba(', '' ).replace( 'rgb(', '' ).replace( ')', '' ).split( ',' ).map( Number );
	const luminance = ( c ) => {
		const f = ( v ) => {
			v /= 255;
			return v <= 0.03928 ? v / 12.92 : Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
		};
		return 0.2126 * f( c[ 0 ] ) + 0.7152 * f( c[ 1 ] ) + 0.0722 * f( c[ 2 ] );
	};
	const contrast = ( a, b ) => ( Math.max( luminance( a ), luminance( b ) ) + 0.05 ) / ( Math.min( luminance( a ), luminance( b ) ) + 0.05 );

	// The colour actually behind an element: its own and its ancestors' backgrounds, blended.
	const backgroundOf = ( el ) => {
		const stack = [];
		for ( let e = el; e; e = e.parentElement ) {
			const c = rgb( getComputedStyle( e ).backgroundColor );
			const a = 4 === c.length ? c[ 3 ] : 1;
			if ( a > 0 ) {
				stack.push( [ c[ 0 ], c[ 1 ], c[ 2 ], a ] );
				if ( a >= 0.99 ) {
					break;
				}
			}
		}
		let base = document.documentElement.classList.contains( 'dark' ) ? rgb( getComputedStyle( document.body ).backgroundColor ).slice( 0, 3 ) : [ 255, 255, 255 ];
		for ( let i = stack.length - 1; i >= 0; i-- ) {
			const c = stack[ i ];
			base = [ 0, 1, 2 ].map( ( k ) => c[ k ] * c[ 3 ] + base[ k ] * ( 1 - c[ 3 ] ) );
		}
		return base;
	};

	const skip = '.btn, .icon-btn, .save-btn, .chip, .tab, .page-numbers, .mobile-bar, [data-nav-toggle], .nav-link, .nav-panel a, .skip-link, .lang-menu, .pager, .filter-link, .faq-topic, .dns-v4-logo';
	const inText = 'p:not(.font-display), td, dd, figcaption, blockquote, .prose-dns-v4 li';
	const notAction = [];
	const lowContrast = [];
	const noUnderline = [];
	const overMedia = [];

	document.querySelectorAll( 'a' ).forEach( ( a ) => {
		if ( ! a.offsetParent || a.closest( skip ) || a.closest( 'h1,h2,h3,h4' ) || ! a.textContent.trim() || a.querySelector( 'img' ) ) {
			return;
		}
		const cls = String( a.className );
		if ( a.closest( '.m-nav' ) && ! a.classList.contains( 'm-nav__back' ) && ! cls.includes( 'text-action' ) ) {
			return; // Mobile menu items.
		}
		if ( [ 'rounded', 'block aspect', 'group block' ].some( ( x ) => cls.includes( x ) ) ) {
			return; // Button-like links, whole-card and image links.
		}
		const style = getComputedStyle( a );
		const probe = document.createElement( 'span' );
		probe.className = 'text-action';
		a.parentElement.appendChild( probe );
		const action = getComputedStyle( probe ).color;
		probe.remove();

		const label = a.textContent.trim().split( /\s+/ ).join( ' ' ).slice( 0, 40 );
		const ratio = contrast( rgb( style.color ), backgroundOf( a ) );
		if ( style.color !== action ) {
			notAction.push( { link: label, class: cls.slice( 0, 60 ), colour: style.color, expected: action } );
		}
		if ( a.closest( '.site-header--overlay, .hero, [data-over-media]' ) ) {
			overMedia.push( { link: label } ); // Over a photo or video: the page colour behind it isn't what visitors see.
		} else if ( ratio < 4.5 ) {
			lowContrast.push( { link: label, contrast: ratio.toFixed( 2 ) + ':1' } );
		}
		if ( a.closest( inText ) && ! style.textDecorationLine.includes( 'underline' ) ) {
			noUnderline.push( { link: label, class: cls.slice( 0, 60 ) } );
		}
	} );

	const mode = document.documentElement.classList.contains( 'dark' ) ? 'dark' : 'light';
	console.log( `%cLink audit — ${ location.pathname } (${ mode } mode)`, 'font-weight:bold' );
	[ [ 'Not in the action colour', notAction ], [ 'Below 4.5:1 contrast', lowContrast ], [ 'In running text without an underline', noUnderline ] ].forEach( ( [ title, rows ] ) => {
		if ( rows.length ) {
			console.warn( `${ title }: ${ rows.length }` );
			console.table( rows );
		} else {
			console.log( `✓ ${ title }: none` );
		}
	} );
	if ( overMedia.length ) {
		console.log( `Over a photo or video (check these by eye): ${ overMedia.map( ( r ) => r.link ).join( ', ' ) }` );
	}
	return notAction.length + lowContrast.length + noUnderline.length ? 'Issues found — see the tables above.' : 'All text links pass.';
} )();
