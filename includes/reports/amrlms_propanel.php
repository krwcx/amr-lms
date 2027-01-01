<?php
/**
 * Plugin Name: Amr LMS - ProPanel
 * Plugin URI: 
 * Description: Easily manage and view your Amr LMS activity.
 * Version: 2.2.2
 * Author: krwcxLms
 * Author URI: 
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: al_propanel
 * Domain Path: /languages
 *
 * @package AmrLms
 * @version 2.2.0
 */

// If this file is called directly, abort.
defined( 'ABSPATH' ) || exit;

/**
 * Setup Constants
 */

define( 'al_PP_VERSION', '2.2.2' );

if ( ! defined( 'al_PP_PLUGIN_DIR' ) ) {
	define( 'al_PP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'al_PP_PLUGIN_URL' ) ) {
	define( 'al_PP_PLUGIN_URL', trailingslashit( plugins_url( '', __FILE__ ) ) );
}

$amrlms_shortcode_used = false;

/**
 * Load ProPanel
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-al-propanel.php';


/**
 * Support for Gutenberg Editor
 */
add_action(
	'plugins_loaded',
	function () {
		// @phpstan-ignore-next-line -- Should be checked later.
		if ( true ) {
			require_once __DIR__ . '/includes/gutenberg/index.php';
		}
	}
);


add_action(
	'plugins_loaded',
	function () {
		AmrLms_ProPanel::get_instance();
	}
);

function al_ProPanel() {
	AmrLms_ProPanel::get_instance();
}
