<?php
/**
 * Credential entity type enum.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Certificates\V3\Credentials;

use AmrLms_Custom_Label;
use StellarWP\AmrLms\MyCLabs\Enum\Enum;

/**
 * What a credential was issued for.
 *
 * @since 5.3.0
 *
 * @extends Enum<string>
 *
 * @method static self COURSE()
 * @method static self QUIZ()
 * @method static self GROUP()
 */
class Entity_Type extends Enum {
	/**
	 * Entity type 'course'.
	 *
	 * @since 5.3.0
	 */
	private const COURSE = 'course';

	/**
	 * Entity type 'quiz'.
	 *
	 * @since 5.3.0
	 */
	private const QUIZ = 'quiz';

	/**
	 * Entity type 'group'.
	 *
	 * @since 5.3.0
	 */
	private const GROUP = 'group';

	/**
	 * Returns the site's label for the entity type.
	 *
	 * @since 5.3.0
	 *
	 * @return string
	 */
	public function label(): string {
		switch ( $this->getValue() ) {
			case self::COURSE:
				return AmrLms_Custom_Label::get_label( 'course' );
			case self::QUIZ:
				return AmrLms_Custom_Label::get_label( 'quiz' );
			case self::GROUP:
				return AmrLms_Custom_Label::get_label( 'group' );
			default:
				return '';
		}
	}
}
