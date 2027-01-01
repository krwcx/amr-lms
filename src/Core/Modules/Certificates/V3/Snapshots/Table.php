<?php
/**
 * Certificate template snapshots table.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Snapshots;

use StellarWP\AmrLms\StellarWP\Schema\Collections\Column_Collection;
use StellarWP\AmrLms\StellarWP\Schema\Columns\Column_Types;
use StellarWP\AmrLms\StellarWP\Schema\Columns\Datetime_Column;
use StellarWP\AmrLms\StellarWP\Schema\Columns\ID;
use StellarWP\AmrLms\StellarWP\Schema\Columns\String_Column;
use StellarWP\AmrLms\StellarWP\Schema\Columns\Text_Column;
use StellarWP\AmrLms\StellarWP\Schema\Tables\Contracts\Table as Schema_Table;
use StellarWP\AmrLms\StellarWP\Schema\Tables\Table_Schema;

/**
 * Schema of the table that holds one row per distinct snapshot.
 *
 * @since 5.3.0
 */
final class Table extends Schema_Table {
	/**
	 * Schema version.
	 *
	 * @since 5.3.0
	 *
	 * @var string
	 */
	public const SCHEMA_VERSION = '1.0.0'; // phpcs:ignore AmrLms.Classes.DisallowNonPrivateConst.PublicConst -- Overrides the schema library's constant.

	/**
	 * Base table name, without the table prefix.
	 *
	 * @since 5.3.0
	 *
	 * @var string
	 */
	protected static $base_table_name = 'amrlms_certificate_template_snapshots';

	/**
	 * Table group.
	 *
	 * @since 5.3.0
	 *
	 * @var string
	 */
	protected static $group = 'amrlms';

	/**
	 * Schema slug. The library's option keys are shared by every plugin bundling it, so it carries the plugin name.
	 *
	 * @since 5.3.0
	 *
	 * @var string
	 */
	protected static $schema_slug = 'amrlms_certificate_template_snapshots';

	/**
	 * Returns the schema history.
	 *
	 * @since 5.3.0
	 *
	 * @return array<string, callable(): Table_Schema>
	 */
	public static function get_schema_history(): array {
		$table_name = self::table_name();

		return [
			self::SCHEMA_VERSION => static function () use ( $table_name ): Table_Schema {
				// Unique, so the library caps it at 191 characters, as WordPress does for an indexed utf8mb4 column.
				$hash = new String_Column( 'hash' );
				$hash->set_is_unique( true );

				$snapshot = new Text_Column( 'snapshot' );
				$snapshot->set_type( Column_Types::LONGTEXT );

				$created_at = new Datetime_Column( 'created_at' );
				$created_at->set_type( Column_Types::DATETIME );

				return new Table_Schema(
					$table_name,
					new Column_Collection(
						[
							'id'         => new ID( 'id' ),
							'hash'       => $hash,
							'snapshot'   => $snapshot,
							'created_at' => $created_at,
						]
					)
				);
			},
		];
	}
}
