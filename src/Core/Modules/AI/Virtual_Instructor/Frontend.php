<?php
/**
 * Frontend class file.
 *
 * @since 4.13.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\AI\Virtual_Instructor;

use AMRLMS_Post_Types;
use AmrLms\Core\Models\Product;
use AmrLms\Core\Models\Virtual_Instructor as Virtual_Instructor_Model;
use AmrLms\Core\Utilities\Cast;
use WP_Post;

/**
 * Frontend class.
 *
 * @since 4.13.0
 */
class Frontend {
	/**
	 * Outputs chatbox wrapper HTML.
	 *
	 * @since 4.13.0
	 *
	 * @return void
	 */
	public function output_chatbox_wrapper(): void {
		global $post;

		if ( ! $this->chat_can_be_initialized() ) {
			return;
		}

		$course_id = Cast::to_int(
			amrlms_get_course_id( $post->ID )
		);
		$model     = Virtual_Instructor_Model::get_by_course_id( $course_id );

		if ( ! $model instanceof Virtual_Instructor_Model ) {
			return;
		}

		printf(
			'<div class="amrlms-virtual-instructor" data-id="%s" data-course_id="%s"></div>',
			esc_attr( Cast::to_string( $model->get_id() ) ),
			esc_attr( Cast::to_string( $course_id ) )
		);
	}

	/**
	 * Enqueues scripts and styles on frontend.
	 *
	 * @since 4.13.0
	 *
	 * @return void
	 */
	public function enqueue_scripts(): void {
		if ( ! $this->chat_can_be_initialized() ) {
			return;
		}

		wp_enqueue_script(
			'amrlms-chatbox',
			AMRLMS_LMS_PLUGIN_URL . 'src/assets/dist/js/modules/ai/virtual-instructor/chatbox.js',
			[ 'jquery' ],
			AMRLMS_SCRIPT_VERSION_TOKEN,
			true
		);

		wp_localize_script(
			'amrlms-chatbox',
			'amrlmsVirtualInstructor',
			[
				'actions' => [
					'init'  => AJAX\Chat_Init::$action,
					'input' => AJAX\Chat_Input::$action,
					'send'  => AJAX\Chat_Send::$action,
				],
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => [
					'init'  => wp_create_nonce( AJAX\Chat_Init::$action ),
					'input' => wp_create_nonce( AJAX\Chat_Input::$action ),
					'send'  => wp_create_nonce( AJAX\Chat_Send::$action ),
				],
			]
		);
	}

	/**
	 * Checks if virtual instructor chatbox can be initialized.
	 *
	 * @since 4.13.0
	 *
	 * @return bool True if chatbox can be initialized, otherwise false.
	 */
	private function chat_can_be_initialized(): bool {
		global $post;

		if ( ! is_user_logged_in() ) {
			return false;
		}

		if ( ! $post instanceof WP_Post ) {
			return false;
		}

		if ( ! in_array(
			$post->post_type,
			amrlms_get_post_type_slug(
				[
					AMRLMS_Post_Types::COURSE,
					AMRLMS_Post_Types::LESSON,
					AMRLMS_Post_Types::TOPIC,
				]
			),
			true
		) ) {
			return false;
		}

		$course_id = Cast::to_int(
			amrlms_get_course_id( $post->ID )
		);

		if ( $course_id <= 0 ) {
			return false;
		}

		$product = Product::find( $course_id );

		if ( ! $product instanceof Product ) {
			return false;
		}

		$user_id = get_current_user_id();

		if ( ! $product->user_has_access( $user_id ) ) {
			return false;
		}

		$model = Virtual_Instructor_Model::get_by_course_id( $course_id );

		if ( ! $model instanceof Virtual_Instructor_Model ) {
			return false;
		}

		return true;
	}
}
