/**
 * Shop filters: AJAX search, category tick boxes, the two-handle price range, the 2 / 3 / 4
 * column buttons and AJAX page numbers.
 *
 *  - Store Landing page ([data-shop]): asks dns-v4/v1/shop for the grid.
 *  - Shop and category pages ([data-shop-mode="page"]): asks the same page again with the
 *    filters in the address and swaps the results in.
 *
 * Both are plain GET forms that work without JavaScript (inc/shop-landing.php); this only makes
 * them instant and keeps the address in step so a filtered view can be shared or reloaded.
 * No dependencies; vanilla JS only.
 */
( function () {
	'use strict';

	var L = window.DnsV4 || {};
	var colsKey = 'dns_v4_shop_cols';

	function money( n ) {
		try {
			return new Intl.NumberFormat( L.locale || 'en-US', { style: 'currency', currency: L.currency || 'USD', maximumFractionDigits: 0 } ).format( n );
		} catch ( e ) {
			return '$' + n;
		}
	}

	// Cards that arrive after the page has loaded are shown at once (the scroll animation only runs on load).
	function show( el ) {
		Array.prototype.forEach.call( el.querySelectorAll( '.reveal' ), function ( r ) {
			r.classList.add( 'is-in' );
		} );
	}

	// Filters are open on a computer and folded away on a phone.
	function foldFilters( filters ) {
		if ( ! filters ) {
			return;
		}
		var wide = window.matchMedia( '(min-width: 1024px)' );
		var sync = function () {
			filters.open = wide.matches || filters.classList.contains( 'shop-filters--bar' );
		};
		sync();
		if ( wide.addEventListener ) {
			wide.addEventListener( 'change', sync );
		}
	}

	// Column buttons (2 / 3 / 4); a shopper's choice is remembered on that device.
	// Returns { apply( grid ) } so a grid that was just swapped in gets the same columns.
	function columns( scope, getGrid ) {
		var buttons = scope.querySelectorAll( 'button[data-cols]' );
		var current = null;
		function set( n, remember ) {
			current = String( n );
			var g = getGrid();
			if ( g ) {
				g.setAttribute( 'data-cols', current );
			}
			Array.prototype.forEach.call( buttons, function ( b ) {
				b.setAttribute( 'aria-pressed', b.getAttribute( 'data-cols' ) === current ? 'true' : 'false' );
			} );
			if ( remember ) {
				try {
					localStorage.setItem( colsKey, current );
				} catch ( e ) {}
			}
		}
		if ( buttons.length ) {
			try {
				var saved = localStorage.getItem( colsKey );
				if ( saved === '2' || saved === '3' || saved === '4' ) {
					set( saved, false );
				}
			} catch ( e ) {}
			Array.prototype.forEach.call( buttons, function ( b ) {
				b.addEventListener( 'click', function () {
					set( b.getAttribute( 'data-cols' ), true );
				} );
			} );
		}
		return {
			apply: function ( grid ) {
				if ( current && grid ) {
					grid.setAttribute( 'data-cols', current );
				}
			},
		};
	}

	// The two-handle price range. Returns { reset(), values() }; onChange runs (debounced) when a handle moves.
	function priceRange( box, onChange ) {
		if ( ! box ) {
			return null;
		}
		var minI = box.querySelector( '[data-price-min]' );
		var maxI = box.querySelector( '[data-price-max]' );
		var lo = box.querySelector( '[data-price-lo]' );
		var hi = box.querySelector( '[data-price-hi]' );
		var ceil = +box.getAttribute( 'data-ceil' );
		var timer = 0;
		function paint() {
			box.style.setProperty( '--lo', ( +minI.value / ceil * 100 ) + '%' );
			box.style.setProperty( '--hi', ( +maxI.value / ceil * 100 ) + '%' );
			lo.textContent = money( +minI.value );
			hi.textContent = money( +maxI.value );
		}
		function move( input ) {
			// The handles can touch but never cross; the one just moved sits on top.
			if ( +minI.value > +maxI.value ) {
				if ( input === minI ) {
					minI.value = maxI.value;
				} else {
					maxI.value = minI.value;
				}
			}
			minI.classList.toggle( 'is-top', input === minI );
			maxI.classList.toggle( 'is-top', input === maxI );
			paint();
			clearTimeout( timer );
			timer = setTimeout( onChange, 350 );
		}
		minI.addEventListener( 'input', function () { move( minI ); } );
		maxI.addEventListener( 'input', function () { move( maxI ); } );
		paint();
		return {
			reset: function () {
				minI.value = 0;
				maxI.value = ceil;
				paint();
			},
			// A handle at its end means "no limit".
			values: function () {
				return { min: +minI.value > 0 ? minI.value : '', max: +maxI.value < ceil ? maxI.value : '', minName: minI.name, maxName: maxI.name };
			},
		};
	}

	// ── Store Landing page: results from the REST endpoint ───────────────────
	function initLanding( root ) {
		var form = root.querySelector( '[data-shop-form]' );
		var grid = root.querySelector( '[data-shop-grid]' );
		var pagerWrap = root.querySelector( '[data-shop-pager-wrap]' );
		var countEl = root.querySelector( '[data-shop-count]' );
		var empty = root.querySelector( '[data-shop-empty]' );
		var qInput = root.querySelector( '[data-shop-q]' );
		var seq = 0;
		var timer = 0;
		var range;

		foldFilters( root.querySelector( '[data-shop-filters]' ) );
		columns( root, function () { return grid; } );

		function params( paged ) {
			var p = [];
			var cats = [];
			Array.prototype.forEach.call( form.querySelectorAll( 'input[name="shop_cat[]"]:checked' ), function ( c ) {
				cats.push( c.value );
			} );
			var out = { q: qInput ? qInput.value.replace( /^\s+|\s+$/g, '' ) : '', cats: cats.join( ',' ), min: '', max: '' };
			if ( range ) {
				var r = range.values();
				out.min = r.min;
				out.max = r.max;
			}
			Object.keys( out ).forEach( function ( k ) {
				if ( out[ k ] !== '' ) {
					p.push( k + '=' + encodeURIComponent( out[ k ] ) );
				}
			} );
			if ( paged > 1 ) {
				p.push( 'paged=' + paged );
			}
			return { api: p.join( '&' ), values: out };
		}

		// The address mirrors the filters (shop_q, shop_cat[], shop_min, shop_max, shop_page).
		function updateAddress( vals, paged ) {
			if ( ! window.history || ! history.replaceState ) {
				return;
			}
			var p = [];
			if ( vals.q ) {
				p.push( 'shop_q=' + encodeURIComponent( vals.q ) );
			}
			if ( vals.cats ) {
				vals.cats.split( ',' ).forEach( function ( c ) {
					p.push( 'shop_cat%5B%5D=' + c );
				} );
			}
			if ( vals.min !== '' ) {
				p.push( 'shop_min=' + vals.min );
			}
			if ( vals.max !== '' ) {
				p.push( 'shop_max=' + vals.max );
			}
			if ( paged > 1 ) {
				p.push( 'shop_page=' + paged );
			}
			history.replaceState( null, '', location.pathname + ( p.length ? '?' + p.join( '&' ) : '' ) + '#all-products' );
		}

		function load( paged, scroll ) {
			var mine = ++seq;
			var pr = params( paged );
			grid.setAttribute( 'aria-busy', 'true' );
			grid.classList.add( 'is-loading' );
			fetch( L.rest + 'shop?page_id=' + encodeURIComponent( root.getAttribute( 'data-shop-page' ) ) + ( pr.api ? '&' + pr.api : '' ) )
				.then( function ( res ) {
					if ( ! res.ok ) {
						throw new Error( 'shop' );
					}
					return res.json();
				} )
				.then( function ( data ) {
					if ( mine !== seq ) {
						return;
					}
					grid.innerHTML = data.html;
					show( grid );
					pagerWrap.innerHTML = data.pager;
					countEl.textContent = data.summary;
					empty.hidden = data.total > 0;
					updateAddress( pr.values, paged );
					if ( scroll && qInput ) {
						qInput.scrollIntoView( { behavior: 'smooth', block: 'center' } );
					}
				} )
				.catch( function () {
					if ( mine === seq ) {
						countEl.textContent = ( L.i18n && L.i18n.error ) || '';
					}
				} )
				.then( function () {
					if ( mine === seq ) {
						grid.setAttribute( 'aria-busy', 'false' );
						grid.classList.remove( 'is-loading' );
					}
				} );
		}

		function later( ms ) {
			clearTimeout( timer );
			timer = setTimeout( function () {
				load( 1, false );
			}, ms );
		}

		range = priceRange( root.querySelector( '[data-shop-price]' ), function () { later( 0 ); } );
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			clearTimeout( timer );
			load( 1, false );
		} );
		if ( qInput ) {
			qInput.addEventListener( 'input', function () {
				later( 280 );
			} );
		}
		form.addEventListener( 'change', function ( e ) {
			if ( e.target.name === 'shop_cat[]' ) {
				later( 0 );
			}
		} );
		root.addEventListener( 'click', function ( e ) {
			var a = e.target.closest ? e.target.closest( '[data-shop-pager] a.page-numbers' ) : null;
			if ( ! a ) {
				return;
			}
			e.preventDefault();
			var m = /[?&]shop_page=(\d+)/.exec( a.getAttribute( 'href' ) || '' );
			load( m ? +m[ 1 ] : 1, true );
		} );
		var reset = root.querySelector( '[data-shop-reset]' );
		if ( reset ) {
			reset.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				Array.prototype.forEach.call( form.querySelectorAll( 'input[name="shop_cat[]"]' ), function ( c ) {
					c.checked = false;
				} );
				if ( qInput ) {
					qInput.value = '';
				}
				if ( range ) {
					range.reset();
				}
				load( 1, false );
			} );
		}
	}

	// ── Shop and category pages: the same page, asked again with the filters ─────
	function initPage( form ) {
		var qInput = form.querySelector( '[data-shop-q]' );
		var countEl = form.querySelector( '[data-shop-count]' );
		var resultsEl = form.querySelector( '[data-shop-results]' );
		var reset = form.querySelector( '[data-shop-reset]' );
		var seq = 0;
		var timer = 0;
		var range;
		var cols;

		foldFilters( form.querySelector( '[data-shop-filters]' ) );
		cols = columns( form, function () { return resultsEl.querySelector( '[data-shop-grid]' ); } );

		function url() {
			var p = [];
			var r = range ? range.values() : null;
			Array.prototype.forEach.call( form.elements, function ( el ) {
				if ( ! el.name || el.type === 'submit' || el.type === 'button' || ( ( el.type === 'checkbox' || el.type === 'radio' ) && ! el.checked ) ) {
					return;
				}
				var v = el.value;
				if ( r && el.name === r.minName ) {
					v = r.min;
				} else if ( r && el.name === r.maxName ) {
					v = r.max;
				}
				if ( v !== '' && v !== null ) {
					p.push( encodeURIComponent( el.name ) + '=' + encodeURIComponent( v ) );
				}
			} );
			return form.getAttribute( 'action' ).split( '?' )[ 0 ] + ( p.length ? '?' + p.join( '&' ) : '' );
		}

		function swap( href ) {
			var mine = ++seq;
			resultsEl.setAttribute( 'aria-busy', 'true' );
			resultsEl.classList.add( 'is-loading' );
			fetch( href, { headers: { Accept: 'text/html' } } )
				.then( function ( res ) {
					if ( ! res.ok ) {
						throw new Error( 'shop' );
					}
					return res.text();
				} )
				.then( function ( html ) {
					if ( mine !== seq ) {
						return;
					}
					var doc = new DOMParser().parseFromString( html, 'text/html' );
					var fresh = doc.querySelector( '[data-shop-results]' );
					if ( ! fresh ) {
						throw new Error( 'shop' );
					}
					resultsEl.innerHTML = fresh.innerHTML;
					show( resultsEl );
					cols.apply( resultsEl.querySelector( '[data-shop-grid]' ) );
					var c = doc.querySelector( '[data-shop-count]' );
					if ( c && countEl ) {
						countEl.textContent = c.textContent;
					}
					if ( window.history && history.replaceState ) {
						history.replaceState( null, '', href );
					}
				} )
				.catch( function () {
					if ( mine === seq ) {
						location.href = href; // Anything unexpected: just open the page.
					}
				} )
				.then( function () {
					if ( mine === seq ) {
						resultsEl.setAttribute( 'aria-busy', 'false' );
						resultsEl.classList.remove( 'is-loading' );
					}
				} );
		}

		function later( ms ) {
			clearTimeout( timer );
			timer = setTimeout( function () {
				swap( url() );
			}, ms );
		}

		range = priceRange( form.querySelector( '[data-shop-price]' ), function () { later( 0 ); } );
		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			clearTimeout( timer );
			swap( url() );
		} );
		if ( qInput ) {
			qInput.addEventListener( 'input', function () {
				later( 300 );
			} );
		}
		form.addEventListener( 'change', function ( e ) {
			if ( e.target.name === 'shop_cat[]' || e.target.name === 'orderby' ) {
				later( 0 );
			}
		} );
		form.addEventListener( 'click', function ( e ) {
			var a = e.target.closest ? e.target.closest( '[data-shop-pager] a.page-numbers' ) : null;
			if ( a && resultsEl.contains( a ) ) {
				e.preventDefault();
				swap( a.href );
				form.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			}
		} );
		if ( reset ) {
			reset.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				Array.prototype.forEach.call( form.querySelectorAll( 'input[name="shop_cat[]"]' ), function ( c ) {
					c.checked = false;
				} );
				if ( qInput ) {
					qInput.value = '';
				}
				if ( range ) {
					range.reset();
				}
				var sort = form.querySelector( '[name="orderby"]' );
				if ( sort ) {
					sort.value = '';
				}
				swap( form.getAttribute( 'action' ).split( '?' )[ 0 ] );
			} );
		}
	}

	var landing = document.querySelector( '[data-shop]' );
	if ( landing && L.rest ) {
		initLanding( landing );
	}
	var pageForm = document.querySelector( '[data-shop-form][data-shop-mode="page"]' );
	if ( pageForm && pageForm.querySelector( '[data-shop-results]' ) ) {
		initPage( pageForm );
	}
}() );
