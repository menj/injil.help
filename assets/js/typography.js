/* BCE, CE and AH in small capitals, in the running text. The words are unchanged. No dependencies. */
( function () {
	'use strict';
	var content = document.querySelector( '.wp-block-post-content' );
	if ( ! content ) { return; }
	var walker = document.createTreeWalker( content, NodeFilter.SHOW_TEXT );
	var hits = [];
	var era = /\b(BCE|CE|AH)\b/;
	while ( walker.nextNode() ) {
		var node = walker.currentNode;
		if ( era.test( node.data ) && ! node.parentNode.closest( 'script, style, code, pre, textarea, abbr, .ih-era, [dir="rtl"]' ) ) { hits.push( node ); }
	}
	hits.forEach( function ( node ) {
		var parts = document.createDocumentFragment();
		node.data.split( /\b(BCE|CE|AH)\b/ ).forEach( function ( text, i ) {
			if ( i % 2 ) {
				var abbr = document.createElement( 'abbr' );
				abbr.className = 'ih-era';
				abbr.textContent = text;
				parts.appendChild( abbr );
			} else if ( text ) {
				parts.appendChild( document.createTextNode( text ) );
			}
		} );
		node.parentNode.replaceChild( parts, node );
	} );
}() );
