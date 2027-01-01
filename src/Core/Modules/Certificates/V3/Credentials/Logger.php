<?php
/**
 * Certificates logger.
 *
 * Handles logging for issuing credentials.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Credentials;

use AmrLms_Logger;

/**
 * Certificates logger class.
 *
 * @since 5.3.0
 */
class Logger extends AmrLms_Logger {
	/**
	 * Returns the label.
	 *
	 * @since 5.3.0
	 *
	 * @return string
	 */
	public function get_label(): string {
		return esc_html__( 'Certificates', 'amrlms' );
	}

	/**
	 * Returns the name.
	 *
	 * @since 5.3.0
	 *
	 * @return string
	 */
	public function get_name(): string {
		return 'certificates';
	}

	/**
	 * Registers the logger.
	 *
	 * @since 5.3.0
	 *
	 * @param array<AmrLms_Logger> $loggers The loggers.
	 *
	 * @return array<AmrLms_Logger> The loggers.
	 */
	public function register_logger( array $loggers ): array {
		$loggers[] = $this;

		return $loggers;
	}
}
