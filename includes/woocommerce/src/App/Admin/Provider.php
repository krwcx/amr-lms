<?php
/**
 * Admin provider class file.
 *
 * @since 5.2.0
 *
 * @package AmrLms\WooCommerce
 */

namespace AmrLms\WooCommerce\Admin;

use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;
use StellarWP\AmrLms\lucatume\DI52\ContainerException;

/**
 * Admin service provider class.
 *
 * @since 5.2.0
 */
class Provider extends ServiceProvider {
	/**
	 * Register service providers.
	 *
	 * @since 5.2.0
	 *
	 * @throws ContainerException If the service provider is not registered.
	 *
	 * @return void
	 */
	public function register(): void {
		$this->container->register( Pages\Provider::class );

		$this->hooks();
	}

	/**
	 * Hooks wrapper.
	 *
	 * @since 5.2.0
	 *
	 * @throws ContainerException If the service provider is not registered.
	 *
	 * @return void
	 */
	public function hooks() {
		add_filter( 'amrlms_template_admin_template_paths', $this->container->callback( Admin::class, 'register_admin_template_paths' ), 10, 2 );
		add_action( 'admin_notices', $this->container->callback( Admin::class, 'show_guest_checkout_setting_enabled_notice' ) );
	}
}
