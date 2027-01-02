<?php
/**
 * Amr LMS MaxMind geolocation integration (country lookups only).
 *
 * @since 5.5.0
 *
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AMRLMS_GEOLOCATION_OPTION' ) ) {
	define( 'AMRLMS_GEOLOCATION_OPTION', 'amrlms_settings_payments_geolocation' );
}

if ( ! defined( 'AMRLMS_GEOLOCATION_DATABASE_PATH' ) ) {
	define( 'AMRLMS_GEOLOCATION_DATABASE_PATH', WP_CONTENT_DIR . '/uploads/FuhMiOg6vrD4L4Y2bX93RwbMioBW8zZn-GeoLite2-Country.mmdb' );
}

if ( ! function_exists( 'amrlms_geolocation_settings' ) ) {
	/**
	 * Returns the geolocation settings.
	 *
	 * @since 5.5.0
	 *
	 * @return array{enabled: bool, database_path: string}
	 */
	function amrlms_geolocation_settings(): array {
		$settings = get_option( AMRLMS_GEOLOCATION_OPTION, array() );
		$settings = is_array( $settings ) ? $settings : array();

		$path = isset( $settings['database_path'] ) && '' !== $settings['database_path']
			? (string) $settings['database_path']
			: AMRLMS_GEOLOCATION_DATABASE_PATH;

		return array(
			'enabled'       => isset( $settings['enabled'] ) && in_array( (string) $settings['enabled'], array( 'on', 'yes', '1' ), true ),
			'database_path' => $path,
		);
	}
}

if ( ! function_exists( 'amrlms_geolocation_enabled' ) ) {
	/**
	 * Whether the geolocation integration is enabled.
	 *
	 * @since 5.5.0
	 *
	 * @return bool
	 */
	function amrlms_geolocation_enabled(): bool {
		$settings = amrlms_geolocation_settings();

		return (bool) $settings['enabled'];
	}
}

if ( ! function_exists( 'amrlms_geolocation_database_path' ) ) {
	/**
	 * Returns the MaxMind database path.
	 *
	 * @since 5.5.0
	 *
	 * @return string
	 */
	function amrlms_geolocation_database_path(): string {
		$settings = amrlms_geolocation_settings();

		return $settings['database_path'];
	}
}

if ( ! function_exists( 'amrlms_geolocation_get_country' ) ) {
	/**
	 * Returns the ISO country code of an IP address.
	 *
	 * Requires a MaxMind GeoLite2 Country database. The lookup is skipped when
	 * the integration is disabled, the database is missing or no reader library
	 * is available.
	 *
	 * @since 5.5.0
	 *
	 * @param string $ip Optional. IP address. Defaults to the current visitor.
	 *
	 * @return string Two letter country code, or an empty string when unknown.
	 */
	function amrlms_geolocation_get_country( string $ip = '' ): string {
		if ( ! amrlms_geolocation_enabled() ) {
			return '';
		}

		if ( '' === $ip ) {
			$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		}

		$ip = filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE );

		if ( empty( $ip ) ) {
			return '';
		}

		$path = amrlms_geolocation_database_path();

		if ( ! is_readable( $path ) || ! class_exists( '\MaxMind\Db\Reader' ) ) {
			/**
			 * Filters the country code when a MaxMind lookup can not be performed.
			 *
			 * @since 5.5.0
			 *
			 * @param string $country Country code. Default empty.
			 * @param string $ip      IP address.
			 */
			return (string) apply_filters( 'amrlms_geolocation_country_fallback', '', $ip );
		}

		try {
			$reader  = new \MaxMind\Db\Reader( $path );
			$record  = $reader->get( $ip );
			$country = is_array( $record ) ? (string) ( $record['country']['iso_code'] ?? ( $record['registered_country']['iso_code'] ?? '' ) ) : '';
			$reader->close();
		} catch ( \Throwable $e ) {
			$country = '';
		}

		/**
		 * Filters the geolocated country code.
		 *
		 * @since 5.5.0
		 *
		 * @param string $country Country code.
		 * @param string $ip      IP address.
		 */
		return (string) apply_filters( 'amrlms_geolocation_country', $country, $ip );
	}
}
