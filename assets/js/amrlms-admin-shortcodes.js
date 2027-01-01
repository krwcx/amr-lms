var amrlms_shortcodes = jQuery.extend( amrlms_shortcodes || {}, {
	tinymce_editor: null,

	show_popup_html: function() {
		if ( ( typeof amrlms_admin_shortcodes_assets === 'undefined' ) || ( amrlms_admin_shortcodes_assets == '' ) ) {
			amrlms_admin_shortcodes_assets = {};
		}

		var shortcodes_loaded = jQuery( '#amrlms_shortcodes_holder' ).length;
		if ( shortcodes_loaded ) {
			amrlms_shortcodes.popup_show();
		} else {
			jQuery( 'body' ).append( '<div id="amrlms_shortcodes_holder" style="display: none;"><div id="amrlms_shortcodes"></div></div>' );

			var post_data = {
				action: 'amrlms_generate_shortcodes_content',
				atts: amrlms_admin_shortcodes_assets,
			};

			jQuery.ajax( {
				type: 'POST',
				url: ajaxurl,
				dataType: 'html',
				cache: false,
				data: post_data,
				error: function( jqXHR, textStatus, errorThrown ) {
					//console.log('init: error HTTP Status['+jqXHR.status+'] '+errorThrown);
					//console.log('error [%o]', textStatus);
				},
				success: function( reply_data ) {
					if ( typeof reply_data !== 'undefined' ) {
						jQuery( '#amrlms_shortcodes' ).html( reply_data );
					}

					amrlms_shortcodes.popup_init();
					amrlms_shortcodes.popup_show();
				},
			} );
		}
	},
	popup_show: function() {
		if ( amrlms_admin_shortcodes_assets.popup_type === 'thickbox' ) {
			var timymce_url = amrlms_shortcodes.get_tinymce_url();
			tb_show( amrlms_admin_shortcodes_assets.popup_title, timymce_url );
		} else if ( amrlms_admin_shortcodes_assets.popup_type === 'jQuery-dialog' ) {
			var wWidth = jQuery( window ).width();
			var dWidth = wWidth * 0.9;
			var wHeight = jQuery( window ).height();
			var dHeight = wHeight * 0.9;

			jQuery( '#amrlms_shortcodes' ).dialog( {
				title: amrlms_admin_shortcodes_assets.popup_title,
				dialogClass: 'wp-dialog al-shortcodes',
				autoOpen: true,
				draggable: false,
				width: dWidth,
				height: dHeight,
				modal: true,
				resizable: false,
				closeOnEscape: true,
				position: {
					my: 'center',
					at: 'center',
					of: window,
				},
				open: function() {
					// close dialog by clicking the overlay behind it
					jQuery( '.ui-widget-overlay' ).on( 'click', function() {
						jQuery( '#my-dialog' ).dialog( 'close' );
					} );
				},
				create: function() {
					// style fix for WordPress admin
					jQuery( '.ui-dialog-titlebar-close' ).addClass( 'ui-button' );
				},
			} );
			amrlms_shortcodes.popup_set_dimensions();
			jQuery( '#amrlms_shortcodes' ).dialog( 'open' );
		}
	},
	popup_set_dimensions: function() {
		var wWidth = jQuery( window ).width();
		var dWidth = wWidth * 0.9;
		var wHeight = jQuery( window ).height();
		var dHeight = wHeight * 0.9;
		jQuery( '#amrlms_shortcodes' ).dialog( 'option', 'width', dWidth );
		jQuery( '#amrlms_shortcodes' ).dialog( 'option', 'height', dHeight );

		/**
		 * Adjust position if RTL. for some reason the WordPress jQuery Dialog logic
		 * positions the popup relative to the left instead of the right. This pushes
		 * the popup against the right side right:0px instead of centered. So the
		 * code below to adjust that but might find a more correct solution later.
		 *
		 * @since 3.0.7
		 */
		if ( window.isRtl ) {
			var dialog_position_left = parseInt( jQuery( '.ui-dialog.al-shortcodes' ).css( 'left' ) );
			var dialog_position_right = parseInt( jQuery( '.ui-dialog.al-shortcodes' ).css( 'right' ) );

			dialog_position_right = dialog_position_left * -1;
			jQuery( '.ui-dialog.al-shortcodes' ).css( 'right', dialog_position_right + 'px' );
		}
	},
	get_tinymce_url: function() {
		var width = jQuery( window ).width();
		var height = jQuery( window ).height();

		var W = ( 950 < width ) ? 950 : width;
		var H = height;

		W = W - 80;
		H = H - 84;

		var request_tinymce_url = '#TB_inline?width=' + W + '&height=' + H + '&inlineId=amrlms_shortcodes';
		return request_tinymce_url;
	},
	tinymce_callback: function( editor ) {
		amrlms_shortcodes.tinymce_editor = editor;
		amrlms_shortcodes.show_popup_html();
	},
	qt_callback: function() {
		amrlms_shortcodes.tinymce_editor = null;
		amrlms_shortcodes.show_popup_html();
	},
	popup_init: function() {
		jQuery( '#amrlms_shortcodes_tabs a' ).on( 'click', function( e ) {
			e.preventDefault();
			amrlms_shortcodes.tabs_switch( jQuery( this ) );
		} );
		amrlms_shortcodes.tabs_switch( jQuery( '#amrlms_shortcodes a' ).first() );

		jQuery( 'form.amrlms_shortcodes_form' ).on( 'submit', function( e ) {
			e.preventDefault();
			tb_remove();
			amrlms_shortcodes.popup_submit( this );
		} );

		jQuery( window ).resize( function() {
			amrlms_shortcodes.popup_set_dimensions();
		} );
	},
	tabs_switch: function( obj ) {
		jQuery( '#amrlms_shortcodes_sections .hidable' ).hide();
		jQuery( '#amrlms_shortcodes_sections #tabs-' + obj.attr( 'data-nav' ) ).show();
		jQuery( '#amrlms_shortcodes_tabs li' ).removeClass( 'current' );
		obj.parent().addClass( 'current' );
	},
	get_selected_text: function() {
		var textarea = document.getElementById( 'content' );
		var start = textarea.selectionStart;
		var finish = textarea.selectionEnd;
		return textarea.value.substring( start, finish );
	},
	popup_submit: function( form ) {
		if ( amrlms_admin_shortcodes_assets.popup_type === 'jQuery-dialog' ) {
			jQuery( '#amrlms_shortcodes' ).dialog( 'close' );
		}

		var shortcode_slug = jQuery( form ).attr( 'shortcode_slug' );

		var shortcode_type = jQuery( form ).attr( 'shortcode_type' );
		if ( typeof shortcode_type === 'undefined' ) {
			shortcode_type = 1;
		}

		var content = '[' + shortcode_slug;
		var elements = form.elements;

		var message = '';

		if ( elements.length > 0 ) {
			var fieal_count = 0;
			while ( fieal_count < elements.length ) {
				var field = elements[fieal_count];
				fieal_count += 1;

				var fieal_shortcode_exclude = field.getAttribute(
					"data-shortcode-exclude"
				);

				// Skip excluded shortcode fields.
				if ( ( typeof fieal_shortcode_exclude !== 'undefined' ) && ( fieal_shortcode_exclude == '1' ) ) {
					continue;
				}

				switch ( field.type ) {
					case 'textarea':
						if ( shortcode_type == 2 ) {
							message = field.value;
						} else {
							content += ' ' + field.name + '="' + field.value.replace( /"/g, '\\"' ) + '"';
						}
						break;

					case 'checkbox':
						if ( field.checked ) {
							if ( ( typeof field.value !== 'undefined' ) && ( field.value != '' ) && ( field.value != '0' ) ) {
								content += ' ' + field.name + '="' + field.value.replace( /"/g, '\\"' ) + '"';
							}
						}
						break;

					case 'submit':
						break;

					case 'select-multiple':
						var fieal_name = jQuery( field ).attr( 'name' ).replace( '[]', '' );

						var fieal_selected_values_str = '';
						jQuery( ':selected', field ).each( function( i, item ) {
							var item_value = jQuery( item ).val();

							if ( ( typeof item_value !== 'undefined' ) && ( item_value != '' ) ) {
								if ( fieal_selected_values_str.length > 0 ) {
									fieal_selected_values_str += ',';
								}
								fieal_selected_values_str += item_value.replace( /"/g, '\\"' );
							}
						} );

						if ( fieal_selected_values_str.length > 0 ) {
							content += ' ' + fieal_name + '="' + fieal_selected_values_str + '"';
						}

						break;

					case 'select-one':
					case 'text':
					default:
						if ( ( typeof field.value !== 'undefined' ) && ( field.value != '' ) ) {
							//var pattern = /^([a-zA-Z0-9 _-]+/gi;
							//var value_replaced = field.value.replace(/\W/g, '');
							content += ' ' + field.name + '="' + field.value.replace( /"/g, '\\"' ) + '"';
						}
						break;
				}
			}
		}
		content += ']';

		if ( ( shortcode_type == 2 ) && ( message != '' ) ) {
			content += message;
			content += '[/' + shortcode_slug + ']';
		}

		if ( amrlms_shortcodes.tinymce_editor !== null ) {
			amrlms_shortcodes.tinymce_editor.setContent( content );
		} else if ( typeof QTags !== 'undefined' ) {
			QTags.insertContent( content );
		}
	},
} );

