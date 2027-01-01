<?php
/**
 * AmrLms Admin Import/Export Taxonomies.
 *
 * @since 4.3.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! trait_exists( 'AmrLms_Admin_Import_Export_Taxonomies' ) ) {
	/**
	 * Trait AmrLms Admin Import/Export Taxonomies.
	 *
	 * @since 4.3.0
	 */
	trait AmrLms_Admin_Import_Export_Taxonomies {
		/**
		 * Returns the file name.
		 *
		 * @since 4.3.0
		 *
		 * @return string The file name.
		 */
		protected function get_file_name(): string {
			return 'taxonomies';
		}
	}
}
