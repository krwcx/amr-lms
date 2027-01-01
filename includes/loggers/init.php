<?php
/**
 * AmrLms logger.
 *
 * @since 4.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const AMRLMS_LOGGERS_PATH = AMRLMS_LMS_PLUGIN_DIR . 'includes/loggers/';
require_once AMRLMS_LOGGERS_PATH . 'class-amrlms-logger.php';

// Requires all loggers. Please don't forget to create an instance of the loggers below, if needed.
require_once AMRLMS_LOGGERS_PATH . 'class-amrlms-import-export-logger.php';

AmrLms_Logger::init_log_directory();

add_action(
	'init',
	function () {
		/**
		 * Filters the list of loggers.
		 *
		 * @since 4.5.0
		 *
		 * @param AmrLms_Logger[] $loggers List of logger instances.
		 *
		 * @return AmrLms_Logger[] List of logger instances.
		 */
		foreach ( apply_filters( 'amrlms_loggers', array() ) as $logger ) {
			if ( ! $logger instanceof AmrLms_Logger ) {
				continue;
			}

			$logger->init();
		}
	}
);
