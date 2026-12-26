/* Footnote tooltips: the note appears beside its number on hover or keyboard focus. No dependencies. */
( function () {
	'use strict';
	var refs = document.querySelectorAll( '.ih-fnref a[href^="#fn-"]' );
	if ( ! refs.length ) { return; }

	var tip = document.createElement( 'div' );
	tip.className = 'ih-fntip';
	tip.id = 'ih-fntip';
	tip.setAttribute( 'role', 'tooltip' );
	tip.hidden = true;
	document.body.appendChild( tip );

	var current = null;
	var timer = 0;

	function scholar() { return document.body.classList.contains( 'ih-ap' ); }

	function noteText( ref ) {
		var note = document.getElementById( ref.getAttribute( 'href' ).slice( 1 ) );
		if ( ! note ) { return null; }
		var copy = note.cloneNode( true );
		// The back-link is for the list, not for the tooltip.
		copy.querySelectorAll( 'a[href^="#fnref-"]' ).forEach( function ( a ) { a.remove(); } );
		return copy.innerHTML;
	}

	function place( ref ) {
		var r = ref.getBoundingClientRect();
		var w = tip.offsetWidth;
		var h = tip.offsetHeight;
		var left = Math.max( 8, Math.min( window.innerWidth - w - 8, r.left + r.width / 2 - w / 2 ) );
		var above = r.top - h - 8;
		var top = above >= 8 ? above : r.bottom + 8;
		if ( scholar() ) {
			// The gloss opens under the number, and above it only where there is no room below.
			var up = r.bottom + h + 16 > window.innerHeight && above >= 8;
			top = up ? r.top - h - 10 : r.bottom + 10;
			tip.classList.toggle( 'is-above', up );
			tip.style.setProperty( '--nx', ( r.left + r.width / 2 - left ) + 'px' );
		}
		tip.style.left = ( left + window.scrollX ) + 'px';
		tip.style.top = ( top + window.scrollY ) + 'px';
	}

	function show( ref ) {
		clearTimeout( timer );
		// While the margin shows the note beside its paragraph, the tooltip would say it twice.
		if ( document.documentElement.classList.contains( 'ih-sn-active' ) ) { return; }
		var html = noteText( ref );
		if ( null === html ) { return; }
		if ( current ) { current.classList.remove( 'is-open' ); }
		tip.innerHTML = scholar() ? '<span class="ih-fntip__head"></span><div class="ih-fntip__body">' + html + '</div>' : html;
		tip.hidden = false;
		if ( scholar() ) {
			var words = window.ihApparatus || {};
			tip.firstChild.textContent = ( words.note || '' ) + ' ' + ref.textContent.trim();
			var body = tip.lastChild;
			if ( body.scrollHeight > body.clientHeight + 2 ) {
				body.classList.add( 'is-long' );
				var more = document.createElement( 'span' );
				more.className = 'ih-fntip__more';
				more.textContent = words.more || '';
				tip.appendChild( more );
			}
			ref.classList.add( 'is-open' );
		}
		current = ref;
		ref.setAttribute( 'aria-describedby', 'ih-fntip' );
		place( ref );
	}

	function hide() {
		if ( current ) {
			current.removeAttribute( 'aria-describedby' );
			current.classList.remove( 'is-open' );
		}
		current = null;
		tip.hidden = true;
	}

	function later() {
		clearTimeout( timer );
		timer = setTimeout( hide, 250 );
	}

	refs.forEach( function ( ref ) {
		ref.addEventListener( 'mouseenter', function () { show( ref ); } );
		ref.addEventListener( 'focus', function () { show( ref ); } );
		ref.addEventListener( 'mouseleave', later );
		ref.addEventListener( 'blur', later );
	} );
	tip.addEventListener( 'mouseenter', function () { clearTimeout( timer ); } );
	tip.addEventListener( 'mouseleave', later );
	document.addEventListener( 'keydown', function ( e ) { if ( 'Escape' === e.key ) { hide(); } } );
	window.addEventListener( 'scroll', function () { if ( current ) { place( current ); } }, { passive: true } );
}() );
