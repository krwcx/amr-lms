<?php
/**
 * AmrLms Settings Section for Permalink Taxonomies.
 *
 * These are shown are input fields on the WP Settings > Permalinks
 * page to allow override of the default slugs
 *
 * @since 2.5.8
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Permalinks_Taxonomies' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Permalink Taxonomies.
	 *
	 * @since 2.5.8
	 */
	class AmrLms_Settings_Section_Permalinks_Taxonomies extends AmrLms_Settings_Section {

		/**
		 * Protected constructor for class
		 *
		 * @since 2.5.8
		 */
		protected function __construct() {
			$this->settings_page_id = 'permalink';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_settings_permalinks_taxonomies';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_settings_permalinks_taxonomies';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'amrlms_settings_permalinks_taxonomies';

			// Section label/header.
			$this->settings_section_label = __( 'Amr LMS Taxonomy Permalinks', 'amrlms' );

			// Used to show the section description above the fields. Can be empty.
			$this->settings_section_description = __( 'Controls the URL slugs for the custom taxonomies used by Amr LMS.', 'amrlms' );

			add_action( 'admin_init', array( $this, 'admin_init' ) );

			global $wp_rewrite;
			if ( $wp_rewrite->using_permalinks() ) {
				parent::__construct();
				$this->save_settings_fields();
			}
		}

		/**
		 * Function to hook into WP admin init action.
		 *
		 * @since 2.5.8
		 */
		public function admin_init() {
			/** This filter is documented in includes/settings/class-al-settings-pages.php */
			do_action( 'amrlms_settings_page_init', $this->settings_page_id );
		}

		/**
		 * Function to handle metabox init.
		 *
		 * @since 2.5.8
		 *
		 * @param string $settings_screen_id Screen ID of current page.
		 */
		public function add_meta_boxes( $settings_screen_id = '' ) {
			global $wp_rewrite;
			if ( $wp_rewrite->using_permalinks() ) {

				add_meta_box(
					$this->metabox_key,
					$this->settings_section_label,
					array( $this, 'show_meta_box' ),
					$this->settings_screen_id,
					$this->metabox_context,
					$this->metabox_priority
				);
			}
		}

		/**
		 * Initialize the metabox settings values.
		 *
		 * @since 2.5.8
		 */
		public function load_settings_values() {
			parent::load_settings_values();

			$this->setting_option_values = wp_parse_args(
				$this->setting_option_values,
				array(
					'al_course_category' => 'course-category',
					'al_course_tag'      => 'course-tag',
					'al_lesson_category' => 'lesson-category',
					'al_lesson_tag'      => 'lesson-tag',
					'al_topic_category'  => 'topic-category',
					'al_topic_tag'       => 'topic-tag',
					'al_quiz_category'   => 'quiz-category',
					'al_quiz_tag'        => 'quiz-tag',
					'al_group_category'  => 'group-category',
					'al_group_tag'       => 'group-tag',
				)
			);
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 2.5.8
		 */
		public function load_settings_fields() {
			global $amrlms_lms;

			$this->setting_option_fields = array();

			// Course Taxonomies.
			$courses_taxonomies = $amrlms_lms->get_post_args_section( 'amrlms-courses', 'taxonomies' );
			if ( ( isset( $courses_taxonomies['al_course_category'] ) ) && ( true === $courses_taxonomies['al_course_category']['public'] ) ) {
				$this->setting_option_fields['al_course_category'] = array(
					'name'  => 'al_course_category',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Course.
						_x( '%s Category base', 'placeholder: Course', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' )
					),
					'value' => $this->setting_option_values['al_course_category'],
					'class' => 'regular-text',
				);
			}

			if ( ( isset( $courses_taxonomies['al_course_tag'] ) ) && ( true === $courses_taxonomies['al_course_tag']['public'] ) ) {
				$this->setting_option_fields['al_course_tag'] = array(
					'name'  => 'al_course_tag',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Course.
						_x( '%s Tag base', 'placeholder: Course', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' )
					),
					'value' => $this->setting_option_values['al_course_tag'],
					'class' => 'regular-text',
				);
			}

			// Lesson Taxonomies.
			$lessons_taxonomies = $amrlms_lms->get_post_args_section( 'amrlms-lessons', 'taxonomies' );
			if ( ( isset( $lessons_taxonomies['al_lesson_category'] ) ) && ( true === $lessons_taxonomies['al_lesson_category']['public'] ) ) {
				$this->setting_option_fields['al_lesson_category'] = array(
					'name'  => 'al_lesson_category',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Lesson.
						_x( '%s Category base', 'placeholder: Lesson', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'lesson' )
					),
					'value' => $this->setting_option_values['al_lesson_category'],
					'class' => 'regular-text',
				);
			}

			if ( ( isset( $lessons_taxonomies['al_lesson_tag'] ) ) && ( true === $lessons_taxonomies['al_lesson_tag']['public'] ) ) {
				$this->setting_option_fields['al_lesson_tag'] = array(
					'name'  => 'al_lesson_tag',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Lesson.
						_x( '%s Tag base', 'placeholder: Lesson', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'lesson' )
					),
					'value' => $this->setting_option_values['al_lesson_tag'],
					'class' => 'regular-text',
				);
			}

			// Topic Taxonomies.
			$topics_taxonomies = $amrlms_lms->get_post_args_section( 'amrlms-topic', 'taxonomies' );
			if ( ( isset( $topics_taxonomies['al_topic_category'] ) ) && ( true === $topics_taxonomies['al_topic_category']['public'] ) ) {
				$this->setting_option_fields['al_topic_category'] = array(
					'name'  => 'al_topic_category',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Topic.
						_x( '%s Category base', 'placeholder: Topic', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'topic' )
					),
					'value' => $this->setting_option_values['al_topic_category'],
					'class' => 'regular-text',
				);
			}

			if ( ( isset( $topics_taxonomies['al_topic_tag'] ) ) && ( true === $topics_taxonomies['al_topic_tag']['public'] ) ) {
				$this->setting_option_fields['al_topic_tag'] = array(
					'name'  => 'al_topic_tag',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Topic.
						_x( '%s Tag base', 'placeholder: Topic', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'topic' )
					),
					'value' => $this->setting_option_values['al_topic_tag'],
					'class' => 'regular-text',
				);
			}

			// Quiz Taxonomies.
			$quizzes_taxonomies = $amrlms_lms->get_post_args_section( 'amrlms-quiz', 'taxonomies' );
			if ( ( isset( $quizzes_taxonomies['al_quiz_category'] ) ) && ( true === $quizzes_taxonomies['al_quiz_category']['public'] ) ) {
				$this->setting_option_fields['al_quiz_category'] = array(
					'name'  => 'al_quiz_category',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Quiz.
						_x( '%s Category base', 'placeholder: Quiz', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'quiz' )
					),
					'value' => $this->setting_option_values['al_quiz_category'],
					'class' => 'regular-text',
				);
			}

			if ( ( isset( $quizzes_taxonomies['al_quiz_tag'] ) ) && ( true === $quizzes_taxonomies['al_quiz_tag']['public'] ) ) {
				$this->setting_option_fields['al_quiz_tag'] = array(
					'name'  => 'al_quiz_tag',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Quiz.
						_x( '%s Tag base', 'placeholder: Quiz', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'quiz' )
					),
					'value' => $this->setting_option_values['al_quiz_tag'],
					'class' => 'regular-text',
				);
			}

			// Group Taxonomies.
			$groups_taxonomies = $amrlms_lms->get_post_args_section( 'groups', 'taxonomies' );
			if ( ( isset( $groups_taxonomies['al_group_category'] ) ) && ( true === $groups_taxonomies['al_group_category']['public'] ) ) {
				$this->setting_option_fields['al_group_category'] = array(
					'name'  => 'al_group_category',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Group.
						_x( '%s Category base', 'placeholder: Group', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'group' )
					),
					'value' => $this->setting_option_values['al_group_category'],
					'class' => 'regular-text',
				);
			}

			if ( ( isset( $groups_taxonomies['al_group_tag'] ) ) && ( true === $groups_taxonomies['al_group_tag']['public'] ) ) {
				$this->setting_option_fields['al_group_tag'] = array(
					'name'  => 'al_group_tag',
					'type'  => 'text',
					'label' => sprintf(
						// translators: placeholder: Group.
						_x( '%s Tag base', 'placeholder: Group', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'group' )
					),
					'value' => $this->setting_option_values['al_group_tag'],
					'class' => 'regular-text',
				);
			}

			if ( ! empty( $this->setting_option_fields ) ) {
				$this->setting_option_fields['nonce'] = array(
					'name'  => 'nonce',
					'type'  => 'hidden',
					'label' => '',
					'value' => wp_create_nonce( 'amrlms_permalinks_taxonomies_nonce' ),
					'class' => 'hidden',
				);
			}

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}

		/**
		 * Save the metabox fields. This is needed due to special processing needs.
		 *
		 * @since 2.5.8
		 */
		public function save_settings_fields() {
			if ( isset( $_POST[ $this->setting_fieal_prefix ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( $this->verify_metabox_nonce_field() ) {
					$post_fields = $_POST[ $this->setting_fieal_prefix ]; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

					foreach ( array( 'course', 'lesson', 'topic', 'quiz', 'group' ) as $slug ) {

						if ( ( isset( $post_fields[ 'al_' . $slug . '_category' ] ) ) && ( ! empty( $post_fields[ 'al_' . $slug . '_category' ] ) ) ) {
							$this->setting_option_values[ 'al_' . $slug . '_category' ] = $this->esc_url( $post_fields[ 'al_' . $slug . '_category' ] );

							amrlms_setup_rewrite_flush();
						}

						if ( ( isset( $post_fields[ 'al_' . $slug . '_tag' ] ) ) && ( ! empty( $post_fields[ 'al_' . $slug . '_tag' ] ) ) ) {
							$this->setting_option_values[ 'al_' . $slug . '_tag' ] = $this->esc_url( $post_fields[ 'al_' . $slug . '_tag' ] );

							amrlms_setup_rewrite_flush();
						}
					}

					update_option( $this->settings_section_key, $this->setting_option_values );
				}
			}
		}

		/**
		 * Class utility function to escape the URL
		 *
		 * @since 2.5.8
		 *
		 * @param string $value URL to Escape.
		 *
		 * @return string filtered URL.
		 */
		public function esc_url( $value = '' ) {
			if ( ! empty( $value ) ) {
				$value = esc_url_raw( trim( $value ) );
				$value = str_replace( 'http://', '', $value );
				return untrailingslashit( $value );
			}
			return '';
		}

		/**
		 * Verify Settings Section nonce field POST value.
		 *
		 * @since 3.6.0.1
		 */
		public function verify_metabox_nonce_field() {
			if ( ( isset( $_POST[ $this->setting_fieal_prefix ]['nonce'] ) ) && ( wp_verify_nonce( $_POST[ $this->setting_fieal_prefix ]['nonce'], 'amrlms_permalinks_taxonomies_nonce' ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				return true;
			}

			return false;
		}

		/**
		 * Show Settings Section Description
		 *
		 * @since 3.6.0.1
		 */
		public function show_settings_section_description() {

			if ( ! empty( $this->settings_section_description ) ) {
				echo wp_kses_post( wpautop( $this->settings_section_description ) );
			}
		}


		// End of functions.
	}
}
add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Permalinks_Taxonomies::add_section_instance();
	}
);
