<?php
/**
 * Process the al_groupinfo block
 *
 * @file
 * @package AmrLms\Certificate_Builder
 */

namespace AmrLms_Certificate_Builder\Component\Builder\Pdf\Blocks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class AmrLms_al_Courseinfo
 *
 * @package AmrLms\Certificate_Builder
 */
class AmrLms_al_Groupinfo extends AmrLms_al_Usermeta {
	/**
	 * Trigger
	 *
	 * @return void
	 */
	public function run() {
		$block = new \WP_Block( $this->block );
		$el    = sprintf( '<div id="%s">' . $block->render() . '</div>', $this->block['id'] );
		$this->html->add( $el );
		$this->buial_style();
	}
}
