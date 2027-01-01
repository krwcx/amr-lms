<?php

namespace StellarWP\AmrLms\StellarWP\Schema;

use StellarWP\AmrLms\StellarWP\Schema\Builder;
use StellarWP\AmrLms\StellarWP\Schema\Config;
use StellarWP\AmrLms\StellarWP\Schema\Tables;
use StellarWP\AmrLms\StellarWP\Schema\Tables\Contracts\Table_Interface;
use StellarWP\AmrLms\StellarWP\Schema\Tables\Collection;

/**
 * A helper class for registering StellarWP Schema resources.
 */
class Register {
	/**
	 * Removes a table from the register.
	 *
	 * @since 1.0.0
	 *
	 * @param string|Table_Interface $table Table Schema class.
	 *
	 * @throws \StellarWP\AmrLms\StellarWP\DB\Database\Exceptions\DatabaseQueryException If the query fails.
	 *
	 * @return Table_Interface
	 */
	public static function remove_table( $table ): Table_Interface {
		Schema::init();

		if ( is_string( $table ) ) {
			$table = new $table();
		}

		// If we've already executed plugins_loaded, automatically remove the field.
		if ( did_action( 'plugins_loaded' ) ) {
			$table->drop();
		}

		Schema::tables()->remove( $table::base_table_name() );

		return $table;
	}

	/**
	 * Register a table schema.
	 *
	 * @since 1.0.0
	 *
	 * @param string|Tables\Contracts\Table $table Table class.
	 *
	 * @throws \StellarWP\AmrLms\StellarWP\DB\Database\Exceptions\DatabaseQueryException If the query fails.
	 *
	 * @return Table_Interface
	 */
	public static function table( $table ): Table_Interface {
		Schema::init();

		if ( is_string( $table ) ) {
			$table = new $table();
		}

		$container = Config::get_container();

		Schema::tables()->add( $table );

		// If we've already executed plugins_loaded, automatically add the table.
		if ( did_action( 'plugins_loaded' ) ) {
			$container->get( Builder::class )->up();
		}

		return $table;
	}

	/**
	 * Register multiple table schemas.
	 *
	 * @since 1.0.0
	 *
	 * @param array<mixed> $tables Tables to register.
	 *
	 * @throws \StellarWP\AmrLms\StellarWP\DB\Database\Exceptions\DatabaseQueryException If the query fails.
	 *
	 * @return Collection
	 */
	public static function tables( array $tables ): Collection {
		foreach ( $tables as $table ) {
			static::table( $table );
		}

		return Schema::tables();
	}
}
