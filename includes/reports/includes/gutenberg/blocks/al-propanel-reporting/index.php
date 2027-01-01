<?php
/**
 * Handles all server side logic for the al-propanel-reporting Gutenberg Block.
 *
 * @since 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;

if ( ( class_exists( 'AmrLms_ProPanel_Gutenberg_Block' ) ) && ( ! class_exists( 'AmrLms_ProPanel_Gutenberg_Block_Reporting' ) ) ) {
	/**
	 * Class for handling AmrLms Login Block
	 */
	class AmrLms_ProPanel_Gutenberg_Block_Reporting extends AmrLms_ProPanel_Gutenberg_Block {
		/**
		 * Object constructor
		 */
		public function __construct() {
			$this->shortcode_slug   = 'al_reports';
			$this->shortcode_widget = 'reporting';
			$this->block_slug       = 'al-propanel-reporting';
			$this->block_attributes = array(
				'preview_show'   => array(
					'type' => 'boolean',
				),
				'filter_groups'  => array(
					'type' => 'int',
				),
				'filter_courses' => array(
					'type' => 'int',
				),
				'filter_users'   => array(
					'type' => 'int',
				),
				'filter_status'  => array(
					'type' => 'string',
				),
				'per_page'       => array(
					'type' => 'int',
				),
			);
			$this->self_closing     = true;

			$this->init();
		}

		/** This function is documented in includes/gutenberg/lib/class-amrlms-propanel-gutenberg-block.php */
		protected function process_block_attributes( $block_attributes = array() ) {
			if ( isset( $block_attributes['preview_show'] ) ) {
				unset( $block_attributes['preview_show'] );
			}

			return $block_attributes;
		}

		// End of functions.
	}
}
new AmrLms_ProPanel_Gutenberg_Block_Reporting();
