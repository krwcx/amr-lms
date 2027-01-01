<?php
/**
 * Displays a Course Prev/Next navigation.
 *
 * Available Variables:
 *
 * $course_id       : (int) ID of Course
 * $course_step_post : (int) ID of the lesson/topic post
 * $user_id         : (int) ID of User
 * $course_settings : (array) Settings specific to current course
 *
 * @since 2.5.8
 *
 * @package AmrLms\Templates\Legacy\Course
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amrlms_previous_nav = amrlms_previous_post_link();
$amrlms_next_nav     = '';

/*
 * See details for filter 'amrlms_show_next_link' https://developers.amrlms.com/hook/amrlms_show_next_link
 *
 * @since version 2.3
 */

$current_complete = false;

if ( ( isset( $course_settings['course_disable_lesson_progression'] ) ) && ( $course_settings['course_disable_lesson_progression'] === 'on' ) ) {
	$current_complete = true;
} else {

	if ( $course_step_post->post_type == 'amrlms-topic' ) {
		$current_complete = amrlms_is_topic_complete( $user_id, $course_step_post->ID, $course_id );
	} elseif ( $course_step_post->post_type == 'amrlms-lessons' ) {
		$current_complete = amrlms_is_lesson_complete( $user_id, $course_step_post->ID, $course_id );
	}

	if ( $current_complete !== true ) {
		$bypass_course_limits_admin_users = amrlms_can_user_bypass( $user_id, 'amrlms_course_progression', $course_step_post->ID );
		if ( true === $bypass_course_limits_admin_users ) {
			$current_complete = true;
		}
	}
}

/** This filter is documented in themes/al30/templates/modules/course-steps.php */
if ( apply_filters( 'amrlms_show_next_link', $current_complete, $user_id, $course_step_post->ID ) ) {
	 $amrlms_next_nav = amrlms_next_post_link();
}

if ( ( ! empty( $amrlms_previous_nav ) ) || ( ! empty( $amrlms_next_nav ) ) ) {
	?><p id="amrlms_next_prev_link"><?php echo $amrlms_previous_nav; ?> <?php echo $amrlms_next_nav; ?></p>
	<?php
}
