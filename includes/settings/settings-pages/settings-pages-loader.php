<?php
/**
 * AmrLms Settings Pages Loader.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Pages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


require_once __DIR__ . '/class-al-settings-page-courses-options.php';
require_once __DIR__ . '/class-al-settings-page-courses-shortcodes.php';

require_once __DIR__ . '/class-al-settings-page-lessons-options.php';

require_once __DIR__ . '/class-al-settings-page-topics-options.php';

require_once __DIR__ . '/class-al-settings-page-quizzes-options.php';

require_once __DIR__ . '/class-al-settings-page-questions-options.php';

require_once __DIR__ . '/class-al-settings-page-groups-options.php';

require_once __DIR__ . '/class-al-settings-page-certificate-options.php';
require_once __DIR__ . '/class-al-settings-page-certificate-shortcodes.php';

require_once __DIR__ . '/class-al-settings-page-assignments-options.php';

require_once __DIR__ . '/class-al-settings-page-general.php';
require_once __DIR__ . '/class-al-settings-page-emails.php';
require_once __DIR__ . '/class-al-settings-page-payments.php';
require_once __DIR__ . '/class-al-settings-page-account.php';
if ( ( defined( 'AMRLMS_TRANSLATIONS' ) ) && ( AMRLMS_TRANSLATIONS === true ) ) {
	require_once __DIR__ . '/class-al-settings-page-translations.php';
}
require_once __DIR__ . '/class-al-settings-page-support.php';
require_once __DIR__ . '/class-al-settings-page-advanced.php';
require_once __DIR__ . '/class-al-settings-page-experiments.php';

