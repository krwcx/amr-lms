<?php
/**
 * Provider for the Legacy Theme.
 *
 * @since 4.21.4
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\Legacy;

use AmrLms_Theme_Register;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;

/**
 * Class Provider for initializing theme implementations and hooks.
 *
 * @since 4.21.4
 */
class Provider extends ServiceProvider {
	/**
	 * Registers the service provider bindings.
	 *
	 * @since 4.21.4
	 *
	 * @return void
	 */
	public function register(): void {if ( ! $this->shoual_load() ) {
			return;
		}

		$this->container->register( Quiz\Provider::class );
	}

	/**
	 * Controls whether Legacy-specific Providers should be loaded.
	 *
	 * @since 4.21.4
	 *
	 * @return bool
	 */
	private function shoual_load(): bool {
		return AmrLms_Theme_Register::get_active_theme_key() === 'legacy';
	}
}
