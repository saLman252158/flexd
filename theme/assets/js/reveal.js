/**
 * Scroll reveal.
 *
 * Section-level blocks fade and rise a few pixels as they enter the viewport.
 * Deliberately conservative — this is an editorial layout, not a landing page:
 * 12px, one transition, once per element.
 *
 * The hidden state (.js-reveal) is only ever applied to blocks that sit BELOW
 * the fold at the moment this runs, so nothing already on screen flashes. If
 * the script never runs, or the visitor asked for reduced motion, no class is
 * added and every block is simply visible.
 */
( function () {
	'use strict';

	if (
		! ( 'IntersectionObserver' in window ) ||
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches
	) {
		return;
	}

	var SELECTOR = [
		'.collide',
		'.home-collection',
		'.formats',
		'.notewall',
		'.ritual',
		'.dispatch',
		'.newsletter',
		'.about-block',
		'.stats',
		'.wont',
		'.spec',
		'.reviews',
		'.crossell'
	].join( ',' );

	/*
	 * Home "03 Format": the numerals fill with ink once the row is on screen.
	 * Only the class is set here; the level and the rise are CSS (.fill).
	 */
	var fills = document.querySelector( '.fills' );

	if ( fills && 'IntersectionObserver' in window ) {
		var fillWatch = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting || entry.boundingClientRect.top < 0 ) {
						entry.target.querySelectorAll( '.fill' ).forEach( function ( fill, i ) {
							fill.style.setProperty( '--delay', ( i * 180 ) + 'ms' );
							fill.classList.add( 'is-filled' );
						} );
						fillWatch.unobserve( entry.target );
					}
				} );
			},
			{ rootMargin: '0px 0px -20% 0px' }
		);

		fillWatch.observe( fills );
	}

	var blocks = document.querySelectorAll( SELECTOR );

	if ( ! blocks.length ) {
		return;
	}

	var observer = new IntersectionObserver(
		function ( entries ) {
			entries.forEach( function ( entry ) {
				// Reveal on entry, and also when a jump-scroll (anchor link, End
				// key) has carried the block above the viewport without it ever
				// "intersecting".
				if ( entry.isIntersecting || entry.boundingClientRect.top < 0 ) {
					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				}
			} );
		},
		{ rootMargin: '0px 0px -8% 0px' }
	);

	var fold = window.innerHeight;

	blocks.forEach( function ( block ) {
		// Only hide-then-reveal what the viewer has not reached yet.
		if ( block.getBoundingClientRect().top > fold ) {
			block.classList.add( 'js-reveal' );
			observer.observe( block );
		}
	} );
}() );
