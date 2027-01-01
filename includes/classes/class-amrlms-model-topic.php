<?php
/**
 * Class to extend AMRLMS_Model_Post to AMRLMS_Model_Topic.
 *
 * @since 2.6.1
 * @package AmrLms\Topic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AMRLMS_Model_Post' ) ) && ( ! class_exists( 'AMRLMS_Model_Topic' ) ) ) {
	/**
	 * Class for AmrLms Topic.
	 *
	 * @since 2.6.1
	 * @uses AMRLMS_Model
	 */
	class AMRLMS_Model_Topic extends AMRLMS_Model_Post {

		/**
		 * Initialize post.
		 *
		 * @since 2.6.1
		 *
		 * @param int $topic_id Topic Post ID to load.
		 */
		public function __construct( $topic_id = 0 ) {
			$this->post_type = amrlms_get_post_type_slug( 'topic' );

			$this->load( $topic_id );
		}

		/**
		 * Load topic
		 *
		 * @param int $topic_id Topic ID.
		 */
		public function load( $topic_id ) {}

		// End of functions.
	}
}
