<?php
/**
 * Course Metaboxes.
 *
 * Introduces metaboxes at Add/Edit Course page to be used as
 * a wrapper by the React application at front-end.
 *
 * @since 3.0.0
 * @package AmrLms\Course
 */

namespace AmrLms\Course\Metaboxes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the meta boxes to course post type.
 *
 * Fires on `amrlms_add_meta_boxes` and `add_meta_boxes_amrlms-courses` hook.
 *
 * @since 3.0.0
 */
function add_meta_boxes() {

	$screen = get_current_screen();

	if ( 'amrlms-courses' !== get_post_type( get_the_ID() ) &&
		'amrlms-courses_page_courses-builder' !== $screen->id ) {
		return;
	}

	add_meta_box(
		'amrlms-course-lessons',
		sprintf( '%s', \AmrLms_Custom_Label::get_label( 'lessons' ) ),
		'AmrLms\Course\Metaboxes\meta_box_lessons_callback',
		null,
		'side'
	);

	add_meta_box(
		'amrlms-course-topics',
		sprintf( '%s', \AmrLms_Custom_Label::get_label( 'topics' ) ),
		'AmrLms\Course\Metaboxes\meta_box_topics_callback',
		null,
		'side'
	);

	add_meta_box(
		'amrlms-course-quizzes',
		sprintf( '%s', \AmrLms_Custom_Label::get_label( 'quizzes' ) ),
		'AmrLms\Course\Metaboxes\meta_box_quizzes_callback',
		null,
		'side'
	);

}
add_action( 'add_meta_boxes_amrlms-courses', 'AmrLms\Course\Metaboxes\add_meta_boxes' );
add_action( 'amrlms_add_meta_boxes', 'AmrLms\Course\Metaboxes\add_meta_boxes' );

/**
 * Prints the lesson metabox content.
 *
 * @since 3.0.0
 */
function meta_box_lessons_callback() {
	?>
	<div id="amrlms-lessons-app"></div>
	<?php
}

/**
 * Prints the topics metabox content.
 *
 * @since 3.0.0
 */
function meta_box_topics_callback() {
	?>
	<div id="amrlms-topics-app"></div>
	<?php
}

/**
 * Prints the quizzes meta box content.
 *
 * @since 3.0.0
 */
function meta_box_quizzes_callback() {
	?>
	<div id="amrlms-quizzes-app"></div>
	<?php
}
