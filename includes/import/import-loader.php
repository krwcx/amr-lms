<?php
/**
 * Import loader
 *
 * @since 1.0.0
 * @package AmrLms\Import
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/import/class-al-import-post.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/import/class-al-import-course.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/import/class-al-import-lesson.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/import/class-al-import-topic.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/import/class-al-import-quiz.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/import/class-al-import-quiz-question.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/import/class-al-import-quiz-statistics.php';
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/import/class-al-import-user-progress.php';
