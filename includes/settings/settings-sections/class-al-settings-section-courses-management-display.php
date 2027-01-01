<?php
/**
 * AmrLms Settings Section for Course Builder Metabox.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Sections
 */

use AmrLms\Core\Template\Template;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Courses_Management_Display' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Course Builder Metabox.
	 *
	 * @since 3.0.0
	 */
	class AmrLms_Settings_Courses_Management_Display extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 3.0.0
		 */
		protected function __construct() {
			// What screen ID are we showing on.
			$this->settings_screen_id = 'amrlms-courses_page_courses-options';

			// The page ID (different than the screen ID).
			$this->settings_page_id = 'courses-options';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_courses_management_display';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_courses_management_display';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'course_management_display';

			// Section label/header.
			$this->settings_section_label = sprintf(
				// translators: placeholder: Course.
				esc_html_x( 'Global %s Management & Display Settings', 'placeholder: Course', 'amrlms' ),
				AmrLms_Custom_Label::get_label( 'course' )
			);

			// Used to show the section description above the fields. Can be empty.
			$this->settings_section_description = sprintf(
				// translators: placeholder: course.
				esc_html_x( 'Control settings for %s creation, and visual organization', 'placeholder: course', 'amrlms' ),
				amrlms_get_custom_label_lower( 'course' )
			);

			// Define the deprecated Class and Fields.
			$this->settings_deprecated = array(
				'AmrLms_Settings_Courses_Builder' => array(
					'option_key' => 'amrlms_settings_courses_builder',
					'fields'     => array(
						'enabled'      => 'course_builder_enabled',
						'shared_steps' => 'course_builder_shared_steps',
						'per_page'     => 'course_builder_per_page',
					),
				),
				'AmrLms_Settings_Section_Lessons_Display_Order' => array(
					'option_key' => 'amrlms_settings_lessons_display_order',
					'fields'     => array(
						'posts_per_page' => 'course_pagination_lessons', // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page
						'order'          => 'lesson_topic_order',
						'orderby'        => 'lesson_topic_orderby',
					),
				),
			);

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 3.0.0
		 * @since 5.3.2 Defaults Prevent Video Skipping to off.
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			if (
				! $this->setting_option_initialized
				&& empty( $this->setting_option_values )
			) {
				$this->transition_deprecated_settings();

				$this->setting_option_values['course_builder_enabled']      = 'yes';
				$this->setting_option_values['course_builder_shared_steps'] = 'yes';
			}

			if ( ! isset( $this->setting_option_values['course_builder_enabled'] ) ) {
				$this->setting_option_values['course_builder_enabled'] = '';
			}

			if ( ! isset( $this->setting_option_values['course_builder_shared_steps'] ) ) {
				$this->setting_option_values['course_builder_shared_steps'] = '';
			}

			if ( ! isset( $this->setting_option_values['course_builder_per_page'] ) ) {
				$this->setting_option_values['course_builder_per_page'] = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
			}

			$this->setting_option_values['course_builder_per_page'] = absint( $this->setting_option_values['course_builder_per_page'] );
			if ( empty( $this->setting_option_values['course_builder_per_page'] ) ) {
				$this->setting_option_values['course_builder_per_page'] = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
			}

			if ( ! isset( $this->setting_option_values['course_pagination_lessons'] ) ) {
				if ( isset( $this->setting_option_values['lesson_per_page'] ) ) {
					$this->setting_option_values['course_pagination_lessons'] = absint( $this->setting_option_values['lesson_per_page'] );
				} else {
					$this->setting_option_values['course_pagination_lessons'] = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
				}
			}

			if ( ! isset( $this->setting_option_values['course_pagination_topics'] ) ) {
				// @phpstan-ignore-next-line -- It is indeed not nullable, but I don't want to touch it. Fix one day.
				if ( isset( $this->setting_option_values['course_pagination_lessons'] ) ) {
					$this->setting_option_values['course_pagination_topics'] = absint( $this->setting_option_values['course_pagination_lessons'] );
				} else {
					$this->setting_option_values['course_pagination_topics'] = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
				}
			}

			if ( ( AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE === $this->setting_option_values['course_pagination_lessons'] ) && ( AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE === $this->setting_option_values['course_pagination_topics'] ) ) {
				$this->setting_option_values['course_pagination_enabled'] = '';
			} else {
				$this->setting_option_values['course_pagination_enabled'] = 'yes';
			}

			if ( ! isset( $this->setting_option_values['lesson_topic_order'] ) ) {
				$this->setting_option_values['lesson_topic_order'] = 'ASC';
			}
			if ( ! isset( $this->setting_option_values['lesson_topic_orderby'] ) ) {
				$this->setting_option_values['lesson_topic_orderby'] = 'date';
			}

			if ( ( 'date' === $this->setting_option_values['lesson_topic_orderby'] ) && ( 'ASC' === $this->setting_option_values['lesson_topic_order'] ) ) {
				$this->setting_option_values['lesson_topic_order_enabled'] = '';
			} else {
				$this->setting_option_values['lesson_topic_order_enabled'] = 'yes';
			}

			if ( ! isset( $this->setting_option_values['course_mark_incomplete_enabled'] ) ) {
				if ( defined( 'AMRLMS_SHOW_MARK_INCOMPLETE' ) && true === AMRLMS_SHOW_MARK_INCOMPLETE ) {
					$this->setting_option_values['course_mark_incomplete_enabled'] = true;
				} else {
					$this->setting_option_values['course_mark_incomplete_enabled'] = false;
				}
			}

			if ( ! isset( $this->setting_option_values['course_completion_page'] ) ) {
				$this->setting_option_values['course_completion_page'] = '';
			}

			if ( ! isset( $this->setting_option_values['course_automatic_progression'] ) ) {
				$this->setting_option_values['course_automatic_progression'] = '';
			}

			if ( ! isset( $this->setting_option_values['video_prevent_skipping'] ) ) {
				$this->setting_option_values['video_prevent_skipping'] = '';
			}
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 3.0.0
		 * @since 5.3.2 Adds the Prevent Video Skipping setting.
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = array();

			if ( ( defined( 'AMRLMS_COURSE_BUILDER' ) ) && ( AMRLMS_COURSE_BUILDER === true ) ) {
				$this->setting_option_fields = array_merge(
					$this->setting_option_fields,
					array(
						'course_builder_enabled'      => array(
							'name'                => 'course_builder_enabled',
							'type'                => 'checkbox-switch',
							'label'               => sprintf(
								// translators: placeholder: Course.
								esc_html_x( '%s Builder', 'placeholder: Course', 'amrlms' ),
								amrlms_get_custom_label( 'course' )
							),
							'help_text'           => sprintf(
								// translators: placeholder: Lesson, Topic, Quiz, Course.
								esc_html_x( 'Manage all %1$s, %2$s, and %3$s associations within the %4$s Builder.', 'placeholder: Lesson, Topic, Quiz, Course.', 'amrlms' ),
								amrlms_get_custom_label( 'lesson' ),
								amrlms_get_custom_label( 'topic' ),
								amrlms_get_custom_label( 'quiz' ),
								amrlms_get_custom_label( 'course' )
							),
							'value'               => $this->setting_option_values['course_builder_enabled'],
							'options'             => array(
								'yes' => '',
							),
							'chial_section_state' => ( 'yes' === $this->setting_option_values['course_builder_enabled'] ) ? 'open' : 'closed',
						),
						'course_builder_per_page'     => array(
							'name'           => 'course_builder_per_page',
							'type'           => 'number',
							'label'          => esc_html__( 'Steps Displayed', 'amrlms' ),
							'value'          => $this->setting_option_values['course_builder_per_page'],
							'class'          => 'small-text',
							'input_label'    => esc_html__( 'per page', 'amrlms' ),
							'attrs'          => array(
								'step' => 1,
								'min'  => 0,
							),
							'parent_setting' => 'course_builder_enabled',
						),
						'course_builder_shared_steps' => array(
							'name'           => 'course_builder_shared_steps',
							'type'           => 'checkbox-switch',
							'label'          => sprintf(
								// translators: placeholder: Course.
								esc_html_x( 'Shared %s Steps', 'placeholder: Course', 'amrlms' ),
								amrlms_get_custom_label( 'course' )
							),
							'help_text'      => sprintf(
								wp_kses_post(
									// translators: placeholder: lessons, topics, quizzes, courses, course, URL to admin Permalinks.
									_x( 'Share steps (%1$s, %2$s, %3$s) across multiple %4$s. Progress is maintained on a per-%5$s basis.<br /><br />Note: Enabling this option will also enable the <a href="%6$s">nested permalinks</a> setting.', 'placeholder: lessons, topics, quizzes, courses, course, URL to admin Permalinks.', 'amrlms' )
								),
								amrlms_get_custom_label_lower( 'lessons' ),
								amrlms_get_custom_label_lower( 'topics' ),
								amrlms_get_custom_label_lower( 'quizzes' ),
								amrlms_get_custom_label_lower( 'courses' ),
								amrlms_get_custom_label_lower( 'course' ),
								admin_url( 'options-permalink.php#amrlms_settings_permalinks_nested_urls' )
							),
							'value'          => $this->setting_option_values['course_builder_shared_steps'],
							'options'        => array(
								''    => '',
								'yes' => sprintf(
									// translators: placeholders: Lesson, topics and quizzes, courses.
									esc_html_x( '%1$s, %2$s and %3$s can be shared across multiple %4$s', 'placeholders: Lesson, topics and quizzes, courses', 'amrlms' ),
									amrlms_get_custom_label( 'lessons' ),
									amrlms_get_custom_label_lower( 'topics' ),
									amrlms_get_custom_label_lower( 'quizzes' ),
									amrlms_get_custom_label_lower( 'courses' )
								),
							),
							'parent_setting' => 'course_builder_enabled',
						),
					)
				);
			}

			$this->setting_option_fields = array_merge(
				$this->setting_option_fields,
				array(
					'course_pagination_enabled' => array(
						'name'                => 'course_pagination_enabled',
						'type'                => 'checkbox-switch',
						'label'               => sprintf(
							// translators: placeholder: Course.
							esc_html_x( '%s Table Pagination', 'placeholder: Course', 'amrlms' ),
							amrlms_get_custom_label( 'course' )
						),
						'help_text'           => sprintf(
							// translators: placeholder: course, course.
							esc_html_x( 'Customize the pagination options for ALL %1$s content tables and %2$s navigation widgets.', 'placeholder: course, course', 'amrlms' ),
							amrlms_get_custom_label_lower( 'courses' ),
							amrlms_get_custom_label_lower( 'courses' )
						),
						'value'               => $this->setting_option_values['course_pagination_enabled'],
						'options'             => array(
							''    => sprintf(
								// translators: placeholder: default per page number.
								esc_html_x( 'Currently showing default pagination %d', 'placeholder: default per page number', 'amrlms' ),
								AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE
							),
							'yes' => '',
						),
						'chial_section_state' => ( 'yes' === $this->setting_option_values['course_pagination_enabled'] ) ? 'open' : 'closed',
					),
					'course_pagination_lessons' => array(
						'name'           => 'course_pagination_lessons',
						'type'           => 'number',
						'label'          => amrlms_get_custom_label( 'lessons' ),
						'value'          => $this->setting_option_values['course_pagination_lessons'],
						'class'          => 'small-text',
						'input_label'    => esc_html__( 'per page', 'amrlms' ),
						'attrs'          => array(
							'step' => 1,
							'min'  => 0,
						),
						'parent_setting' => 'course_pagination_enabled',
					),
					'course_pagination_topics'  => array(
						'name'           => 'course_pagination_topics',
						'type'           => 'number',
						'label'          => amrlms_get_custom_label( 'topics' ),
						'value'          => $this->setting_option_values['course_pagination_topics'],
						'class'          => 'small-text',
						'input_label'    => esc_html__( 'per page', 'amrlms' ),
						'attrs'          => array(
							'step' => 1,
							'min'  => 0,
						),
						'parent_setting' => 'course_pagination_enabled',
					),

				)
			);

			if ( 'yes' !== $this->setting_option_values['course_builder_enabled'] ) {
				$this->setting_option_fields = array_merge(
					$this->setting_option_fields,
					array(
						'lesson_topic_order_enabled' => array(
							'name'                => 'lesson_topic_order_enabled',
							'type'                => 'checkbox-switch',
							'label'               => sprintf(
								// translators: placeholder: Lesson, Topic.
								esc_html_x( '%1$s and %2$s Order', 'placeholder: Lesson, Topic', 'amrlms' ),
								amrlms_get_custom_label( 'lesson' ),
								amrlms_get_custom_label( 'topic' )
							),
							'help_text'           => sprintf(
								// translators: placeholder: lessons, topics.
								esc_html_x( 'Customize the display order of %1$s and %2$s.', 'placeholder: lessons, topics', 'amrlms' ),
								amrlms_get_custom_label_lower( 'lessons' ),
								amrlms_get_custom_label_lower( 'topics' )
							),
							'value'               => $this->setting_option_values['lesson_topic_order_enabled'],
							'options'             => array(
								''    => array(
									'label'       => sprintf(
										// translators: placeholder: Default Order By, Order.
										esc_html_x( 'Using default sorting by %1$s in %2$s order', 'placeholder: Default Order By, Order', 'amrlms' ),
										'<u>Date</u>',
										'<u>Ascending</u>'
									),
									'description' => '',
								),
								'yes' => array(
									'label'       => '',
									'description' => '',
								),
							),
							'chial_section_state' => ( 'yes' === $this->setting_option_values['lesson_topic_order_enabled'] ) ? 'open' : 'closed',
						),
						'lesson_topic_orderby'       => array(
							'name'           => 'lesson_topic_orderby',
							'type'           => 'select',
							'label'          => esc_html__( 'Sort By', 'amrlms' ),
							'value'          => $this->setting_option_values['lesson_topic_orderby'],
							'default'        => 'menu_order',
							'options'        => array(
								'menu_order' => esc_html__( 'Menu Order', 'amrlms' ),
								'date'       => esc_html__( 'Date', 'amrlms' ),
								'title'      => esc_html__( 'Title', 'amrlms' ),
							),
							'parent_setting' => 'lesson_topic_order_enabled',
						),
						'lesson_topic_order'         => array(
							'name'           => 'lesson_topic_order',
							'type'           => 'select',
							'label'          => esc_html__( 'Order Direction', 'amrlms' ),
							'value'          => $this->setting_option_values['lesson_topic_order'],
							'default'        => 'ASC',
							'options'        => array(
								'ASC'  => esc_html__( 'Ascending', 'amrlms' ),
								'DESC' => esc_html__( 'Descending', 'amrlms' ),
							),
							'parent_setting' => 'lesson_topic_order_enabled',
						),
					)
				);
			}

			$this->setting_option_fields = array_merge(
				$this->setting_option_fields,
				array(
					'course_mark_incomplete_enabled' => array(
						'name'      => 'course_mark_incomplete_enabled',
						'type'      => 'checkbox-switch',
						'label'     => sprintf(
							esc_html__( 'Mark Incomplete Enabled', 'amrlms' )
						),
						'help_text' => sprintf(
							// translators: placeholders: Lesson, Topic.
							esc_html_x( 'Allows to mark a %1$s / %2$s as incomplete', 'placeholders: Lesson, Topic', 'amrlms' ),
							amrlms_get_custom_label_lower( 'lesson' ),
							amrlms_get_custom_label_lower( 'topic' )
						),
						'value'     => $this->setting_option_values['course_mark_incomplete_enabled'],
						'options'   => array(
							'yes' => '',
						),
					),
					'course_completion_page'         => [
						'name'             => 'course_completion_page',
						'type'             => 'select',
						'label'            => sprintf(
							// translators: placeholder: Course.
							esc_html_x( 'Global %1$s Completion Page', 'placeholder: Course', 'amrlms' ),
							amrlms_get_custom_label( 'course' )
						),
						'help_text'        => sprintf(
							// translators: placeholders: course.
							esc_html_x(
								'The page students are redirected to after %1$s completion. Used when there is no individual %1$s completion page configured.',
								'placeholder: course',
								'amrlms'
							),
							amrlms_get_custom_label_lower( 'course' )
						),
						'value'            => $this->setting_option_values['course_completion_page'],
						'display_callback' => [ AmrLms_Settings_Section::class, 'display_pages_selector' ],
					],
					'course_automatic_progression'   => [
						'name'      => 'course_automatic_progression',
						'type'      => 'checkbox-switch',
						'label'     => sprintf(
							esc_html__( 'Automatic Progression', 'amrlms' )
						),
						'help_text' => sprintf(
							// translators: placeholders: lesson, topic, course.
							esc_html__( 'Automatically move users to the next step when they complete a %1$s or %2$s. When enabled, this skips the "Step Completed" message and takes users directly to the next %3$s step.', 'amrlms' ),
							amrlms_get_custom_label_lower( 'lesson' ),
							amrlms_get_custom_label_lower( 'topic' ),
							amrlms_get_custom_label_lower( 'course' )
						),
						'value'     => $this->setting_option_values['course_automatic_progression'],
						'options'   => [
							''    => __( 'Enabling this setting does not meet accessibility standards', 'amrlms' ),
							'yes' => Template::get_template(
								'components/icons/warning',
								[
									'classes' => [
										'al-accessibility-warning',
										'al-accessibility-warning--automatic-progression-enabled',
									],
								]
							) . __( 'Enabling this setting does not meet accessibility standards', 'amrlms' ),
						],
					],
					'video_prevent_skipping'         => [
						'name'      => 'video_prevent_skipping',
						'type'      => 'checkbox-switch',
						'label'     => esc_html__( 'Prevent Video Skipping', 'amrlms' ),
						'help_text' => esc_html__( 'Stops users from skipping ahead of what they have watched in YouTube and Vimeo videos that use Video Progression.', 'amrlms' ),
						'value'     => $this->setting_option_values['video_prevent_skipping'],
						'options'   => [
							'yes' => '',
						],
					],
				)
			);

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			global $wp_rewrite;
			if ( ! $wp_rewrite->using_permalinks() ) {
				$this->setting_option_fields['shared_steps']['value'] = '';
				$this->setting_option_fields['shared_steps']['attrs'] = array( 'disabled' => 'disabled' );
			}
			parent::load_settings_fields();
		}

		/**
		 * Intercept the WP options save logic and check that we have a valid nonce.
		 *
		 * @since 3.0.0
		 *
		 * @param array  $current_values Array of section fields values.
		 * @param array  $oal_values     Array of old values.
		 * @param string $option         Section option key should match $this->setting_option_key.
		 */
		public function section_pre_update_option( $current_values = '', $oal_values = '', $option = '' ) {
			if ( $option === $this->setting_option_key ) {
				$current_values = parent::section_pre_update_option( $current_values, $oal_values, $option );
				if ( $current_values !== $oal_values ) {
					// Manage Course Builder, Per Page, and Share Steps.
					if ( ( isset( $current_values['course_builder_enabled'] ) ) && ( 'yes' === $current_values['course_builder_enabled'] ) ) {
						$current_values['course_builder_per_page'] = absint( $current_values['course_builder_per_page'] );
					} else {
						$current_values['course_builder_shared_steps'] = '';
						$current_values['course_builder_per_page']     = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
					}

					if ( ( isset( $current_values['course_builder_shared_steps'] ) ) && ( 'yes' === $current_values['course_builder_shared_steps'] ) ) {
						$current_values['lesson_topic_order_enabled'] = '';
					}

					if ( ( isset( $current_values['course_pagination_enabled'] ) ) && ( 'yes' === $current_values['course_pagination_enabled'] ) ) {
						$current_values['course_pagination_lessons'] = absint( $current_values['course_pagination_lessons'] );
						$current_values['course_pagination_topics']  = absint( $current_values['course_pagination_topics'] );

						if ( ( AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE === $current_values['course_pagination_topics'] ) && ( AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE === $current_values['course_pagination_lessons'] ) ) {
							$current_values['course_pagination_enabled'] = '';
						}
					} else {
						$current_values['course_pagination_lessons'] = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
						$current_values['course_pagination_topics']  = AMRLMS_LMS_DEFAULT_WIDGET_PER_PAGE;
					}

					// Lesson and Topic Order and Order By.
					if ( ( isset( $current_values['lesson_topic_order_enabled'] ) ) && ( 'yes' === $current_values['lesson_topic_order_enabled'] ) ) {
						if ( ( ! isset( $current_values['lesson_topic_order'] ) ) || ( empty( $current_values['lesson_topic_order'] ) ) ) {
							$current_values['lesson_topic_order'] = 'ASC';
						}
						if ( ( ! isset( $current_values['lesson_topic_orderby'] ) ) || ( empty( $current_values['lesson_topic_orderby'] ) ) ) {
							$current_values['lesson_topic_orderby'] = 'date';
						}

						if ( ( 'ASC' === $current_values['lesson_topic_order'] ) && ( 'date' === $current_values['lesson_topic_orderby'] ) ) {
							$current_values['lesson_topic_order_enabled'] = '';
						}
					} else {
						$current_values['lesson_topic_order']   = 'ASC';
						$current_values['lesson_topic_orderby'] = 'date';
					}
				}

				if ( ( isset( $current_values['course_builder_enabled'] ) ) && ( 'yes' === $current_values['course_builder_enabled'] ) && ( isset( $current_values['course_builder_shared_steps'] ) ) && ( 'yes' === $current_values['course_builder_shared_steps'] ) ) {
					$al_permalink_options = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_Permalinks', 'nested_urls', 'no' );
					if ( 'yes' !== $al_permalink_options ) {
						AmrLms_Settings_Section::set_section_setting( 'AmrLms_Settings_Section_Permalinks', 'nested_urls', 'yes' );

						amrlms_setup_rewrite_flush();
					}
				}

				if ( ! isset( $current_values['course_mark_incomplete_enabled'] ) ) {
					$current_values['course_mark_incomplete_enabled'] = '';
				}

				if ( ! isset( $current_values['course_completion_page'] ) ) {
					$current_values['course_completion_page'] = '';
				}

				if ( ! isset( $current_values['course_automatic_progression'] ) ) {
					$current_values['course_automatic_progression'] = '';
				}
			}

			return $current_values;
		}
	}
}
add_action(
	'amrlms_settings_sections_init',
	function () {
		AmrLms_Settings_Courses_Management_Display::add_section_instance();
	}
);
