<?php
/**
 * Class to extend AMRLMS_Model_Post to AMRLMS_Model_Group.
 *
 * @since 3.4.0
 * @package AmrLms\Group
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AMRLMS_Model_Post' ) ) && ( ! class_exists( 'AMRLMS_Model_Group' ) ) ) {
	/**
	 * Class for AmrLms Model Group.
	 *
	 * @since 3.4.0
	 * @uses AMRLMS_Model_Post
	 */
	class AMRLMS_Model_Group extends AMRLMS_Model_Post {

		/**
		 * Initialize post.
		 *
		 * @since 3.4.0
		 *
		 * @param int $group_id Group Post ID to load.
		 */
		public function __construct( $group_id = 0 ) {
			$this->post_type = amrlms_get_post_type_slug( 'group' );

			$this->load( $group_id );
		}

		/**
		 * Load group
		 *
		 * @param int $group_id Group ID.
		 */
		public function load( $group_id ) {}

		// End of functions.
	}
}
