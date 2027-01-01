<?php
/**
 * Provider for initializing documentation for endpoints that are not part of the amrlms/v1 REST API.
 *
 * @since 4.25.2
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration;

use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;

/**
 * Provider for initializing documentation for endpoints that are not part of the amrlms/v1 REST API.
 *
 * @since 4.25.2
 */
class Provider extends ServiceProvider {
	/**
	 * Registers the service provider bindings.
	 *
	 * @since 4.25.2
	 *
	 * @return void
	 */
	public function register(): void {
		$this->container->register( OpenAPI\Provider::class );
	}
}
