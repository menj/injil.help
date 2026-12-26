/* Margin notes: each footnote beside the paragraph that cites it, from 1100px. No dependencies. */
( function () {
	'use strict';
	var box = document.querySelector( '.wp-block-post-content' );
	if ( ! box || ! window.matchMedia ) { return; }
	// A gospel section already shares its width between the chapter list and the Bible columns.
	if ( box.querySelector( '.ih-sec-layout' ) ) { return; }

	var refs = Array.prototype.filter.call(
		box.querySelectorAll( '.ih-fnref a[href^="#fn-"]' ),
		function ( a ) { return ! a.closest( '.ih-footnotes' ); }
	);
	if ( ! refs.length ) { return; }

	var wide = window.matchMedia( '(min-width:1100px)' );
	var root = document.documentElement;
	var notes = [];
	var raf = 0;

	function noteHtml( ref ) {
		var note = document.getElementById( ref.getAttribute( 'href' ).slice( 1 ) );
		if ( ! note ) { return null; }
		var copy = note.cloneNode( true );
		copy.removeAttribute( 'id' );
		// The back-link is for the list, not for the margin.
		copy.querySelectorAll( 'a[href^="#fnref-"]' ).forEach( function ( a ) { a.remove(); } );
		return copy.innerHTML.trim();
	}

	var scholar = document.body.classList.contains( 'ih-ap' );
	var line = null;

	function unthread() {
		if ( line ) { line.remove(); }
		line = null;
	}

	function clear() {
		unthread();
		notes.forEach( function ( n ) {
			n.el.classList.remove( 'is-active' );
			n.ref.classList.remove( 'is-open' );
		} );
	}

	/* A gold thread from the number to its note, run under the line of text. */
	function thread( ref, aside ) {
		var b = box.getBoundingClientRect();
		var r = ref.getBoundingClientRect();
		var x1 = r.right - b.left;
		var y1 = r.bottom - b.top + 10;
		var x2 = aside.offsetLeft;
		var ns = 'http://www.w3.org/2000/svg';
		line = document.createElementNS( ns, 'svg' );
		line.setAttribute( 'class', 'ih-thread' );
		line.setAttribute( 'aria-hidden', 'true' );
		var path = document.createElementNS( ns, 'path' );
		path.setAttribute( 'd', 'M' + x1 + ' ' + ( y1 - 11 ) + ' V' + y1 + ' H' + ( x2 - 22 ) + ' L' + x2 + ' ' + ( aside.offsetTop + 11 ) );
		line.appendChild( path );
		box.appendChild( line );
	}

	function build() {
		refs.forEach( function ( ref ) {
			var html = noteHtml( ref );
			if ( null === html ) { return; }
			var aside = document.createElement( 'aside' );
			aside.className = 'ih-sidenote';
			aside.setAttribute( 'aria-label', 'Note ' + ref.textContent.trim() );
			// The list stays the note for assistive technology; the margin copy is a visual aid.
			aside.setAttribute( 'aria-hidden', 'true' );
			var number = '<span class="ih-sidenote-n">' + ref.textContent.trim() + '</span>';
			aside.innerHTML = scholar ? number + '<div class="ih-sidenote-body">' + html + '</div>' : number + html;
			box.appendChild( aside );
			notes.push( { ref: ref, el: aside } );

			var wait = 0;
			function on() {
				clearTimeout( wait );
				if ( scholar ) { clear(); }
				aside.classList.add( 'is-active' );
				if ( scholar && wide.matches ) {
					ref.classList.add( 'is-open' );
					thread( ref, aside );
				}
			}
			function off() {
				clearTimeout( wait );
				// A moment's grace, so the pointer can cross to the note and read it in full.
				wait = setTimeout( function () {
					aside.classList.remove( 'is-active' );
					ref.classList.remove( 'is-open' );
					unthread();
				}, scholar ? 250 : 0 );
			}
			if ( scholar ) {
				aside.addEventListener( 'mouseenter', on );
				aside.addEventListener( 'mouseleave', off );
			}
			ref.addEventListener( 'mouseenter', on );
			ref.addEventListener( 'focus', on );
			ref.addEventListener( 'mouseleave', off );
			ref.addEventListener( 'blur', off );
		} );
	}

	function layout() {
		raf = 0;
		var base = box.getBoundingClientRect().top + window.scrollY;
		var floor = 0;
		unthread();
		notes.forEach( function ( n ) {
			var body = n.el.querySelector( '.ih-sidenote-body' );
			if ( body && ! n.el.classList.contains( 'is-active' ) ) { body.classList.toggle( 'is-long', body.scrollHeight > body.clientHeight + 2 ); }
			var top = n.ref.getBoundingClientRect().top + window.scrollY - base;
			top = Math.max( top, floor );
			n.el.style.top = top + 'px';
			floor = top + n.el.offsetHeight + 12;
		} );
	}

	function schedule() {
		if ( ! raf ) { raf = requestAnimationFrame( layout ); }
	}

	function apply() {
		if ( wide.matches ) {
			if ( ! notes.length ) { build(); }
			box.classList.add( 'ih-sn-on' );
			root.classList.add( 'ih-sn-active' );
			notes.forEach( function ( n ) { n.el.hidden = false; } );
			schedule();
		} else {
			unthread();
			box.classList.remove( 'ih-sn-on' );
			root.classList.remove( 'ih-sn-active' );
			notes.forEach( function ( n ) { n.el.hidden = true; } );
		}
	}

	if ( wide.addEventListener ) { wide.addEventListener( 'change', apply ); } else { wide.addListener( apply ); }
	window.addEventListener( 'resize', schedule );
	window.addEventListener( 'load', schedule );
	document.addEventListener( 'ih-reading-change', schedule );
	if ( window.ResizeObserver ) { new ResizeObserver( schedule ).observe( box ); }
	if ( document.fonts && document.fonts.ready ) { document.fonts.ready.then( schedule ); }
	apply();
}() );
