<?php
/**
 * AmrLms Settings Metabox for Course Display and Content Options.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Metaboxes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Metabox' ) ) && ( ! class_exists( 'AmrLms_Settings_Metabox_Course_Display_Content' ) ) ) {
	/**
	 * Class AmrLms Settings Metabox for Course Display and Content Options.
	 *
	 * @since 3.0.0
	 */
	class AmrLms_Settings_Metabox_Course_Display_Content extends AmrLms_Settings_Metabox {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			// What screen ID are we showing on.
			$this->settings_screen_id = 'amrlms-courses';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_metabox_key = 'amrlms-course-display-content-settings';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'Display and Content Options', 'amrlms' );

			// Used to show the section description above the fields. Can be empty.
			$this->settings_section_description = sprintf(
				// translators: placeholder: course.
				esc_html_x( 'Controls the look and feel of the %s and optional content settings', 'placeholder: course', 'amrlms' ),
				amrlms_get_custom_label_lower( 'course' )
			);

			add_filter( 'amrlms_metabox_save_fields_' . $this->settings_metabox_key, array( $this, 'filter_saved_fields' ), 30, 3 );

			// Map internal settings field ID to legacy field ID.
			$this->settings_fields_map = array(
				// New fields.
				'course_materials_enabled'      => 'course_materials_enabled',
				'course_materials_non_enrolled' => 'course_materials_non_enrolled',
				'course_lesson_order_enabled'   => 'course_lesson_order_enabled',
				'course_completion_page'        => 'course_completion_page',

				// Legacy fields.
				'course_materials'              => 'course_materials',
				'exam_challenge'                => 'exam_challenge',
				'course_disable_content_table'  => 'course_disable_content_table',
				'course_lesson_per_page'        => 'course_lesson_per_page',
				'course_lesson_per_page_custom' => 'course_lesson_per_page_custom',
				'course_topic_per_page_custom'  => 'course_topic_per_page_custom',
				'course_lesson_orderby'         => 'course_lesson_orderby',
				'course_lesson_order'           => 'course_lesson_order',
			);

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 3.0.0
		 */
		public function load_settings_values() {
			global $amrlms_lms;

			parent::load_settings_values();
			if ( true === $this->settings_values_loaded ) {

				if ( ! isset( $this->setting_option_values['course_materials_enabled'] ) ) {
					$this->setting_option_values['course_materials_enabled'] = '';
					if ( ( isset( $this->setting_option_values['course_materials'] ) ) && ( ! empty( $this->setting_option_values['course_materials'] ) ) ) {
						$this->setting_option_values['course_materials_enabled'] = 'on';
					}
				}

				if ( ! isset( $this->setting_option_values['course_materials'] ) ) {
					$this->setting_option_values['course_materials'] = '';
				}

				// Keep the legacy default: materials are visible to non-enrolled users unless explicitly disabled.
				$raw_course_settings = amrlms_get_setting( $this->_post );
				if ( ( ! is_array( $raw_course_settings ) ) || ( ! array_key_exists( 'course_materials_non_enrolled', $raw_course_settings ) ) ) {
					$this->setting_option_values['course_materials_non_enrolled'] = 'on';
				}

				if ( ! isset( $this->setting_option_values['course_disable_content_table'] ) ) {
					$this->setting_option_values['course_disable_content_table'] = '';
				}

				if ( ! isset( $this->setting_option_values['course_lesson_per_page'] ) ) {
					$this->setting_option_values['course_lesson_per_page'] = '';
				}

				if ( $this->setting_option_values['course_lesson_per_page'] === 'on' ) {
					$this->setting_option_values['course_lesson_per_page_custom'] = absint( $this->setting_option_values['course_lesson_per_page_custom'] );
					$this->setting_option_values['course_topic_per_page_custom']  = absint( $this->setting_option_values['course_topic_per_page_custom'] );
				} else {
					$this->setting_option_values['course_lesson_per_page_custom'] = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Management_Display', 'course_pagination_lessons' );
					$this->setting_option_values['course_topic_per_page_custom']  = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Courses_Management_Display', 'course_pagination_topics' );
				}

				if ( ! isset( $this->setting_option_values['course_lesson_orderby'] ) ) {
					$this->setting_option_values['course_lesson_orderby'] = amrlms_get_setting( get_the_ID(), 'course_lesson_orderby' );
				}
				if ( ! isset( $this->setting_option_values['course_lesson_order'] ) ) {
					$this->setting_option_values['course_lesson_order'] = amrlms_get_setting( get_the_ID(), 'course_lesson_order' );
				}

				if ( ! isset( $this->setting_option_values['course_lesson_order_enabled'] ) ) {
					$this->setting_option_values['course_lesson_order_enabled'] = '';
				}

				if ( ( isset( $this->setting_option_values['course_lesson_orderby'] ) ) && ( ! empty( $this->setting_option_values['course_lesson_orderby'] ) ) || ( isset( $this->setting_option_values['course_lesson_order'] ) ) && ( ! empty( $this->setting_option_values['course_lesson_order'] ) ) ) {
					$this->setting_option_values['course_lesson_order_enabled'] = 'on';
				}

				if ( ! isset( $this->setting_option_values['course_completion_page'] ) ) {
					$this->setting_option_values['course_completion_page'] = '';
				}

				$this->setting_option_values['exam_challenge'] = (int) amrlms_get_course_exam_challenge( $this->_post->ID );

			}

			// Ensure all settings fields are present.
			foreach ( $this->settings_fields_map as $_internal => $_external ) {
				if ( ! isset( $this->setting_option_values[ $_internal ] ) ) {
					$this->setting_option_values[ $_internal ] = '';
				}
			}
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 3.0.0
		 */
		public function load_settings_fields() {
			global $amrlms_lms;

			$course_lessons_options_labels = array(
				'orderby' => AmrLms_Settings_Section::get_section_setting_select_option_label( 'AmrLms_Settings_Section_Lessons_Display_Order', 'orderby' ),
				'order'   => AmrLms_Settings_Section::get_section_setting_select_option_label( 'AmrLms_Settings_Section_Lessons_Display_Order', 'order' ),
			);

			$select_exam_challenge_options         = array();
			$select_exam_challenge_query_data_json = '';

			/** This filter is documented in includes/class-al-lms.php */
			if ( amrlms_use_select2_lib() ) {
				$select_exam_challenge_options_default = sprintf(
					// translators: placeholder: Exam.
					esc_html_x( 'Search or select a %s…', 'placeholder: Exam', 'amrlms' ),
					amrlms_get_custom_label( 'exam' )
				);

				if ( ! empty( $this->setting_option_values['exam_challenge'] ) ) {
					$exam_post = get_post( absint( $this->setting_option_values['exam_challenge'] ) );
					if ( ( $exam_post ) && ( is_a( $exam_post, 'WP_Post' ) ) ) {
						$select_exam_challenge_options[ $exam_post->ID ] = amrlms_format_step_post_title_with_status_label( $exam_post );
					}
				}

				if ( amrlms_use_select2_lib_ajax_fetch() ) {
					$select_exam_challenge_query_data_json = $this->buial_settings_select2_lib_ajax_fetch_json(
						array(
							'query_args'       => array(
								'post_type'           => amrlms_get_post_type_slug( 'exam' ),
								'al_include_selected' => absint( $this->setting_option_values['exam_challenge'] ),
								'meta_query'          => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
									array(
										'key'     => 'exam_challenge_course_show',
										'compare' => 'NOT EXISTS',
									),
								),
							),
							'settings_element' => array(
								'settings_parent_class' => get_parent_class( __CLASS__ ),
								'settings_class'        => __CLASS__,
								'settings_field'        => 'exam_challenge',
							),
						)
					);
				}
			} else {
				$select_exam_challenge_options_default = array(
					'' => sprintf(
						// translators: placeholder: Exam.
						esc_html_x( 'Select %s', 'placeholder: Exam', 'amrlms' ),
						amrlms_get_custom_label( 'exam' )
					),
				);
			}

			$this->setting_option_fields = array(
				'course_materials_enabled'      => array(
					'name'                => 'course_materials_enabled',
					'type'                => 'checkbox-switch',
					'label'               => sprintf(
						// translators: placeholder: Course.
						esc_html_x( '%s Materials', 'placeholder: Course', 'amrlms' ),
						amrlms_get_custom_label( 'course' )
					),
					'help_text'           => sprintf(
						// translators: placeholder: course.
						esc_html_x( 'List and display support materials for the %s. This is visible to all users (including non-enrollees) by default.', 'placeholder: course', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' )
					),
					'value'               => $this->setting_option_values['course_materials_enabled'],
					'default'             => '',
					'options'             => array(
						'on' => sprintf(
							// translators: placeholder: Course.
							esc_html_x( 'Any content added below is displayed on the main %s page', 'placeholder: Course', 'amrlms' ),
							amrlms_get_custom_label( 'course' )
						),
						''   => '',

					),
					'chial_section_state' => ( 'on' === $this->setting_option_values['course_materials_enabled'] ) ? 'open' : 'closed',
					'rest'                => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key'   => 'materials_enabled',
								'description' => esc_html__( 'Supplemental Materials Enabled', 'amrlms' ),
								'type'        => 'boolean',
								'default'     => false,
							),
						),
					),
				),
				'course_materials'              => array(
					'name'           => 'course_materials',
					'type'           => 'wpeditor',
					'parent_setting' => 'course_materials_enabled',
					'value'          => $this->setting_option_values['course_materials'],
					'default'        => '',
					'placeholder'    => esc_html__( 'Add a list of needed documents or URLs. This field supports HTML.', 'amrlms' ),
					'editor_args'    => array(
						'textarea_name' => $this->settings_metabox_key . '[course_materials]',
						'textarea_rows' => 3,
					),
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'arg_options' => [
									'sanitize_callback' => null, // Note: sanitization performed in rest_pre_insert_filter().
									'validate_callback' => null,
								],
								'default'     => '',
								'description' => esc_html__( 'Supplemental Materials', 'amrlms' ),
								'fieal_key'   => 'materials',
								'format'      => 'html',
								'type'        => 'string',
							),
						),
					),
				),
				'course_materials_non_enrolled' => array(
					'name'           => 'course_materials_non_enrolled',
					'type'           => 'checkbox-switch',
					'label'          => esc_html__( 'Visible to Non-Enrolled Users', 'amrlms' ),
					'help_text'      => sprintf(
						// translators: placeholder: course.
						esc_html_x( 'Enable to show the %s materials to all users, including non-enrolled users. Disable to show them to enrolled users only.', 'placeholder: course', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' )
					),
					'value'          => $this->setting_option_values['course_materials_non_enrolled'],
					'default'        => 'on',
					'options'        => array(
						'on' => esc_html__( 'Visible to all users (including non-enrollees)', 'amrlms' ),
						''   => esc_html__( 'Only visible to enrolled users', 'amrlms' ),
					),
					'parent_setting' => 'course_materials_enabled',
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key'   => 'materials_non_enrolled',
								'description' => sprintf(
									// translators: placeholder: Course.
									esc_html_x( '%s Materials Visible to Non-Enrolled Users', 'placeholder: Course', 'amrlms' ),
									amrlms_get_custom_label( 'course' )
								),
								'type'        => 'boolean',
								'default'     => true,
							),
						),
					),
				),
				'exam_challenge'                => array(
					'name'        => 'exam_challenge',
					'type'        => 'select',
					'label'       => sprintf(
						'%s',
						amrlms_get_custom_label( 'exam' )
					),
					'default'     => '',
					'value'       => $this->setting_option_values['exam_challenge'],
					'options'     => $select_exam_challenge_options,
					'placeholder' => $select_exam_challenge_options_default,
					'attrs'       => array(
						'data-select2-query-data' => $select_exam_challenge_query_data_json,
					),
					'rest'        => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'type'    => 'integer',
								'default' => 0,
							),
						),
					),
				),
				'course_disable_content_table'  => array(
					'name'      => 'course_disable_content_table',
					'label'     => sprintf(
						// translators: placeholder: Course.
						esc_html_x( '%s Content', 'placeholder: Course', 'amrlms' ),
						amrlms_get_custom_label( 'course' )
					),
					'type'      => 'radio',
					'default'   => '',
					'help_text' => sprintf(
						// translators: placeholder: Course.
						esc_html_x( 'Choose whether to display the %s content table to ALL users or only enrollees', 'placeholder: Course', 'amrlms' ),
						amrlms_get_custom_label( 'course' )
					),
					'options'   => array(
						''   => esc_html__( 'Always visible', 'amrlms' ),
						'on' => esc_html__( 'Only visible to enrollees', 'amrlms' ),
					),
					'value'     => $this->setting_option_values['course_disable_content_table'],
					'rest'      => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key'   => 'disable_content_table',
								'description' => sprintf(
									// translators: placeholder: Course.
									esc_html_x( 'Disable %s Content Table', 'placeholder: Course', 'amrlms' ),
									amrlms_get_custom_label( 'course' )
								),
								'type'        => 'boolean',
								'default'     => false,
							),
						),
					),
				),

				'course_lesson_per_page'        => array(
					'name'                => 'course_lesson_per_page',
					'label'               => esc_html__( 'Custom Pagination', 'amrlms' ),
					'type'                => 'checkbox-switch',
					'help_text'           => sprintf(
						// translators: placeholders: course, course.
						esc_html_x( 'Customize the pagination options for this %1$s content table and %2$s navigation widget.', 'placeholders: course, course', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' ),
						amrlms_get_custom_label_lower( 'course' )
					),
					'options'             => array(
						''   => esc_html__( 'Currently showing default pagination', 'amrlms' ),
						'on' => '',
					),
					'value'               => $this->setting_option_values['course_lesson_per_page'],
					'chial_section_state' => $this->setting_option_values['course_lesson_per_page'] === 'on' ? 'open' : 'closed',
					'rest'                => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key' => 'lessons_per_page',
								'type'      => 'boolean',
								'default'   => false,
							),
						),
					),
				),
				'course_lesson_per_page_custom' => array(
					'name'           => 'course_lesson_per_page_custom',
					'type'           => 'number',
					'class'          => 'small-text',
					'label'          => amrlms_get_custom_label( 'lessons' ),
					'input_label'    => esc_html__( 'per page', 'amrlms' ),
					'value'          => $this->setting_option_values['course_lesson_per_page_custom'],
					'default'        => '',
					'attrs'          => array(
						'step' => 1,
						'min'  => 0,
					),
					'parent_setting' => 'course_lesson_per_page',
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key'   => 'lesson_per_page_custom',
								// translators: placeholder: Lessons per page.
								'description' => sprintf( esc_html_x( '%s per page', 'placeholder: Lessons per page', 'amrlms' ), amrlms_get_custom_label( 'lessons' ) ),
								'type'        => 'integer',
								'default'     => (int) $this->setting_option_values['course_lesson_per_page_custom'],
							),
						),
					),
				),
				'course_topic_per_page_custom'  => array(
					'name'           => 'course_topic_per_page_custom',
					'type'           => 'number',
					'class'          => 'small-text',
					'label'          => amrlms_get_custom_label( 'topics' ),
					'input_label'    => esc_html__( 'per page', 'amrlms' ),
					'default'        => '',
					'value'          => $this->setting_option_values['course_topic_per_page_custom'],
					'attrs'          => array(
						'step' => 1,
						'min'  => 0,
					),
					'parent_setting' => 'course_lesson_per_page',
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key'   => 'topic_per_page_custom',
								// translators: placeholder: Topics per page.
								'description' => sprintf( esc_html_x( '%s per page', 'placeholder: Topics per page', 'amrlms' ), amrlms_get_custom_label( 'topics' ) ),
								'type'        => 'integer',
								'default'     => (int) $this->setting_option_values['course_topic_per_page_custom'],
							),
						),
					),
				),

				'course_lesson_order_enabled'   => array(
					'name'                => 'course_lesson_order_enabled',
					'label'               => sprintf(
						// translators: placeholder: Lesson.
						esc_html_x( 'Custom %s Order', 'placeholder: Lesson', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' )
					),
					'type'                => 'checkbox-switch',
					'help_text'           => sprintf(
						// translators: placeholders: lessons, topics.
						esc_html_x( 'Customize the display order of %1$s and %2$s.', 'placeholders: lessons, topics', 'amrlms' ),
						amrlms_get_custom_label_lower( 'lessons' ),
						amrlms_get_custom_label_lower( 'topics' )
					),
					'options'             => array(
						''   => sprintf(
							// translators: placeholder: lesson order by, lesson order direction labels.
							esc_html_x( 'Using default sorting by %1$s in %2$s order', 'placeholder: lesson order by, lesson order direction labels', 'amrlms' ),
							'<em>' .
							AmrLms_Settings_Section::get_section_setting_select_option_label( 'AmrLms_Settings_Section_Lessons_Display_Order', 'orderby' )
							. '</em>',
							'<em>' .
							AmrLms_Settings_Section::get_section_setting_select_option_label( 'AmrLms_Settings_Section_Lessons_Display_Order', 'order' )
							. '</em>'
						),
						'on' => '',
					),
					'value'               => $this->setting_option_values['course_lesson_order_enabled'],
					'chial_section_state' => ( 'on' === $this->setting_option_values['course_lesson_order_enabled'] ) ? 'open' : 'closed',
					'rest'                => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key' => 'lesson_order_enabled',
								'type'      => 'boolean',
								'default'   => false,
							),
						),
					),
				),

				'course_lesson_orderby'         => array(
					'name'           => 'course_lesson_orderby',
					'label'          => esc_html__( 'Sort By', 'amrlms' ),
					'type'           => 'select',
					'options'        => array(
						''           => esc_html__( 'Use Default', 'amrlms' ) . ' ( ' . $course_lessons_options_labels['orderby'] . ' )',
						'title'      => esc_html__( 'Title', 'amrlms' ),
						'date'       => esc_html__( 'Date', 'amrlms' ),
						'menu_order' => esc_html__( 'Menu Order', 'amrlms' ),
					),
					'default'        => '',
					'value'          => $this->setting_option_values['course_lesson_orderby'],
					'parent_setting' => 'course_lesson_order_enabled',
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key' => 'lesson_orderby',
								'type'      => 'string',
								'default'   => '',
								'enum'      => array(
									'default',
									'title',
									'date',
									'menu_order',
								),
							),
						),
					),
				),
				'course_lesson_order'           => array(
					'name'           => 'course_lesson_order',
					'label'          => esc_html__( 'Order Direction', 'amrlms' ),
					'type'           => 'select',
					'options'        => array(
						''     => esc_html__( 'Use Default', 'amrlms' ) . ' ( ' . $course_lessons_options_labels['order'] . ' )',
						'ASC'  => esc_html__( 'Ascending', 'amrlms' ),
						'DESC' => esc_html__( 'Descending', 'amrlms' ),
					),
					'default'        => '',
					'value'          => $this->setting_option_values['course_lesson_order'],
					'parent_setting' => 'course_lesson_order_enabled',
					'rest'           => array(
						'show_in_rest' => AmrLms_REST_API::enabled(),
						'rest_args'    => array(
							'schema' => array(
								'fieal_key' => 'lesson_order',
								'type'      => 'string',
								'default'   => '',
								'enum'      => array(
									'asc',
									'desc',
								),
							),
						),
					),
				),

				'course_completion_page' => [
					'name'             => 'course_completion_page',
					'type'             => 'select',
					'label'            => sprintf(
						// translators: placeholder: Course.
						esc_html_x( '%1$s Completion Page', 'placeholder: Course', 'amrlms' ),
						amrlms_get_custom_label( 'course' )
					),
					'help_text'        => sprintf(
						// translators: placeholder: course.
						esc_html_x(
							'The page students are redirected to after %1$s completion. Overrides the global %1$s completion page if configured.',
							'placeholder: course',
							'amrlms'
						),
						amrlms_get_custom_label_lower( 'course' )
					),
					'value'            => $this->setting_option_values['course_completion_page'],
					'display_callback' => [ AmrLms_Settings_Section::class, 'display_pages_selector' ],
				],
			);

			if ( amrlms_is_course_builder_enabled() ) {
				unset( $this->setting_option_fields['course_lesson_order_enabled'] );
				unset( $this->setting_option_fields['course_lesson_orderby'] );
				unset( $this->setting_option_fields['course_lesson_order'] );
			}

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_metabox_key );

			parent::load_settings_fields();
		}

		/**
		 * Filter settings values for metabox before save to database.
		 *
		 * @since 3.0.0
		 *
		 * @param array  $settings_values Array of settings values.
		 * @param string $settings_metabox_key Metabox key.
		 * @param string $settings_screen_id Screen ID.
		 *
		 * @return array $settings_values.
		 */
		public function filter_saved_fields( $settings_values = array(), $settings_metabox_key = '', $settings_screen_id = '' ) {
			if ( ( $settings_screen_id === $this->settings_screen_id ) && ( $settings_metabox_key === $this->settings_metabox_key ) ) {

				/**
				 * Check the Course Materials set course_materials_enabled/course_materials. If 'course_materials_enabled' setting is
				 * 'on' then make sure 'course_materials' is not empty.
				 */
				if ( ! isset( $settings_values['course_materials_enabled'] ) ) {
					$settings_values['course_materials_enabled'] = '';
				}

				if ( ! isset( $settings_values['course_materials'] ) ) {
					$settings_values['course_materials'] = '';
				}

				if ( ! isset( $settings_values['course_materials_non_enrolled'] ) ) {
					$settings_values['course_materials_non_enrolled'] = '';
				}

				if ( 'on' !== $settings_values['course_materials_enabled'] ) {
					$settings_values['course_materials'] = '';
				}

				if ( ( 'on' === $settings_values['course_materials_enabled'] ) && ( empty( $settings_values['course_materials'] ) ) ) {
					$settings_values['course_materials_enabled'] = '';
				}

				/**
				 * Check the Lessons Per Page set course_lesson_per_page/course_lesson_per_page_custom. If 'course_lesson_per_page' setting is
				 * 'on' then make sure 'course_lesson_per_page_custom' is not empty.
				 */
				if ( ! isset( $settings_values['course_lesson_per_page'] ) ) {
					$settings_values['course_lesson_per_page'] = '';
				}

				if ( ! isset( $settings_values['course_lesson_per_page_custom'] ) ) {
					$settings_values['course_lesson_per_page_custom'] = '';
				}
				if ( ! isset( $settings_values['course_topic_per_page_custom'] ) ) {
					$settings_values['course_topic_per_page_custom'] = '';
				}

				if ( empty( $settings_values['course_lesson_per_page'] ) ) {
					$settings_values['course_lesson_per_page_custom'] = '';
					$settings_values['course_topic_per_page_custom']  = '';
				} else {
					$settings_values['course_lesson_per_page_custom'] = $this->resolve_per_page_value(
						$settings_values['course_lesson_per_page_custom'],
						'course_pagination_lessons'
					);
					$settings_values['course_topic_per_page_custom'] = $this->resolve_per_page_value(
						$settings_values['course_topic_per_page_custom'],
						'course_pagination_topics'
					);
				}

				if ( ! isset( $settings_values['course_lesson_order_enabled'] ) ) {
					$settings_values['course_lesson_order_enabled'] = '';
				}

				if ( ! isset( $settings_values['course_lesson_orderby'] ) ) {
					$settings_values['course_lesson_orderby'] = '';
				}

				if ( ! isset( $settings_values['course_lesson_order'] ) ) {
					$settings_values['course_lesson_order'] = '';
				}

				if ( 'on' === $settings_values['course_lesson_order_enabled'] ) {
					if ( ( empty( $settings_values['course_lesson_orderby'] ) ) || ( empty( $settings_values['course_lesson_order'] ) ) ) {
						$settings_values['course_lesson_order_enabled'] = '';
					}
				}

				if ( empty( $settings_values['course_lesson_order_enabled'] ) ) {
					$settings_values['course_lesson_orderby'] = '';
					$settings_values['course_lesson_order']   = '';
				}

				if ( ! isset( $settings_values['course_completion_page'] ) ) {
					$settings_values['course_completion_page'] = '';
				}

				if ( (int) $settings_values['exam_challenge'] !== (int) $this->setting_option_values['exam_challenge'] ) {
					if ( ! empty( $this->setting_option_values['exam_challenge'] ) ) {
						amrlms_update_setting( (int) $this->setting_option_values['exam_challenge'], 'exam_challenge_course_show', '' );
					}
					if ( ! empty( $settings_values['exam_challenge'] ) ) {
						amrlms_update_setting( (int) $settings_values['exam_challenge'], 'exam_challenge_course_show', $this->_post->ID );
					}
				}

				/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
				$settings_values = apply_filters( 'amrlms_settings_save_values', $settings_values, $this->settings_metabox_key );
			}

			return $settings_values;
		}

		/**
		 * Resolves a Custom Pagination per-page value, falling back to the global default
		 * when the submitted value is not a positive integer.
		 *
		 * @since 5.1.7
		 *
		 * @param int|string $value              Submitted per-page value.
		 * @param string     $global_setting_key Global pagination setting key to fall back to
		 *                                       ('course_pagination_lessons' | 'course_pagination_topics').
		 *
		 * @return int A positive per-page value.
		 */
		private function resolve_per_page_value( $value, string $global_setting_key ): int {
			$value = absint( $value );

			if ( $value < 1 ) {
				$value = absint(
					AmrLms_Settings_Section::get_section_setting(
						'AmrLms_Settings_Courses_Management_Display',
						$global_setting_key
					)
				);
			}

			if ( $value < 1 ) {
				$value = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
			}

			return $value;
		}

		// End of functions.
	}

	add_filter(
		'amrlms_post_settings_metaboxes_init_' . amrlms_get_post_type_slug( 'course' ),
		function( $metaboxes = array() ) {
			if ( ( ! isset( $metaboxes['AmrLms_Settings_Metabox_Course_Display_Content'] ) ) && ( class_exists( 'AmrLms_Settings_Metabox_Course_Display_Content' ) ) ) {
				$metaboxes['AmrLms_Settings_Metabox_Course_Display_Content'] = AmrLms_Settings_Metabox_Course_Display_Content::add_metabox_instance();
			}

			return $metaboxes;
		},
		50,
		1
	);
}
