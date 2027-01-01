<?php
/**
 * AmrLms Settings Section for Translations Refresh Metabox.
 *
 * @since 2.5.2
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Section' ) ) && ( ! class_exists( 'AmrLms_Settings_Section_Translations_Refresh' ) ) ) {
	/**
	 * Class AmrLms Settings Section for Translations Refresh Metabox.
	 *
	 * @since 2.5.2
	 */
	class AmrLms_Settings_Section_Translations_Refresh extends AmrLms_Settings_Section {

		/**
		 * Protected constructor for class
		 *
		 * @since 2.5.2
		 */
		protected function __construct() {

			$this->settings_page_id = 'amrlms_lms_translations';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'submitdiv';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'Refresh Translations', 'amrlms' );

			$this->metabox_context  = 'side';
			$this->metabox_priority = 'high';

			$this->load_options = false;

			parent::__construct();

			// We override the parent value set for $this->metabox_key because we want the div ID to match the details WordPress
			// value so it will be hidden.
			$this->metabox_key = 'submitdiv';
		}

		/**
		 * Custom function to metabox.
		 *
		 * @since 2.5.2
		 */
		public function show_meta_box() {
			?>
			<div id="submitpost" class="submitbox">

				<div id="major-publishing-actions">
					<div id="publishing-action">
						<span class="spinner"></span>
						<input type="hidden" name="translations" value="refresh" />

						<?php
							$last_update_time = AmrLms_Translations::get_last_update();
						?>
						<?php if ( ! is_null( $last_update_time ) ) { ?>
							<p class="amrlms-translations-last-update"><span class="label"><?php esc_html_e( 'Updated', 'amrlms' ); ?></span>: <span class="value"><?php echo esc_html( amrlms_adjust_date_time_display( $last_update_time, 'M d, Y h:ia' ) ); ?></span></p>
						<?php } ?>
						<a id="amrlms-translation-refresh" class="button button-primary amrlms-translations-refresh" href="<?php echo esc_url( AmrLms_Translations::get_action_url( 'refresh' ) ); ?> "><?php esc_html_e( 'Refresh', 'amrlms' ); ?></a>
					</div>

					<div class="clear"></div>

				</div><!-- #major-publishing-actions -->

			</div><!-- #submitpost -->
			<?php
		}

		/**
		 * Load Settings Fields
		 */
		public function load_settings_fields() {
			/**
			 * This blank function is intentional in order
			 * to override the default parent output.
			 */
		}
	}
}
add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_Translations_Refresh::add_section_instance();
	}
);
