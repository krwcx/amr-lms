<?php
/**
 * User related functions.
 *
 * @since 5.2.0
 *
 * @package AmrLms\Notifications
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Delete AmrLms related user data from scheduled cron
 *
 * @param int $user_id ID of a user
 */
function amrlms_notifications_delete_amrlms_user_data_cron() {
	$schedules = get_option( 'amrlms_notifications_delete_user_data', [] );

	foreach ( $schedules as $user_id => $args ) {
		delete_user_meta( $user_id, '_al_notifications_last_login' );

		$courses = $args['courses'];
		$groups  = $args['groups'];

		foreach ( $courses as $course_id ) {
			delete_user_meta( $user_id, 'al_sent_notification_enroll_course_' . $course_id );

			$lessons = amrlms_get_lesson_list( $course_id );

			foreach ( $groups as $group_id ) {
				delete_user_meta( $user_id, 'al_sent_notification_enroll_group_course_' . $course_id . '_' . $group_id );
			}

			foreach ( $lessons as $lesson ) {
				delete_user_meta( $user_id, 'al_sent_notification_lesson_available_' . $lesson->ID );
			}
		}

		unset( $schedules[ $user_id ] );
	}

	update_option( 'amrlms_notifications_delete_user_data', $schedules );
}

/**
 * Schedule cron delete user data in DB
 *
 * @param int $user_id User ID
 */
function amrlms_notifications_schedule_delete_user_data( $user_id ) {
	$courses = al_get_mycourses( $user_id );
	$groups  = amrlms_get_groups( $id_only = true, $user_id ) ?: [];

	$schedules = get_option( 'amrlms_notifications_delete_user_data', [] );

	$schedules[ $user_id ] = [
		'courses' => $courses,
		'groups'  => $groups,
	];

	update_option( 'amrlms_notifications_delete_user_data', $schedules );
}

add_action( 'amrlms_delete_user_data', 'amrlms_notifications_schedule_delete_user_data' );
