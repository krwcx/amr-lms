<?php
/**
 * AmrLms Settings Page Topics Options.
 *
 * @since 2.4.0
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Page' ) ) && ( ! class_exists( 'AmrLms_Settings_Page_Topics_Options' ) ) ) {
	/**
	 * Class AmrLms Settings Page Topics Options.
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Settings_Page_Topics_Options extends AmrLms_Settings_Page {

		/**
		 * Public constructor for class
		 *
		 * @since 2.4.0
		 */
		public function __construct() {
			$this->parent_menu_page_url = 'edit.php?post_type=amrlms-topic';
			$this->menu_page_capability = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id     = 'topics-options';
			$this->settings_page_title  = esc_html_x( 'Settings', 'Topic Settings', 'amrlms' );

			parent::__construct();
		}
	}
}
add_action(
	'amrlms_settings_pages_init',
	function() {
		AmrLms_Settings_Page_Topics_Options::add_page_instance();
	}
);
