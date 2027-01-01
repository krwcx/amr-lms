<?php
/**
 * Provider for support modules.
 *
 * @since 4.14.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Support;

use AmrLms\Core\Modules\Support\Requirements\WordPress;
use StellarWP\AmrLms\lucatume\DI52\ContainerException;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;

/**
 * Provider class for support modules.
 *
 * @since 4.14.0
 */
class Provider extends ServiceProvider {
	/**
	 * Registers the service provider bindings.
	 *
	 * @since 4.14.0
	 *
	 * @throws ContainerException If the container is not set.
	 *
	 * @return void
	 */
	public function register(): void {
		$this->hooks();
	}

	/**
	 * Hooks wrapper.
	 *
	 * @since 4.14.0
	 *
	 * @throws ContainerException If the container is not set.
	 *
	 * @return void
	 */
	public function hooks(): void {
		// Support policy module hooks.

		add_action( 'admin_init', $this->container->callback( WordPress::class, 'register_notices' ) );
		add_filter( 'upgrader_pre_download', $this->container->callback( WordPress::class, 'check_required_wp_version' ), 10, 4 );
	}
}
