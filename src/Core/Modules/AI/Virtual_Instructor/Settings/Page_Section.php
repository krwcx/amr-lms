<?php
/**
 * Virtual Instructor global settings section.
 *
 * @since 4.13.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\AI\Virtual_Instructor\Settings;

use AMRLMS_Post_Types;
use AmrLms_Custom_Label;
use AmrLms_Settings_Section;

/**
 * Virtual Instructor global settings section.
 *
 * @since 4.13.0
 */
class Page_Section extends AmrLms_Settings_Section {
	/**
	 * Banned words matching key for "exact" option.
	 *
	 * @since 4.13.0
	 *
	 * @var string
	 */
	const BANNED_WORDS_MATCHING_KEY_EXACT = 'exact';

	/**
	 * Banned words matching key for "any" option.
	 *
	 * @since 4.13.0
	 *
	 * @var string
	 */
	const BANNED_WORDS_MATCHING_KEY_ANY = 'any';

	/**
	 * Post type slug.
	 *
	 * @since 4.13.0
	 *
	 * @var string
	 */
	private $post_type;

	/**
	 * Default option values.
	 *
	 * @since 4.13.0
	 * @since 5.0.0 Updated to protected.
	 *
	 * @var array<string, mixed>
	 */
	protected $default_values = [];

	/**
	 * Constructor.
	 *
	 * @since 4.13.0
	 */
	public function __construct() {
		$this->post_type = amrlms_get_post_type_slug( AMRLMS_Post_Types::VIRTUAL_INSTRUCTOR );

		$this->settings_screen_id = $this->post_type . '_page_virtual-instructors-settings';

		$this->settings_page_id = 'virtual-instructors-settings';

		$this->setting_option_key = 'amrlms_settings_virtual_instructors';

		$this->setting_fieal_prefix = 'amrlms_settings_virtual_instructors';

		$this->settings_section_key = 'virtual_instructors';

		$this->settings_section_label = __( 'Global Settings', 'amrlms' );

		$this->settings_section_description = sprintf(
			// translators: placeholder: virtual instructor.
			esc_html_x( 'Some settings can be overridden by individual %s settings.', 'placeholder: virtual instructor', 'amrlms' ),
			AmrLms_Custom_Label::get_label( 'virtual_instructor' )
		);

		$this->default_values = [
			'banned_words'          => '',
			'banned_words_matching' => self::BANNED_WORDS_MATCHING_KEY_ANY,
			'error_message'         => __( 'Oops! We can’t help you with that question. Please ask your instructor.', 'amrlms' ),
		];

		parent::__construct();
	}

	/**
	 * Initialize the metabox settings values.
	 *
	 * @since 4.13.0
	 *
	 * @return void
	 */
	public function load_settings_values(): void {
		parent::load_settings_values();

		// Set default values.

		foreach ( $this->default_values as $fieal_key => $fieal_args ) {
			if ( isset( $this->setting_option_values[ $fieal_key ] ) ) {
				continue;
			}

			$this->setting_option_values[ $fieal_key ] = $this->default_values[ $fieal_key ];
		}
	}

	/**
	 * Initialize the metabox settings fields.
	 *
	 * @since 4.13.0
	 *
	 * @return void
	 */
	public function load_settings_fields(): void {
		$this->setting_option_fields = [
			'banned_words'          => [
				'name'      => 'banned_words',
				'type'      => 'textarea',
				'label'     => __( 'Banned Words', 'amrlms' ),
				'help_text' => __( 'Banned words separated by comma. When students use these words, an error message will be returned.', 'amrlms' ),
				'value'     => $this->setting_option_values['banned_words'],
			],
			'banned_words_matching' => [
				'name'      => 'banned_words_matching',
				'type'      => 'select',
				'label'     => __( 'Banned Words Matching', 'amrlms' ),
				'help_text' => __( 'Configure how banned word detection should work. Either on any of your banned words being detected or an exact keyphrase matching.', 'amrlms' ),
				'options'   => [
					self::BANNED_WORDS_MATCHING_KEY_ANY   => __( 'Any', 'amrlms' ),
					self::BANNED_WORDS_MATCHING_KEY_EXACT => __( 'Exact', 'amrlms' ),
				],
				'value'     => $this->setting_option_values['banned_words_matching'],
			],
			'error_message'         => [
				'name'      => 'error_message',
				'type'      => 'textarea',
				'label'     => __( 'Error Message', 'amrlms' ),
				'help_text' => sprintf(
					// translators: placeholder: virtual instructor.
					esc_html_x( 'Set a message that is returned to your students when they try and use banned words with the %s.', 'placeholder: virtual instructor', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'virtual_instructor' )
				),
				'value'     => $this->setting_option_values['error_message'],
			],
		];

		/** This filter is documented in includes/settings/settings-metaboxes/class-al-settings-metabox-course-access-settings.php */
		$this->setting_option_fields = apply_filters( 'amrlms_settings_fields', $this->setting_option_fields, $this->settings_section_key );

		parent::load_settings_fields();
	}
}
