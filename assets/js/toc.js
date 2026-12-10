/* Contents list: marks the section being read. No dependencies. */
( function () {
	'use strict';
	var toc = document.querySelector( '.ih-toc' );
	if ( ! toc || ! ( 'IntersectionObserver' in window ) ) { return; }
	var links = {};
	toc.querySelectorAll( 'a[href^="#"]' ).forEach( function ( a ) {
		links[ decodeURIComponent( a.getAttribute( 'href' ).slice( 1 ) ) ] = a;
	} );
	var heads = Object.keys( links ).map( function ( id ) { return document.getElementById( id ); } ).filter( Boolean );
	if ( ! heads.length ) { return; }
	var current = null;
	function mark( id ) {
		if ( current ) { current.classList.remove( 'is-current' ); current.removeAttribute( 'aria-current' ); }
		current = links[ id ] || null;
		if ( current ) { current.classList.add( 'is-current' ); current.setAttribute( 'aria-current', 'location' ); }
	}
	var seen = {};
	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( e ) { seen[ e.target.id ] = e.isIntersecting; } );
		// The first heading in the window, else the last one passed.
		var pick = null;
		heads.forEach( function ( h ) { if ( ! pick && seen[ h.id ] ) { pick = h.id; } } );
		if ( ! pick ) {
			heads.forEach( function ( h ) { if ( h.getBoundingClientRect().top < 120 ) { pick = h.id; } } );
		}
		if ( pick ) { mark( pick ); }
	}, { rootMargin: '0px 0px -70% 0px' } );
	heads.forEach( function ( h ) { io.observe( h ); } );
}() );
