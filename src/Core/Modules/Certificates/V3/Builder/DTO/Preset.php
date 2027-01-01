<?php
/**
 * Certificate builder insert preset.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Builder\DTO;

use AmrLms_DTO;

/**
 * Certificate builder insert preset: an insert panel row and the fields it sets over its type's defaults.
 *
 * @since 5.3.0
 */
final class Preset extends AmrLms_DTO {
	/**
	 * Property casts.
	 *
	 * @since 5.3.0
	 *
	 * @var array<string,string>
	 */
	protected $cast = [
		'label'  => 'string',
		'values' => 'array',
	];

	/**
	 * Translated insert panel label.
	 *
	 * @since 5.3.0
	 *
	 * @var string
	 */
	public string $label = '';

	/**
	 * Fields the preset sets over its type's defaults, starting with `type`.
	 *
	 * @since 5.3.0
	 *
	 * @var array<string,mixed>
	 */
	public array $values = [];
}
