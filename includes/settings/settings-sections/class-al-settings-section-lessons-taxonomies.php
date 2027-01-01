<?php
/**
 * AmrLms Settings Section for Lessons Taxonomies Metabox.
 *
 * @since 2.4.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Lessons_Taxonomies' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Lessons Taxonomies Metabox.
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Settings_Lessons_Taxonomies extends AmrLms_Settings_Section {

		/**
		 * Protected constructor for class
		 *
		 * @since 2.4.0
		 */
		protected function __construct() {
			$this->settings_screen_id = 'amrlms-lessons_page_lessons-options';

			// The page ID (different than the screen ID).
			$this->settings_page_id = 'lessons-options';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_lessons_taxonomies';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_lessons_taxonomies';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'taxonomies';

			// Section label/header.
			$this->settings_section_label = sprintf(
				// translators: placeholder: Lesson.
				esc_html_x( '%s Taxonomies', 'placeholder: Lesson', 'amrlms' ),
				amrlms_get_custom_label( 'lesson' )
			);

			// Used to show the section description above the fields. Can be empty.
			$this->settings_section_description = sprintf(
				// translators: placeholder: lessons.
				esc_html_x( 'Control which taxonomies can be used to better organize your Amr LMS %s.', 'placeholder: Lessons', 'amrlms' ),
				amrlms_get_custom_label_lower( 'lessons' )
			);

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 2.4.0
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			if (
				! $this->setting_option_initialized
				&& empty( $this->setting_option_values )
			) {
				$this->setting_option_values = array(
					'al_lesson_category' => 'yes',
					'al_lesson_tag'      => 'yes',
					'wp_post_category'   => 'yes',
					'wp_post_tag'        => 'yes',
				);

				// If this is a new install we want to turn off WP Post Category/Tag.

				$al_prior_version = amrlms_data_upgrades_setting( 'prior_version' );
				if ( 'new' === $al_prior_version ) {
					$this->setting_option_values['wp_post_category'] = '';
					$this->setting_option_values['wp_post_tag']      = '';
				}
			}

			$this->setting_option_values = wp_parse_args(
				$this->setting_option_values,
				array(
					'al_lesson_category' => '',
					'al_lesson_tag'      => '',
					'wp_post_category'   => '',
					'wp_post_tag'        => '',
				)
			);
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 2.4.0
		 */
		public function load_settings_fields() {

			$this->setting_option_fields = array(
				'al_lesson_category' => array(
					'name'    => 'al_lesson_category',
					'type'    => 'checkbox-switch',
					'label'   => sprintf(
						// translators: placeholder: Lesson.
						esc_html_x( '%s Categories', 'placeholder: Lesson', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' )
					),
					'value'   => $this->setting_option_values['al_lesson_category'],
					'options' => array(
						''    => '',
						'yes' => sprintf(
							// translators: placeholder: Lesson.
							esc_html_x( 'Manage %s Categories via the Actions dropdown', 'placeholder: Lesson', 'amrlms' ),
							amrlms_get_custom_label( 'lesson' )
						),
					),
				),
				'al_lesson_tag'      => array(
					'name'    => 'al_lesson_tag',
					'type'    => 'checkbox-switch',
					'label'   => sprintf(
						// translators: placeholder: Lesson.
						esc_html_x( '%s Tags', 'placeholder: Lesson', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' )
					),
					'value'   => $this->setting_option_values['al_lesson_tag'],
					'options' => array(
						''    => '',
						'yes' => sprintf(
							// translators: placeholder: Lesson.
							esc_html_x( 'Manage %s Tags via the Actions dropdown', 'placeholder: Lesson', 'amrlms' ),
							amrlms_get_custom_label( 'lesson' )
						),
					),
				),
				'wp_post_category'   => array(
					'name'    => 'wp_post_category',
					'type'    => 'checkbox-switch',
					'label'   => esc_html__( 'WP Post Categories', 'amrlms' ),
					'value'   => $this->setting_option_values['wp_post_category'],
					'options' => array(
						''    => '',
						'yes' => esc_html__( 'Manage WP Categories via the Actions dropdown', 'amrlms' ),
					),
				),
				'wp_post_tag'        => array(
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
		AmrLms_Settings_Lessons_Taxonomies::add_section_instance();
	}
);
