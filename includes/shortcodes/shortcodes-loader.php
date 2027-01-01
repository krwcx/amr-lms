<?php
/**
 * AmrLms Shortcodes Loader.
 *
 * @package AmrLms\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Shortcode functions.
require_once __DIR__ . '/shortcodes-functions.php';

require_once __DIR__ . '/al_course_content.php';
require_once __DIR__ . '/al_usermeta.php';
require_once __DIR__ . '/al_course_certificate.php';
require_once __DIR__ . '/al_course_info.php';
require_once __DIR__ . '/al_group_user_list.php';
require_once __DIR__ . '/al_user_groups.php';
require_once __DIR__ . '/al_user_course_points.php';
require_once __DIR__ . '/al_profile.php';

require_once __DIR__ . '/al_course_list.php';
require_once __DIR__ . '/al_lesson_list.php';
require_once __DIR__ . '/al_topic_list.php';
require_once __DIR__ . '/al_quiz_list.php';

require_once __DIR__ . '/al_visitor.php';
require_once __DIR__ . '/al_student.php';
require_once __DIR__ . '/al_group.php';

require_once __DIR__ . '/al_course_complete.php';
require_once __DIR__ . '/al_course_inprogress.php';
require_once __DIR__ . '/al_course_notstarted.php';
require_once __DIR__ . '/al_course_expire_status.php';

require_once __DIR__ . '/al_course_progress.php';
require_once __DIR__ . '/al_quiz.php';

require_once __DIR__ . '/al_courseinfo.php';
require_once __DIR__ . '/al_quizinfo.php';

require_once __DIR__ . '/al_certificate.php';
require_once __DIR__ . '/al_quiz_complete.php';
require_once __DIR__ . '/al_course_resume.php';
require_once __DIR__ . '/al_group_list.php';
require_once __DIR__ . '/al_groupinfo.php';
require_once __DIR__ . '/al_infobar.php';
require_once __DIR__ . '/al_materials.php';
require_once __DIR__ . '/al_user_status.php';
require_once __DIR__ . '/al_navigation.php';
