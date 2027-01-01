<?php
/**
 * User Course Update OpenAPI Documentation.
 *
 * Provides OpenAPI specification for individual user course update endpoint.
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
 * User Course Update OpenAPI Documentation Endpoint.
 *
 * @since 5.0.0
 */
class Course_Update extends AMRLMS_V2_Endpoint {
	/**
	 * Returns the response schema for this endpoint.
	 *
	 * @since 5.0.0
	 *
	 * @param string $path   The path of the route. Defaults to empty string.
	 * @param string $method The HTTP method. Defaults to empty string.
	 *
	 * @return array<string,array<string|int,mixed>|string>
	 */
	public function get_response_schema( string $path = '', string $method = '' ): array {
		return [
			'type'       => 'object',
			'properties' => [
				'course_id'       => [
					'type'        => 'integer',
					'description' => sprintf(
						// translators: %s: singular course label.
						__( 'The ID of the %s being updated.', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' )
					),
					'example'     => 123,
				],
				'user_id'         => [
					'type'        => 'integer',
					'description' => __( 'The ID of the user being updated.', 'amrlms' ),
					'example'     => 456,
				],
				'status'          => [
					'type'        => 'string',
					'description' => __( 'The status of the operation.', 'amrlms' ),
					'enum'        => [ 'success', 'failed' ],
					'example'     => 'success',
				],
				'code'            => [
					'type'        => 'string',
					'description' => __( 'The response code indicating the result.', 'amrlms' ),
					'enum'        => [
						'amrlms_rest_course_not_found',
						'amrlms_rest_empty_enrollment_date',
						'amrlms_rest_enrollment_date_same',
						'amrlms_rest_enrollment_date_update_failed',
						'amrlms_rest_enrollment_date_updated',
						'amrlms_rest_invalid_course_id',
						'amrlms_rest_invalid_date',
						'amrlms_rest_invalid_user_id',
						'amrlms_rest_user_not_enrolled',

					],
					'example'     => 'amrlms_rest_enrollment_date_updated',
				],
				'message'         => [
					'type'        => 'string',
					'description' => __( 'A human-readable message describing the result.', 'amrlms' ),
					'example'     => sprintf(
						// translators: %s: singular course label.
						__( 'User enrollment date for %s updated successfully.', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' )
					),
				],
				'enrolled_at'     => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => sprintf(
						// translators: %s: singular course label.
						__( 'The enrollment date for the %s in the site timezone.', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' )
					),
					'example'     => '2024-01-15T10:30:00',
				],
				'enrolled_at_gmt' => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => sprintf(
						// translators: %s: singular course label.
						__( 'The enrollment date for the %s in GMT.', 'amrlms' ),
						amrlms_get_custom_label_lower( 'course' )
					),
					'example'     => '2024-01-15T15:30:00Z',
				],
			],
			'required'   => [ 'course_id', 'user_id', 'status', 'code', 'message' ],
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
		$users_endpoint   = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'users_v2' );
		$courses_endpoint = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'users-courses_v2' );

		return $this->discover_routes(
			trailingslashit( $users_endpoint ) . '(?P<id>[\d]+)/' . $courses_endpoint . '/(?P<course>[\d]+)',
			[ 'collection' ]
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
				'POST'  => sprintf(
					// translators: %1$s: singular course label.
					__( 'Update the %1$s enrollment date for a user', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' ),
				),
				'PUT'   => sprintf(
					// translators: %1$s: singular course label.
					__( 'Update the %1$s enrollment date for a user', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' ),
				),
				'PATCH' => sprintf(
					// translators: %1$s: singular course label.
					__( 'Update the %1$s enrollment date for a user', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' ),
				),
			],
		];

		return $summaries[ $route_type ][ $method ]
			?? sprintf(
				// translators: %1$s: singular course label.
				__( 'User %1$s update operation', 'amrlms' ),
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
				'POST'  => sprintf(
					// translators: %1$s: singular course label.
					__( 'Updates the enrollment date for a specific %1$s for a user.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' ),
				),
				'PUT'   => sprintf(
					// translators: %1$s: singular course label.
					__( 'Updates the enrollment date for a specific %1$s for a user.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' ),
				),
				'PATCH' => sprintf(
					// translators: %1$s: singular course label.
					__( 'Updates the enrollment date for a specific %1$s for a user.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'course' ),
				),
			],
		];

		return $descriptions[ $route_type ][ $method ] ?? sprintf(
			// translators: %1$s: singular course label.
			__( 'Performs %1$s update operations for a user.', 'amrlms' ),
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
		return [ sprintf( 'user-%1$s-update', amrlms_get_custom_label_lower( 'course' ) ) ];
	}
}
