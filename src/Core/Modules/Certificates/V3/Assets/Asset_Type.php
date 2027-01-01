<?php
/**
 * Certificate asset type enum.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Assets;

use StellarWP\AmrLms\MyCLabs\Enum\Enum;

/**
 * Certificate asset type enum: the kind of asset a template or a snapshot uses.
 *
 * @since 5.3.0
 *
 * @extends Enum<string>
 *
 * @method static self ATTACHMENT()
 * @method static self FONT()
 */
class Asset_Type extends Enum {
	/**
	 * Type 'Attachment'.
	 *
	 * @since 5.3.0
	 */
	private const ATTACHMENT = 'attachment';

	/**
	 * Type 'Font'.
	 *
	 * @since 5.3.0
	 */
	private const FONT = 'font';

	/**
	 * Returns the human-readable label for the type.
	 *
	 * @since 5.3.0
	 *
	 * @return string
	 */
	public function label(): string {
		switch ( $this->getValue() ) {
			case self::ATTACHMENT:
				return esc_html__( 'Attachment', 'amrlms' );
			case self::FONT:
				return esc_html__( 'Font', 'amrlms' );
			default:
				return '';
		}
	}
}
