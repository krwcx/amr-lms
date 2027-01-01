<?php
/**
 * AmrLms Settings Section for Translations AmrLms Metabox.
 *
 * @since 2.5.2
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Translations_AmrLms' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Translations AmrLms Metabox.
	 *
	 * @since 2.5.2
	 */
	class AmrLms_Settings_Section_Translations_AmrLms extends AmrLms_Settings_Section {

		/**
		 * Must match the Text Domain.
		 *
		 * @var string $project_slug String for project.
		 */
		private $project_slug = 'amrlms';

		/**
		 * Protected constructor for class
		 *
		 * @since 2.5.2
		 */
		protected function __construct() {
			$this->settings_page_id = 'amrlms_lms_translations';

			$this->setting_option_key = 'amrlms';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'settings_translations_' . $this->project_slug;

			// Section label/header.
			$this->settings_section_label = esc_html__( 'Amr LMS', 'amrlms' );

			$this->load_options = false;

			AmrLms_Translations::register_translation_slug( $this->project_slug, AMRLMS_LMS_PLUGIN_DIR . 'languages/' );

			parent::__construct();
		}

		/**
		 * Custom function to metabox.
		 *
		 * @since 2.5.2
		 */
		public function show_meta_box() {
			$al_translations = new AmrLms_Translations( $this->project_slug );
			$al_translations->show_meta_box();
		}
	}

	add_action(
		'init',
		function() {
			AmrLms_Settings_Section_Translations_AmrLms::add_section_instance();
		},
		1
	);
}
