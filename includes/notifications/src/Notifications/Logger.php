<?php
/**
 * Main logger class file.
 *
 * @package AmrLms\Notifications
 */

namespace AmrLms\Notifications;

use AmrLms_Logger;

/**
 * Main logger class.
 *
 * @since 5.2.0
 */
class Logger extends AmrLms_Logger {
	/**
	 * Get the Logger admin label.
	 *
	 * @inheritDoc
	 */
	public function get_label(): string {
		return __( 'Notifications', 'amrlms' );
	}

	/**
	 * Get the Logger name.
	 *
	 * @inheritDoc
	 */
	public function get_name(): string {
		return 'notifications';
	}
}
