jQuery( document ).ready( function( $ ) {
	var al_WC_Tools = al_WC_Tools || {};

	al_WC_Tools.init = function() {
		al_WC_Tools.start_retroactive_access();
	};

	al_WC_Tools.start_retroactive_access = function() {
		if ( al_WC_Tools_Params.wc_version < '5.6' ) {
			$( 'a.button.amrlms_retroactive_access' ).on( 'click', function(event) {
				event.preventDefault();
				/* Act on the event */
				$( this ).parent( 'td' ).append( '<p class="description" id="al-wc-retroactive-status"></p>');
				$( '#al-wc-retroactive-status' ).text( al_WC_Tools_Params.text.keep_page_open + ' ' + al_WC_Tools_Params.text.status + ': 0%' );
				$( 'a.button.amrlms_retroactive_access' ).text( '' ).addClass( 'al-wc-spinner' );
				al_WC_Tools.process_retroactive_access();
			});	
		} else if ( al_WC_Tools_Params.wc_version >= '5.6' ) {
			$( '.button[form="form_amrlms_retroactive_access"]' ).on( 'click', function(event) {
				event.preventDefault();
				/* Act on the event */
				$( this ).blur();

				$( this ).parent( 'td' ).append( '<p class="description" id="al-wc-retroactive-status"></p>');
				$( '#al-wc-retroactive-status' ).text( al_WC_Tools_Params.text.keep_page_open + ' ' + al_WC_Tools_Params.text.status + ': 0%' );
				$( this ).val( '' ).addClass( 'al-wc-spinner' );
				al_WC_Tools.process_retroactive_access();
			});	
		}
	};

	al_WC_Tools.process_retroactive_access = function( step = 1, last_order_step = 0, subscription_step = 0 ) {
		$.ajax({
			url: ajaxurl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'al_wc_retroactive_access',
				nonce: al_WC_Tools_Params.nonce.retroactive_access,
				step: step,
				last_order_step: last_order_step,
				subscription_step: subscription_step,
			},
		}).done( function( data ) {
			console.log( data );
			if ( typeof( data ) != 'undefined' ) {
				if ( data.step !== 'complete' ) {
					$( '#al-wc-retroactive-status' ).text( al_WC_Tools_Params.text.keep_page_open + ' ' + al_WC_Tools_Params.text.status + ': ' + data.percentage + '%' );
					al_WC_Tools.process_retroactive_access( data.step, data.last_order_step, data.subscription_step );
				} else {
					// done
					if ( al_WC_Tools_Params.wc_version < '5.6' ) {
						$( 'a.button.amrlms_retroactive_access' ).text( al_WC_Tools_Params.text.retroactive_button ).removeClass( 'al-wc-spinner' );
					} else if ( al_WC_Tools_Params.wc_version >= '5.6' ) {
						$( '.button[form="form_amrlms_retroactive_access"]' ).val( al_WC_Tools_Params.text.retroactive_button ).removeClass( 'al-wc-spinner' );
					}
					
					$( '#al-wc-retroactive-status' ).text( al_WC_Tools_Params.text.status + ': ' + al_WC_Tools_Params.text.complete );
				}
			}
		});
	};

	al_WC_Tools.init();
});