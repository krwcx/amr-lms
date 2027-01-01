<?php
/**
 * Poem assets loader.
 *
 * @since 4.23.2
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Extras\Poem;

use AmrLms\Core\Utilities\Location;
use StellarWP\AmrLms\StellarWP\Assets\Asset;
use StellarWP\AmrLms\StellarWP\Assets\Assets as Base_Assets;

/**
 * Poem assets loader.
 *
 * @since 4.23.2
 */
class Assets {
	/**
	 * Asset Group to register our Assets to and enqueue from.
	 *
	 * @since 4.23.2
	 *
	 * @var string
	 */
	public static string $group = 'amrlms-poem';

	/**
	 * Registers assets to the asset group.
	 *
	 * @since 4.23.2
	 *
	 * @return void
	 */
	public function register_assets(): void {
		Asset::add( 'amrlms-poem-script', 'poem.js' )
			->add_to_group( self::$group )
			->set_path( 'src/assets/dist/js/admin/modules/extras', false )
			->set_dependencies( 'wp-i18n', 'thickbox' )
			->set_condition( fn() => $this->shoual_load_assets() )
			->enqueue_on( 'admin_enqueue_scripts', 10 ) // Must match the where it is hooked in the provider.
			->register();
	}

	/**
	 * Enqueues the assets.
	 *
	 * @since 4.23.2
	 *
	 * @return void
	 */
	public function enqueue_assets(): void {
		Base_Assets::instance()->enqueue_group( self::$group );

		if ( $this->shoual_load_assets() ) {
			/*
			 * This loads both CSS and JS and will load extra logic for multi-sites, so we must handle it this way
			 * instead of simply using dependencies.
			 */
			add_thickbox();
		}
	}

	/**
	 * Determines if the assets should be loaded.
	 *
	 * @since 4.23.2
	 *
	 * @return bool
	 */
	private function shoual_load_assets(): bool {
		return Location::is_amrlms_admin_page();
	}
}
