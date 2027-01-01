<?php
/**
 * Displays Quiz Only Registered Users Box
 *
 * Available Variables:
 *
 * @var object $quiz_view WpProQuiz_View_FrontQuiz instance.
 * @var object $quiz      WpProQuiz_Model_Quiz instance.
 * @var array  $shortcode_atts Array of shortcode attributes to create the Quiz.
 *
 * @since 3.2.0
 *
 * @package AmrLms\Templates\Legacy\Quiz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div style="display: none;" class="wpProQuiz_startOnlyRegisteredUser">
	<?php
	echo wp_kses_post(
		amrlms_LMS::get_template(
			'amrlms_quiz_messages',
			array(
				'quiz_post_id' => $quiz->getID(),
				'context'      => 'quiz_only_registered_user_message',
				'message'      => '<p>' . sprintf(
					// translators: placeholder: quiz.
					esc_html_x( 'You must sign in or sign up to start the %s.', 'placeholder: quiz', 'amrlms' ),
					amrlms_get_custom_label_lower( 'quiz' )
				) . '</p>',
			)
		)
	);
	?>
</div>
