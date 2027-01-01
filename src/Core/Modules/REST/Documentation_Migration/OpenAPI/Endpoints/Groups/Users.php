<?php
/**
 * Group Users OpenAPI Documentation.
 *
 * Provides OpenAPI specification for group users endpoints.
 * Currently based on V2 REST API: 
 *
 * @since 5.0.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Endpoints\Groups;

use AmrLms_Settings_Section;
use AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Contracts\AMRLMS_V2_Endpoint;
use stdClass;
use WP_REST_Server;

/**
 * Group Users OpenAPI Documentation Endpoint.
 *
 * @since 5.0.0
 */
class Users extends AMRLMS_V2_Endpoint {
	/**
	 * Returns the response schema for this endpoint.
	 *
	 * @since 5.0.0
	 *
	 * @param string $path   The path of the route. Defaults to empty string.
	 * @param string $method The HTTP method. Defaults to empty string.
	 *
	 * @return array<string,array<int|string,mixed>|stdClass|string>
	 */
	public function get_response_schema( string $path = '', string $method = '' ): array {
		if ( $method !== WP_REST_Server::READABLE ) {
			return [
				'type'        => 'array',
				'description' => __( 'An array of objects for each processed user.', 'amrlms' ),
				'items'       => [
					'properties' => [
						'user_id' => [
							'type'        => 'integer',
							'description' => __( 'The ID of the processed user.', 'amrlms' ),
							'example'     => 123,
						],
						'status'  => [
							'type'        => 'string',
							'description' => __( 'The status of the operation.', 'amrlms' ),
							'enum'        => [ 'success', 'failed' ],
							'example'     => 'success',
						],
						'code'    => [
							'type'        => 'string',
							'description' => __( 'The response code indicating the result.', 'amrlms' ),
							'enum'        => $method === WP_REST_Server::DELETABLE ? [
								'rest_post_invalid_id',
								'rest_user_invalid_id',
								'amrlms_rest_unenroll_failed',
								'amrlms_rest_unenroll_success',
							] : [
								'rest_post_invalid_id',
								'rest_user_invalid_id',
								'amrlms_rest_enroll_failed',
								'amrlms_rest_enroll_success',
							],
							'example'     => $method === WP_REST_Server::DELETABLE
								? 'amrlms_rest_unenroll_success'
								: 'amrlms_rest_enroll_success',
						],
						'message' => [
							'type'        => 'string',
							'description' => __( 'The message indicating the result.', 'amrlms' ),
							'example'     => $method === WP_REST_Server::DELETABLE
								? sprintf(
									// translators: %s: singular group label.
									__( 'User unenroll from %s success.', 'amrlms' ),
									amrlms_get_custom_label_lower( 'group' )
								)
								: sprintf(
									// translators: %s: singular group label.
									__( 'User enrolled in %s success.', 'amrlms' ),
									amrlms_get_custom_label_lower( 'group' )
								),
						],
					],
				],
				'example'     => [
					[
						'course_id' => 123,
						'status'    => 'success',
						'code'      => $method === WP_REST_Server::DELETABLE
							? 'amrlms_rest_unenroll_success'
							: 'amrlms_rest_enroll_success',
						'message'   => $method === WP_REST_Server::DELETABLE
							? sprintf(
								// translators: %s: singular group label.
								__( 'User unenroll from %s success.', 'amrlms' ),
								amrlms_get_custom_label_lower( 'group' )
							)
							: sprintf(
								// translators: %s: singular group label.
								__( 'User enrolled in %s success.', 'amrlms' ),
								amrlms_get_custom_label_lower( 'group' )
							),
					],
				],
			];
		}

		return [
			'type'  => 'array',
			'items' => [
				'$ref' => '#/components/schemas/AMRLMS_v2_User',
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
		$groups_endpoint = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'groups_v2' );
		$users_endpoint  = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_REST_API', 'groups-users_v2' );

		return $this->discover_routes(
			trailingslashit( $groups_endpoint ) . '(?P<id>[\d]+)/' . $users_endpoint,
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
				'GET'    => sprintf(
					// translators: singular group label.
					__( 'Get associated users for a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
				'POST'   => sprintf(
					// translators: singular group label.
					__( 'Update associated users for a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
				'PUT'    => sprintf(
					// translators: singular group label.
					__( 'Update associated users for a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
				'PATCH'  => sprintf(
					// translators: singular group label.
					__( 'Update associated users for a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
				'DELETE' => sprintf(
						// translators: singular group label.
					__( 'Delete associated users for a %s', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
			],
		];

		return $summaries[ $route_type ][ $method ]
			?? sprintf(
				// translators: singular group label.
				__( '%1$s users operation', 'amrlms' ),
				amrlms_get_custom_label( 'group' ),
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
				'GET'    => sprintf(
					// translators: singular group label.
					__( 'Retrieves the users for a specific %s.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
				'POST'   => sprintf(
					// translators: singular group label.
					__( 'Adds users to a specific %s.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
				'PUT'    => sprintf(
					// translators: singular group label.
					__( 'Adds users to a specific %s.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
				'PATCH'  => sprintf(
					// translators: singular group label.
					__( 'Adds users to a specific %s.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
				'DELETE' => sprintf(
					// translators: singular group label.
					__( 'Removes users from a specific %s.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'group' )
				),
			],
		];

		return $descriptions[ $route_type ][ $method ] ?? sprintf(
			// translators: singular group label.
			__( 'Performs operations on %s users.', 'amrlms' ),
			amrlms_get_custom_label_lower( 'group' )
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
		return [ sprintf( '%s-users', amrlms_get_custom_label_lower( 'group' ) ) ];
	}
}
