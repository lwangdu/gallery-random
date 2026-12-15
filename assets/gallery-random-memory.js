( function () {
	'use strict';

	// PPTU activates this handle only when Functional consent is granted.
	const settings = window.pptuConsentSettings;
	const galleries = document.querySelectorAll( '.gallery-rendom[data-gallery-item]' );
	const last = galleries[ galleries.length - 1 ];
	if ( ! settings || ! last || ! /^[1-9][0-9]*$/.test( last.dataset.galleryItem ) ) {
		return;
	}

	document.cookie = 'gallery_rendom_last_item=' + last.dataset.galleryItem +
		'; Path=' + settings.cookiePath + '; Max-Age=86400; SameSite=Lax' +
		( settings.secure ? '; Secure' : '' );
}() );
