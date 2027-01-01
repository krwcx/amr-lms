<?php
/**
 * AmrLms AL30 Displays an Exam Question row
 *
 * Available Variables:
 * $amrlms_question_content      : (strong/HTML) Question content.
 *
 * $amrlms_exam_model            : (object) AMRLMS_Model_Exam instance.
 * $amrlms_question_model        : (object) AMRLMS_Model_Exam_Question instance.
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

$amrlms_question_classes = $amrlms_question_model->get_question_classes( 'string' );

?>
<li class="<?php echo esc_attr( $amrlms_question_classes ); ?>">
	<div class="al-exam-question-title">
		<?php
		echo wp_kses_post( $amrlms_question_model->question_title );
		?>
	</div>
	<?php
	// We don't escape the $question_content because it's already escaped in the template where it was built.
	echo $amrlms_question_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
</li>
