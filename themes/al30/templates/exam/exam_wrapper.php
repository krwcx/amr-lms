<?php
/**
 * AmrLms AL30 Displays an Exam Wrapper
 *
 * Available Variables:
 *
 * $exam_content        : (string/HTML) Content for Exam.
 * $amrlms_exam_model : (object) AMRLMS_Model_Exam instance.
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

$amrlms_question_classes = 'al-exam-content';
if ( true === $amrlms_exam_model->is_graded ) {
	$amrlms_question_classes .= ' al-exam-graded';
	if ( true === $amrlms_exam_model->get_grade ) {
		$amrlms_question_classes .= ' al-exam-graded-passed';
	} else {
		$amrlms_question_classes .= ' al-exam-graded-failed';
	}
} else {
	$amrlms_question_classes .= ' al-exam-not-graded';
}
?>
<div id="al-exam-content-<?php echo absint( $amrlms_exam_model->exam_id ); ?>" class="<?php echo esc_attr( $amrlms_question_classes ); ?>">

	<?php if ( true !== $amrlms_exam_model->is_graded ) { ?>
		<form method="POST" action="<?php echo esc_url( get_permalink( $amrlms_exam_model->exam_id ) ); ?>">
			<input type="hidden" name="exam-nonce" value="<?php echo esc_attr( $amrlms_exam_model->form_nonce ); ?>" />
			<input type="hidden" id="al-form-exam-id" name="exam_id" value="<?php echo absint( $amrlms_exam_model->exam_id ); ?>" />
			<input type="hidden" id="al-form-exam-started" name="exam_started" value="0" />
			<input type="hidden" id="al-form-exam-course-id" name="course_id" value="<?php echo absint( $amrlms_exam_model->course_id ); ?>" />
			<input type="hidden" id="al-form-exam-user-id" name="user_id" value="<?php echo absint( $amrlms_exam_model->user_id ); ?>" />
		<?php
	}

	// We don't escape the $exam_content because it's already escaped in the template where it was built.
	echo $exam_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>

	<?php if ( true !== $amrlms_exam_model->is_graded ) { ?>
		</form>
	<?php } ?>
</div>
