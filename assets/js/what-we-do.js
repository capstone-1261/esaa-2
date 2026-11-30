( function () {
	const container = document.querySelector( '.what__we__do__tiles' );
	if ( ! container ) {
		return;
	}

	container.querySelectorAll( '.tile' ).forEach( function ( tile ) {
		const button = tile.querySelector( '.tile__toggle' );
		if ( ! button ) {
			return;
		}

		button.addEventListener( 'click', function () {
			const open = button.getAttribute( 'aria-expanded' ) !== 'true';
			button.setAttribute( 'aria-expanded', String( open ) );
			tile.classList.toggle( 'is-open', open );
		} );
	} );

	container.classList.add( 'is-ready' );
	requestAnimationFrame( function () {
		requestAnimationFrame( function () {
			container.classList.add( 'is-animated' );
		} );
	} );
}() );