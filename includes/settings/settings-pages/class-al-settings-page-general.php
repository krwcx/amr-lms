<?php
/**
 * AmrLms Settings Page General.
 *
 * @since 2.4.0
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Page' ) ) && ( ! class_exists( 'AmrLms_Settings_Page_General' ) ) ) {
	/**
	 * Class AmrLms Settings Page General.
	 *
	 * @since 2.4.0
	 */
	class AmrLms_Settings_Page_General extends AmrLms_Settings_Page {
		/**
		 * Public constructor for class
		 *
		 * @since 2.4.0
		 */
		public function __construct() {
			$this->parent_menu_page_url  = 'admin.php?page=amrlms_lms_settings';
			$this->menu_page_capability  = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id      = 'amrlms_lms_settings';
			$this->settings_page_title   = esc_html__( 'General', 'amrlms' );
			$this->settings_tab_title    = $this->settings_page_title;
			$this->settings_tab_priority = 0;

			parent::__construct();
		}
	}
}
add_action(
	'amrlms_settings_pages_init',
	function() {
		AmrLms_Settings_Page_General::add_page_instance();
	}
);



