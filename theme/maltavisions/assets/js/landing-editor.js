( function ( wp ) {
	var D = window.mvLandingDefaults || {};
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var ToggleControl = wp.components.ToggleControl;
	var SelectControl = wp.components.SelectControl;
	var Button = wp.components.Button;
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var RawHTML = wp.element.RawHTML;
	var ssr = wp.serverSideRender || {};
	var useServerSideRender = ssr.useServerSideRender || ( ssr.default && ssr.default.useServerSideRender );
	if ( typeof useServerSideRender !== 'function' ) {
		useServerSideRender = function () {
			return { status: 'error', content: '', error: '' };
		};
	}
	var __ = wp.i18n.__;

	function registerLandingBlock( name, edit ) {
		if ( typeof edit !== 'function' || ! wp.blocks || typeof wp.blocks.registerBlockType !== 'function' ) {
			return;
		}
		var current = wp.blocks.getBlockType( name );
		if ( current && current.edit === edit ) {
			return;
		}
		var settings = {
			apiVersion: 3,
			edit: edit,
			save: function () {
				return null;
			},
		};
		if ( current ) {
			[ 'title', 'category', 'icon', 'description', 'keywords', 'attributes', 'supports', 'styles', 'parent', 'ancestor', 'usesContext', 'providesContext' ].forEach( function ( key ) {
				if ( current[ key ] !== undefined ) {
					settings[ key ] = current[ key ];
				}
			} );
			wp.blocks.unregisterBlockType( name );
		}
		wp.blocks.registerBlockType( name, settings );
	}
	window.mvRegisterLandingBlock = registerLandingBlock;

	function shown( attrs, key, fallback ) {
		if ( attrs && Object.prototype.hasOwnProperty.call( attrs, key ) && attrs[ key ] !== undefined && attrs[ key ] !== null ) {
			return attrs[ key ];
		}
		return fallback;
	}

	function shownList( attrs, key, fallback ) {
		if ( attrs && Array.isArray( attrs[ key ] ) ) {
			return attrs[ key ];
		}
		return Array.isArray( fallback ) ? fallback : [];
	}

	function textField( label, value, onChange, area, help ) {
		return el( area ? TextareaControl : TextControl, {
			label: label,
			help: help || '',
			value: value === undefined || value === null ? '' : String( value ),
			onChange: onChange,
			__nextHasNoMarginBottom: true,
		} );
	}

	function linesFrom( value ) {
		var text = Array.isArray( value ) ? value.join( '\n' ) : String( value || '' );
		return text.split( /\r?\n/ ).map( function ( line ) {
			return line.trim();
		} ).filter( Boolean );
	}

	function listEditor( title, items, fields, onChange, blank ) {
		items = Array.isArray( items ) ? items : [];
		function update( index, key, value ) {
			onChange( items.map( function ( item, i ) {
				if ( i !== index ) {
					return item;
				}
				var copy = Object.assign( {}, item );
				copy[ key ] = value;
				return copy;
			} ) );
		}
		function move( index, dir ) {
			var next = items.slice();
			var to = index + dir;
			if ( to < 0 || to >= next.length ) {
				return;
			}
			var swap = next[ to ];
			next[ to ] = next[ index ];
			next[ index ] = swap;
			onChange( next );
		}
		var rows = items.map( function ( item, index ) {
			var heading = item[ fields[ 0 ].key ] || ( __( 'Item', 'maltavisions' ) + ' ' + ( index + 1 ) );
			return el(
				PanelBody,
				{ title: String( heading ), initialOpen: false, key: 'row-' + index },
				fields.map( function ( field ) {
					if ( 'toggle' === field.type ) {
						return el( ToggleControl, {
							key: field.key,
							label: field.label,
							checked: !! item[ field.key ],
							onChange: function ( value ) {
								update( index, field.key, value );
							},
							__nextHasNoMarginBottom: true,
						} );
					}
					if ( 'select' === field.type ) {
						return el( SelectControl, {
							key: field.key,
							label: field.label,
							value: String( item[ field.key ] || '' ),
							options: field.options,
							onChange: function ( value ) {
								update( index, field.key, value );
							},
							__nextHasNoMarginBottom: true,
						} );
					}
					if ( 'lines' === field.type ) {
						return el( 'div', { key: field.key, style: { marginBottom: '12px' } }, textField(
							field.label,
							Array.isArray( item[ field.key ] ) ? item[ field.key ].join( '\n' ) : ( item[ field.key ] || '' ),
							function ( value ) {
								update( index, field.key, linesFrom( value ) );
							},
							true,
							field.help || __( 'One item per line.', 'maltavisions' )
						) );
					}
					if ( 'media' === field.type ) {
						var mediaId = parseInt( item[ field.key ], 10 ) || 0;
						return el( 'div', { key: field.key, style: { display: 'flex', gap: '8px', margin: '8px 0 12px' } },
							el( MediaUpload, {
								onSelect: function ( media ) {
									update( index, field.key, media.id );
								},
								allowedTypes: [ 'image' ],
								value: mediaId || undefined,
								render: function ( obj ) {
									return el( Button, {
										variant: 'secondary',
										onClick: obj.open,
									}, mediaId ? __( 'Replace image', 'maltavisions' ) : __( 'Media Library image', 'maltavisions' ) );
								},
							} ),
							mediaId ? el( Button, {
								variant: 'link',
								isDestructive: true,
								onClick: function () {
									update( index, field.key, 0 );
								},
							}, __( 'Remove', 'maltavisions' ) ) : null
						);
					}
					return el( 'div', { key: field.key, style: { marginBottom: '12px' } }, textField(
						field.label,
						item[ field.key ],
						function ( value ) {
							update( index, field.key, value );
						},
						'tarea' === field.type,
						field.help
					) );
				} ),
				el( 'div', { style: { display: 'flex', gap: '8px', marginTop: '8px' } },
					el( Button, { variant: 'link', disabled: 0 === index, onClick: function () { move( index, -1 ); } }, __( 'Move up', 'maltavisions' ) ),
					el( Button, { variant: 'link', disabled: index === items.length - 1, onClick: function () { move( index, 1 ); } }, __( 'Move down', 'maltavisions' ) ),
					el( Button, {
						variant: 'link',
						isDestructive: true,
						onClick: function () {
							var next = items.slice();
							next.splice( index, 1 );
							onChange( next );
						},
					}, __( 'Remove', 'maltavisions' ) )
				)
			);
		} );
		return el(
			PanelBody,
			{ title: title, initialOpen: false, key: 'list-' + title },
			rows,
			el( Button, {
				variant: 'secondary',
				onClick: function () {
					onChange( items.concat( [ Object.assign( {}, blank ) ] ) );
				},
			}, __( 'Add', 'maltavisions' ) )
		);
	}

	function statusBox( message ) {
		return el( 'div', { className: 'mv-editor-status' }, message );
	}

	function previewBody( view ) {
		if ( ! view || 'idle' === view.status || 'loading' === view.status ) {
			return statusBox( __( 'Loading section…', 'maltavisions' ) );
		}
		if ( 'error' === view.status ) {
			return statusBox( view.error || __( 'Could not preview this section.', 'maltavisions' ) );
		}
		if ( ! view.content ) {
			return statusBox( __( 'This section rendered empty.', 'maltavisions' ) );
		}
		return el( RawHTML, { className: 'mv-editor-html' }, view.content );
	}

	function fieldControl( field, attrs, defaults, set ) {
		var value = shown( attrs, field.key, defaults[ field.key ] );
		if ( 'toggle' === field.type ) {
			return el( ToggleControl, {
				key: field.key,
				label: field.label,
				checked: !! value,
				help: field.help || '',
				onChange: function ( next ) {
					var patch = {};
					patch[ field.key ] = next;
					set( patch );
				},
				__nextHasNoMarginBottom: true,
			} );
		}
		if ( 'lines' === field.type ) {
			return el( 'div', { key: field.key, style: { marginBottom: '12px' } }, textField(
				field.label,
				Array.isArray( value ) ? value.join( '\n' ) : '',
				function ( next ) {
					var patch = {};
					patch[ field.key ] = linesFrom( next );
					set( patch );
				},
				true,
				field.help || __( 'One item per line.', 'maltavisions' )
			) );
		}
		if ( 'form' === field.type ) {
			return el( SelectControl, {
				key: field.key,
				label: field.label,
				help: field.help || '',
				value: String( value || 0 ),
				options: window.mvContactForms || [ { label: __( 'Select a form', 'maltavisions' ), value: '0' } ],
				onChange: function ( next ) {
					var patch = {};
					patch[ field.key ] = parseInt( next, 10 ) || 0;
					set( patch );
				},
				__nextHasNoMarginBottom: true,
			} );
		}
		if ( 'media' === field.type ) {
			var mediaId = parseInt( value, 10 ) || 0;
			return el( 'div', { key: field.key, style: { display: 'flex', gap: '8px', margin: '8px 0 12px' } },
				el( MediaUpload, {
					onSelect: function ( media ) {
						var patch = { imageId: media.id };
						if ( ! attrs.imageAlt && media.alt ) {
							patch.imageAlt = media.alt;
						}
						set( patch );
					},
					allowedTypes: [ 'image' ],
					value: mediaId || undefined,
					render: function ( obj ) {
						return el( Button, { variant: 'secondary', onClick: obj.open }, mediaId ? __( 'Replace image', 'maltavisions' ) : __( 'Media Library image', 'maltavisions' ) );
					},
				} ),
				mediaId ? el( Button, {
					variant: 'link',
					isDestructive: true,
					onClick: function () {
						set( { imageId: 0 } );
					},
				}, __( 'Use theme image', 'maltavisions' ) ) : null
			);
		}
		return el( 'div', { key: field.key, style: { marginBottom: '12px' } }, textField(
			field.label,
			value,
			function ( next ) {
				var patch = {};
				patch[ field.key ] = next;
				set( patch );
			},
			'tarea' === field.type,
			field.help
		) );
	}

	function editSchema( key, panels ) {
		return function ( props ) {
			var blockProps = useBlockProps( { className: 'mv-landing-editor' } );
			var view = useServerSideRender( {
				block: props.name,
				attributes: props.attributes || {},
				httpMethod: 'POST',
			} );
			var defaults = D[ key ] || {};
			var built = panels.map( function ( panel, index ) {
				if ( panel.list && ! ( panel.fields && panel.fields.length ) ) {
					return listEditor(
						panel.title,
						shownList( props.attributes, panel.list.key, defaults[ panel.list.key ] ),
						panel.list.fields,
						function ( next ) {
							var patch = {};
							patch[ panel.list.key ] = next;
							props.setAttributes( patch );
						},
						panel.list.blank
					);
				}
				return el( PanelBody, {
					title: panel.title,
					initialOpen: !! panel.open,
					key: key + '-' + index,
				}, ( panel.fields || [] ).map( function ( field ) {
					return fieldControl( field, props.attributes, defaults, props.setAttributes );
				} ) );
			} );
			return el( Fragment, null, el( InspectorControls, null, built ), el( 'div', blockProps, previewBody( view ) ) );
		};
	}

	var iconOptions = [
		{ label: __( 'Learning', 'maltavisions' ), value: 'lms' },
		{ label: __( 'Design', 'maltavisions' ), value: 'design' },
		{ label: __( 'Care', 'maltavisions' ), value: 'care' },
	];
	var linkStyle = [
		{ label: __( 'Primary', 'maltavisions' ), value: 'primary' },
		{ label: __( 'Ghost', 'maltavisions' ), value: 'ghost' },
	];

	window.mvLandingBlocks = {
		hero: editSchema( 'hero', [
			{
				title: __( 'Headline', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'eyebrow', label: __( 'Eyebrow', 'maltavisions' ) },
					{ key: 'titleLine1', label: __( 'Title line 1', 'maltavisions' ) },
					{ key: 'titleLine2', label: __( 'Title line 2', 'maltavisions' ) },
					{ key: 'lede', label: __( 'Lede', 'maltavisions' ), type: 'tarea' },
					{ key: 'primaryLabel', label: __( 'Primary button', 'maltavisions' ) },
					{ key: 'primaryUrl', label: __( 'Primary URL', 'maltavisions' ) },
					{ key: 'secondaryLabel', label: __( 'Secondary button', 'maltavisions' ) },
					{ key: 'secondaryUrl', label: __( 'Secondary URL', 'maltavisions' ) },
					{ key: 'stageLabel', label: __( 'Showcase label', 'maltavisions' ) },
				],
			},
			{
				title: __( 'Projects', 'maltavisions' ),
				list: {
					title: __( 'Projects', 'maltavisions' ),
					key: 'projects',
					blank: { title: '', kind: 'Client project', role: '', href: '', linkLabel: 'View project', tint: '#211b12', glow: '#b08a3e', glass: '0.72', image: '', imageId: 0, width: 1800, height: 900, alt: '', focus: '50% 50%', start: false },
					fields: [
						{ key: 'title', label: __( 'Title', 'maltavisions' ) },
						{ key: 'kind', label: __( 'Kind', 'maltavisions' ) },
						{ key: 'role', label: __( 'Role', 'maltavisions' ), type: 'tarea' },
						{ key: 'href', label: __( 'Link URL', 'maltavisions' ) },
						{ key: 'linkLabel', label: __( 'Link label', 'maltavisions' ) },
						{ key: 'tint', label: __( 'Panel colour', 'maltavisions' ), help: __( 'Hex, for example #211b12.', 'maltavisions' ) },
						{ key: 'glow', label: __( 'Glow colour', 'maltavisions' ) },
						{ key: 'glass', label: __( 'Glass opacity', 'maltavisions' ), help: __( '0 to 1.', 'maltavisions' ) },
						{ key: 'focus', label: __( 'Image focus', 'maltavisions' ), help: __( 'For example 38% 0%.', 'maltavisions' ) },
						{ key: 'alt', label: __( 'Image alt text', 'maltavisions' ), type: 'tarea' },
						{ key: 'image', label: __( 'Theme image filename', 'maltavisions' ), help: __( 'Used until a Media Library image is chosen.', 'maltavisions' ) },
						{ key: 'imageId', label: __( 'Image', 'maltavisions' ), type: 'media' },
						{ key: 'start', label: __( 'Show this project first', 'maltavisions' ), type: 'toggle' },
					],
				},
			},
		] ),
		services: editSchema( 'services', [
			{
				title: __( 'Intro', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'eyebrow', label: __( 'Eyebrow', 'maltavisions' ) },
					{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
					{ key: 'lede', label: __( 'Intro', 'maltavisions' ), type: 'tarea' },
					{ key: 'prompt', label: __( 'Prompt', 'maltavisions' ) },
				],
			},
			{
				title: __( 'Services', 'maltavisions' ),
				list: {
					title: __( 'Services', 'maltavisions' ),
					key: 'tabs',
					blank: { chip: '', kicker: 'Service', title: '', summary: '', description: '', ctaLabel: '', ctaUrl: '', scopeLabel: 'Typical scope', scope: [], relatedLabel: '', relatedTitle: '', relatedUrl: '', relatedText: '' },
					fields: [
						{ key: 'chip', label: __( 'Tab label', 'maltavisions' ) },
						{ key: 'kicker', label: __( 'Kicker', 'maltavisions' ) },
						{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
						{ key: 'summary', label: __( 'Summary', 'maltavisions' ) },
						{ key: 'description', label: __( 'Description', 'maltavisions' ), type: 'tarea' },
						{ key: 'ctaLabel', label: __( 'Button label', 'maltavisions' ) },
						{ key: 'ctaUrl', label: __( 'Button URL', 'maltavisions' ) },
						{ key: 'scopeLabel', label: __( 'Scope label', 'maltavisions' ) },
						{ key: 'scope', label: __( 'Scope', 'maltavisions' ), type: 'lines' },
						{ key: 'relatedLabel', label: __( 'Related label', 'maltavisions' ), help: __( 'Leave the related title empty to hide that card.', 'maltavisions' ) },
						{ key: 'relatedTitle', label: __( 'Related title', 'maltavisions' ) },
						{ key: 'relatedUrl', label: __( 'Related URL', 'maltavisions' ) },
						{ key: 'relatedText', label: __( 'Related text', 'maltavisions' ), type: 'tarea' },
					],
				},
			},
		] ),
		moreServices: editSchema( 'moreServices', [
			{
				title: __( 'Intro', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'eyebrow', label: __( 'Eyebrow', 'maltavisions' ) },
					{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
					{ key: 'lede', label: __( 'Intro', 'maltavisions' ), type: 'tarea' },
				],
			},
			{
				title: __( 'Services', 'maltavisions' ),
				list: {
					title: __( 'Services', 'maltavisions' ),
					key: 'items',
					blank: { icon: 'lms', title: '', text: '', more: '', url: '' },
					fields: [
						{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
						{ key: 'text', label: __( 'Text', 'maltavisions' ), type: 'tarea' },
						{ key: 'more', label: __( 'Link label', 'maltavisions' ) },
						{ key: 'url', label: __( 'URL', 'maltavisions' ) },
						{ key: 'icon', label: __( 'Icon', 'maltavisions' ), type: 'select', options: iconOptions },
					],
				},
			},
		] ),
		process: editSchema( 'process', [
			{
				title: __( 'Intro', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'eyebrow', label: __( 'Eyebrow', 'maltavisions' ) },
					{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
					{ key: 'lede', label: __( 'Intro', 'maltavisions' ), type: 'tarea' },
				],
			},
			{
				title: __( 'Steps', 'maltavisions' ),
				list: {
					title: __( 'Steps', 'maltavisions' ),
					key: 'steps',
					blank: { verb: '', title: '', text: '', result: '' },
					fields: [
						{ key: 'verb', label: __( 'Verb', 'maltavisions' ) },
						{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
						{ key: 'text', label: __( 'Text', 'maltavisions' ), type: 'tarea' },
						{ key: 'result', label: __( 'You get', 'maltavisions' ) },
					],
				},
			},
			{
				title: __( 'Close', 'maltavisions' ),
				fields: [
					{ key: 'closeLead', label: __( 'Bold line', 'maltavisions' ) },
					{ key: 'closeText', label: __( 'Following text', 'maltavisions' ), type: 'tarea' },
					{ key: 'closeButtonLabel', label: __( 'Button label', 'maltavisions' ) },
					{ key: 'closeButtonUrl', label: __( 'Button URL', 'maltavisions' ) },
					{ key: 'closeEmail', label: __( 'Email', 'maltavisions' ) },
				],
			},
		] ),
		ai: editSchema( 'ai', [
			{
				title: __( 'Intro', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'eyebrow', label: __( 'Eyebrow', 'maltavisions' ) },
					{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
					{ key: 'lede', label: __( 'Intro', 'maltavisions' ), type: 'tarea' },
					{ key: 'kicker', label: __( 'Kicker', 'maltavisions' ) },
					{ key: 'kickerText', label: __( 'Kicker detail', 'maltavisions' ) },
					{ key: 'caseTitle', label: __( 'Case title', 'maltavisions' ) },
					{ key: 'caseText', label: __( 'Case text', 'maltavisions' ), type: 'tarea' },
					{ key: 'rolesLabel', label: __( 'Roles label', 'maltavisions' ) },
					{ key: 'roles', label: __( 'Roles', 'maltavisions' ), type: 'lines' },
					{ key: 'howLabel', label: __( 'Steps label', 'maltavisions' ) },
					{ key: 'ctaLabel', label: __( 'Button label', 'maltavisions' ) },
					{ key: 'ctaUrl', label: __( 'Button URL', 'maltavisions' ) },
					{ key: 'stageTag', label: __( 'Illustration tag', 'maltavisions' ) },
					{ key: 'note', label: __( 'Illustration note', 'maltavisions' ) },
				],
			},
			{
				title: __( 'Steps', 'maltavisions' ),
				list: {
					title: __( 'Steps', 'maltavisions' ),
					key: 'steps',
					blank: { title: '', text: '', stageTitle: '', stageLabel: '' },
					fields: [
						{ key: 'title', label: __( 'Step title', 'maltavisions' ) },
						{ key: 'text', label: __( 'Step text', 'maltavisions' ), type: 'tarea' },
						{ key: 'stageTitle', label: __( 'Stage title', 'maltavisions' ) },
						{ key: 'stageLabel', label: __( 'Stage description', 'maltavisions' ), type: 'tarea', help: __( 'Read by screen readers when this step is selected. The drawings stay as they are.', 'maltavisions' ) },
					],
				},
			},
		] ),
		product: editSchema( 'product', [
			{
				title: __( 'Product', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'eyebrow', label: __( 'Eyebrow', 'maltavisions' ) },
					{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
					{ key: 'lede', label: __( 'Intro', 'maltavisions' ), type: 'tarea' },
					{ key: 'networksLabel', label: __( 'Networks label', 'maltavisions' ) },
					{ key: 'networks', label: __( 'Networks', 'maltavisions' ), type: 'lines' },
					{ key: 'tourLabel', label: __( 'Tour label', 'maltavisions' ) },
					{ key: 'primaryLabel', label: __( 'Primary button', 'maltavisions' ) },
					{ key: 'primaryUrl', label: __( 'Primary URL', 'maltavisions' ) },
					{ key: 'secondaryLabel', label: __( 'Secondary button', 'maltavisions' ) },
					{ key: 'secondaryUrl', label: __( 'Secondary URL', 'maltavisions' ) },
					{ key: 'imageAlt', label: __( 'Image alt text', 'maltavisions' ), type: 'tarea' },
					{ key: 'image', label: __( 'Theme image filename', 'maltavisions' ) },
					{ key: 'imageId', label: __( 'Image', 'maltavisions' ), type: 'media' },
				],
			},
			{
				title: __( 'Features', 'maltavisions' ),
				list: {
					title: __( 'Features', 'maltavisions' ),
					key: 'features',
					blank: { label: '', captionTitle: '', captionText: '', origin: '50% 50%', zoom: '1' },
					fields: [
						{ key: 'label', label: __( 'Button label', 'maltavisions' ) },
						{ key: 'captionTitle', label: __( 'Caption title', 'maltavisions' ) },
						{ key: 'captionText', label: __( 'Caption text', 'maltavisions' ), type: 'tarea' },
						{ key: 'origin', label: __( 'Zoom origin', 'maltavisions' ) },
						{ key: 'zoom', label: __( 'Zoom', 'maltavisions' ) },
					],
				},
			},
		] ),
		faq: editSchema( 'faq', [
			{
				title: __( 'Intro', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'eyebrow', label: __( 'Eyebrow', 'maltavisions' ) },
					{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
					{ key: 'lede', label: __( 'Intro', 'maltavisions' ), type: 'tarea' },
					{ key: 'openFirst', label: __( 'Open the first question', 'maltavisions' ), type: 'toggle' },
				],
			},
			{
				title: __( 'Questions', 'maltavisions' ),
				list: {
					title: __( 'Questions', 'maltavisions' ),
					key: 'items',
					blank: { question: '', answer: '' },
					fields: [
						{ key: 'question', label: __( 'Question', 'maltavisions' ) },
						{ key: 'answer', label: __( 'Answer', 'maltavisions' ), type: 'tarea', help: __( 'HTML is allowed for links. Wrap the answer in <p> tags.', 'maltavisions' ) },
					],
				},
			},
		] ),
		contact: editSchema( 'contact', [
			{
				title: __( 'Contact', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'eyebrow', label: __( 'Eyebrow', 'maltavisions' ) },
					{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
					{ key: 'lede', label: __( 'Intro', 'maltavisions' ), type: 'tarea' },
					{ key: 'email', label: __( 'Email', 'maltavisions' ) },
					{ key: 'formId', label: __( 'Contact Form 7 form', 'maltavisions' ), type: 'form', help: __( 'Create the form from cf7/book-a-call-form.txt, then pick it here.', 'maltavisions' ) },
				],
			},
		] ),
		header: editSchema( 'header', [
			{
				title: __( 'Header', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'ctaLabel', label: __( 'Button label', 'maltavisions' ) },
					{ key: 'ctaUrl', label: __( 'Button URL', 'maltavisions' ), help: __( 'Leave blank to use the Contact page.', 'maltavisions' ) },
					{ key: 'email', label: __( 'Email', 'maltavisions' ) },
					{ key: 'menuNote', label: __( 'Menu note', 'maltavisions' ) },
				],
			},
		] ),
		footer: editSchema( 'footer', [
			{
				title: __( 'Footer', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'lead', label: __( 'Lead', 'maltavisions' ) },
					{ key: 'email', label: __( 'Email', 'maltavisions' ) },
					{ key: 'blurb', label: __( 'Description', 'maltavisions' ), type: 'tarea' },
					{ key: 'logoUrl', label: __( 'Logo URL', 'maltavisions' ) },
					{ key: 'backLabel', label: __( 'Back link label', 'maltavisions' ) },
					{ key: 'backUrl', label: __( 'Back link URL', 'maltavisions' ) },
				],
			},
			{
				title: __( 'Navigate', 'maltavisions' ),
				list: {
					title: __( 'Navigate', 'maltavisions' ),
					key: 'navigate',
					blank: { title: '', url: '' },
					fields: [
						{ key: 'title', label: __( 'Label', 'maltavisions' ) },
						{ key: 'url', label: __( 'URL', 'maltavisions' ) },
					],
				},
			},
			{
				title: __( 'Legal', 'maltavisions' ),
				list: {
					title: __( 'Legal', 'maltavisions' ),
					key: 'legal',
					blank: { title: '', url: '' },
					fields: [
						{ key: 'title', label: __( 'Label', 'maltavisions' ) },
						{ key: 'url', label: __( 'URL', 'maltavisions' ) },
					],
				},
			},
		] ),
		footerInner: editSchema( 'footerInner', [
			{
				title: __( 'Footer', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'lead', label: __( 'Lead', 'maltavisions' ) },
					{ key: 'email', label: __( 'Email', 'maltavisions' ) },
					{ key: 'blurb', label: __( 'Description', 'maltavisions' ), type: 'tarea' },
					{ key: 'backLabel', label: __( 'Back link label', 'maltavisions' ) },
					{ key: 'backUrl', label: __( 'Back link URL', 'maltavisions' ) },
				],
			},
		] ),
		notFound: editSchema( 'notFound', [
			{
				title: __( '404', 'maltavisions' ),
				open: true,
				fields: [
					{ key: 'code', label: __( 'Code', 'maltavisions' ) },
					{ key: 'codeLabel', label: __( 'Code label', 'maltavisions' ) },
					{ key: 'title', label: __( 'Heading', 'maltavisions' ) },
					{ key: 'text', label: __( 'Text', 'maltavisions' ), type: 'tarea' },
					{ key: 'hint', label: __( 'Hint', 'maltavisions' ) },
				],
			},
			{
				title: __( 'Links', 'maltavisions' ),
				list: {
					title: __( 'Links', 'maltavisions' ),
					key: 'links',
					blank: { label: '', url: '/', style: 'ghost' },
					fields: [
						{ key: 'label', label: __( 'Label', 'maltavisions' ) },
						{ key: 'url', label: __( 'URL', 'maltavisions' ), help: __( 'A path such as /portfolios/ or a full URL.', 'maltavisions' ) },
						{ key: 'style', label: __( 'Style', 'maltavisions' ), type: 'select', options: linkStyle },
					],
				},
			},
		] ),
	};
} )( window.wp );
