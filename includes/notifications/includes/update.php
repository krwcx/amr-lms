<?php
/**
 * AMR LMS Notifications Update class.
 *
 * @package AmrLms\Notifications
 *
 * cspell:ignore leanrdash shcedule
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

/**
 * AMR LMS Notifications Update class
 */
class al_Notifications_Update {
	public function __construct() {
		add_action( 'init', [ $this, 'update_plugin_cron_shcedule' ] );
	}

	/**
	 * Update plugin cron schedule for each plugin update
	 */
	public function update_plugin_cron_shcedule() {
		$saved_version   = get_option( 'al_notifications_version' );
		$current_version = AMRLMS_VERSION;

		if ( $saved_version === false || version_compare( $saved_version, $current_version, '<' ) ) {
			wp_clear_scheduled_hook( 'amrlms_notifications_cron' );
			wp_clear_scheduled_hook( 'amrlms_notifications_cron_hourly' );

			if ( ! wp_next_scheduled( 'amrlms_notifications_cron' ) ) {
				wp_schedule_event( time(), 'twicedaily', 'amrlms_notifications_cron' );
			}
			// queue this for kick start the check
			if ( ! wp_next_scheduled( 'leanrdash_notifications_send_delayed_email' ) ) {
				wp_schedule_single_event( time(), 'leanrdash_notifications_send_delayed_email' );
			}
			update_option( 'amrlms_notifications_drips_check', true );
			update_option( 'al_notifications_version', $current_version );
			update_option( 'al_notifications_init', time() );
		}
	}
}

new al_Notifications_Update();
