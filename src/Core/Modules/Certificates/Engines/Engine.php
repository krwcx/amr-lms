<?php
/**
 * Certificate engine enum.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\Engines;

use StellarWP\AmrLms\MyCLabs\Enum\Enum;

/**
 * Certificate engine enum: which builder a certificate was built in.
 *
 * @since 5.3.0
 *
 * @extends Enum<string>
 *
 * @method static self V1()
 * @method static self V2()
 * @method static self V3()
 */
class Engine extends Enum {
	/**
	 * Engine 'v1': the legacy certificates built from shortcode HTML.
	 *
	 * @since 5.3.0
	 */
	private const V1 = 'v1';

	/**
	 * Engine 'v2': the Certificate Builder that was merged into AmrLms, built from blocks.
	 *
	 * @since 5.3.0
	 */
	private const V2 = 'v2';

	/**
	 * Engine 'v3': the drag and drop certificate builder.
	 *
	 * @since 5.3.0
	 */
	private const V3 = 'v3';

	/**
	 * Returns the human-readable label for the engine.
	 *
	 * @since 5.3.0
	 *
	 * @return string
	 */
	public function label(): string {
		switch ( $this->getValue() ) {
			case self::V1:
				return esc_html__( 'Shortcode', 'amrlms' );
			case self::V2:
				return esc_html__( 'Block-based', 'amrlms' );
			case self::V3:
				return esc_html__( 'Drag and drop', 'amrlms' );
			default:
				return '';
		}
	}
}
