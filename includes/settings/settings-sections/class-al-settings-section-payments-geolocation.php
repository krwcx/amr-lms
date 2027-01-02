<?php
/**
 * AmrLms Settings Section for the MaxMind geolocation integration.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Payments_Geolocation' ) ) ) {
	/**
	 * Class AmrLms Settings Section for the MaxMind geolocation integration.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Section_Payments_Geolocation extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 5.5.0
		 */
		protected function __construct() {
			$this->settings_page_id       = 'amrlms_lms_payments';
			$this->setting_option_key     = 'amrlms_settings_payments_geolocation';
			$this->setting_fieal_prefix   = 'amrlms_settings_payments_geolocation';
			$this->settings_section_key   = 'settings_payments_geolocation';
			$this->settings_section_label = esc_html__( 'MaxMind Geolocation', 'amrlms' );

			$this->settings_section_description = esc_html__( 'An integration for utilizing MaxMind to do Geolocation lookups. Please note that this integration will only do country lookups.', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Returns the default database path.
		 *
		 * @since 5.5.0
		 *
		 * @return string
		 */
		public static function get_default_database_path(): string {
			if ( defined( 'AMRLMS_GEOLOCATION_DATABASE_PATH' ) ) {
				return AMRLMS_GEOLOCATION_DATABASE_PATH;
			}

			$upload_dir = wp_get_upload_dir();

			return trailingslashit( $upload_dir['basedir'] ) . 'GeoLite2-Country.mmdb';
		}

		/**
		 * Initialize the settings values.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			if ( ! isset( $this->setting_option_values['enabled'] ) ) {
				$this->setting_option_values['enabled'] = '';
			}

			if ( ! isset( $this->setting_option_values['database_path'] ) || '' === $this->setting_option_values['database_path'] ) {
				$this->setting_option_values['database_path'] = self::get_default_database_path();
			}
		}

		/**
		 * Initialize the settings fields.
		 *
		 * @since 5.5.0
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array(
				'enabled'       => array(
					'name'      => 'enabled',
					'type'      => 'checkbox-switch',
					'label'     => esc_html__( 'Enable geolocation', 'amrlms' ),
					'help_text' => esc_html__( 'Enables country lookups using the MaxMind database below.', 'amrlms' ),
					'value'     => $this->setting_option_values['enabled'],
					'default'   => '',
					'options'   => array(
						'on' => '',
						''   => '',
					),
				),
				'database_path' => array(
					'name'      => 'database_path',
					'type'      => 'text',
					'class'     => '-large',
					'label'     => esc_html__( 'Database File Path', 'amrlms' ),
					'help_text' => esc_html__( 'The location that the MaxMind database should be stored. By default, the integration will automatically save the database here.', 'amrlms' ),
					'value'     => $this->setting_option_values['database_path'],
					'default'   => self::get_default_database_path(),
				),
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}
	}
}

add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Payments_Geolocation::add_section_instance();
	}
);
