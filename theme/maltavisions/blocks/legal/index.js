( function ( wp ) {
	if ( ! wp || ! wp.blocks || ! wp.element || ! wp.blockEditor ) {
		return;
	}
	var el = wp.element.createElement;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var RawHTML = wp.element.RawHTML;
	var ssr = wp.serverSideRender || {};
	var useServerSideRender = ssr.useServerSideRender || ( ssr.default && ssr.default.useServerSideRender );
	if ( typeof useServerSideRender !== 'function' ) {
		useServerSideRender = function () {
			return { status: 'error', content: '', error: '' };
		};
	}
	var __ = wp.i18n.__;

	function edit( props ) {
		var blockProps = useBlockProps( { className: 'mv-landing-editor' } );
		var view = useServerSideRender( {
			block: props.name,
			attributes: props.attributes || {},
			httpMethod: 'POST',
		} );
		var body;
		if ( ! view || 'idle' === view.status || 'loading' === view.status ) {
			body = __( 'Loading section…', 'maltavisions' );
		} else if ( 'error' === view.status || ! view.content ) {
			body = __( 'Could not preview this section.', 'maltavisions' );
		} else {
			body = el( RawHTML, { className: 'mv-editor-html' }, view.content );
		}
		return el( 'div', blockProps, body );
	}

	var name = 'mv/legal';
	var current = wp.blocks.getBlockType( name );
	if ( current && current.edit === edit ) {
		return;
	}
	var settings = { apiVersion: 3, edit: edit, save: function () { return null; } };
	if ( current ) {
		[ 'title', 'category', 'icon', 'description', 'attributes', 'supports' ].forEach( function ( key ) {
			if ( current[ key ] !== undefined ) {
				settings[ key ] = current[ key ];
			}
		} );
		wp.blocks.unregisterBlockType( name );
	}
	wp.blocks.registerBlockType( name, settings );
} )( window.wp );
