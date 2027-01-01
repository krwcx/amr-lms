<?php
/**
 * Presenter Mode Frontend assets loader.
 *
 * @since 4.23.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30\Presenter_Mode\Frontend;

use AMRLMS_Post_Types;
use StellarWP\AmrLms\StellarWP\Assets\Asset;
use StellarWP\AmrLms\StellarWP\Assets\Assets as Base_Assets;

/**
 * Presenter Mode Frontend assets loader.
 *
 * @since 4.23.0
 */
class Assets {
	/**
	 * Asset Group to register our Assets to and enqueue from.
	 *
	 * @since 4.23.0
	 *
	 * @var string
	 */
	public static string $group = 'amrlms-presenter-mode-frontend';

	/**
	 * Registers assets to the asset group.
	 *
	 * @since 4.23.0
	 *
	 * @return void
	 */
	public function register_assets(): void {
		$post_types = AMRLMS_Post_Types::get_post_types( 'course_steps' );

		Asset::add( 'amrlms-presenter-mode-style', 'presenter-mode.css' )
			->add_style_data( 'rtl', true )
			->add_to_group( self::$group )
			->set_path( 'src/assets/dist/css/themes/al30/components', false )
			->set_condition(
				static function () use ( $post_types ) {
					return is_singular( $post_types );
				}
			)
			->enqueue_on( 'wp_enqueue_scripts', 10 ) // Must match the where it is hooked in the provider.
			->register();

		Asset::add( 'amrlms-presenter-mode-script', 'presenter-mode.js' )
			->add_to_group( self::$group )
			->set_path( 'src/assets/dist/js/themes/al30/components', false )
			->set_condition(
				static function () use ( $post_types ) {
					return is_singular( $post_types );
				}
			)
			->enqueue_on( 'wp_enqueue_scripts', 10 ) // Must match the where it is hooked in the provider.
			->register();
	}

	/**
	 * Enqueues the assets.
	 *
	 * @since 4.23.0
	 *
	 * @return void
	 */
	public function enqueue_assets(): void {
		Base_Assets::instance()->enqueue_group( self::$group );
	}
}
