<?php
/**
 * Deprecated functions file.
 *
 * @package AmrLms\Notifications\Deprecated
 */

defined( 'ABSPATH' ) || exit;

/**
 * The main function for returning the plugin instance.
 *
 * @deprecated 5.2.0
 *
 * @since 5.2.0
 *
 * @return AmrLms_Notifications The one and only true instance.
 */
function amrlms_notifications() {
	_deprecated_function( __FUNCTION__, '5.2.0' );

	return AmrLms_Notifications::instance();
}
