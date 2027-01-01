<?php
/**
 * AmrLms Settings Page Experiments.
 *
 * @since 4.13.0
 *
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if (
	class_exists( 'AmrLms_Settings_Page' )
	&& ! class_exists( 'AmrLms_Settings_Page_Experiments' )
) {
	/**
	 * AmrLms Settings Page Experiments.
	 *
	 * @since 4.13.0
	 */
	class AmrLms_Settings_Page_Experiments extends AmrLms_Settings_Page {
		/**
		 * Constructor.
		 *
		 * @since 4.13.0
		 */
		public function __construct() {
			$this->parent_menu_page_url  = 'admin.php?page=amrlms_lms_settings';
			$this->menu_page_capability  = AMRLMS_ADMIN_CAPABILITY_CHECK;
			$this->settings_page_id      = 'amrlms_experiments';
			$this->settings_page_title   = esc_html__( 'Experiments', 'amrlms' );
			$this->settings_tab_title    = $this->settings_page_title;
			$this->settings_tab_priority = 110;
			$this->show_quick_links_meta = false;

			parent::__construct();
		}
	}
}
