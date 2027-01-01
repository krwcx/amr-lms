<?php
/**
 * Deactivation functions.
 *
 * @since 5.2.0
 *
 * @package AmrLms\Notifications
 *
 * cspell:ignore leanrdash
 */

// Exit if accessed directly
defined( 'ABSPATH' ) || exit;

function amrlms_notifications_deactivate() {
	wp_unschedule_hook( 'amrlms_notifications_cron' );
	wp_unschedule_hook( 'amrlms_notifications_cron_hourly' );
	wp_unschedule_hook( 'amrlms_notifications_drip_lesson' );
	wp_unschedule_hook( 'leanrdash_notifications_send_delayed_email' );
}
