<?php
/**
 * Deprecated AmrLms WooCommerce translations class.
 *
 * @since 5.2.0
 * @deprecated 5.2.0
 *
 * @package AmrLms\WooCommerce\Deprecated
 */

use AmrLms\WooCommerce\Admin\Translation;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

_deprecated_file(
	__FILE__,
	'2.0.0',
	esc_html(
		AMRLMS_WOOCOMMERCE_PLUGIN_PATH . 'src/App/Admin/Translation.php'
	)
);

/**
 * Deprecated class.
 *
 * @since 5.2.0
 * @deprecated 5.2.0
 */
class AmrLms_Settings_Section_Translations_AmrLms_Woocommerce extends Translation {}
