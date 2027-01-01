<?php
/**
 * AmrLms Admin Provider class.
 *
 * @since 4.23.1
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Admin;

use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;
use AmrLms\Core\Modules\Admin\Migrations\Provider as MigrationsProvider;
use AmrLms\Core\Modules\Reports\Settings\Reports_Section;
use AmrLms\Core\Modules\Admin\Header\Provider as HeaderProvider;

/**
 * Service provider class for Admin module.
 *
 * @since 4.23.1
 */
class Provider extends ServiceProvider {
	/**
	 * Register service providers.
	 *
	 * @since 4.23.1
	 *
	 * @return void
	 */
	public function register(): void {
		$this->container->register( MigrationsProvider::class );
		$this->container->register( HeaderProvider::class );
		$this->hooks();
	}

	/**
	 * Registers WordPress hooks.
	 *
	 * @since 4.23.1
	 *
	 * @return void
	 */
	protected function hooks(): void {
		add_action(
			'amrlms_settings_sections_init',
			[ Reports_Section::class, 'add_section_instance' ]
		);
	}
}
