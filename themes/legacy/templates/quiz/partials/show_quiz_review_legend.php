<?php
/**
 * Displays Quiz Review Box
 *
 * Available Variables:
 *
 * @var object $quiz_view WpProQuiz_View_FrontQuiz instance.
 * @var object $quiz      WpProQuiz_Model_Quiz instance.
 * @var array  $shortcode_atts Array of shortcode attributes to create the Quiz.
 * @var int    $question_count Number of Question to display.
 * @since 3.2.0
 *
 * @package AmrLms\Templates\Legacy\Quiz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Common.
$amrlms_quiz_legend_current_label = amrlms_LMS::get_template(
	'amrlms_quiz_messages',
	array(
		'quiz_post_id' => $quiz->getID(),
		'context'      => 'quiz_quiz_current_message',
		'message'      => esc_html__( 'Current', 'amrlms' ),
	)
);

/**
 * Filters the current label.
 *
 * @since 3.4.0
 *
 * @param string $amrlms_quiz_legend_current_label The current label.
 *
 * @return string The current label.
 */
$amrlms_quiz_legend_current_label = apply_filters( 'amrlms_quiz_legend_current_label', $amrlms_quiz_legend_current_label );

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

/**
 * Filters the review label.
 *
 * @since 3.4.0
 *
 * @param string $amrlms_quiz_legend_review_label The review label.
 *
 * @return string The review label.
 */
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

/**
 * Filters the answered label.
 *
 * @since 3.4.0
 *
 * @param string $amrlms_quiz_legend_answered_label The answered label.
 *
 * @return string The answered label.
 */
$amrlms_quiz_legend_answered_label = apply_filters( 'amrlms_quiz_legend_answered_label', $amrlms_quiz_legend_answered_label );

$amrlms_quiz_legend_correct_label = amrlms_LMS::get_template(
	'amrlms_quiz_messages',
	array(
		'quiz_post_id' => $quiz->getID(),
		'context'      => 'quiz_quiz_answered_correct_message',
		'message'      => esc_html__( 'Correct', 'amrlms' ),
	)
);

/**
 * Filters the correct label.
 *
 * @since 3.4.0
 *
 * @param string $amrlms_quiz_legend_correct_label The correct label.
 *
 * @return string The correct label.
 */
$amrlms_quiz_legend_correct_label = apply_filters( 'amrlms_quiz_legend_correct_label', $amrlms_quiz_legend_correct_label );

$amrlms_quiz_legend_incorrect_label = amrlms_LMS::get_template(
	'amrlms_quiz_messages',
	array(
		'quiz_post_id' => $quiz->getID(),
		'context'      => 'quiz_quiz_answered_incorrect_message',
		'message'      => esc_html__( 'Incorrect', 'amrlms' ),
	)
);

/**
 * Filters the incorrect label.
 *
 * @since 3.4.0
 *
 * @param string $amrlms_quiz_legend_incorrect_label The incorrect label.
 *
 * @return string The incorrect label.
 */
$amrlms_quiz_legend_incorrect_label = apply_filters( 'amrlms_quiz_legend_incorrect_label', $amrlms_quiz_legend_incorrect_label );

?>
<div class="wpProQuiz_reviewLegend">
	<ol>
		<li class="amrlms-quiz-review-legend-item-current">
			<span class="wpProQuiz_reviewColor wpProQuiz_reviewQuestion_Target"></span>
			<span class="wpProQuiz_reviewText"><?php echo wp_kses_post( $amrlms_quiz_legend_current_label ); ?></span>
		</li>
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
