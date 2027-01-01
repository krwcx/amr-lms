<?php
/**
 * AmrLms AL30 Displays an Exam Question row
 *
 * Available Variables:
 * $amrlms_question_answer : (array) Question answer array.
 *
 * $amrlms_exam_model      : (object) AMRLMS_Model_Exam instance.
 * $amrlms_question_model  : (object) AMRLMS_Model_Exam_Question instance.
 *
 * @since 4.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( ! isset( $amrlms_exam_model ) ) || ( ! is_a( $amrlms_exam_model, 'AMRLMS_Model_Exam' ) ) ) {
	return;
}

if ( ( ! isset( $amrlms_question_model ) ) || ( ! is_a( $amrlms_question_model, 'AMRLMS_Model_Exam_Question' ) ) ) {
	return;
}

$amrlms_block_content  = '';
$amrlms_answer_content = '';
$amrlms_input_disabled = '';
$amrlms_input_checked  = '';

if ( true === $amrlms_exam_model->is_graded ) {
	if ( ( isset( $amrlms_question_answer['student_answer_value'] ) ) && ( '' !== $amrlms_question_answer['student_answer_value'] ) ) {
		$amrlms_input_checked = ' checked="checked" ';
	}
}
if ( true === $amrlms_exam_model->is_graded ) {
	$amrlms_input_disabled = ' disabled="disabled" ';
}

$amrlms_answer_classes = $amrlms_question_model->get_answer_classes( $amrlms_question_answer, 'string' );

$amrlms_answer_content .= '<input type="radio" id="al-exam-question-answer-' . $amrlms_question_model->question_idx . '-' . $amrlms_question_answer['answer_idx'] . '" name="al-exam-question-answer[' . $amrlms_question_model->question_idx . ']" value="' . $amrlms_question_answer['answer_idx'] . '" ' . $amrlms_input_checked . ' ' . $amrlms_input_disabled . '/>';

if ( ! empty( $amrlms_answer_content && ! empty( $amrlms_question_answer['answer_label'] ) ) ) {
	$amrlms_answer_content .= '<label for="al-exam-question-answer-' . $amrlms_question_model->question_idx . '-' . $amrlms_question_answer['answer_idx'] . '">' . wp_kses_post( $amrlms_question_answer['answer_label'] ) . '</label>';

	$amrlms_block_content .= '<div class="' . $amrlms_answer_classes . '">' . $amrlms_answer_content . '</div>';
}

// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
echo $amrlms_block_content;
