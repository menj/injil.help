/* Quotations and verses: hangs a verse number where each verse has its own line, and sets the source
   of a quotation on its own line. The words are unchanged. No dependencies. */
( function () {
	'use strict';
	var content = document.querySelector( '.wp-block-post-content' );
	if ( ! content ) { return; }

	// Margin numbers only when no paragraph of the page runs two verses together. The gospel's own
	// text is set in columns and keeps its numbers in the line.
	var lines = [];
	var runIn = false;
	content.querySelectorAll( 'p' ).forEach( function ( p ) {
		if ( p.closest( '.ih-bible' ) ) { return; }
		var numbers = p.querySelectorAll( ':scope > .ih-v' );
		if ( numbers.length > 1 ) { runIn = true; }
		if ( 1 === numbers.length && p.firstElementChild === numbers[0] && ( ! numbers[0].previousSibling || ! numbers[0].previousSibling.textContent.trim() ) ) { lines.push( p ); }
	} );
	if ( ! runIn ) { lines.forEach( function ( p ) { p.classList.add( 'ih-line' ); } ); }

	// "“words” (source)": the source goes beneath, and the outer marks give way to the large one.
	content.querySelectorAll( 'blockquote.wp-block-quote' ).forEach( function ( quote ) {
		var paras = quote.querySelectorAll( ':scope > p' );
		if ( ! paras.length ) { return; }
		var first = paras[0].firstChild;
		var last = paras[ paras.length - 1 ].lastChild;
		if ( ! first || ! last || 3 !== first.nodeType || 3 !== last.nodeType ) { return; }
		var m = last.data.match( /^([\s\S]*”[.,]?)\s*\(([^()]+)\)\s*$/ );
		if ( ! m ) { return; }
		var source = document.createElement( 'footer' );
		source.className = 'ih-attrib';
		source.textContent = m[2];
		last.data = m[1];
		quote.appendChild( source );
		var close = last.data.lastIndexOf( '”' );
		if ( '“' !== first.data.charAt( 0 ) || close < 0 ) { return; }
		var mark = function ( text ) {
			var span = document.createElement( 'span' );
			span.className = 'ih-qm';
			span.textContent = text;
			return span;
		};
		var tail = last.splitText( close );
		tail.splitText( 1 );
		tail.parentNode.replaceChild( mark( '”' ), tail );
		var head = content.ownerDocument.createTextNode( first.data.slice( 1 ) );
		first.parentNode.replaceChild( head, first );
		head.parentNode.insertBefore( mark( '“' ), head );
	} );
}() );
