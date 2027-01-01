<?php
/**
 * Certificate attachment usage endpoint for AmrLms REST API.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\V1\Endpoints\Certificates;

use AmrLms\Core\Modules\Certificates\V3\Assets\Asset_Exception;
use AmrLms\Core\Modules\Certificates\V3\Assets\Attachment_Usage as Usage;
use AmrLms\Core\Modules\REST\V1\Contracts\Endpoint;
use AmrLms\Core\Utilities\Cast;
use WP_Error;
use WP_Post;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

/**
 * Returns which certificate templates and how many issued certificates use attachments, so the Media Library can warn
 * before one is deleted.
 *
 * @since 5.3.0
 */
final class Attachment_Usage extends Endpoint {
	/**
	 * The base route for this endpoint.
	 *
	 * @since 5.3.0
	 *
	 * @var string
	 */
	protected string $base_route = '/certificates';

	/**
	 * The permission required to access this endpoint. Deleting each attachment is checked after it.
	 *
	 * @since 5.3.0
	 *
	 * @var string
	 */
	protected string $permission_required = 'read';

	/**
	 * Whether the endpoint is experimental.
	 *
	 * @since 5.3.0
	 *
	 * @var bool
	 */
	protected bool $experimental = false;

	/**
	 * Attachment usage lookup.
	 *
	 * @since 5.3.0
	 *
	 * @var Usage
	 */
	private Usage $usage;

	/**
	 * Constructor.
	 *
	 * @since 5.3.0
	 *
	 * @param Usage $usage Attachment usage lookup.
	 */
	public function __construct( Usage $usage ) {
		$this->usage = $usage;
	}

	/**
	 * Checks the login, that the request names its attachments one way, and that the user may delete each of them that
	 * exists.
	 *
	 * @since 5.3.0
	 *
	 * @param WP_REST_Request $request The REST request object.
	 *
	 * @phpstan-param WP_REST_Request<array<string,mixed>> $request
	 *
	 * @return bool|WP_Error
	 */
	public function check_usage_permission( WP_REST_Request $request ) {
		$permission = $this->check_permission( $request );

		if ( $permission !== true ) {
			return $permission;
		}

		$has_ids   = null !== $request->get_param( 'attachment_ids' );
		$has_trash = $this->wants_trash( $request );

		if ( $has_ids === $has_trash ) {
			return new WP_Error(
				'rest_invalid_param',
				__( 'Send either the attachment IDs or the trash flag.', 'amrlms' ),
				[ 'status' => 400 ]
			);
		}

		foreach ( $this->requested_ids( $request ) as $id ) {
			// An ID with no post, such as one deleted in another tab, gets an empty entry, which discloses nothing.
			if ( ! get_post( $id ) instanceof WP_Post ) {
				continue;
			}

			if ( ! current_user_can( 'delete_post', $id ) ) {
				return new WP_Error(
					'rest_forbidden',
					__( 'Sorry, you are not allowed to delete one of these attachments.', 'amrlms' ),
					[ 'status' => 403 ]
				);
			}
		}

		return true;
	}

	/**
	 * Returns the usage of the requested attachments, keyed by attachment ID.
	 *
	 * Only certificates the user can read are returned by title. The others are counted, so the user learns that they
	 * use the attachment without seeing their titles.
	 *
	 * @since 5.3.0
	 *
	 * @param WP_REST_Request $request The REST request object.
	 *
	 * @phpstan-param WP_REST_Request<array<string,mixed>> $request
	 *
	 * @return WP_REST_Response
	 */
	public function get_items( WP_REST_Request $request ): WP_REST_Response {
		try {
			$usage = $this->usage->for_attachments( $this->requested_ids( $request ) );
		} catch ( Asset_Exception $e ) {
			return $this->error_response(
				__( 'The usage of the attachments could not be read.', 'amrlms' ),
				'amrlms_rest_attachment_usage_unavailable',
				500
			);
		}

		$data = [];

		foreach ( $usage as $id => $entry ) {
			$readable = array_values(
				array_filter(
					$entry['templates'],
					static fn( array $template ): bool => current_user_can( 'read_post', $template['id'] )
				)
			);

			$data[ (string) $id ] = [
				'title'           => $entry['title'],
				'templates'       => $readable,
				'other_templates' => count( $entry['templates'] ) - count( $readable ),
				'issued'          => $entry['issued'],
			];
		}

		// An object, so an empty result or IDs in order are not sent as a list.
		return $this->success_response( (object) $data );
	}

	/**
	 * Returns the schema for request parameters.
	 *
	 * @since 5.3.0
	 *
	 * @param string $path   The path of the route.
	 * @param string $method The HTTP method.
	 *
	 * @return array<string,array<string,array<string,mixed>>>
	 */
	public function get_request_schema( string $path, string $method ): array {
		return [
			'properties' => $this->get_endpoint_args(),
		];
	}

