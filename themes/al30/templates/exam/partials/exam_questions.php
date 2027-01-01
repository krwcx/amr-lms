<?php
/**
 * AmrLms AL30 Displays an Exam Questions
 *
 * Available Variables:
 * $questions_content    : (strong/HTML) Questions content.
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

?>
<ul class="al-exam-questions">
	<?php
	// We don't escape the $question_content because it's already escaped in the template where it was built.
	echo $questions_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
</ul>
