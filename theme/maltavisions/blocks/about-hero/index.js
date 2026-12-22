( function ( wp ) {
	if ( ! window.mvAboutBlocks ) {
		return;
	}
	wp.blocks.registerBlockType( 'mv/about-hero', {
		edit: window.mvAboutBlocks.hero,
		save: function () {
			return null;
		},
	} );
} )( window.wp );
