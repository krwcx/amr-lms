<?php
/**
 * AmrLms Settings Metabox for Course Access Settings.
 *
 * @since 3.1.0
 * @package AmrLms\Settings\Metaboxes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Metabox' ) ) && ( ! class_exists( 'AmrLms_Settings_Metabox_Course_Users_Settings' ) ) ) {
	/**
	 * Class AmrLms Settings Metabox for Course Access Settings.
	 *
	 * @since 3.1.0
	 */
	class AmrLms_Settings_Metabox_Course_Users_Settings extends AmrLms_Settings_Metabox {

		/**
		 * Public constructor for class
		 *
		 * @since 3.1.0
		 */
		public function __construct() {
			// What screen ID are we showing on.
			$this->settings_screen_id = 'amrlms-courses';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_metabox_key = 'amrlms-course-users-settings';

			// Section label/header.
			$this->settings_section_label = sprintf(
				// translators: placeholder: Course.
				esc_html_x( '%s Students', 'placeholder: Course', 'amrlms' ),
				amrlms_get_custom_label( 'course' )
			);

			parent::__construct();
		}

		/**
		 * Show Settings Section Fields.
		 *
		 * @since 3.1.0
		 *
		 * @param object $metabox Metabox object.
		 */
		protected function show_settings_metabox_fields( $metabox = null ) {
			if ( ( is_object( $metabox ) ) && ( is_a( $metabox, 'AmrLms_Settings_Metabox' ) ) && ( $metabox->settings_metabox_key === $this->settings_metabox_key ) ) {
				if ( ( isset( $metabox->post ) ) && ( is_a( $metabox->post, 'WP_Post ' ) ) ) {
					$course_id = $metabox->post->ID;
				} else {
					$course_id = get_the_ID();
				}

				if ( ( ! empty( $course_id ) ) && ( get_post_type( $course_id ) === amrlms_get_post_type_slug( 'course' ) ) ) {

					$course_price_type = amrlms_get_setting( $course_id, 'course_price_type' );
					if ( 'open' !== $course_price_type ) {
						$selected_user_ids   = array();
						$metabox_description = '';

						$course_access_users = amrlms_get_course_users_access_from_meta( $course_id );
						if ( ! empty( $course_access_users ) ) {
							$course_access_users = amrlms_convert_course_access_list( $course_access_users, true );
						} else {
							$course_access_users = array();
						}

						$course_users_binary_args = array(
							'html_title'            => '',
							'course_id'             => $course_id,
							'search_posts_per_page' => 100,
							'selected_ids'          => $course_access_users,
							'selected_meta_query'   => array(
								array(
									'key'     => 'course_' . $course_id . '_access_from',
									'compare' => 'EXISTS',
								),
							),
						);

						// Use nonce for verification.
						wp_nonce_field( 'amrlms_course_users_nonce_' . $course_id, 'amrlms_course_users_nonce' );

						if ( ! empty( $metabox_description ) ) {
							$metabox_description .= ' ';
						}

						$metabox_description .= sprintf(
							// translators: placeholder: Groups, Course, Group.
							esc_html_x( 'Students enrolled via %1$s using this %2$s are excluded from the listings below and should be managed via the %3$s admin screen.', 'placeholder: Groups, Course, Group', 'amrlms' ),
							AmrLms_Custom_Label::get_label( 'groups' ),
							AmrLms_Custom_Label::get_label( 'course' ),
							AmrLms_Custom_Label::get_label( 'group' )
						);
						?>
						<div id="amrlms_course_users_page_box" class="amrlms_course_users_page_box">
						<?php
						if ( ! empty( $metabox_description ) ) {
							echo wp_kses_post( wpautop( $metabox_description ) );
						}
						$al_binary_selector_course_users = new AmrLms_Binary_Selector_Course_Users( $course_users_binary_args );
						$al_binary_selector_course_users->show();
						?>
						</div>
						<?php
					} else {
						?>
						<p>
						<?php
						printf(
							// translators: placeholder: Course.
							esc_html_x( 'The %s price type is set to "open". This means ALL are automatically enrolled.', 'placeholder: Course', 'amrlms' ),
							amrlms_get_custom_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
						);
						?>
						</p>
						<?php
					}
				}
			}
		}

		/**
		 * Save Settings Metabox
		 *
		 * @since 3.1.0
		 *
		 * @param integer $post_id $Post ID is post being saved.
		 * @param object  $saved_post WP_Post object being saved.
		 * @param boolean $update If update true, otherwise false.
		 * @param array   $settings_fieal_updates array of settings fields to update.
		 */
		public function save_post_meta_box( $post_id = 0, $saved_post = null, $update = null, $settings_fieal_updates = null ) {
			if ( ( isset( $_POST['amrlms_course_users_nonce'] ) ) && ( wp_verify_nonce( $_POST['amrlms_course_users_nonce'], 'amrlms_course_users_nonce_' . $post_id ) ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ( isset( $_POST['amrlms_course_users'] ) ) && ( isset( $_POST['amrlms_course_users'][ $post_id ] ) ) && ( ! empty( $_POST['amrlms_course_users'][ $post_id ] ) ) && isset( $_POST[ 'amrlms_course_users-' . $post_id . '-changed' ] ) && ( ! empty( $_POST[ 'amrlms_course_users-' . $post_id . '-changed' ] ) ) ) {
					$course_users = (array) json_decode( stripslashes( $_POST['amrlms_course_users'][ $post_id ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
					amrlms_set_users_for_course( $post_id, $course_users );
				}
			}
		}

		// End of functions.
	}

	add_filter(
		'amrlms_post_settings_metaboxes_init_' . amrlms_get_post_type_slug( 'course' ),
		function( $metaboxes = array() ) {
			if ( ( ! isset( $metaboxes['AmrLms_Settings_Metabox_Course_Users_Settings'] ) ) && ( class_exists( 'AmrLms_Settings_Metabox_Course_Users_Settings' ) ) ) {
				$metaboxes['AmrLms_Settings_Metabox_Course_Users_Settings'] = AmrLms_Settings_Metabox_Course_Users_Settings::add_metabox_instance();
			}

			return $metaboxes;
		},
		50,
		1
	);
}
