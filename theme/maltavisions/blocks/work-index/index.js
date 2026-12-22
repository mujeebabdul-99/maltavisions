( function ( wp ) {
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var SelectControl = wp.components.SelectControl;
	var Button = wp.components.Button;
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useState = wp.element.useState;
	var ServerSideRender = wp.serverSideRender;
	var __ = wp.i18n.__;

	var typeOptions = [
		{ label: __( 'Website', 'maltavisions' ), value: 'website' },
		{ label: __( 'Plugin', 'maltavisions' ), value: 'plugin' },
	];

	function blankProject() {
		return {
			title: __( 'New project', 'maltavisions' ),
			group: 'website',
			kind: __( 'Website', 'maltavisions' ),
			imageId: 0,
			image: '',
			alt: '',
			role: '',
			content: '',
			site: '',
			tags: '',
			focus: '50% 0%',
		};
	}

	function field( label, value, onChange, area, help ) {
		return el( area ? TextareaControl : TextControl, {
			label: label,
			help: help || '',
			value: value === undefined || value === null ? '' : String( value ),
			onChange: onChange,
			__nextHasNoMarginBottom: true,
		} );
	}

	function ProjectPanel( props ) {
		var items = Array.isArray( props.items ) ? props.items : [];
		var onChange = props.onChange;
		var picked = useState( 0 );
		var selected = picked[ 0 ];
		var setSelected = picked[ 1 ];
		var index = items.length ? Math.min( Math.max( 0, selected ), items.length - 1 ) : 0;
		var item = items[ index ] || blankProject();
		var mediaId = parseInt( item.imageId, 10 ) || 0;

		function update( patch ) {
			onChange( items.map( function ( row, i ) {
				return i === index ? Object.assign( {}, row, patch ) : row;
			} ) );
		}

		function move( dir ) {
			var to = index + dir;
			if ( to < 0 || to >= items.length ) {
				return;
			}
			var next = items.slice();
			var swap = next[ to ];
			next[ to ] = next[ index ];
			next[ index ] = swap;
			onChange( next );
			setSelected( to );
		}

		var chooser = items.length ? el( SelectControl, {
			label: __( 'Project', 'maltavisions' ),
			value: String( index ),
			options: items.map( function ( row, i ) {
				return {
					label: ( i + 1 ) + '. ' + ( row.title || __( 'Untitled', 'maltavisions' ) ),
					value: String( i ),
				};
			} ),
			onChange: function ( value ) {
				setSelected( parseInt( value, 10 ) || 0 );
			},
			__nextHasNoMarginBottom: true,
		} ) : el( 'p', { style: { marginTop: 0 } }, __( 'No projects yet.', 'maltavisions' ) );

		var fields = items.length ? el(
			Fragment,
			null,
			field( __( 'Title', 'maltavisions' ), item.title, function ( value ) {
				update( { title: value } );
			} ),
			el( SelectControl, {
				label: __( 'Type', 'maltavisions' ),
				value: item.group === 'plugin' ? 'plugin' : 'website',
				options: typeOptions,
				onChange: function ( value ) {
					update( {
						group: value,
						kind: value === 'plugin' ? __( 'Plugin', 'maltavisions' ) : __( 'Website', 'maltavisions' ),
					} );
				},
				__nextHasNoMarginBottom: true,
			} ),
			field( __( 'Label', 'maltavisions' ), item.kind, function ( value ) {
				update( { kind: value } );
			}, false, __( 'Shown above the title, for example Website or Plugin.', 'maltavisions' ) ),
			item.image ? el( 'img', {
				src: item.image,
				alt: '',
				style: { display: 'block', width: '100%', height: '120px', objectFit: 'cover', borderRadius: '8px', margin: '4px 0 8px' },
			} ) : null,
			el( 'div', { style: { display: 'flex', gap: '8px', margin: '0 0 12px' } },
				el( MediaUpload, {
					onSelect: function ( media ) {
						update( {
							imageId: media.id || 0,
							image: media.url || ( media.sizes && media.sizes.full && media.sizes.full.url ) || '',
							alt: item.alt || media.alt || '',
						} );
					},
					allowedTypes: [ 'image' ],
					value: mediaId || undefined,
					render: function ( obj ) {
						return el( Button, {
							variant: 'secondary',
							onClick: obj.open,
						}, mediaId || item.image ? __( 'Replace image', 'maltavisions' ) : __( 'Select image', 'maltavisions' ) );
					},
				} ),
				( mediaId || item.image ) ? el( Button, {
					variant: 'link',
					isDestructive: true,
					onClick: function () {
						update( { imageId: 0, image: '' } );
					},
				}, __( 'Remove image', 'maltavisions' ) ) : null
			),
			field( __( 'Image description', 'maltavisions' ), item.alt, function ( value ) {
				update( { alt: value } );
			}, false, __( 'Used as the image alt text.', 'maltavisions' ) ),
			field( __( 'Short description', 'maltavisions' ), item.role, function ( value ) {
				update( { role: value } );
			}, true, __( 'Shown under the title on the card.', 'maltavisions' ) ),
			el( TextareaControl, {
				label: __( 'Project text', 'maltavisions' ),
				help: __( 'Shown in the popup. Leave a blank line between paragraphs.', 'maltavisions' ),
				value: item.content === undefined || item.content === null ? '' : String( item.content ),
				rows: 8,
				onChange: function ( value ) {
					update( { content: value } );
				},
				__nextHasNoMarginBottom: true,
			} ),
			field( __( 'Tags', 'maltavisions' ), item.tags, function ( value ) {
				update( { tags: value } );
			}, true, __( 'One tag per line. Shown on the card.', 'maltavisions' ) ),
			field( __( 'Visit the site URL', 'maltavisions' ), item.site, function ( value ) {
				update( { site: value } );
			}, false, __( 'Opens in a new tab from the popup. Leave blank to hide the link.', 'maltavisions' ) ),
			el( 'div', { style: { display: 'flex', flexWrap: 'wrap', gap: '8px', marginTop: '4px' } },
				el( Button, { variant: 'secondary', disabled: 0 === index, onClick: function () { move( -1 ); } }, __( 'Move up', 'maltavisions' ) ),
				el( Button, { variant: 'secondary', disabled: index === items.length - 1, onClick: function () { move( 1 ); } }, __( 'Move down', 'maltavisions' ) ),
				el( Button, {
					variant: 'link',
					isDestructive: true,
					onClick: function () {
						var next = items.slice();
						next.splice( index, 1 );
						onChange( next );
						setSelected( Math.max( 0, index - 1 ) );
					},
				}, __( 'Remove', 'maltavisions' ) )
			)
		) : null;

		return el(
			PanelBody,
			{ title: __( 'Projects', 'maltavisions' ), initialOpen: true },
			el( 'p', { style: { marginTop: 0, color: '#646970' } }, __( 'Choose a project to change its image, text, type and link. Update the page to save.', 'maltavisions' ) ),
			chooser,
			fields,
			el( Button, {
				variant: 'primary',
				style: { marginTop: '12px' },
				onClick: function () {
					onChange( items.concat( [ blankProject() ] ) );
					setSelected( items.length );
				},
			}, __( 'Add project', 'maltavisions' ) )
		);
	}

	registerBlockType( 'mv/work-index', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'mv-work-index-editor' } );
			var saved = !! attributes.customProjects;
			var projects = saved ? ( attributes.projects || [] ) : ( window.mvWorkProjects || [] );

			function commit( next ) {
				setAttributes( { customProjects: true, projects: next } );
			}

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Work intro', 'maltavisions' ), initialOpen: false },
						field( __( 'Eyebrow', 'maltavisions' ), attributes.eyebrow, function ( value ) {
							setAttributes( { eyebrow: value } );
						} ),
						field( __( 'Title (before emphasis)', 'maltavisions' ), attributes.titleBefore, function ( value ) {
							setAttributes( { titleBefore: value } );
						} ),
						field( __( 'Title emphasis', 'maltavisions' ), attributes.titleEm, function ( value ) {
							setAttributes( { titleEm: value } );
						} ),
						field( __( 'Lede', 'maltavisions' ), attributes.lede, function ( value ) {
							setAttributes( { lede: value } );
						}, true ),
						field( __( 'Note', 'maltavisions' ), attributes.note, function ( value ) {
							setAttributes( { note: value } );
						}, true ),
						field( __( 'Note link label', 'maltavisions' ), attributes.noteLinkLabel, function ( value ) {
							setAttributes( { noteLinkLabel: value } );
						} ),
						field( __( 'Note link URL', 'maltavisions' ), attributes.noteLinkUrl, function ( value ) {
							setAttributes( { noteLinkUrl: value } );
						} )
					),
					el( ProjectPanel, { items: projects, onChange: commit } )
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'mv/work-index',
						attributes: saved ? attributes : Object.assign( {}, attributes, { projects: [] } ),
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
