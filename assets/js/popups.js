/**
 * Popups (inc/popups.php, template-parts/popup/popups.php).
 *
 * - Keeps only the popups that are due for this visitor: inside their start/end time
 *   (judged by the server's clock, so a cached page still hides one on time), the right
 *   device, and not seen too recently ("how often").
 * - Opens one box when the first of their triggers fires (seconds, scroll, leaving) and
 *   plays the rest as a slider: arrows, dots, optional autoplay that pauses on hover and
 *   focus and stops for good once the visitor uses a control.
 * - Centered popups are a dialog (focus moves in, Tab stays inside, Escape closes, focus
 *   goes back); corner popups don't take focus or lock the page.
 * - A sent form ends that popup for the visitor; closing it counts as seen.
 */
( function () {
	'use strict';

	var root = document.querySelector( '[data-popups]' );
	if ( ! root ) {
		return;
	}

	var L = window.DnsV4 || {};
	var t = ( L.i18n || {} );
	var preview = root.hasAttribute( 'data-preview' );
	var modal = root.getAttribute( 'data-modal' ) === '1';
	var panel = root.querySelector( '.popups__panel' );
	var track = root.querySelector( '[data-popups-track]' );
	var nav = root.querySelector( '[data-popups-nav]' );
	var dots = root.querySelector( '[data-popups-dots]' );
	var pauseBtn = root.querySelector( '[data-popups-pause]' );
	var count = root.querySelector( '[data-popups-count]' );
	var autoplay = ( parseInt( root.getAttribute( 'data-autoplay' ), 10 ) || 0 ) * 1000;
	var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var phone = window.matchMedia ? window.matchMedia( '(max-width: 767.98px)' ) : { matches: false };
	var fine = window.matchMedia ? window.matchMedia( '(hover: hover) and (pointer: fine)' ) : { matches: true };
	var offset = ( parseInt( root.getAttribute( 'data-now' ), 10 ) || 0 ) * 1000 - Date.now();
	var KEY = 'dns_v4_popups';
	var slides = [].slice.call( root.querySelectorAll( '[data-popup]' ) );
	var current = 0;
	var timer = 0;
	var stopped = false;
	var paused = false;
	var opened = false;
	var lastFocus = null;

	/* ---- helpers ---- */
	var now = function () {
		return Date.now() + offset;
	};
	var fmt = function ( s ) {
		var args = [].slice.call( arguments, 1 );
		var i = 0;
		return String( s ).replace( /%(\d+\$)?d/g, function ( m, pos ) {
			return pos ? args[ parseInt( pos, 10 ) - 1 ] : args[ i++ ];
		} );
	};
	var track_ = function ( name, data ) {
		window.dataLayer = window.dataLayer || [];
		var o = { event: name };
		for ( var k in data ) {
			if ( Object.prototype.hasOwnProperty.call( data, k ) ) {
				o[ k ] = data[ k ];
			}
		}
		window.dataLayer.push( o );
	};
	var read = function () {
		try {
			return JSON.parse( window.localStorage.getItem( KEY ) || '{}' ) || {};
		} catch ( e ) {
			return {};
		}
	};
	var write = function ( data ) {
		try {
			window.localStorage.setItem( KEY, JSON.stringify( data ) );
		} catch ( e ) {}
	};
	var seenSession = function ( id ) {
		try {
			return !! window.sessionStorage.getItem( KEY + '_' + id );
		} catch ( e ) {
			return false;
		}
	};
	var mark = function ( slide, forever ) {
		if ( preview ) {
			return;
		}
		var id = slide.getAttribute( 'data-id' );
		var freq = slide.getAttribute( 'data-freq' );
		if ( forever || freq === 'once' ) {
			var all = read();
			all[ id ] = -1;
			write( all );
		} else if ( freq === 'days' ) {
			var data = read();
			data[ id ] = Date.now();
			write( data );
		} else if ( freq === 'session' ) {
			try {
				window.sessionStorage.setItem( KEY + '_' + id, '1' );
			} catch ( e ) {}
		}
	};
	var due = function ( slide ) {
		if ( preview ) {
			return true;
		}
		var start = parseInt( slide.getAttribute( 'data-start' ), 10 ) * 1000;
		var end = parseInt( slide.getAttribute( 'data-end' ), 10 ) * 1000;
		var n = now();
		if ( ( start && n < start ) || ( end && n >= end ) ) {
			return false;
		}
		var device = slide.getAttribute( 'data-device' );
		if ( ( device === 'mobile' && ! phone.matches ) || ( device === 'desktop' && phone.matches ) ) {
			return false;
		}
		var id = slide.getAttribute( 'data-id' );
		var freq = slide.getAttribute( 'data-freq' );
		var seen = read()[ id ];
		if ( seen === -1 ) {
			return false; // Sent its form, or "only once".
		}
		if ( freq === 'session' ) {
			return ! seenSession( id );
		}
		if ( freq === 'days' && seen ) {
			return Date.now() - seen > ( parseInt( slide.getAttribute( 'data-days' ), 10 ) || 7 ) * 864e5;
		}
		return true;
	};

	// Only what is due stays; the rest is removed so the slider counts the real slides.
	slides = slides.filter( function ( s ) {
		if ( due( s ) ) {
			return true;
		}
		s.parentNode.removeChild( s );
		return false;
	} );
	if ( ! slides.length ) {
		return;
	}

	/* ---- slider ---- */
	var show = function ( n, user ) {
		current = ( n + slides.length ) % slides.length;
		slides.forEach( function ( s, i ) {
			s.classList.toggle( 'is-current', i === current );
			s.setAttribute( 'aria-hidden', i === current ? 'false' : 'true' );
			if ( i === current ) {
				s.removeAttribute( 'inert' );
			} else {
				s.setAttribute( 'inert', '' );
			}
		} );
		[].forEach.call( dots.children, function ( d, i ) {
			if ( i === current ) {
				d.setAttribute( 'aria-current', 'true' );
			} else {
				d.removeAttribute( 'aria-current' );
			}
		} );
		// "Slide 2 of 3", spoken only when the visitor moves it (an autoplay change would talk over them).
		count.setAttribute( 'aria-live', user ? 'polite' : 'off' );
		count.textContent = fmt( t.popupSlide || 'Slide %1$d of %2$d', current + 1, slides.length );
	};
	var tick = function () {
		clearInterval( timer );
		if ( autoplay && slides.length > 1 && ! reduced && ! stopped && ! paused ) {
			timer = setInterval( function () {
				show( current + 1, false );
			}, autoplay );
		}
	};
	var userMoved = function () {
		stopped = true; // Once the visitor uses a control, it never moves by itself again.
		clearInterval( timer );
		setPause( true );
	};
	var setPause = function ( on ) {
		if ( ! pauseBtn ) {
			return;
		}
		pauseBtn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
		pauseBtn.setAttribute( 'aria-label', on ? ( t.popupPlay || 'Play the slides' ) : ( t.popupPause || 'Pause the slides' ) );
		pauseBtn.querySelector( '[data-popups-ic-pause]' ).hidden = on;
		pauseBtn.querySelector( '[data-popups-ic-play]' ).hidden = ! on;
	};

	/* ---- open / close ---- */
	var focusables = function () {
		return [].slice.call( panel.querySelectorAll( 'a[href], button, input:not([type=hidden]), select, textarea, [tabindex]:not([tabindex="-1"])' ) ).filter( function ( el ) {
			return ! el.disabled && ! el.closest( '[inert]' ) && ! el.closest( '[hidden]' ) && el.offsetParent !== null;
		} );
	};
	var busy = function () {
		return !! document.querySelector( '.drawer:not([hidden]), .modal:not([hidden]), .search-overlay:not([hidden]), .lightbox:not([hidden])' );
	};
	var open = function () {
		if ( opened ) {
			return;
		}
		opened = true;
		if ( slides.length > 1 ) {
			dots.innerHTML = '';
			slides.forEach( function ( s, i ) {
				var b = document.createElement( 'button' );
				b.type = 'button';
				b.className = 'popups__dot';
				b.setAttribute( 'aria-label', fmt( t.popupGo || 'Go to slide %d', i + 1 ) );
				b.innerHTML = '<span></span>';
				b.addEventListener( 'click', function () {
					userMoved();
					show( i, true );
				} );
				dots.appendChild( b );
			} );
			nav.hidden = false;
			if ( autoplay && ! reduced && pauseBtn ) {
				pauseBtn.hidden = false;
				setPause( false );
			}
		}
		lastFocus = document.activeElement;
		root.hidden = false;
		if ( modal ) {
			document.documentElement.classList.add( 'overflow-hidden' );
			panel.focus( { preventScroll: true } );
		}
		show( 0, false );
		slides.forEach( function ( s ) {
			mark( s, false );
		} );
		track_( 'dns_v4_popup_shown', { popups: slides.map( function ( s ) {
			return s.getAttribute( 'data-id' );
		} ).join( ',' ) } );
		tick();
		// Dates can pass while the box is open.
		setInterval( expire, 15000 );
	};
	var close = function () {
		if ( root.hidden ) {
			return;
		}
		root.hidden = true;
		clearInterval( timer );
		if ( modal ) {
			document.documentElement.classList.remove( 'overflow-hidden' );
			if ( lastFocus && lastFocus.focus && document.contains( lastFocus ) ) {
				lastFocus.focus( { preventScroll: true } );
			}
		}
		track_( 'dns_v4_popup_closed', {} );
	};
	var expire = function () {
		slides.slice().forEach( function ( s ) {
			var end = parseInt( s.getAttribute( 'data-end' ), 10 ) * 1000;
			if ( end && now() >= end && ! preview ) {
				var i = slides.indexOf( s );
				slides.splice( i, 1 );
				s.parentNode.removeChild( s );
				if ( ! slides.length ) {
					close();
				} else if ( slides.length === 1 ) {
					nav.hidden = true;
					clearInterval( timer );
				}
				if ( slides.length ) {
					show( Math.min( current, slides.length - 1 ), false );
				}
			}
		} );
	};

	/* ---- events ---- */
	root.addEventListener( 'click', function ( e ) {
		if ( e.target.closest( '[data-popups-close]' ) ) {
			close();
			return;
		}
		if ( e.target.closest( '[data-popups-prev]' ) ) {
			userMoved();
			show( current - 1, true );
			return;
		}
		if ( e.target.closest( '[data-popups-next]' ) ) {
			userMoved();
			show( current + 1, true );
			return;
		}
		if ( e.target.closest( '[data-popups-pause]' ) ) {
			paused = ! paused;
			stopped = paused;
			setPause( paused );
			tick();
			return;
		}
		var cta = e.target.closest( '[data-popup-cta]' );
		if ( cta ) {
			track_( 'dns_v4_popup_click', { popup: cta.closest( '[data-popup]' ).getAttribute( 'data-id' ) } );
		}
		// A button that opens the quote form: the popup gets out of its way.
		if ( e.target.closest( '[data-quote]' ) ) {
			close();
		}
	} );
	// The theme's own form says when a lead was sent: this popup is done for this visitor.
	root.addEventListener( 'dns-v4:lead', function ( e ) {
		var slide = e.target.closest ? e.target.closest( '[data-popup]' ) : null;
		if ( slide ) {
			mark( slide, true );
			track_( 'dns_v4_popup_lead', { popup: slide.getAttribute( 'data-id' ) } );
		}
	} );
	root.addEventListener( 'mouseenter', function () {
		clearInterval( timer );
	} );
	root.addEventListener( 'mouseleave', tick );
	root.addEventListener( 'focusin', function () {
		clearInterval( timer );
	} );
	root.addEventListener( 'focusout', function () {
		setTimeout( function () {
			if ( ! root.contains( document.activeElement ) ) {
				tick();
			}
		}, 0 );
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( root.hidden ) {
			return;
		}
		var inside = root.contains( document.activeElement );
		if ( e.key === 'Escape' && ( modal || inside ) ) {
			close();
			return;
		}
		if ( e.key === 'Tab' && modal ) {
			var f = focusables();
			if ( ! f.length ) {
				e.preventDefault();
				panel.focus();
				return;
			}
			var first = f[ 0 ];
			var last = f[ f.length - 1 ];
			if ( ! root.contains( document.activeElement ) ) {
				e.preventDefault();
				first.focus();
			} else if ( e.shiftKey && ( document.activeElement === first || document.activeElement === panel ) ) {
				e.preventDefault();
				last.focus();
			} else if ( ! e.shiftKey && document.activeElement === last ) {
				e.preventDefault();
				first.focus();
			}
		}
	} );

	/* ---- triggers: the first one to fire opens the box ---- */
	var fire = function () {
		// Not over a drawer, the quote form or another dialog: try again shortly.
		if ( busy() ) {
			setTimeout( fire, 3000 );
			return;
		}
		cleanup();
		open();
	};
	var cleanups = [];
	var cleanup = function () {
		cleanups.forEach( function ( fn ) {
			fn();
		} );
		cleanups = [];
	};
	if ( preview ) {
		setTimeout( open, 400 );
		return;
	}
	var armed = Date.now() + 3000;
	var scrollWanted = 0;
	slides.forEach( function ( s ) {
		var type = s.getAttribute( 'data-trigger' );
		var value = parseInt( s.getAttribute( 'data-value' ), 10 ) || 0;
		if ( type === 'exit' && ! fine.matches ) {
			type = 'delay'; // No cursor to leave with: phones and tablets wait 15 seconds.
			value = 15;
		}
		if ( type === 'delay' ) {
			var id = setTimeout( fire, value * 1000 );
			cleanups.push( function () {
				clearTimeout( id );
			} );
		} else if ( type === 'scroll' ) {
			scrollWanted = scrollWanted ? Math.min( scrollWanted, value ) : value;
		} else if ( type === 'exit' ) {
			var onLeave = function ( e ) {
				if ( e.clientY <= 0 && Date.now() > armed ) {
					fire();
				}
			};
			document.addEventListener( 'mouseout', onLeave );
			cleanups.push( function () {
				document.removeEventListener( 'mouseout', onLeave );
			} );
		}
	} );
	if ( scrollWanted ) {
		var onScroll = function () {
			var h = document.documentElement.scrollHeight - window.innerHeight;
			if ( h > 0 && ( window.scrollY / h ) * 100 >= scrollWanted ) {
				fire();
			}
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		cleanups.push( function () {
			window.removeEventListener( 'scroll', onScroll );
		} );
		onScroll();
	}
}() );
