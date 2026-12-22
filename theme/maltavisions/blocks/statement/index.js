( function ( wp ) {
	if ( ! window.mvAboutBlocks ) {
		return;
	}
	wp.blocks.registerBlockType( 'mv/statement', {
		edit: window.mvAboutBlocks.statement,
		save: function () {
			return null;
		},
	} );
} )( window.wp );
