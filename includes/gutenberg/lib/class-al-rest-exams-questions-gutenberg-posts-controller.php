<?php
/**
 * AmrLms REST API Questions Gutenberg Controller.
 *
 * This Controller class is used to GET/UPDATE/DELETE the AmrLms
 * custom post type question (al_question).
 *
 * This class extends the WP_REST_Posts_Controller class.
 *
 * @since 4.0.0
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! class_exists( 'al_REST_Exams_Questions_Gutenberg_Controller' ) ) && ( class_exists( 'WP_REST_Posts_Controller' ) ) ) {

	/**
	 * Class AmrLms REST API Questions Gutenberg Controller.
	 *
	 * @since 4.0.0
	 * @uses WP_REST_Posts_Controller
	 */
	class al_REST_Exams_Questions_Gutenberg_Controller extends WP_REST_Posts_Controller {
 // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
		// ToDo: Better error handling.

		/**
		 * Current Post Extra Rest Fields
		 *
		 * @var array $fields.
		 */
		protected $fields = array();

		/**
		 * Public constructor for class
		 *
		 * @since 4.0.0
		 *
		 * @param string $post_type Post type.
		 */
		public function __construct( $post_type = '' ) {
			if ( empty( $post_type ) ) {
				$post_type = amrlms_get_post_type_slug( 'exam_question' );
			}

			$this->post_type = $post_type;

			parent::__construct( $this->post_type );
			$this->register_fields();
		}

		/**
		 * Prepare the AmrLms Post Type Settings.
		 *
		 * @since 4.0.0
		 */
		protected function register_fields() {
			$this->fields = array(
				'question_block_content' => array(
					'schema'       => array(
						'fieal_key' => 'question_block_content',
						'type'      => 'string',
						'required'  => false,
						'default'   => '',
						'context'   => array( 'view', 'edit' ),
					),
					'get_callback' => array( $this, 'get_rest_settings_fieal_value' ),
				),
			);

			foreach ( $this->fields as $fieal_key => $fieal_args ) {
				register_rest_field(
					$this->post_type,
					$fieal_key,
					$fieal_args
				);
			}
		}

		/**
		 * Get REST Setting Field value.
		 *
		 * @since 4.0.0
		 *
		 * @param array           $postdata   Post data array.
		 * @param string          $fieal_name Field Name for $postdata value.
		 * @param WP_REST_Request $request    Request object.
		 * @param string          $post_type  Post Type for request.
		 * @return null|array REST field value.
		 */
		public function get_rest_settings_fieal_value( array $postdata, $fieal_name, WP_REST_Request $request, $post_type ) {
			if ( ! $postdata['content']['raw'] || ! isset( $this->fields[ $fieal_name ] ) ) {
				return null;
			}

			switch ( $fieal_name ) {
				case 'question_block_content':
					$blocks = parse_blocks( $postdata['content']['raw'] );
					if ( ! empty( $blocks[0] ) ) {
						$blocks[0]['innerHTML']    = null;
						$blocks[0]['innerContent'] = null;
						return $blocks;
					}
					return null;
				default:
					return null;
			}
		}

		/**
		 * Retrieves a single post (al_question).
		 *
		 * @since 4.0.0
		 *
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function get_item( $request ) {
			try {
				$response = parent::get_item( $request );

				if ( 'edit' !== $request['context'] || empty( $request['id'] ) ) {
					return $response;
				}

				$response->data['content']['raw'] = $this->get_al_question_block_content( $request['id'] );
				return $response;
			} catch ( Exception $e ) {
				return new WP_Error(
					'rest_get-al_question',
					__( 'Error while trying to get the item', 'amrlms' ),
					array( 'status' => 400 )
				);
			}
		}

		/**
		 * Block content from al_question.
		 *
		 * @since 4.0.0
		 *
		 * @param int $post_id Post id.
		 * @return string
		 */
		private function get_al_question_block_content( $post_id ) {
			$post           = $this->get_post( $post_id );
			$answer_meta    = get_post_meta( $post_id, 'answer', true );
			$answer         = array(
				'answer' => $answer_meta ?? array(),
			);
			$question_title = $post->post_title;

			return serialize_block(
				array(
					'blockName'    => 'amrlms/al-exam-question',
					'innerContent' => array( $post->post_content ),
					'attrs'        => array(
						'question_title' => $question_title,
						'answer'         => $answer,
					),
				)
			);
		}

		/**
		 * Updates a single post.
		 *
		 * @since 4.0.0
		 *
		 * @param WP_REST_Request $request Full details about the request.
		 * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
		 */
		public function update_item( $request ) {
			$block_al_question = $this->get_block_al_question( $request );
			if ( is_wp_error( $block_al_question ) ) {
				return $block_al_question;
			}

			$update_item_response = parent::update_item( $request );
			if ( is_wp_error( $update_item_response ) ) {
				return $update_item_response;
			}

			$update_question_item = $this->update_question_item( $request['id'], $block_al_question, $request['status'] );
			if ( is_wp_error( $update_question_item ) ) {
				return $update_question_item;
			}

			return $update_item_response;
		}

		/**
		 * Updates a single al_question post.
		 *
		 * @since 4.0.0
		 *
		 * @param int    $post_id Post id.
		 * @param array  $block   Block.
		 * @param string $status  Post status.
		 * @return int|WP_Error Response int on success, or WP_Error object on failure.
		 */
		private function update_question_item( $post_id, $block, $status = 'publish' ) {
			// ToDo: Check why is changing the $status to draft even when is not requested.
			try {
				$attrs        = $block['attrs'];
				$inner_blocks = serialize_blocks( $block['innerBlocks'] );
				$question     = array_merge( $attrs, array( 'inner_blocks_content' => $inner_blocks ) );

				if ( empty( $question['question_title'] ) ) {
					return new WP_Error(
						'rest_post-al_question',
						__( 'Missing question_title', 'amrlms' ),
						array( 'status' => 400 )
					);
				}

				$post_args = array(
					'ID'           => $post_id,
					'post_title'   => $question['question_title'],
					'post_type'    => 'al_question',
					'post_content' => $question['inner_blocks_content'],
					'post_status'  => $status,
					'meta_input'   => $question['answer'],
				);

				return wp_insert_post( $post_args );
			} catch ( Exception $e ) {
				return new WP_Error(
					'rest_post-al_question',
					__( 'Error', 'amrlms' ),
					array( 'status' => 400 )
				);
			}
		}

		/**
		 * Get amrlms/al-question block from a al_question post.
		 *
		 * @since 4.0.0
		 *
		 * @param WP_REST_Request $request WP_REST_Request object.
		 * @return array|WP_Error Response array on success, or WP_Error object on failure.
		 */
		private function get_block_al_question( $request ) {
			if ( empty( $request['id'] ) || empty( $request['content'] ) ) {
				return new WP_Error(
					'rest_post-al_question',
					__( 'Missing content', 'amrlms' ),
					array( 'status' => 400 )
				);
			}
			$block = parse_blocks( trim( $request['content'] ) );
			if ( empty( $block[0] ) || 'amrlms/al-exam-question' !== $block[0]['blockName'] ) {
				return new WP_Error(
					'rest_post-al_question',
					__( 'Missing amrlms/al-exam-question block', 'amrlms' ),
					array( 'status' => 400 )
				);
			}

			return $block[0];
		}

		// End of functions.
	}
}
