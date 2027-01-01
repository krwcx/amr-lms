<?php
/**
 * AmrLms Settings Page Emails.
 *
 * @since 3.6.0
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Page' ) ) && ( ! class_exists( 'AmrLms_Settings_Page_Emails' ) ) ) {
	/**
	 * Class AmrLms Settings Page Emails.
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Settings_Page_Emails extends AmrLms_Settings_Page {

		/**
		 * Public constructor for class
		 *
		 * @since 2.4.0
		 */
		public function __construct() {

			$this->parent_menu_page_url  = 'admin.php?page=amrlms_lms_settings';
			$this->menu_page_capability  = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id      = 'amrlms_lms_emails';
			$this->settings_page_title   = esc_html_x( 'Emails', 'Emails tab Label', 'amrlms' );
			$this->show_quick_links_meta = false;
			$this->settings_tab_priority = 30;

			parent::__construct();
		}

		// End of functions.
	}
}
add_action(
	'amrlms_settings_pages_init',
	function() {
		AmrLms_Settings_Page_Emails::add_page_instance();
	}
);
