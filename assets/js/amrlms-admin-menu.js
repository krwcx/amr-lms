jQuery( function() {
	/**
	 * Moves the new AMR LMS admin panel into the correct position in the DOM.
	 */

	if ( jQuery( '#amrlms-header' ).length ) {
		if ( jQuery( '#wpbody-content #screen-meta-links' ).length ) {
			jQuery( '#amrlms-header' ).insertAfter( '#wpbody-content #screen-meta-links' );
		} else if ( jQuery( '#wpbody-content #screen-meta' ).length ) {
			jQuery( '#amrlms-header' ).insertAfter( '#wpbody-content #screen-meta' );
		} else if ( jQuery( '#wpbody-content' ).length ) {
			jQuery( '#amrlms-header' ).prepend( '#wpbody-content' );
		}
	}

	// Move the onboarding to be below the header
	if ( ( jQuery( 'section.al-onboarding-screen' ).length ) && ( jQuery( '#amrlms-header' ).length ) ) {
		// In the onboarding section is within a metabox we leave it.
		var parent = jQuery( 'section.al-onboarding-screen' ).closest( '.meta-box-sortables' );
		if ( ( typeof parent === 'undefined' ) || ( parent.length == 0 ) ) {
			jQuery( 'section.al-onboarding-screen' ).insertAfter( '#amrlms-header' );
			jQuery( '.wrap' ).hide();
		}
	}
} );
