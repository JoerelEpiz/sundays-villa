/**
 * Tapas Restaurant slider: turns any group with the class "tr-slider" into a fading slideshow.
 * Each direct child cover block with the class "tr-slide" is one slide.
 */
( function () {
	'use strict';
	function init( root ) {
		var slides = Array.prototype.filter.call( root.children, function ( el ) {
			return el.classList.contains( 'tr-slide' );
		} );
		if ( slides.length < 2 ) {
			return;
		}
		var current = 0;
		var timer = null;
		var paused = false; // Paused by the visitor with the pause button.
		var hold = false; // Paused while the pointer or keyboard focus is inside.
		var t = window.tapasRestaurantSlider || {};
		var delay = parseInt( root.getAttribute( 'data-delay' ), 10 ) || 6000;
		var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		var dots = document.createElement( 'div' );
		dots.className = 'tr-dots';

		slides.forEach( function ( slide, i ) {
			var b = document.createElement( 'button' );
			b.type = 'button';
			b.setAttribute( 'aria-label', ( t.slide || 'Slide' ) + ' ' + ( i + 1 ) );
			b.addEventListener( 'click', function () { go( i ); restart(); } );
			dots.appendChild( b );
		} );

		function arrow( cls, label, step ) {
			var a = document.createElement( 'button' );
			a.type = 'button';
			a.className = 'tr-arrow ' + cls;
			a.setAttribute( 'aria-label', label );
			a.textContent = step > 0 ? '›' : '‹';
			a.addEventListener( 'click', function () { go( current + step ); restart(); } );
			root.appendChild( a );
		}

		function go( i ) {
			current = ( i + slides.length ) % slides.length;
			slides.forEach( function ( s, n ) {
				s.classList.toggle( 'is-active', n === current );
				// Hidden slides are inert: their links cannot get keyboard focus.
				if ( n === current ) {
					s.removeAttribute( 'inert' );
				} else {
					s.setAttribute( 'inert', '' );
				}
			} );
			Array.prototype.forEach.call( dots.children, function ( d, n ) {
				d.setAttribute( 'aria-current', n === current ? 'true' : 'false' );
			} );
		}
		function restart() {
			clearInterval( timer );
			if ( ! reduced && ! paused && ! hold && ! document.hidden ) {
				timer = setInterval( function () { go( current + 1 ); }, delay );
			}
		}

		// Visible pause / play control (WCAG 2.2.2 Pause, Stop, Hide).
		var toggle = document.createElement( 'button' );
		toggle.type = 'button';
		toggle.className = 'tr-toggle';
		function paintToggle() {
			var playing = ! paused && ! reduced;
			toggle.setAttribute( 'aria-label', playing ? ( t.pause || 'Pause slideshow' ) : ( t.play || 'Play slideshow' ) );
			toggle.setAttribute( 'aria-pressed', playing ? 'false' : 'true' );
			toggle.classList.toggle( 'is-paused', ! playing );
		}
		toggle.addEventListener( 'click', function () {
			if ( reduced ) {
				reduced = false;
				paused = false;
			} else {
				paused = ! paused;
			}
			paintToggle();
			restart();
		} );
		function setHold( v ) {
			hold = v;
			restart();
		}

		root.appendChild( dots );
		dots.insertBefore( toggle, dots.firstChild );
		arrow( 'prev', t.prev || 'Previous slide', -1 );
		arrow( 'next', t.next || 'Next slide', 1 );
		root.classList.add( 'is-ready' );
		paintToggle();
		go( 0 );
		restart();
		root.addEventListener( 'mouseenter', function () { setHold( true ); } );
		root.addEventListener( 'mouseleave', function () { setHold( root.contains( document.activeElement ) ); } );
		// Keyboard focus inside the slider pauses it.
		root.addEventListener( 'focusin', function () { setHold( true ); } );
		root.addEventListener( 'focusout', function ( e ) {
			if ( ! root.contains( e.relatedTarget ) ) {
				setHold( root.matches( ':hover' ) );
			}
		} );
		document.addEventListener( 'visibilitychange', restart );
	}
	document.addEventListener( 'DOMContentLoaded', function () {
		Array.prototype.forEach.call( document.querySelectorAll( '.tr-slider' ), init );
	} );
} )();
