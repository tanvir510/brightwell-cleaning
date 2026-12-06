/**
 * Editor for the postcode checker. Plain JavaScript, no build step.
 */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'brightwell/postcode-checker', {
		edit: function ( props ) {
			return el(
				'div',
				blockEditor.useBlockProps(),
				el(
					blockEditor.InspectorControls,
					{},
					el(
						components.PanelBody,
						{ title: __( 'Coverage', 'brightwell-blocks' ), initialOpen: true },
						el( components.TextareaControl, {
							__nextHasNoMarginBottom: true,
							label: __( 'Postcode prefixes we cover', 'brightwell-blocks' ),
							help: __( 'Separated by commas, for example: KT1, KT2, SW19. Use the outward code only.', 'brightwell-blocks' ),
							value: props.attributes.prefixes,
							onChange: function ( v ) { props.setAttributes( { prefixes: v } ); },
						} ),
						el( components.TextareaControl, {
							__nextHasNoMarginBottom: true,
							label: __( 'Towns to link to', 'brightwell-blocks' ),
							help: __( 'One per line, as "Town name|page-slug".', 'brightwell-blocks' ),
							value: props.attributes.towns,
							onChange: function ( v ) { props.setAttributes( { towns: v } ); },
						} )
					),
					el(
						components.PanelBody,
						{ title: __( 'Wording', 'brightwell-blocks' ), initialOpen: false },
						el( components.TextControl, {
							__nextHasNoMarginBottom: true,
							label: __( 'Field label', 'brightwell-blocks' ),
							value: props.attributes.fieldLabel,
							onChange: function ( v ) { props.setAttributes( { fieldLabel: v } ); },
						} ),
						el( components.TextControl, {
							__nextHasNoMarginBottom: true,
							label: __( 'Button text', 'brightwell-blocks' ),
							value: props.attributes.buttonText,
							onChange: function ( v ) { props.setAttributes( { buttonText: v } ); },
						} )
					)
				),
				el( serverSideRender, {
					block: 'brightwell/postcode-checker',
					attributes: props.attributes,
				} )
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
