<?php
/**
 * Deprecated plugin dependency checker class file.
 *
 * @deprecated 5.2.0
 *
 * @package AmrLms\WooCommerce\Deprecated
 */

namespace AmrLms\WooCommerce\Utilities;

_deprecated_file(
	__FILE__,
	'2.0.0',
	esc_html(
		AMRLMS_WOOCOMMERCE_PLUGIN_PATH . 'src/App/Dependency_Checker.php'
	)
);

/**
 * Plugin dependency checker class.
 *
 * @since 5.2.0
 * @deprecated 5.2.0 Moved to AmrLms\WooCommerce namespace.
 *
 * @phpstan-type Plugin array{
 *   class?: string,
 *   label?: string,
 *   min_version?: string,
 *   version_constant?: string
 * }
 *
 * @phpstan-type Plugins array<string, Plugin>
 */
class Dependency_Checker extends \AmrLms\WooCommerce\Dependency_Checker {}
