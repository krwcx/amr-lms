<?php
/**
 * Certificate template snapshots table lifecycle.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Snapshots;

use Exception;
use StellarWP\AmrLms\StellarWP\DB\Database\Exceptions\DatabaseQueryException;

/**
 * Ties the snapshots table to AmrLms: its table list, its error logging and its data reset.
 *
 * @since 5.3.0
 */
final class Table_Lifecycle {
	/**
	 * Snapshots table.
	 *
	 * @since 5.3.0
	 *
	 * @var Table
	 */
	private Table $table;

	/**
	 * Constructor.
	 *
	 * @since 5.3.0
	 *
	 * @param Table $table Snapshots table.
	 */
	public function __construct( Table $table ) {
		$this->table = $table;
	}

	/**
	 * Adds the table to the AmrLms database tables list.
	 *
	 * @since 5.3.0
	 *
	 * @param mixed $tables Tables by section.
	 *
	 * @return mixed
	 */
	public function add_to_amrlms_tables( $tables ) {
		if ( ! is_array( $tables ) ) {
			return $tables;
		}

		$tables['certificates'] = array_merge(
			is_array( $tables['certificates'] ?? null ) ? $tables['certificates'] : [],
			[ 'certificate_template_snapshots' => Table::base_table_name() ]
		);

		return $tables;
	}

	/**
	 * Logs a failed create or update. With a callback here, the library logs instead of throwing on every request.
	 *
	 * @since 5.3.0
	 *
	 * @param mixed $exception The exception the update threw.
	 *
	 * @return void
	 */
	public function log_update_error( $exception ): void {
		$message = $exception instanceof Exception ? $exception->getMessage() : '';

		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- AmrLms loggers start at `init`, after the table is created.
		error_log( 'Amr LMS: the certificate template snapshots table could not be created or updated. ' . $message );
	}

	/**
	 * Drops the table and clears both version options, so the next load creates it again.
	 *
	 * @since 5.3.0
	 *
	 * @return void
	 */
	public function drop(): void {
		delete_option( $this->table->get_schema_previous_version_option() );

		try {
			$this->table->drop();
		} catch ( DatabaseQueryException $e ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- The reset has already removed everything else.
			error_log( 'Amr LMS: the certificate template snapshots table could not be dropped. ' . $e->getMessage() );
		}
	}
}
