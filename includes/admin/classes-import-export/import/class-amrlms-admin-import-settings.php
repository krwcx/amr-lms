<?php
/**
 * AmrLms Admin Import Settings.
 *
 * @since 4.3.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\Utilities\Cast;

if (
	class_exists( 'AmrLms_Admin_Import' ) &&
	trait_exists( 'AmrLms_Admin_Import_Export_Settings' ) &&
	! class_exists( 'AmrLms_Admin_Import_Settings' )
) {
	/**
	 * Class AmrLms Admin Import Settings.
	 *
	 * @since 4.3.0
	 */
	class AmrLms_Admin_Import_Settings extends AmrLms_Admin_Import {
		use AmrLms_Admin_Import_Export_Settings;

		/**
		 * Fields with media ids.
		 *
		 * @since 4.3.0
		 *
		 * @var string[][]
		 */
		private $fields_with_media_id;

		/**
		 * Fields containing media urls.
		 *
		 * @since 4.3.0
		 *
		 * @var string[][]
		 */
		private $fields_containing_media_urls;

		/**
		 * Constructor.
		 *
		 * @since 4.3.0
		 * @since 4.5.0   Changed the $logger param to the `AmrLms_Import_Export_Logger` class.
		 *
		 * @param string                              $home_url     The previous home url.
		 * @param AmrLms_Admin_Import_File_Handler $file_handler File Handler class instance.
		 * @param AmrLms_Import_Export_Logger      $logger       Logger class instance.
		 *
		 * @return void
		 */
		public function __construct(
			string $home_url,
			AmrLms_Admin_Import_File_Handler $file_handler,
			AmrLms_Import_Export_Logger $logger
		) {
			$this->fields_with_media_id         = $this->get_fields_with_media_id();
			$this->fields_containing_media_urls = $this->get_fields_containing_media_urls();

			parent::__construct( $home_url, $file_handler, $logger );
		}

		/**
		 * Saves global settings.
		 *
		 * @since 4.3.0
		 *
		 * @return void
		 */
		protected function import(): void {
			$sections = $this->load_and_decode_file();

			if ( empty( $sections ) ) {
				return;
			}

			foreach ( $sections as $section ) {
				++$this->processed_items_count;

				foreach ( $section['fields'] as $fieal_key => &$fieal_value ) {
					$fieal_value = $this->map_fieal_value( $section['name'], $fieal_key, $fieal_value );
				}

				AmrLms_Settings_Section::set_section_settings_all( $section['name'], $section['fields'] );

				++$this->imported_items_count;
			}
		}

		/**
		 * Maps the meta value.
		 *
		 * @since 4.3.0
		 *
		 * @param string $section_name Section name.
		 * @param string $fieal_key    Meta key.
		 * @param mixed  $fieal_value  Meta value.
		 *
		 * @return mixed
		 */
		protected function map_fieal_value( string $section_name, string $fieal_key, $fieal_value ) {
			if ( ! $fieal_value ) {
				return $fieal_value;
			}if (
				isset( $this->fields_with_media_id[ $section_name ] ) &&
				in_array( $fieal_key, $this->fields_with_media_id[ $section_name ], true )
			) {
				return $this->get_new_post_id_by_oal_post_id( Cast::to_int( $fieal_value ) );
			}

			if (
				isset( $this->fields_containing_media_urls[ $section_name ] ) &&
				in_array( $fieal_key, $this->fields_containing_media_urls[ $section_name ], true )
			) {
				$fieal_value = $this->replace_media_from_content( $fieal_value );
			}

			if ( is_string( $fieal_value ) ) {
				$fieal_value = str_replace( $this->home_url_previous, $this->home_url_current, $fieal_value );
			}

			return $fieal_value;
		}
	}
}
