<?php
/**
 * AmrLms AL30 Modern Theme Assets class.
 *
 * @since 4.21.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30\Modern;

use StellarWP\AmrLms\StellarWP\Assets\Asset;
use StellarWP\AmrLms\StellarWP\Assets\Assets as Base_Assets;

/**
 * AmrLms AL30 Modern Theme Assets class.
 *
 * @since 4.21.0
 */
class Assets {
	/**
	 * Asset Group name.
	 *
	 * @since 4.21.0
	 *
	 * @var string
	 */
	private const GROUP = 'amrlms-modern';

	/**
	 * Registers scripts that can be enqueued.
	 *
	 * @since 4.21.0
	 *
	 * @return void
	 */
	public function register_scripts(): void {
		$breakpoint_asset = Base_Assets::instance()->get( 'amrlms-breakpoints' );

		if ( $breakpoint_asset instanceof Asset ) {
			$breakpoint_asset->add_to_group( self::GROUP );
		}

		Asset::add( 'amrlms-al30-modern', 'css/modern.css' )
			->add_to_group( self::GROUP )
			->set_path( 'themes/al30/assets' )
			->add_dependency( 'dashicons' )
				->add_style_data( 'rtl', 'replace' )
			->register();

		Asset::add( 'amrlms-al30-modern-script', 'js/themes/al30/modern/main.js' )
			->add_to_group( self::GROUP )
			->add_dependency( 'amrlms-main' )
			->set_path( 'src/assets/dist' )
			->register();
	}

	/**
	 * Enqueues the scripts for the Modern theme.
	 *
	 * @since 4.21.0
	 *
	 * @return void
	 */
	public static function enqueue_scripts(): void {
		Base_Assets::instance()->enqueue_group( self::GROUP );
	}
}
