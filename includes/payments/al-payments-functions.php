<?php
/**
 * Functions related to payments
 *
 * @since 4.1.0
 *
 * @package AmrLms
 */

use AmrLms\Core\Utilities\Cast;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const AMRLMS_PRICE_TYPE_OPEN      = 'open';
const AMRLMS_PRICE_TYPE_CLOSED    = 'closed';
const AMRLMS_PRICE_TYPE_FREE      = 'free';
const AMRLMS_PRICE_TYPE_PAYNOW    = 'paynow';
const AMRLMS_PRICE_TYPE_SUBSCRIBE = 'subscribe';


/**
 * Gets the AmrLms global currency symbol.
 *
 * @since 4.1.0
 * @since 4.2.0 Added $currency_code parameter.
 *
 * @param string $currency_code Optional. The country currency code (@since 4.2.0).
 *
 * @return string Currency symbol.
 */
function amrlms_get_currency_symbol( string $currency_code = '' ): string {
	$currency = ! empty( $currency_code ) ? $currency_code : amrlms_get_currency_code();

	if ( ! empty( $currency ) && class_exists( 'NumberFormatter' ) ) {
		$number_format = new NumberFormatter(
			get_locale() . '@currency=' . $currency,
			NumberFormatter::CURRENCY
		);
		$currency      = $number_format->getSymbol( NumberFormatter::CURRENCY_SYMBOL );
	}

	/**
	 * Filter the AmrLms global currency symbol.
	 *
	 * @since 4.1.0
	 *
	 * @param string $currency The currency symbol.
	 */
	return apply_filters( 'amrlms_currency_symbol', $currency );
}

/**
 * Gets the AmrLms global currency code.
 *
 * @since 4.1.0
 *
 * @return string Currency code.
 */
function amrlms_get_currency_code(): string {
	$currency = '';
	$defaults = get_option( 'amrlms_settings_payments_defaults', array() );
	if ( is_array( $defaults ) && ! empty( $defaults['currency'] ) ) {
		$currency = $defaults['currency'];
	}
	if ( '' === $currency ) {
                $currency = 'USD';
	}

	$currency = trim( $currency );

	/**
	 * Filter the AmrLms global currency code.
	 *
	 * @since 4.1.0
	 *
	 * @param string $currency The currency code.
	 */
	return apply_filters( 'amrlms_currency_code', $currency );
}

/**
 * Returns the currency formatting options.
 *
 * @since 5.5.0
 *
 * @return array<string, mixed> Format: currency_pos, thousand_sep, decimal_sep, num_decimals.
 */
function amrlms_get_currency_format(): array {
	$defaults = get_option( 'amrlms_settings_payments_defaults', array() );
	$defaults = is_array( $defaults ) ? $defaults : array();

	$format = array(
		'currency_pos' => isset( $defaults['currency_pos'] ) && '' !== $defaults['currency_pos'] ? (string) $defaults['currency_pos'] : 'right_space',
		'thousand_sep' => isset( $defaults['thousand_sep'] ) ? (string) $defaults['thousand_sep'] : ',',
		'decimal_sep'  => isset( $defaults['decimal_sep'] ) ? (string) $defaults['decimal_sep'] : '.',
		'num_decimals' => isset( $defaults['num_decimals'] ) ? absint( $defaults['num_decimals'] ) : 0,
	);

	// An empty decimal separator would break the number formatting.
	if ( '' === $format['decimal_sep'] ) {
		$format['decimal_sep'] = '.';
	}

	/**
	 * Filters the Amr LMS currency formatting options.
	 *
	 * @since 5.5.0
	 *
	 * @param array<string, mixed> $format Currency format.
	 */
	return (array) apply_filters( 'amrlms_currency_format', $format );
}

/**
 * Whether the currency formatting was changed from the defaults.
 *
 * Used to decide if the locale aware NumberFormatter may be used.
 *
 * @since 5.5.0
 *
 * @return bool
 */
function amrlms_is_currency_format_overridden(): bool {
	$format = amrlms_get_currency_format();

	return 'right_space' !== $format['currency_pos']
		|| ',' !== $format['thousand_sep']
		|| '.' !== $format['decimal_sep']
		|| 0 !== (int) $format['num_decimals'];
}

/**
 * Gets the price formatted based on the AmrLms global currency configuration.
 *
 * @since 4.1.0
 * @since 4.2.0 Added $currency_code parameter.
 * @since 4.16.0   Enforce string return type.
 *
 * @param mixed  $price         The price to format.
 * @param string $currency_code Optional. The country currency code (@since 4.2.0).
 *
 * @return string Returns price formatted.
 */
