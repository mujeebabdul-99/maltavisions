( function ( wp ) {
	if ( ! window.mvAboutBlocks ) {
		return;
	}
	wp.blocks.registerBlockType( 'mv/principles', {
		edit: window.mvAboutBlocks.principles,
		save: function () {
			return null;
		},
	} );
} )( window.wp );
