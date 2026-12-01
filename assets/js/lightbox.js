/**
 * Image lightbox: a click on a plate or featured image opens it larger in a dialog instead of
 * following the link to the source. The source stays one click away in the caption, and as a
 * link in the dialog. Escape, a click outside the image or the close button shuts it; focus
 * returns to the image that was opened. Modified clicks (new tab, new window) keep the link.
 */
( function () {
	'use strict';
	if ( typeof HTMLDialogElement === 'undefined' ) {
		return;
	}
	var dlg = null;
	var opener = null;

	function build() {
		dlg = document.createElement( 'dialog' );
		dlg.className = 'ih-lightbox';
		dlg.setAttribute( 'aria-label', 'Image' );
		dlg.innerHTML = '<button type="button" class="ih-lightbox__close" aria-label="Close">&times;</button>' +
			'<figure class="ih-lightbox__fig"><img class="ih-lightbox__img" alt=""><figcaption class="ih-lightbox__cap"></figcaption></figure>';
		document.body.appendChild( dlg );
		dlg.addEventListener( 'click', function ( e ) {
			if ( e.target === dlg || e.target.classList.contains( 'ih-lightbox__close' ) || e.target.classList.contains( 'ih-lightbox__fig' ) ) {
				dlg.close();
			}
		} );
		dlg.addEventListener( 'close', function () {
			document.documentElement.classList.remove( 'ih-lightbox-open' );
			if ( opener ) {
				opener.focus();
			}
		} );
	}

	function large( src ) {
		// Wikimedia Commons serves any width; the page copy is 900 pixels.
		return /commons\.wikimedia\.org\/wiki\/Special:FilePath/.test( src ) ? src.replace( /width=\d+/, 'width=1800' ) : src;
	}

	document.addEventListener( 'click', function ( e ) {
		if ( e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) {
			return;
		}
		var a = e.target.closest && e.target.closest( 'a' );
		var img = a && a.querySelector( ':scope > img' );
		if ( ! img || ! a.closest( '.ih-plate, .wp-block-image, .wp-block-post-featured-image' ) ) {
			return;
		}
		e.preventDefault();
		if ( ! dlg ) {
			build();
		}
		opener = a;
		var big = dlg.querySelector( '.ih-lightbox__img' );
		big.src = img.currentSrc || img.src;
		big.alt = img.alt || '';
		var hi = new Image();
		hi.onload = function () {
			if ( dlg.open ) {
				big.src = hi.src;
			}
		};
		hi.src = large( img.src );
		var cap = dlg.querySelector( '.ih-lightbox__cap' );
		var fig = a.closest( 'figure' );
		var src = fig && fig.querySelector( 'figcaption' );
		cap.innerHTML = '';
		if ( src ) {
			cap.innerHTML = src.innerHTML;
		}
		document.documentElement.classList.add( 'ih-lightbox-open' );
		dlg.showModal();
	} );
}() );
