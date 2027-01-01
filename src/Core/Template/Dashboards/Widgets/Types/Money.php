<?php
/**
 * Money widget.
 *
 * @since 4.9.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Template\Dashboards\Widgets\Types;

/**
 * Money widget.
 *
 * @since 4.9.0
 *
 * @template TValue of string|int|float
 */
abstract class Money extends Value {
	/**
	 * Returns a value.
	 *
	 * @since 4.9.0
	 *
	 * @return string
	 */
	public function get_value(): string {
		return amrlms_get_price_formatted( $this->value );
	}
}
