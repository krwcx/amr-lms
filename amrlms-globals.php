<?php
/**
 * AmrLms global variables.
 *
 * @since 4.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Globals that hold CPT's and Pages to be set up
 */
global $amrlms_taxonomies, $amrlms_pages, $amrlms_question_types;

$amrlms_taxonomies = array(
	'al_course_category',
	'al_course_tag',
	'al_lesson_category',
	'al_lesson_tag',
	'al_topic_category',
	'al_topic_tag',
	'al_quiz_category',
	'al_quiz_tag',
	'al_question_category',
	'al_question_tag',
	'al_group_category',
	'al_group_tag',
);

$amrlms_pages = array(
	'group_admin_page',
	'amrlms-lms-reports',
);

// This is a global variable which is set in any of the shortcode handler functions.
// The purpose is to let the plugin know when and if the any of the shortcodes were used.
global $amrlms_shortcode_used;
$amrlms_shortcode_used = false;

global $amrlms_shortcode_atts;
$amrlms_shortcode_atts = array();

/**
 * Metaboxes registered for settings pages etc.
 */
global $amrlms_metaboxes;
$amrlms_metaboxes = array();

global $amrlms_assets_loaded;
$amrlms_assets_loaded            = array();
$amrlms_assets_loaded['styles']  = array();
$amrlms_assets_loaded['scripts'] = array();
