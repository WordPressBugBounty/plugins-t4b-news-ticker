( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var Fragment = element.Fragment;
	var registerBlockType = blocks.registerBlockType;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var SelectControl = components.SelectControl;
	var RangeControl = components.RangeControl;
	var Notice = components.Notice;
	var ServerSideRender = serverSideRender;
	var __ = i18n.__;

	registerBlockType( 't4b-news-ticker/ticker', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps();
			var tickerType = ( window.t4bntBlockSettings && window.t4bntBlockSettings.tickerType )
				? window.t4bntBlockSettings.tickerType
				: 'category';
			var isCustom = tickerType === 'custom';

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{
							title: __( 'Ticker Settings', 't4b-news-ticker' ),
							initialOpen: true
						},
						el(
							Notice,
							{
								status: 'info',
								isDismissible: false
							},
							__( 'Animation style, speed, categories, tags, and custom text come from the T4B Ticker settings page.', 't4b-news-ticker' )
						),
						el( TextControl, {
							label: __( 'Title Override', 't4b-news-ticker' ),
							value: attributes.title,
							placeholder: __( 'Leave empty for global title', 't4b-news-ticker' ),
							onChange: function ( value ) {
								setAttributes( { title: value } );
							}
						} ),
						isCustom
							? el(
								Notice,
								{
									status: 'info',
									isDismissible: false
								},
								__( 'Post order and limit options appear when Ticker Contents is set to Categories or Tags.', 't4b-news-ticker' )
							)
							: el(
								Fragment,
								null,
								el( SelectControl, {
									label: __( 'Post Order', 't4b-news-ticker' ),
									value: attributes.order,
									options: [
										{ label: __( 'Use Global Setting', 't4b-news-ticker' ), value: '' },
										{ label: __( 'Descending (DESC)', 't4b-news-ticker' ), value: 'DESC' },
										{ label: __( 'Ascending (ASC)', 't4b-news-ticker' ), value: 'ASC' }
									],
									onChange: function ( value ) {
										setAttributes( { order: value } );
									}
								} ),
								el( SelectControl, {
									label: __( 'Order By', 't4b-news-ticker' ),
									value: attributes.orderby,
									options: [
										{ label: __( 'Use Global Setting', 't4b-news-ticker' ), value: '' },
										{ label: __( 'Post Date', 't4b-news-ticker' ), value: 'date' },
										{ label: __( 'Post ID', 't4b-news-ticker' ), value: 'ID' },
										{ label: __( 'Post Name', 't4b-news-ticker' ), value: 'name' },
										{ label: __( 'Random', 't4b-news-ticker' ), value: 'rand' }
									],
									onChange: function ( value ) {
										setAttributes( { orderby: value } );
									}
								} ),
								el( RangeControl, {
									label: __( 'Post Limit Override (0 = Global)', 't4b-news-ticker' ),
									value: attributes.limit,
									min: 0,
									max: 50,
									step: 1,
									onChange: function ( value ) {
										setAttributes( { limit: value || 0 } );
									}
								} )
							)
					)
				),
				el(
					'div',
					blockProps,
					el(
						'div',
						{ style: { pointerEvents: 'none' } },
						el( ServerSideRender, {
							block: 't4b-news-ticker/ticker',
							attributes: {
								title: attributes.title || '',
								order: attributes.order || '',
								orderby: attributes.orderby || '',
								limit: attributes.limit || 0
							}
						} )
					)
				)
			);
		},
		save: function () {
			return null;
		}
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender,
	window.wp.i18n
);
