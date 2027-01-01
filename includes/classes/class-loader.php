<?php
/**
 * AmrLms Classes Loader.
 *
 * @since 3.4.0
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once 'class-amrlms-exception.php';

require_once 'class-amrlms-model.php';
require_once 'class-amrlms-model-post.php';
require_once 'class-amrlms-model-course.php';
require_once 'class-amrlms-model-lesson.php';
require_once 'class-amrlms-model-topic.php';
require_once 'class-amrlms-model-quiz.php';
require_once 'class-amrlms-model-question.php';
require_once 'class-amrlms-model-group.php';

require_once 'class-amrlms-model-exam.php';
require_once 'class-amrlms-model-exam-question.php';

require_once 'class-amrlms-model-course-steps.php';
require_once 'class-amrlms-model-quiz-questions.php';

require_once 'class-amrlms-model-user.php';
require_once 'class-amrlms-model-user-course-progress.php';
require_once 'class-amrlms-model-user-quiz-progress.php';
require_once 'class-amrlms-model-user-quiz-resume.php';

require_once 'class-amrlms-model-activity.php';

require_once 'class-amrlms-model-activity.php';

require_once 'class-amrlms-factory.php';
require_once 'class-amrlms-factory-post.php';
require_once 'class-amrlms-factory-user.php';
