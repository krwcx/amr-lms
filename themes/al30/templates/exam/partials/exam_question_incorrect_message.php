<?php
/**
 * AmrLms AL30 Displays an Exam Question Incorrect Message.
 *
 * Available Variables:
 * $amrlms_question_incorrect_message : (string/HTML) Question incorrect message.
 *
 * $amrlms_exam_model                 : (object) AMRLMS_Model_Exam instance.
 * $amrlms_question_model             : (object) AMRLMS_Model_Exam_Question instance.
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

if ( ! isset( $amrlms_question_incorrect_message ) ) {
	$amrlms_question_incorrect_message = '';
}

if ( ( true !== $amrlms_exam_model->is_graded ) || ( true === $amrlms_question_model->get_grade ) ) {
	$amrlms_question_incorrect_message = '';
}

$amrlms_question_incorrect_message = trim( $amrlms_question_incorrect_message );
if ( '<p></p>' === $amrlms_question_incorrect_message ) {
	$amrlms_question_incorrect_message = '';
}

if ( ! empty( $amrlms_question_incorrect_message ) ) {
	?><div class="al-exam-question-incorrect-message"><?php echo wp_kses_post( $amrlms_question_incorrect_message ); ?></div>
	<?php
}
