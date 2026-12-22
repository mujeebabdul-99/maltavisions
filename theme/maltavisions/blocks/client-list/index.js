( function ( wp ) {
	if ( ! window.mvAboutBlocks ) {
		return;
	}
	wp.blocks.registerBlockType( 'mv/client-list', {
		edit: window.mvAboutBlocks.clients,
		save: function () {
			return null;
		},
	} );
} )( window.wp );
