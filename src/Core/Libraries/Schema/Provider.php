<?php
/**
 * AmrLms Schema Provider class.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Libraries\Schema;

use AmrLms\Core\App;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;
use StellarWP\AmrLms\StellarWP\DB\DB;
use StellarWP\AmrLms\StellarWP\Schema\Config;

/**
 * Service provider class for initializing the Schema library.
 *
 * @since 5.3.0
 */
class Provider extends ServiceProvider {
	/**
	 * Configures the library.
	 *
	 * Runs on registration, not on a hook: module providers register their tables while the container boots, and the
	 * library throws when a table registers before it is configured.
	 *
	 * @since 5.3.0
	 *
	 * @return void
	 */
	public function register(): void {
		Config::set_container( App::container() );
		Config::set_db( DB::class );
	}
}
