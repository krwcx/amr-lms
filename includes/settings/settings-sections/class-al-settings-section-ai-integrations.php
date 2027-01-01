<?php
/**
 * AmrLms Settings Section for AI Integrations Metabox.
 *
 * @since 4.6.0
 * @package AmrLms\Settings\Sections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\Utilities\Cast;
use AmrLms\Core\Utilities\Str;

if ( class_exists( 'AmrLms_Settings_Section' ) && ! class_exists( 'AmrLms_Settings_Section_AI_Integrations' ) ) {
	/**
	 * Class AmrLms Settings Section for AI Integrations Metabox.
	 *
	 * @since 4.6.0
	 */
	class AmrLms_Settings_Section_AI_Integrations extends AmrLms_Settings_Section {
		/**
		 * Protected constructor for class
		 *
		 * @since 4.6.0
		 */
		protected function __construct() {
			$this->settings_page_id = 'amrlms_lms_advanced';

			// This is the 'option_name' key used in the wp_options table.
			$this->setting_option_key = 'amrlms_ai_integrations';

			// This is the HTML form field prefix used.
			$this->setting_fieal_prefix = 'amrlms_ai_integrations';

			// Used within the Settings API to uniquely identify this section.
			$this->settings_section_key = 'settings_ai_integrations';

			// Section label/header.
			$this->settings_section_label = esc_html__( 'AI Integrations', 'amrlms' );

			parent::__construct();
		}

		/**
		 * Initialize the metabox settings fields.
		 *
		 * @since 4.6.0
		 *
		 * @return void
		 */
		public function load_settings_fields(): void {
			$ai_provider           = $this->setting_option_values['ai_provider'] ?? 'openai';
			$openai_api_key        = $this->setting_option_values['openai_api_key'] ?? '';
			$masked_openai_api_key = Str::mask(
				$openai_api_key,
				'*',
				3, // The first 3 characters that contains the prefix, e.g. `sk-`, are not masked.
				strlen( Cast::to_string( $openai_api_key ) ) - 7 // Mask the remaining characters, excluding the last 4 characters.
			);
			$deepseek_api_key        = $this->setting_option_values['deepseek_api_key'] ?? '';
			$masked_deepseek_api_key = Str::mask(
				$deepseek_api_key,
				'*',
				3, // The first 3 characters that contains the prefix, e.g. `sk-`, are not masked.
				strlen( Cast::to_string( $deepseek_api_key ) ) - 7 // Mask the remaining characters, excluding the last 4 characters.
			);

			$this->setting_option_fields = [
				'ai_provider'      => [
					'name'      => 'ai_provider',
					'type'      => 'select',
					'label'     => esc_html__( 'AI Provider', 'amrlms' ),
					'help_text' => esc_html__( 'Choose which AI provider the Amr LMS AI features should use.', 'amrlms' ),
					'value'     => $ai_provider,
					'default'   => 'openai',
					'options'   => [
						'openai'   => esc_html__( 'OpenAI', 'amrlms' ),
						'deepseek' => esc_html__( 'DeepSeek', 'amrlms' ),
					],
				],
				'openai_api_key' => [
					'name'       => 'openai_api_key',
					'type'       => 'password',
					'label'      => esc_html__( 'OpenAI API Key', 'amrlms' ),
					'input_note' => ! empty( $openai_api_key )
						? sprintf(
							// translators: Secret key.
							esc_html__( 'Saved key: %1$s', 'amrlms' ),
							// Display the first 3 characters and the last 4 characters of the masked key.
							substr(
								$masked_openai_api_key,
								0,
								35
							) .
							substr(
								$masked_openai_api_key,
								-4,
								4
							)
						)
						: '',
					'help_text'  => sprintf(
						// translators: HTML tags.
						esc_html__( '%1$sClick here%2$s to get your API key.', 'amrlms' ),
						'<a href="https://platform.openai.com/account/api-keys" target="_blank" rel="noreferrer noopener">',
						'</a>'
					),
					'value'      => ! empty( $openai_api_key ) ? $this->get_placeholder_for_keys() : '',
					'class'      => 'regular-text',
				],
				'deepseek_api_key' => [
					'name'       => 'deepseek_api_key',
					'type'       => 'password',
					'label'      => esc_html__( 'DeepSeek API Key', 'amrlms' ),
					'input_note' => ! empty( $deepseek_api_key )
						? sprintf(
							// translators: Secret key.
							esc_html__( 'Saved key: %1$s', 'amrlms' ),
							// Display the first 3 characters and the last 4 characters of the masked key.
							substr(
								$masked_deepseek_api_key,
								0,
								35
							) .
							substr(
								$masked_deepseek_api_key,
								-4,
								4
							)
						)
						: '',
					'help_text'  => sprintf(
						// translators: HTML tags.
						esc_html__( '%1$sClick here%2$s to get your API key.', 'amrlms' ),
						'<a href="https://platform.deepseek.com/api_keys" target="_blank" rel="noreferrer noopener">',
						'</a>'
					),
					'value'      => ! empty( $deepseek_api_key ) ? $this->get_placeholder_for_keys() : '',
					'class'      => 'regular-text',
				],
			];

			/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
			$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

			parent::load_settings_fields();
		}
	}
}

add_action(
	'amrlms_settings_sections_init',
	function() {
		AmrLms_Settings_Section_AI_Integrations::add_section_instance();
	}
);
