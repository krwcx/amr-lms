<?php
/**
 * AL30 Customizer Registration Class.
 *
 * @since 4.15.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Customizer\Themes;

use AmrLms\Core\Modules\Customizer\DTO\Setting;

/**
 * AL30 Customizer Registration Class.
 *
 * @since 4.15.0
 *
 * @phpstan-import-type Config from Theme
 * @phpstan-import-type Section_Config from Theme
 */
class AL30 extends Theme {
	/**
	 * Theme mod prefix used for the palette colours.
	 *
	 * @since 4.23.0
	 *
	 * @var string
	 */
	private const PALETTE_PREFIX = 'amrlms_al30_palette_';

	/**
	 * Colors.
	 *
	 * @since 4.15.0
	 *
	 * @var array{primary: string, secondary: string, tertiary: string, error: string}
	 */
	private array $colors;

	/**
	 * Constructor.
	 *
	 * @since 4.15.0
	 *
	 * @return void
	 */
	public function __construct() {
		// The palette lives in the Customizer (theme mods), see amrlms_al30_get_palette().
		$this->colors = amrlms_al30_get_palette();
	}

	/**
	 * {@inheritDoc}
	 *
	 * @since 4.15.0
	 */
	public function get_id(): string {
		return 'al30';
	}

	/**
	 * {@inheritDoc}
	 *
	 * @since 4.15.0
	 */
	public function get_css_handle(): string {
		return 'amrlms-front';
	}

	/**
	 * {@inheritDoc}
	 *
	 * The AL30 static CSS is compiled with the plugin constants while the Customizer defaults come
	 * from the palette. When a palette colour differs from its constant, the settings that are still
	 * using their default value have to be printed too, otherwise the static CSS would win.
	 *
	 * @since 4.23.0
	 */
	protected function should_output_default( Setting $setting ): bool {
		$constants = [
			'primary'   => defined( 'al_30_COLOR_PRIMARY' ) ? strtolower( (string) al_30_COLOR_PRIMARY ) : '',
			'secondary' => defined( 'al_30_COLOR_SECONDARY' ) ? strtolower( (string) al_30_COLOR_SECONDARY ) : '',
			'tertiary'  => defined( 'al_30_COLOR_TERTIARY' ) ? strtolower( (string) al_30_COLOR_TERTIARY ) : '',
		];

		$default = strtolower( (string) $setting->default );

		if ( '' === $default ) {
			return false;
		}

		foreach ( $constants as $key => $constant ) {
			if (
				isset( $this->colors[ $key ] )
				&& strtolower( (string) $this->colors[ $key ] ) === $default
				&& $default !== $constant
			) {
				return true;
			}
		}

		return false;
	}

	/**
	 * {@inheritDoc}
	 *
	 * @since 4.15.0
	 */
	protected function get_config(): array {
		/**
		 * Filters the Customizer Settings shown for the AmrLms 3.0 Theme.
		 *
		 * @since 4.15.0
		 *
		 * @param Config $args  Config for the Theme.
		 * @param Theme  $theme Theme instance.
		 *
		 * @return Config
		 */
		return apply_filters(
			'amrlms_customizer_config',
			[
				'panels' => [
					[
						'id'          => 'amrlms_al30_styles',
						'title'       => __( 'Amr LMS Styles', 'amrlms' ),
						'description' => __( 'Customize Amr LMS Styles', 'amrlms' ),
						'sections'    => [
							$this->get_global_section_config(),
							$this->get_course_section_config(),
							$this->get_lesson_section_config(),
							$this->get_topic_section_config(),
							$this->get_quiz_section_config(),
							$this->get_navigation_panel_section_config(),
						],
					],
				],
			],
			$this
		);
	}

