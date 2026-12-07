/**
 * Editor registration. Server-rendered, so the editor shows the real trail
 * for whichever page is open.
 */
( function ( blocks, element, serverSideRender, blockEditor ) {
	'use strict';

	const el = element.createElement;

	blocks.registerBlockType( 'brightwell/breadcrumbs', {
		edit: function ( props ) {
			return el(
				'div',
				blockEditor.useBlockProps(),
				el( serverSideRender, {
					block: 'brightwell/breadcrumbs',
					attributes: props.attributes,
				} )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.serverSideRender, window.wp.blockEditor );
