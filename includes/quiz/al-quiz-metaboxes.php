<?php
/**
 * Quiz Metaboxes.
 *
 * Introduces metaboxes at Add/Edit Quiz page to be used as
 * a wrapper by the React application at front-end.
 *
 * @since 3.0.0
 * @package AmrLms
 */

namespace AmrLms\Quiz\Metaboxes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the metaboxes for quiz post type.
 *
 * Fires on `add_meta_boxes_amrlms-quiz` and `amrlms_add_meta_boxes` hook.
 *
 * @since 3.0.0
 */
function add_meta_boxes() {

	$screen = get_current_screen();

	if ( 'amrlms-quiz' !== get_post_type( get_the_ID() ) &&
		'amrlms-quiz_page_quizzes-builder' !== $screen->id ) {
		return;
	}

	add_meta_box(
		'amrlms-quiz-questions',
		sprintf( '%s', \AmrLms_Custom_Label::get_label( 'questions' ) ),
		'AmrLms\Quiz\Metaboxes\meta_box_questions_callback',
		null,
		'side'
	);
}
add_action( 'add_meta_boxes_amrlms-quiz', 'AmrLms\Quiz\Metaboxes\add_meta_boxes' );
add_action( 'amrlms_add_meta_boxes', 'AmrLms\Quiz\Metaboxes\add_meta_boxes' );

/**
 * Prints the output for quiz navigation meta box.
 *
 * @since 3.0.0
 */
function meta_box_questions_callback() {
	?>
	<div id="amrlms-questions-app"></div>
	<?php
}
