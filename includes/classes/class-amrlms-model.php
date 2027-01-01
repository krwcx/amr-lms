<?php
/**
 * Abstract class for AMRLMS_Model.
 *
 * @since 3.2.0
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AMRLMS_Model' ) ) {
	/**
	 * Class for AmrLms AMRLMS_Model.
	 *
	 * @since 3.2.0
	 */
	abstract class AMRLMS_Model {

		/**
		 * Private constructor for class.
		 *
		 * @since 3.3.0
		 */
		private function __construct() {}
	}
}
