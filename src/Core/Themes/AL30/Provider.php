<?php
/**
 * Provider for the AL30 Theme.
 *
 * @since 4.21.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30;

use AmrLms_Theme_Register;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;
use AmrLms\Core\Themes\AL30\Modern\Settings;

/**
 * Class Provider for initializing theme implementations and hooks.
 *
 * @since 4.21.0
 */
class Provider extends ServiceProvider {
	/**
	 * Registers the service provider bindings.
	 *
	 * @since 4.21.0
	 *
	 * @return void
	 */
	public function register(): void {
		// Needs to be registered regardless of the theme being active for the fields to show when switching themes.
		$this->container->register( Presenter_Mode\Provider::class );

		if ( ! $this->shoual_load() ) {
			return;
		}

		$this->container->register( Shortcodes\Provider::class );
		$this->container->register( Quiz\Provider::class );
		$this->container->register( Modern\Provider::class );
	}

	/**
	 * Controls whether AL30-specific Providers should be loaded.
	 *
	 * @since 4.21.0
	 *
	 * @return bool
	 */
	private function shoual_load(): bool {
		return AmrLms_Theme_Register::get_active_theme_key() === 'al30';
	}
}
