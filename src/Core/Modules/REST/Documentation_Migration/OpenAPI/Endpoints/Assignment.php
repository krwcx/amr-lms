<?php
/**
 * Assignments OpenAPI Documentation.
 *
 * Provides OpenAPI specification for assignments endpoints.
 * Currently based on V2 REST API: 
 *
 * @since 4.25.2
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Endpoints;

use AmrLms_Settings_Section;
use AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Contracts\AMRLMS_V2_Endpoint;

/**
 * Assignments OpenAPI Documentation Endpoint.
 *
 * @since 4.25.2
 */
class Assignment extends AMRLMS_V2_Endpoint {
	/**
	 * Returns the response schema for this endpoint.
	 *
	 * @since 4.25.2
	 *
	 * @param string $path   The path of the route. Defaults to empty string.
	 * @param string $method The HTTP method. Defaults to empty string.
	 *
	 * @return array<string,array<string,mixed>|string>
	 */
	public function get_response_schema( string $path = '', string $method = '' ): array {
		$route_path = '/' . ltrim( $path, '/' );

		if ( $this->determine_route_type( $route_path ) === 'singular' ) {
			return [
				'$ref' => '#/components/schemas/AMRLMS_v2_Assignment',
			];
		}

		return [
			'type'  => 'array',
			'items' => [
				'$ref' => '#/components/schemas/AMRLMS_v2_Assignment',
			],
		];
	}

	/**
	 * Returns the routes configuration for this endpoint.
	 *
	 * @since 4.25.2
	 *
	 * @return array<string,array<string,string|callable>>
	 */
	protected function get_routes(): array {
		$endpoint = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'assignments_v2' );

		return $this->discover_routes( $endpoint, [ 'collection', 'singular' ] );
	}

	/**
	 * Returns the summary for a specific HTTP method.
	 *
	 * @since 4.25.2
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
					// translators: %s: plural assignments label.
					__( 'Get %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignments' )
				),
			],
			'singular'   => [
				'GET'    => sprintf(
					// translators: %s: singular assignment label.
					__( 'Get a specific %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
				'POST'   => sprintf(
					// translators: %s: singular assignment label.
					__( 'Update an %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
				'PUT'    => sprintf(
					// translators: %s: singular assignment label.
					__( 'Update an %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
				'PATCH'  => sprintf(
					// translators: %s: singular assignment label.
					__( 'Update an %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
				'DELETE' => sprintf(
					// translators: %s: singular assignment label.
					__( 'Delete an %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
			],
		];

		return $summaries[ $route_type ][ $method ]
			?? sprintf(
				// translators: %s: plural assignments label.
				__( '%s operation', 'amrlms' ),
				amrlms_get_custom_label( 'assignments' )
			);
	}

	/**
	 * Returns the description for a specific HTTP method.
	 *
	 * @since 4.25.2
	 *
	 * @param string $method The HTTP method.
	 * @param string $route_type The route type ('collection', 'singular', or 'nested').
	 *
	 * @return string
	 */
	protected function get_method_description( string $method, string $route_type = 'collection' ): string {
		$descriptions = [
			'collection' => [
				'GET'  => sprintf(
					// translators: %s: plural assignments label.
					__( 'Returns a list of %s. You can filter the results using query parameters such as per_page, page, search, and orderby.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignments' )
				),
				'POST' => sprintf(
						// translators: %s: singular assignment label.
					__( 'Creates a new %1$s. Requires %2$s data in the request body including title, content, and other %3$s-specific fields.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' ),
					amrlms_get_custom_label_lower( 'assignment' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
			],
			'singular'   => [
				'GET'    => sprintf(
					// translators: %s: singular assignment label.
					__( 'Returns a specific %1$s by ID. Returns the complete %2$s data including all fields and metadata.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
				'POST'   => sprintf(
					// translators: %s: singular assignment label.
					__( 'Partially updates an existing %1$s. Only the provided fields will be updated, leaving other fields unchanged.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
				'PUT'    => sprintf(
					// translators: %s: singular assignment label.
					__( 'Updates an existing %1$s. Requires the complete %2$s data in the request body. All fields will be replaced with the provided values.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
				'PATCH'  => sprintf(
					// translators: %s: singular assignment label.
					__( 'Partially updates an existing %1$s. Only the provided fields will be updated, leaving other fields unchanged.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
				'DELETE' => sprintf(
					// translators: %s: singular assignment label.
					__( 'Deletes a %s permanently. This action cannot be undone.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'assignment' )
				),
			],
		];

		return $descriptions[ $route_type ][ $method ] ?? sprintf(
			// translators: %s: plural assignments label.
			__( 'Performs operations on %s.', 'amrlms' ),
			amrlms_get_custom_label_lower( 'assignments' )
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
		return [ amrlms_get_custom_label_lower( 'assignments' ) ];
	}
}
