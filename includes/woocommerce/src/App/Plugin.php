<?php
/**
 * Plugin service provider class file.
 *
 * @since 5.2.0
 *
 * @package AmrLms\WooCommerce
 */

namespace AmrLms\WooCommerce;

use StellarWP\AmrLms\lucatume\DI52\ContainerException;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;

/**
 * Plugin service provider class.
 *
 * @since 5.2.0
 */
class Plugin extends ServiceProvider {
	/**
	 * Registers service provider.
	 *
	 * @since 5.2.0
	 *
	 * @throws ContainerException If the service provider is not registered.
	 *
	 * @return void
	 */
	public function register(): void {
		$this->container->register( Admin\Provider::class );
		$this->container->register( Controllers\Provider::class );
		$this->container->register( Modules\Provider::class );
	}
}
