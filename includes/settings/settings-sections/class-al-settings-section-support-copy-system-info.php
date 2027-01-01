<?php
/**
 * AmrLms Settings Section for Support Copy System Info Metabox.
 *
 * @since 3.1.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Support_System_Info' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Support Copy System Info Metabox.
	 *
	 * @since 3.1.0
	 */
	class AmrLms_Settings_Section_Support_System_Info extends AmrLms_Settings_Section {

		/**
		 * Settings set array for this section.
		 *
		 * @var array $settings_set Array of settings used by this section.
		 */
		protected $settings_set = array();

		/**
		 * Protected constructor for class
		 *
		 * @since 3.1.0
		 */
		protected function __construct() {
			$this->settings_page_id = 'amrlms_support';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'al_copy_export';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'settings_support_copy_export';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'Copy System Info', 'amrlms' );

			$this->metabox_context = 'side';

			$this->load_options = false;

			add_action( 'amrlms_section_fields_before', array( $this, 'show_support_section' ), 30, 2 );

			parent::__construct();
		}

		/**
		 * Show Support Section
		 *
		 * @since 3.1.0
		 *
		 * @param string $settings_section_key Section Key.
		 * @param string $settings_screen_id   Screen ID.
		 */
		public function show_support_section( $settings_section_key = '', $settings_screen_id = '' ) {
			if ( $settings_section_key === $this->settings_section_key ) {
				$support_page_instance = AmrLms_Settings_Page::get_page_instance( 'AmrLms_Settings_Page_Support' );
				if ( $support_page_instance ) {
					?>
					<textarea id="al-system-info-text" style="width: 100%; min-height: 80px; font-family: monospace">
					<?php
					foreach ( $support_page_instance->get_support_sections() as $_key => $_section ) {
						$support_page_instance->show_support_section( $_key, 'text' );
					}
					?>
					</textarea><br />
					<p>
					<a class="button" href="<?php echo esc_url( add_query_arg( 'al_download_system_info_nonce', wp_create_nonce( 'al_download_system_info_' . get_current_user_id() ) ) ); ?>"><?php esc_html_e( 'Download', 'amrlms' ); ?></a>
					<button class="button" id="al-system-info-copy-button"><?php esc_html_e( 'Copy', 'amrlms' ); ?></button><br /><span style="display:none" id="al-copy-status-success"><?php esc_html_e( 'Copy Success', 'amrlms' ); ?></span><span style="display:none" id="al-copy-status-failed"><?php esc_html_e( 'Copy Failed', 'amrlms' ); ?></span></p>
					<script>
						var copyBtn = document.querySelector('#al-system-info-copy-button');
						copyBtn.addEventListener('click', function(event) {
							// Select the email link anchor text
							var copy_text = document.querySelector('#al-system-info-text');
							var range = document.createRange();
							range.selectNode(copy_text);
							window.getSelection().addRange(range);

							try {
								// Now that we've selected the anchor text, execute the copy command
								var successful = document.execCommand('copy');
								if ( successful ) {
									jQuery( '#al-copy-status-success').show();
								}
							} catch(err) {
									console.log('Oops, unable to copy');
							}

							// Remove the selections - NOTE: Should use
							// removeRange(range) when it is supported
							window.getSelection().removeAllRanges();

							event.preventDefault()
						});
					</script>
					<?php
				}
			}
		}

		// End of functions.
	}
}
add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Support_System_Info::add_section_instance();
	}
);
