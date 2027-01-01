<?php
/**
 * Displays Quiz Review Box
 *
 * @since 4.25.4
 * @version 4.25.4
 *
 * @var WpProQuiz_View_FrontQuiz $quiz_view      WpProQuiz_View_FrontQuiz instance.
 * @var WpProQuiz_Model_Quiz     $quiz           WpProQuiz_Model_Quiz instance.
 * @var array<string,mixed>      $shortcode_atts Array of shortcode attributes to create the Quiz.
 * @var int                      $question_count Number of Question to display.
 *
 * @package AmrLms\Templates\AL30\Quiz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Common.

if ( ( 2 === (int) $quiz->getQuizModus() ) && ( ! $quiz->isSkipQuestionDisabled() ) ) {
	$amrlms_quiz_legend_review = esc_html__( 'Review / Skip', 'amrlms' );
} else {
	$amrlms_quiz_legend_review = esc_html__( 'Review', 'amrlms' );
}
$amrlms_quiz_legend_review_label = amrlms_LMS::get_template(
	'amrlms_quiz_messages',
	array(
		'quiz_post_id' => $quiz->getID(),
		'context'      => 'quiz_quiz_review_message',
		'message'      => $amrlms_quiz_legend_review,
	)
);

/** This filter is documented in themes/legacy/templates/quiz/partials/show_quiz_review_legend.php */
$amrlms_quiz_legend_review_label = apply_filters( 'amrlms_quiz_legend_review_label', $amrlms_quiz_legend_review_label );

// Single Grading.
$amrlms_quiz_legend_answered_label = amrlms_LMS::get_template(
	'amrlms_quiz_messages',
	array(
		'quiz_post_id' => $quiz->getID(),
		'context'      => 'quiz_quiz_answered_message',
		'message'      => esc_html__( 'Answered', 'amrlms' ),
	)
);

/** This filter is documented in themes/legacy/templates/quiz/partials/show_quiz_review_legend.php */
$amrlms_quiz_legend_answered_label = apply_filters( 'amrlms_quiz_legend_answered_label', $amrlms_quiz_legend_answered_label );

$amrlms_quiz_legend_correct_label = amrlms_LMS::get_template(
	'amrlms_quiz_messages',
	array(
		'quiz_post_id' => $quiz->getID(),
		'context'      => 'quiz_quiz_answered_correct_message',
		'message'      => esc_html__( 'Correct', 'amrlms' ),
	)
);

/** This filter is documented in themes/legacy/templates/quiz/partials/show_quiz_review_legend.php */
$amrlms_quiz_legend_correct_label = apply_filters( 'amrlms_quiz_legend_correct_label', $amrlms_quiz_legend_correct_label );

$amrlms_quiz_legend_incorrect_label = amrlms_LMS::get_template(
	'amrlms_quiz_messages',
	array(
		'quiz_post_id' => $quiz->getID(),
		'context'      => 'quiz_quiz_answered_incorrect_message',
		'message'      => esc_html__( 'Incorrect', 'amrlms' ),
	)
);

/** This filter is documented in themes/legacy/templates/quiz/partials/show_quiz_review_legend.php */
$amrlms_quiz_legend_incorrect_label = apply_filters( 'amrlms_quiz_legend_incorrect_label', $amrlms_quiz_legend_incorrect_label );

?>
<div class="wpProQuiz_reviewLegend">
	<ol>
		<li class="amrlms-quiz-review-legend-item-review">
			<span class="wpProQuiz_reviewColor wpProQuiz_reviewColor_Review"></span>
			<span class="wpProQuiz_reviewText"><?php echo wp_kses_post( $amrlms_quiz_legend_review_label ); ?></span>
		</li>
		<li class="amrlms-quiz-review-legend-item-answered">
			<span class="wpProQuiz_reviewColor wpProQuiz_reviewColor_Answer"></span>
			<span class="wpProQuiz_reviewText"><?php echo wp_kses_post( $amrlms_quiz_legend_answered_label ); ?></span>
		</li>
		<li class="amrlms-quiz-review-legend-item-correct">
			<span class="wpProQuiz_reviewColor wpProQuiz_reviewColor_AnswerCorrect"></span>
			<span class="wpProQuiz_reviewText"><?php echo wp_kses_post( $amrlms_quiz_legend_correct_label ); ?></span>
		</li>
		<li class="amrlms-quiz-review-legend-item-incorrect">
			<span class="wpProQuiz_reviewColor wpProQuiz_reviewColor_AnswerIncorrect"></span>
			<span class="wpProQuiz_reviewText"><?php echo wp_kses_post( $amrlms_quiz_legend_incorrect_label ); ?></span>
		</li>
	</ol>
	<div style="clear: both;"></div>
</div>
