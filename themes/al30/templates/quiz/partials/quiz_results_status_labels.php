<?php
/**
 * Displays Quiz Results Status Labels
 *
 * @since 4.21.4
 * @version 4.21.4
 *
 * @package AmrLms\Templates\AL30\Quiz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="al-quiz-question-item__status">
	<span class="al-quiz-question-item__status--correct">
		<?php echo esc_html__( 'Correct', 'amrlms' ); ?>
	</span>
	<span class="al-quiz-question-item__status--incorrect">
		<?php echo esc_html__( 'Incorrect', 'amrlms' ); ?>
	</span>
	<span class="al-quiz-question-item__status--missed">
		<?php echo esc_html__( 'Correct answer', 'amrlms' ); ?>
	</span>
</div>
