/**
 * Theme admin — tabs, media pickers (single, multiple, image or video),
 * menu item media type, homepage section ordering, location showroom/town fields,
 * promotion dates and fields, page template boxes that follow the Template
 * dropdown and fields shown only when their option is on, code editor on
 * Custom HTML pages.
 * Vanilla JS; the media picker uses WordPress core's wp.media API.
 */
( function () {
	'use strict';

	// Tabs.
	const tabs = document.querySelectorAll( '.dns-v4-tab' );
	tabs.forEach( ( tab ) => {
		tab.addEventListener( 'click', () => {
			tabs.forEach( ( t ) => t.setAttribute( 'aria-selected', t === tab ? 'true' : 'false' ) );
			document.querySelectorAll( '.dns-v4-panel' ).forEach( ( p ) => {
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

	// Repeaters you can add to and remove from (promotion messages, showrooms,
	// financing product tabs and rate events).
	document.querySelectorAll( '[data-repeater]' ).forEach( ( rep ) => {
		const rows = rep.querySelector( '[data-repeater-rows]' );
		const tpl = rep.querySelector( '[data-repeater-template]' );
		const addBtn = rep.querySelector( '[data-repeater-add]' );
		const limit = rep.querySelector( '[data-repeater-limit]' );
		const max = parseInt( rep.dataset.max, 10 ) || 99;
		let next = parseInt( rep.dataset.next, 10 ) || rows.children.length;

		const sync = () => {
			const full = rows.children.length >= max;
			addBtn.disabled = full;
			if ( limit ) {
				limit.hidden = ! full;
			}
		};

		addBtn.addEventListener( 'click', () => {
			if ( rows.children.length >= max ) {
				return;
			}
			// Each new row gets a fresh index so its field names never collide.
			const html = tpl.innerHTML.split( '__i__' ).join( String( next++ ) );
			rows.insertAdjacentHTML( 'beforeend', html );
			const first = rows.lastElementChild.querySelector( 'input, select, textarea' );
			if ( first ) {
				first.focus();
			}
			sync();
		} );

		rep.addEventListener( 'click', ( e ) => {
			const btn = e.target.closest( '[data-repeater-remove]' );
			if ( ! btn ) {
				return;
			}
			const row = btn.closest( '[data-repeater-row]' );
			if ( rows.children.length > 1 ) {
				row.remove();
			} else {
				// The last row is cleared, not removed, so there is always one to fill in.
				row.querySelectorAll( 'input, textarea' ).forEach( ( el ) => ( el.value = '' ) );
			}
			sync();
		} );
		sync();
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
		// data-media-type="image|video" limits the library; data-media-multiple
		// stores several IDs comma separated (menu item sliders).
		const type = wrap.getAttribute( 'data-media-type' );
		const multiple = wrap.hasAttribute( 'data-media-multiple' );
		const frame = window.wp.media( type ? { multiple, library: { type } } : { multiple } );
		frame.on( 'select', () => {
			const picked = frame.state().get( 'selection' ).toJSON();
			const files = multiple ? picked : picked.slice( 0, 1 );
			input.value = files.map( ( a ) => a.id ).join( ',' );
			preview.innerHTML = '';
			files.forEach( ( a ) => {
				const src = ( a.sizes && ( a.sizes.thumbnail || a.sizes.medium || a.sizes.full ) || {} ).url;
				if ( src ) {
					const img = document.createElement( 'img' );
					img.src = src;
					img.alt = '';
					preview.appendChild( img );
				} else {
					const name = document.createElement( 'span' );
					name.className = 'dns-v4-media__file';
					name.textContent = a.filename || a.title || '';
					preview.appendChild( name );
				}
			} );
		} );
		frame.open();
	} );

	// Menu item media type (Appearance → Menus): show the matching picker.
	document.addEventListener( 'change', ( e ) => {
		const radio = e.target.closest( '[data-menu-media-type]' );
		if ( ! radio ) {
			return;
		}
		const box = radio.closest( '[data-menu-fields]' );
		box.querySelectorAll( '[data-menu-media-row]' ).forEach( ( row ) => {
			row.hidden = row.getAttribute( 'data-menu-media-row' ) !== radio.value;
		} );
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

	// Locations: picking a showroom under Page Attributes makes the location a
	// town, so the town fields show instead of the showroom fields.
	const parent = document.getElementById( 'parent_id' );
	const locGroups = document.querySelectorAll( '[data-loc-fields]' );
	if ( parent && locGroups.length ) {
		const swap = () => {
			const isTown = !! parent.value;
			locGroups.forEach( ( g ) => {
				g.hidden = ( g.dataset.locFields === 'town' ) !== isTown;
			} );
		};
		parent.addEventListener( 'change', swap );
	}

	// Showing or hiding fields changes the page height, and editors resize
	// after that; keep the control the user just changed where it was on
	// screen (now and once the editors have settled) instead of letting the
	// page jump.
	const keepInPlace = ( anchor, change ) => {
		const before = anchor.getBoundingClientRect().top;
		change();
		const settle = () => {
			const drift = anchor.getBoundingClientRect().top - before;
			if ( Math.abs( drift ) > 1 ) {
				window.scrollBy( 0, drift );
			}
		};
		settle();
		[ 50, 200, 500 ].forEach( ( ms ) => setTimeout( settle, ms ) );
	};

	// Page fields follow the Template dropdown: each template has its own box
	// ([data-template-box]); only the chosen one shows, without saving first.
	const tplBoxes = document.querySelectorAll( '[data-template-box]' );
	const tplSelect = document.getElementById( 'page_template' );
	if ( tplBoxes.length && tplSelect ) {
		const showBox = () => {
			const chosen = 'default' === tplSelect.value ? '' : tplSelect.value;
			tplBoxes.forEach( ( b ) => {
				const box = b.closest( '.postbox' );
				if ( box ) {
					box.classList.toggle( 'dns-v4-tpl-off', b.dataset.templateBox !== chosen );
				}
			} );
			window.dispatchEvent( new Event( 'resize' ) ); // Lets editors in a newly shown box size themselves.
			document.querySelectorAll( '[data-code-editor]' ).forEach( ( el ) => el.dnsCodeEditor && el.dnsCodeEditor.codemirror.refresh() );
		};
		tplSelect.addEventListener( 'change', () => keepInPlace( tplSelect, showBox ) );
	}

	// Fields that apply only with another option on ([data-show-if] = {"key":"value"
	// or ["values"]}): e.g. the column fields only when "Show two columns" is ticked.
	const condFields = document.querySelectorAll( '[data-show-if]' );
	if ( condFields.length ) {
		const valueOf = ( key ) => {
			const els = document.querySelectorAll( `[name="dns_v4_meta[${ key }]"]` );
			let val = '';
			els.forEach( ( el ) => {
				if ( 'checkbox' === el.type ) {
					val = el.checked ? el.value : '0';
				} else if ( 'radio' === el.type ) {
					if ( el.checked ) {
						val = el.value;
					}
				} else if ( 'hidden' !== el.type || '' === val ) {
					val = el.value;
				}
			} );
			return val;
		};
		const applyConditions = () => {
			condFields.forEach( ( el ) => {
				let rules = {};
				try {
					rules = JSON.parse( el.dataset.showIf );
				} catch ( e ) {}
				const show = Object.keys( rules ).every( ( key ) => [].concat( rules[ key ] ).indexOf( valueOf( key ) ) !== -1 );
				if ( el.hidden === show ) {
					el.hidden = ! show;
					shown = shown || show;
				}
			} );
			if ( shown ) {
				window.dispatchEvent( new Event( 'resize' ) ); // Lets editors that just appeared size themselves.
			}
		};
		let shown = false;
		document.addEventListener( 'change', ( e ) => {
			const field = e.target;
			if ( ! field.name || 0 !== field.name.indexOf( 'dns_v4_meta[' ) ) {
				return;
			}
			shown = false;
			keepInPlace( field, applyConditions );
			// A new layout: bring its fields into view if they're below the screen.
			if ( 'radio' === field.type ) {
				const key = field.name.slice( 12, -1 );
				const section = Array.prototype.find.call( condFields, ( el ) => ! el.hidden && 'DETAILS' === el.tagName && -1 !== el.dataset.showIf.indexOf( `"${ key }"` ) );
				if ( section ) {
					setTimeout( () => {
						const r = section.getBoundingClientRect();
						if ( r.top > window.innerHeight - 80 ) {
							section.scrollIntoView( { behavior: 'smooth', block: 'start' } );
						}
					}, 550 );
				}
			}
		} );
		applyConditions();
	}

	// Custom HTML (code) pages: WordPress's code editor on the code box
	// (settings come from wp_enqueue_code_editor(); plain textarea without it).
	document.querySelectorAll( '[data-code-editor]' ).forEach( ( el ) => {
		if ( ! window.wp || ! window.wp.codeEditor ) {
			return;
		}
		try {
			el.dnsCodeEditor = window.wp.codeEditor.initialize( el, JSON.parse( el.dataset.codeEditor ) );
		} catch ( e ) {}
	} );

	// Promotions: quick end-date buttons, a plain-language status line under
	// the dates, and fields that only show when they apply (event, bar).
	const promo = document.querySelector( '[data-promo-admin]' );
	if ( promo ) {
		const t = window.DnsV4Promo || {};
		const startEl = promo.querySelector( '[data-promo-start]' );
		const endEl = promo.querySelector( '[data-promo-end]' );
		const status = promo.querySelector( '[data-promo-status]' );
		const pad = ( n ) => String( n ).padStart( 2, '0' );
		const toInput = ( d ) => `${ d.getFullYear() }-${ pad( d.getMonth() + 1 ) }-${ pad( d.getDate() ) }T${ pad( d.getHours() ) }:${ pad( d.getMinutes() ) }`;
		// The inputs hold site-time values; comparing them as browser-local times is
		// close enough for a status line (the server decides the real times).
		const read = ( el ) => ( el && el.value ? new Date( el.value ) : null );
		const plural = ( noop, n ) => ( noop ? ( n === 1 ? noop.singular : noop.plural ) : '%d' ).replace( '%d', n );
		const span = ( ms ) => {
			const days = Math.round( ms / 864e5 );
			return days >= 1 ? plural( t.days, days ) : plural( t.hours, Math.max( 1, Math.round( ms / 36e5 ) ) );
		};
		const update = () => {
			const s = read( startEl );
			const e = read( endEl );
			const now = new Date();
			let msg = '';
			let warn = false;
			if ( ! s && ! e ) {
				msg = t.noDates;
			} else if ( s && e && e <= s ) {
				msg = t.order;
				warn = true;
			} else if ( e && e <= now ) {
				msg = t.ended;
				warn = true;
			} else {
				const parts = [];
				if ( s && e ) {
					parts.push( ( t.runs || '%s' ).replace( '%s', span( e - s ) ) );
				}
				if ( s && s > now ) {
					parts.push( ( t.startsIn || '%s' ).replace( '%s', span( s - now ) ) );
				} else {
					parts.push( t.running );
				}
				if ( e ) {
					parts.push( ( t.endsIn || '%s' ).replace( '%s', span( e - now ) ) );
				}
				msg = parts.join( ' ' );
			}
			if ( status ) {
				status.textContent = msg;
				status.classList.toggle( 'is-warn', warn );
			}
		};
		[ startEl, endEl ].forEach( ( el ) => el && el.addEventListener( 'input', update ) );
		promo.querySelectorAll( '[data-promo-quick]' ).forEach( ( btn ) => {
			btn.addEventListener( 'click', () => {
				const base = read( startEl ) && read( startEl ) > new Date() ? read( startEl ) : new Date();
				const end = new Date( base );
				const q = btn.dataset.promoQuick;
				if ( q === 'weekend' ) {
					end.setDate( end.getDate() + ( ( 7 - end.getDay() ) % 7 ) ); // Sunday.
				} else if ( q === 'month' ) {
					end.setMonth( end.getMonth() + 1, 0 );
				} else {
					end.setDate( end.getDate() + Number( q ) );
				}
				end.setHours( 23, 59, 0, 0 );
				endEl.value = toInput( end );
				update();
			} );
		} );
		update();

		const kind = promo.querySelector( '[data-promo-kind]' );
		const eventBox = promo.querySelector( '[data-promo-event-fields]' );
		if ( kind && eventBox ) {
			// Kinds marked as events (Promotions → Kinds) get the Where field.
			kind.addEventListener( 'change', () => {
				const opt = kind.options[ kind.selectedIndex ];
				eventBox.hidden = ! opt || opt.dataset.event !== '1';
			} );
		}
		// Picking a Gravity Form fills in its shortcode (the promotion's name goes in as "offer").
		const gf = promo.querySelector( '[data-promo-gf]' );
		const formField = promo.querySelector( '[data-promo-form]' );
		if ( gf && formField ) {
			gf.addEventListener( 'change', () => {
				if ( gf.value ) {
					formField.value = `[gravityform id="${ gf.value }" title="false" description="false" ajax="true" field_values="offer={promotion}"]`;
					formField.focus();
				}
			} );
		}
		const barOn = promo.querySelector( '[data-promo-bar-on]' );
		const barBox = promo.querySelector( '[data-promo-bar-fields]' );
		if ( barOn && barBox ) {
			const sync = () => ( barBox.hidden = ! barOn.checked );
			barOn.addEventListener( 'change', sync );
			sync();
		}
	}
}() );