	/**
	 * Returns the Global Section Config.
	 *
	 * @since 4.15.0
	 *
	 * @return Section_Config Global Section Config.
	 */
	private function get_global_section_config(): array {
		return [
			'id'       => 'amrlms_al30_global_styles',
			'title'    => __( 'Global Styles', 'amrlms' ),
			'controls' => [
				[
					'id'       => 'amrlms_al30_palette_primary',
					'type'     => 'color',
					'label'    => __( 'Accent Color (Palette)', 'amrlms' ),
					'settings' => [
						[
							'id'                => self::PALETTE_PREFIX . 'primary',
							'sanitize_callback' => 'sanitize_hex_color',
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_palette_secondary',
					'type'     => 'color',
					'label'    => __( 'Progress Color (Palette)', 'amrlms' ),
					'settings' => [
						[
							'id'                => self::PALETTE_PREFIX . 'secondary',
							'sanitize_callback' => 'sanitize_hex_color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_palette_tertiary',
					'type'     => 'color',
					'label'    => __( 'Notifications Color (Palette)', 'amrlms' ),
					'settings' => [
						[
							'id'                => self::PALETTE_PREFIX . 'tertiary',
							'sanitize_callback' => 'sanitize_hex_color',
							'default'           => $this->colors['tertiary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_palette_error',
					'type'     => 'color',
					'label'    => __( 'Error Color (Palette)', 'amrlms' ),
					'settings' => [
						[
							'id'                => self::PALETTE_PREFIX . 'error',
							'sanitize_callback' => 'sanitize_hex_color',
							'default'           => $this->colors['error'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_status_complete_background_color',
					'type'     => 'color',
					'label'    => __( 'Complete Status Background Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_global_status_complete_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-course-status .al-status.al-status-complete, .amrlms-wrapper .al-breadcrumbs .al-status.al-status-complete',
							'property'          => 'background',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_status_complete_text_color',
					'type'     => 'color',
					'label'    => __( 'Complete Status Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_global_status_complete_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-course-status .al-status.al-status-complete, .amrlms-wrapper .al-breadcrumbs .al-status.al-status-complete',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_status_in_progress_background_color',
					'type'     => 'color',
					'label'    => __( 'In Progress Status Background Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_global_status_in_progress_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-status.al-status-progress, .amrlms-wrapper .al-breadcrumbs .al-status.al-status-progress',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_status_in_progress_text_color',
					'type'     => 'color',
					'label'    => __( 'In Progress Status Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_global_status_in_progress_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-status.al-status-progress',
							'property'          => 'color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => '#fff',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_global_expand_button_radius',
					'type'        => 'number',
					'label'       => sprintf(
						// translators: placeholders: Course label.
						__( '%s Expand/Collapse Button Border Radius', 'amrlms' ),
						amrlms_get_custom_label( 'course' ),
					),
					'input_attrs' => [
						'min'         => 0,
						'max'         => 100,
						'step'        => 1,
						'placeholder' => __( 'Default', 'amrlms' ),
					],
					'settings'    => [
						[
							'id'                => 'amrlms_al30_global_button_radius',
							'sanitize_callback' => 'sanitize_text_field', // Ensures a 0 isn't saved if the field is blank.
							'selector'          => '.amrlms-wrapper .al-expand-button.al-button-alternate .al-icon, .amrlms-wrapper .al-expand-button.al-primary-background, .amrlms-wrapper .al-content-actions .al-content-action a',
							'property'          => 'border-radius',
							'unit'              => 'px',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_content_header_background_color',
					'type'     => 'color',
					'label'    => __( 'Content Header Background Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_global_content_header_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-table-list-header.al-primary-background',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_content_header_text_color',
					'type'     => 'color',
					'label'    => __( 'Content Header Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_global_content_header_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-table-list-header.al-primary-background',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_next_button_background_color',
					'type'     => 'color',
					'label'    => __( 'Next Button Background Color', 'amrlms' ),
					'settings' => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_global_next_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-content-action:last-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent):not([disabled])',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
							'supports'          => [
								'button-hover',
								'button-focus',
							],
							'transport'         => 'refresh', // Required due to the button-hover support.
						],
						[
							'id'                => 'amrlms_al30_global_next_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-content-action:last-child .al-button:focus:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'outline-color',
							'important'         => false,
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_next_button_text_color',
					'type'     => 'color',
					'label'    => __( 'Next Button Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_global_next_button_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-content-action:last-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_previous_button_background_color',
					'type'     => 'color',
					'label'    => __( 'Previous Button Background Color', 'amrlms' ),
					'settings' => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_global_previous_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-content-action:first-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent):not([disabled])',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
							'supports'          => [
								'button-hover',
								'button-focus',
							],
							'transport'         => 'refresh', // Required due to the button-hover support.
						],
						[
							'id'                => 'amrlms_al30_global_previous_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-content-action:first-child .al-button:focus:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'outline-color',
							'important'         => false,
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_global_previous_button_text_color',
					'type'     => 'color',
					'label'    => __( 'Previous Button Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_global_previous_button_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-content-action:first-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
			],
		];
	}

	/**
	 * Returns the Course Section Config.
	 *
	 * @since 4.15.0
	 *
	 * @return Section_Config Course Section Config.
	 */
	private function get_course_section_config(): array {
		return [
			'id'       => 'amrlms_al30_course_styles',
			'title'    => sprintf(
				// translators: placeholders: Course label.
				__( '%s Pages', 'amrlms' ),
				amrlms_get_custom_label( 'course' )
			),
			'controls' => [
				[
					'id'       => 'amrlms_al30_course_progress_bar_background_color',
					'type'     => 'color',
					'label'    => __( 'Progress Bar Filled Background Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_course_progress_bar_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-progress .al-progress-bar .al-progress-bar-percentage',
							'property'          => 'background-color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_progress_bar_text_color',
					'type'     => 'color',
					'label'    => __( 'Progress Bar Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_course_progress_bar_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-progress .al-progress-heading .al-progress-stats .al-progress-percentage',
							'property'          => 'color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_course_status_complete_background_color',
					'type'        => 'color',
					'label'       => __( 'Complete Status Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_course_status_complete_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status.al-status-complete',
							'property'          => 'background-color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_course_status_complete_text_color',
					'type'        => 'color',
					'label'       => __( 'Complete Status Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_course_status_complete_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status.al-status-complete',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_course_status_in_progress_background_color',
					'type'        => 'color',
					'label'       => __( 'In Progress Status Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_course_status_in_progress_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status.al-status-progress',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_status_in_progress_text_color',
					'type'     => 'color',
					'label'    => __( 'In Progress Status Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_course_status_in_progress_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status.al-status-progress',
							'property'          => 'color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_expand_button_background_color',
					'type'     => 'color',
					'label'    => __( 'Expand/Collapse Button Background Color', 'amrlms' ),
					'settings' => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_course_expand_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-expand-button.al-button-alternate:not([disabled]) .al-icon, .single-amrlms-courses .amrlms-wrapper .al-expand-button.al-primary-background:not([disabled])',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
							'supports'          => [
								'button-hover',
								'button-focus',
							],
							'transport'         => 'refresh', // Required due to the button-hover support.
						],
						[
							'id'                => 'amrlms_al30_course_expand_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-expand-button.al-button-alternate:focus .al-icon, .single-amrlms-courses .amrlms-wrapper .al-expand-button.al-primary-background:focus',
							'property'          => 'outline-color',
							'important'         => false,
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_expand_button_text_color',
					'type'     => 'color',
					'label'    => __( 'Expand/Collapse Button Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_course_expand_button_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-expand-button.al-button-alternate .al-icon, .single-amrlms-courses .amrlms-wrapper .al-expand-button.al-primary-background',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_expand_link_text_color',
					'type'     => 'color',
					'label'    => __( 'Expand/Collapse Link Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_course_expand_link_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-expand-button.al-button-alternate .al-text',
							'property'          => 'color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_course_expand_button_radius',
					'type'        => 'number',
					'label'       => sprintf(
						// translators: placeholders: Course label.
						__( '%s Expand/Collapse Button Border Radius', 'amrlms' ),
						amrlms_get_custom_label( 'course' ),
					),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'input_attrs' => [
						'min'         => 0,
						'max'         => 100,
						'step'        => 1,
						'placeholder' => __( 'Default', 'amrlms' ),
					],
					'settings'    => [
						[
							'id'                => 'amrlms_al30_course_expand_button_radius',
							'sanitize_callback' => 'sanitize_text_field',
							// Ensures a 0 isn't saved if the field is blank.
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-expand-button.al-button-alternate .al-icon, .single-amrlms-courses .amrlms-wrapper .al-expand-button.al-primary-background',
							'property'          => 'border-radius',
							'unit'              => 'px',
							'important'         => true,
							'default'           => '',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_course_content_header_background_color',
					'type'        => 'color',
					'label'       => __( 'Content Header Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_course_content_header_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-table-list-header.al-primary-background',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_course_content_header_text_color',
					'type'        => 'color',
					'label'       => __( 'Content Header Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_course_content_header_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-table-list-header.al-primary-background',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_lesson_complete_checkbox_background_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Lesson label.
						__( '%s Complete Checkbox Background Color', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_course_lesson_complete_checkbox_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status-icon.al-status-complete',
							'property'          => 'background-color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_lesson_complete_checkbox_text_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Lesson label.
						__( '%s Complete Checkbox Text Color', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_course_lesson_complete_checkbox_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status-icon.al-status-complete',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_lesson_progress_circle_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Lesson label.
						__( '%s In Progress Circle Color', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' )
					),
					'settings' => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_course_lesson_progress_circle_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status-in-progress',
							'property'          => 'border-left-color',
							'default'           => $this->colors['secondary'],
						],
						[
							'id'                => 'amrlms_al30_course_lesson_progress_circle_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status-in-progress',
							'property'          => 'border-top-color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_quiz_complete_icon_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Quiz label.
						__( '%s Complete Icon Color', 'amrlms' ),
						amrlms_get_custom_label( 'quiz' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_course_quiz_complete_icon_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status-icon.al-quiz-complete',
							'property'          => 'color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_course_quiz_incomplete_icon_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Quiz label.
						__( '%s Incomplete Icon Color', 'amrlms' ),
						amrlms_get_custom_label( 'quiz' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_course_quiz_incomplete_icon_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-courses .amrlms-wrapper .al-status-icon.al-quiz-incomplete',
							'property'          => 'color',
							'default'           => '#333333',
						],
					],
				],
			],
		];
	}

	/**
	 * Returns the Lesson Section Config.
	 *
	 * @since 4.15.0
	 *
	 * @return Section_Config Lesson Section Config.
	 */
	private function get_lesson_section_config(): array {
		return [
			'id'       => 'amrlms_al30_lesson_styles',
			'title'    => sprintf(
				// translators: placeholders: Lesson label.
				__( '%s Pages', 'amrlms' ),
				amrlms_get_custom_label( 'lesson' )
			),
			'controls' => [
				[
					'id'          => 'amrlms_al30_lesson_status_complete_background_color',
					'type'        => 'color',
					'label'       => __( 'Complete Status Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_lesson_status_complete_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-breadcrumbs .al-status.al-status-complete',
							'property'          => 'background-color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_status_complete_text_color',
					'type'        => 'color',
					'label'       => __( 'Complete Status Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_lesson_status_complete_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-breadcrumbs .al-status.al-status-complete',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_status_in_progress_background_color',
					'type'        => 'color',
					'label'       => __( 'In Progress Status Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_lesson_status_in_progress_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-breadcrumbs .al-status.al-status-progress',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_status_in_progress_text_color',
					'type'        => 'color',
					'label'       => __( 'In Progress Status Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_lesson_status_in_progress_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-breadcrumbs .al-status.al-status-progress',
							'property'          => 'color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => '#fff',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_content_header_background_color',
					'type'        => 'color',
					'label'       => __( 'Content Header Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_lesson_content_header_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-table-list-header.al-primary-background',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_content_header_text_color',
					'type'        => 'color',
					'label'       => __( 'Content Header Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_lesson_content_header_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-table-list-header.al-primary-background',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_lesson_quiz_complete_icon_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Quiz label.
						__( '%s Complete Icon Color', 'amrlms' ),
						amrlms_get_custom_label( 'quiz' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_lesson_quiz_complete_icon_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-lessons .amrlms-wrapper .al-status-icon.al-quiz-complete',
							'property'          => 'color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_lesson_quiz_incomplete_icon_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Quiz label.
						__( '%s Incomplete Icon Color', 'amrlms' ),
						amrlms_get_custom_label( 'quiz' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_lesson_quiz_incomplete_icon_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-lessons .amrlms-wrapper .al-status-icon.al-quiz-incomplete',
							'property'          => 'color',
							'default'           => '#333333',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_next_button_background_color',
					'type'        => 'color',
					'label'       => __( 'Next Button Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_lesson_next_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-content-action:last-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent):not([disabled])',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
							'supports'          => [
								'button-hover',
								'button-focus',
							],
							'transport'         => 'refresh', // Required due to the button-hover support.
						],
						[
							'id'                => 'amrlms_al30_lesson_next_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-content-action:last-child .al-button:focus:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'outline-color',
							'important'         => false,
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_next_button_text_color',
					'type'        => 'color',
					'label'       => __( 'Next Button Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_lesson_next_button_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-content-action:last-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_previous_button_background_color',
					'type'        => 'color',
					'label'       => __( 'Previous Button Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_lesson_previous_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-content-action:first-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent):not([disabled])',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
							'supports'          => [
								'button-hover',
								'button-focus',
							],
							'transport'         => 'refresh', // Required due to the button-hover support.
						],
						[
							'id'                => 'amrlms_al30_lesson_previous_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-content-action:first-child .al-button:focus:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'outline-color',
							'important'         => false,
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_previous_button_text_color',
					'type'        => 'color',
					'label'       => __( 'Previous Button Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_lesson_previous_button_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-content-action:first-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_lesson_content_action_button_radius',
					'type'        => 'number',
					'label'       => __( 'Content Action Button Border Radius', 'amrlms' ),
					'input_attrs' => [
						'min'         => 0,
						'max'         => 100,
						'step'        => 1,
						'placeholder' => __( 'Default', 'amrlms' ),
					],
					'settings'    => [
						[
							'id'                => 'amrlms_al30_lesson_content_action_button_radius',
							'sanitize_callback' => 'sanitize_text_field', // Ensures a 0 isn't saved if the field is blank.
							'selector'          => '.amrlms_post_amrlms-lessons .amrlms-wrapper .al-content-actions .al-content-action a, .amrlms_post_amrlms-lessons .amrlms-wrapper .al-content-actions .amrlms_mark_complete_button',
							'property'          => 'border-radius',
							'unit'              => 'px',
							'important'         => true,
						],
					],
				],
			],
		];
	}

	/**
	 * Returns the Topic Section Config.
	 *
	 * @since 4.15.0
	 *
	 * @return Section_Config Topic Section Config.
	 */
	private function get_topic_section_config(): array {
		return [
			'id'       => 'amrlms_al30_topic_styles',
			'title'    => sprintf(
				// translators: placeholders: Topic label.
				__( '%s Pages', 'amrlms' ),
				amrlms_get_custom_label( 'topic' )
			),
			'controls' => [
				[
					'id'          => 'amrlms_al30_topic_status_complete_background_color',
					'type'        => 'color',
					'label'       => __( 'Complete Status Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_topic_status_complete_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-breadcrumbs .al-status.al-status-complete',
							'property'          => 'background-color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_topic_status_complete_text_color',
					'type'        => 'color',
					'label'       => __( 'Complete Status Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_topic_status_complete_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-breadcrumbs .al-status.al-status-complete',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_topic_status_in_progress_background_color',
					'type'        => 'color',
					'label'       => __( 'In Progress Status Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_topic_status_in_progress_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-breadcrumbs .al-status.al-status-progress',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_topic_status_in_progress_text_color',
					'type'        => 'color',
					'label'       => __( 'In Progress Status Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_topic_status_in_progress_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-breadcrumbs .al-status.al-status-progress',
							'property'          => 'color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_topic_quiz_complete_icon_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Quiz label.
						__( '%s Complete Icon Color', 'amrlms' ),
						amrlms_get_custom_label( 'quiz' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_topic_quiz_complete_icon_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-topic .amrlms-wrapper .al-status-icon.al-quiz-complete',
							'property'          => 'color',
							'default'           => $this->colors['secondary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_topic_quiz_incomplete_icon_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Quiz label.
						__( '%s Incomplete Icon Color', 'amrlms' ),
						amrlms_get_custom_label( 'quiz' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_topic_quiz_incomplete_icon_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-topic .amrlms-wrapper .al-status-icon.al-quiz-incomplete',
							'property'          => 'color',
							'default'           => '#333333',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_topic_next_button_background_color',
					'type'        => 'color',
					'label'       => __( 'Next Button Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_topic_next_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-content-action:last-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent):not([disabled])',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
							'supports'          => [
								'button-hover',
								'button-focus',
							],
							'transport'         => 'refresh', // Required due to the button-hover support.
						],
						[
							'id'                => 'amrlms_al30_topic_next_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-content-action:last-child .al-button:focus:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'outline-color',
							'important'         => false,
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_topic_next_button_text_color',
					'type'        => 'color',
					'label'       => __( 'Next Button Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_topic_next_button_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-content-action:last-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_topic_previous_button_background_color',
					'type'        => 'color',
					'label'       => __( 'Previous Button Background Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_topic_previous_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-content-action:first-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent):not([disabled])',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
							'supports'          => [
								'button-hover',
								'button-focus',
							],
							'transport'         => 'refresh', // Required due to the button-hover support.
						],
						[
							'id'                => 'amrlms_al30_topic_previous_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-content-action:first-child .al-button:focus:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'outline-color',
							'important'         => false,
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'          => 'amrlms_al30_topic_previous_button_text_color',
					'type'        => 'color',
					'label'       => __( 'Previous Button Text Color', 'amrlms' ),
					'description' => __( 'This will override the setting under "Global Styles" if set.', 'amrlms' ),
					'settings'    => [
						[
							'id'                => 'amrlms_al30_topic_previous_button_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-content-action:first-child .al-button:not(.al-button-reverse):not(.amrlms-link-previous-incomplete):not(.al-button-transparent)',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'          => 'amrlms_al30_topic_content_action_button_radius',
					'type'        => 'number',
					'label'       => __( 'Content Action Button Border Radius', 'amrlms' ),
					'input_attrs' => [
						'min'         => 0,
						'max'         => 100,
						'step'        => 1,
						'placeholder' => __( 'Default', 'amrlms' ),
					],
					'settings'    => [
						[
							'id'                => 'amrlms_al30_topic_content_action_button_radius',
							'sanitize_callback' => 'sanitize_text_field', // Ensures a 0 isn't saved if the field is blank.
							'selector'          => '.amrlms_post_amrlms-topic .amrlms-wrapper .al-content-actions .al-content-action a, .amrlms_post_amrlms-topic .amrlms-wrapper .al-content-actions .amrlms_mark_complete_button',
							'property'          => 'border-radius',
							'unit'              => 'px',
							'important'         => true,
						],
					],
				],
			],
		];
	}

	/**
	 * Returns the Quiz Section Config.
	 *
	 * @since 4.15.0
	 *
	 * @return Section_Config Quiz Section Config.
	 */
	private function get_quiz_section_config(): array {
		return [
			'id'       => 'amrlms_al30_quiz_styles',
			'title'    => sprintf(
				// translators: placeholders: Quiz label.
				__( '%s Pages', 'amrlms' ),
				amrlms_get_custom_label( 'quiz' )
			),
			'controls' => [
				[
					'id'       => 'amrlms_al30_quiz_breadcrumbs_text_color',
					'type'     => 'color',
					'label'    => __( 'Breadcrumbs Link Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_quiz_breadcrumbs_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-quiz .amrlms-wrapper .al-breadcrumbs a',
							'property'          => 'color',
							'important'         => true,
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_quiz_start_button_background_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Quiz label.
						__( 'Start %s Button Background Color', 'amrlms' ),
						amrlms_get_custom_label( 'quiz' )
					),
					'settings' => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_quiz_start_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-quiz .amrlms-wrapper .wpProQuiz_content .wpProQuiz_button:not(.wpProQuiz_button_reShowQuestion):not([disabled])',
							'property'          => 'background-color',
							'important'         => true,
							'default'           => $this->colors['primary'],
							'supports'          => [
								'button-hover',
								'button-focus',
							],
							'transport'         => 'refresh', // Required due to the button-hover support.
						],
						[
							'id'                => 'amrlms_al30_quiz_start_button_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-quiz .amrlms-wrapper .wpProQuiz_content .wpProQuiz_button:focus:not(.wpProQuiz_button_reShowQuestion)',
							'property'          => 'outline-color',
							'important'         => false,
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_quiz_start_button_text_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Quiz label.
						__( 'Start %s Button Text Color', 'amrlms' ),
						amrlms_get_custom_label( 'quiz' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_quiz_start_button_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.single-amrlms-quiz .amrlms-wrapper .wpProQuiz_content .wpProQuiz_button:not(.wpProQuiz_button_reShowQuestion)',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
			],
		];
	}

	/**
	 * Returns the Navigation Panel Section Config.
	 *
	 * @since 4.15.0
	 *
	 * @return Section_Config Navigation Panel Section Config.
	 */
	private function get_navigation_panel_section_config(): array {
		return [
			'id'       => 'amrlms_al30_navigation_styles',
			'title'    => __( 'Focus Mode Navigation Panel', 'amrlms' ),
			'controls' => [
				[
					'id'       => 'amrlms_al30_navigation_panel_header_background_color',
					'type'     => 'color',
					'label'    => __( 'Header Background Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_navigation_panel_header_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => 'body .amrlms-wrapper .al-focus .al-focus-sidebar .al-course-navigation-heading, body .amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_navigation_panel_header_text_color',
					'type'     => 'color',
					'label'    => __( 'Header Text Color', 'amrlms' ),
					'settings' => [
						[
							'id'                => 'amrlms_al30_navigation_panel_header_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => 'body .amrlms-wrapper .al-focus .al-focus-sidebar .al-course-navigation-heading h3 a',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_navigation_panel_header_arrow_background_color',
					'type'     => 'color',
					'label'    => __( 'Header Arrow Icon Background Color', 'amrlms' ),
					'settings' => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_navigation_panel_header_arrow_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:not(:hover):not(:focus) .al-icon',
							'property'          => 'background-color',
							'default'           => $this->colors['primary'],
							'important'         => true, // Required due to other CSS in the plugin using !important.
						],
						[
							'id'                => 'amrlms_al30_navigation_panel_header_arrow_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:hover .al-icon, .amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:focus .al-icon',
							'property'          => 'border-color',
							'default'           => $this->colors['primary'],
						],
						[
							'id'                => 'amrlms_al30_navigation_panel_header_arrow_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:hover .al-icon, .amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:focus .al-icon',
							'property'          => 'color',
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_navigation_panel_header_arrow_text_text_color',
					'type'     => 'color',
					'label'    => __( 'Header Arrow Icon Text Color', 'amrlms' ),
					'settings' => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_navigation_panel_header_arrow_text_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:hover .al-icon, .amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:focus .al-icon',
							'property'          => 'background-color',
							'default'           => '#fff',
						],
						[
							'id'                => 'amrlms_al30_navigation_panel_header_arrow_text_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:not(:hover):not(:focus) .al-icon',
							'property'          => 'border-color',
							'default'           => '#fff',
						],
						[
							'id'                => 'amrlms_al30_navigation_panel_header_arrow_text_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger .al-icon',
							'property'          => 'color',
							'default'           => '#fff',
						],
						[
							'id'                => 'amrlms_al30_navigation_panel_header_arrow_text_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-focus .al-focus-sidebar .al-focus-sidebar-trigger:focus .al-icon',
							'property'          => 'outline-color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_navigation_panel_lesson_content_preview_arrow_background_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Lesson label.
						__( '%s Content Preview Arrow Background Color', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' )
					),
					'settings' => [
						/**
						 * This workaround allows us to set multiple CSS properties based on the
						 * same Setting via the Control.
						 *
						 * The IDs are intentionally the same to ensure we only create one theme_mod.
						 *
						 * The Customizer itself will ignore Settings with duplicate IDs but our CSS
						 * and JS code will not, which means it will properly assign the additional
						 * CSS Properties as defined by these configs.
						 */
						[
							'id'                => 'amrlms_al30_navigation_panel_lesson_content_preview_arrow_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => 'body .amrlms-wrapper .al-expand-button.al-button-alternate .al-icon',
							'property'          => 'background-color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
						[
							'id'                => 'amrlms_al30_navigation_panel_lesson_content_preview_arrow_background_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => 'body .amrlms-wrapper .al-expand-button.al-button-alternate:focus .al-icon',
							'property'          => 'outline-color',
							'important'         => false,
							'default'           => $this->colors['primary'],
						],

					],
				],
				[
					'id'       => 'amrlms_al30_navigation_panel_lesson_content_preview_arrow_text_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Lesson label.
						__( '%s Content Preview Arrow Text Color', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_navigation_panel_lesson_content_preview_arrow_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => 'body .amrlms-wrapper .al-expand-button.al-button-alternate .al-icon',
							'property'          => 'color',
							'default'           => '#fff',
						],
					],
				],
				[
					'id'       => 'amrlms_al30_navigation_panel_lesson_content_preview_text_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Lesson label.
						__( '%s Content Preview Text Color', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' )
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_navigation_panel_lesson_content_preview_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-expand-button.al-button-alternate .al-text',
							'property'          => 'color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
				[
					'id'       => 'amrlms_al30_navigation_panel_current_lesson_text_color',
					'type'     => 'color',
					'label'    => sprintf(
						// translators: placeholders: Lesson label.
						__( 'Current %s Text Color', 'amrlms' ),
						amrlms_get_custom_label( 'lesson' ),
					),
					'settings' => [
						[
							'id'                => 'amrlms_al30_navigation_panel_current_lesson_text_color',
							'sanitize_callback' => 'sanitize_hex_color',
							'selector'          => '.amrlms-wrapper .al-focus-sidebar .al-lesson-item.al-is-current-lesson .al-lesson-title',
							'property'          => 'color',
							'important'         => true, // Required due to other CSS in the plugin using !important.
							'default'           => $this->colors['primary'],
						],
					],
				],
			],
		];
	}
}
