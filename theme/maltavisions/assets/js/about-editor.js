( function ( wp ) {
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var ToggleControl = wp.components.ToggleControl;
	var Button = wp.components.Button;
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var ServerSideRender = wp.serverSideRender;
	if ( ServerSideRender && ServerSideRender.default ) {
		ServerSideRender = ServerSideRender.default;
	}
	var __ = wp.i18n.__;

	function textField( label, value, onChange, area, help ) {
		var Control = area ? TextareaControl : TextControl;
		return el( Control, {
			label: label,
			help: help || '',
			value: value || '',
			onChange: onChange,
			__nextHasNoMarginBottom: true,
		} );
	}

	function listEditor( title, items, fields, onChange, blank ) {
		items = Array.isArray( items ) ? items : [];
		var dragFrom = null;
		var rows = items.map( function ( item, index ) {
			var heading = item[ fields[ 0 ].key ] || __( 'Item', 'maltavisions' ) + ' ' + ( index + 1 );
			return el(
				'div',
				{
					key: 'row-' + index,
					className: 'mv-sort-row',
					style: { display: 'flex', alignItems: 'flex-start', gap: '4px' },
					onDragOver: function ( event ) {
						event.preventDefault();
						event.currentTarget.style.boxShadow = 'inset 0 2px 0 #3858e9';
					},
					onDragLeave: function ( event ) {
						event.currentTarget.style.boxShadow = '';
					},
					onDrop: function ( event ) {
						event.preventDefault();
						event.currentTarget.style.boxShadow = '';
						var from = dragFrom;
						var raw = event.dataTransfer.getData( 'text/plain' );
						if ( ( from === null || from === undefined ) && raw !== '' ) {
							from = parseInt( raw, 10 );
						}
						reorder( from, index );
						dragFrom = null;
					},
				},
				el( 'button', {
					type: 'button',
					className: 'mv-sort-handle dashicons dashicons-move',
					draggable: true,
					'aria-label': __( 'Drag to change position', 'maltavisions' ),
					title: __( 'Drag to change position', 'maltavisions' ),
					style: {
						flex: '0 0 auto',
						width: '28px',
						height: '28px',
						marginTop: '10px',
						padding: 0,
						border: '1px solid #dcdcde',
						borderRadius: '2px',
						background: '#fff',
						color: '#50575e',
						cursor: 'grab',
						fontSize: '18px',
						lineHeight: '28px',
					},
					onDragStart: function ( event ) {
						dragFrom = index;
						event.dataTransfer.setData( 'text/plain', String( index ) );
						event.dataTransfer.effectAllowed = 'move';
					},
					onDragEnd: function () {
						dragFrom = null;
					},
				} ),
				el(
					'div',
					{ style: { flex: '1 1 auto', minWidth: 0 } },
					el(
						PanelBody,
						{ title: heading, initialOpen: false },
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
							if ( 'media' === field.type ) {
								var mediaId = parseInt( item[ field.key ], 10 ) || 0;
								return el( 'div', {
									key: field.key,
									style: { display: 'flex', flexWrap: 'wrap', gap: '8px', alignItems: 'center', margin: '8px 0 12px' },
								},
									field.label ? el( 'span', {
										style: { flex: '1 1 100%', fontSize: '11px', fontWeight: 500, textTransform: 'uppercase', color: '#1e1e1e' },
									}, field.label ) : null,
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
											}, mediaId ? __( 'Replace photo', 'maltavisions' ) : __( 'Select photo', 'maltavisions' ) );
										},
									} ),
									mediaId ? el( Button, {
										variant: 'link',
										isDestructive: true,
										onClick: function () {
											update( index, field.key, 0 );
										},
									}, __( 'Clear photo', 'maltavisions' ) ) : null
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
							el( Button, {
								variant: 'link',
								disabled: 0 === index,
								onClick: function () {
									move( index, -1 );
								},
							}, __( 'Move up', 'maltavisions' ) ),
							el( Button, {
								variant: 'link',
								disabled: index === items.length - 1,
								onClick: function () {
									move( index, 1 );
								},
							}, __( 'Move down', 'maltavisions' ) ),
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
					)
				)
			);
		} );

		function update( index, key, value ) {
			var next = items.map( function ( item, i ) {
				if ( i !== index ) {
					return item;
				}
				var copy = Object.assign( {}, item );
				copy[ key ] = value;
				return copy;
			} );
			onChange( next );
		}

		function move( index, dir ) {
			reorder( index, index + dir );
		}

		function reorder( from, to ) {
			if ( from === null || from === to || from < 0 || to < 0 || from >= items.length || to >= items.length ) {
				return;
			}
			var next = items.slice();
			var moved = next.splice( from, 1 )[ 0 ];
			next.splice( to, 0, moved );
			onChange( next );
		}

		return el(
			PanelBody,
			{ title: title, initialOpen: false },
			rows,
			el( Button, {
				variant: 'secondary',
				onClick: function () {
					onChange( items.concat( [ Object.assign( {}, blank ) ] ) );
				},
			}, __( 'Add', 'maltavisions' ) )
		);
	}

	function preview( props ) {
		var blockProps = useBlockProps( { className: 'ab mv-about-editor' } );
		return el(
			'div',
			blockProps,
			el( ServerSideRender, {
				block: props.name,
				attributes: props.attributes,
				httpMethod: 'POST',
			} )
		);
	}

	function frame( props, panels ) {
		return el(
			Fragment,
			null,
			el( InspectorControls, null, panels ),
			preview( props )
		);
	}

	window.mvAboutBlocks = {
		hero: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return frame( props, [
				el( PanelBody, { title: __( 'Hero', 'maltavisions' ), initialOpen: true, key: 'hero' },
					textField( __( 'Eyebrow', 'maltavisions' ), a.eyebrow, function ( v ) { set( { eyebrow: v } ); } ),
					textField( __( 'Title', 'maltavisions' ), a.titleBefore, function ( v ) { set( { titleBefore: v } ); } ),
					textField( __( 'Coral emphasis', 'maltavisions' ), a.titleEm, function ( v ) { set( { titleEm: v } ); } ),
					textField( __( 'Lede', 'maltavisions' ), a.lede, function ( v ) { set( { lede: v } ); }, true )
				),
				listEditor(
					__( 'At a glance', 'maltavisions' ),
					a.glance,
					[
						{ key: 'value', label: __( 'Figure', 'maltavisions' ) },
						{ key: 'label', label: __( 'Label', 'maltavisions' ) },
						{ key: 'placeholder', label: __( 'Show as a placeholder', 'maltavisions' ), type: 'toggle' },
					],
					function ( glance ) { set( { glance: glance } ); },
					{ value: '', label: '', placeholder: false }
				),
			] );
		},
		statement: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return frame( props, el( PanelBody, { title: __( 'Statement', 'maltavisions' ), initialOpen: true },
				textField( __( 'Eyebrow', 'maltavisions' ), a.eyebrow, function ( v ) { set( { eyebrow: v } ); } ),
				textField(
					__( 'Statement', 'maltavisions' ),
					a.statement,
					function ( v ) { set( { statement: v } ); },
					true,
					__( 'Wrap the dark words in <strong> tags.', 'maltavisions' )
				)
			) );
		},
		principles: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return frame( props, [
				el( PanelBody, { title: __( 'Intro', 'maltavisions' ), initialOpen: true, key: 'intro' },
					textField( __( 'Eyebrow', 'maltavisions' ), a.eyebrow, function ( v ) { set( { eyebrow: v } ); } ),
					textField( __( 'Heading', 'maltavisions' ), a.title, function ( v ) { set( { title: v } ); } ),
					textField( __( 'Intro', 'maltavisions' ), a.intro, function ( v ) { set( { intro: v } ); }, true )
				),
				listEditor(
					__( 'Rules', 'maltavisions' ),
					a.rules,
					[
						{ key: 'title', label: __( 'Title', 'maltavisions' ) },
						{ key: 'text', label: __( 'Text', 'maltavisions' ), type: 'tarea' },
					],
					function ( rules ) { set( { rules: rules } ); },
					{ title: '', text: '' }
				),
			] );
		},
		founder: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return frame( props, el( PanelBody, { title: __( 'Founder', 'maltavisions' ), initialOpen: true },
				textField( __( 'Eyebrow', 'maltavisions' ), a.eyebrow, function ( v ) { set( { eyebrow: v } ); } ),
				textField( __( 'Note', 'maltavisions' ), a.note, function ( v ) { set( { note: v } ); }, true ),
				el( ToggleControl, {
					label: __( 'Note is still a placeholder', 'maltavisions' ),
					checked: a.notePlaceholder !== false,
					onChange: function ( v ) { set( { notePlaceholder: v } ); },
					__nextHasNoMarginBottom: true,
				} ),
				textField( __( 'Name', 'maltavisions' ), a.name, function ( v ) { set( { name: v } ); } ),
				textField( __( 'Role', 'maltavisions' ), a.role, function ( v ) { set( { role: v } ); } ),
				textField( __( 'Initials', 'maltavisions' ), a.initials, function ( v ) { set( { initials: v } ); } ),
				textField( __( 'Portrait caption', 'maltavisions' ), a.portraitCaption, function ( v ) { set( { portraitCaption: v } ); } ),
				textField( __( 'Portrait alt text', 'maltavisions' ), a.imageAlt, function ( v ) { set( { imageAlt: v } ); } ),
				el( 'div', { style: { display: 'flex', gap: '8px', margin: '12px 0' } },
					el( MediaUpload, {
						onSelect: function ( media ) {
							set( { imageId: media.id, imageAlt: a.imageAlt || media.alt || '' } );
						},
						allowedTypes: [ 'image' ],
						value: a.imageId || undefined,
						render: function ( obj ) {
							return el( Button, { variant: 'secondary', onClick: obj.open }, a.imageId ? __( 'Replace portrait', 'maltavisions' ) : __( 'Select portrait', 'maltavisions' ) );
						},
					} ),
					a.imageId ? el( Button, {
						variant: 'link',
						isDestructive: true,
						onClick: function () { set( { imageId: 0 } ); },
					}, __( 'Remove', 'maltavisions' ) ) : null
				),
				textField( __( 'LinkedIn label', 'maltavisions' ), a.linkedinLabel, function ( v ) { set( { linkedinLabel: v } ); } ),
				textField( __( 'LinkedIn URL', 'maltavisions' ), a.linkedinUrl, function ( v ) { set( { linkedinUrl: v } ); } )
			) );
		},
		team: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return frame( props, [
				el( PanelBody, { title: __( 'Intro', 'maltavisions' ), initialOpen: true, key: 'intro' },
					textField( __( 'Eyebrow', 'maltavisions' ), a.eyebrow, function ( v ) { set( { eyebrow: v } ); } )
				),
				listEditor(
					__( 'People', 'maltavisions' ),
					a.members,
					[
						{ key: 'name', label: __( 'Name', 'maltavisions' ) },
						{ key: 'role', label: __( 'Role', 'maltavisions' ) },
						{ key: 'initials', label: __( 'Initials', 'maltavisions' ) },
						{ key: 'imageId', label: __( 'Photo', 'maltavisions' ), type: 'media' },
						{
							key: 'image',
							label: __( 'Theme photo filename', 'maltavisions' ),
							help: __( 'Used when no Media Library photo is selected. File lives in assets/images/about/.', 'maltavisions' ),
						},
					],
					function ( members ) { set( { members: members } ); },
					{ name: '', role: '', initials: '', image: '', imageId: 0 }
				),
			] );
		},
		clients: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return frame( props, [
				el( PanelBody, { title: __( 'Intro', 'maltavisions' ), initialOpen: true, key: 'intro' },
					textField( __( 'Eyebrow', 'maltavisions' ), a.eyebrow, function ( v ) { set( { eyebrow: v } ); } ),
					textField( __( 'Button label', 'maltavisions' ), a.buttonLabel, function ( v ) { set( { buttonLabel: v } ); } ),
					textField(
						__( 'Button URL', 'maltavisions' ),
						a.buttonUrl,
						function ( v ) { set( { buttonUrl: v } ); },
						false,
						__( 'Leave blank to link to the Work page.', 'maltavisions' )
					)
				),
				listEditor(
					__( 'Clients', 'maltavisions' ),
					a.clients,
					[
						{ key: 'name', label: __( 'Name', 'maltavisions' ) },
						{ key: 'url', label: __( 'URL', 'maltavisions' ) },
					],
					function ( clients ) { set( { clients: clients } ); },
					{ name: '', url: '' }
				),
			] );
		},
	};
} )( window.wp );
