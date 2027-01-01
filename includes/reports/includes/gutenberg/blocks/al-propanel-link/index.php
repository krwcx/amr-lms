<?php
/**
 * Handles all server side logic for the ProPanel Link Gutenberg Block.
 *
 * @since 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'AmrLms_ProPanel_Gutenberg_Block' ) && ! class_exists( 'AmrLms_ProPanel_Gutenberg_Block_Link' ) ) {
	/**
	 * Class for handling AmrLms Login Block
	 *
	 * @since 4.17.0
	 */
	class AmrLms_ProPanel_Gutenberg_Block_Link extends AmrLms_ProPanel_Gutenberg_Block {
		/**
		 * Object constructor
		 *
		 * @since 4.17.0
		 */
		public function __construct() {
			$this->shortcode_slug   = 'al_reports';
			$this->shortcode_widget = 'link';
			$this->block_slug       = 'al-propanel-link';
			$this->block_attributes = array(
				'content' => array(
					'type'    => 'link',
					'default' => __( 'Show ProPanel Full Page', 'amrlms' ),
				),
			);
			$this->self_closing     = false;

			$this->init();
		}

		/**
		 * Process the block attributes before render.
		 *
		 * @since 4.17.0
		 *
		 * @param array $block_attributes Array of block attributes.
		 *
		 * @return array $block_attributes
		 */
		protected function process_block_attributes( $block_attributes = array() ) {
			if ( isset( $block_attributes['content'] ) ) {
				unset( $block_attributes['content'] );
			}

			return $block_attributes;
		}
	}
}
new AmrLms_ProPanel_Gutenberg_Block_Link();
