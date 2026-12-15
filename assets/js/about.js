/**
 * About Us page (page-templates/about.php):
 * - the "On this page" bar sticks under a sticky header and marks the block being read;
 * - numbers in the hero count up when they scroll into view (not for visitors who
 *   ask their device to reduce motion; the final number is always in the page);
 * - the team filter buttons (hidden until this script runs) show one group at a time;
 * - a YouTube post plays in its tile when clicked, using the privacy-friendly
 *   youtube-nocookie.com address (nothing from YouTube loads before that);
 *   without this script the tile is a normal link to the video.
 * - photos tilt gently with the pointer, a few floating cards drift with the scroll, and a thin bar
 *   under "On this page" shows how far down the page the visitor is;
 * - the timeline line fills as it is scrolled and each milestone lights up when reached;
 * - showroom photos open in a keyboard-friendly viewer (Esc closes, arrows move);
 * - the team filter fades people in.
 * All motion is skipped for visitors who ask their device to reduce motion.
 * Vanilla JS, no dependencies.
 */
( function () {
	'use strict';

	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* ----- "On this page" bar ----- */
	( function () {
		var nav = document.querySelector( '[data-about-nav]' );
		if ( ! nav ) {
			return;
		}
		var links = [].slice.call( nav.querySelectorAll( '[data-about-link]' ) );
		var header = document.querySelector( '[data-header]' );

		// Under a sticky header the bar sits just below it; otherwise at the top (and below the admin bar).
		var place = function () {
			var top = 0;
			var bar = document.getElementById( 'wpadminbar' );
			if ( bar && 'fixed' === window.getComputedStyle( bar ).position ) {
				top += bar.offsetHeight;
			}
			// Follow the header's real bottom edge: it can shrink when scrolled or slide away.
			if ( header && header.classList.contains( 'is-sticky' ) ) {
				top = Math.max( top, Math.round( header.getBoundingClientRect().bottom ) );
			}
			nav.style.top = top + 'px';
			document.documentElement.style.setProperty( '--about-nav-h', nav.offsetHeight + 'px' );
			// Everything that sticks above the content: a block jumped to must start just under this.
			document.documentElement.style.setProperty( '--about-stack', ( top + nav.offsetHeight ) + 'px' );
		};
		place();
		window.addEventListener( 'resize', place );
		window.addEventListener( 'scroll', place, { passive: true } );
		if ( header && 'ResizeObserver' in window ) {
			new ResizeObserver( place ).observe( header );
		}

		// Jump to a block so that its top edge sits right under the sticky header and bar. The header can
		// change height while the page scrolls, so after the jump we measure again and correct.
		var jump = function ( target ) {
			var tries = 0;
			var want = function () {
				place();
				return Math.round( target.getBoundingClientRect().top + window.pageYOffset - ( parseFloat( nav.style.top ) || 0 ) - nav.offsetHeight );
			};
			// When the scrolling has finished (the 'scrollend' event, or a timer where a browser lacks it)
			// the header may have changed height, so measure again and nudge into place.
			var check = function () {
				var diff = want() - window.pageYOffset;
				if ( Math.abs( diff ) > 2 && tries < 4 ) {
					tries++;
					window.scrollTo( { top: want(), behavior: 'instant' } );
					window.setTimeout( check, 250 );
				}
			};
			var settle = function () {
				var done = false;
				var once = function () {
					if ( done ) {
						return;
					}
					done = true;
					window.removeEventListener( 'scrollend', once );
					check();
				};
				window.addEventListener( 'scrollend', once );
				window.setTimeout( once, reduce ? 100 : 1800 );
			};
			window.scrollTo( { top: want(), behavior: reduce ? 'instant' : 'smooth' } );
			settle();
		};
		document.addEventListener( 'click', function ( e ) {
			var a = e.target.closest ? e.target.closest( 'a[href*="#about-"]' ) : null;
			if ( ! a || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || 0 !== e.button ) {
				return;
			}
			var url;
			try {
				url = new URL( a.href, window.location.href );
			} catch ( err ) {
				return;
			}
			if ( url.pathname !== window.location.pathname || ! /^#about-/.test( url.hash ) ) {
				return;
			}
			var target = document.getElementById( url.hash.slice( 1 ) );
			if ( ! target ) {
				return;
			}
			e.preventDefault();
			jump( target );
			if ( window.history && history.replaceState ) {
				history.replaceState( null, '', url.hash );
			}
			target.setAttribute( 'tabindex', '-1' );
			target.focus( { preventScroll: true } );
		} );
		// A link to a block typed straight into the address bar (page.com/about-us/#about-team).
		if ( /^#about-/.test( window.location.hash ) ) {
			var first = document.getElementById( window.location.hash.slice( 1 ) );
			if ( first ) {
				window.addEventListener( 'load', function () {
					jump( first );
				} );
			}
		}

		var mark = function ( id ) {
			links.forEach( function ( a ) {
				var on = a.getAttribute( 'data-about-link' ) === id;
				a.classList.toggle( 'chip--active', on );
				a.classList.toggle( 'bg-white', ! on );
				if ( on ) {
					a.setAttribute( 'aria-current', 'location' );
					// Keep the active button in view on a phone where the bar scrolls sideways.
					var list = a.closest( 'ul' );
					if ( list && list.scrollWidth > list.clientWidth ) {
						list.scrollLeft = a.offsetLeft - list.clientWidth / 2 + a.offsetWidth / 2;
					}
				} else {
					a.removeAttribute( 'aria-current' );
				}
			} );
		};

		if ( 'IntersectionObserver' in window ) {
			var seen = {};
			var io = new IntersectionObserver(
				function ( entries ) {
					entries.forEach( function ( en ) {
						seen[ en.target.id ] = en.isIntersecting;
					} );
					var current = '';
					links.forEach( function ( a ) {
						var id = a.getAttribute( 'data-about-link' );
						if ( ! current && seen[ id ] ) {
							current = id;
						}
					} );
					mark( current );
				},
				{ rootMargin: '-35% 0px -55% 0px' }
			);
			links.forEach( function ( a ) {
				var target = document.getElementById( a.getAttribute( 'data-about-link' ) );
				if ( target ) {
					io.observe( target );
				}
			} );
		}
	} )();

	/* ----- Numbers count up ----- */
	( function () {
		var nodes = [].slice.call( document.querySelectorAll( '[data-count]' ) );
		if ( ! nodes.length || reduce || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		var lang = document.documentElement.lang || undefined;
		var show = function ( el, value ) {
			var d = parseInt( el.getAttribute( 'data-count-decimals' ), 10 ) || 0;
			var text;
			try {
				text = value.toLocaleString( lang, { minimumFractionDigits: d, maximumFractionDigits: d } );
			} catch ( e ) {
				text = value.toFixed( d );
			}
			el.textContent = ( el.getAttribute( 'data-count-prefix' ) || '' ) + text + ( el.getAttribute( 'data-count-suffix' ) || '' );
		};
		var run = function ( el ) {
			var end = parseFloat( el.getAttribute( 'data-count' ) );
			if ( isNaN( end ) ) {
				return;
			}
			var start = null;
			var length = 1400;
			var step = function ( now ) {
				if ( null === start ) {
					start = now;
				}
				var t = Math.min( 1, ( now - start ) / length );
				var eased = 1 - Math.pow( 1 - t, 3 );
				show( el, end * eased );
				if ( t < 1 ) {
					window.requestAnimationFrame( step );
				} else {
					show( el, end );
				}
			};
			show( el, 0 );
			window.requestAnimationFrame( step );
		};
		var io = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( en ) {
					if ( en.isIntersecting ) {
						io.unobserve( en.target );
						run( en.target );
					}
				} );
			},
			{ threshold: 0.4 }
		);
		nodes.forEach( function ( el ) {
			io.observe( el );
		} );
	} )();

	/* ----- Team filter ----- */
	( function () {
		var root = document.querySelector( '[data-team]' );
		var bar = root ? root.querySelector( '[data-team-filters]' ) : null;
		if ( ! bar ) {
			return;
		}
		bar.hidden = false;
		var people = [].slice.call( root.querySelectorAll( '[data-team-group]' ) );
		var status = root.querySelector( '[data-team-status]' );
		bar.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '[data-team-filter]' );
			if ( ! btn ) {
				return;
			}
			var group = btn.getAttribute( 'data-team-filter' );
			[].forEach.call( bar.querySelectorAll( '[data-team-filter]' ), function ( b ) {
				var on = b === btn;
				b.classList.toggle( 'chip--active', on );
				b.classList.toggle( 'bg-white', ! on );
				b.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			} );
			var shown = 0;
			people.forEach( function ( li ) {
				var match = '' === group || li.getAttribute( 'data-team-group' ) === group;
				li.hidden = ! match;
				if ( match && ! reduce ) {
					li.style.setProperty( '--d', ( shown * 60 ) + 'ms' );
					li.classList.remove( 'about-pop' );
					void li.offsetWidth;
					li.classList.add( 'about-pop' );
				}
				shown += match ? 1 : 0;
			} );
			if ( status ) {
				status.textContent = shown + ' — ' + btn.textContent;
			}
		} );
	} )();

	/* ----- Pointer tilt on photos ----- */
	( function () {
		if ( reduce || ! window.matchMedia || ! window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) {
			return;
		}
		[].forEach.call( document.querySelectorAll( '[data-about-tilt]' ), function ( box ) {
			var inner = box.querySelector( '.about-tilt__in' );
			if ( ! inner ) {
				return;
			}
			box.addEventListener( 'pointermove', function ( e ) {
				var r = box.getBoundingClientRect();
				var x = ( e.clientX - r.left ) / r.width - 0.5;
				var y = ( e.clientY - r.top ) / r.height - 0.5;
				inner.style.setProperty( '--ry', ( x * 7 ).toFixed( 2 ) + 'deg' );
				inner.style.setProperty( '--rx', ( -y * 7 ).toFixed( 2 ) + 'deg' );
			} );
			box.addEventListener( 'pointerleave', function () {
				inner.style.setProperty( '--ry', '0deg' );
				inner.style.setProperty( '--rx', '0deg' );
			} );
		} );
	} )();

	/* ----- Scroll: floating cards drift, progress bar, timeline fill ----- */
	( function () {
		var drift = reduce ? [] : [].slice.call( document.querySelectorAll( '[data-parallax]' ) );
		var bar = document.querySelector( '[data-about-progress]' );
		var tl = document.querySelector( '[data-timeline]' );
		var items = tl ? [].slice.call( tl.querySelectorAll( '[data-timeline-item]' ) ) : [];
		if ( tl ) {
			tl.classList.add( 'is-ready' );
			items.forEach( function ( li ) {
				li.classList.remove( 'is-reached' );
			} );
		}
		if ( ! drift.length && ! bar && ! tl ) {
			return;
		}
		var queued = false;
		var update = function () {
			queued = false;
			var vh = window.innerHeight;
			drift.forEach( function ( el ) {
				var r = el.getBoundingClientRect();
				if ( r.bottom < -200 || r.top > vh + 200 ) {
					return;
				}
				var d = ( r.top + r.height / 2 - vh / 2 ) * parseFloat( el.getAttribute( 'data-parallax' ) );
				el.style.translate = '0 ' + d.toFixed( 1 ) + 'px';
			} );
			if ( bar ) {
				var h = document.documentElement.scrollHeight - vh;
				bar.style.setProperty( '--about-p', h > 0 ? Math.min( 1, Math.max( 0, window.pageYOffset / h ) ).toFixed( 4 ) : 0 );
			}
			if ( tl ) {
				var box = tl.getBoundingClientRect();
				var mark = vh * 0.6;
				var fill = Math.max( 0, Math.min( box.height - 16, mark - box.top - 8 ) );
				tl.style.setProperty( '--tl-fill', fill.toFixed( 0 ) + 'px' );
				items.forEach( function ( li ) {
					var dot = li.querySelector( '.about-tl__dot' );
					var top = dot ? dot.getBoundingClientRect().top : li.getBoundingClientRect().top;
					li.classList.toggle( 'is-reached', top < mark );
				} );
			}
		};
		var ask = function () {
			if ( ! queued ) {
				queued = true;
				window.requestAnimationFrame( update );
			}
		};
		window.addEventListener( 'scroll', ask, { passive: true } );
		window.addEventListener( 'resize', ask );
		update();
	} )();

	/* ----- Photo viewer for the showroom photos ----- */
	( function () {
		var links = [].slice.call( document.querySelectorAll( '[data-lightbox]' ) );
		if ( ! links.length ) {
			return;
		}
		var T = window.DnsV4About || {};
		var box = document.createElement( 'div' );
		box.className = 'about-lightbox';
		box.hidden = true;
		box.setAttribute( 'role', 'dialog' );
		box.setAttribute( 'aria-modal', 'true' );
		box.setAttribute( 'aria-label', T.photo || 'Photo viewer' );
		var mk = function ( cls, label, svg ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.className = cls;
			b.setAttribute( 'aria-label', label );
			b.innerHTML = svg;
			return b;
		};
		var arrow = '<svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';
		var btn = 'absolute grid h-12 w-12 place-items-center rounded-full bg-white/90 text-ink shadow-lift transition hover:scale-110';
		var close = mk( btn + ' right-4 top-4', T.close || 'Close', '<svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>' );
		var prev = mk( btn + ' left-4 top-1/2 -translate-y-1/2 rotate-180', T.prev || 'Previous', arrow );
		var next = mk( btn + ' right-4 top-1/2 -translate-y-1/2', T.next || 'Next', arrow );
		var img = document.createElement( 'img' );
		img.alt = '';
		var cap = document.createElement( 'p' );
		cap.className = 'm-0 pt-3 text-center text-base font-semibold text-white';
		var stage = document.createElement( 'div' );
		stage.className = 'relative grid min-h-0 place-items-center';
		stage.appendChild( img );
		box.appendChild( stage );
		box.appendChild( cap );
		box.appendChild( close );
		box.appendChild( prev );
		box.appendChild( next );
		document.body.appendChild( box );
		var index = 0;
		var opener = null;
		var show = function ( i ) {
			index = ( i + links.length ) % links.length;
			var a = links[ index ];
			img.src = a.getAttribute( 'href' );
			img.alt = a.getAttribute( 'data-caption' ) || '';
			cap.textContent = a.getAttribute( 'data-caption' ) || '';
			prev.hidden = next.hidden = links.length < 2;
		};
		var open = function ( i, from ) {
			opener = from;
			show( i );
			box.hidden = false;
			document.documentElement.style.overflow = 'hidden';
			close.focus();
		};
		var shut = function () {
			box.hidden = true;
			document.documentElement.style.overflow = '';
			if ( opener ) {
				opener.focus();
			}
		};
		links.forEach( function ( a, i ) {
			a.addEventListener( 'click', function ( e ) {
				if ( e.ctrlKey || e.metaKey || e.shiftKey || 1 === e.button ) {
					return;
				}
				e.preventDefault();
				open( i, a );
			} );
		} );
		close.addEventListener( 'click', shut );
		prev.addEventListener( 'click', function () {
			show( index - 1 );
		} );
		next.addEventListener( 'click', function () {
			show( index + 1 );
		} );
		box.addEventListener( 'click', function ( e ) {
			if ( e.target === box || e.target === stage ) {
				shut();
			}
		} );
		box.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key ) {
				e.preventDefault();
				shut();
			} else if ( 'ArrowLeft' === e.key ) {
				show( index - 1 );
			} else if ( 'ArrowRight' === e.key ) {
				show( index + 1 );
			} else if ( 'Tab' === e.key ) {
				var f = [].filter.call( box.querySelectorAll( 'button' ), function ( b ) {
					return ! b.hidden;
				} );
				var first = f[ 0 ];
				var last = f[ f.length - 1 ];
				if ( e.shiftKey && document.activeElement === first ) {
					e.preventDefault();
					last.focus();
				} else if ( ! e.shiftKey && document.activeElement === last ) {
					e.preventDefault();
					first.focus();
				}
			}
		} );
	} )();

	/* ----- YouTube posts play in their tile ----- */
	document.addEventListener( 'click', function ( e ) {
		var link = e.target.closest ? e.target.closest( '[data-yt]' ) : null;
		if ( ! link || e.ctrlKey || e.metaKey || e.shiftKey || 1 === e.button ) {
			return;
		}
		var id = link.getAttribute( 'data-yt' );
		if ( ! /^[\w-]{6,15}$/.test( id ) ) {
			return;
		}
		e.preventDefault();
		var frame = document.createElement( 'iframe' );
		frame.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent( id ) + '?autoplay=1&rel=0&playsinline=1';
		frame.title = link.getAttribute( 'data-yt-title' ) || '';
		frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
		frame.allowFullscreen = true;
		frame.className = 'absolute inset-0 h-full w-full border-0';
		link.parentNode.replaceChild( frame, link );
		frame.focus();
	} );
}() );
