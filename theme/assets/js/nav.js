/**
 * Mobile menu toggle.
 *
 * The masthead's MENU button (template-parts/masthead.php) opens the folded
 * Shop / Collection / About list on narrow screens. CSS keeps that list visible
 * as a plain stack when this script does not run, so nothing is ever trapped;
 * here we just add the collapse-and-toggle behaviour on top.
 */
( function () {
	'use strict';

	var toggle = document.querySelector( '.nav__toggle' );
	var panel  = document.getElementById( 'nav-menu' );

	if ( ! toggle || ! panel ) {
		return;
	}

	function setOpen( open ) {
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );

		if ( open ) {
			panel.setAttribute( 'data-open', '' );
		} else {
			panel.removeAttribute( 'data-open' );
		}
	}

	toggle.addEventListener( 'click', function () {
		setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
	} );

	// A tap anywhere outside the panel or the button closes it.
	document.addEventListener( 'click', function ( event ) {
		if ( toggle.getAttribute( 'aria-expanded' ) !== 'true' ) {
			return;
		}

		if ( ! panel.contains( event.target ) && ! toggle.contains( event.target ) ) {
			setOpen( false );
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key ) {
			setOpen( false );
		}
	} );

	// Following a link or growing the viewport back to desktop should not leave
	// a stale open state behind.
	panel.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( 'a' ) ) {
			setOpen( false );
		}
	} );

	window.addEventListener( 'resize', function () {
		if ( window.innerWidth > 599 ) {
			setOpen( false );
		}
	} );
}() );
