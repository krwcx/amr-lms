<?php
/**
 * Class to extend AMRLMS_Model_Post to AMRLMS_Model_Quiz.
 *
 * @since 2.6.0
 * @package AmrLms\Quiz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! class_exists( 'AMRLMS_Model_Quiz' ) ) && ( class_exists( 'AMRLMS_Model_Post' ) ) ) {
	/**
	 * Class for AmrLms Quiz.
	 *
	 * @since 2.6.0
	 * @uses AMRLMS_Model
	 */
	class AMRLMS_Model_Quiz extends AMRLMS_Model_Post {

		/**
		 * Initialize post.
		 *
		 * @since 3.2.0
		 *
		 * @param int $quiz_id Quiz Post ID to load.
		 */
		public function __construct( $quiz_id = 0 ) {
			$this->post_type = amrlms_get_post_type_slug( 'quiz' );
			$this->load( $quiz_id );
		}

		/**
		 * Load quiz
		 *
		 * @param int $quiz_id Quiz ID.
		 */
		public function load( $quiz_id ) {}

		// End of functions.
	}
}
