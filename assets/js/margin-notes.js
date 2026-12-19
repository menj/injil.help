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

	function build() {
		refs.forEach( function ( ref ) {
			var html = noteHtml( ref );
			if ( null === html ) { return; }
			var aside = document.createElement( 'aside' );
			aside.className = 'ih-sidenote';
			aside.setAttribute( 'aria-label', 'Note ' + ref.textContent.trim() );
			// The list stays the note for assistive technology; the margin copy is a visual aid.
			aside.setAttribute( 'aria-hidden', 'true' );
			aside.innerHTML = '<span class="ih-sidenote-n">' + ref.textContent.trim() + '</span>' + html;
			box.appendChild( aside );
			notes.push( { ref: ref, el: aside } );

			function on() { aside.classList.add( 'is-active' ); }
			function off() { aside.classList.remove( 'is-active' ); }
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
		notes.forEach( function ( n ) {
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
