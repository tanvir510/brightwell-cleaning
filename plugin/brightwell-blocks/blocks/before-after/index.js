/**
 * Editor for the before-and-after block. Plain JavaScript, no JSX, so the
 * plugin needs no build step. The preview is server-rendered, which keeps the
 * markup in one place: render.php.
 */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var RangeControl = components.RangeControl;
	var Button = components.Button;
	var ServerSideRender = serverSideRender;

	function imagePicker( props, which ) {
		var urlKey = which + 'Url';
		var altKey = which + 'Alt';
		var label = which === 'before' ? __( 'Before photograph', 'brightwell-blocks' ) : __( 'After photograph', 'brightwell-blocks' );

		return el(
			'div',
			{ style: { marginBottom: '1.5rem' } },
			el( 'p', { style: { fontWeight: 600, margin: '0 0 .5rem' } }, label ),
			el(
				MediaUploadCheck,
				{},
				el( MediaUpload, {
					allowedTypes: [ 'image' ],
					value: props.attributes[ urlKey ],
					onSelect: function ( media ) {
						var next = {};
						next[ urlKey ] = media.url;
						if ( ! props.attributes[ altKey ] && media.alt ) {
							next[ altKey ] = media.alt;
						}
						props.setAttributes( next );
					},
					render: function ( obj ) {
						return el(
							Button,
							{ variant: 'secondary', onClick: obj.open },
							props.attributes[ urlKey ]
								? __( 'Replace image', 'brightwell-blocks' )
								: __( 'Choose image', 'brightwell-blocks' )
						);
					},
				} )
			),
			el( TextControl, {
				__nextHasNoMarginBottom: true,
				label: __( 'Alt text', 'brightwell-blocks' ),
				help: __( 'Describe the room as someone who cannot see it would need it described.', 'brightwell-blocks' ),
				value: props.attributes[ altKey ],
				onChange: function ( value ) {
					var next = {};
					next[ altKey ] = value;
					props.setAttributes( next );
				},
			} )
		);
	}

	blocks.registerBlockType( 'brightwell/before-after', {
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps();

			return el(
				'div',
				blockProps,
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Photographs', 'brightwell-blocks' ), initialOpen: true },
						imagePicker( props, 'before' ),
						imagePicker( props, 'after' )
					),
					el(
						PanelBody,
						{ title: __( 'Labels and position', 'brightwell-blocks' ), initialOpen: false },
						el( TextControl, {
							__nextHasNoMarginBottom: true,
							label: __( 'Before label', 'brightwell-blocks' ),
							value: props.attributes.beforeLabel,
							onChange: function ( v ) { props.setAttributes( { beforeLabel: v } ); },
						} ),
						el( TextControl, {
							__nextHasNoMarginBottom: true,
							label: __( 'After label', 'brightwell-blocks' ),
							value: props.attributes.afterLabel,
							onChange: function ( v ) { props.setAttributes( { afterLabel: v } ); },
						} ),
						el( TextControl, {
							__nextHasNoMarginBottom: true,
							label: __( 'Slider description for screen readers', 'brightwell-blocks' ),
							value: props.attributes.sliderLabel,
							onChange: function ( v ) { props.setAttributes( { sliderLabel: v } ); },
						} ),
						el( RangeControl, {
							__nextHasNoMarginBottom: true,
							label: __( 'Starting position', 'brightwell-blocks' ),
							value: props.attributes.startAt,
							min: 0,
							max: 100,
							onChange: function ( v ) { props.setAttributes( { startAt: v } ); },
						} )
					)
				),
				props.attributes.beforeUrl && props.attributes.afterUrl
					? el( ServerSideRender, {
							block: 'brightwell/before-after',
							attributes: props.attributes,
					  } )
					: el(
							components.Placeholder,
							{
								label: __( 'Before and after', 'brightwell-blocks' ),
								instructions: __( 'Choose both photographs in the block settings panel.', 'brightwell-blocks' ),
							}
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
