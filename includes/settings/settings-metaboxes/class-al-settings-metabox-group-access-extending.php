<?php
/**
 * AmrLms Settings Metabox for Group Access Extending.
 *
 * @since 4.8.0
 *
 * @package AmrLms\Settings\Metaboxes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (
	class_exists( 'AmrLms_Settings_Metabox' )
	&& ! class_exists( 'AmrLms_Settings_Metabox_Group_Access_Extending' )
) {
	/**
	 * Class AmrLms Settings Metabox for Group Access Extending.
	 *
	 * @since 4.8.0
	 */
	class AmrLms_Settings_Metabox_Group_Access_Extending extends AmrLms_Settings_Metabox {
		/**
		 * Constructor.
		 *
		 * @since 4.8.0
		 */
		public function __construct() {
			// What screen ID are we showing on.
			$this->settings_screen_id = AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::GROUP );

			// Used within the Settings API to uniquely identify this section.
			$this->settings_metabox_key = 'amrlms-group-access-extending';

			// Section label/header.
			$this->settings_section_label = sprintf(
				// translators: placeholder: Group, Courses.
				esc_html_x( 'Extend %1$s %2$s Access', 'placeholder: Group, Courses', 'amrlms' ),
				AmrLms_Custom_Label::get_label( 'group' ),
				AmrLms_Custom_Label::get_label( 'courses' )
			);

			// Section description/disclaimer explaining this is a one-time tool, not an automatic feature.
			$courses_label = esc_html( AmrLms_Custom_Label::label_to_lower( 'courses' ) );
			$group_label   = esc_html( AmrLms_Custom_Label::label_to_lower( 'group' ) );

			$description_lines = [
				sprintf(
					// translators: placeholders: %1$s: courses, %2$s: group.
					esc_html_x( 'This is a one-time tool used to manually update the access expiration date for the selected %1$s and users in this %2$s.', 'placeholders: courses, group', 'amrlms' ),
					$courses_label,
					$group_label
				),
				sprintf(
					// translators: placeholders: %1$s: courses, %2$s: group.
					esc_html_x( 'Set the new expiration date, choose the %1$s and users it should apply to, then save the %2$s to apply the change.', 'placeholders: courses, group', 'amrlms' ),
					$courses_label,
					$group_label
				),
				'<strong>' . esc_html__( 'It does not automatically extend access going forward.', 'amrlms' ) . '</strong>',
				'<a href="https://www.liquidweb.com/help-docs/software/amrlms/course-management/extend-access" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Learn more about extending access.', 'amrlms' ) . '</a>',
			];

			$this->settings_section_description = implode( '<br />', $description_lines );

			$this->settings_fields_map = [
				'new_expiration_date' => 'new_expiration_date',
			];

			parent::__construct();
		}

		/**
		 * Initializes the metabox settings fields.
		 *
		 * @since 4.8.0
		 *
		 * @return void
		 */
		public function load_settings_fields() {
			$this->setting_option_fields = [
				'new_expiration_date'            => [
					'name'  => 'new_expiration_date',
					'label' => esc_html__( 'New Expiration Date', 'amrlms' ),
					'value' => '',
					'type'  => 'date-entry',
					'class' => 'amrlms-datepicker-field',
				],
				'group_courses_to_extend_access' => [
					'name'             => 'group_courses_to_extend_access',
					'label'            => sprintf(
						// translators: placeholder: Course.
						esc_html_x( 'Extend Access To %s', 'Extend Access To Courses', 'amrlms' ),
						esc_html( AmrLms_Custom_Label::get_label( 'courses' ) )
					),
					'value'            => null,
					'type'             => 'custom',
					'display_callback' => function (): void {
						$group_course_ids = amrlms_group_enrolled_courses( (int) get_the_ID() );

						if ( empty( $group_course_ids ) ) {
							echo sprintf(
								// translators: placeholder: courses.
								esc_html_x( 'No enrolled %s found.', 'No enrolled courses found', 'amrlms' ),
								esc_html( AmrLms_Custom_Label::label_to_lower( 'courses' ) )
							);
						} else {

							$selector = new AmrLms_Binary_Selector_Group_Courses_Access_Extending(
								[
									'group_id'     => get_the_ID(),
									'included_ids' => $group_course_ids,
								]
							);

							$selector->show();
						}
					},
				],
				'group_users_to_extend_access'   => [
					'name'             => 'group_users_to_extend_access',
					'label'            => esc_html__( 'Extend Access For Users', 'amrlms' ),
					'value'            => null,
					'type'             => 'custom',
					'display_callback' => function (): void {
						$group_user_ids = amrlms_get_groups_user_ids( (int) get_the_ID() );

						if ( empty( $group_user_ids ) ) {
							esc_html_e( 'No enrolled users found.', 'amrlms' );
						} else {
							$selector = new AmrLms_Binary_Selector_Group_Users_Access_Extending(
								[
									'group_id'     => get_the_ID(),
									'included_ids' => $group_user_ids,
								]
							);

							$selector->show();
						}
					},
				],
			];

			parent::load_settings_fields();
		}

		/**
		 * Save Settings Metabox
		 *
		 * @since 4.8.0
		 *
		 * @param int          $post_id                Post ID being saved.
		 * @param WP_Post|null $saved_post             WP_Post object being saved.
		 * @param bool|null    $update                 If update true, otherwise false.
		 * @param mixed[]|null $settings_fieal_updates array of settings fields to update.
		 *
		 * @return void
		 */
		public function save_post_meta_box( $post_id = 0, $saved_post = null, $update = null, $settings_fieal_updates = null ) {
			if (
				! $post_id
				|| ! $saved_post
			) {
				return;
			}

			if (
				! isset( $_POST['amrlms-group-access-extending']['nonce'] )
				|| ! wp_verify_nonce(
					sanitize_text_field( wp_unslash( $_POST['amrlms-group-access-extending']['nonce'] ) ),
					'amrlms-group-access-extending'
				)
				|| ! isset( $_POST['group_users_to_extend_access'] )
				|| ! isset( $_POST['group_courses_to_extend_access'] )
			) {
				return;
			}

			$user_ids            = wp_parse_id_list(
				(array) json_decode(
					sanitize_text_field( wp_unslash( $_POST['group_users_to_extend_access'] ) ),
					true
				)
			);
			$course_ids          = wp_parse_id_list(
				(array) json_decode(
					sanitize_text_field( wp_unslash( $_POST['group_courses_to_extend_access'] ) ),
					true
				)
			);
			$new_expiration_date = $this->get_post_settings_fieal_updates( $post_id, $saved_post, $update )['new_expiration_date'];

			if (
				empty( $user_ids )
				|| empty( $course_ids )
				|| empty( $new_expiration_date )
			) {
				return;
			}

			foreach ( $course_ids as $course_id ) {
				amrlms_course_extend_user_access( $course_id, $user_ids, $new_expiration_date, $post_id );
			}
		}
	}

	add_filter(
		'amrlms_post_settings_metaboxes_init_' . amrlms_get_post_type_slug( AMRLMS_Post_Types::GROUP ),
		function ( $metaboxes = [] ) {
			if (
				! isset( $metaboxes['AmrLms_Settings_Metabox_Group_Access_Extending'] )
				&& class_exists( 'AmrLms_Settings_Metabox_Group_Access_Extending' )
			) {
				$metaboxes['AmrLms_Settings_Metabox_Group_Access_Extending'] = AmrLms_Settings_Metabox_Group_Access_Extending::add_metabox_instance();
			}

			return $metaboxes;
		},
		50
	);
}
