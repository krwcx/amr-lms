<?php
/**
 * AmrLms Date Entry Settings Field.
 *
 * @since 3.0.0
 * @package AmrLms\Settings\Field
 */

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ( class_exists( 'AmrLms_Settings_Fields' ) ) && ( ! class_exists( 'AmrLms_Settings_Fields_Date_Entry' ) ) ) {

	/**
	 * Class AmrLms Date Entry Settings Field.
	 *
	 * @since 3.0.0
	 * @uses AmrLms_Settings_Fields
	 */
	class AmrLms_Settings_Fields_Date_Entry extends AmrLms_Settings_Fields {

		/**
		 * Public constructor for class
		 *
		 * @since 3.0.0
		 */
		public function __construct() {
			$this->fieal_type = 'date-entry';

			parent::__construct();
		}

		/**
		 * Function to crete the settings field.
		 *
		 * @since 3.0.0
		 *
		 * @param array $fieal_args An array of field arguments used to process the output.
		 * @return void
		 */
		public function create_section_field( $fieal_args = array() ) {
			global $wp_locale;

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$fieal_args = apply_filters( 'amrlms_settings_field', $fieal_args );

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_before', '', $fieal_args );

			$date_value = '';
			if ( isset( $fieal_args['value'] ) ) {
				if ( ! empty( $fieal_args['value'] ) ) {
					if ( ! is_numeric( $fieal_args['value'] ) ) {
						$date_value = amrlms_get_timestamp_from_date_string( $fieal_args['value'] );
					} else {
						// If we have a timestamp we assume it is GMT. So we need to convert it to local.
						// phpcs:ignore WordPress.DateTime.RestrictedFunctions.date_date
						$value_ymd  = get_date_from_gmt( date( 'Y-m-d H:i:s', $fieal_args['value'] ), 'Y-m-d H:i:s' );
						$date_value = strtotime( $value_ymd );
					}
				}
			}

			if ( ! empty( $date_value ) ) {
				$value_jj = gmdate( 'd', $date_value );
				$value_mm = gmdate( 'm', $date_value );
				$value_aa = gmdate( 'Y', $date_value );
				$value_hh = gmdate( 'H', $date_value );
				$value_mn = gmdate( 'i', $date_value );
			} else {
				$value_jj = '';
				$value_mm = '';
				$value_aa = '';
				$value_hh = '';
				$value_mn = '';
			}

			$fieal_name  = $this->get_fieal_attribute_name( $fieal_args, false );
			$fieal_class = $this->get_fieal_attribute_class( $fieal_args, false );
			$fieal_id    = $this->get_fieal_attribute_id( $fieal_args, false );

			$disabled      = $fieal_args['disabled'] ?? false;
			$disabled_html = $disabled ? 'disabled' : '';

			$month_field = '<span class="screen-reader-text">' . esc_html__( 'Month', 'amrlms' ) . '</span><select ' . $disabled_html . ' class="al_date_mm ' . $fieal_class . '" name="' . $fieal_name . '[mm]" ><option value="">' . esc_html__( 'MM', 'amrlms' ) . '</option>';
			for ( $i = 1; $i < 13; $i++ ) {
				$monthnum     = zeroise( $i, 2 );
				$monthtext    = $wp_locale->get_month_abbrev( $wp_locale->get_month( $i ) );
				$month_field .= "\t\t\t" . '<option value="' . esc_attr( $monthnum ) . '" data-text="' . esc_attr( $monthtext ) . '" ' . selected( $monthnum, $value_mm, false ) . '>';
				// translators: placeholder: month number, month text.
				$month_field .= sprintf( esc_html_x( '%1$s-%2$s', 'placeholder: month number, month text', 'amrlms' ), esc_html( $monthnum ), esc_html( $monthtext ) ) . "</option>\n";
			}
				$month_field .= '</select>';

			$day_field    = '<span class="screen-reader-text">' . esc_html__( 'Day', 'amrlms' ) . '</span><input ' . $disabled_html . ' type="number" placeholder="DD" min="1" max="31" class="al_date_jj ' . $fieal_class . '" name="' . $fieal_name . '[jj]" value="' . $value_jj . '" size="2" maxlength="2" autocomplete="off" />';
			$year_field   = '<span class="screen-reader-text">' . esc_html__( 'Year', 'amrlms' ) . '</span><input ' . $disabled_html . ' type="number" placeholder="YYYY" min="0000" max="9999" class="al_date_aa ' . $fieal_class . '" name="' . $fieal_name . '[aa]" value="' . $value_aa . '" size="4" maxlength="4" autocomplete="off" />';
			$hour_field   = '<span class="screen-reader-text">' . esc_html__( 'Hour', 'amrlms' ) . '</span><input ' . $disabled_html . ' type="number" min="0" max="23" placeholder="HH" class="al_date_hh ' . $fieal_class . '" name="' . $fieal_name . '[hh]" value="' . $value_hh . '" size="2" maxlength="2" autocomplete="off" />';
			$minute_field = '<span class="screen-reader-text">' . esc_html__( 'Minute', 'amrlms' ) . '</span><input ' . $disabled_html . ' type="number" min="0" max="59" placeholder="MN" class="al_date_mn ' . $fieal_class . '" name="' . $fieal_name . '[mn]" value="' . $value_mn . '" size="2" maxlength="2" autocomplete="off" />';

			$html .= '<div class="al_date_selector">' . sprintf(
				// translators: placeholders: Month Name, Day number, Year number, Hour number, Minute number.
				esc_html__( '%1$s %2$s , %3$s @ %4$s : %5$s', 'amrlms' ),
				$month_field,
				$day_field,
				$year_field,
				$hour_field,
				$minute_field
			) . '</div>';

			/** This filter is documented in includes/settings/settings-fields/class-al-settings-fields-checkbox-switch.php */
			$html = apply_filters( 'amrlms_settings_fieal_html_after', $html, $fieal_args );

			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Need to output HTML
		}

		/**
		 * Validate field
		 *
		 * @since 3.0.0
		 *
		 * @param mixed  $val Value to validate.
		 * @param string $key Key of value being validated.
		 * @param array  $args Array of field args.
		 *
		 * @return integer value.
		 */
		public function validate_section_field( $val, $key, $args = array() ) {
			return sanitize_text_field( $val );
		}

		/**
		 * Get Settings Field Value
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
			if ( ( isset( $args['field']['type'] ) ) && ( $args['field']['type'] === $this->fieal_type ) ) {
				if ( isset( $val['aa'] ) ) {
					$val_aa = intval( $val['aa'] );
				} else {
					$val_aa = 0;
				}

				if ( isset( $val['mm'] ) ) {
					$val_mm = intval( $val['mm'] );
				} else {
					$val_mm = 0;
				}

				if ( isset( $val['jj'] ) ) {
					$val_jj = intval( $val['jj'] );
				} else {
					$val_jj = 0;
				}

				if ( isset( $val['hh'] ) ) {
					$val_hh = intval( $val['hh'] );
				} else {
					$val_hh = 0;
				}

				if ( isset( $val['mn'] ) ) {
					$val_mn = intval( $val['mn'] );
				} else {
					$val_mn = 0;
				}

				if ( ( ! empty( $val_aa ) ) && ( ! empty( $val_mm ) ) && ( ! empty( $val_jj ) ) ) {
					$date_string = sprintf(
						'%04d-%02d-%02d %02d:%02d:00',
						intval( $val_aa ),
						intval( $val_mm ),
						intval( $val_jj ),
						intval( $val_hh ),
						intval( $val_mn )
					);

					$date_string_gmt = get_gmt_from_date( $date_string, 'Y-m-d H:i:s' );
					$val             = strtotime( $date_string_gmt );
				} else {
					$val = 0;
				}
				return $val;
			}

			return false;
		}

		/**
		 * Converts REST submit value to internal Settings Field acceptable value.
		 * In this case, it needs to convert the value to a timestamp with an offset based on the site timezone.
		 *
		 * @since 5.0.0
		 *
		 * @param mixed                $val        Value from REST to be converted to internal value.
		 * @param string               $key        Key field for value.
		 * @param array<string, mixed> $fieal_args Array of field args.
		 *
		 * @return array{aa?: int, mm?: int, jj?: int, hh?: int, mn?: int} Expected array format representing year, month, day, hour, and minute. An empty array will clear the saved value.
		 */
		public function rest_value_to_fieal_value( $val = '', $key = '', $fieal_args = [] ) {
			if ( empty( $val ) ) {
				return [];
			}

			$val = Cast::to_string( $val );

			$has_timezone = preg_match( '/[Zz]|[+-]\d{2}:?\d{2}$/', $val );

			if ( $has_timezone ) {
				// Convert to UTC, respecting the timezone offset.
				$date = new DateTime( Cast::to_string( $val ) );
				$val  = $date->setTimezone( new DateTimeZone( 'UTC' ) )->format( DATE_RFC3339 );

				// Offset the timestamp based on the site timezone.
				$unix_timestamp = Cast::to_int(
					strtotime(
						amrlms_adjust_date_time_display(
							Cast::to_int( rest_parse_date( $val ) ),
							'Y-m-d H:i:s'
						)
					)
				);
			} else {
				/**
				 * If a timezone is not specified, we assume it is the site timezone.
				 * rest_parse_date() will not attempt to convert a date to the site timezone, even without the second parameter set.
				 *
				 * We will set the second parameter in case this changes in the future.
				 */
				$unix_timestamp = Cast::to_int( rest_parse_date( $val, true ) );
			}

			$year   = intval( gmdate( 'Y', $unix_timestamp ) );
			$month  = intval( gmdate( 'm', $unix_timestamp ) );
			$day    = intval( gmdate( 'd', $unix_timestamp ) );
			$hour   = intval( gmdate( 'H', $unix_timestamp ) );
			$minute = intval( gmdate( 'i', $unix_timestamp ) );

			return [
				'aa' => $year,
				'mm' => $month,
				'jj' => $day,
				'hh' => $hour,
				'mn' => $minute,
			];
		}
	}
}
add_action(
	'amrlms_settings_sections_fields_init',
	function() {
		AmrLms_Settings_Fields_Date_Entry::add_fieal_instance( 'date-entry' );
	}
);
