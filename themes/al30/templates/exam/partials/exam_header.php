<?php
/**
 * AmrLms AL30 Displays an Exam Header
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
<div class="al-exam-header">
	<button type="submit" class="al-exam-button-start">
		<?php
		echo sprintf(
		// translators: placeholder: Exam.
			esc_html_x( 'Start %s', 'placeholder: Exam', 'amrlms' ),
			esc_html( amrlms_get_custom_label( 'exam' ) )
		);
		?>
		</button>
	<button type="submit" class="al-exam-button-results"><?php echo esc_html__( 'View Results', 'amrlms' ); ?></button>
	<?php
	/**
	 * Filter to show exam progress.
	 *
	 * @since 4.0.0
	 *
	 * @param bool $show_exam_progress   Whether to show exam progress.
	 * @param int  $exam_id              ID of the Exam post.
	 */
	if ( apply_filters( 'amrlms_exam_question_row_show_number', true, $amrlms_exam_model->exam_id ) ) {
		?>
			<div class="al-exam-progress">
				<div class="al-exam-progress-text">
				<?php
				echo wp_kses_post(
					sprintf(
						// translators: plaseholders: Exam label, Question number, Questions count, Question(s) label, Percentage.
						_x( '%1$s progress: %2$s of %3$s %4$s (%5$s%%)', 'Exam label, Question number, Questions count, Question(s) label, Percentage', 'amrlms' ),
						amrlms_get_custom_label( 'exam' ),
						'<span class="al-exam-progress-text-current">0</span>',
						'<span class="al-exam-progress-text-total">0</span>',
						$amrlms_exam_model->questions_count > 1 ? amrlms_get_custom_label_lower( 'questions' ) : amrlms_get_custom_label_lower( 'question' ),
						'<span class="al-exam-progress-text-percentage">0</span>'
					)
				);
				?>
				</div>
				<div class="al-exam-progress-bar">
					<span class="al-exam-progress-bar-fill" style="width: 30%;"></span>
				</div>
			</div>
			<?php
	}
	?>
</div>
