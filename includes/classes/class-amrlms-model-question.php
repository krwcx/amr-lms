<?php
/**
 * Class to extend AMRLMS_Model_Post to AMRLMS_Model_Question.
 *
 * @since 3.4.0
 * @package AmrLms\Question
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AMRLMS_Model_Post' ) ) && ( ! class_exists( 'AMRLMS_Model_Question' ) ) ) {
	/**
	 * Class for AmrLms Model Question.
	 *
	 * @since 3.4.0
	 * @uses AMRLMS_Model_Post
	 */
	class AMRLMS_Model_Question extends AMRLMS_Model_Post {

		/**
		 * Initialize post.
		 *
		 * @since 3.4.0
		 *
		 * @param int $question_id Question Post ID to load.
		 */
		public function __construct( $question_id = 0 ) {
			$this->post_type = amrlms_get_post_type_slug( 'question' );
			$this->load( $question_id );
		}

		/**
		 * Load question
		 *
		 * @param int $question_id Question ID.
		 */
		public function load( $question_id ) {}

		// End of functions.
	}
}
