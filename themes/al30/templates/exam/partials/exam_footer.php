<?php
/**
 * AmrLms AL30 Displays an Exam Footer
 *
 * Available Variables:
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
<div class="al-exam-footer">
	<button type="submit" class="al-exam-button-next"><?php echo esc_html__( 'Next', 'amrlms' ); ?></button>
	<button type="submit" class="al-exam-button-submit"><?php echo esc_html__( 'Submit', 'amrlms' ); ?></button>
</div>