function amrlms_get_price_formatted( $price, string $currency_code = '' ): string {
	// Empty prices should not be displayed.
	if ( '' === $price ) {
		return '';
	}

	$currency_code = ! empty( $currency_code ) ? $currency_code : amrlms_get_currency_code();

	// Price is shown as is if no currency set.
	if ( empty( $currency_code ) ) {
		return Cast::to_string( $price );
	}

	// Price is shown as is if non-numeric.
	if ( ! is_numeric( $price ) ) {
		return Cast::to_string( $price );
	}

	if ( class_exists( 'NumberFormatter' ) && ! amrlms_is_currency_format_overridden() ) {
		$number_format = new NumberFormatter(
			get_locale() . '@currency=' . $currency_code,
			NumberFormatter::CURRENCY
		);

		return $number_format->format(
			floatval( $price )
		);
	}

	$format          = amrlms_get_currency_format();
	$currency_symbol = amrlms_get_currency_symbol( $currency_code );
	$formatted_price = number_format(
		floatval( $price ),
		(int) $format['num_decimals'],
		(string) $format['decimal_sep'],
		(string) $format['thousand_sep']
	);

	switch ( $format['currency_pos'] ) {
		case 'left':
			return $currency_symbol . $formatted_price;
		case 'right':
			return $formatted_price . $currency_symbol;
		case 'left_space':
			return $currency_symbol . ' ' . $formatted_price;
		case 'right_space':
		default:
			return $formatted_price . ' ' . $currency_symbol;
	}
}


/**
 * Gets the price as float value.
 *
 * @since 4.1.1
 *
 * @param string $price The price to convert.
 *
 * @return float Returns price as float value.
 */
function amrlms_get_price_as_float( string $price ): float {
	if ( is_numeric( $price ) ) {
		return floatval( $price );
	}

	// trying to convert it into a numeric string.
	$dot_position   = strpos( $price, '.' );
	$comma_position = strpos( $price, ',' );

	if ( false !== $dot_position && false !== $comma_position ) {
		if ( $dot_position < $comma_position ) {
			// dot is before comma. Comma is decimal separator.
			$price = str_replace( '.', '', $price ); // remove dot.
			$price = str_replace( ',', '.', $price ); // convert comma to dot.
		} else {
			// comma is before dot. Dot is decimal separator.
			$price = str_replace( ',', '', $price ); // remove comma.
		}
	} elseif ( ! empty( $comma_position ) ) {
		$number_before_comma      = (int) mb_substr( $price, 0, $comma_position );
		$digits_count_after_comma = mb_strlen( mb_substr( $price, $comma_position + 1 ) );

		$price = str_replace(
			',',
			3 === $digits_count_after_comma && 0 !== $number_before_comma ? '' : '.',
			$price
		);
	}

	$price = preg_replace( '/[^0-9.]/', '', $price );

	return floatval( $price );
}

/**
 * Checks currency code is a zero decimal currency.
 *
 * @since 4.1.0
 *
 * @param string $currency Stripe currency ISO code.
 *
 * @return bool
 */
function amrlms_is_zero_decimal_currency( string $currency = '' ): bool {
	$zero_decimal_currencies = array(
		'BIF',
		'CLP',
		'DJF',
		'GNF',
		'JPY',
		'KMF',
		'KRW',
		'MGA',
		'PYG',
		'RWF',
		'VND',
		'VUV',
		'XAF',
		'XOF',
		'XPF',
	);

	return in_array( strtoupper( $currency ), $zero_decimal_currencies, true );
}

/**
 * Applies the sale price of a course/group to a pricing array.
 *
 * When a sale price is set and lower than the regular price the `price` key
 * holds the sale price and `regular_price` keeps the original one.
 *
 * @since 5.5.0
 *
 * @param array  $pricing    Pricing array with a `price` key.
 * @param string $setting    Sale price setting key (course_sale_price / group_sale_price).
 * @param int    $post_id    Course or group post ID.
 *
 * @return array Pricing array with price, regular_price and on_sale keys.
 */
function amrlms_apply_sale_price( array $pricing, string $setting, int $post_id ): array {
	$regular = $pricing['price'] ?? '';

	if ( ! array_key_exists( 'regular_price', $pricing ) ) {
		$pricing['regular_price'] = $regular;
	}

	$sale = amrlms_get_setting( $post_id, $setting );
	$sale = is_string( $sale ) ? trim( $sale ) : $sale;

	if ( '' === $sale || null === $sale || ! is_numeric( $sale ) ) {
		$pricing['on_sale'] = false;

		return $pricing;
	}

	if ( '' === $regular || ! is_numeric( $regular ) ) {
		$pricing['on_sale'] = false;

		return $pricing;
	}

	if ( (float) $sale >= (float) $regular ) {
		$pricing['on_sale'] = false;

		return $pricing;
	}

	$pricing['price']    = $sale;
	$pricing['on_sale']  = true;

	return $pricing;
}

/**
 * Gets the course price.
 *
 * Return an array of price type, amount and cycle.
 *
 * @since 3.0.0
 * @since 4.1.0 Optional $user_id param added.
 * @since 4.5.0   Param $user_id is not nullable.
 *
 * @global WP_Post $post Global post object.
 *
 * @param int|WP_Post|null $course  Course `WP_Post` object or post ID. Default to global $post.
 * @param int              $user_id User ID. Default to current user ID.
 *
 * @return array Course price details.
 */
