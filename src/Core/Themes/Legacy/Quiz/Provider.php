<?php
/**
 * Provider for Legacy Quizzes.
 *
 * @since 4.21.4
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\Legacy\Quiz;

use AmrLms\Core\Themes\AL30\Quiz\Assets;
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
	public function register(): void {
		$this->hooks();
	}

	/**
	 * Register hooks for the provider.
	 *
	 * @since 4.21.4
	 *
	 * @return void
	 */
	private function hooks(): void {
		/**
		 * We are intentionally loading the AL30 Quiz Assets rather than Legacy-specific ones.
		 *
		 * This is because the Quiz Templates used by AL30 are technically Legacy ones.
		 */
		add_action(
			'init',
			$this->container->callback(
				Assets::class,
				'register_scripts'
			)
		);
	}
}
