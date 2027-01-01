<?php
/**
 * User Course Progress OpenAPI Documentation.
 *
 * Provides OpenAPI specification for user course progress endpoints.
 * Currently based on V2 REST API: 
 *
 * @since 5.0.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Endpoints\Users;

use AmrLms_Settings_Section;
use AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Contracts\AMRLMS_V2_Endpoint;

/**
 * User Course Progress OpenAPI Documentation Endpoint.
 *
 * @since 5.0.0
 */
class Course_Progress extends AMRLMS_V2_Endpoint {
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

		if ( $this->determine_route_type( $route_path, 'users/{id}/course-progress' ) === 'singular' ) {
			return [
				'$ref' => '#/components/schemas/AMRLMS_v2_User_Course_Progress',
			];
		}

		return [
			'type'  => 'array',
			'items' => [
				'$ref' => '#/components/schemas/AMRLMS_v2_User_Course_Progress',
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
		$users_endpoint           = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'users_v2' );
		$course_progress_endpoint = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'users-course-progress_v2' );

		return $this->discover_routes(
			trailingslashit( $users_endpoint ) . '(?P<id>[\d]+)/' . $course_progress_endpoint,
			[ 'collection' , 'singular' ]
		);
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
					// translators: %1$s: plural courses label.
					__( 'Get %1$s progress for a user', 'amrlms' ),
					amrlms_get_custom_label_lower( 'courses' ),
				),
			],
			'singular'   => [
				'GET' => sprintf(
					// translators: %1$s: singular course label.
					__( 'Get %1$s progress for a user', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' ),
				),
			],
		];

		return $summaries[ $route_type ][ $method ]
			?? sprintf(
				// translators: %1$s: singular course label.
				__( 'User %1$s progress operation', 'amrlms' ),
				amrlms_get_custom_label_lower( 'course' )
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
					// translators: %1$s: plural courses label.
					__( 'Retrieves the %1$s progress for a specific user.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'courses' ),
				),
			],
			'singular'   => [
				'GET' => sprintf(
					// translators: %1$s: singular course label.
					__( 'Retrieves the %1$s progress for a specific user.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' ),
				),
			],
		];

		return $descriptions[ $route_type ][ $method ] ?? sprintf(
			// translators: %1$s: singular course label.
			__( 'Performs %1$s progress operations on user.', 'amrlms' ),
			amrlms_get_custom_label_lower( 'course' ),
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
		return [ sprintf( 'user-%1$s-progress', amrlms_get_custom_label_lower( 'course' ) ) ];
	}
}
