<?php
/**
 * Essays OpenAPI Documentation.
 *
 * Provides OpenAPI specification for essays endpoints.
 * Currently based on V2 REST API: 
 *
 * @since 5.0.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Endpoints;

use AmrLms_Settings_Section;
use AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Contracts\AMRLMS_V2_Endpoint;

/**
 * Essays OpenAPI Documentation Endpoint.
 *
 * @since 5.0.0
 */
class Essay extends AMRLMS_V2_Endpoint {
	/**
	 * Returns the response schema for this endpoint.
	 *
	 * @since 5.0.0
	 *
	 * @param string $path   The path of the route. Defaults to empty string.
	 * @param string $method The HTTP method. Defaults to empty string.
	 *
	 * @return array<string,array<string,mixed>|string>
	 */
	public function get_response_schema( string $path = '', string $method = '' ): array {
		$route_path = '/' . trim( $this->get_namespace(), '/' ) . '/' . ltrim( $path, '/' );

		if ( $this->determine_route_type( $route_path ) === 'singular' ) {
			return [
				'$ref' => '#/components/schemas/AMRLMS_v2_Essay',
			];
		}

		return [
			'type'  => 'array',
			'items' => [
				'$ref' => '#/components/schemas/AMRLMS_v2_Essay',
			],
		];
	}

	/**
	 * Returns the routes configuration for this endpoint.
	 *
	 * @since 5.0.0
	 *
	 * @return array<string,array<string,string|callable>>
	 */
	protected function get_routes(): array {
		$endpoint = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'essays_v2' );

		return $this->discover_routes( $endpoint, [ 'collection', 'singular' ] );
	}

	/**
	 * Returns the summary for a specific HTTP method.
	 *
	 * @since 5.0.0
	 *
	 * @param string $method The HTTP method.
	 * @param string $route_type The route type ('collection', 'singular', or 'nested').
	 *
	 * @return string
	 */
	protected function get_method_summary( string $method, string $route_type = 'collection' ): string {
		$summaries = [
			'collection' => [
				'GET' => sprintf(
					// translators: %s: plural essays label.
					__( 'Get %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essays' )
				),
			],
			'singular'   => [
				'GET'   => sprintf(
					// translators: %s: singular essay label.
					__( 'Get a specific %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essay' )
				),
				'POST'  => sprintf(
					// translators: %s: singular essay label.
					__( 'Update a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essay' )
				),
				'PUT'   => sprintf(
					// translators: %s: singular essay label.
					__( 'Update a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essay' )
				),
				'PATCH' => sprintf(
					// translators: %s: singular essay label.
					__( 'Update a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essay' )
				),
			],
		];

		return $summaries[ $route_type ][ $method ]
			?? sprintf(
				// translators: %s: plural essays label.
				__( '%s operation', 'amrlms' ),
				amrlms_get_custom_label( 'essays' )
			);
	}

	/**
	 * Returns the description for a specific HTTP method.
	 *
	 * @since 5.0.0
	 *
	 * @param string $method The HTTP method.
	 * @param string $route_type The route type ('collection', 'singular', or 'nested').
	 *
	 * @return string
	 */
	protected function get_method_description( string $method, string $route_type = 'collection' ): string {
		$descriptions = [
			'collection' => [
				'GET' => sprintf(
					// translators: %s: plural essays label.
					__( 'Returns a list of %s. You can filter the results using query parameters such as per_page, page, search, course, lesson, topic, and status.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essays' )
				),
			],
			'singular'   => [
				'GET'   => sprintf(
					// translators: %s: singular essay label.
					__( 'Returns a specific %1$s by ID. Returns the complete %2$s data including all fields and metadata.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essay' ),
					amrlms_get_custom_label_lower( 'essay' )
				),
				'POST'  => sprintf(
					// translators: %s: singular essay label.
					__( 'Partially updates an existing %1$s. Only the provided fields will be updated, leaving other fields unchanged. Only admins can update essays.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essay' )
				),
				'PUT'   => sprintf(
					// translators: %s: singular essay label.
					__( 'Updates an existing %1$s. Requires the complete %2$s data in the request body. All fields will be replaced with the provided values.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essay' ),
					amrlms_get_custom_label_lower( 'essay' )
				),
				'PATCH' => sprintf(
					// translators: %s: singular essay label.
					__( 'Partially updates an existing %1$s. Only the provided fields will be updated, leaving other fields unchanged.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'essay' )
				),
			],
		];

		return $descriptions[ $route_type ][ $method ] ?? sprintf(
			// translators: %s: plural essays label.
			__( 'Performs operations on %s.', 'amrlms' ),
			amrlms_get_custom_label_lower( 'essays' )
		);
	}

	/**
	 * Returns the tags for this endpoint.
	 *
	 * @since 5.0.0
	 *
	 * @return string[]
	 */
	protected function get_tags(): array {
		return [ amrlms_get_custom_label_lower( 'essays' ) ];
	}
}
