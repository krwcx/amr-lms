<?php
/**
 * AmrLms Presenter Mode Frontend Provider class.
 *
 * @since 4.23.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30\Presenter_Mode\Frontend;

use AmrLms\Core\Themes\AL30\Presenter_Mode\Settings;
use AmrLms_Theme_Register;
use StellarWP\AmrLms\lucatume\DI52\ContainerException;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;

/**
 * Service provider class for Presenter Mode Frontend.
 *
 * @since 4.23.0
 */
class Provider extends ServiceProvider {
	/**
	 * Register service providers.
	 *
	 * @since 4.23.0
	 *
	 * @throws ContainerException If there's an issue while trying to bind the implementation.
	 *
	 * @return void
	 */
	public function register(): void {
		if ( ! $this->shoual_load() ) {
			return;
		}

		$this->hooks();
	}

	/**
	 * Hooks wrapper.
	 *
	 * @since 4.23.0
	 *
	 * @throws ContainerException If there's an issue while trying to bind the implementation.
	 *
	 * @return void
	 */
	protected function hooks(): void {
		add_action(
			'init',
			$this->container->callback(
				Assets::class,
				'register_assets'
			)
		);

		add_action(
			'wp_enqueue_scripts',
			$this->container->callback(
				Assets::class,
				'enqueue_assets'
			)
		);

		add_action(
			'amrlms-focus-masthead-after',
			$this->container->callback(
				View::class,
				'inject_toggle_button'
			)
		);

		add_filter(
			'body_class',
			$this->container->callback(
				View::class,
				'update_body_class'
			)
		);
	}

	/**
	 * Controls whether Presenter Mode should be loaded.
	 *
	 * @since 4.23.0
	 *
	 * @return bool
	 */
	private function shoual_load(): bool {
		return AmrLms_Theme_Register::get_active_theme_key() === 'al30'
			&& (bool) Settings::get()['focus_mode_enabled']
			&& (bool) Settings::get()['presenter_mode_enabled'];
	}
}
