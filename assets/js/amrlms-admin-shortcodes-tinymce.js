( function() {
	tinymce.create( 'tinymce.plugins.amrlms_shortcodes_tinymce', {
		init: function( ed, url ) {
			ed.addButton( 'amrlms_shortcodes_tinymce', {
				title: 'Amr LMS Shortcodes',
				icon: 'icon dashicons-desktop',
				/* image: url.substring(0, url.length - 3) + "/images/tinyMC_icon_003.png", */

				onclick: function() {
					//amrlms_shortcode_ref = ed.selection;
					amrlms_shortcodes.tinymce_callback( ed.selection );
				},
			} );
		},
		createControl: function( n, cm ) {
			return null;
		},
	} );
	tinymce.PluginManager.add( 'amrlms_shortcodes_tinymce', tinymce.plugins.amrlms_shortcodes_tinymce );
}() );
