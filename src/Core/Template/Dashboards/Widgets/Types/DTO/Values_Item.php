<?php
/**
 * Values Dashboard Widget Item.
 *
 * @since   4.9.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Template\Dashboards\Widgets\Types\DTO;

use AmrLms_DTO;

/**
 * Values Dashboard Widget Item.
 *
 * @since 4.9.0
 */
class Values_Item extends AmrLms_DTO {
	/**
	 * Label. Default empty string.
	 *
	 * @since 4.9.0
	 *
	 * @var string
	 */
	public $label = '';

	/**
	 * Value. Default 0.
	 *
	 * @since 4.9.0
	 *
	 * @var string|int|float
	 */
	public $value = 0;

	/**
	 * Sub label. Default empty string.
	 *
	 * @since 4.9.0
	 *
	 * @var string
	 */
	public $sub_label = '';
}
