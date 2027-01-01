<?php
/**
 * AmrLms Settings Page Questions Options.
 *
 * @since 2.6.0
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Page' ) ) && ( ! class_exists( 'AmrLms_Settings_Page_Questions_Options' ) ) ) {

	/**
	 * Class AmrLms Settings Page Questions Options.
	 *
	 * @since 2.6.0
	 */
	class AmrLms_Settings_Page_Questions_Options extends AmrLms_Settings_Page {

		/**
		 * Public constructor for class
		 *
		 * @since 2.6.0
		 */
		public function __construct() {

			$this->parent_menu_page_url  = 'edit.php?post_type=amrlms-question';
			$this->menu_page_capability  = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id      = 'questions-options';
			$this->settings_tab_priority = 10;
			$this->settings_page_title   = esc_html_x( 'Settings', 'Question Settings', 'amrlms' );
			$this->show_submit_meta      = true;
			$this->show_quick_links_meta = true;

			parent::__construct();
		}
	}
}

add_action(
	'amrlms_settings_pages_init',
	function() {
		AmrLms_Settings_Page_Questions_Options::add_page_instance();
	}
);
