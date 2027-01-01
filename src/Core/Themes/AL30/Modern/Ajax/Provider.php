<?php
/**
 * Provider for AL30 Modern Ajax functionality.
 *
 * @since 4.21.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30\Modern\Ajax;

use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;
use AmrLms\Core\Themes\AL30\Modern\Settings;
use StellarWP\AmrLms\lucatume\DI52\Container;

/**
 * Class Provider for initializing AL30 Modern Ajax functionality.
 *
 * @since 4.21.0
 */
class Provider extends ServiceProvider {
	/**
	 * Settings instance.
	 *
	 * @since 4.22.0
	 *
	 * @var Settings
	 */
	private Settings $settings;

	/**
	 * Provider constructor.
	 *
	 * @since 4.22.0
	 *
	 * @param Container $container The DI container instance.
	 * @param Settings  $settings  The settings instance.
	 */
	public function __construct( Container $container, Settings $settings ) {
		parent::__construct( $container );

		$this->settings = $settings;
	}

	/**
	 * Registers the service provider bindings.
	 *
	 * @since 4.21.0
	 *
	 * @return void
	 */
	public function register(): void {
		if ( ! $this->shoual_load() ) {
			return;
		}

		$this->container->register( Pagination\Provider::class );
	}

	/**
	 * Controls whether the AL30 Modern Ajax functionality should be ran.
	 *
	 * @since 4.22.0
	 *
	 * @return bool
	 */
	private function shoual_load(): bool {
		$settings = $this->settings->get();

		return $settings['course_enabled'];
	}
}
