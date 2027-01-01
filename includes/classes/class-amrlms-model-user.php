<?php
/**
 * Class to extend AMRLMS_Model to AMRLMS_Model_User.
 *
 * @since 3.4.0
 * @package AmrLms\User
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! class_exists( 'AMRLMS_Model_User' ) ) && ( class_exists( 'AMRLMS_Model' ) ) ) {

	/**
	 * Class for AmrLms AMRLMS_Model_User.
	 *
	 * @since 3.4.0
	 * @uses AMRLMS_Model
	 */
	class AMRLMS_Model_User extends AMRLMS_Model {

		/**
		 * User ID of Model.
		 *
		 * @since 3.2.0
		 *
		 * @var integer $user_id.
		 */
		protected $user_id = null;

		/**
		 * User Object of Model.
		 *
		 * @since 3.2.0
		 *
		 * @var object $user WP_User instance.
		 */
		protected $user = null;

		/**
		 * Public constructor for class.
		 *
		 * @since 3.2.0
		 */
		private function __construct() {
		}
	}
}
