<?php
/**
 * AmrLms AL30 Displays an Exam Questions
 *
 * Available Variables:
 * $amrlms_question_description : (strong/HTML) Block content for description.
 *
 * $amrlms_exam_model           : (object) AMRLMS_Model_Exam instance.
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

if ( isset( $amrlms_question_description ) ) {
	$amrlms_question_description = trim( $amrlms_question_description );
	if ( ( ! empty( $amrlms_question_description ) ) && ( '<p></p>' !== $amrlms_question_description ) ) {
		?>
		<div class="al-exam-question-description">
			<?php echo wp_kses_post( $amrlms_question_description ); ?>
		</div>
		<?php
	}
}
