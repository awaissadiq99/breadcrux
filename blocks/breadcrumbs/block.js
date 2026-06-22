/**
 * Breadcrux - block editor script.
 * Written in plain JS (no build step) using the global `wp` object.
 */
( function ( wp ) {
	'use strict';

	var el                = wp.element.createElement;
	var Fragment          = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps     = wp.blockEditor.useBlockProps;
	var PanelBody         = wp.components.PanelBody;
	var ToggleControl     = wp.components.ToggleControl;
	var TextControl       = wp.components.TextControl;
	var ServerSideRender  = wp.serverSideRender;
	var __                = wp.i18n.__;

	registerBlockType( 'breadcrux/breadcrumbs', {
		edit: function ( props ) {
			var a       = props.attributes;
			var setAttr = props.setAttributes;

			var inspector = el(
				InspectorControls,
				{},
				el(
					PanelBody,
					{ title: __( 'Breadcrumb Settings', 'breadcrux' ), initialOpen: true },
					el( ToggleControl, {
						label: __( 'Show Home', 'breadcrux' ),
						checked: a.showHome,
						onChange: function ( v ) { setAttr( { showHome: v } ); }
					} ),
					el( TextControl, {
						label: __( 'Home Text', 'breadcrux' ),
						value: a.homeText,
						onChange: function ( v ) { setAttr( { homeText: v } ); }
					} ),
					el( ToggleControl, {
						label: __( 'Show Post Type Name', 'breadcrux' ),
						checked: a.showPostType,
						onChange: function ( v ) { setAttr( { showPostType: v } ); }
					} ),
					el( ToggleControl, {
						label: __( 'Show Category / Taxonomy', 'breadcrux' ),
						checked: a.showCategory,
						onChange: function ( v ) { setAttr( { showCategory: v } ); }
					} ),
					a.showCategory ? el( TextControl, {
						label: __( 'Taxonomy Slug (optional)', 'breadcrux' ),
						help: __( 'Leave empty to auto-detect.', 'breadcrux' ),
						value: a.taxonomySlug,
						onChange: function ( v ) { setAttr( { taxonomySlug: v } ); }
					} ) : null,
					el( TextControl, {
						label: __( 'Separator', 'breadcrux' ),
						value: a.separator,
						onChange: function ( v ) { setAttr( { separator: v } ); }
					} )
				)
			);

			var preview = el( ServerSideRender, {
				block: 'breadcrux/breadcrumbs',
				attributes: a
			} );

			return el( Fragment, {}, inspector, el( 'div', useBlockProps(), preview ) );
		},

		// Dynamic block: rendered server-side in PHP.
		save: function () {
			return null;
		}
	} );
} )( window.wp );
