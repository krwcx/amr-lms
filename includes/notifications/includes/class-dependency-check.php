<?php
/**
 * Deprecated dependency checker class file.
 *
 * @since 5.2.0
 * @deprecated 5.2.0
 *
 * @package AmrLms\Notifications
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

_deprecated_file(
	__FILE__,
	'5.2.0',
	esc_html(
		AMRLMS_NOTIFICATIONS_PLUGIN_DIR . 'src/Notifications/Utilities/Dependency_Checker.php'
	)
);

require_once AMRLMS_NOTIFICATIONS_PLUGIN_DIR . 'src/deprecated/AmrLms_Dependency_Check_al_Notifications.php';
