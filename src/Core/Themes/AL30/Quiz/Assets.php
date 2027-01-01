<?php
/**
 * AmrLms AL30 Quiz Assets class.
 *
 * @since 4.21.3
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30\Quiz;

use AMRLMS_Post_Types;
use StellarWP\AmrLms\StellarWP\Assets\Asset;
use StellarWP\AmrLms\StellarWP\Assets\Assets as Base_Assets;

/**
 * AmrLms AL30 Quiz Assets class.
 *
 * @since 4.21.3
 */
class Assets {
	/**
	 * Asset Group name.
	 *
	 * @since 4.21.3
	 *
	 * @var string
	 */
	private const GROUP = 'amrlms-quiz';

	/**
	 * Registers scripts that can be enqueued.
	 *
	 * @since 4.21.3
	 *
	 * @return void
	 */
	public function register_scripts(): void {
		Asset::add( 'amrlms-sortable-script', 'js/modules/forms/sortable.js' )
			->add_to_group( self::GROUP )
			->add_dependency( 'amrlms-main' )
			->add_dependency( 'wp-i18n' )
			->set_path( 'src/assets/dist' )
			->set_condition(
				static function () {
					return is_singular(
						AMRLMS_Post_Types::get_post_type_slug( AMRLMS_Post_Types::QUIZ )
					);
				}
			)
			->register();
	}
}
