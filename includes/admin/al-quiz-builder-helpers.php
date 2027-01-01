<?php
/**
 * Quiz Builder Helpers.
 *
 * Used to provide proper data to Quiz Builder app.
 *
 * @since 3.0.0
 * @package AmrLms\Builder
 */

namespace AmrLms\Admin\QuizBuilderHelpers;

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Gets the quiz data for the quiz builder.
 *
 * @since 3.0.0
 *
 * @param array $data The data passed down to the front-end.
 *
 * @return array The data passed down to the front-end.
 */
function get_quiz_data( $data ) {
	global $pagenow, $typenow;

	$output_questions = array();
	$sections         = array();
	$quiz_id          = 0;

	if ( ( 'post.php' === $pagenow ) && ( amrlms_get_post_type_slug( 'quiz' ) === $typenow ) ) {
		$quiz_id = get_the_ID();
		if ( ! empty( $quiz_id ) ) {
			// Get quiz's questions.
			$questions_ids = amrlms_get_quiz_questions( $quiz_id );

			if ( ! empty( $questions_ids ) ) {
				foreach ( $questions_ids as $question_id => $question_pro_id ) {
					$question_id     = absint( $question_id );
					$question_pro_id = absint( $question_pro_id );

					$question_post = get_post( $question_id );
					if ( ( ! $question_post ) || ( ! is_a( $question_post, 'WP_Post' ) ) || ( amrlms_get_post_type_slug( 'question' ) !== $question_post->post_type ) ) {
						continue;
					}

					// Get answers from question.
					$question_mapper = new \WpProQuiz_Model_QuestionMapper();

					if ( ! empty( $question_pro_id ) ) {
						$question_model = $question_mapper->fetch( $question_pro_id );
					} else {
						$question_model = $question_mapper->fetch( null );
					}

					if ( ( empty( $question_model->getId() ) ) || ( $question_model->getId() !== $question_pro_id ) ) {
						continue;
					}

					$question_data       = $question_model->get_object_as_array();
					$controller_question = new \WpProQuiz_Controller_Question();

					if ( $question_model && is_a( $question_model, 'WpProQuiz_Model_Question' ) ) {
						$answers_data = $controller_question->setAnswerObject( $question_model );
					} else {
						$answers_data = $controller_question->setAnswerObject();
					}

					// Store answers in our format used at FE.
					$processed_answers = array();

					foreach ( $answers_data as $answer_type => $answers ) {
						foreach ( $answers as $answer ) {
							$processed_answers[ $answer_type ][] = array(
								'answer'             => $answer->getAnswer(),
								'html'               => $answer->isHtml(),
								'points'             => $answer->getPoints(),
								'correct'            => $answer->isCorrect(),
								'sortString'         => $answer->getSortString(),
								'sortStringHtml'     => $answer->isSortStringHtml(),
								'graded'             => $answer->isGraded(),
								'gradingProgression' => $answer->getGradingProgression(),
								'gradedType'         => $answer->getGradedType(),
								'type'               => 'answer',
							);
						}
					}

					// Output question's data and answers.
					$output_questions[] = [
						'ID'                      => $question_id,
						'expanded'                => false,
						'post_title'              => $question_data['_title'],
						'post_status'             => amrlms_get_step_post_status_slug( $question_post ),
						'post_content'            => $question_data['_question'],
						'edit_link'               => get_edit_post_link( $question_id, '' ),
						'type'                    => $question_post->post_type,
						'question_type'           => $question_data['_answerType'],
						'points'                  => $question_data['_points'],
						'answers'                 => $processed_answers,
						'correctMsg'              => $question_data['_correctMsg'],
						'incorrectMsg'            => $question_data['_incorrectMsg'],
						'correctSameText'         => $question_data['_correctSameText'],
						'tipEnabled'              => $question_data['_tipEnabled'],
						'tipMsg'                  => $question_data['_tipMsg'],
						'answerPointsActivated'   => Cast::to_bool( $question_data['_answerPointsActivated'] ),
					];
				}
			}
		}
	}

	// Output all the quiz's questions.
	// Merge quiz section headings into the questions outline (same behavior as the Course Builder).
	if ( ! empty( $quiz_id ) ) {
		$sections_raw = get_post_meta( $quiz_id, 'quiz_sections', true );
		$sections     = ! empty( $sections_raw ) ? json_decode( $sections_raw ) : array();

		if ( ( is_array( $sections ) ) && ( ! empty( $sections ) ) ) {
			foreach ( $sections as $section ) {
				if ( ! is_object( $section ) ) {
					continue;
				}

				if ( ( ! property_exists( $section, 'ID' ) ) || ( empty( $section->ID ) ) ) {
					continue;
				}

				if ( ! property_exists( $section, 'order' ) ) {
					continue;
				}

				if ( ( ! property_exists( $section, 'post_title' ) ) || ( empty( $section->post_title ) ) ) {
					continue;
				}

				if ( ( ! property_exists( $section, 'type' ) ) || ( empty( $section->type ) ) ) {
					continue;
				}

				array_splice( $output_questions, (int) $section->order, 0, array( $section ) );
			}
		}
	}

	$data['outline'] = array(
		'questions' => $output_questions,
		'sections'  => $sections,
	);

	$data['post_statuses'] = amrlms_get_step_post_statuses();

	// Add labels and data to Quiz Builder at FE.
	$data['labels']['questions_types']             = $GLOBALS['amrlms_question_types'];
	$data['questions_types_map']                   = array(
		'single'             => 'classic_answer',
		'multiple'           => 'classic_answer',
		'sort_answer'        => 'sort_answer',
		'matrix_sort_answer' => 'matrix_sort_answer',
		'cloze_answer'       => 'cloze_answer',
		'free_answer'        => 'free_answer',
		'assessment_answer'  => 'assessment_answer',
		'essay'              => 'essay',
	);
	$data['labels']['points']                      = array(
		'singular' => esc_html__( 'point', 'amrlms' ),
		'plural'   => esc_html__( 'points', 'amrlms' ),
	);
	$data['labels']['questions_types_description'] = array(
		'free_answer'       => wp_kses_post( _x( 'Correct answers (one per line) (answers will be converted to lower case). If mode "Different points for each answer" is activated, you can assign points to each answer using "|". Example: One|15. The default point value is 1.', 'Question type description for Free Answers', 'amrlms' ) ),
		'sort_answer'       => esc_html_x( 'Please sort the answers in the right order with the "move" button. The answers will be displayed randomly.', 'Question type description for Sort Answers', 'amrlms' ),
		'cloze_answer'      => array(
			wp_kses_post( __( 'Use <strong class="description-red">{ }</strong> to mark a gap and correct answer:<br /> <strong>I <span class="description-red">{</span>play<span class="description-red">}</span> soccer.</strong>', 'amrlms' ) ),
			wp_kses_post( __( 'Use <strong class="description-red">[ ]</strong> to mark multiple correct answers:<br /> <strong>I {<span class="description-red">[</span>love<span class="description-red">][</span>hate<span class="description-red">]</span>} soccer.</strong>', 'amrlms' ) ),
			wp_kses_post( __( ' If mode "Different points for each answer" is activated:<br /> <strong><span class="description-red">{</span>play|2<span class="description-red">}</span></strong> - 2 points earned.<br /> <strong><span class="description-red">{</span><span class="description-red">[</span>love|2<span class="description-red">]</span><span class="description-red">[</span>hate|5<span class="description-red">]</span><span class="description-red">}</span></strong> - 2 or 5 points earned.', 'amrlms' ) ),
		),
		'essay'             => array(
			esc_html__( 'How should the user submit their answer?', 'amrlms' ),
			sprintf(
				// translators: placeholders: question, course.
				esc_html_x( 'If you set the %1$s to be graded and the student doesn\'t have enough points to proceed, they will be blocked from continuing the %2$s until the %1$s has been graded.', 'placeholders: question, course', 'amrlms' ),
				\amrlms_get_custom_label_lower( 'question' ),
				\amrlms_get_custom_label_lower( 'course' )
			),
			esc_html__( 'The student can progress if they have enough points to move on.', 'amrlms' ),
			sprintf(
				// translators: placeholders: question, quiz.
				esc_html_x( 'How should the answer to this %1$s be marked and graded upon %2$s submission?', 'placeholders: question, quiz', 'amrlms' ),
				\amrlms_get_custom_label_lower( 'question' ),
				\amrlms_get_custom_label_lower( 'quiz' )
			),
		),
		'assessment_answer' => array(
			wp_kses_post( __( 'Use <strong class="description-red">{ }</strong> to mark an assessment:<br /> <strong>Less true <span class="description-red">{</span> [1] [2] [3] [4] [5] <span class="description-red">}</span> More true</strong>', 'amrlms' ) ),
			wp_kses_post( __( 'Use <strong class="description-red">[ ]</strong> to mark selectable items:<br /> <strong>Less true { <span class="description-red">[</span>A<span class="description-red">]</span> <span class="description-red">[</span>B<span class="description-red">]</span> <span class="description-red">[</span>C<span class="description-red">]</span> } More true</strong>', 'amrlms' ) ),
		),
	);

	return $data;
}
