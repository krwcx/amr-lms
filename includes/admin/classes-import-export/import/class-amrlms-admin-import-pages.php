<?php
/**
 * AmrLms Admin Import Pages.
 *
 * @since 4.3.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (
	class_exists( 'AmrLms_Admin_Import_Posts' ) &&
	trait_exists( 'AmrLms_Admin_Import_Export_Pages' ) &&
	! class_exists( 'AmrLms_Admin_Import_Pages' )
) {
	/**
	 * Class AmrLms Admin Import Pages.
	 *
	 * @since 4.3.0
	 */
	class AmrLms_Admin_Import_Pages extends AmrLms_Admin_Import_Posts {
		use AmrLms_Admin_Import_Export_Pages;

		/**
		 * Constructor.
		 *
		 * @since 4.3.0
		 * @since 4.5.0   Changed the $logger param to the `AmrLms_Import_Export_Logger` class.
		 *
		 * @param int                                 $user_id      User ID. All posts are attached to this user.
		 * @param string                              $home_url     The previous home url.
		 * @param AmrLms_Admin_Import_File_Handler $file_handler File Handler class instance.
		 * @param AmrLms_Import_Export_Logger      $logger       Logger class instance.
		 *
		 * @return void
		 */
		public function __construct(
			int $user_id,
			string $home_url,
			AmrLms_Admin_Import_File_Handler $file_handler,
			AmrLms_Import_Export_Logger $logger
		) {
			parent::__construct( 'page', $user_id, $home_url, $file_handler, $logger );
		}
	}
}
