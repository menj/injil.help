/* The theme's three blocks in the editor: Abstract box, Citation box and End mark. Server-rendered, so
   the editor shows a labelled placeholder (the Abstract box shows its own text, editable). */
( function ( wp ) {
	'use strict';
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;

	var styles = [ 'modern', 'academic', 'minimal', 'card', 'ruled', 'editorial', 'summary', 'bulletin' ];

	wp.blocks.registerBlockType( 'injil-help/abstract', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el( wp.element.Fragment, null,
				el( be.InspectorControls, null,
					el( c.PanelBody, { title: __( 'Abstract box', 'injil-help' ) },
						el( c.TextControl, { label: __( 'Subtitle', 'injil-help' ), value: a.subtitle, onChange: function ( v ) { set( { subtitle: v } ); } } ),
						el( c.SelectControl, { label: __( 'Look', 'injil-help' ), value: a.boxStyle, options: [ { label: __( 'Theme Options default', 'injil-help' ), value: '' } ].concat( styles.map( function ( s ) { return { label: s.charAt( 0 ).toUpperCase() + s.slice( 1 ), value: s }; } ) ), onChange: function ( v ) { set( { boxStyle: v } ); } } ),
						el( c.SelectControl, { label: __( 'Title element', 'injil-help' ), value: a.titleTag, options: [ 'div', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span' ].map( function ( t ) { return { label: t, value: t }; } ), onChange: function ( v ) { set( { titleTag: v } ); } } )
					)
				),
				el( 'div', be.useBlockProps( { className: 'ih-abstract ih-abstract--' + ( a.boxStyle || 'modern' ) } ),
					el( be.RichText, { tagName: 'div', className: 'ih-abstract__title', value: a.title, placeholder: __( 'Abstract', 'injil-help' ), allowedFormats: [], onChange: function ( v ) { set( { title: v } ); } } ),
					a.subtitle ? el( 'div', { className: 'ih-abstract__subtitle' }, a.subtitle ) : null,
					el( 'div', { className: 'ih-abstract__content' }, el( be.InnerBlocks, { allowedBlocks: [ 'core/paragraph', 'core/list' ], template: [ [ 'core/paragraph', { placeholder: __( 'Write the abstract…', 'injil-help' ) } ] ] } ) )
				)
			);
		},
		save: function () {
			return el( be.InnerBlocks.Content );
		}
	} );

	function placeholder( label, text ) {
		return function () {
			return el( 'div', be.useBlockProps( { className: 'ih-cite' } ), el( 'strong', null, label ), el( 'p', { style: { margin: '.4rem 0 0' } }, text ) );
		};
	}
	wp.blocks.registerBlockType( 'injil-help/cite', {
		edit: placeholder( __( 'Cite this page', 'injil-help' ), __( 'The citation box appears here on the page, with the styles chosen in Theme Options > Academic.', 'injil-help' ) ),
		save: function () { return null; }
	} );
	wp.blocks.registerBlockType( 'injil-help/endmark', {
		edit: function () {
			return el( 'p', be.useBlockProps( { style: { textAlign: 'center' } } ), '✦ ', el( 'span', { style: { opacity: 0.6, fontSize: '.8em' } }, __( 'End mark', 'injil-help' ) ) );
		},
		save: function () { return null; }
	} );
}( window.wp ) );
