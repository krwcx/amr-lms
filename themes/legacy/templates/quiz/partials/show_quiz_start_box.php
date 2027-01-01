<?php
/**
 * Displays Quiz Start Box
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

$amrlms_quiz_post_id = $quiz->getPostId();

$amrlms_quiz_resume_id   = 0;
$amrlms_quiz_resume_data = array();

if ( ( ! empty( $amrlms_quiz_post_id ) ) && ( get_current_user_id() ) ) {
	$amrlms_quiz_resume_enabled = (bool) amrlms_get_setting( $amrlms_quiz_post_id, 'quiz_resume' );
	if ( true === $amrlms_quiz_resume_enabled ) {
		$amrlms_course_id            = amrlms_get_course_id();
		$amrlms_quiz_resume_activity = AMRLMS_User_Quiz_Resume::get_user_quiz_resume_activity( get_current_user_id(), $amrlms_quiz_post_id, $amrlms_course_id );
		if ( ( is_a( $amrlms_quiz_resume_activity, 'AMRLMS_Model_Activity' ) ) && ( property_exists( $amrlms_quiz_resume_activity, 'activity_id' ) ) && ( ! empty( $amrlms_quiz_resume_activity->activity_id ) ) ) {
			$amrlms_quiz_resume_id = $amrlms_quiz_resume_activity->activity_id;
			if ( ( property_exists( $amrlms_quiz_resume_activity, 'activity_meta' ) ) && ( ! empty( $amrlms_quiz_resume_activity->activity_meta ) ) ) {
				$amrlms_quiz_resume_data = $amrlms_quiz_resume_activity->activity_meta;
			}
		}
	}
}

if ( empty( $amrlms_quiz_resume_data ) ) {
	// translators: placeholder Quiz.
	$amrlms_quiz_message = sprintf( esc_html_x( 'Start %s', 'placeholder Quiz', 'amrlms' ), AmrLms_Custom_Label::get_label( 'quiz' ) );
} else {
	// translators: placeholder Quiz.
	$amrlms_quiz_message = sprintf( esc_html_x( 'Continue %s', 'placeholder Quiz', 'amrlms' ), AmrLms_Custom_Label::get_label( 'quiz' ) );
}
?>
<div class="wpProQuiz_text">
	<?php
	if ( $quiz->isFormActivated() && $quiz->getFormShowPosition() == WpProQuiz_Model_Quiz::QUIZ_FORM_POSITION_START ) {
		$quiz_view->showFormBox();
	}
	?>
	<div>
		<input class="wpProQuiz_button" type="button" 
		value="<?php // phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentBeforeOpen,Squiz.PHP.EmbeddedPhp.ContentAfterOpen
		echo wp_kses_post(
			amrlms_LMS::get_template(
				'amrlms_quiz_messages',
				array(
					'quiz_post_id' => $quiz->getID(),
					'context'      => 'quiz_start_button_label',
					'message'      => $amrlms_quiz_message,
				)
			)
		); // phpcs:ignore Generic.WhiteSpace.ScopeIndent.Incorrect
		?>" name="startQuiz" /><?php // phpcs:ignore Squiz.PHP.EmbeddedPhp.ContentAfterEnd ?>
	</div>
</div>
