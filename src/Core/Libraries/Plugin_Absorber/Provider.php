<?php
/**
 * AmrLms Plugin Absorber Provider class.
 *
 * @since 5.2.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Libraries\Plugin_Absorber;

use AmrLms\Core\App;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;
use StellarWP\AmrLms\Nexcess\PluginAbsorber\Absorber;
use StellarWP\AmrLms\Nexcess\PluginAbsorber\Config;
use StellarWP\AmrLms\Nexcess\PluginAbsorber\Exceptions\Config_Exception;

/**
 * Service provider class for initializing the Plugin Absorber library.
 *
 * @since 5.2.0
 */
class Provider extends ServiceProvider {
	/**
	 * Registers actions.
	 *
	 * @since 5.2.0
	 *
	 * @return void
	 */
	public function register(): void {
		$this->register_actions();
	}

	/**
	 * Registers actions.
	 *
	 * @since 5.2.0
	 *
	 * @return void
	 */
	public function register_actions(): void {
		// The library resolves conflicts at `plugins_loaded` priority 5 and loads the bundled copies at 6.
		add_action( 'plugins_loaded', [ $this, 'configure' ], 1 ); // Run after AMR LMS is loaded.
	}

	/**
	 * Configures and boots the Plugin Absorber library.
	 *
	 * Bundled add-ons call `Absorber::register()` from their own modules during
	 * `amrlms_files_included` (`plugins_loaded` priority 0), ahead of this boot: `boot()` keeps
	 * the container its first call saw, and the registry is not read until priority 5.
	 *
	 * @since 5.2.0
	 *
	 * @throws Config_Exception If the hook prefix or the container is unusable.
	 *
	 * @return void
	 */
	public function configure(): void {
		Config::set_hook_prefix( 'amrlms' );
		Config::set_container( App::container() );

		Absorber::boot();
	}
}
