<?php
/**
 * AmrLms Admin Export Post Type Settings.
 *
 * @since   4.3.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (
	class_exists( 'AmrLms_Admin_Export' ) &&
	trait_exists( 'AmrLms_Admin_Import_Export_Post_Type_Settings' ) &&
	! class_exists( 'AmrLms_Admin_Export_Post_Type_Settings' )
) {
	/**
	 * Class AmrLms Admin Export Post Type Settings.
	 *
	 * @since 4.3.0
	 */
	class AmrLms_Admin_Export_Post_Type_Settings extends AmrLms_Admin_Export {
		use AmrLms_Admin_Import_Export_Post_Type_Settings;

		const POST_TYPE_SETTING_SECTIONS = array(
			AMRLMS_Post_Types::COURSE      => array(
				'AmrLms_Settings_Courses_Management_Display',
				'AmrLms_Settings_Courses_Taxonomies',
				'AmrLms_Settings_Courses_CPT',
			),
			AMRLMS_Post_Types::LESSON      => array(
				'AmrLms_Settings_Lessons_Taxonomies',
				'AmrLms_Settings_Lessons_CPT',
			),
			AMRLMS_Post_Types::TOPIC       => array(
				'AmrLms_Settings_Topics_Taxonomies',
				'AmrLms_Settings_Topics_CPT',
			),
			AMRLMS_Post_Types::QUIZ        => array(
				'AmrLms_Settings_Quizzes_Email',
				'AmrLms_Settings_Quizzes_Management_Display',
				'AmrLms_Settings_Quizzes_Taxonomies',
				'AmrLms_Settings_Quizzes_CPT',
			),
			AMRLMS_Post_Types::QUESTION    => array(
				'AmrLms_Settings_Questions_Management_Display',
				'AmrLms_Settings_Questions_Taxonomies',
			),
			AMRLMS_Post_Types::CERTIFICATE => array(
				'AmrLms_Settings_Certificates_Styles',
				'AmrLms_Settings_Certificates_CPT',
			),
			AMRLMS_Post_Types::GROUP       => array(
				'AmrLms_Settings_Section_Groups_Group_Leader_User',
				'AmrLms_Settings_Groups_Membership',
				'AmrLms_Settings_Groups_Management_Display',
				'AmrLms_Settings_Groups_Taxonomies',
				'AmrLms_Settings_Groups_CPT',
			),
			AMRLMS_Post_Types::ASSIGNMENT  => array(
				'AmrLms_Settings_Assignments_CPT',
			),
		);

		/**
		 * Constructor.
		 *
		 * @since 4.3.0
		 * @since 4.5.0   Changed the $logger param to the `AmrLms_Import_Export_Logger` class.
		 *
		 * @param string                              $post_type    Post type.
		 * @param AmrLms_Admin_Export_File_Handler $file_handler File Handler class instance.
		 * @param AmrLms_Import_Export_Logger      $logger       Logger class instance.
		 *
		 * @return void
		 */
		public function __construct(
			string $post_type,
			AmrLms_Admin_Export_File_Handler $file_handler,
			AmrLms_Import_Export_Logger $logger
		) {
			$this->post_type = $post_type;

			parent::__construct( $file_handler, $logger );
		}

		/**
		 * Returns the list of settings associated with the post type.
		 *
		 * @since 4.3.0
		 *
		 * @return string
		 */
		public function get_data(): string {
			$section_key = AMRLMS_Post_Types::get_post_type_key( $this->post_type );

			if ( empty( $section_key ) ) {
				$section_key = $this->post_type;
			}

			$sections = $this->get_sections( $section_key );

			if ( empty( $sections ) ) {
				return wp_json_encode( array() );
			}

			$result = array();

			foreach ( $sections as $section ) {
				$data = array(
					'name'   => $section,
					'fields' => $section::get_settings_all(),
				);

				/**
				 * Filters the post type settings object to export.
				 *
				 * @since 4.3.0
				 *
				 * @param array $data Settings object.
				 *
				 * @return array Settings object.
				 */
				$data = apply_filters( 'amrlms_export_post_type_settings_object', $data );

				$result[] = $data;
			}

			return wp_json_encode( $result );
		}

		/**
		 * Returns post type settings sections.
		 *
		 * @since 4.3.0
		 *
		 * @param string $section_key Section Key.
		 *
		 * @return array
		 */
		protected function get_sections( string $section_key ): array {
			if ( ! array_key_exists( $section_key, self::POST_TYPE_SETTING_SECTIONS ) ) {
				return array();
			}

			/**
			 * Filters the list of post type settings sections to export.
			 *
			 * @since 4.3.0
			 *
			 * @param array $sections Post type settings sections.
			 *
			 * @return array Post type settings sections.
			 */
			$sections = apply_filters(
				'amrlms_export_post_type_settings_sections',
				self::POST_TYPE_SETTING_SECTIONS[ $section_key ]
			);

			return array_filter(
				$sections,
				function ( $section ) {
					return is_subclass_of( $section, 'AmrLms_Settings_Section' );
				}
			);
		}
	}
}
