<?php
/**
 * AmrLms Settings Fields Loader.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// All known AMR LMS setting field type (for now).
require_once __DIR__ . '/class-al-settings-fields-text.php';
require_once __DIR__ . '/class-al-settings-fields-email.php';
require_once __DIR__ . '/class-al-settings-fields-password.php';
require_once __DIR__ . '/class-al-settings-fields-html.php';
require_once __DIR__ . '/class-al-settings-fields-number.php';
require_once __DIR__ . '/class-al-settings-fields-hidden.php';
require_once __DIR__ . '/class-al-settings-fields-checkbox.php';
require_once __DIR__ . '/class-al-settings-fields-radio.php';
require_once __DIR__ . '/class-al-settings-fields-textarea.php';
require_once __DIR__ . '/class-al-settings-fields-select.php';
require_once __DIR__ . '/class-al-settings-fields-multiselect.php';
require_once __DIR__ . '/class-al-settings-fields-wpeditor.php';
require_once __DIR__ . '/class-al-settings-fields-colorpicker.php';
require_once __DIR__ . '/class-al-settings-fields-media-upload.php';
require_once __DIR__ . '/class-al-settings-fields-url.php';
require_once __DIR__ . '/class-al-settings-fields-checkbox-switch.php';

// Specialty fields.
require_once __DIR__ . '/class-al-settings-fields-custom.php';
require_once __DIR__ . '/class-al-settings-fields-date-entry.php';
require_once __DIR__ . '/class-al-settings-fields-timer-entry.php';

require_once __DIR__ . '/class-al-settings-fields-select-edit-delete.php';
require_once __DIR__ . '/class-al-settings-fields-quiz-custom-fields.php';
require_once __DIR__ . '/class-al-settings-fields-quiz-templates-load.php';
require_once __DIR__ . '/class-al-settings-fields-quiz-templates-save.php';
