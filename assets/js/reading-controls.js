/* Reading comfort: text size and line spacing, kept in the browser. No dependencies, nothing is sent. */
( function () {
	'use strict';
	var L = window.ihReading || {};
	var root = document.documentElement;
	if ( ! document.querySelector( '.wp-block-post-content' ) ) { return; }

	var DEFAULTS = { s: 2, l: 1 };
	var state = { s: DEFAULTS.s, l: DEFAULTS.l };
	try {
		var saved = JSON.parse( localStorage.getItem( 'ih-rc' ) || '{}' );
		if ( saved.s >= 0 && saved.s <= 4 ) { state.s = saved.s | 0; }
		if ( saved.l >= 0 && saved.l <= 2 ) { state.l = saved.l | 0; }
	} catch ( e ) {}

	function el( tag, cls, text ) {
		var n = document.createElement( tag );
		if ( cls ) { n.className = cls; }
		if ( text ) { n.textContent = text; }
		return n;
	}
	function button( label, aria ) {
		var b = el( 'button', 'ih-rc__btn', label );
		b.type = 'button';
		if ( aria ) { b.setAttribute( 'aria-label', aria ); }
		return b;
	}

	var wrap = el( 'div', 'ih-rc' );
	var open = el( 'button', 'ih-rc__open', 'Aa' );
	open.type = 'button';
	open.setAttribute( 'aria-expanded', 'false' );
	open.setAttribute( 'aria-controls', 'ih-rc-panel' );
	open.setAttribute( 'aria-label', L.open || 'Reading comfort' );

	var panel = el( 'div', 'ih-rc__panel' );
	panel.id = 'ih-rc-panel';
	panel.hidden = true;
	panel.setAttribute( 'role', 'group' );
	panel.setAttribute( 'aria-label', L.open || 'Reading comfort' );

	panel.appendChild( el( 'p', 'ih-rc__label', L.size || 'Text size' ) );
	var sizeRow = el( 'div', 'ih-rc__row' );
	var smaller = button( 'A−', L.smaller || 'Smaller text' );
	var larger = button( 'A+', L.larger || 'Larger text' );
	sizeRow.appendChild( smaller );
	sizeRow.appendChild( larger );
	panel.appendChild( sizeRow );

	panel.appendChild( el( 'p', 'ih-rc__label', L.lead || 'Line spacing' ) );
	var leadRow = el( 'div', 'ih-rc__row' );
	var leads = [ L.tight || 'Tight', L.normal || 'Normal', L.loose || 'Roomy' ].map( function ( t, i ) {
		var b = button( t );
		b.addEventListener( 'click', function () { state.l = i; apply(); } );
		leadRow.appendChild( b );
		return b;
	} );
	panel.appendChild( leadRow );

	var reset = button( L.reset || 'Reset' );
	reset.classList.add( 'ih-rc__reset' );
	panel.appendChild( reset );

	wrap.appendChild( panel );
	wrap.appendChild( open );
	document.body.appendChild( wrap );

	function apply() {
		if ( state.s === DEFAULTS.s ) { root.removeAttribute( 'data-ih-size' ); } else { root.setAttribute( 'data-ih-size', state.s ); }
		if ( state.l === DEFAULTS.l ) { root.removeAttribute( 'data-ih-lead' ); } else { root.setAttribute( 'data-ih-lead', state.l ); }
		smaller.disabled = state.s <= 0;
		larger.disabled = state.s >= 4;
		leads.forEach( function ( b, i ) { b.setAttribute( 'aria-pressed', i === state.l ? 'true' : 'false' ); } );
		try {
			if ( state.s === DEFAULTS.s && state.l === DEFAULTS.l ) { localStorage.removeItem( 'ih-rc' ); } else { localStorage.setItem( 'ih-rc', JSON.stringify( state ) ); }
		} catch ( e ) {}
		// Margin notes and any other layout that follows the text re-measure.
		document.dispatchEvent( new Event( 'ih-reading-change' ) );
	}

	function toggle( show ) {
		panel.hidden = ! show;
		open.setAttribute( 'aria-expanded', show ? 'true' : 'false' );
	}

	smaller.addEventListener( 'click', function () { if ( state.s > 0 ) { state.s--; apply(); } } );
	larger.addEventListener( 'click', function () { if ( state.s < 4 ) { state.s++; apply(); } } );
	reset.addEventListener( 'click', function () { state.s = DEFAULTS.s; state.l = DEFAULTS.l; apply(); } );
	open.addEventListener( 'click', function () { toggle( panel.hidden ); } );
	document.addEventListener( 'keydown', function ( e ) { if ( 'Escape' === e.key && ! panel.hidden ) { toggle( false ); open.focus(); } } );
	document.addEventListener( 'click', function ( e ) { if ( ! panel.hidden && ! wrap.contains( e.target ) ) { toggle( false ); } } );

	apply();
}() );
