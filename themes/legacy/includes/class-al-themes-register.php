<?php
/**
 * AmrLms Legacy Theme Register.
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'AmrLms_Theme_Register' ) && ! class_exists( 'AmrLms_Theme_Register_Legacy' ) ) {
	/**
	 * Class to create the settings section.
	 *
	 * @since 3.0.0
	 */
	class AmrLms_Theme_Register_Legacy extends AmrLms_Theme_Register {
		/**
		 * Protected constructor for class.
		 *
		 * @since 3.0.0
		 *
		 * @return void
		 */
		protected function __construct() {
			$this->theme_key          = 'legacy';
			$this->theme_name         = esc_html__( 'Legacy', 'amrlms' );
			// Legacy template is removed; Modern UI (AL30) is the default and only front-end template.
			$this->theme_selectable   = false;
			$this->theme_base_dir     = trailingslashit( AMRLMS_LMS_PLUGIN_DIR ) . 'themes/' . $this->theme_key;
			$this->theme_base_url     = trailingslashit( AMRLMS_LMS_PLUGIN_URL ) . 'themes/' . $this->theme_key;
			$this->theme_template_dir = $this->theme_base_dir . '/templates';
			$this->theme_template_url = $this->theme_base_url . '/templates';
			$this->supports_views     = false;

			parent::__construct();
		}
	}
}

add_action(
	'amrlms_themes_init',
	function() {
		AmrLms_Theme_Register_Legacy::add_theme_instance( 'legacy' );
	}
);
