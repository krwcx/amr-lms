<?php
/**
 * AmrLms Libraries Provider class.
 *
 * @since 4.16.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Libraries;

use StellarWP\AmrLms\lucatume\DI52\ContainerException;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;

/**
 * Service provider class for initializing libraries.
 *
 * @since 4.16.0
 */
class Provider extends ServiceProvider {
	/**
	 * Register service providers.
	 *
	 * @since 4.16.0
	 *
	 * @throws ContainerException If there's an issue while trying to bind the implementation.
	 *
	 * @return void
	 */
	public function register(): void {
		$this->container->register( Assets\Provider::class );
		$this->container->register( Plugin_Absorber\Provider::class );
		$this->container->register( Schema\Provider::class );
	}
}
