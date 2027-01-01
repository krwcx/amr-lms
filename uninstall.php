<?php
/**
 * Functions for uninstall AmrLms
 *
 * @since 2.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	die;
}

require_once plugin_dir_path( __FILE__ ) . 'vendor/autoload.php';
require_once plugin_dir_path( __FILE__ ) . 'vendor-prefixed/autoload.php';

/**
 * Remove our Multisite support file(s) to the /wp-content/mu-plugins directory.
 */
$amrlms_wpmu_plugin_dir = ( defined( 'WPMU_PLUGIN_DIR' ) && defined( 'WPMU_PLUGIN_URL' ) ) ? WPMU_PLUGIN_DIR : trailingslashit( WP_CONTENT_DIR ) . 'mu-plugins';
if ( is_writable( $amrlms_wpmu_plugin_dir ) ) {
	$amrlms_wpmu_plugin_dir_file = trailingslashit( $amrlms_wpmu_plugin_dir ) . 'amrlms-multisite.php';
	if ( file_exists( $amrlms_wpmu_plugin_dir_file ) ) {
		unlink( $amrlms_wpmu_plugin_dir_file );
	}
}

/**
 * Fires on plugin uninstall.
 */
do_action( 'amrlms_uninstall' );

/**
 * Removes capabilities related to Reports.
 *
 * @since 4.17.0
 */
AmrLms\Core\Modules\Reports\Capabilities::remove();
