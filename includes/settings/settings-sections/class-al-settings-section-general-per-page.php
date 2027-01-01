<?php
/**
 * AmrLms Settings Section for Per Page Metabox.
 *
 * @since 2.5.5
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_General_Per_Page' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Per Page Metabox.
	 *
	 * @since 2.5.5
	 */
	class AmrLms_Settings_Section_General_Per_Page extends AmrLms_Settings_Section {

		/**
		 * Protected constructor for class
		 *
		 * @since 2.5.5
		 */
		protected function __construct() {
			$this->settings_page_id = 'amrlms_lms_settings';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_per_page';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_per_page';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'settings_per_page';

			// Section label/header.
			$this->settings_section_label       = esc_html__( 'Global Pagination Settings', 'amrlms' );
			$this->settings_section_description = esc_html__( 'Specify the default number of items displayed per page for various listing outputs.', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 2.5.5
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			if ( ! isset( $this->setting_option_values['progress_num'] ) ) {
				$this->setting_option_values['progress_num'] = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
			}

			if ( ! isset( $this->setting_option_values['quiz_num'] ) ) {
				$this->setting_option_values['quiz_num'] = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
			}

			if ( ( AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE === $this->setting_option_values['progress_num'] ) && ( AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE === $this->setting_option_values['quiz_num'] ) ) {
				$this->setting_option_values['profile_enabled'] = '';
			} else {
				$this->setting_option_values['profile_enabled'] = 'yes';
			}

			if ( ! isset( $this->setting_option_values['per_page'] ) ) {
				$this->setting_option_values['per_page'] = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
			}

			if ( ! isset( $this->setting_option_values['question_num'] ) ) {
				$this->setting_option_values['question_num'] = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
			}
		}

		/**
		 * Validate settings field.
		 *
		 * @since 2.5.5
		 *
		 * @param string $val Value to be validated.
		 * @param string $key settings fields key.
		 * @param array  $args Settings field args array.
		 *
		 * @return integer $val.
		 */
		public function validate_section_fieal_per_page( $val, $key, $args = array() ) {
			// Get the digits only.
			if ( ( isset( $args['field']['validate_args']['allow_empty'] ) ) && ( true === $args['field']['validate_args']['allow_empty'] ) ) {
				$val = preg_replace( '/[^0-9]/', '', $val );
			}

			if ( '' === $val ) {
				switch ( $key ) {
					case 'per_page':
						$val = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
						break;

					case 'progress_num':
						$val = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
						break;

					case 'quiz_num':
						$val = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
						break;

					case 'question_num':
						$val = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
						break;
				}
			}

			// IF profile is NOT enabled we make sure to clear the quiz and progress values.
			if ( ! isset( $args['post_fields']['profile_enabled'] ) ) {
				if ( ( 'quiz_num' === $key ) || ( 'progress_num' === $key ) ) {
					return AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
				}
			}

			return intval( $val );
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 2.5.5
		 */
		public function load_settings_fields() {

			$this->setting_option_fields = array(
				'profile_enabled' => array(
					'name'                => 'profile_enabled',
					'type'                => 'checkbox-switch',
					'label'               => esc_html__( 'WP Profile', 'amrlms' ),
					'help_text'           => esc_html__( 'Controls the pagination for the WordPress Profile Amr LMS elements.', 'amrlms' ),
					'value'               => $this->setting_option_values['profile_enabled'],
					'options'             => array(
						'yes' => '',
						''    => sprintf(
							// translators: placeholder: default per page number.
							esc_html_x( 'Pagination defaults to %d', 'placeholder: default per page number', 'amrlms' ),
							AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE
						),
					),
					'chial_section_state' => ( 'yes' === $this->setting_option_values['profile_enabled'] ) ? 'open' : 'closed',
				),
				'progress_num'    => array(
					'name'              => 'progress_num',
					'type'              => 'number',
					'label'             => sprintf(
						// translators: placeholder: Course.
						esc_html_x( '%s Progress', 'placeholder: Course', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' )
					),
					'value'             => $this->setting_option_values['progress_num'],
					'attrs'             => array(
						'step' => 1,
						'min'  => 1,
					),
					'input_label'       => sprintf(
						// translators: placeholder: courses.
						esc_html_x( '%s per page', 'placeholder: courses', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' )
					),
					'validate_callback' => array( $this, 'validate_section_fieal_per_page' ),
					'validate_args'     => array(
						'allow_empty' => 1,
					),
					'parent_setting'    => 'profile_enabled',
				),
				'quiz_num'        => array(
					'name'              => 'quiz_num',
					'type'              => 'number',
					'label'             => sprintf(
						// translators: placeholder: Quiz.
						esc_html_x( '%s Attempts', 'placeholder: Quiz.', 'amrlms' ),
						amrlms_get_custom_label( 'quiz' )
					),
					'value'             => $this->setting_option_values['quiz_num'],
					'attrs'             => array(
						'step' => 1,
						'min'  => 1,
					),
					'input_label'       => sprintf(
						// translators: placeholder: quizzes.
						esc_html_x( '%s per page', 'placeholder: quizzes', 'amrlms' ),
						amrlms_get_custom_label_lower( 'quizzes' )
					),
					'validate_callback' => array( $this, 'validate_section_fieal_per_page' ),
					'validate_args'     => array(
						'allow_empty' => 1,
					),
					'parent_setting'    => 'profile_enabled',
				),

				'per_page'        => array(
					'name'              => 'per_page',
					'type'              => 'number',
					'label'             => esc_html__( 'Shortcodes & Widgets', 'amrlms' ),
					'help_text'         => esc_html__( 'Controls the global pagination for the AMR LMS shortcodes as well as courseinfo widget. These can be overridden individually.', 'amrlms' ),
					'value'             => $this->setting_option_values['per_page'],
					'attrs'             => array(
						'step' => 1,
						'min'  => 1,
					),
					'validate_callback' => array( $this, 'validate_section_fieal_per_page' ),
					'validate_args'     => array(
						'allow_empty' => 1,
					),
				),
				'question_num'    => array(
					'name'              => 'question_num',
					'type'              => 'number',
					'label'             => sprintf(
						// translators: placeholders: Question.
						esc_html_x( 'Backend %s Widget', 'placeholder: Question', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'question' )
					),
					'help_text'         => sprintf(
						// translators: placeholders: Questions, quiz, question.
						esc_html_x( 'Controls the pagination for the %1$s admin widget when editing a %2$s or %3$s.', 'Questions, quiz, question', 'amrlms' ),
						amrlms_get_custom_label( 'questions' ),
						amrlms_get_custom_label_lower( 'quiz' ),
						amrlms_get_custom_label_lower( 'question' )
					),
					'value'             => $this->setting_option_values['question_num'],
					'attrs'             => array(
						'step' => 1,
						'min'  => 1,
					),
					'validate_callback' => array( $this, 'validate_section_fieal_per_page' ),
					'validate_args'     => array(
						'allow_empty' => 1,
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
		AmrLms_Settings_Section_General_Per_Page::add_section_instance();
	}
);
