( function () {
	'use strict';

	// Keep keyboard focus clear of the optional fixed privacy banner.
	document.addEventListener( 'focusin', function ( event ) {
		const control = event.target;
		if ( ! control.matches( '.gallery-rendom .gallery-rendom__info, .gallery-rendom .gallery-rendom__button' ) ) {
			return;
		}

		// Allow the browser to start its own focus scroll before correcting it.
		requestAnimationFrame( function () {
			requestAnimationFrame( revealControl );
		} );

		function revealControl() {
			const banner = document.getElementById( 'pptu-banner' );
			if ( ! banner || banner.hidden || document.activeElement !== control || ! control.matches( ':focus-visible' ) ) {
				return;
			}

			const rect = control.getBoundingClientRect();
			const panel = banner.getBoundingClientRect();
			if ( ! panel.height || rect.right <= panel.left || rect.left >= panel.right ) {
				return;
			}

			const gap = 8;
			const topBanner = banner.classList.contains( 'pptu-banner--position-top' );
			const minTop = topBanner ? panel.bottom + gap : gap;
			const maxBottom = topBanner ? window.innerHeight - gap : panel.top - gap;
			const offset = Math.min( rect.top - minTop, 0 ) || Math.max( rect.bottom - maxBottom, 0 );
			if ( offset ) {
				window.scrollBy( { top: offset, behavior: 'instant' } );
			}
		}
	} );
}() );
