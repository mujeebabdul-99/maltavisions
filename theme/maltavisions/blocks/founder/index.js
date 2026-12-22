( function ( wp ) {
	if ( ! window.mvAboutBlocks ) {
		return;
	}
	wp.blocks.registerBlockType( 'mv/founder', {
		edit: window.mvAboutBlocks.founder,
		save: function () {
			return null;
		},
	} );
} )( window.wp );
