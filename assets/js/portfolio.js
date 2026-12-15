/**
 * Portfolio pages (inc/portfolio.php): a photo viewer for a story's photos
 * ([data-gallery-item] links: arrows, swipe, Esc) and the Share Your Story
 * form ([data-story-form]): checks the photos, sends the form to the theme's
 * REST endpoint and shows the result in place. Also the photo row at the top of
 * a story ([data-story-carousel]): previous / next buttons and a "1 of 4" count
 * over a scroll-snap row (without JavaScript it is simply a swipeable row), and
 * the review text folded to two lines with a Read more button ([data-readmore]). Without JavaScript the links
 * open the full-size photo and the form posts normally.
 * No dependencies; vanilla JS only.
 */
( function () {
	'use strict';

	var L = ( window.DnsV4 && window.DnsV4.i18n ) || {};

	// Photo row on a story: buttons and a count over the scroll-snap row.
	Array.prototype.forEach.call( document.querySelectorAll( '[data-story-carousel]' ), function ( root ) {
		var track = root.querySelector( '[data-carousel-track]' );
		var nav = root.querySelector( '[data-carousel-nav]' );
		var count = root.querySelector( '[data-carousel-count]' );
		var prev = root.querySelector( '[data-carousel-prev]' );
		var next = root.querySelector( '[data-carousel-next]' );
		if ( ! track || ! nav ) {
			return;
		}
		var slides = track.children;
		var step = function () {
			return slides.length > 1 ? slides[ 1 ].offsetLeft - slides[ 0 ].offsetLeft : track.clientWidth;
		};
		var update = function () {
			nav.hidden = track.scrollWidth <= track.clientWidth + 2;
			var i = Math.min( slides.length, Math.round( track.scrollLeft / ( step() || 1 ) ) + 1 );
			var vis = Math.max( 1, Math.round( track.clientWidth / ( step() || 1 ) ) );
			var to = Math.min( slides.length, i + vis - 1 );
			if ( count ) {
				count.textContent = ( i === to ? i : i + '–' + to ) + ' / ' + slides.length;
			}
			prev.disabled = track.scrollLeft <= 2;
			next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
		};
		var go = function ( dir ) {
			var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			track.scrollBy( { left: dir * step(), behavior: reduce ? 'auto' : 'smooth' } );
		};
		prev.addEventListener( 'click', function () {
			go( -1 );
		} );
		next.addEventListener( 'click', function () {
			go( 1 );
		} );
		track.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
	} );

	// Review text: shown as two lines with a "Read more" button when it is longer (without JavaScript the whole text simply shows).
	Array.prototype.forEach.call( document.querySelectorAll( '[data-readmore]' ), function ( root ) {
		var text = root.querySelector( '[data-readmore-text]' );
		var toggle = root.querySelector( '[data-readmore-toggle]' );
		if ( ! text || ! toggle ) {
			return;
		}
		var more = toggle.querySelector( '[data-readmore-more]' );
		var less = toggle.querySelector( '[data-readmore-less]' );
		var icon = toggle.querySelector( 'svg' );
		var fold = function () {
			var line = parseFloat( window.getComputedStyle( text ).lineHeight ) || 28;
			text.style.maxHeight = ( line * 2 ) + 'px';
			text.style.overflow = 'hidden';
			toggle.hidden = text.scrollHeight <= line * 2 + 2;
			if ( toggle.hidden ) {
				text.style.maxHeight = '';
				text.style.overflow = '';
			}
		};
		toggle.addEventListener( 'click', function () {
			var open = 'true' === toggle.getAttribute( 'aria-expanded' );
			toggle.setAttribute( 'aria-expanded', open ? 'false' : 'true' );
			more.hidden = ! open;
			less.hidden = open;
			if ( icon ) {
				icon.style.transform = open ? '' : 'rotate(180deg)';
			}
			if ( open ) {
				fold();
			} else {
				text.style.maxHeight = '';
				text.style.overflow = '';
			}
		} );
		fold();
		window.addEventListener( 'resize', function () {
			if ( 'false' === toggle.getAttribute( 'aria-expanded' ) ) {
				fold();
			}
		} );
	} );

	// Photo viewer.
	var links = Array.prototype.slice.call( document.querySelectorAll( '[data-gallery-item]' ) );
	if ( links.length ) {
		var box = document.createElement( 'div' );
		box.className = 'fixed inset-0 z-[90] grid place-items-center bg-ink/95 p-4';
		box.hidden = true;
		box.setAttribute( 'role', 'dialog' );
		box.setAttribute( 'aria-modal', 'true' );
		box.setAttribute( 'aria-label', L.photoViewer || '' );
		var btn = 'absolute grid h-12 w-12 place-items-center rounded-full bg-white/15 text-2xl text-white transition hover:bg-white/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white';
		box.innerHTML = '<img class="max-h-[86vh] max-w-full rounded-card shadow-2xl" alt="">' +
			'<button type="button" class="' + btn + ' right-4 top-4" data-lb="close" aria-label="' + ( L.close || '' ) + '">×</button>' +
			( links.length > 1 ? '<button type="button" class="' + btn + ' left-4 top-1/2 -translate-y-1/2" data-lb="prev" aria-label="' + ( L.prevPhoto || '' ) + '">‹</button>' +
			'<button type="button" class="' + btn + ' right-4 top-1/2 -translate-y-1/2" data-lb="next" aria-label="' + ( L.nextPhoto || '' ) + '">›</button>' : '' );
		document.body.appendChild( box );
		var img = box.querySelector( 'img' );
		var idx = 0;
		var last = null;

		var show = function ( i ) {
			idx = ( i + links.length ) % links.length;
			var inner = links[ idx ].querySelector( 'img' );
			img.src = links[ idx ].href;
			img.alt = inner ? inner.alt : '';
		};
		var close = function () {
			box.hidden = true;
			document.documentElement.classList.remove( 'overflow-hidden' );
			if ( last && last.focus ) {
				last.focus();
			}
		};
		links.forEach( function ( a, i ) {
			a.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				last = a;
				show( i );
				box.hidden = false;
				document.documentElement.classList.add( 'overflow-hidden' );
				box.querySelector( '[data-lb="close"]' ).focus();
			} );
		} );
		box.addEventListener( 'click', function ( e ) {
			var b = e.target.closest( '[data-lb]' );
			if ( e.target === box || ( b && 'close' === b.getAttribute( 'data-lb' ) ) ) {
				close();
			} else if ( b ) {
				show( idx + ( 'next' === b.getAttribute( 'data-lb' ) ? 1 : -1 ) );
			}
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( box.hidden ) {
				return;
			}
			if ( 'Escape' === e.key ) {
				close();
			} else if ( 'ArrowLeft' === e.key || 'ArrowRight' === e.key ) {
				show( idx + ( 'ArrowRight' === e.key ? 1 : -1 ) );
			}
		} );
		var x0 = null;
		box.addEventListener( 'touchstart', function ( e ) {
			x0 = e.touches[ 0 ].clientX;
		}, { passive: true } );
		box.addEventListener( 'touchend', function ( e ) {
			if ( null !== x0 && Math.abs( e.changedTouches[ 0 ].clientX - x0 ) > 50 ) {
				show( idx + ( e.changedTouches[ 0 ].clientX < x0 ? 1 : -1 ) );
			}
			x0 = null;
		}, { passive: true } );
	}

	// Share Your Story form.
	var form = document.querySelector( '[data-story-form]' );
	if ( ! form || ! window.fetch || ! window.FormData ) {
		return;
	}
	var t = {};
	try {
		t = JSON.parse( form.getAttribute( 'data-i18n' ) ) || {};
	} catch ( err ) {}
	var status = form.querySelector( '[data-story-status]' );
	var photos = form.querySelector( '[data-story-photos]' );
	var note = form.querySelector( '[data-story-photo-note]' );
	var noteText = note ? note.textContent : '';

	// Photos: up to 6, 10 MB each — checked before the (slow) upload.
	var photoError = function () {
		var files = photos && photos.files ? Array.prototype.slice.call( photos.files ) : [];
		if ( files.length > 6 ) {
			return t.tooMany;
		}
		for ( var i = 0; i < files.length; i++ ) {
			if ( files[ i ].size > 10 * 1024 * 1024 ) {
				return t.tooBig;
			}
		}
		return '';
	};
	if ( photos ) {
		photos.addEventListener( 'change', function () {
			var problem = photoError();
			photos.setCustomValidity( problem );
			if ( note ) {
				note.textContent = problem || ( photos.files.length ? String( t.selected ).replace( '%d', photos.files.length ) : noteText );
			}
		} );
	}

	// Their own photo (the round avatar): one image up to 5 MB.
	var avatar = form.querySelector( '#story-avatar' );
	var avatarError = function () {
		return avatar && avatar.files && avatar.files[ 0 ] && avatar.files[ 0 ].size > 5 * 1024 * 1024 ? t.avatarBig : '';
	};
	if ( avatar ) {
		avatar.addEventListener( 'change', function () {
			avatar.setCustomValidity( avatarError() );
		} );
	}

	form.addEventListener( 'submit', function ( e ) {
		e.preventDefault();
		if ( photos ) {
			photos.setCustomValidity( photoError() );
		}
		if ( avatar ) {
			avatar.setCustomValidity( avatarError() );
		}
		if ( ! form.reportValidity() ) {
			return;
		}
		var submit = form.querySelector( '[type="submit"]' );
		submit.disabled = true;
		status.textContent = t.sending;
		var data = new FormData( form );
		data.delete( 'action' );
		fetch( form.getAttribute( 'data-rest' ), { method: 'POST', body: data } )
			.then( function ( res ) {
				return res.json().then( function ( body ) {
					return { ok: res.ok, body: body };
				} );
			} )
			.then( function ( r ) {
				if ( ! r.ok ) {
					throw new Error( r.body && r.body.message ? r.body.message : t.error );
				}
				var done = document.createElement( 'p' );
				done.className = 'mt-6 rounded-btn bg-primary/10 p-5 text-ink';
				done.setAttribute( 'role', 'status' );
				done.setAttribute( 'tabindex', '-1' );
				done.textContent = r.body.message || t.sent;
				form.replaceWith( done );
				done.focus();
				if ( window.dataLayer ) {
					window.dataLayer.push( { event: 'dns_v4_story_sent' } );
				}
			} )
			.catch( function ( err ) {
				submit.disabled = false;
				status.textContent = err && err.message ? err.message : t.error;
			} );
	} );
}() );
