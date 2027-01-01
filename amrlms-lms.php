<?php
/**
 * Plugin Name: Amr - LMS
 * Description: Amr LMS Plugin - The learning sytem.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Requires at least: 6.9
 * Tested up to: 7.1.5
 * Author: krwcx
 * Text Domain: amrlms
 * Domain Path: /languages/
 *
 * @since 2.1.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once plugin_dir_path( __FILE__ ) . 'vendor/autoload.php';
require_once plugin_dir_path( __FILE__ ) . 'vendor-prefixed/autoload.php';

use AmrLms\Core\App;
use AmrLms\Core\Autoloader;
use AmrLms\Core\Container;
use StellarWP\AmrLms\lucatume\DI52\ContainerException;
use StellarWP\AmrLms\StellarWP\AdminNotices\AdminNotices;
use StellarWP\AmrLms\StellarWP\DB\DB;
use StellarWP\AmrLms\StellarWP\Validation\Config as ValidationConfig;

// CONSTANTS.

/**
* Define Amr LMS - Set the current version constant.
*
* @since 2.1.0
*
* @internal Will be set by Amr LMS. Semantic versioning is used.
*/
define( 'AMRLMS_VERSION', '1.0.0' );

if ( ! defined( 'AMRLMS_LMS_PLUGIN_DIR' ) ) {
	/**
	 * Define Amr LMS - Set the plugin install path.
	 *
	 * Will be set based on the WordPress define `WP_PLUGIN_DIR`.
	 *
	 * @since 2.1.4
	 * @uses WP_PLUGIN_DIR
	 *
	 * Directory path to plugin install directory.
	 */
	define( 'AMRLMS_LMS_PLUGIN_DIR', trailingslashit( str_replace( '\\', '/', WP_PLUGIN_DIR ) . '/' . basename( dirname( __FILE__ ) ) ) );
}

if ( ! defined( 'AMRLMS_LMS_PLUGIN_URL' ) ) {
	$amrlms_plugin_url = trailingslashit( WP_PLUGIN_URL . '/' . basename( dirname( __FILE__ ) ) );
	$amrlms_plugin_url = str_replace( array( 'https://', 'http://' ), array( '//', '//' ), $amrlms_plugin_url );

	/**
	 * Define Amr LMS - Set the plugin relative URL.
	 *
	 * Will be set based on the WordPress define `WP_PLUGIN_URL`.
	 *
	 * @since 2.1.4
	 * @uses WP_PLUGIN_URL
	 *
	 * URL to plugin install directory.
	 */
	define( 'AMRLMS_LMS_PLUGIN_URL', $amrlms_plugin_url );
}

if ( ! defined( 'AMRLMS_LMS_PLUGIN_KEY' ) ) {
	$amrlms_plugin_dir = AMRLMS_LMS_PLUGIN_DIR;
	$amrlms_plugin_dir = basename( $amrlms_plugin_dir ) . '/' . basename( __FILE__ );

	/**
	 * Define Amr LMS - Set the plugin key.
	 *
	 * This define is the plugin directory and filename.
	 * directory.
	 *
	 * @since 2.3.1
	 *
	 * Default value is `amr-lms/amrlms-lms.php`.
	 */
	define( 'AMRLMS_LMS_PLUGIN_KEY', $amrlms_plugin_dir );
}

// Defining other scalar constants.
require_once __DIR__ . '/amrlms-scalar-constants.php';

/**
 * Configures packages.
 *
 * @since 4.5.0
 */
add_action(
	'plugins_loaded',
	function () {
		$hook_prefix = 'amrlms';

		App::set_container( new Container() );

		// DB.

		DB::init();

		// Validation.

		ValidationConfig::setServiceContainer( App::container() );
		ValidationConfig::setHookPrefix( $hook_prefix );

		ValidationConfig::initialize();

		// Admin Notices.

		AdminNotices::initialize( 'amrlms', plugin_dir_url( __FILE__ ) . 'vendor-prefixed/stellarwp/admin-notices' );
	},
	0
);

/**
 * Action Scheduler
 */
add_action(
	'plugins_loaded',
	static function () {
		require_once __DIR__ . '/includes/lib/action-scheduler/action-scheduler.php';
	},
	-10
);

add_action(
	'plugins_loaded',
	static function() {
		amrlms_extra_autoloading();
		require_once __DIR__ . '/amrlms-includes.php';
		require_once __DIR__ . '/amrlms-constants.php';
		require_once __DIR__ . '/amrlms-globals.php';
		require_once __DIR__ . '/amrlms-features-constants.php';

		/**
		 * Fires after AmrLms plugin files are included.
		 *
		 * @since 4.6.0
		 */
		do_action( 'amrlms_files_included' );
	},
	0
);

// Activation and deactivation hooks.

register_activation_hook(
	__FILE__,
	function () {
		// Save a flag in the DB to allow later activation tasks (legacy stuff).
		update_option( 'amrlms_activation', true );
	}
);

register_deactivation_hook( __FILE__, 'amrlms_deactivated' );

/**
 * Deactivate Amr LMS.
 *
 * @since 4.5.0
 *
 * @return void
 */
function amrlms_deactivated() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	/**
	 * Fires on AmrLms plugin deactivation.
	 *
	 * @since 2.1.0
	 */
	do_action( 'amrlms_deactivated' );
}

/**
 * Registers a AmrLms service provider implementation.
 *
 * @since 4.6.0
 *
 * @param class-string $service_provider_class The fully-qualified Service Provider class name.
 * @param string       ...$alias               A list of aliases the provider should be registered with.
 *
 * @throws ContainerException If the Service Provider is not correctly configured or there's an issue reflecting on it.
 *
 * @return void
 */
function amrlms_register_provider( string $service_provider_class, string ...$alias ): void {
	App::register( $service_provider_class, ...$alias );
}

/**
 * Setup the autoloader for extra classes, which are not in the src/Core directory.
 *
 * @since 4.6.0
 * @since 4.20.1 Support autoload from subdirectories in the src/deprecated directory.
 *
 * @return void
 */
function amrlms_extra_autoloading(): void {
	$autoloader = Autoloader::instance();

	// Iterate through all files under ./src/deprecated.
	$iterator = new RecursiveDirectoryIterator( AMRLMS_LMS_PLUGIN_DIR . 'src/deprecated/' );
	$files    = new RecursiveIteratorIterator( $iterator, RecursiveIteratorIterator::SELF_FIRST );

	foreach ( $files as $file ) {
		if (
			! $file instanceof SplFileInfo
			|| ! $file->isFile()
			|| $file->getExtension() !== 'php'
		) {
			continue;
		}

		if ( strstr( $file->getRealPath(), 'functions' ) ) {
			// If this was named functions.php in any directory, load it.
			include_once $file->getRealPath();
		} else {
			// Construct the proper Class Name based on the file path.
			$class_name = str_replace(
				'/',
				'\\',
				(string) preg_replace(
					'/.*?src\/deprecated\/(.*?)\.php/',
					'$1',
					$file->getRealPath()
				)
			);

			if ( strpos( $class_name, '\\' ) !== false ) {
				$class_name = 'AmrLms\\' . $class_name;
			}

			$autoloader->register_class( $class_name, $file->getRealPath() );
		}
	}

	$autoloader->register_autoloader();
}
