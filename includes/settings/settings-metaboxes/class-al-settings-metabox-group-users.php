<?php
/**
 * AmrLms Settings Metabox for Group Users Settings.
 *
 * @since 3.2.0
 * @package AmrLms\Settings\Metaboxes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Metabox' ) ) && ( ! class_exists( 'AmrLms_Settings_Metabox_Group_Users_Settings' ) ) ) {
	/**
	 * Class AmrLms Settings Metabox for Group Users Settings.
	 *
	 * @since 3.2.0
	 */
	class AmrLms_Settings_Metabox_Group_Users_Settings extends AmrLms_Settings_Metabox {

		/**
		 * Public constructor for class
		 *
		 * @since 3.2.0
		 */
		public function __construct() {
			// What screen ID are we showing on.
			$this->settings_screen_id = 'groups';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_metabox_key = 'amrlms_group_users';

			// Section label/header.
			$this->settings_section_label = sprintf(
				// translators: placeholder: Group.
				esc_html_x( '%s Users', 'placeholder: Group', 'amrlms' ),
				amrlms_get_custom_label( 'group' )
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
					?>
					<div id="amrlms_group_users_page_box" class="amrlms_group_users_page_box">
					<?php
						$al_binary_selector_group_users = new AmrLms_Binary_Selector_Group_Users(
							array(
								'html_title'          => '',
								'group_id'            => $group_id,
								'selected_ids'        => amrlms_get_groups_user_ids( $group_id, true ),
								'selected_meta_query' => array(
									array(
										'key'     => 'amrlms_group_users_' . intval( $group_id ),
										'compare' => 'EXISTS',
									),
								),
							)
						);
						$al_binary_selector_group_users->show();
					?>
					</div>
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
			if ( true === $this->verify_metabox_nonce_field() ) {
				if ( ( isset( $_POST[ $this->settings_metabox_key . '-' . $post_id . '-changed' ] ) ) && ( ! empty( $_POST[ $this->settings_metabox_key . '-' . $post_id . '-changed' ] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
					if ( ( isset( $_POST[ $this->settings_metabox_key ][ $post_id ] ) ) && ( ! empty( $_POST[ $this->settings_metabox_key ][ $post_id ] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification
						$group_users = (array) json_decode( stripslashes( $_POST[ $this->settings_metabox_key ][ $post_id ] ) ); // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
						$group_users = array_map( 'absint', $group_users );
						amrlms_set_groups_users( $post_id, $group_users );
					}
				}
			}
		}

		// End of functions.
	}

	add_filter(
		'amrlms_post_settings_metaboxes_init_' . amrlms_get_post_type_slug( 'group' ),
		function( $metaboxes = array() ) {
			if ( ( ! isset( $metaboxes['AmrLms_Settings_Metabox_Group_Users_Settings'] ) ) && ( class_exists( 'AmrLms_Settings_Metabox_Group_Users_Settings' ) ) ) {
				$metaboxes['AmrLms_Settings_Metabox_Group_Users_Settings'] = AmrLms_Settings_Metabox_Group_Users_Settings::add_metabox_instance();
			}

			return $metaboxes;
		},
		50,
		1
	);
}
