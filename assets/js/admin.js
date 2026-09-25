/**
 * Lumina admin — tabs, media pickers, homepage section ordering.
 * Vanilla JS; the media picker uses WordPress core's wp.media API.
 */
( function () {
	'use strict';

	// Tabs.
	const tabs = document.querySelectorAll( '.lumina-tab' );
	tabs.forEach( ( tab ) => {
		tab.addEventListener( 'click', () => {
			tabs.forEach( ( t ) => t.setAttribute( 'aria-selected', t === tab ? 'true' : 'false' ) );
			document.querySelectorAll( '.lumina-panel' ).forEach( ( p ) => {
				p.hidden = p.dataset.panel !== tab.dataset.tab;
			} );
			const url = new URL( window.location.href );
			url.searchParams.set( 'tab', tab.dataset.tab );
			window.history.replaceState( null, '', url );
			const ref = document.querySelector( 'input[name="_wp_http_referer"]' );
			if ( ref ) {
				ref.value = url.pathname + url.search;
			}
		} );
	} );

	// Media pickers.
	document.addEventListener( 'click', ( e ) => {
		const pick = e.target.closest( '[data-media-pick]' );
		const clear = e.target.closest( '[data-media-clear]' );
		if ( ! pick && ! clear ) {
			return;
		}
		e.preventDefault();
		const wrap = ( pick || clear ).closest( '[data-media]' );
		const input = wrap.querySelector( '[data-media-input]' );
		const preview = wrap.querySelector( '[data-media-preview]' );
		if ( clear ) {
			input.value = '';
			preview.innerHTML = '';
			return;
		}
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}
		const frame = window.wp.media( { multiple: false } );
		frame.on( 'select', () => {
			const a = frame.state().get( 'selection' ).first().toJSON();
			input.value = a.id;
			const src = ( a.sizes && ( a.sizes.thumbnail || a.sizes.medium || a.sizes.full ) || {} ).url || a.icon;
			preview.innerHTML = '';
			if ( src ) {
				const img = document.createElement( 'img' );
				img.src = src;
				img.alt = '';
				preview.appendChild( img );
			}
		} );
		frame.open();
	} );

	// Homepage section ordering (drag + up/down buttons).
	const list = document.querySelector( '[data-sections]' );
	const field = document.querySelector( '[data-sections-input]' );
	if ( list && field ) {
		const sync = () => {
			field.value = Array.from( list.children ).map( ( li ) => li.dataset.key ).join( ',' );
		};
		let dragging = null;
		list.addEventListener( 'dragstart', ( e ) => {
			dragging = e.target.closest( 'li' );
			dragging.classList.add( 'is-dragging' );
		} );
		list.addEventListener( 'dragend', () => {
			if ( dragging ) {
				dragging.classList.remove( 'is-dragging' );
			}
			dragging = null;
			sync();
		} );
		list.addEventListener( 'dragover', ( e ) => {
			e.preventDefault();
			const over = e.target.closest( 'li' );
			if ( ! over || over === dragging || ! dragging ) {
				return;
			}
			const rect = over.getBoundingClientRect();
			list.insertBefore( dragging, e.clientY > rect.top + rect.height / 2 ? over.nextSibling : over );
		} );
		list.addEventListener( 'click', ( e ) => {
			const btn = e.target.closest( '[data-move]' );
			if ( ! btn ) {
				return;
			}
			const li = btn.closest( 'li' );
			if ( btn.dataset.move === '-1' && li.previousElementSibling ) {
				list.insertBefore( li, li.previousElementSibling );
			} else if ( btn.dataset.move === '1' && li.nextElementSibling ) {
				list.insertBefore( li.nextElementSibling, li );
			}
			sync();
		} );
	}
}() );
