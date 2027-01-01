<?php
/**
 * Cron functions.
 *
 * @since 5.2.0
 *
 * @package AmrLms\Notifications
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

function amrlms_notifications_lock_cron_process( $key = '' ) {
	$lock_file = WP_CONTENT_DIR . '/uploads/amrlms/al-notifications/process_lock_' . $key . '.txt';
	$dirname   = dirname( $lock_file );

	if ( ! is_dir( $dirname ) ) {
		wp_mkdir_p( $dirname );
	}

	$lock_fp = fopen( $lock_file, 'c+' );

	return flock( $lock_fp, LOCK_EX | LOCK_NB );
}

function amrlms_notifications_cron() {
	// Now try to get exclusive lock on the file.
	if ( ! amrlms_notifications_lock_cron_process( 'minute' ) ) {
		// If you can't lock then abort because another process is already running
		exit();
	}

	ignore_user_abort( true );
	set_time_limit( 0 );

	// error_log( 'Cron fired by AmrLms Notifications at: ' . date( 'Y-m-d h:i:sa' ) );

	amrlms_notifications_send_delayed_emails();
	amrlms_notifications_send_enroll_course_via_group_queue();

	// update cron status
	amrlms_notifications_update_cron_status();

	// error_log( 'AmrLms Notifications cron finished at: ' . date( 'Y-m-d h:i:sa' ) );
}

// add_action( 'amrlms_notifications_cron', 'amrlms_notifications_cron' );

function amrlms_notifications_cron_hourly() {
	// error_log( 'Hourly cron fired by AmrLms Notifications at: ' . date( 'Y-m-d h:i:sa' ) );

	// Now try to get exclusive lock on the file.
	if ( ! amrlms_notifications_lock_cron_process( 'hourly' ) ) {
		// If you can't lock then abort because another process is already running
		exit();
	}

	ignore_user_abort( true );
	set_time_limit( 0 );

	amrlms_notifications_resend_missed_delayed_emails();
	amrlms_notifications_not_logged_in();
	amrlms_notifications_course_expires();
	amrlms_notifications_course_expires_after();
	amrlms_notifications_update_scheduled_lesson_available_notifications_cron();
	amrlms_notifications_delete_amrlms_user_data_cron();

	// update cron status
	amrlms_notifications_update_cron_status();

	// error_log( 'AmrLms Notifications hourly cron finished at: ' . date( 'Y-m-d h:i:sa' ) );
}

// add_action( 'amrlms_notifications_cron_hourly', 'amrlms_notifications_cron_hourly' );

/**
 * Adds the every minute interval to the WordPress cron schedules.
 *
 * @since 5.2.0
 *
 * @param array<string,array<string,mixed>> $schedules Registered cron schedules.
 *
 * @return array<string,array<string,mixed>> Cron schedules with the every minute interval added.
 */
function amrlms_notifications_cron_schedules( $schedules ) {
	$schedules['every_minute'] = [
		'interval' => 60,
		'display'  => __( 'Every Minute', 'amrlms' ),
	];

	return $schedules;
}

// add_filter( 'cron_schedules', 'amrlms_notifications_cron_schedules' );

function amrlms_notifications_update_cron_status() {
	if ( isset( $_GET['cron'] ) ) {
		$status               = get_option( 'amrlms_notifications_status', [] );
		$status['cron_setup'] = 'true';
		$status['last_run']   = time();
		update_option( 'amrlms_notifications_status', $status );
	}
}
