<?php
/**
 * Core utility functions
 *
 * @since 4.4.0
 *
 * @package AmrLms
 */

use AmrLms\Core\App;
use AmrLms\Core\Settings\Initialization;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if AmrLms cloud is enabled.
 *
 * @since 4.4.0
 *
 * @return bool
 */
function amrlms_cloud_is_enabled(): bool {
	return defined( 'StellarWP\AmrLmsCloud\PLUGIN_VERSION' );
}

/**
 * Check if the current site has been initialized.
 *
 * @since 4.16.0
 *
 * @return bool
 */
function amrlms_is_initialized(): bool {
	try {
		$initialization = App::get( Initialization::class );
	} catch ( \Exception $e ) {
		// If this is called too early, lets consider this initialized to prevent breaking changes.
		return true;
	}

	if ( ! $initialization instanceof Initialization ) {
		return true;
	}

	return $initialization->is_initialized();
}
