<?php
/**
 * Provider for REST API.
 *
 * @since 4.25.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST;

use StellarWP\AmrLms\lucatume\DI52\ContainerException;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;

/**
 * Provider class for REST API.
 *
 * @since 4.25.0
 */
class Provider extends ServiceProvider {
	/**
	 * Registers the service provider bindings.
	 *
	 * @since 4.25.0
	 *
	 * @throws ContainerException If the container is not set.
	 *
	 * @return void
	 */
	public function register() {
		$this->container->register( Documentation_Migration\Provider::class );
		$this->container->register( V1\Provider::class );
	}
}
