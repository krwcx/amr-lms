<?php
/**
 * AmrLms Settings Section for Data Upgrades Metabox.
 *
 * @since 2.6.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Data_Upgrades' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Data Upgrades Metabox.
	 *
	 * @since 2.6.0
	 */
	class AmrLms_Settings_Section_Data_Upgrades extends AmrLms_Settings_Section {

		/**
		 * Protected constructor for class
		 *
		 * @since 2.6.0
		 */
		protected function __construct() {
			$this->settings_page_id = 'amrlms_lms_advanced';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_data_upgrades';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_data_upgrades';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'settings_data_upgrades';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'Data Upgrades', 'amrlms' );

			add_action( 'amrlms_settings_page_load', array( $this, 'load_settings_page' ), 30, 2 );

			parent::__construct();

			add_filter(
				'amrlms_admin_settings_advanced_sections_with_hidden_metaboxes',
				function( array $section_keys ) {
					$section_keys[] = $this->settings_section_key;

					return $section_keys;
				}
			);
		}

		/**
		 * Show Settings Section meta box.
		 *
		 * @since 2.6.0
		 */
		public function show_meta_box() {
			$al_admin_data_upgrades = AmrLms_Admin_Data_Upgrades::get_instance();
			$al_admin_data_upgrades->admin_page();
		}

		/**
		 * Load settings page.
		 *
		 * Called from action `amrlms_settings_page_load`.
		 *
		 * @since 3.6.0
		 *
		 * @param string $settings_screen_id Settings Screen ID.
		 * @param string $settings_page_id   Settings Page ID.
		 */
		public function load_settings_page( $settings_screen_id = '', $settings_page_id = '' ) {
			if ( $settings_page_id === $this->settings_page_id ) {
				global $amrlms_assets_loaded;

				wp_enqueue_style(
					'amrlms-admin-style',
					AMRLMS_LMS_PLUGIN_URL . 'assets/css/amrlms-admin-style' . amrlms_min_asset() . '.css',
					array(),
					AMRLMS_SCRIPT_VERSION_TOKEN
				);
				wp_style_add_data( 'amrlms-admin-style', 'rtl', 'replace' );
				$amrlms_assets_loaded['styles']['amrlms-admin-style'] = __FUNCTION__;

				wp_enqueue_script(
					'amrlms-admin-settings-data-upgrades-script',
					AMRLMS_LMS_PLUGIN_URL . 'assets/js/amrlms-admin-settings-data-upgrades' . amrlms_min_asset() . '.js',
					array( 'jquery' ),
					AMRLMS_SCRIPT_VERSION_TOKEN,
					true
				);
				$amrlms_assets_loaded['scripts']['amrlms-admin-settings-data-upgrades-script'] = __FUNCTION__;
			}
		}
	}
}
add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Data_Upgrades::add_section_instance();
	}
);
