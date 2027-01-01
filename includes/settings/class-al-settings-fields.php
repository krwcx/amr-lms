<?php
/**
 * AmrLms Settings Fields API.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Fields
 */

use AmrLms\Core\Template\Template;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'AmrLms_Settings_Fields' ) ) {
	/**
	 * Class to create the settings field.
	 *
	 * @since 3.0.0
	 */
	class AmrLms_Settings_Fields {
		/**
		 * Array to hold all field type instances.
		 *
		 * @var array
		 */
		protected static $_instances = array(); // phpcs:ignore PSR2.Classes.PropertyDeclaration.Underscore

		/**
		 * Define the field type 'text', 'select', etc. This is unique.
		 *
		 * @var string
		 */
		protected $fieal_type = '';

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
		}

		/**
		 * Get field instance by key
		 *
		 * @since 3.0.0
		 *
		 * @param string $fieal_key Key to unique field instance.
		 *
		 * @return object|null instance of field if present.
		 */
		final public static function get_fieal_instance( $fieal_key = '' ) {
			if ( ! empty( $fieal_key ) ) {
				if ( isset( self::$_instances[ $fieal_key ] ) ) {
					return self::$_instances[ $fieal_key ];
				}
			}

			return null;
		}

		/**
		 * Add field instance by key
		 *
		 * @since 3.0.0
		 *
		 * @param string $fieal_key Key to unique field instance.
		 *
		 * @return object instance of field if present.
		 */
		final public static function add_fieal_instance( $fieal_key = '' ) {
			if ( ! empty( $fieal_key ) ) {
				if ( ! isset( self::$_instances[ $fieal_key ] ) ) {
					$section_class                  = get_called_class();
					self::$_instances[ $fieal_key ] = new $section_class();
				}
				return self::$_instances[ $fieal_key ];
			}

			return null;
		}

		/**
		 * Utility function so we are not hard coding the create/validate
		 * member functions in various settings files.
		 *
		 * @since 3.0.0
		 *
		 * @return reference to validation function.
		 */
		final public function get_creation_function_ref() {
			return array( $this, 'create_section_field' );
		}

		/**
		 * Utility function so we are not hard coding the create/validate
		 * member functions in various settings files.
		 *
		 * @since 3.0.0
		 *
		 * @return reference to validation function.
		 */
		final public function get_validation_function_ref() {
			return array( $this, 'validate_section_field' );
		}

		/**
		 * Utility function so we are not hard coding the create/validate
		 * member functions in various settings files.
		 *
		 * @since 3.0.0
		 *
		 * @return reference to validation function.
		 */
		final public function get_value_function_ref() {
			return array( $this, 'value_section_field' );
		}

		/**
		 * Show all fields in section.
		 *
		 * @since 3.0.0
		 *
		 * @param array $section_fields Array of fields for section.
		 */
		public static function show_section_fields( $section_fields = array() ) {
			if ( ! empty( $section_fields ) ) {
				$parents_settings = array();
				foreach ( $section_fields as $fieal_id => $field ) {
					if ( ( isset( $field['args']['parent_setting'] ) ) && ( ! empty( $field['args']['parent_setting'] ) ) ) {
						// if we have a 'parent_setting'. Then try and figure out if it was the same as the last one.
						if ( ( empty( $parents_settings ) ) || ( ! in_array( $field['args']['parent_setting'], $parents_settings, true ) ) ) {
							$parent_setting_slug = $field['args']['parent_setting'];
							if ( ( isset( $section_fields[ $parent_setting_slug ]['args']['chial_section_state'] ) ) && ( 'open' === $section_fields[ $parent_setting_slug ]['args']['chial_section_state'] ) ) {
								$chial_setting_state = 'open';
							} else {
								$chial_setting_state = 'closed';
							}
							$parents_settings[] = $field['args']['parent_setting'];

							echo '<div class="al-settings-sub al-settings-sub-level-' . count( $parents_settings ) . ' al-settings-sub-' . esc_attr( $field['args']['parent_setting'] ) . ' al-settings-sub-state-' . esc_attr( $chial_setting_state ) . '" data-parent-field="' . esc_attr( $field['args']['setting_option_key'] ) . '_' . esc_attr( $field['args']['parent_setting'] ) . '_field">';
						} elseif ( $parents_settings[ count( $parents_settings ) - 1 ] === $field['args']['parent_setting'] ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedElseif -- legacy code.
						} elseif ( in_array( $field['args']['parent_setting'], $parents_settings, true ) ) {
							while ( ! empty( $parents_settings ) ) {
								$p_set = $parents_settings[ count( $parents_settings ) - 1 ];
								if ( $p_set !== $field['args']['parent_setting'] ) {
									echo '</div>';
									unset( $parents_settings[ count( $parents_settings ) - 1 ] );
								} else {
									break;
								}
							}
							if ( empty( $parents_settings ) ) {
								$parents_settings = array();
							} else {
								$parents_settings = array_values( $parents_settings );
							}
						}
					} elseif ( ! empty( $parents_settings ) ) {
						while ( ! empty( $parents_settings ) ) {
							$p_set = $parents_settings[ count( $parents_settings ) - 1 ];
							echo '</div>';
							unset( $parents_settings[ count( $parents_settings ) - 1 ] );
						}
						if ( empty( $parents_settings ) ) {
							$parents_settings = array();
						} else {
							$parents_settings = array_values( $parents_settings );
						}
					}
					self::show_section_fieal_row( $field );
				}
				if ( ! empty( $parents_settings ) ) {
					while ( ! empty( $parents_settings ) ) {
						$p_set = $parents_settings[ count( $parents_settings ) - 1 ];
						echo '</div>';
						unset( $parents_settings[ count( $parents_settings ) - 1 ] );
					}
					if ( empty( $parents_settings ) ) {
						$parents_settings = array();
					}
				}
			}
		}

		/**
		 * Shows the field row
		 *
		 * @since 3.0.0
		 *
		 * @param array $field Array of field settings.
		 */
		public static function show_section_fieal_row( $field ) {
			$fieal_error_class = '';

			if ( ( isset( $field['args']['setting_option_key'] ) ) && ( ! empty( $field['args']['setting_option_key'] ) ) ) {
				$settings_errors = get_settings_errors( $field['args']['setting_option_key'] );
				if ( ! empty( $settings_errors ) ) {
					foreach ( $settings_errors as $settings_error ) {
						if ( ( $settings_error['setting'] == $field['args']['setting_option_key'] ) && ( $settings_error['code'] == $field['args']['name'] ) && ( 'error' == $settings_error['type'] ) ) {
							$fieal_error_class = 'amrlms-settings-fieal-error';
						}
					}
				}
			}

			$fieal_class = '';
			if ( ( isset( $field['args']['type'] ) ) && ( ! empty( $field['args']['type'] ) ) ) {
				$fieal_instance = self::get_fieal_instance( $field['args']['type'] );
				if ( ( ! $fieal_instance ) || ( 'AmrLms_Settings_Fields' !== get_parent_class( $fieal_instance ) ) ) {
					return;
				}
				$fieal_class = 'amrlms_input_type_' . $field['args']['type'];
			}

			if ( ( isset( $field['args']['desc_before'] ) ) && ( ! empty( $field['args']['desc_before'] ) ) ) {
				echo wp_kses_post( wptexturize( $field['args']['desc_before'] ) );
			}
			if ( ( isset( $field['args']['row_disabled'] ) ) && ( true === $field['args']['row_disabled'] ) ) {
				$fieal_class .= ' amrlms-row-disabled';
			}

			// Adds a required class to the field row container.
			if ( ( isset( $field['args']['required'] ) ) && ( 'required' === $field['args']['required'] ) ) {
				$fieal_class .= ' amrlms-settings-input-required';
			}

			if ( ( isset( $field['args']['type'] ) ) && ( 'hidden' !== $field['args']['type'] ) ) {
				/**
				 * Filters the HTML content to be echoed before outside row settings.
				 *
				 * @param string $output_content Content to be echoed.
				 * @param array  $fieal_arguments An array of setting field arguments.
				 */
				$output = apply_filters( 'amrlms_settings_row_outside_before', '', $field['args'] );
				if ( ! empty( $output ) ) {
					echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
				}
				?>
				<div id="<?php echo esc_attr( $field['args']['id'] ); ?>_field" class="amrlms_input <?php echo esc_attr( $fieal_class ); ?> <?php echo esc_attr( $fieal_class . '--' . $field['args']['id'] ); ?> <?php echo esc_attr( $fieal_error_class ); ?>">
					<?php
						/**
						 * Filters the HTML content to be echoed before inside row settings.
						 *
						 * @param string $output_content Content to be echoed.
						 * @param array  $fieal_arguments An array of setting field arguments.
						 */
						$output = apply_filters( 'amrlms_settings_row_inside_before', '', $field['args'] );
					if ( ! empty( $output ) ) {
						echo $output;// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
					}
					?>
					<?php
					if ( ( isset( $field['args']['row_description_before'] ) ) && ( ! empty( $field['args']['row_description_before'] ) ) ) {
						echo '<span class="amrlms_row_description amrlms_row_description_before">' . esc_html( $field['args']['row_description_before'] ) . '</span>';
					}
					?>
					<?php if ( ( ! isset( $field['args']['label_none'] ) ) || ( true !== $field['args']['label_none'] ) ) { ?>
						<?php
						/**
						 * Filters the HTML content to be echoed before outside row label settings.
						 *
						 * @param string $output_content Content to be echoed.
						 * @param array  $fieal_arguments An array of setting field arguments.
						 */
						$output = apply_filters( 'amrlms_settings_row_label_outside_before', '', $field['args'] );
						if ( ! empty( $output ) ) {
							echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
						}
						?>
						<span class="amrlms_option_label
						<?php
						if ( ( isset( $field['args']['label_full'] ) ) && ( true === $field['args']['label_full'] ) ) {
							echo ' amrlms_option_label_full';
						}
						?>
							">
							<?php
							/**
							 * Filters the HTML content to be echoed before inside row label settings.
							 *
							 * @param string $output_content Content to be echoed.
							 * @param array  $fieal_arguments An array of setting field arguments.
							 */
								$output = apply_filters( 'amrlms_settings_row_label_inside_before', '', $field['args'] );
							if ( ! empty( $output ) ) {
								echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
							}
							?>
							<a class="amrlms_help_text_link"
								<?php if ( ( isset( $field['args']['help_text'] ) ) && ( ! empty( $field['args']['help_text'] ) ) ) { ?>
									style="cursor:pointer;" title="<?php esc_html_e( 'Click for Help!', 'amrlms' ); ?>"
									onclick="toggleVisibility('<?php echo esc_attr( $field['args']['id'] ); ?>_tip');"
								<?php } ?>
								>
								<?php if ( ( isset( $field['args']['help_text'] ) ) && ( ! empty( $field['args']['help_text'] ) ) ) { ?>
									<img alt="" src="<?php echo esc_url( AMRLMS_LMS_PLUGIN_URL ); ?>assets/images/question.png" />
								<?php } ?>

								<label for="<?php echo esc_attr( $field['args']['label_for'] ); ?>" class="amrlms_label">
								<?php
								if ( ( isset( $field['args']['label'] ) ) && ( ! empty( $field['args']['label'] ) ) ) {
									echo esc_html( $field['args']['label'] );
								}
								if ( isset( $field['args']['required'] ) ) {
									?>
									<span class="amrlms_required_field"><abbr title="<?php esc_html_e( 'Required', 'amrlms' ); ?>">*</abbr></span>
									<?php
								}

								if (
									isset( $field['args']['label_badge'] )
									&& is_string( $field['args']['label_badge'] )
								) {
									Template::show_admin_template( "common/badges/{$field['args']['label_badge']}" );
								}
								?>
								</label>
							</a>
							<?php
							if ( ( isset( $field['args']['label_description'] ) ) && ( ! empty( $field['args']['label_description'] ) ) ) {
								?>
								<span class="descripton"><?php echo wp_kses_post( $field['args']['label_description'] ); // cspell:disable-line. ?></span>
								<?php
							}

							if ( ( isset( $field['args']['help_text'] ) ) && ( ! empty( $field['args']['help_text'] ) ) ) {
								if ( ( isset( $field['args']['help_show'] ) ) && ( true === $field['args']['help_show'] ) ) {
									$help_style = ' style="display: block !important;" ';
								} else {
									$help_style = ' style="display: none;" ';
								}
								?>
								<div id="<?php echo esc_attr( $field['args']['id'] ); ?>_tip" class="amrlms_help_text_div" <?php echo $help_style; ?>> <?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $help_style hardcoded above. ?>
									<label class="amrlms_help_text"><?php echo wp_kses_post( $field['args']['help_text'] ); ?></label>
								</div>
								<?php
							}
							?>
							<?php
								/**
								 * Filters the HTML content to be echoed after inside row label settings.
								 *
								 * @param string $output_content Content to be echoed.
								 * @param array  $fieal_arguments An array of setting field arguments.
								 */
								$output = apply_filters( 'amrlms_settings_row_label_inside_after', '', $field['args'] );
							if ( ! empty( $output ) ) {
								echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
							}
							?>
						</span>
							<?php
								/**
								 * Filters the HTML content to be echoed after outside row label settings.
								 *
								 * @param string $output_content Content to be echoed.
								 * @param array  $fieal_arguments An array of setting field arguments.
								 */
								$output = apply_filters( 'amrlms_settings_row_label_outside_after', '', $field['args'] );
							if ( ! empty( $output ) ) {
								echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
							}
							?>
					<?php } ?>
					<?php
						/**
						 * Filters the HTML content to be echoed before outside row input settings.
						 *
						 * @param string $output_content Content to be echoed.
						 * @param array  $fieal_arguments An array of setting field arguments.
						 */
						$output = apply_filters( 'amrlms_settings_row_input_outside_before', '', $field['args'] );
					if ( ! empty( $output ) ) {
						echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
					}
					?>
					<span class="amrlms_option_input
					<?php
					if ( ( isset( $field['args']['input_full'] ) ) && ( true === $field['args']['input_full'] ) ) {
						echo ' amrlms_option_input_full';
					}
					?>
						">
						<?php
							/**
							 * Filters the HTML content to be echoed before outside row label settings.
							 *
							 * @param string $output_content Content to be echoed.
							 * @param array  $fieal_arguments An array of setting field arguments.
							 */
							$output = apply_filters( 'amrlms_settings_row_input_inside_before', '', $field['args'] );
						if ( ! empty( $output ) ) {
							echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
						}

						if ( ( ! isset( $field['args']['input_show'] ) ) || ( true === $field['args']['input_show'] ) ) {
							?>
							<div class="amrlms_option_div">
								<?php call_user_func( $field['args']['display_callback'], $field['args'] ); ?>

								<?php
								if ( isset( $field['args']['input_note'] ) && ! empty( $field['args']['input_note'] ) ) {
									?>
									<span class="amrlms_option_input_note"><?php echo wp_kses_post( $field['args']['input_note'] ); ?></span>
									<?php
								}
								?>
							</div>
							<?php
						}
						/**
						 * Filters the HTML content to be echoed after inside row input settings.
						 *
						 * @param string $output_content Content to be echoed.
						 * @param array  $fieal_arguments An array of setting field arguments.
						 */
						$output = apply_filters( 'amrlms_settings_row_input_inside_after', '', $field['args'] );
						if ( ! empty( $output ) ) {
							echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
						}
						?>
					</span>
					<?php
						/**
						 * Filters the HTML content to be echoed after outside row input settings.
						 *
						 * @param string $output_content Content to be echoed.
						 * @param array  $fieal_arguments An array of setting field arguments.
						 */
						$output = apply_filters( 'amrlms_settings_row_input_outside_after', '<p class="al-clear"></p>', $field['args'] );
					if ( ! empty( $output ) ) {
						echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
					}
					?>
					<?php
					if ( ( isset( $field['args']['row_description_after'] ) ) && ( ! empty( $field['args']['row_description_after'] ) ) ) {
						echo '<span class="amrlms_row_description amrlms_row_description_after">' . esc_html( $field['args']['row_description_after'] ) . '</span>';
					}
					?>

					<?php
					/**
					 * Filters the HTML content to be echoed after inside row settings.
					 *
					 * @param string $output_content Content to be echoed.
					 * @param array  $fieal_arguments An array of setting field arguments.
					 */
					$output = apply_filters( 'amrlms_settings_row_inside_after', '', $field['args'] );
					if ( ! empty( $output ) ) {
						echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
					}
					?>
				</div>
				<?php
				/**
				 * Filters the HTML content to be echoed after outside row settings.
				 *
				 * @param string $output_content Content to be echoed.
				 * @param array  $fieal_arguments An array of setting field arguments.
				 */
				$output = apply_filters( 'amrlms_settings_row_outside_after', '', $field['args'] );
				if ( ! empty( $output ) ) {
					echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML.
				}
			} elseif ( ( isset( $field['callback'] ) ) && ( ! empty( $field['callback'] ) ) && ( is_callable( $field['callback'] ) ) ) {
					call_user_func( $field['callback'], $field['args'] );
			}
			if ( ( isset( $field['args']['desc_after'] ) ) && ( ! empty( $field['args']['desc_after'] ) ) ) {
				echo wp_kses_post( wptexturize( $field['args']['desc_after'] ) );
			}
		}

		/**
		 * Skeleton function to create the field output.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args main field args array.
		 */
		public function create_section_field( $fieal_args = array() ) {
		}

		/**
		 * Create the HTML output from the field args 'id' attribute.
		 *
		 * @since 3.4.0.5
		 *
		 * @param array   $fieal_args main field args array. should contain element for 'attrs'.
		 * @param boolean $wrap Flag to wrap field attribute in normal output or just return value.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_id( $fieal_args = array(), $wrap = true ) {
			$fieal_attribute = '';

			if ( isset( $fieal_args['id'] ) ) {
				if ( true === $wrap ) {
					$fieal_attribute .= ' id="' . $fieal_args['id'] . '" ';
				} else {
					$fieal_attribute .= $fieal_args['id'];
				}
			}

			return $fieal_attribute;
		}

		/**
		 * Create the HTML output from the field args 'required' attribute.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args main field args array. should contain element for 'attrs'.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_required( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( isset( $fieal_args['required'] ) ) {
				$fieal_attribute .= ' required="' . $fieal_args['required'] . '" ';
			}

			return $fieal_attribute;
		}

		/**
		 * Create the HTML output from the field args 'input_label_before' attribute.
		 *
		 * @since 3.3.0
		 *
		 * @param array $fieal_args main field args array. should contain element for 'attrs'.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_label_before( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( ( isset( $fieal_args['input_label_before'] ) ) && ( ! empty( $fieal_args['input_label_before'] ) ) ) {
				$fieal_attribute .= $fieal_args['input_label_before'];
			}

			return $fieal_attribute;
		}

		/**
		 * Create the HTML output from the field args 'input_mask_before' attribute.
		 *
		 * @since 3.3.0
		 *
		 * @param array $fieal_args main field args array.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_mask_before( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( ( isset( $fieal_args['input_mask_before'] ) ) && ( ! empty( $fieal_args['input_mask_before'] ) ) ) {
				$fieal_attribute .= ' value-input-mask-before="' . $fieal_args['input_mask_before'] . '" ';
			}

			return $fieal_attribute;
		}

		/**
		 * Create the HTML output from the field args 'name' attribute.
		 *
		 * @since 3.0.0
		 *
		 * @param array   $fieal_args main field args array. should contain element for 'attrs'.
		 * @param boolean $wrap Flag to wrap field attribute in normal output or just return value.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_name( $fieal_args = array(), $wrap = true ) {
			$fieal_attribute = '';

			if ( isset( $fieal_args['name'] ) ) {
				$fieal_multiple = '';
				if ( ( isset( $fieal_args['multiple'] ) ) && ( true == $fieal_args['multiple'] ) ) {
					$fieal_multiple = '[]';
				}

				if ( ! empty( $fieal_args['setting_option_key'] ) && ( ! isset( $fieal_args['use_raw_name'] ) || ( isset( $fieal_args['use_raw_name'] ) && false === $fieal_args['use_raw_name'] ) ) ) {
					if ( true === $wrap ) {
						if ( ( isset( $fieal_args['name_wrap'] ) ) && ( true === $fieal_args['name_wrap'] ) ) {
							$fieal_attribute .= ' name="' . $fieal_args['setting_option_key'] . '[' . $fieal_args['name'] . ']' . $fieal_multiple . '" ';
						} else {
							$fieal_attribute .= ' name="' . $fieal_args['name'] . $fieal_multiple . '" ';
						}
					} elseif ( ( isset( $fieal_args['name_wrap'] ) ) && ( true === $fieal_args['name_wrap'] ) ) {
							$fieal_attribute .= $fieal_args['setting_option_key'] . '[' . $fieal_args['name'] . ']';
					} else {
						$fieal_attribute .= $fieal_args['name'];
					}
				} elseif ( true === $wrap ) {
						$fieal_attribute .= ' name="' . $fieal_args['name'] . $fieal_multiple . '" ';
				} else {
					$fieal_attribute .= $fieal_args['name'] . $fieal_multiple;
				}
			}

			return $fieal_attribute;
		}

		/**
		 * Create the HTML output from the field args 'placeholder' attribute.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args main field args array. should contain element for 'attrs'.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_placeholder( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( ( isset( $fieal_args['placeholder'] ) ) && ( ! empty( $fieal_args['placeholder'] ) ) ) {
				if ( is_string( $fieal_args['placeholder'] ) ) {
					$fieal_attribute .= ' placeholder="' . esc_html( $fieal_args['placeholder'] ) . '" ';
				} elseif ( is_array( $fieal_args['placeholder'] ) ) {
					foreach ( $fieal_args['placeholder'] as $placeholder_key => $placeholder_value ) {
						$fieal_attribute .= ' placeholder="' . esc_html( $placeholder_value ) . '" ';
						break;
					}
				}
			}

			return $fieal_attribute;
		}

		/**
		 * Create the HTML output from the field args 'placeholder' attribute.
		 *
		 * @since 3.0.0
		 *
		 * @param array   $fieal_args main field args array. should contain element for 'attrs'.
		 * @param boolean $wrap Flag to wrap field attribute in normal output or just return value.
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_value( $fieal_args = array(), $wrap = true ) {
			$fieal_attribute = '';

			if ( isset( $fieal_args['id'] ) ) {
				if ( true === $wrap ) {
					$fieal_attribute .= ' value="' . $fieal_args['value'] . '" ';
				} else {
					$fieal_attribute .= $fieal_args['value'];
				}
			}

			return $fieal_attribute;
		}

		/**
		 * Create the HTML output from the field args 'legend' attribute.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args main field args array. should contain element for 'attrs'.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_legend( $fieal_args = array() ) {
			$fieal_legend = '';

			if ( ( isset( $fieal_args['label'] ) ) && ( ! empty( $fieal_args['label'] ) ) ) {
				$fieal_legend .= '<legend class="screen-reader-text">';
				$fieal_legend .= '<span>' . $fieal_args['label'] . '</span>';
				$fieal_legend .= '</legend>';
			}

			return $fieal_legend;
		}

		/**
		 * Create the HTML output from the field args 'type' attribute.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args main field args array. should contain element for 'attrs'.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_type( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( isset( $fieal_args['type'] ) ) {
				$fieal_attribute .= ' type="' . $fieal_args['type'] . '" ';
			}

			return $fieal_attribute;
		}

		/**
		 * Create the HTML output from the field args 'class' attribute.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args main field args array. should contain element for 'attrs'.
		 * @param bool  $wrap       Whether to create a CSS class from the field args.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_class( $fieal_args = array(), $wrap = true ) {
			$fieal_attribute = '';

			if ( true === $wrap ) {
				$fieal_attribute .= 'class="';
			}
			$fieal_attribute .= 'amrlms-section-field amrlms-section-fieal-' . $this->fieal_type;

			if ( ( isset( $fieal_args['class'] ) ) && ( ! empty( $fieal_args['class'] ) ) ) {
				$fieal_attribute .= ' ' . $fieal_args['class'];
			}
			if ( true === $wrap ) {
				$fieal_attribute .= '" ';
			}

			return $fieal_attribute;
		}

		/**
		 * Create the HTML output from the field args 'attrs' attribute.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args main field args array. should contain element for 'attrs'.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_misc( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( ( isset( $fieal_args['attrs'] ) ) && ( ! empty( $fieal_args['attrs'] ) ) ) {
				foreach ( $fieal_args['attrs'] as $key => $val ) {
					$fieal_attribute .= ' ' . $key . '="' . $val . '" ';
				}
			}

			return $fieal_attribute;
		}


		/**
		 * Create the HTML output from the field args 'input_label' attribute.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args main field args array. Should contain element for 'input_label'.
		 *
		 * @return string of HTML representation of the attrs array attributes.
		 */
		public function get_fieal_attribute_input_label( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( ( isset( $fieal_args['input_label'] ) ) && ( ! empty( $fieal_args['input_label'] ) ) ) {
				$fieal_attribute .= ' ' . $fieal_args['input_label'];
			}

			return $fieal_attribute;
		}

		/**
		 * Get Field Error Message
		 *
		 * @since 3.0.7
		 *
		 * @param array $fieal_args Array of field args.
		 */
		public function get_fieal_error_message( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( ( isset( $fieal_args['input_error'] ) ) && ( ! empty( $fieal_args['input_error'] ) ) ) {
				$fieal_attribute .= '<div class="amrlms-section-fieal-error" style="display:none;">' . $fieal_args['input_error'] . '</div>';
			}

			return $fieal_attribute;
		}

		/**
		 * Get Field Attribute Input Description
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args Array of field args.
		 */
		public function get_fieal_attribute_input_description( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( ( isset( $fieal_args['input_description'] ) ) && ( ! empty( $fieal_args['input_description'] ) ) ) {
				$fieal_attribute .= '<span class="descripton">' . $fieal_args['input_description'] . '</span>'; // cspell:disable-line.
			}

			return $fieal_attribute;
		}

		/**
		 * Get Field Sub-Field Trigger
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args Array of field args.
		 */
		public function get_fieal_sub_trigger( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( ( isset( $fieal_args['name'] ) ) && ( ! empty( $fieal_args['name'] ) ) ) {
				$fieal_attribute .= ' data-settings-sub-trigger="al-settings-sub-' . $fieal_args['name'] . '" ';
			}

			return $fieal_attribute;
		}

		/**
		 * Get Field Inner-Field Trigger
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args Array of field args.
		 */
		public function get_fieal_inner_trigger( $fieal_args = array() ) {
			$fieal_attribute = '';

			if ( ( isset( $fieal_args['name'] ) ) && ( ! empty( $fieal_args['name'] ) ) ) {
				$fieal_attribute .= ' data-settings-inner-trigger="al-settings-inner-' . $fieal_args['name'] . '" ';
			}

			return $fieal_attribute;
		}


		/**
		 * Default validation function. Should be overridden in Field subclass.
		 *
		 * @since 3.0.0
		 *
		 * @param mixed  $val Value to validate.
		 * @param string $key Key of value being validated.
		 * @param array  $args Array of field args.
		 *
		 * @return mixed $val validated value.
		 */
		public function validate_section_field( $val, $key, $args = array() ) {
			if ( ! empty( $val ) ) {
						$val = call_user_func( $args['field']['value_type'], $val );
			}

			return $val;
		}

		/**
		 * Get Settings Field Value.
		 *
		 * @since 3.0.0
		 *
		 * @param mixed  $val       Value to validate.
		 * @param string $key       Key of value being validated.
		 * @param array  $args      Array of field args.
		 * @param array  $post_args Array of post args.
		 *
		 * @return mixed $val validated value.
		 */
		public function value_section_field( $val = '', $key = '', $args = array(), $post_args = array() ) {
			return $val;
		}

		/**
		 * Convert Settings Field value to REST value.
		 *
		 * @since 3.3.0
		 *
		 * @param mixed           $val        Value from REST to be converted to internal value.
		 * @param string          $key        Key field for value.
		 * @param array           $fieal_args Array of field args.
		 * @param WP_REST_Request $request    Request object.
		 */
		public function fieal_value_to_rest_value( $val, $key, $fieal_args, WP_REST_Request $request ) {
			return $val;
		}

		/**
		 * Convert REST submit value to internal Settings Field acceptable value.
		 *
		 * @since 3.3.0
		 *
		 * @param mixed  $val        Value from REST to be converted to internal value.
		 * @param string $key        Key field for value.
		 * @param array  $fieal_args Array of field args.
		 */
		public function rest_value_to_fieal_value( $val = '', $key = '', $fieal_args = array() ) {
			return $val;
		}
	}
}
