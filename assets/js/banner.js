/**
 * Top banner ripples. A small height-field simulation runs on a canvas behind the title; moving the
 * pointer (or tapping) disturbs it and rings spread out and fade.
 *   - Water look ([data-banner-water]): the canvas IS the water, a blue surface that bends the light,
 *     with a faint drop now and then so it never looks frozen.
 *   - Every other look ([data-banner-ripple]): a see-through layer over the banner's own colours, picture
 *     or gradient; only the rings show (light and shade), and only while the pointer has just moved.
 * Loaded where a banner has ripples (inc/banner.php). It pauses when the banner is off screen or the tab
 * is hidden, and does nothing for visitors who ask for reduced motion. No dependencies.
 */
( function () {
	'use strict';

	var SCALE = 3; // Screen pixels per simulation cell: soft, cheap, smooth when stretched.
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function clamp( v, lo, hi ) {
		return v < lo ? lo : ( v > hi ? hi : v );
	}

	function setup( banner, canvas, water ) {
		var ctx = canvas.getContext( '2d' );
		if ( ! ctx ) {
			return;
		}
		var w = 0;
		var h = 0;
		var cur;
		var prev;
		var base;
		var img;
		var running = false;
		var visible = true;
		var nextAmbient = 0;

		// The still water: a deep blue gradient with a few soft patches of light.
		function paintBase() {
			var off = document.createElement( 'canvas' );
			off.width = w;
			off.height = h;
			var c = off.getContext( '2d' );
			var g = c.createLinearGradient( 0, 0, 0, h );
			g.addColorStop( 0, '#0b5a8c' );
			g.addColorStop( 0.55, '#084570' );
			g.addColorStop( 1, '#062f50' );
			c.fillStyle = g;
			c.fillRect( 0, 0, w, h );
			[ [ 0.18, 0.35, 0.4, 'rgba(125,205,255,.20)' ], [ 0.72, 0.2, 0.36, 'rgba(150,220,255,.15)' ], [ 0.52, 0.85, 0.44, 'rgba(95,185,245,.18)' ] ].forEach( function ( p ) {
				var r = p[ 2 ] * w;
				var rg = c.createRadialGradient( p[ 0 ] * w, p[ 1 ] * h, 0, p[ 0 ] * w, p[ 1 ] * h, r );
				rg.addColorStop( 0, p[ 3 ] );
				rg.addColorStop( 1, 'rgba(0,0,0,0)' );
				c.fillStyle = rg;
				c.fillRect( 0, 0, w, h );
			} );
			base = c.getImageData( 0, 0, w, h ).data;
		}

		function resize() {
			var box = banner.getBoundingClientRect();
			w = Math.max( 8, Math.ceil( box.width / SCALE ) );
			h = Math.max( 8, Math.ceil( box.height / SCALE ) );
			canvas.width = w;
			canvas.height = h;
			cur = new Int16Array( w * h );
			prev = new Int16Array( w * h );
			img = ctx.createImageData( w, h );
			if ( water ) {
				paintBase();
				img.data.set( base );
				ctx.putImageData( img, 0, 0 );
			}
		}

		function drop( x, y, radius, strength ) {
			var r2 = radius * radius;
			for ( var dy = -radius; dy <= radius; dy++ ) {
				for ( var dx = -radius; dx <= radius; dx++ ) {
					var px = x + dx;
					var py = y + dy;
					if ( dx * dx + dy * dy > r2 || px < 1 || py < 1 || px >= w - 1 || py >= h - 1 ) {
						continue;
					}
					var i = py * w + px;
					cur[ i ] = clamp( cur[ i ] + strength, -2500, 2500 );
				}
			}
		}

		function frame( now ) {
			if ( ! running ) {
				return;
			}
			if ( water && now > nextAmbient ) {
				drop( 4 + Math.floor( Math.random() * ( w - 8 ) ), 4 + Math.floor( Math.random() * ( h - 8 ) ), 2, 110 );
				nextAmbient = now + 2600 + Math.random() * 3200;
			}
			var x;
			var y;
			var i;
			// Each cell becomes the average of its neighbours minus how it was a moment ago, then loses a little energy.
			for ( y = 1; y < h - 1; y++ ) {
				for ( x = 1; x < w - 1; x++ ) {
					i = y * w + x;
					var v = ( ( cur[ i - 1 ] + cur[ i + 1 ] + cur[ i - w ] + cur[ i + w ] ) >> 1 ) - prev[ i ];
					prev[ i ] = v - ( v >> 5 );
				}
			}
			var t = prev;
			prev = cur;
			cur = t;
			// Draw: the slope of the surface bends the picture beneath and catches the light.
			var out = img.data;
			var energy = 0;
			for ( y = 1; y < h - 1; y++ ) {
				for ( x = 1; x < w - 1; x++ ) {
					i = y * w + x;
					var dx = cur[ i - 1 ] - cur[ i + 1 ];
					var dy = cur[ i - w ] - cur[ i + w ];
					if ( ! water ) {
						// See-through rings: white where the surface leans toward the light, dark where it leans away.
						var lit = ( dx + dy ) >> 1;
						var oo = i * 4;
						var c = lit > 0 ? 255 : 0;
						out[ oo ] = c;
						out[ oo + 1 ] = c;
						out[ oo + 2 ] = c;
						var a = Math.abs( lit );
						out[ oo + 3 ] = a > 80 ? 80 : a;
						energy += a;
						continue;
					}
					var sx = clamp( x + ( dx >> 4 ), 0, w - 1 );
					var sy = clamp( y + ( dy >> 4 ), 0, h - 1 );
					var s = ( sy * w + sx ) * 4;
					var shade = ( dx + dy ) >> 2;
					var o = i * 4;
					out[ o ] = clamp( base[ s ] + shade, 0, 255 );
					out[ o + 1 ] = clamp( base[ s + 1 ] + shade, 0, 255 );
					out[ o + 2 ] = clamp( base[ s + 2 ] + shade, 0, 255 );
					out[ o + 3 ] = 255;
				}
			}
			ctx.putImageData( img, 0, 0 );
			if ( ! water && energy < 40 ) {
				running = false; // The rings have faded: stop until the pointer moves again.
				ctx.clearRect( 0, 0, w, h );
				return;
			}
			window.requestAnimationFrame( frame );
		}

		function start() {
			if ( running || reduce || ! visible || document.hidden ) {
				return;
			}
			running = true;
			nextAmbient = 0;
			window.requestAnimationFrame( frame );
		}

		function stop() {
			running = false;
		}

		function touch( event, radius, strength ) {
			if ( reduce ) {
				return;
			}
			var box = canvas.getBoundingClientRect();
			drop( Math.round( ( event.clientX - box.left ) / SCALE ), Math.round( ( event.clientY - box.top ) / SCALE ), radius, strength );
			start();
		}

		resize();
		if ( reduce ) {
			return; // Still water.
		}
		banner.addEventListener( 'pointermove', function ( event ) {
			touch( event, 2, 150 );
		} );
		banner.addEventListener( 'pointerdown', function ( event ) {
			touch( event, 4, 700 );
		} );
		document.addEventListener( 'visibilitychange', function () {
			if ( document.hidden ) {
				stop();
			} else {
				start();
			}
		} );
		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver( function ( entries ) {
				visible = entries[ 0 ].isIntersecting;
				if ( visible ) {
					start();
				} else {
					stop();
				}
			} ).observe( banner );
		}
		if ( 'ResizeObserver' in window ) {
			var last = banner.offsetWidth + 'x' + banner.offsetHeight;
			new window.ResizeObserver( function () {
				var now = banner.offsetWidth + 'x' + banner.offsetHeight;
				if ( now !== last ) {
					last = now;
					resize();
				}
			} ).observe( banner );
		}
		if ( water ) {
			start();
		}
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '.page-banner' ), function ( banner ) {
			var water = banner.querySelector( '[data-banner-water]' );
			var canvas = water || banner.querySelector( '[data-banner-ripple]' );
			if ( canvas ) {
				setup( banner, canvas, !! water );
			}
		} );
	}

	if ( document.readyState !== 'loading' ) {
		init();
	} else {
		document.addEventListener( 'DOMContentLoaded', init );
	}
}() );
