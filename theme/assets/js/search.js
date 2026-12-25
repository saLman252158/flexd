/**
 * Masthead search panel.
 *
 * SEARCH in the masthead is a plain link to /?s= (the results page has its own
 * field). With this script it opens the panel under the masthead instead, and
 * results appear as you type: the whole catalogue index (inc/search.php,
 * ~10 KB) is fetched once, the first time the panel opens, and matched here —
 * no request per keystroke, which matters on mobile data. Enter still submits
 * the form to the full results page.
 *
 * The matching mirrors flexd_search_match() in inc/search.php: every word must
 * start a word in the name / original / combo oils / notes, category words (men,
 * women, unisex, combo …) filter by category, and names that start with the
 * query rank first. Keep the two in step.
 */
( function () {
	'use strict';

	var toggle = document.querySelector( '.nav__search' );
	var panel  = document.getElementById( 'site-search' );
	var cfg    = window.flexdSearch;

	if ( ! toggle || ! panel || ! cfg || ! window.fetch ) {
		return;
	}

	var input   = panel.querySelector( '.search-panel__input' );
	var status  = panel.querySelector( '.search-panel__status' );
	var list    = panel.querySelector( '.search-panel__results' );
	var popular = panel.querySelector( '.search-panel__popular' );
	var close   = panel.querySelector( '[data-search-close]' );
	var SHOWN   = 6;

	var index   = null;
	var loading = null;

	toggle.setAttribute( 'aria-expanded', 'false' );
	toggle.setAttribute( 'role', 'button' );

	function load() {
		if ( ! loading ) {
			loading = fetch( cfg.index, { credentials: 'omit' } )
				.then( function ( r ) {
					if ( ! r.ok ) {
						throw new Error( r.status );
					}
					return r.json();
				} )
				.then( function ( data ) {
					index = data;
					render();
				} )
				.catch( function () {
					loading = null;
					status.textContent = cfg.i18n.offline;
				} );
		}
		return loading;
	}

	function normalise( text ) {
		return String( text )
			.toLowerCase()
			.normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' )
			.replace( /[^a-z0-9.]+/g, ' ' )
			.trim();
	}

	// "men" is the men's oils, "combo" the sets, "men combo" the men's sets.
	function inCategories( row, cats ) {
		if ( ! cats.length ) {
			return true;
		}

		var genders = cats.filter( function ( c ) {
			return 'combo' !== c;
		} );

		if ( cats.indexOf( 'combo' ) !== -1 ) {
			return 'combo' === row.cat && ( ! genders.length || genders.indexOf( row.g ) !== -1 );
		}

		return genders.indexOf( row.cat ) !== -1;
	}

	function match( query ) {
		var words = [];
		var cats  = [];

		normalise( query ).split( ' ' ).forEach( function ( word ) {
			if ( ! word ) {
				return;
			}
			if ( Object.prototype.hasOwnProperty.call( index.aliases, word ) ) {
				cats.push( index.aliases[ word ] );
			} else {
				words.push( word );
			}
		} );

		if ( ! words.length && ! cats.length ) {
			return [];
		}

		var text  = words.join( ' ' );
		var found = [];

		index.rows.forEach( function ( row, i ) {
			if ( ! inCategories( row, cats ) ) {
				return;
			}

			var hay = ' ' + row.n + ' ' + row.k;
			for ( var w = 0; w < words.length; w++ ) {
				if ( hay.indexOf( ' ' + words[ w ] ) === -1 ) {
					return;
				}
			}

			var rank = 2;
			if ( text && row.n.indexOf( text ) === 0 ) {
				rank = 0;
			} else if ( text && ( ' ' + row.n ).indexOf( ' ' + text ) !== -1 ) {
				rank = 1;
			}

			found.push( { rank: rank, i: i, row: row } );
		} );

		found.sort( function ( a, b ) {
			return a.rank - b.rank || a.i - b.i;
		} );

		return found.map( function ( f ) {
			return f.row;
		} );
	}

	function el( tag, className, text ) {
		var node = document.createElement( tag );
		if ( className ) {
			node.className = className;
		}
		if ( text ) {
			node.textContent = text;
		}
		return node;
	}

	function hit( row ) {
		var li = el( 'li' );
		var a  = el( 'a', 'search-hit' );
		a.href = row.url;

		var media = el( 'span', 'search-hit__media' );
		if ( row.img ) {
			var img = el( 'img' );
			img.src     = row.img;
			img.alt     = '';
			img.width   = 56;
			img.height  = 56;
			img.loading = 'lazy';
			media.appendChild( img );
		}
		a.appendChild( media );

		var text = el( 'span', 'search-hit__text' );
		text.appendChild( el( 'span', 'search-hit__name', ( row.num ? row.num + ' — ' : '' ) + row.name ) );
		if ( row.line ) {
			text.appendChild( el( 'span', 'search-hit__line', row.line ) );
		}
		a.appendChild( text );

		var price = el( 'span', 'search-hit__price', row.price );
		if ( row.was ) {
			price.appendChild( document.createTextNode( ' ' ) );
			price.appendChild( el( 's', '', row.was ) );
		}
		a.appendChild( price );

		li.appendChild( a );
		return li;
	}

	function render() {
		var query = input.value.trim();

		list.textContent = '';
		popular.hidden   = !! query;

		if ( ! query ) {
			status.textContent = '';
			return;
		}

		if ( ! index ) {
			status.textContent = cfg.i18n.loading;
			return;
		}

		var rows = match( query );

		if ( ! rows.length ) {
			status.textContent = cfg.i18n.none.replace( '%s', query );
			popular.hidden = false;
			return;
		}

		status.textContent = 1 === rows.length ? cfg.i18n.one : cfg.i18n.many.replace( '%d', rows.length );

		rows.slice( 0, SHOWN ).forEach( function ( row ) {
			list.appendChild( hit( row ) );
		} );

		if ( rows.length > SHOWN ) {
			var li  = el( 'li' );
			var all = el( 'a', 'search-panel__all', cfg.i18n.all.replace( '%d', rows.length ) + ' →' );
			all.href = cfg.results + '?s=' + encodeURIComponent( query );
			li.appendChild( all );
			list.appendChild( li );
		}
	}

	function isOpen() {
		return ! panel.hidden;
	}

	function setOpen( open ) {
		panel.hidden = ! open;
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		document.documentElement.classList.toggle( 'search-open', open );

		if ( open ) {
			load();
			input.focus();
			render();
		}
	}

	toggle.addEventListener( 'click', function ( event ) {
		event.preventDefault();
		setOpen( ! isOpen() );
	} );

	// It is a link styled like the rest of the nav; as a button it must also
	// answer the space bar.
	toggle.addEventListener( 'keydown', function ( event ) {
		if ( ' ' === event.key ) {
			event.preventDefault();
			setOpen( ! isOpen() );
		}
	} );

	close.addEventListener( 'click', function () {
		setOpen( false );
		toggle.focus();
	} );

	input.addEventListener( 'input', render );

	// A chip fills the field rather than leaving for the results page.
	popular.addEventListener( 'click', function ( event ) {
		var chip = event.target.closest( '[data-search-chip]' );
		if ( ! chip ) {
			return;
		}
		event.preventDefault();
		input.value = chip.getAttribute( 'data-search-chip' );
		input.focus();
		render();
	} );

	document.addEventListener( 'click', function ( event ) {
		if ( isOpen() && ! panel.contains( event.target ) && ! toggle.contains( event.target ) ) {
			setOpen( false );
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && isOpen() ) {
			setOpen( false );
			toggle.focus();
		}

		// "/" opens search from anywhere that is not already a text field.
		if ( '/' === event.key && ! isOpen() && ! event.target.closest( 'input, textarea, select, [contenteditable]' ) ) {
			event.preventDefault();
			setOpen( true );
		}
	} );

	// Back from a product page: browsers can restore this page from memory with
	// the panel still open and stale. Start closed.
	window.addEventListener( 'pageshow', function ( event ) {
		if ( event.persisted ) {
			setOpen( false );
		}
	} );
}() );
