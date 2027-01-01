<?php
/**
 * Provider for the certificate assets record.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Assets;

use AMRLMS_DB;
use AMRLMS_Post_Types;
use AmrLms\Core\Utilities\Cast;
use StellarWP\AmrLms\lucatume\DI52\ContainerException;
use StellarWP\AmrLms\lucatume\DI52\ServiceProvider;
use StellarWP\AmrLms\StellarWP\Schema\Register;

/**
 * Provider for the certificate assets record.
 *
 * @since 5.3.0
 */
final class Provider extends ServiceProvider {
	/**
	 * Registers the assets table.
	 *
	 * @since 5.3.0
	 *
	 * @throws ContainerException If a binding cannot be resolved.
	 *
	 * @return void
	 */
	public function register(): void {
		$this->container->singleton( Table::class );
		$this->container->singleton( Table_Lifecycle::class );

		$this->hooks();

		// Queues the table. The library creates or updates it at `plugins_loaded`.
		Register::table( $this->container->get( Table::class ) );

		// `AMRLMS_DB` built its list when its file loaded, before the filter above was added.
		AMRLMS_DB::init( true );
	}

	/**
	 * Registers the hooks.
	 *
	 * @since 5.3.0
	 *
	 * @throws ContainerException If a binding cannot be resolved.
	 *
	 * @return void
	 */
	protected function hooks(): void {
		add_filter(
			'amrlms_custom_database_tables',
			$this->container->callback( Table_Lifecycle::class, 'add_to_amrlms_tables' )
		);

		// Without a callback here, the library rethrows a failed create or update and stops the request.
		add_action(
			'stellarwp_schema_table_update_error_amrlms_certificate_assets',
			$this->container->callback( Table_Lifecycle::class, 'log_update_error' )
		);

		add_action(
			'amrlms_delete_all_data_after',
			$this->container->callback( Table_Lifecycle::class, 'drop' )
		);

		$certificate = Cast::to_string( amrlms_get_post_type_slug( AMRLMS_Post_Types::CERTIFICATE ) );

		// Runs when a certificate is saved, trashed, restored or published on schedule.
		add_action(
			"save_post_{$certificate}",
			$this->container->callback( Template_Sync::class, 'sync' )
		);

		add_action(
			"deleted_post_{$certificate}",
			$this->container->callback( Template_Sync::class, 'delete' )
		);
	}
}
