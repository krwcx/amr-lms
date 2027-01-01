<?php
/**
 * Modules provider class file.
 *
 * @since 5.2.0
 *
 * @package AmrLms\WooCommerce
 */

namespace AmrLms\WooCommerce\Modules;

use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;

/**
 * Modules provider class.
 *
 * @since 5.2.0
 */
class Provider extends ServiceProvider {
	/**
	 * Register the service provider.
	 *
	 * @since 5.2.0
	 *
	 * @return void
	 */
	public function register(): void {
		$this->container->register( Retroactive_Access_Tool\Provider::class );
		$this->container->register( Subscription_Access_Expiration\Provider::class );
	}
}
