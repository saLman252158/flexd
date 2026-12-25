/**
 * Page loader timeline.
 *
 * The CSS owns every transition; this only steps the state classes on a
 * clock and rolls the counter. Runs once per session — header.php decides
 * whether the loader is active at all (JS on, motion allowed, first page of
 * the session, or `?loader` forcing it) before this file loads.
 *
 * `?loader=logo|line|end` freezes on that state so a screen can be measured
 * against the design instead of chasing a moving target.
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var loader = document.querySelector( '.loader' );

	if ( ! loader || ! root.classList.contains( 'loader-active' ) ) {
		return;
	}

	var num = loader.querySelector( '.loader__num' );
	var word = loader.querySelector( '.loader__word' );
	var words = word.querySelectorAll( 'span' );
	var current = 0;
	var freeze = ( window.location.search.match( /[?&]loader=(logo|line|end)/ ) || [] )[ 1 ];

	// The word box is clipped for the roll, so it can't size itself off the
	// visible word. Pin it to the current word and let CSS transition the
	// width when the exchange happens.
	function fitWord() {
		word.style.width = words[ current ].offsetWidth + 'px';
	}

	function count( duration ) {
		var start = null;

		function step( now ) {
			if ( start === null ) {
				start = now;
			}

			var p = Math.min( 1, ( now - start ) / duration );
			var eased = 1 - Math.pow( 1 - p, 3 );

			num.textContent = Math.round( eased * 100 );

			if ( p < 1 ) {
				requestAnimationFrame( step );
			}
		}

		requestAnimationFrame( step );
	}

	function finish() {
		loader.remove();
		root.classList.remove( 'loader-active' );

		try {
			window.sessionStorage.setItem( 'flexd-loader', '1' );
		} catch ( e ) {
			// Storage blocked: the loader simply plays again next page.
		}
	}

	function play() {
		fitWord();

		if ( freeze ) {
			loader.classList.add( 'is-line' );

			if ( 'logo' === freeze ) {
				loader.classList.remove( 'is-line' );
				loader.classList.add( 'is-logo' );
			}

			if ( 'end' === freeze ) {
				current = 1;
				fitWord();
				loader.classList.add( 'is-swapped' );
				num.textContent = '100';
			}

			return;
		}

		setTimeout( function () { loader.classList.add( 'is-logo' ); }, 80 );
		setTimeout( function () { loader.classList.add( 'is-logo-out' ); }, 1250 );
		setTimeout( function () { loader.classList.add( 'is-line' ); }, 1450 );

		// "0% diluted oils" gets a proper beat to be read before it turns.
		setTimeout( function () {
			current = 1;
			fitWord();
			loader.classList.add( 'is-swapped' );
			count( 1300 );
		}, 2300 );

		setTimeout( function () { loader.classList.add( 'is-leaving' ); }, 4300 );
		setTimeout( finish, 5000 );
	}

	// Hairline type with a fallback font showing would be the wrong first
	// frame, so wait for the webfont — but never more than a moment.
	var started = false;

	function start() {
		if ( ! started ) {
			started = true;
			play();
		}
	}

	if ( document.fonts && document.fonts.load ) {
		// fonts.ready alone can resolve before layout has even requested the
		// face; asking for it by name both triggers the load and waits for it.
		document.fonts.load( '100 1em "Google Sans Flex"' ).then( start, start );
		document.fonts.addEventListener( 'loadingdone', fitWord );
	}

	setTimeout( start, 700 );
}() );
