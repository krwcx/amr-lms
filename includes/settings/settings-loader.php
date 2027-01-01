<?php
/**
 * AmrLms Settings Loader.
 *
 * @since 2.4.0
 * @package AmrLms\Settings
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AMRLMS_SETTINGS_SECTION_TYPE' ) ) {
	/**
	 * Define Amr LMS - Set the Setting Section display type.
	 *
	 * @since 2.4.0
	 *
	 * @var string Default is 'metabox'. No other values supported at this time.
	 */
	define( 'AMRLMS_SETTINGS_SECTION_TYPE', 'metabox' );
}

require_once __DIR__ . '/settings-functions.php';
require_once __DIR__ . '/settings-billing-functions.php';

require_once __DIR__ . '/class-al-settings-fields.php';
require_once __DIR__ . '/class-al-settings-pages.php';
require_once __DIR__ . '/class-al-settings-pages-deprecated.php';
require_once __DIR__ . '/class-al-settings-sections.php';
require_once __DIR__ . '/class-al-theme-settings-sections.php';
require_once __DIR__ . '/class-al-settings-metaboxes.php';

require_once __DIR__ . '/settings-fields/settings-fields-loader.php';
require_once __DIR__ . '/settings-pages/settings-pages-loader.php';
require_once __DIR__ . '/settings-sections/settings-sections-loader.php';