	/**
	 * Returns the schema for response data.
	 *
	 * @since 5.3.0
	 *
	 * @param string $path   The path of the route.
	 * @param string $method The HTTP method.
	 *
	 * @return array{
	 *     type: string,
	 *     properties: array<string,array<string,mixed>>,
	 *     required: string[],
	 * }
	 */
	public function get_response_schema( string $path, string $method ): array {
		return [
			'type'       => 'object',
			'properties' => [
				'success' => [
					'type'        => 'boolean',
					'description' => __( 'Whether the request was successful.', 'amrlms' ),
				],
				'data'    => [
					'type'                 => 'object',
					'description'          => __( 'Usage of each attachment, keyed by attachment ID.', 'amrlms' ),
					'additionalProperties' => [
						'type'       => 'object',
						'properties' => [
							'title'           => [
								'type'        => 'string',
								'description' => __( 'Attachment title. Empty for an ID that is not an attachment.', 'amrlms' ),
							],
							'templates'       => [
								'type'        => 'array',
								'description' => __( 'Certificates whose template uses the attachment and that the current user can read.', 'amrlms' ),
								'items'       => [
									'type'       => 'object',
									'properties' => [
										'id'     => [
											'type'        => 'integer',
											'description' => __( 'Certificate ID.', 'amrlms' ),
										],
										'title'  => [
											'type'        => 'string',
											'description' => __( 'Certificate title.', 'amrlms' ),
										],
										'status' => [
											'type'        => 'string',
											'description' => __( 'Certificate post status.', 'amrlms' ),
										],
									],
								],
							],
							'other_templates' => [
								'type'        => 'integer',
								'description' => __( 'Number of certificates whose template uses the attachment and that the current user cannot read.', 'amrlms' ),
							],
							'issued'          => [
								'type'        => 'integer',
								'description' => __( 'Number of issued certificates whose snapshot uses the attachment.', 'amrlms' ),
							],
						],
					],
				],
			],
			'required'   => [ 'success', 'data' ],
		];
	}

	/**
	 * Returns the routes configuration for this endpoint.
	 *
	 * @since 5.3.0
	 *
	 * @return array<string,array<int,array<string,mixed>>>
	 */
	protected function get_routes(): array {
		return [
			'/attachment-usage' => [
				[
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => [ $this, 'get_items' ],
					'args'                => $this->get_endpoint_args(),
					'permission_callback' => [ $this, 'check_usage_permission' ],
					'summary'             => __( 'Retrieve the certificate usage of attachments', 'amrlms' ),
					'description'         => __( 'Retrieves the certificate templates and the number of issued certificates that use each attachment, for the attachments named or for every attachment in the trash.', 'amrlms' ),
				],
			],
		];
	}

	/**
	 * Returns the endpoint arguments.
	 *
	 * @since 5.3.0
	 *
	 * @return array<string,array<string,mixed>>
	 */
	protected function get_endpoint_args(): array {
		return [
			'attachment_ids' => [
				'in'          => 'query',
				'type'        => 'array',
				'items'       => [
					'type'    => 'integer',
					'minimum' => 1,
				],
				'minItems'    => 1,
				'description' => __( 'Attachment IDs. Send this or `trash`.', 'amrlms' ),
			],
			'trash'          => [
				'in'          => 'query',
				'type'        => 'boolean',
				'description' => __( 'Whether to return the usage of every attachment in the trash. Send this or `attachment_ids`.', 'amrlms' ),
			],
		];
	}

	/**
	 * Returns whether the request asks for every attachment in the trash. A `trash` of `false` counts as not sending it.
	 *
	 * The arg is a boolean, so WordPress has already turned `"true"` and `"false"` into booleans.
	 *
	 * @since 5.3.0
	 *
	 * @param WP_REST_Request $request The REST request object.
	 *
	 * @phpstan-param WP_REST_Request<array<string,mixed>> $request
	 *
	 * @return bool
	 */
	private function wants_trash( WP_REST_Request $request ): bool {
		return true === $request->get_param( 'trash' );
	}

	/**
	 * Returns the attachment IDs the request names: the IDs it sends, or every attachment in the trash.
	 *
	 * @since 5.3.0
	 *
	 * @param WP_REST_Request $request The REST request object.
	 *
	 * @phpstan-param WP_REST_Request<array<string,mixed>> $request
	 *
	 * @return int[]
	 */
	private function requested_ids( WP_REST_Request $request ): array {
		if ( $this->wants_trash( $request ) ) {
			return $this->usage->trashed_ids();
		}

		$ids = $request->get_param( 'attachment_ids' );

		return array_values( array_unique( array_map( [ Cast::class, 'to_int' ], is_array( $ids ) ? $ids : [] ) ) );
	}
}
