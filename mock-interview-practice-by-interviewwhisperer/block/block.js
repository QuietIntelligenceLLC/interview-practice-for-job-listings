( function ( blocks, blockEditor, components, element, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var domain = 'mock-interview-practice-by-interviewwhisperer';
	var FIELDS = [
		{ label: __( 'Any job', domain ), value: 'general' },
		{ label: __( 'First job or internship', domain ), value: 'first-job' },
		{ label: __( 'Customer service', domain ), value: 'customer-service' },
		{ label: __( 'Retail and restaurants', domain ), value: 'retail' },
		{ label: __( 'Nursing', domain ), value: 'nursing' },
		{ label: __( 'Teaching', domain ), value: 'teaching' },
		{ label: __( 'Office and admin', domain ), value: 'office' },
		{ label: __( 'Sales', domain ), value: 'sales' },
		{ label: __( 'Marketing and e-commerce', domain ), value: 'marketing' },
		{ label: __( 'Project management', domain ), value: 'project' },
		{ label: __( 'Data analysis', domain ), value: 'data' },
		{ label: __( 'IT support', domain ), value: 'it-support' },
		{ label: __( 'Software development', domain ), value: 'software' },
		{ label: __( 'UX design', domain ), value: 'design' },
		{ label: __( 'Cybersecurity', domain ), value: 'security' }
	];

	blocks.registerBlockType( 'mipjl/practice', {
		edit: function ( props ) {
			var given = props.attributes;
			var set = function ( name ) {
				return function ( value ) {
					var change = {};
					change[ name ] = value;
					props.setAttributes( change );
				};
			};
			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Practice', domain ) },
						el( components.TextControl, {
							label: __( 'Words on the button', domain ),
							value: given.label,
							onChange: set( 'label' ),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true
						} ),
						el( components.SelectControl, {
							label: __( 'Questions about', domain ),
							value: given.field,
							options: [ { label: __( 'The job on this page', domain ), value: '' } ].concat( FIELDS ),
							onChange: set( 'field' ),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true
						} ),
						el( components.TextareaControl, {
							label: __( 'Or your own questions, one in each line', domain ),
							value: given.questions,
							onChange: set( 'questions' ),
							__nextHasNoMarginBottom: true
						} )
					)
				),
				el(
					'div',
					blockEditor.useBlockProps( { className: 'mipjl' } ),
					el( 'span', { className: 'mipjl-button wp-element-button' }, given.label || __( 'Practice the interview for this job', domain ) )
				)
			);
		},
		save: function () {
			return null;
		}
	} );
}( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n ) );
