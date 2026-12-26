/* The scholarly apparatus: marks links to other websites, words the way back from a note and shows
   the sentence the reader came from. The gloss and margin notes read the same settings. No dependencies. */
( function () {
	'use strict';
	var words = window.ihApparatus || {};
	var content = document.querySelector( '.wp-block-post-content' );
	if ( ! content ) { return; }

	content.querySelectorAll( 'p a[href^="http"], li a[href^="http"]' ).forEach( function ( a ) {
		if ( a.hostname === window.location.hostname || a.classList.contains( 'ih-bibleref' ) || a.querySelector( 'img' ) ) { return; }
		if ( a.closest( '.ih-share, .ih-foot-list, .ih-legal, .ih-entry, .ih-cover, .wp-block-button, nav' ) ) { return; }
		a.classList.add( 'ih-ext' );
	} );

	var backs = content.querySelectorAll( '.ih-footnotes a[href^="#fnref-"]' );
	backs.forEach( function ( a ) {
		if ( words.back ) { a.textContent = words.back; }
		a.addEventListener( 'click', function () { showSentence( a.getAttribute( 'href' ).slice( 1 ) ); } );
	} );

	function showSentence( id ) {
		var ref = document.getElementById( id );
		var sup = ref && ref.parentNode;
		var text = sup && sup.previousSibling;
		if ( ! text || 3 !== text.nodeType ) { return; }
		// The last sentence before the number.
		var m = text.textContent.match( /^([\s\S]*[.!?]["”’]?\s+)?[\s\S]+$/ );
		if ( ! m ) { return; }
		var range = document.createRange();
		var span = document.createElement( 'span' );
		range.setStart( text, m[1] ? m[1].length : 0 );
		range.setEnd( text, text.length );
		span.className = 'ih-return';
		range.surroundContents( span );
		setTimeout( function () {
			var parent = span.parentNode;
			while ( span.firstChild ) { parent.insertBefore( span.firstChild, span ); }
			parent.removeChild( span );
			parent.normalize();
		}, 2600 );
	}
}() );
