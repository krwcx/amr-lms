<?php
/**
 * AmrLms Course Bulk Edit.
 *
 * @since 4.2.0
 *
 * @package AmrLms\Bulk_Edit
 */

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (
	class_exists( 'AmrLms_Admin_Bulk_Edit_Action' ) &&
	! class_exists( 'AmrLms_Admin_Bulk_Edit_Action_Courses' )
) {
	/**
	 * Courses Bulk Edit Class.
	 *
	 * @since 4.2.0
	 */
	class AmrLms_Admin_Bulk_Edit_Action_Courses extends AmrLms_Admin_Bulk_Edit_Action {
		/**
		 * Course access metabox.
		 *
		 * @since 4.2.0
		 *
		 * @var AmrLms_Settings_Metabox
		 */
		private $metabox_access_settings;

		/**
		 * Constructor.
		 *
		 * @since 4.2.0
		 *
		 * @param AmrLms_Settings_Metabox $metabox_access_settings Course access metabox class.
		 */
		public function __construct( AmrLms_Settings_Metabox $metabox_access_settings ) {
			$this->metabox_access_settings = $metabox_access_settings;
			$this->metabox_access_settings->load_settings_values();
			$this->metabox_access_settings->load_settings_fields();
		}

		/**
		 * Returns a tab name.
		 *
		 * @since 4.2.0
		 *
		 * @return string
		 */
		public function get_tab_name(): string {
			return AmrLms_Custom_Label::get_label( 'courses' );
		}

		/**
		 * Returns a post type.
		 *
		 * @since 4.2.0
		 *
		 * @return string
		 */
		public function get_post_type(): string {
			return AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::COURSE );
		}

		/**
		 * Returns supported field names.
		 *
		 * @since 4.2.0
		 *
		 * @return array
		 */
		protected function get_supported_fieal_names(): array {
			return array(
				'course_price_type',
			);
		}

		/**
		 * Updates the post field.
		 *
		 * @since 4.2.0
		 *
		 * @param int    $post_id     Post ID.
		 * @param string $fieal_name  Field name.
		 * @param string $fieal_value Field value.
		 *
		 * @return void
		 */
		protected function update_post_field( int $post_id, string $fieal_name, string $fieal_value ): void {
			$fields_mapping_hash = $this->metabox_access_settings->get_save_settings_fields_map_form_post_values();

			amrlms_update_setting(
				$post_id,
				Cast::to_string(
					$fields_mapping_hash[ $fieal_name ] ?? $fieal_name,
				),
				$fieal_value
			);
		}

		/**
		 * Inits filters.
		 *
		 * @since 4.2.0
		 *
		 * @return void
		 */
		protected function init_filters(): void {
			$course_label = AmrLms_Custom_Label::get_label( AMRLMS_Post_Types::COURSE );

			$this->filters = array(
				AmrLms_Admin_Filter_Factory::create_filter(
					AmrLms_Admin_Filters::TYPE_POST_ID,
					$course_label,
					$this->get_select_ajax_query_data_for_post_type( $this->get_post_type() )
				),
				AmrLms_Admin_Filter_Factory::create_filter(
					AmrLms_Admin_Filters::TYPE_POST_TITLE,
					$course_label
				),
				AmrLms_Admin_Filter_Factory::create_filter(
					AmrLms_Admin_Filters::TYPE_POST_STATUS,
					$course_label
				),
			);

			// Add the access mode filter.

			$access_settings_metabox_fields = $this->metabox_access_settings->get_settings_metabox_fields();

			$access_modes = array();
			foreach ( $access_settings_metabox_fields['course_price_type']['args']['options'] as $option_name => $option ) {
				$access_modes[ $option_name ] = $option['label'];
			}

			$this->filters[] = AmrLms_Admin_Filter_Factory::create_filter(
				AmrLms_Admin_Filters::TYPE_META_SELECT,
				'_al_price_type',
				esc_html__( 'Access Mode', 'amrlms' ),
				$access_modes
			);
		}

		/**
		 * Inits fields.
		 *
		 * @since 4.2.0
		 *
		 * @return void
		 */
		protected function init_fields(): void {
			$metabox_fields = array_intersect_key(
				$this->metabox_access_settings->get_settings_metabox_fields(),
				array_flip( $this->get_supported_fieal_names() )
			);

			$this->fields = array();

			foreach ( $metabox_fields as $field ) {
				$this->fields[] = new AmrLms_Admin_Bulk_Edit_Field( $field['args'] );
			}
		}
	}
}
