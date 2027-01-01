<?php
/**
 * Certificate token format enum.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Tokens;

use StellarWP\AmrLms\MyCLabs\Enum\Enum;

/**
 * The kind of raw value a token holds, which decides how it is turned into text.
 *
 * @since 5.3.0
 *
 * @extends Enum<string>
 *
 * @method static self TEXT()
 * @method static self DATE()
 * @method static self DURATION()
 * @method static self PERCENTAGE()
 * @method static self OUT_OF()
 * @method static self GRADE()
 */
class Format extends Enum {
	/**
	 * Text, shown as it is.
	 *
	 * @since 5.3.0
	 */
	private const TEXT = 'text';

	/**
	 * A Unix timestamp, shown in the site's date format.
	 *
	 * @since 5.3.0
	 */
	private const DATE = 'date';

	/**
	 * A number of seconds, shown as days, hours, minutes and seconds.
	 *
	 * @since 5.3.0
	 */
	private const DURATION = 'duration';

	/**
	 * A number, shown with a percent sign.
	 *
	 * @since 5.3.0
	 */
	private const PERCENTAGE = 'percentage';

	/**
	 * A count and a total, shown as `45 of 50`.
	 *
	 * @since 5.3.0
	 */
	private const OUT_OF = 'out_of';

	/**
	 * A boolean, shown as Pass or Fail.
	 *
	 * @since 5.3.0
	 */
	private const GRADE = 'grade';

	/**
	 * Returns the human-readable label for the format.
	 *
	 * @since 5.3.0
	 *
	 * @return string
	 */
	public function label(): string {
		switch ( $this->getValue() ) {
			case self::TEXT:
				return esc_html__( 'Text', 'amrlms' );
			case self::DATE:
				return esc_html__( 'Date', 'amrlms' );
			case self::DURATION:
				return esc_html__( 'Duration', 'amrlms' );
			case self::PERCENTAGE:
				return esc_html__( 'Percentage', 'amrlms' );
			case self::OUT_OF:
				return esc_html__( 'Out of', 'amrlms' );
			case self::GRADE:
				return esc_html__( 'Grade', 'amrlms' );
			default:
				return '';
		}
	}
}
