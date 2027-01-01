<?php
/**
 * Legacy course grid translations class file.
 *
 * @since 4.21.4
 * @deprecated 4.21.4
 *
 * @package AmrLms\Core
 */
namespace AmrLms\Course_Grid;

use AmrLms_Settings_Section;
use AmrLms_Translations;

_deprecated_file( __FILE__, '4.21.4' );

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) ) {
	/**
	 * Deprecated legacy course grid translations class.
	 *
	 * @since 4.21.4
	 * @deprecated 4.21.4
	 */
	class Translations extends AmrLms_Settings_Section {
		/**
		 * Deprecated. Text domain slug.
		 *
		 * @since 4.21.4
		 * @deprecated 4.21.4
		 *
		 * @var string
		 */
		private $project_slug = 'amrlms';

		/**
		 * Deprecated. Registered flag.
		 *
		 * @since 4.21.4
		 * @deprecated 4.21.4
		 *
		 * @var bool
		 */
		private $registered = false;

		/**
		 * Constructor.
		 *
		 * @since 4.21.4
		 * @deprecated 4.21.4
		 */
		public function __construct() {
			_deprecated_constructor( __CLASS__, '4.21.4' );

			$this->settings_page_id = 'amrlms_lms_translations';

			// Used within the Settings API to uniquely identify this section
			$this->settings_section_key = 'settings_translations_' . $this->project_slug;

			// Section label/header
			$this->settings_section_label = __( 'Amr LMS - Course Grid', 'amrlms' );

			// Class AmrLms_Translations add AMR LMS v2.5.0
			if ( class_exists( 'AmrLms_Translations' ) ) {
				// Method register_translation_slug add AMR LMS v2.5.5
				if ( method_exists( 'AmrLms_Translations', 'register_translation_slug' ) ) {
					$this->registered = true;
					AmrLms_Translations::register_translation_slug( $this->project_slug, AMRLMS_COURSE_GRID_PLUGIN_PATH . 'languages' );
				}
			}

			parent::__construct();
		}

		/**
		 * Adds meta boxes.
		 *
		 * @since 4.21.4
		 * @deprecated 4.21.4
		 *
		 * @param string $settings_screen_id Screen ID.
		 *
		 * @return void
		 */
		public function add_meta_boxes( $settings_screen_id = '' ) {
			_deprecated_function( __METHOD__, '4.21.4' );

			if ( ( $settings_screen_id == $this->settings_screen_id ) && ( $this->registered === true ) ) {
				parent::add_meta_boxes( $settings_screen_id );
			}
		}

		/**
		 * Outputs meta box.
		 *
		 * @since 4.21.4
		 * @deprecated 4.21.4
		 *
		 * @return void
		 */
		public function show_meta_box() {
			$al_translations = new AmrLms_Translations( $this->project_slug );
			$al_translations->show_meta_box();
		}
	}

	add_action(
		'init',
		function () {
			Translations::add_section_instance();
		}
	);
}
