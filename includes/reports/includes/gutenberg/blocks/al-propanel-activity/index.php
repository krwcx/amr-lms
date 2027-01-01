<?php
/**
 * Handles all server side logic for the al-propanel-activity Gutenberg Block.
 *
 * @since 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'AmrLms_ProPanel_Gutenberg_Block' ) && ! class_exists( 'AmrLms_ProPanel_Gutenberg_Block_Activity' ) ) {
	/**
	 * Class for handling AmrLms Login Block
	 *
	 * @since 4.17.0
	 */
	class AmrLms_ProPanel_Gutenberg_Block_Activity extends AmrLms_ProPanel_Gutenberg_Block {
		/**
		 * Object constructor
		 *
		 * @since 4.17.0
		 */
		public function __construct() {
			$this->shortcode_slug   = 'al_reports';
			$this->shortcode_widget = 'activity';
			$this->block_slug       = 'al-propanel-activity';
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

		/**
		 * Process the block attributes before render.
		 *
		 * @param array $block_attributes Array of block attributes.
		 *
		 * @since 4.17.0
		 * @return array $block_attributes
		 */
		protected function process_block_attributes( $block_attributes = array() ) {
			if ( isset( $block_attributes['preview_show'] ) ) {
				unset( $block_attributes['preview_show'] );
			}

			return $block_attributes;
		}
	}
}
new AmrLms_ProPanel_Gutenberg_Block_Activity();
