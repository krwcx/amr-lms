<?php
/**
 * AmrLms Settings Section for Core Reports.
 *
 * @since 4.23.1
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Reports\Settings;

use AmrLms_Settings_Section;

/**
 * Class AmrLms Settings Section for Core Reports.
 *
 * @since 4.23.1
 */
class Reports_Section extends AmrLms_Settings_Section {
	/**
	 * Protected constructor for class.
	 *
	 * @since 4.23.1
	 */
	protected function __construct() {
		$this->settings_page_id = 'amrlms_lms_advanced';

		// This is the 'option_name' key used in the wp_options table.
		$this->setting_option_key = 'amrlms_reports';

		// This is the HTML form field prefix used.
		$this->setting_fieal_prefix = 'amrlms_reports';

		// Used within the Settings API to uniquely identify this section.
		$this->settings_section_key = 'settings_reports';

		// Section label/header.
		$this->settings_section_label = esc_html__( 'Reports', 'amrlms' );

		parent::__construct();
	}

	/**
	 * Initialize the metabox settings fields.
	 *
	 * @since 4.23.1
	 *
	 * @return void
	 */
	public function load_settings_fields(): void {
		$this->setting_option_fields = [
			'display_reports' => [
				'name'       => 'display_reports',
				'type'       => 'checkbox-switch',
				'label'      => esc_html__( 'Display Reports', 'amrlms' ),
				'help_text'  => esc_html__( 'Enable this to view reports on your WP Dashboard and in your Amr LMS "Reports" Page', 'amrlms' ),
				'value'      => $this->setting_option_values['display_reports'] ?? '',
				'options'    => [
					'yes' => '',
				],
			],
		];

		/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
		$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

		parent::load_settings_fields();
	}
}
