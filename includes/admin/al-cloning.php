<?php
/**
 * AmrLms cloning utilities
 *
 * Used to cloning AmrLms custom posts.
 *
 * @since 4.2.0
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// create a new action scheduler group.
$amrlms_cloning_scheduler = new AmrLms_Admin_Action_Scheduler( 'cloning' );

// load cloning classes.
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/admin/classes-cloning/class-amrlms-admin-cloning.php';
AmrLms_Admin_Cloning::init_classes( $amrlms_cloning_scheduler );
