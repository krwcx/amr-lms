<?php
/**
 * AmrLms Theme Loader.
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/class-al-themes-register.php';
require_once __DIR__ . '/helpers.php';

// Register your themes.
require_once __DIR__ . '/legacy/index.php';
require_once __DIR__ . '/al30/index.php';

