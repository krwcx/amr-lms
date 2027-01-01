<?php
/**
 * Settings page class file.
 *
 * @since 5.2.0
 *
 * @package AmrLms\WooCommerce
 */

namespace AmrLms\WooCommerce\Admin\Pages;

use AmrLms_Settings_Page;

/**
 * Settings page class.
 *
 * @since 5.2.0
 */
class Settings extends AmrLms_Settings_Page {
	/**
	 * Constructor.
	 *
	 * @since 5.2.0
	 */
	public function __construct() {
		$this->parent_menu_page_url  = 'admin.php?page=amrlms_lms_settings';
		$this->menu_page_capability  = AMRLMS_ADMIN_CAPABILITY_CHECK;
		$this->settings_page_id      = 'amrlms-woocommerce-settings';
		$this->settings_page_title   = esc_html__( 'Amr LMS - WooCommerce Settings', 'amrlms' );
		$this->settings_tab_title    = esc_html__( 'WooCommerce', 'amrlms' );
		$this->settings_tab_priority = 50;

		parent::__construct();
	}
}
