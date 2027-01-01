<?php
/**
 * AmrLms AL30 Displays an Exam Result Message.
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

?><div class="al-exam-result-message">
<?php
if ( true === $amrlms_exam_model->is_graded ) {
	$amrlms_exam_result_message = $amrlms_exam_model->get_result_message();
	$amrlms_exam_result_message = trim( $amrlms_exam_result_message );
	if ( ! empty( $amrlms_exam_result_message ) ) {
		echo wp_kses_post( $amrlms_exam_result_message );
	}

	$amrlms_exam_result_button_params = $amrlms_exam_model->get_result_button_params();
	if ( ( isset( $amrlms_exam_result_button_params['redirect_url'] ) ) && ( isset( $amrlms_exam_result_button_params['button_label'] ) ) ) {
		?>
		<p class="result-button"><a href="<?php echo esc_url( $amrlms_exam_result_button_params['redirect_url'] ); ?>" class="al-exam-result-button"><?php echo esc_html( $amrlms_exam_result_button_params['button_label'] ); ?></a></p>
		<?php
	}
}
?>
</div>
