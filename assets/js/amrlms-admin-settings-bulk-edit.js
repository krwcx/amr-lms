jQuery( document ).ready( function() {
	if ( jQuery( '.amrlms-inline-edit select[data-al-select2="1"]' ).length ) {
		jQuery( '.amrlms-inline-edit select[data-al-select2="1"]' ).each( function( idx, item ) {
			var placeholder = jQuery( item ).attr( 'placeholder' );
			if ( ( typeof placeholder === 'undefined' ) || ( placeholder === '' ) ) {
				placeholder = jQuery( "option[value='']", item ).text();
			}
			if ( ( typeof placeholder === 'undefined' ) || ( placeholder === '' ) ) {
				placeholder = '';
			}

			jQuery( item ).select2( {
				placeholder: placeholder,
				width: 'resolve',
				theme: 'amrlms',
				dir: ( window.isRtl ) ? 'rtl' : '',
				//dropdownAutoWidth: true
			} );
		} );
	}
} );
