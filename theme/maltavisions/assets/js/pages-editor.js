( function ( wp ) {
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var ToggleControl = wp.components.ToggleControl;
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

	function registerPageBlock( name, edit ) {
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
	window.mvRegisterPageBlock = registerPageBlock;

	function textField( label, value, onChange, area, help ) {
		return el( area ? TextareaControl : TextControl, {
			label: label,
			help: help || '',
			value: value === undefined || value === null ? '' : String( value ),
			onChange: onChange,
			__nextHasNoMarginBottom: true,
		} );
	}

	function linesToText( rows, field ) {
		rows = Array.isArray( rows ) ? rows : [];
		return rows.map( function ( row ) {
			if ( field.pair ) {
				return ( row[ field.left ] || '' ) + ' | ' + ( row[ field.right ] || '' );
			}
			return String( row || '' );
		} ).join( '\n' );
	}

	function textToLines( value, field ) {
		return String( value || '' ).split( '\n' ).map( function ( line ) {
			line = line.trim();
			if ( ! line ) {
				return null;
			}
			if ( ! field.pair ) {
				return line;
			}
			var bits = line.split( '|' );
			var left = ( bits[ 0 ] || '' ).trim();
			var right = bits.slice( 1 ).join( '|' ).trim();
			var obj = {};
			obj[ field.left ] = left;
			obj[ field.right ] = right;
			if ( field.placeholder ) {
				obj.placeholder = ! right || '[' === left.charAt( 0 );
			}
			return obj;
		} ).filter( Boolean );
	}

	function listEditor( title, items, fields, onChange, blank ) {
		items = Array.isArray( items ) ? items : [];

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
			var heading = item[ fields[ 0 ].key ] || __( 'Item', 'maltavisions' ) + ' ' + ( index + 1 );
			return el(
				PanelBody,
				{ title: heading, initialOpen: false, key: 'row-' + index },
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
					if ( 'lines' === field.type ) {
						return el( TextareaControl, {
							key: field.key,
							label: field.label,
							help: field.help || '',
							value: linesToText( item[ field.key ], field ),
							onChange: function ( value ) {
								update( index, field.key, textToLines( value, field ) );
							},
							__nextHasNoMarginBottom: true,
						} );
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

	function frame( props, panels ) {
		var blockProps = useBlockProps( { className: 'mv-landing-editor' } );
		var view = useServerSideRender( {
			block: props.name,
			attributes: props.attributes || {},
			httpMethod: 'POST',
		} );
		return el(
			Fragment,
			null,
			el( InspectorControls, null, panels ),
			el( 'div', blockProps, previewBody( view ) )
		);
	}

	function linesPanel( title, items, onChange, help ) {
		return el( PanelBody, { title: title, initialOpen: false },
			el( TextareaControl, {
				label: title,
				help: help || __( 'One item per line.', 'maltavisions' ),
				value: ( Array.isArray( items ) ? items : [] ).join( '\n' ),
				onChange: function ( value ) {
					onChange( textToLines( value, {} ) );
				},
				__nextHasNoMarginBottom: true,
			} )
		);
	}

	window.mvPageBlocks = {
		servicesHero: function ( props ) {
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
					__( 'Jump links', 'maltavisions' ),
					a.jumps,
					[
						{ key: 'num', label: __( 'Number', 'maltavisions' ) },
						{ key: 'label', label: __( 'Label', 'maltavisions' ) },
						{ key: 'href', label: __( 'URL', 'maltavisions' ) },
					],
					function ( jumps ) { set( { jumps: jumps } ); },
					{ num: '', label: '', href: '#sv-pillars' }
				),
			] );
		},
		servicesPillars: function ( props ) {
			var a = props.attributes;
			return frame( props, listEditor(
				__( 'Pillars', 'maltavisions' ),
				a.pillars,
				[
					{ key: 'name', label: __( 'Name', 'maltavisions' ) },
					{ key: 'id', label: __( 'Panel id', 'maltavisions' ), help: __( 'Used in the panel id, for example wp.', 'maltavisions' ) },
					{ key: 'heading', label: __( 'Heading', 'maltavisions' ) },
					{ key: 'summary', label: __( 'Summary', 'maltavisions' ), type: 'tarea' },
					{ key: 'proofLabel', label: __( 'Proof label', 'maltavisions' ) },
					{ key: 'proof', label: __( 'Proof links', 'maltavisions' ), type: 'lines', pair: true, left: 'label', right: 'url', placeholder: true, help: __( 'One per line: Label | URL. Leave the URL blank for a placeholder.', 'maltavisions' ) },
					{ key: 'cta', label: __( 'Button label', 'maltavisions' ) },
					{ key: 'ctaUrl', label: __( 'Button URL', 'maltavisions' ) },
					{ key: 'items', label: __( 'Included items', 'maltavisions' ), type: 'lines', pair: true, left: 'title', right: 'text', help: __( 'One per line: Title | description.', 'maltavisions' ) },
				],
				function ( pillars ) { props.setAttributes( { pillars: pillars } ); },
				{ id: '', name: '', heading: '', summary: '', proofLabel: 'Seen in', proof: [], cta: '', ctaUrl: '/contact/', items: [] }
			) );
		},
		waysToWork: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return frame( props, [
				el( PanelBody, { title: __( 'Intro', 'maltavisions' ), initialOpen: true, key: 'intro' },
					textField( __( 'Eyebrow', 'maltavisions' ), a.eyebrow, function ( v ) { set( { eyebrow: v } ); } ),
					textField( __( 'Heading', 'maltavisions' ), a.title, function ( v ) { set( { title: v } ); } ),
					textField( __( 'Intro', 'maltavisions' ), a.intro, function ( v ) { set( { intro: v } ); }, true )
				),
				listEditor(
					__( 'Ways', 'maltavisions' ),
					a.ways,
					[
						{ key: 'for', label: __( 'For', 'maltavisions' ) },
						{ key: 'title', label: __( 'Title', 'maltavisions' ) },
						{ key: 'text', label: __( 'Text', 'maltavisions' ), type: 'tarea' },
						{ key: 'points', label: __( 'Points', 'maltavisions' ), type: 'lines', help: __( 'One point per line.', 'maltavisions' ) },
						{ key: 'cta', label: __( 'Button label', 'maltavisions' ) },
						{ key: 'ctaUrl', label: __( 'Button URL', 'maltavisions' ) },
					],
					function ( ways ) { set( { ways: ways } ); },
					{ for: '', title: '', text: '', points: [], cta: '', ctaUrl: '/contact/' }
				),
			] );
		},
		contactHero: function ( props ) {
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
					__( 'Ways in', 'maltavisions' ),
					a.ways,
					[
						{ key: 'title', label: __( 'Title', 'maltavisions' ) },
						{ key: 'icon', label: __( 'Icon', 'maltavisions' ), help: __( 'calendar, mail, or tool.', 'maltavisions' ) },
						{ key: 'text', label: __( 'Text', 'maltavisions' ), type: 'tarea' },
						{ key: 'href', label: __( 'URL', 'maltavisions' ) },
					],
					function ( ways ) { set( { ways: ways } ); },
					{ icon: 'calendar', title: '', text: '', href: '' }
				),
			] );
		},
		nextSteps: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return frame( props, [
				el( PanelBody, { title: __( 'Intro', 'maltavisions' ), initialOpen: true, key: 'intro' },
					textField( __( 'Eyebrow', 'maltavisions' ), a.eyebrow, function ( v ) { set( { eyebrow: v } ); } ),
					textField( __( 'Heading', 'maltavisions' ), a.title, function ( v ) { set( { title: v } ); } ),
					textField( __( 'Intro', 'maltavisions' ), a.intro, function ( v ) { set( { intro: v } ); }, true )
				),
				listEditor(
					__( 'Steps', 'maltavisions' ),
					a.steps,
					[
						{ key: 'title', label: __( 'Title', 'maltavisions' ) },
						{ key: 'when', label: __( 'Step label', 'maltavisions' ) },
						{ key: 'text', label: __( 'Text', 'maltavisions' ), type: 'tarea' },
					],
					function ( steps ) { set( { steps: steps } ); },
					{ when: '', title: '', text: '' }
				),
			] );
		},
		pluginPricing: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return frame( props, [
				el( PanelBody, { title: __( 'Hero', 'maltavisions' ), initialOpen: true, key: 'hero' },
					textField( __( 'Eyebrow', 'maltavisions' ), a.eyebrow, function ( v ) { set( { eyebrow: v } ); } ),
					textField( __( 'Title', 'maltavisions' ), a.titleBefore, function ( v ) { set( { titleBefore: v } ); } ),
					textField( __( 'Coral emphasis', 'maltavisions' ), a.titleEm, function ( v ) { set( { titleEm: v } ); } ),
					textField( __( 'Lede', 'maltavisions' ), a.lede, function ( v ) { set( { lede: v } ); }, true )
				),
				el( PanelBody, { title: __( 'Plans', 'maltavisions' ), initialOpen: false, key: 'plans' },
					textField( __( 'Eyebrow', 'maltavisions' ), a.planEyebrow, function ( v ) { set( { planEyebrow: v } ); } ),
					textField( __( 'Heading', 'maltavisions' ), a.planTitle, function ( v ) { set( { planTitle: v } ); } ),
					textField( __( 'Intro', 'maltavisions' ), a.planIntro, function ( v ) { set( { planIntro: v } ); }, true ),
					textField( __( 'Annual saving label', 'maltavisions' ), a.saveLabel, function ( v ) { set( { saveLabel: v } ); } ),
					textField( __( 'Default billing', 'maltavisions' ), a.defaultBilling, function ( v ) { set( { defaultBilling: v } ); }, false, __( 'monthly, annually, or lifetime.', 'maltavisions' ) ),
					textField( __( 'Default sites', 'maltavisions' ), a.defaultSites, function ( v ) { set( { defaultSites: v } ); } ),
					textField( __( 'Free plan name', 'maltavisions' ), a.freeName, function ( v ) { set( { freeName: v } ); } ),
					textField( __( 'Free button', 'maltavisions' ), a.freeCta, function ( v ) { set( { freeCta: v } ); } ),
					textField( __( 'Free button URL', 'maltavisions' ), a.freeUrl, function ( v ) { set( { freeUrl: v } ); }, false, __( 'Leave blank until the download link is ready.', 'maltavisions' ) ),
					textField( __( 'Paid plan name', 'maltavisions' ), a.proName, function ( v ) { set( { proName: v } ); } ),
					textField( __( 'Badge', 'maltavisions' ), a.proBadge, function ( v ) { set( { proBadge: v } ); } ),
					textField( __( 'Paid button', 'maltavisions' ), a.proCta, function ( v ) { set( { proCta: v } ); } ),
					textField( __( 'Paid button URL', 'maltavisions' ), a.proUrl, function ( v ) { set( { proUrl: v } ); }, false, __( 'Leave blank until the checkout link is ready.', 'maltavisions' ) )
				),
				linesPanel( __( 'Free features', 'maltavisions' ), a.freeFeatures, function ( freeFeatures ) { set( { freeFeatures: freeFeatures } ); } ),
				linesPanel( __( 'Professional features', 'maltavisions' ), a.proFeatures, function ( proFeatures ) { set( { proFeatures: proFeatures } ); } ),
				listEditor(
					__( 'Prices', 'maltavisions' ),
					a.prices,
					[
						{ key: 'billing', label: __( 'Billing', 'maltavisions' ), help: __( 'monthly, annually, or lifetime.', 'maltavisions' ) },
						{ key: 'sites', label: __( 'Sites', 'maltavisions' ) },
						{ key: 'was', label: __( 'Was', 'maltavisions' ) },
						{ key: 'now', label: __( 'Now', 'maltavisions' ) },
						{ key: 'period', label: __( 'Period', 'maltavisions' ) },
					],
					function ( prices ) { set( { prices: prices } ); },
					{ billing: 'monthly', sites: '1', was: '', now: '', period: '/ month' }
				),
			] );
		},
	};
} )( window.wp );
