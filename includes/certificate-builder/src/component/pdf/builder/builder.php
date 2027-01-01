<?php
/**
 * Builder interface
 *
 * @file
 * @package AmrLms\Certificate_Builder
 */

namespace AmrLms_Certificate_Builder\Component\Pdf\Builder;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

interface Builder {
	/**
	 * Output the content
	 *
	 * @return string
	 */
	public function output();
}
