<?php
/**
 * AmrLms import/export utilities
 *
 * @since 4.3.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// load import/export classes.
require_once AMRLMS_LMS_PLUGIN_DIR . 'includes/admin/classes-import-export/class-amrlms-admin-import-export.php';
AmrLms_Admin_Import_Export::init();
