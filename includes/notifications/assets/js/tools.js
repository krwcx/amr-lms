jQuery( document ).ready( function( $ ) {

var al_Notifications_Tools = {};

al_Notifications_Tools.init = function() {
	al_Notifications_Tools.run_fix_recipient_tool();
	al_Notifications_Tools.confirm_empty_db_table();
};

al_Notifications_Tools.run_fix_recipient_tool = function() {
	$( '#al-fix-recipient-button' ).on( 'click', function(e) {
		e.preventDefault();

		if ( $( this ).attr( 'disabled' ) ) {
			return false;
		}
		
		$( this ).parent( 'td' ).append( '<p class="description" id="al-notifications-fix-recipient-status"></p>');
		$( '#al-notifications-fix-recipient-status' ).text( al_Notifications_Tools_Params.text.keep_page_open + ' ' + al_Notifications_Tools_Params.text.status + ': 0%' );
		$( 'a.button#al-fix-recipient-button' ).text( '' ).addClass( 'al-notifications-spinner' ).attr( 'disabled', 'disabled' );
		al_Notifications_Tools.process_fix_recipient();
	});
};

al_Notifications_Tools.confirm_empty_db_table = function() {
	$( document ).on( 'click', '.empty-db-table', function( e ) {
		var empty_db_table = confirm( al_Notifications_Tools_Params.text.confirm.empty_db_table );
		if ( ! empty_db_table ) {
			return false;
		}
	});
};

al_Notifications_Tools.process_fix_recipient = function( step = 1, total = null, checked_emails = null, last_id = 0 ) {
	$.ajax({
		url: ajaxurl,
		type: 'POST',
		dataType: 'json',
		data: {
			action: 'al_notifications_fix_recipients',
			nonce: al_Notifications_Tools_Params.nonce.fix_recipient,
			step: step,
			total: total,
			// One field, so a long list cannot push the fields after it past PHP's max_input_vars.
			checked_emails: JSON.stringify( checked_emails ),
			last_id: last_id
		},
	}).done( function( data ) {
		console.log( data );
		if ( typeof( data ) != 'undefined' ) {
			if ( data.step !== 'complete' ) {
				$( '#al-notifications-fix-recipient-status' ).text( al_Notifications_Tools_Params.text.keep_page_open + ' ' + al_Notifications_Tools_Params.text.status + ': ' + data.percentage + '%' );
				al_Notifications_Tools.process_fix_recipient( data.step, data.total, data.checked_emails, data.last_id );
			} else {
				// done
				$( 'a.button#al-fix-recipient-button' ).text( al_Notifications_Tools_Params.text.button ).removeClass( 'al-notifications-spinner' ).removeAttr( 'disabled' );
				$( '#al-notifications-fix-recipient-status' ).text( al_Notifications_Tools_Params.text.status + ': ' + al_Notifications_Tools_Params.text.complete );
			}
		}
	});
};

al_Notifications_Tools.init();

});