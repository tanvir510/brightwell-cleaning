/**
 * Editor for the sticky mobile bar. Plain JavaScript, no build step.
 */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;

	var FIELDS = [
		[ 'phoneDisplay', __( 'Phone number as written', 'brightwell-blocks' ), '' ],
		[ 'phoneHref', __( 'Phone number to dial', 'brightwell-blocks' ), __( 'In international form, for example +442079460321.', 'brightwell-blocks' ) ],
		[ 'callLabel', __( 'Call button text', 'brightwell-blocks' ), '' ],
		[ 'quoteLabel', __( 'Quote button text', 'brightwell-blocks' ), '' ],
		[ 'quoteUrl', __( 'Quote button link', 'brightwell-blocks' ), '' ],
	];

	blocks.registerBlockType( 'brightwell/sticky-bar', {
		edit: function ( props ) {
			return el(
				'div',
				blockEditor.useBlockProps(),
				el(
					blockEditor.InspectorControls,
					{},
					el(
						components.PanelBody,
						{ title: __( 'Bar contents', 'brightwell-blocks' ), initialOpen: true },
						FIELDS.map( function ( field ) {
							return el( components.TextControl, {
								key: field[ 0 ],
								__nextHasNoMarginBottom: true,
								label: field[ 1 ],
								help: field[ 2 ] || undefined,
								value: props.attributes[ field[ 0 ] ],
								onChange: function ( value ) {
									var next = {};
									next[ field[ 0 ] ] = value;
									props.setAttributes( next );
								},
							} );
						} )
					)
				),
				el(
					components.Placeholder,
					{
						icon: 'smartphone',
						label: __( 'Sticky mobile bar', 'brightwell-blocks' ),
						instructions: __(
							'Fixed to the bottom of the screen on phones only. Nothing shows here, or on screens wider than 768px.',
							'brightwell-blocks'
						),
					},
					el(
						'p',
						{ style: { margin: 0 } },
						props.attributes.callLabel + ' ' + props.attributes.phoneDisplay + '  ·  ' + props.attributes.quoteLabel
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender,
	window.wp.i18n
);