function amrlms_get_course_price( $course = null, int $user_id = 0 ): array {
	if ( is_null( $course ) ) {
		global $post;
		$course = $post;
	}

	if ( is_numeric( $course ) ) {
		$course = get_post( $course );
	}

	if ( ! is_a( $course, 'WP_Post' ) ) {
		return array();
	}

	// Get the course price.
	$meta = get_post_meta( $course->ID, '_amrlms-courses', true );

	$pricing = array(
		'type'  => ! empty( $meta['amrlms-courses_course_price_type'] )
			? $meta['amrlms-courses_course_price_type']
			: AMRLMS_DEFAULT_COURSE_PRICE_TYPE,
		'price' => '',
	);

	// Native Amr LMS pricing: the price comes from the course settings.
	$pricing['price'] = amrlms_get_setting( $course->ID, 'course_price' );

	$pricing = amrlms_apply_sale_price( $pricing, 'course_sale_price', $course->ID );

	/**
	 * Filters price details for a course.
	 *
	 * @since 3.0.0
	 *
	 * @param array $pricing Course price details.
	 */
	return apply_filters( 'amrlms_get_course_price', $pricing );
}

/**
 * Get group price
 *
 * Return an array of price type, amount and cycle
 *
 * @since 3.2.0
 * @since 4.1.0 Optional $user_id param added.
 * @since 4.5.0   Param $user_id is not nullable.
 *
 * @param int|WP_Post|null $group   Group `WP_Post` object or post ID. Default to global $post.
 * @param int              $user_id User ID. Default to current user id.
 *
 * @return array price details.
 */
function amrlms_get_group_price( $group = null, int $user_id = 0 ): array {
	if ( is_null( $group ) ) {
		global $post;
		$group = $post;
	}

	if ( is_numeric( $group ) ) {
		$group = get_post( $group );
	}

	if ( ! is_a( $group, 'WP_Post' ) ) {
		return array();
	}

	// Get the group price.

	$meta = get_post_meta( $group->ID, '_groups', true );

	$pricing = array(
		'type'  => ! empty( $meta['groups_group_price_type'] )
			? $meta['groups_group_price_type']
			: AMRLMS_DEFAULT_GROUP_PRICE_TYPE,
		'price' => '',
	);

	// Native Amr LMS pricing: the price comes from the group settings.
	$pricing['price'] = amrlms_get_setting( $group->ID, 'group_price' );

	$pricing = amrlms_apply_sale_price( $pricing, 'group_sale_price', $group->ID );

	/**
	 * Filter Group Price details.
	 *
	 * @since 3.2.0
	 *
	 * @param array $pricing Group Price Details array.
	 */
	return apply_filters( 'amrlms_get_group_price', $pricing );
}

/**
 * Get the singular or plural label for recurring payment intervals
 *
 * @since 3.6.0
 * @since 4.5.0   $interval must be integer.
 *
 * @param int    $interval      Number of payment intervals.
 * @param string $frequency     A symbol for day, week, month or year.
 * @param bool   $short_version Whether to return the short version of the label.
 *
 * @return string
 */
function amrlms_get_grammatical_number_label_for_interval( int $interval, string $frequency, bool $short_version = false ): string {
	switch ( $frequency ) {
		case ( 'D' ):
			return _n( 'day', 'days', $interval, 'amrlms' );

		case ( 'W' ):
			return $short_version
				? _n( 'wk', 'wks', $interval, 'amrlms' )
				: _n( 'week', 'weeks', $interval, 'amrlms' );

		case ( 'M' ):
			return $short_version
				? _n( 'mo', 'mos', $interval, 'amrlms' )
				: _n( 'month', 'months', $interval, 'amrlms' );

		case ( 'Y' ):
			return $short_version
				? _n( 'yr', 'yrs', $interval, 'amrlms' )
				: _n( 'year', 'years', $interval, 'amrlms' );

		default:
			return '';
	}
}


/**
 * Output array of country currency code data.
 *
 * @since 4.4.0
 *
 * @return array
 */
function amrlms_currency_codes_list(): array {
	$currency_codes       = array();
	$currency_codes_array = array_map( 'str_getcsv', file( AMRLMS_LMS_PLUGIN_DIR . 'assets/misc/payment-currencies.csv' ) );
	// Remove CSV headers from array.
	unset( $currency_codes_array[0] );

	foreach ( $currency_codes_array as $code ) {
		[
			$country,
			$currency,
			$currency_code,
			$numeric_code,
			$minor_unit,
			$withdrawal_date,
		] = $code;

		$currency_codes[] = array(
			'currency_code' => $currency_code,
			'option_label'  => ucwords( mb_strtolower( $country ) ) . ' (' . amrlms_get_currency_symbol( $currency_code ) . ') ',
			'country'       => $country,
			'currency'      => mb_strtoupper( $currency ),
		);
	}

	/**
	 * Filters list of currency codes.
	 *
	 * @since 4.4.0
	 *
	 * @param array $currency_codes List of currency codes.
	 */
	return apply_filters( 'amrlms_currency_code_list', $currency_codes );
}
