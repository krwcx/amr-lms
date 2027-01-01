<?php
/**
 * Deprecated Certificate Builder translations settings section class file.
 *
 * The add-on is part of AmrLms core now and its strings use the `amrlms` text domain, which
 * the AmrLms translations settings section already covers, so this section is no longer
 * registered.
 *
 * @since 5.3.0
 * @deprecated 5.3.0
 *
 * @package AmrLms\Certificate_Builder\Deprecated
 */

namespace AmrLms\Certificate_Builder\Admin;

use AmrLms_Settings_Section;
use AmrLms_Translations;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

_deprecated_file( __FILE__, '5.3.0' );

if ( ! class_exists( 'AmrLms_Settings_Section' ) ) {
	return;
}

/**
 * Deprecated translations settings section class.
 *
 * Kept for backward compatibility if in any case the class is referred directly.
 *
 * @since 5.3.0
 * @deprecated 5.3.0
 */
class Translation extends AmrLms_Settings_Section {
	/**
	 * Project slug.
	 *
	 * Must match the old text domain.
	 *
	 * @since 5.3.0
	 * @deprecated 5.3.0
	 *
	 * @var string
	 */
	private $project_slug = 'amrlms-certificate-builder';

	/**
	 * Flag if the translation has been registered.
	 *
	 * @since 5.3.0
	 * @deprecated 5.3.0
	 *
	 * @var boolean
	 */
	private $registered = false;

	/**
	 * Constructor.
	 *
	 * @since 5.3.0
	 * @deprecated 5.3.0
	 */
	public function __construct() {
		_deprecated_constructor( __CLASS__, '5.3.0' );

		$this->settings_page_id = 'amrlms_lms_translations';

		$this->settings_section_key = 'settings_translations_' . $this->project_slug;

		$this->settings_section_label = __( 'Amr LMS - Certificate Builder', 'amrlms' );

		if (
			class_exists( 'AmrLms_Translations' )
			&& method_exists( 'AmrLms_Translations', 'register_translation_slug' )
		) {
			$this->registered = true;

			AmrLms_Translations::register_translation_slug(
				$this->project_slug,
				AMRLMS_CERTIFICATE_BUILDER_DIR . 'languages'
			);
		}

		parent::__construct();
	}

	/**
	 * Add translation meta box.
	 *
	 * @since 5.3.0
	 * @deprecated 5.3.0
	 *
	 * @param string $settings_screen_id AmrLms settings screen ID.
	 *
	 * @return void
	 */
	public function add_meta_boxes( $settings_screen_id = '' ): void {
		_deprecated_function( __METHOD__, '5.3.0' );

		if (
			$settings_screen_id === $this->settings_screen_id
			&& $this->registered === true
		) {
			parent::add_meta_boxes( $settings_screen_id );
		}
	}

	/**
	 * Output meta box.
	 *
	 * @since 5.3.0
	 * @deprecated 5.3.0
	 *
	 * @return void
	 */
	public function show_meta_box(): void {
		_deprecated_function( __METHOD__, '5.3.0' );

		$al_translations = new AmrLms_Translations( $this->project_slug );
		$al_translations->show_meta_box();
	}
}
