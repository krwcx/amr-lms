<?php
/**
 * AmrLms Settings Section for Groups Taxonomies Metabox.
 *
 * @since 3.2.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Groups_Taxonomies' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Groups Taxonomies Metabox.
	 *
	 * @since 3.2.0
	 */
	class AmrLms_Settings_Groups_Taxonomies extends AmrLms_Settings_Section {

		/**
		 * Protected constructor for class
		 *
		 * @since 3.2.0
		 */
		protected function __construct() {

			// What screen ID are we showing on.
			$this->settings_screen_id = 'groups_page_groups-options';

			// The page ID (different than the screen ID).
			$this->settings_page_id = 'groups-options';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_groups_taxonomies';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_groups_taxonomies';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'taxonomies';

			// Section label/header.
			$this->settings_section_label = sprintf(
				// translators: placeholder: Group.
				esc_html_x( '%s Taxonomies', 'placeholder: Group', 'amrlms' ),
				amrlms_get_custom_label( 'group' )
			);

			// Used to show the section description above the fields. Can be empty.
			$this->settings_section_description = sprintf(
				// translators: placeholder: groups.
				esc_html_x( 'Control which taxonomies can be used to better organize your Amr LMS %s.', 'placeholder: group', 'amrlms' ),
				amrlms_get_custom_label_lower( 'group' )
			);

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 3.2.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			if (
				! $this->setting_option_initialized
				&& empty( $this->setting_option_values )
			) {
				$this->setting_option_values = array(
					'al_group_category' => 'yes',
					'al_group_tag'      => 'yes',
					'wp_post_category'  => 'yes',
					'wp_post_tag'       => 'yes',
				);
			}

			$this->setting_option_values = wp_parse_args(
				$this->setting_option_values,
				array(
					'al_group_category' => '',
					'al_group_tag'      => '',
					'wp_post_category'  => '',
					'wp_post_tag'       => '',
				)
			);
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 3.2.0
		 */
		public function load_settings_fields() {

			$this->setting_option_fields = array(
				'al_group_category' => array(
					'name'    => 'al_group_category',
					'type'    => 'checkbox-switch',
					'label'   => sprintf(
						// translators: placeholder: Group.
						esc_html_x( '%s Categories', 'placeholder: Group', 'amrlms' ),
						amrlms_get_custom_label( 'group' )
					),
					'value'   => $this->setting_option_values['al_group_category'],
					'options' => array(
						''    => '',
						'yes' => sprintf(
							// translators: placeholder: Group.
							esc_html_x( 'Manage %s Categories via the Actions dropdown', 'placeholder: Group', 'amrlms' ),
							amrlms_get_custom_label( 'group' )
						),
					),
				),
				'al_group_tag'      => array(
					'name'    => 'al_group_tag',
					'type'    => 'checkbox-switch',
					'label'   => sprintf(
						// translators: placeholder: Group.
						esc_html_x( '%s Tags', 'placeholder: Group', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'group' )
					),
					'value'   => $this->setting_option_values['al_group_tag'],
					'options' => array(
						''    => '',
						'yes' => sprintf(
							// translators: placeholder: Group.
							esc_html_x( 'Manage %s Tags via the Actions dropdown', 'placeholder: Group', 'amrlms' ),
							amrlms_get_custom_label( 'group' )
						),
					),
				),
				'wp_post_category'  => array(
					'name'    => 'wp_post_category',
					'type'    => 'checkbox-switch',
					'label'   => esc_html__( 'WP Post Categories', 'amrlms' ),
					'value'   => $this->setting_option_values['wp_post_category'],
					'options' => array(
						''    => '',
						'yes' => esc_html__( 'Manage WP Categories via the Actions dropdown', 'amrlms' ),
					),
				),
				'wp_post_tag'       => array(
					'name'    => 'wp_post_tag',
					'type'    => 'checkbox-switch',
					'label'   => esc_html__( 'WP Post Tags', 'amrlms' ),
					'value'   => $this->setting_option_values['wp_post_tag'],
					'options' => array(
						''    => '',
						'yes' => esc_html__( 'Manage WP Tags via the Actions dropdown', 'amrlms' ),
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
		AmrLms_Settings_Groups_Taxonomies::add_section_instance();
	}
);
