/**
 * FAQ pages: accordion, "read the full answer", live search, expand all,
 * copy link, deep links (#faq-123) and category scroll-spy.
 * No dependencies; vanilla JS only.
 */
( function () {
	'use strict';

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	ready( function () {
		var root = document.querySelector( '[data-faq-root]' );
		if ( ! root ) {
			return;
		}

		var items = Array.prototype.slice.call( root.querySelectorAll( '[data-faq-item]' ) );
		var groups = Array.prototype.slice.call( root.querySelectorAll( '[data-faq-group]' ) );
		var search = root.querySelector( '[data-faq-search]' );
		var clearBtn = root.querySelector( '[data-faq-clear]' );
		var status = root.querySelector( '[data-faq-status]' );
		var empty = root.querySelector( '[data-faq-empty]' );
		var expandAll = root.querySelector( '[data-faq-expand-all]' );

		function setOpen( item, open ) {
			var btn = item.querySelector( '[data-faq-toggle]' );
			var panel = item.querySelector( '.faq-panel' );
			if ( ! btn || ! panel ) {
				return;
			}
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			panel.hidden = ! open;
			item.classList.toggle( 'is-open', open );
		}

		function isOpen( item ) {
			return item.classList.contains( 'is-open' );
		}

		function syncExpandAll() {
			if ( ! expandAll ) {
				return;
			}
			var visible = items.filter( function ( i ) { return ! i.hidden; } );
			var allOpen = visible.length > 0 && visible.every( isOpen );
			expandAll.textContent = allOpen ? expandAll.getAttribute( 'data-collapse' ) : expandAll.getAttribute( 'data-expand' );
			expandAll.setAttribute( 'data-state', allOpen ? 'open' : 'closed' );
		}

		// Accordion + long answer + copy link (event delegation).
		root.addEventListener( 'click', function ( e ) {
			var toggle = e.target.closest( '[data-faq-toggle]' );
			if ( toggle ) {
				var item = toggle.closest( '[data-faq-item]' );
				var open = ! isOpen( item );
				setOpen( item, open );
				if ( open && window.history && history.replaceState ) {
					history.replaceState( null, '', '#' + item.id );
				}
				syncExpandAll();
				return;
			}

			var more = e.target.closest( '[data-faq-more]' );
			if ( more ) {
				var long = more.closest( '[data-faq-item]' ).querySelector( '.faq-long' );
				var show = long.hidden;
				long.hidden = ! show;
				more.setAttribute( 'aria-expanded', show ? 'true' : 'false' );
				more.textContent = show ? more.getAttribute( 'data-less' ) : more.getAttribute( 'data-more' );
				return;
			}

			var copy = e.target.closest( '[data-faq-copy]' );
			if ( copy ) {
				var url = copy.getAttribute( 'data-url' );
				var label = copy.textContent;
				var done = function () {
					copy.textContent = copy.getAttribute( 'data-copied' );
					setTimeout( function () { copy.textContent = label; }, 1800 );
				};
				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					navigator.clipboard.writeText( url ).then( done );
				} else {
					var tmp = document.createElement( 'input' );
					tmp.value = url;
					document.body.appendChild( tmp );
					tmp.select();
					try { document.execCommand( 'copy' ); done(); } catch ( err ) { /* ignore */ }
					document.body.removeChild( tmp );
				}
			}
		} );

		if ( expandAll ) {
			expandAll.addEventListener( 'click', function () {
				var open = expandAll.getAttribute( 'data-state' ) !== 'open';
				items.forEach( function ( i ) {
					if ( ! i.hidden ) {
						setOpen( i, open );
					}
				} );
				syncExpandAll();
			} );
		}

		// Live search.
		function plural( n ) {
			if ( ! status ) {
				return '';
			}
			return n === 1 ? status.getAttribute( 'data-one' ) : status.getAttribute( 'data-many' ).replace( '%d', n );
		}

		function clearMarks( item ) {
			item.querySelectorAll( 'h3 mark' ).forEach( function ( m ) {
				m.replaceWith( document.createTextNode( m.textContent ) );
			} );
			var span = item.querySelector( 'h3 span' );
			if ( span ) {
				span.normalize();
			}
		}

		function markTitle( item, terms ) {
			var span = item.querySelector( 'h3 span' );
			if ( ! span || ! terms.length ) {
				return;
			}
			var text = span.textContent;
			var re = new RegExp( '(' + terms.map( function ( t ) {
				return t.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
			} ).join( '|' ) + ')', 'ig' );
			if ( ! re.test( text ) ) {
				return;
			}
			span.textContent = '';
			text.split( re ).forEach( function ( part, idx ) {
				if ( idx % 2 ) {
					var m = document.createElement( 'mark' );
					m.textContent = part;
					span.appendChild( m );
				} else if ( part ) {
					span.appendChild( document.createTextNode( part ) );
				}
			} );
		}

		function runSearch() {
			var q = search ? search.value.trim().toLowerCase() : '';
			var terms = q ? q.split( /\s+/ ).filter( Boolean ) : [];
			var shown = 0;

			items.forEach( function ( item ) {
				clearMarks( item );
				var hay = item.getAttribute( 'data-search' ) || '';
				var match = terms.every( function ( t ) { return hay.indexOf( t ) !== -1; } );
				item.hidden = ! match;
				if ( match ) {
					shown++;
					markTitle( item, terms );
				}
			} );

			groups.forEach( function ( g ) {
				g.hidden = ! g.querySelector( '[data-faq-item]:not([hidden])' );
			} );

			if ( empty ) {
				empty.classList.toggle( 'hidden', shown > 0 );
			}
			if ( clearBtn ) {
				clearBtn.classList.toggle( 'hidden', ! q );
			}
			if ( status ) {
				status.textContent = q ? plural( shown ) + ' — ' + '"' + search.value.trim() + '"' : plural( shown );
			}
			syncExpandAll();
		}

		if ( search ) {
			search.addEventListener( 'input', runSearch );
			search.form && search.form.addEventListener( 'submit', function ( e ) { e.preventDefault(); } );
			var preset = new URLSearchParams( window.location.search ).get( 'q' );
			if ( preset ) {
				search.value = preset;
				runSearch();
			}
		}
		if ( clearBtn ) {
			clearBtn.addEventListener( 'click', function () {
				search.value = '';
				runSearch();
				search.focus();
			} );
		}

		// Deep link: #faq-123 opens that FAQ and scrolls to it.
		function openFromHash() {
			var id = window.location.hash.slice( 1 );
			if ( ! id || id.indexOf( 'faq-' ) !== 0 ) {
				return;
			}
			var item = document.getElementById( id );
			if ( item && item.hasAttribute( 'data-faq-item' ) ) {
				item.hidden = false;
				setOpen( item, true );
				syncExpandAll();
				item.scrollIntoView( { block: 'center' } );
			}
		}
		openFromHash();
		window.addEventListener( 'hashchange', openFromHash );

		// Scroll-spy for the category list (all-categories page only).
		var navLinks = Array.prototype.slice.call( root.querySelectorAll( '[data-faq-nav]' ) );
		if ( navLinks.length && groups.length && 'IntersectionObserver' in window && ! document.querySelector( '[aria-current="page"][data-faq-nav]' ) ) {
			var spy = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( en ) {
					if ( en.isIntersecting ) {
						var slug = en.target.id.replace( 'cat-', '' );
						navLinks.forEach( function ( a ) {
							a.classList.toggle( 'chip--active', a.getAttribute( 'data-faq-nav' ) === slug );
						} );
					}
				} );
			}, { rootMargin: '-25% 0px -65% 0px' } );
			groups.forEach( function ( g ) { spy.observe( g ); } );
		}

		syncExpandAll();
	} );
}() );
