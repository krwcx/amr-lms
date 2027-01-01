<?php
/**
 * Deprecated. This Text Domain has been absorbed into this plugin.
 *
 * Translation class file for the al_propanel Text Domain.
 *
 * @since 4.17.0
 * @deprecated 4.17.0
 *
 * @package AmrLms\Deprecated
 */

_deprecated_file( __FILE__, '4.17.0' );

if (
	! class_exists( 'AmrLms_Translations' )
	|| class_exists( 'AmrLms_Settings_Section_Translations_AmrLms_ProPanel' )
) {
	return;
}

/**
 * Translation class.
 *
 * @since 4.17.0
 * @deprecated 4.17.0
 */
class AmrLms_Settings_Section_Translations_AmrLms_ProPanel extends AmrLms_Settings_Section {
	/**
	 * Project slug.
	 *
	 * Must match the plugin text domain.
	 *
	 * @since 4.17.0
	 * @deprecated 4.17.0
	 *
	 * @var string
	 */
	private $project_slug = 'al_reports';

	/**
	 * Flag if the translation has been registered.
	 *
	 * @since 4.17.0
	 * @deprecated 4.17.0
	 *
	 * @var boolean
	 */
	private $registered = false;

	/**
	 * Constructor.
	 *
	 * @since 4.17.0
	 * @deprecated 4.17.0
	 */
	protected function __construct() {
		_deprecated_constructor( __CLASS__, '4.17.0' );

		// This will match the page slug in AmrLms. Should not need to be changed.
		$this->settings_page_id = 'amrlms_lms_translations';

		// Used within the Settings API to uniquely identify this section.
		$this->settings_section_key = 'settings_translations_' . $this->project_slug;

		// Section label/header.
		$this->settings_section_label = __( 'Amr LMS ProPanel', 'al_propanel' ); // phpcs:ignore WordPress.WP.I18n.TextDomainMismatch -- Deprecated class.

		if ( class_exists( 'AmrLms_Translations' ) ) {
			if ( method_exists( 'AmrLms_Translations', 'register_translation_slug' ) ) {
				$this->registered = true;
				AmrLms_Translations::register_translation_slug( $this->project_slug, al_PP_PLUGIN_DIR . 'languages' );
			}
		}

		parent::__construct();
	}

	/**
	 * Add translation meta box.
	 *
	 * @since 4.17.0
	 * @deprecated 4.17.0
	 *
	 * @param string $settings_screen_id AmrLms settings screen ID.
	 *
	 * @return void
	 */
	public function add_meta_boxes( $settings_screen_id = '' ) {
		_deprecated_function( __METHOD__, '4.17.0' );

		if ( ( $settings_screen_id == $this->settings_screen_id ) && ( $this->registered === true ) ) {
			parent::add_meta_boxes( $settings_screen_id );
		}
	}

	/**
	 * Output meta box.
	 *
	 * @since 4.17.0
	 * @deprecated 4.17.0
	 *
	 * @return void
	 */
	public function show_meta_box() {
		_deprecated_function( __METHOD__, '4.17.0' );

		$al_translations = new AmrLms_Translations( $this->project_slug );
		$al_translations->show_meta_box();
	}
}
