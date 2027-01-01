<?php
/**
 * Verification state enum.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Verification;

use StellarWP\AmrLms\MyCLabs\Enum\Enum;

/**
 * What the verification page shows for a request. Each value is the name of the state's view.
 *
 * @since 5.3.0
 *
 * @extends Enum<string>
 *
 * @method static self VERIFIED()
 * @method static self INVALID()
 * @method static self UNAVAILABLE()
 */
class State extends Enum {
	/**
	 * State 'verified': the credential matches its checksum.
	 *
	 * @since 5.3.0
	 */
	private const VERIFIED = 'verified';

	/**
	 * State 'invalid': there is no such credential, or it does not match its checksum.
	 *
	 * @since 5.3.0
	 */
	private const INVALID = 'invalid';

	/**
	 * State 'unavailable': the credential could not be checked.
	 *
	 * @since 5.3.0
	 */
	private const UNAVAILABLE = 'unavailable';

	/**
	 * Returns the human-readable label for the state.
	 *
	 * @since 5.3.0
	 *
	 * @return string
	 */
	public function label(): string {
		switch ( $this->getValue() ) {
			case self::VERIFIED:
				return esc_html__( 'Verified', 'amrlms' );
			case self::INVALID:
				return esc_html__( 'Not verified', 'amrlms' );
			case self::UNAVAILABLE:
				return esc_html__( 'Unavailable', 'amrlms' );
			default:
				return '';
		}
	}
}
