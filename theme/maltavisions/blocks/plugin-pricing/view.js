( function () {
	var roots = document.querySelectorAll( '[data-fl]' );
	roots.forEach( function ( root ) {
		var billing = root.getAttribute( 'data-billing' ) || 'monthly';
		var sites = root.getAttribute( 'data-sites' ) || '10';
		var bills = root.querySelectorAll( '[data-bill]' );
		var counts = root.querySelectorAll( '[data-site]' );
		var cards = root.querySelectorAll( '.fl-pro' );
		function show() {
			bills.forEach( function ( button ) {
				button.setAttribute( 'aria-pressed', String( button.getAttribute( 'data-bill' ) === billing ) );
			} );
			counts.forEach( function ( button ) {
				button.setAttribute( 'aria-pressed', String( button.getAttribute( 'data-site' ) === sites ) );
			} );
			cards.forEach( function ( card ) {
				var on = card.getAttribute( 'data-billing' ) === billing && card.getAttribute( 'data-sites' ) === sites;
				card.hidden = ! on;
			} );
		}
		bills.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				billing = button.getAttribute( 'data-bill' );
				show();
			} );
		} );
		counts.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				sites = button.getAttribute( 'data-site' );
				show();
			} );
		} );
		show();
	} );
} )();
