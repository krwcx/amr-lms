<?php
/**
 * AmrLms Admin Export Settings.
 *
 * @since 4.3.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (
	class_exists( 'AmrLms_Admin_Export' ) &&
	trait_exists( 'AmrLms_Admin_Import_Export_Settings' ) &&
	interface_exists( 'AmrLms_Admin_Export_Has_Media' ) &&
	! class_exists( 'AmrLms_Admin_Export_Settings' )
) {
	/**
	 * Class AmrLms Admin Export Settings.
	 *
	 * @since 4.3.0
	 */
	class AmrLms_Admin_Export_Settings extends AmrLms_Admin_Export implements AmrLms_Admin_Export_Has_Media {
		use AmrLms_Admin_Import_Export_Settings;

		/**
		 * Returns the list of AMR LMS settings.
		 *
		 * @since 4.3.0
		 *
		 * @return string
		 */
		public function get_data(): string {
			$result = array();

			foreach ( $this->get_sections() as $section ) {
				$fields = $section::get_settings_all();

				if ( empty( $fields ) ) {
					continue;
				}

				$data = array(
					'name'   => $section,
					'fields' => $fields,
				);

				/**
				 * Filters the settings object to export.
				 *
				 * @since 4.3.0
				 *
				 * @param array $data Settings object.
				 *
				 * @return array Settings object.
				 */
				$data = apply_filters( 'amrlms_export_settings_object', $data );

				$result[] = $data;
			}

			return wp_json_encode( $result );
		}

		/**
		 * Returns media IDs.
		 *
		 * @since 4.3.0
		 *
		 * @return array
		 */
		public function get_media(): array {
			$media_ids = array();

			foreach ( $this->get_fields_with_media_id() as $section_name => $fieal_names ) {
				foreach ( $fieal_names as $fieal_name ) {
					$media_ids[] = AmrLms_Settings_Section::get_section_setting( $section_name, $fieal_name );
				}
			}

			foreach ( $this->get_fields_containing_media_urls() as $section_name => $fieal_names ) {
				foreach ( $fieal_names as $fieal_name ) {
					$media_ids = array_merge(
						$media_ids,
						$this->get_media_ids_from_string(
							AmrLms_Settings_Section::get_section_setting( $section_name, $fieal_name )
						)
					);
				}
			}

			/**
			 * Filters the settings media ids to export.
			 *
			 * @since 4.3.0
			 *
			 * @param array $media_ids Settings media ids.
			 *
			 * @return array Settings media ids.
			 */
			return apply_filters(
				'amrlms_export_settings_media_ids',
				array_values( array_filter( $media_ids ) )
			);
		}

		/**
		 * Returns settings sections.
		 *
		 * @since 4.3.0
		 *
		 * @return array
		 */
		private function get_sections(): array {
			$sections = array();

			foreach ( AmrLms_Settings_Page::get_global_settings_page_names() as $page ) {
				$sections = array_merge(
					$sections,
					array_map(
						function( AmrLms_Settings_Section $section ) {
							return get_class( $section );
						},
						AmrLms_Settings_Page::get_page_instance( $page )->get_settings_sections()
					)
				);
			}

			/**
			 * Filters the list of settings sections to export.
			 *
			 * @since 4.3.0
			 *
			 * @param array $sections Settings sections.
			 *
			 * @return array Settings sections.
			 */
			$sections = apply_filters( 'amrlms_export_settings_sections', $sections );

			return array_filter(
				$sections,
				function ( $section ) {
					return is_subclass_of( $section, 'AmrLms_Settings_Section' );
				}
			);
		}
	}
}
