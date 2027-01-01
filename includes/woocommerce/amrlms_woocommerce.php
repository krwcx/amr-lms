<?php
/**
 * AmrLms WooCommerce integration module main included file.
 *
 * @since 5.2.0
 *
 * @package AmrLms\WooCommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Define Amr LMS - WooCommerce Integration add-on version.
 *
 * The value is the last version the add-on shipped as a standalone plugin. The bundled copy ships with
 * AmrLms, so the number no longer tracks the code it versions.
 *
 * Still defined so third-party code that checks it to detect the add-on keeps working.
 *
 * @since 5.2.0
 * @deprecated 5.2.0 Use {@see 'AMRLMS_SCRIPT_VERSION_TOKEN'} for asset versions and
 *             {@see 'AMRLMS_VERSION'} for the plugin version.
 *
 * @var string $value Default is `2.0.3`.
 */
define( 'AMRLMS_WOOCOMMERCE_VERSION', '2.0.3' );
define( 'AMRLMS_WOOCOMMERCE_FILE', __FILE__ );
define( 'AMRLMS_WOOCOMMERCE_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'AMRLMS_WOOCOMMERCE_DIR', plugin_dir_path( __FILE__ ) );
define( 'AMRLMS_WOOCOMMERCE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'AMRLMS_WOOCOMMERCE_VIEWS_PATH', plugin_dir_path( __FILE__ ) . 'src/views/' );
define( 'AMRLMS_WOOCOMMERCE_VIEWS_URL', plugin_dir_url( __FILE__ ) . 'src/views/' );
define( 'AMRLMS_WOOCOMMERCE_ADMIN_VIEWS_PATH', plugin_dir_path( __FILE__ ) . 'src/admin-views/' );
define( 'AMRLMS_WOOCOMMERCE_ADMIN_VIEWS_URL', plugin_dir_url( __FILE__ ) . 'src/admin-views/' );

use AmrLms\Core\Autoloader;
use AmrLms\WooCommerce\Plugin;

/**
 * The initialization of the plugin requires `plugins_loaded` hook because some required WooCommerce hooks
 * are not available in `amrlms_init` or `init` hook.
 */
add_action(
	'plugins_loaded',
	function () {
		amrlms_woocommerce_extra_autoloading();

		amrlms_register_provider( Plugin::class );

		require_once AMRLMS_WOOCOMMERCE_PLUGIN_PATH . 'includes/class-amrlms-woocommerce.php';
		new AmrLms_WooCommerce();
	},
	50
);


/**
 * Sets up the autoloader for extra classes, which are not in the src/WooCommerce directory.
 *
 * @since 5.2.0
 *
 * @return void
 */
function amrlms_woocommerce_extra_autoloading(): void {
	$autoloader = Autoloader::instance();

	foreach ( (array) glob( AMRLMS_WOOCOMMERCE_PLUGIN_PATH . 'src/deprecated/*.php' ) as $file ) {
		$autoloader->register_class( basename( (string) $file, '.php' ), (string) $file );
	}

	$autoloader->register_autoloader();
}
