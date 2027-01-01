<?php
/**
 * AmrLms AL30 Displays an Exam Question row
 *
 * Available Variables:
 * $amrlms_question_answers : (array) Question answers array.
 *
 * $amrlms_exam_model       : (object) AMRLMS_Model_Exam instance.
 * $amrlms_question_model   : (object) AMRLMS_Model_Exam_Question instance.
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

$amrlms_block_content = '';

if ( ( isset( $amrlms_question_answers ) ) && ( is_array( $amrlms_question_answers ) ) ) {
	foreach ( $amrlms_question_answers as $amrlms_question_answer ) {
		$amrlms_answer_content = '';

		$amrlms_answer_content = amrlms_LMS::get_template(
			'exam/partials/exam_question_answer_types/exam_question_answer_' . $amrlms_question_model->question_type . '.php',
			array(
				'amrlms_question_answer' => $amrlms_question_answer,
				'amrlms_exam_model'      => $amrlms_exam_model,
				'amrlms_question_model'  => $amrlms_question_model,
			)
		);

		if ( ( is_string( $amrlms_answer_content ) ) && ( ! empty( $amrlms_answer_content ) ) ) {
			$amrlms_block_content .= $amrlms_answer_content;
		}
	}
}
?>
<div class="al-exam-question-answers">
	<?php
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo $amrlms_block_content;
	?>
</div>

