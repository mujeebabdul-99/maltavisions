( function ( wp ) {
	if ( ! wp || ! wp.blocks ) {
		return;
	}
	var edit = window.mvAboutBlocks && window.mvAboutBlocks.team;
	if ( typeof edit !== 'function' ) {
		return;
	}
	var name = 'mv/team';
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
		[ 'title', 'category', 'icon', 'description', 'attributes', 'supports' ].forEach( function ( key ) {
			if ( current[ key ] !== undefined ) {
				settings[ key ] = current[ key ];
			}
		} );
		wp.blocks.unregisterBlockType( name );
	}
	wp.blocks.registerBlockType( name, settings );
} )( window.wp );
