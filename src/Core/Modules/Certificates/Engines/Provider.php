<?php
/**
 * Provider for the certificate engines.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\Engines;

use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;

/**
 * Provider for the certificate engines.
 *
 * @since 5.3.0
 */
final class Provider extends ServiceProvider {
	/**
	 * Registers the service provider bindings.
	 *
	 * @since 5.3.0
	 *
	 * @return void
	 */
	public function register(): void {
		$this->container->singleton( Resolver::class );

		// After AmrLms adds its section at the default priority.
		add_filter(
			'debug_information',
			$this->container->callback( Site_Health_Fields::class, 'add_fields' ),
			11
		);
	}
}
