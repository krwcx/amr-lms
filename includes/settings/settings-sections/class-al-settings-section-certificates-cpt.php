<?php
/**
 * AmrLms Settings Section for Certificates Custom Post Type Metabox.
 *
 * @since 3.2.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Certificates_CPT' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Certificates Custom Post Type Metabox.
	 *
	 * @since 3.2.0
	 */
	class AmrLms_Settings_Certificates_CPT extends AmrLms_Settings_Section {

		/**
		 * Protected constructor for class
		 *
		 * @since 3.2.0
		 */
		protected function __construct() {

			// What screen ID are we showing on.
			$this->settings_screen_id = 'amrlms-certificates_page_certificate-options';

			// The page ID (different than the screen ID).
			$this->settings_page_id = 'certificate-options';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_certificates_cpt';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_certificates_cpt';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'cpt_options';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'Certificate Custom Post Type Options', 'amrlms' );

			// Used to show the section description above the fields. Can be empty.
			$this->settings_section_description = esc_html__( 'Control options specific to the Certificates post type', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 3.2.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			if ( ! isset( $this->setting_option_values['supports'] ) ) {
				$this->setting_option_values['supports'] = array( 'thumbnail', 'revisions' );
			}
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 3.2.0
		 */
		public function load_settings_fields() {

			$this->setting_option_fields = array(
				'supports' => array(
					'name'      => 'supports',
					'type'      => 'checkbox',
					'label'     => esc_html__( 'Editor Supported Settings', 'amrlms' ),
					'help_text' => esc_html__( 'Enables WordPress supported settings within the editor and theme.', 'amrlms' ),
					'value'     => $this->setting_option_values['supports'],
					'options'   => array(
						'thumbnail'     => esc_html__( 'Featured image', 'amrlms' ),
						'custom-fields' => esc_html__( 'Custom Fields', 'amrlms' ),
						'revisions'     => esc_html__( 'Revisions', 'amrlms' ),
					),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Intercept the WP options save logic and check that we have a valid nonce.
		 *
		 * @since 3.2.0
		 *
		 * @param array  $new_values          Array of section fields values.
		 * @param array  $oal_values          Array of old values.
		 * @param string $setting_option_key Section option key should match $this->setting_option_key.
		 */
		public function section_pre_update_option( $new_values = '', $oal_values = '', $setting_option_key = '' ) {
			if ( $setting_option_key === $this->setting_option_key ) {
				$new_values = parent::section_pre_update_option( $new_values, $oal_values, $setting_option_key );

				if ( ! isset( $new_values['supports'] ) ) {
					$new_values['supports'] = array();
				}
			}

			return $new_values;
		}

		// End of functions.
	}
}

add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Certificates_CPT::add_section_instance();
	}
);
