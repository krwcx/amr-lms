<?php
/**
 * AmrLms Settings Section for Custom Labels Metabox.
 *
 * @since 2.4.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Custom_Labels' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Custom Labels Metabox.
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Settings_Section_Custom_Labels extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 2.4.0
		 */
		protected function __construct() {
			$this->settings_page_id = 'amrlms_lms_advanced';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_custom_labels';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_custom_labels';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'settings_custom_labels';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'Custom Labels', 'amrlms' );

			$this->reset_confirm_message = esc_html__( 'Are you sure want to reset the custom labels?', 'amrlms' );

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
				$amrlms_custom_label_settings = get_option( 'amrlms_custom_label_settings' );

				$this->setting_option_values = is_array( $amrlms_custom_label_settings ) ? $amrlms_custom_label_settings : [];
			}

			if ( ( isset( $_GET['action'] ) ) && ( 'al_reset_settings' === $_GET['action'] ) && ( isset( $_GET['page'] ) ) && ( $_GET['page'] === $this->settings_page_id ) ) {
				if ( ( isset( $_GET['al_wpnonce'] ) ) && ( ! empty( $_GET['al_wpnonce'] ) ) ) {
					if ( wp_verify_nonce( $_GET['al_wpnonce'], get_current_user_id() . '-' . $this->setting_option_key ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
						if ( ! empty( $this->setting_option_values ) ) {
							foreach ( $this->setting_option_values as $key => $val ) {
								$this->setting_option_values[ $key ] = '';
							}
							$this->save_settings_values();
						}

						$reload_url = remove_query_arg( array( 'action', 'al_wpnonce' ) );
						amrlms_safe_redirect( $reload_url );
					}
				}
			}
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 2.4.0
		 */
		public function load_settings_fields() {

			$this->setting_option_fields = array(
				'course'                                   => array(
					'name'      => 'course',
					'type'      => 'text',
					'label'     => esc_html__( 'Course', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "course" (singular).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['course'] ) ? $this->setting_option_values['course'] : '',
					'class'     => 'regular-text',
				),
				'courses'                                  => array(
					'name'      => 'courses',
					'type'      => 'text',
					'label'     => esc_html__( 'Courses', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "courses" (plural).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['courses'] ) ? $this->setting_option_values['courses'] : '',
					'class'     => 'regular-text',
				),
				'lesson'                                   => array(
					'name'      => 'lesson',
					'type'      => 'text',
					'label'     => esc_html__( 'Lesson', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "lesson" (singular).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['lesson'] ) ? $this->setting_option_values['lesson'] : '',
					'class'     => 'regular-text',
				),
				'lessons'                                  => array(
					'name'      => 'lessons',
					'type'      => 'text',
					'label'     => esc_html__( 'Lessons', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "lessons" (plural).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['lessons'] ) ? $this->setting_option_values['lessons'] : '',
					'class'     => 'regular-text',
				),
				'topic'                                    => array(
					'name'      => 'topic',
					'type'      => 'text',
					'label'     => esc_html__( 'Topic', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "topic" (singular).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['topic'] ) ? $this->setting_option_values['topic'] : '',
					'class'     => 'regular-text',
				),
				'topics'                                   => array(
					'name'      => 'topics',
					'type'      => 'text',
					'label'     => esc_html__( 'Topics', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "topics" (plural).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['topics'] ) ? $this->setting_option_values['topics'] : '',
					'class'     => 'regular-text',
				),
				'quiz'                                     => array(
					'name'      => 'quiz',
					'type'      => 'text',
					'label'     => esc_html__( 'Quiz', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "quiz" (singular).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['quiz'] ) ? $this->setting_option_values['quiz'] : '',
					'class'     => 'regular-text',
				),
				'quizzes'                                  => array(
					'name'      => 'quizzes',
					'type'      => 'text',
					'label'     => esc_html__( 'Quizzes', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "quizzes" (plural).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['quizzes'] ) ? $this->setting_option_values['quizzes'] : '',
					'class'     => 'regular-text',
				),
				'question'                                 => array(
					'name'      => 'question',
					'type'      => 'text',
					'label'     => esc_html__( 'Question', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "question" (singular).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['question'] ) ? $this->setting_option_values['question'] : '',
					'class'     => 'regular-text',
				),
				'questions'                                => array(
					'name'      => 'questions',
					'type'      => 'text',
					'label'     => esc_html__( 'Questions', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "questions" (plural).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['questions'] ) ? $this->setting_option_values['questions'] : '',
					'class'     => 'regular-text',
				),
				'group'                                    => array(
					'name'      => 'group',
					'type'      => 'text',
					'label'     => esc_html__( 'Group', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "group" (singular).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['group'] ) ? $this->setting_option_values['group'] : '',
					'class'     => 'regular-text',
				),
				'groups'                                   => array(
					'name'      => 'groups',
					'type'      => 'text',
					'label'     => esc_html__( 'Groups', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "groups" (plural).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['groups'] ) ? $this->setting_option_values['groups'] : '',
					'class'     => 'regular-text',
				),
				'group_leader'                             => array(
					'name'      => 'group_leader',
					'type'      => 'text',
					'label'     => esc_html__( 'Group Leader', 'amrlms' ),
					'help_text' => esc_html__( 'Label to rename Group Leader user role.', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['group_leader'] ) ? $this->setting_option_values['group_leader'] : '',
					'class'     => 'regular-text',
				),
				'exam'                                     => array(
					'name'      => 'exam',
					'type'      => 'text',
					'label'     => esc_html__( 'Challenge Exam', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "challenge exam" (singular).', 'amrlms' ),
					'value'     => $this->setting_option_values['exam'] ?? '',
					'class'     => 'regular-text',
				),
				'exams'                                    => array(
					'name'      => 'exams',
					'type'      => 'text',
					'label'     => esc_html__( 'Challenge Exams', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "challenge exams" (plural).', 'amrlms' ),
					'value'     => $this->setting_option_values['exams'] ?? '',
					'class'     => 'regular-text',
				),
				'button_take_this_course'                  => array(
					'name'      => 'button_take_this_course',
					'type'      => 'text',
					'label'     => esc_html__( 'Take this Course (Button)', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "Take this Course" button.', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['button_take_this_course'] ) ? $this->setting_option_values['button_take_this_course'] : '',
					'class'     => 'regular-text',
				),
				'button_take_this_group'                   => array(
					'name'      => 'button_take_this_group',
					'type'      => 'text',
					'label'     => esc_html__( 'Join Group (Button)', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "Join Group" button.', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['button_take_this_group'] ) ? $this->setting_option_values['button_take_this_group'] : '',
					'class'     => 'regular-text',
				),
				'button_mark_complete'                     => array(
					'name'      => 'button_mark_complete',
					'type'      => 'text',
					'label'     => esc_html__( 'Mark Complete (Button)', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "Mark Complete" button.', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['button_mark_complete'] ) ? $this->setting_option_values['button_mark_complete'] : '',
					'class'     => 'regular-text',
				),
				'button_mark_incomplete'                   => array(
					'name'      => 'button_mark_incomplete',
					'type'      => 'text',
					'label'     => esc_html__( 'Mark Incomplete (Button)', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "Mark Incomplete" button.', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['button_mark_incomplete'] ) ? $this->setting_option_values['button_mark_incomplete'] : '',
					'class'     => 'regular-text',
				),
				AmrLms_Custom_Label::$button_skip_event => array(
					'name'      => AmrLms_Custom_Label::$button_skip_event,
					'type'      => 'text',
					'label'     => esc_html__( 'Skip Event (Button)', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "Skip Event" button.', 'amrlms' ),
					'value'     => $this->setting_option_values[ AmrLms_Custom_Label::$button_skip_event ] ?? '',
					'class'     => 'regular-text',
				),
				'button_click_here_to_continue'            => array(
					'name'      => 'button_click_here_to_continue',
					'type'      => 'text',
					'label'     => esc_html__( 'Continue (Button)', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "Continue" button.', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['button_click_here_to_continue'] ) ? $this->setting_option_values['button_click_here_to_continue'] : '',
					'class'     => 'regular-text',
				),
				'transaction'                              => array(
					'name'      => 'transaction',
					'type'      => 'text',
					'label'     => esc_html__( 'Order', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "order" (singular).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['transaction'] ) ? $this->setting_option_values['transaction'] : '',
					'class'     => 'regular-text',
				),
				'transactions'                             => array(
					'name'      => 'transactions',
					'type'      => 'text',
					'label'     => esc_html__( 'Orders', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "orders" (plural).', 'amrlms' ),
					'value'     => isset( $this->setting_option_values['transactions'] ) ? $this->setting_option_values['transactions'] : '',
					'class'     => 'regular-text',
				),
				'virtual_instructor'                       => [
					'name'      => 'virtual_instructor',
					'type'      => 'text',
					'label'     => esc_html__( 'Virtual Instructor', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "virtual instructor" (singular).', 'amrlms' ),
					'value'     => $this->setting_option_values['virtual_instructor'] ?? '',
					'class'     => 'regular-text',
				],
				'virtual_instructors'                      => [
					'name'      => 'virtual_instructors',
					'type'      => 'text',
					'label'     => esc_html__( 'Virtual Instructors', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "virtual instructors" (plural).', 'amrlms' ),
					'value'     => $this->setting_option_values['virtual_instructors'] ?? '',
					'class'     => 'regular-text',
				],
				'terms_of_service'                         => [
					'name'      => 'terms_of_service',
					'type'      => 'text',
					'label'     => esc_html__( 'Terms of Service', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "Terms of Service".', 'amrlms' ),
					'value'     => $this->setting_option_values['terms_of_service'] ?? '',
					'class'     => 'regular-text',
				],
				'privacy_policy'                           => [
					'name'      => 'privacy_policy',
					'type'      => 'text',
					'label'     => esc_html__( 'Privacy Policy', 'amrlms' ),
					'help_text' => esc_html__( 'Label to replace "Privacy Policy".', 'amrlms' ),
					'value'     => $this->setting_option_values['privacy_policy'] ?? '',
					'class'     => 'regular-text',
				],
			);

			// Legacy custom labels filter.
			/**
			 * Filters custom labels setting fields.
			 *
			 * @param array $setting_option_fields Associative array of Setting field details like name,type,label,value.
			 */
			$this->setting_option_fields = apply_filters( 'amrlms_custom_label_fields', $this->setting_option_fields );

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Changes group_leader role display name
		 *
		 * @since 2.4.0
		 *
		 * @param array  $new_values         Array of section fields values.
		 * @param array  $oal_values         Array of old values.
		 * @param string $setting_option_key Section option key should match $this->setting_option_key.
		 */
		public function section_pre_update_option( $new_values = '', $oal_values = '', $setting_option_key = '' ) {
			if ( $setting_option_key === $this->setting_option_key ) {
				$new_values = parent::section_pre_update_option( $new_values, $oal_values, $setting_option_key );

				if ( ! isset( $new_values['group_leader'] ) ) {
					$new_values['group_leader'] = '';
				}

				if ( ! is_array( $oal_values ) ) {
					$oal_values = [];
				}

				if ( ! isset( $oal_values['group_leader'] ) ) {
					$oal_values['group_leader'] = '';
				}

				if ( empty( $new_values['group_leader'] ) ) {
					$new_values['group_leader'] = esc_html__( 'Group Leader', 'amrlms' );
				}
				if ( $oal_values['group_leader'] !== $new_values['group_leader'] ) {
					$group_leader = get_role( 'group_leader' );
					if ( ! is_null( $group_leader ) ) {
						remove_role( 'group_leader' );
						add_role( 'group_leader', $new_values['group_leader'], $group_leader->capabilities );
					}
				}
			}

			return $new_values;

		}
	}
}
add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Custom_Labels::add_section_instance();
	}
);
