<?php
/**
 * Questions OpenAPI Documentation.
 *
 * Provides OpenAPI specification for questions endpoints.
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
 * Questions OpenAPI Documentation Endpoint.
 *
 * @since 5.0.0
 */
class Question extends AMRLMS_V2_Endpoint {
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
				'$ref' => '#/components/schemas/AMRLMS_v2_Question',
			];
		}

		return [
			'type'  => 'array',
			'items' => [
				'$ref' => '#/components/schemas/AMRLMS_v2_Question',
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
		$endpoint = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'questions_v2' );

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
				'GET'  => sprintf(
					// translators: %s: plural questions label.
					__( 'Get %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'questions' )
				),
				'POST' => sprintf(
					// translators: %s: singular question label.
					__( 'Create a new %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' )
				),
			],
			'singular'   => [
				'GET'    => sprintf(
					// translators: %s: singular question label.
					__( 'Get a specific %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' )
				),
				'POST'   => sprintf(
					// translators: %s: singular question label.
					__( 'Update a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' )
				),
				'PUT'    => sprintf(
					// translators: %s: singular question label.
					__( 'Update a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' )
				),
				'PATCH'  => sprintf(
					// translators: %s: singular question label.
					__( 'Update a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' )
				),
				'DELETE' => sprintf(
					// translators: %s: singular question label.
					__( 'Delete a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' )
				),
			],
		];

		return $summaries[ $route_type ][ $method ]
			?? sprintf(
				// translators: %s: plural questions label.
				__( '%s operation', 'amrlms' ),
				amrlms_get_custom_label( 'questions' )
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
				'GET'  => sprintf(
					// translators: %s: plural questions label.
					__( 'Returns a list of %s. You can filter the results using query parameters such as per_page, page, search, and orderby.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'questions' )
				),
				'POST' => sprintf(
					// translators: %s: singular question label.
					__( 'Creates a new %1$s. Requires %2$s data in the request body including title, content, and other %3$s-specific fields.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' ),
					amrlms_get_custom_label_lower( 'question' ),
					amrlms_get_custom_label_lower( 'question' )
				),
			],
			'singular'   => [
				'GET'    => sprintf(
					// translators: %s: singular question label.
					__( 'Returns a specific %1$s by ID. Returns the complete %2$s data including all fields and metadata.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' ),
					amrlms_get_custom_label_lower( 'question' )
				),
				'POST'   => sprintf(
					// translators: %s: singular question label.
					__( 'Partially updates an existing %1$s. Only the provided fields will be updated, leaving other fields unchanged.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' )
				),
				'PUT'    => sprintf(
					// translators: %s: singular question label.
					__( 'Updates an existing %1$s. Requires the complete %2$s data in the request body. All fields will be replaced with the provided values.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' ),
					amrlms_get_custom_label_lower( 'question' )
				),
				'PATCH'  => sprintf(
					// translators: %s: singular question label.
					__( 'Partially updates an existing %1$s. Only the provided fields will be updated, leaving other fields unchanged.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' )
				),
				'DELETE' => sprintf(
					// translators: %s: singular question label.
					__( 'Deletes a %s permanently. This action cannot be undone.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'question' )
				),
			],
		];

		return $descriptions[ $route_type ][ $method ] ?? sprintf(
			// translators: %s: plural questions label.
			__( 'Performs operations on %s.', 'amrlms' ),
			amrlms_get_custom_label_lower( 'questions' )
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
		return [ amrlms_get_custom_label_lower( 'questions' ) ];
	}
}
