<?php
/**
 * Shortcodes assets loader.
 *
 * @since 4.25.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Themes\AL30\Shortcodes;

use AMRLMS_Post_Types;
use StellarWP\AmrLms\StellarWP\Assets\Asset;
use StellarWP\AmrLms\StellarWP\Assets\Assets as Base_Assets;

/**
 * Shortcodes assets loader.
 *
 * @since 4.25.0
 */
class Assets {
	/**
	 * Asset Group to register our Assets to and enqueue from.
	 *
	 * @since 4.25.0
	 *
	 * @var string
	 */
	public static string $group = 'amrlms-al30-shortcodes';

	/**
	 * Registers assets to the asset group.
	 *
	 * @since 4.25.0
	 *
	 * @return void
	 */
	public function register_assets(): void {
		Asset::add( 'amrlms-al30-shortcodes-style', 'shortcodes.css' )
			->add_style_data( 'rtl', true )
			->add_to_group( self::$group )
			->set_path( 'src/assets/dist/css/themes/al30', false )
			->set_condition(
				static function () {
					return self::has_amrlms_shortcodes();
				}
			)
			->set_dependencies( 'dashicons' )
			->enqueue_on( 'wp_enqueue_scripts', 10 ) // Must match the where it is hooked in the provider.
			->register();

		Asset::add( 'amrlms-al30-shortcodes-script', 'main.js' )
			->add_to_group( self::$group )
			->set_path( 'src/assets/dist/js/themes/al30/shortcodes', false )
			->set_condition(
				static function () {
					return self::has_amrlms_shortcodes();
				}
			)
			->set_dependencies( 'wp-i18n', 'wp-hooks' )
			->add_localize_script(
				'amrlms.global',
				[
					'ajax_url'        => admin_url( 'admin-ajax.php' ),
					'nonce'           => wp_create_nonce( 'amrlms_al30_shortcodes' ),
					'rest_nonce'      => wp_create_nonce( 'wp_rest' ),
					'remove_card_url' => rest_url( 'amrlms/v1/profile/remove-card' ),
					'labels'          => [
						'course' => amrlms_get_custom_label_lower( 'course' ),
					],
				]
			)
			->enqueue_on( 'wp_enqueue_scripts', 10 ) // Must match the where it is hooked in the provider.
			->register();
	}

	/**
	 * Checks if the current page contains AmrLms shortcodes.
	 *
	 * @since 4.25.0
	 *
	 * @return bool True if shortcodes are present, false otherwise.
	 */
	private static function has_amrlms_shortcodes(): bool {
		global $amrlms_shortcode_used;

		return $amrlms_shortcode_used;
	}

	/**
	 * Enqueues the assets.
	 *
	 * @since 4.25.0
	 *
	 * @return void
	 */
	public function enqueue_assets(): void {
		Base_Assets::instance()->enqueue_group( self::$group );
	}
}
