<?php
/**
 * AmrLms Admin Import/Export Pages.
 *
 * @since 4.3.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! trait_exists( 'AmrLms_Admin_Import_Export_Pages' ) ) {
	/**
	 * Trait AmrLms Admin Import/Export Pages.
	 *
	 * @since 4.3.0
	 */
	trait AmrLms_Admin_Import_Export_Pages {
		/**
		 * Returns the file name.
		 *
		 * @since 4.3.0
		 *
		 * @return string The file name.
		 */
		protected function get_file_name(): string {
			return 'page';
		}
	}
}
