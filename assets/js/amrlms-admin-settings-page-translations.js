jQuery( function() {
	jQuery( '.wrap-al-translations select.al-translation-install-locale' ).on( 'change', function( event ) {
		var locale_url = jQuery( event.target ).val();
		if ( typeof locale_url !== 'undefined' ) {
			var project = jQuery( event.target ).data( 'project' );
			if ( jQuery( '.wrap-al-translations a#amrlms-translation-install-' + project ).length ) {
				if ( locale_url != '' ) {
					var a_href = jQuery( '.wrap-al-translations a#amrlms-translation-install-' + project ).attr( 'href', locale_url );
					jQuery( '.wrap-al-translations a#amrlms-translation-install-' + project ).show();
				} else {
					jQuery( '.wrap-al-translations a#amrlms-translation-install-' + project ).hide();
					var a_href = jQuery( '.wrap-al-translations a#amrlms-translation-install-' + project ).attr( 'href', '#' );
				}
			}
		}
	} );
} );
