<?php
/**
 * AmrLms Settings Page Payments.
 *
 * @since 5.5.0
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Page' ) ) && ( ! class_exists( 'AmrLms_Settings_Page_Payments' ) ) ) {
	/**
	 * Class AmrLms Settings Page Payments.
	 *
	 * @since 5.5.0
	 */
	class AmrLms_Settings_Page_Payments extends AmrLms_Settings_Page {
		/**
		 * Public constructor for class
		 *
		 * @since 5.5.0
		 */
		public function __construct() {
			$this->parent_menu_page_url   = 'admin.php?page=amrlms_lms_settings';
			$this->menu_page_capability   = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id       = 'amrlms_lms_payments';
			$this->settings_page_title    = esc_html_x( 'Payments', 'Payments tab Label', 'amrlms' );
			$this->settings_tab_title     = $this->settings_page_title;
			$this->show_quick_links_meta  = false;
			$this->settings_tab_priority  = 35;

			parent::__construct();
		}
	}
}
add_action(
	'amrlms_settings_pages_init',
	function() {
		AmrLms_Settings_Page_Payments::add_page_instance();
	}
);
