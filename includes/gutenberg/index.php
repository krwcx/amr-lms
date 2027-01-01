<?php
/**
 * Gutenberg loader
 *
 * @since 2.5.8
 * @package AmrLms
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

// Enqueue JS and CSS.
require plugin_dir_path( __FILE__ ) . 'lib/enqueue-scripts.php';
require plugin_dir_path( __FILE__ ) . 'lib/class-amrlms-gutenberg-block.php';

// Dynamic Blocks.
require plugin_dir_path( __FILE__ ) . 'blocks/al-login/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-profile/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-course-list/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-lesson-list/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-topic-list/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-quiz-list/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-course-progress/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-visitor/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-student/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-course-complete/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-course-inprogress/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-course-notstarted/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-course-resume/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-course-info/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-user-course-points/index.php';

require plugin_dir_path( __FILE__ ) . 'blocks/al-group-list/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-user-groups/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-group/index.php';

require plugin_dir_path( __FILE__ ) . 'blocks/al-course-content/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-course-expire-status/index.php';

require plugin_dir_path( __FILE__ ) . 'blocks/al-certificate/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-quiz-complete/index.php';

require plugin_dir_path( __FILE__ ) . 'blocks/al-courseinfo/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-quizinfo/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-groupinfo/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-usermeta/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-infobar/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-materials/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-user-status/index.php';
require plugin_dir_path( __FILE__ ) . 'blocks/al-navigation/index.php';

require plugin_dir_path( __FILE__ ) . 'blocks/al-exam/index.php';

