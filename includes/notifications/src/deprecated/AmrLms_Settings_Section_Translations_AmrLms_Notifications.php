<?php
/**
 * Deprecated Notifications translations settings section class file.
 *
 * The add-on is part of AmrLms core now and its strings use the `amrlms` text domain, which
 * the AmrLms translations settings section already covers, so this section is no longer
 * registered.
 *
 * @since 5.2.0
 * @deprecated 5.2.0
 *
 * @package AmrLms\Notifications\Deprecated
 */

_deprecated_file( __FILE__, '5.2.0' );

if (
	! class_exists( 'AmrLms_Settings_Section' )
	|| class_exists( 'AmrLms_Settings_Section_Translations_AmrLms_Notifications' )
) {
	return;
}

/**
 * Deprecated translations settings section class.
 *
 * Kept for backward compatibility if in any case the class is referred directly.
 *
 * @since 5.2.0
 * @deprecated 5.2.0
 */
class AmrLms_Settings_Section_Translations_AmrLms_Notifications extends AmrLms_Settings_Section {
	/**
	 * Project slug.
	 *
	 * Must match the old Text Domain.
	 *
	 * @since 5.2.0
	 * @deprecated 5.2.0
	 *
	 * @var string
	 */
	private $project_slug = 'amrlms-notifications';

	/**
	 * Flag if the translation has been registered.
	 *
	 * @since 5.2.0
	 * @deprecated 5.2.0
	 *
	 * @var boolean
	 */
	private $registered = false;

	/**
	 * Constructor.
	 *
	 * @since 5.2.0
	 * @deprecated 5.2.0
	 */
	public function __construct() {
		_deprecated_constructor( __CLASS__, '5.2.0' );

		// This will match the page slug in AmrLms. Should not need to be changed.
		$this->settings_page_id = 'amrlms_lms_translations';

		// Used within the Settings API to uniquely identify this section.
		$this->settings_section_key = 'settings_translations_' . $this->project_slug;

		// Section label/header.
		$this->settings_section_label = __( 'Amr LMS Notifications', 'amrlms' );

		// Class AmrLms_Translations add AMR LMS v2.5.0.
		if ( class_exists( 'AmrLms_Translations' ) ) {
			// Method register_translation_slug add AMR LMS v2.5.5.
			if ( method_exists( 'AmrLms_Translations', 'register_translation_slug' ) ) {
				$this->registered = true;
				AmrLms_Translations::register_translation_slug( $this->project_slug, AMRLMS_NOTIFICATIONS_PLUGIN_PATH . 'languages' );
			}
		}

		parent::__construct();
	}

	/**
	 * Add translation meta box.
	 *
	 * @since 5.2.0
	 * @deprecated 5.2.0
	 *
	 * @param string $settings_screen_id AmrLms settings screen ID.
	 *
	 * @return void
	 */
	public function add_meta_boxes( $settings_screen_id = '' ) {
		_deprecated_function( __METHOD__, '5.2.0' );

		if ( $settings_screen_id === $this->settings_screen_id && $this->registered === true ) {
			parent::add_meta_boxes( $settings_screen_id );
		}
	}

	/**
	 * Output meta box.
	 *
	 * @since 5.2.0
	 * @deprecated 5.2.0
	 *
	 * @return void
	 */
	public function show_meta_box() {
		_deprecated_function( __METHOD__, '5.2.0' );

		$al_translations = new AmrLms_Translations( $this->project_slug );
		$al_translations->show_meta_box();
	}
}
