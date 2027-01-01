<?php
/**
 * AmrLms Settings Section for User Profile Access Expiry.
 *
 * Adds controls to the Admin User Profile screen allowing administrators to set
 * per-user access expiry dates for enrolled Courses, Groups and Course content.
 *
 * @since 1.0.1
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_General_User_Profile_Expiry' ) ) ) {
	/**
	 * Class AmrLms Settings Section for User Profile Access Expiry.
	 *
	 * @since 1.0.1
	 */
	class AmrLms_Settings_Section_General_User_Profile_Expiry extends AmrLms_Settings_Section {

		/**
		 * Protected constructor for class.
		 *
		 * @since 1.0.1
		 */
		protected function __construct() {
			$this->settings_page_id = 'amrlms_lms_settings';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_user_profile_expiry';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_user_profile_expiry';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'settings_user_profile_expiry';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'User Profile Access Expiry', 'amrlms' );

			$this->settings_section_description = esc_html__( 'Controls the per-user access expiry controls displayed on the WordPress User Profile screen.', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 1.0.1
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			$_init = false;

			if ( ( ! $this->setting_option_initialized ) && ( empty( $this->setting_option_values ) ) ) {
				$_init = true;
			}

			$this->setting_option_values = wp_parse_args(
				$this->setting_option_values,
				array(
					'enabled'         => ( true === $_init ) ? 'yes' : '',
					'expire_content'  => ( true === $_init ) ? 'yes' : '',
				)
			);
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 1.0.1
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array(
				'enabled'        => array(
					'name'      => 'enabled',
					'type'      => 'checkbox-switch',
					'label'     => esc_html__( 'Enable Access Expiry Controls', 'amrlms' ),
					'help_text' => esc_html__( 'Show per-user access expiry date fields on the WordPress User Profile screen for enrolled Courses and Groups.', 'amrlms' ),
					'default'   => '',
					'value'     => $this->setting_option_values['enabled'],
					'options'   => array(
						''    => esc_html__( 'Disabled', 'amrlms' ),
						'yes' => esc_html__( 'Enabled', 'amrlms' ),
					),
				),
				'expire_content' => array(
					'name'           => 'expire_content',
					'type'           => 'checkbox-switch',
					'label'          => esc_html__( 'Include Course Content', 'amrlms' ),
					'help_text'      => esc_html__( 'Also expire the Lessons and Topics belonging to a Course when a per-user Course expiry date is set.', 'amrlms' ),
					'default'        => '',
					'value'          => $this->setting_option_values['expire_content'],
					'parent_setting' => 'enabled',
					'options'        => array(
						''    => esc_html__( 'Only expire the Course itself', 'amrlms' ),
						'yes' => esc_html__( 'Also expire Lessons and Topics in the Course', 'amrlms' ),
					),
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
		AmrLms_Settings_Section_General_User_Profile_Expiry::add_section_instance();
	}
);
