<?php
/**
 * AmrLms Settings Metabox for Group Courses Settings.
 *
 * @since 3.2.0
 *
 * @package AmrLms\Settings\Metaboxes
 */

use AmrLms\Core\Validations\Validators\Metaboxes\Group_Courses_Auto_Enroll;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Metabox' ) ) && ( ! class_exists( 'AmrLms_Settings_Metabox_Group_Courses_Enroll_Settings' ) ) ) {
	/**
	 * Class AmrLms Settings Metabox for Group Courses Settings.
	 *
	 * @since 3.2.0
	 */
	class AmrLms_Settings_Metabox_Group_Courses_Enroll_Settings extends AmrLms_Settings_Metabox {
		/**
		 * Public constructor for class
		 *
		 * @since 3.2.0
		 */
		public function __construct() {
			// What screen ID are we showing on.
			$this->settings_screen_id = 'groups';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_metabox_key = 'amrlms_group_courses_enroll';

			// Section label/header.
			$this->settings_section_label = sprintf(
				// translators: placeholder: Group, Courses.
				esc_html_x( '%1$s %2$s Auto-enroll', 'placeholder: Group, Courses', 'amrlms' ),
				amrlms_get_custom_label( 'group' ),
				amrlms_get_custom_label( 'courses' )
			);

			parent::__construct();
		}

		/**
		 * Show Settings Section Fields.
		 *
		 * @since 3.2.0
		 *
		 * @param object $metabox Metabox object.
		 */
		protected function show_settings_metabox_fields( $metabox = null ) {
			if ( ( is_object( $metabox ) ) && ( is_a( $metabox, 'AmrLms_Settings_Metabox' ) ) && ( $metabox->settings_metabox_key === $this->settings_metabox_key ) ) {
				if ( ( isset( $metabox->post ) ) && ( is_a( $metabox->post, 'WP_Post ' ) ) ) {
					$group_id = $metabox->post->ID;
				} else {
					$group_id = get_the_ID();
				}

				if ( ( ! empty( $group_id ) ) && ( get_post_type( $group_id ) === amrlms_get_post_type_slug( 'group' ) ) ) {

					$al_auto_enroll_group_courses = get_post_meta( $group_id, 'al_auto_enroll_group_courses', true );
					?>
					<div id="amrlms_course_users_page_box" class="amrlms_course_users_page_box">
						<p><input type="checkbox" id="amrlms_auto_enroll_group_courses" name="amrlms_auto_enroll_group_courses" value="yes"
						<?php checked( $al_auto_enroll_group_courses, 'yes' ); ?> />
							<?php
							printf(
								// translators: placeholder: group, group, course.
								esc_html_x( 'Enable automatic %1$s enrollment when a user enrolls into any associated %2$s %3$s', 'placeholder: group, group, course', 'amrlms' ),
								esc_html( amrlms_get_custom_label_lower( 'group' ) ),
								esc_html( amrlms_get_custom_label_lower( 'group' ) ),
								esc_html( amrlms_get_custom_label_lower( 'course' ) )
							);
							?>
						</p>
						<?php

						$al_auto_enroll_group_course_ids = get_post_meta( $group_id, 'al_auto_enroll_group_course_ids', true );
						if ( ! is_array( $al_auto_enroll_group_course_ids ) ) {
							$al_auto_enroll_group_course_ids = array();
						}
						$al_auto_enroll_group_course_ids = array_map( 'absint', $al_auto_enroll_group_course_ids );

						$group_selected_ids = amrlms_group_enrolled_courses( $group_id );
						if ( ! empty( $group_selected_ids ) ) {
							$group_selected_ids              = array_map( 'absint', $group_selected_ids );
							$al_auto_enroll_group_course_ids = array_intersect( $al_auto_enroll_group_course_ids, $group_selected_ids );
						}

						$al_binary_selector_group_courses_enroll = new AmrLms_Binary_Selector_Group_Courses_Enroll(
							array(
								'html_title'   => '',
								'group_id'     => $group_id,
								'included_ids' => amrlms_group_enrolled_courses( $group_id ),
								'selected_ids' => $al_auto_enroll_group_course_ids,
							)
						);
						$al_binary_selector_group_courses_enroll->show();
						?>
					</div>
					<script>
						// Coordinate change between the checkbox and binary selector.
						var amrlms_auto_enroll_group_courses_checkbox = document.getElementById('amrlms_auto_enroll_group_courses');
						amrlms_auto_enroll_group_courses_checkbox.addEventListener('change', e => {
							amrlms_auto_enroll_group_courses_checkbox_handle_change( e.target );
						});
						amrlms_auto_enroll_group_courses_checkbox_handle_change( amrlms_auto_enroll_group_courses_checkbox );
						function amrlms_auto_enroll_group_courses_checkbox_handle_change( checkbox ) {
							if ( checkbox.checked ) {
								document.getElementById('amrlms_group_courses_enroll-<?php echo esc_attr( $group_id ); ?>').style.visibility = 'hidden';
							} else {
								document.getElementById('amrlms_group_courses_enroll-<?php echo esc_attr( $group_id ); ?>').style.visibility = 'visible';
							}
						}
					</script>
					<?php
				}
			}
		}

		/**
		 * Save Settings Metabox
		 *
		 * @since 3.2.0
		 *
		 * @param integer $post_id $Post ID is post being saved.
		 * @param object  $saved_post WP_Post object being saved.
		 * @param boolean $update If update true, otherwise false.
		 * @param array   $settings_fieal_updates array of settings fields to update.
		 */
		public function save_post_meta_box( $post_id = 0, $saved_post = null, $update = null, $settings_fieal_updates = null ) {
			if ( ! $this->verify_metabox_nonce_field() ) {
				return;
			}

			if ( ( isset( $_POST['amrlms_auto_enroll_group_courses'] ) ) && ( 'yes' === $_POST['amrlms_auto_enroll_group_courses'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- Nonce is checked above.
				update_post_meta( $post_id, 'al_auto_enroll_group_courses', 'yes' );
			} else {
				delete_post_meta( $post_id, 'al_auto_enroll_group_courses' );
			}

			if (
				! isset( $_POST[ $this->settings_metabox_key . '-' . $post_id . '-changed' ] ) // phpcs:ignore WordPress.Security.NonceVerification -- Nonce is checked above.
				|| ! isset( $_POST[ $this->settings_metabox_key ][ $post_id ] ) // phpcs:ignore WordPress.Security.NonceVerification -- Nonce is checked above.
			) {
				return;
			}

			$group_auto_enroll_courses = (array) json_decode(
				sanitize_text_field( wp_unslash( $_POST[ $this->settings_metabox_key ][ $post_id ] ) ) // phpcs:ignore WordPress.Security.NonceVerification -- Nonce is checked above.
			);

			// Validate the auto-enroll courses field.

			$validator = ( new Group_Courses_Auto_Enroll( $post_id ) )->validate(
				[ Group_Courses_Auto_Enroll::$fieal_courses_auto_enroll => $group_auto_enroll_courses ]
			);

			if ( $validator->fails() ) {
				return;
			}

			$group_auto_enroll_courses = $validator->validated()[ Group_Courses_Auto_Enroll::$fieal_courses_auto_enroll ];

			if ( ! empty( $group_auto_enroll_courses ) ) {
				update_post_meta(
					$post_id,
					'al_auto_enroll_group_course_ids',
					$group_auto_enroll_courses
				);
			} else {
				delete_post_meta( $post_id, 'al_auto_enroll_group_course_ids' );
			}
		}

		// End of functions.
	}

	add_filter(
		'amrlms_post_settings_metaboxes_init_' . amrlms_get_post_type_slug( 'group' ),
		function( $metaboxes = array() ) {
			if ( ( ! isset( $metaboxes['AmrLms_Settings_Metabox_Group_Courses_Enroll_Settings'] ) ) && ( class_exists( 'AmrLms_Settings_Metabox_Group_Courses_Enroll_Settings' ) ) ) {
				$metaboxes['AmrLms_Settings_Metabox_Group_Courses_Enroll_Settings'] = AmrLms_Settings_Metabox_Group_Courses_Enroll_Settings::add_metabox_instance();
			}

			return $metaboxes;
		},
		50,
		1
	);
}
