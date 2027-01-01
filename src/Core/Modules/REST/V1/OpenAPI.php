<?php
/**
 * OpenAPI helper class for generating OpenAPI documentation.
 *
 * Provides helper methods for generating OpenAPI documentation schemas.
 *
 * @since 4.25.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\V1;

/**
 * OpenAPI helper class for generating OpenAPI documentation.
 *
 * @since 4.25.0
 */
class OpenAPI {
	/**
	 * The name of the cookie security scheme.
	 *
	 * @since 4.25.0
	 *
	 * @var string
	 */
	public static string $security_scheme_cookie = 'cookieAuth';

	/**
	 * The name of the nonce security scheme.
	 *
	 * @since 4.25.0
	 *
	 * @var string
	 */
	public static string $security_scheme_nonce = 'nonceAuth';

	/**
	 * The name of the experimental security scheme.
	 *
	 * @since 4.25.0
	 *
	 * @var string
	 */
	public static string $security_scheme_experimental = 'experimentalAuth';

	/**
	 * Returns the base OpenAPI specification structure.
	 *
	 * @since 4.25.0
	 *
	 * @return array{
	 *      openapi: string,
	 *      info: array<string, mixed>,
	 *      servers: list<array<string, mixed>>,
	 *      paths: array{},
	 *      components: array{schemas: array<string,array<string,mixed>>, securitySchemes: array<string,array<string,string>>}
	 *  }
	 */
	public static function get_base_spec(): array {
		return [
			'openapi'    => '3.0.0',
			'info'       => [
				'title'       => __( 'Amr LMS REST API', 'amrlms' ),
				'description' => __( 'Provides programmatic access to Amr LMS plugin features via a RESTful API. This specification is versioned according to the Amr LMS plugin release.', 'amrlms' ),
				'version'     => AMRLMS_VERSION,
				'contact'     => [
					'name' => 'Amr LMS',
					'url'  => '',
				],
				'license'     => [
					'name' => 'GPL v2 or later',
					'url'  => 'https://www.gnu.org/licenses/gpl-2.0.html',
				],
			],
			'servers'    => [
				[
					'url'         => rtrim( rest_url(), '/' ),
					'description' => __( 'Amr LMS REST API Server', 'amrlms' ),
				],
			],
			'paths'      => [],
			'components' => [
				'schemas'         => self::get_common_schemas(),
				'securitySchemes' => self::get_security_schemes(),
			],
		];
	}

	/**
	 * Returns common schemas used across endpoints.
	 *
	 * @since 4.25.0
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function get_common_schemas(): array {
		/**
		 * Filters the common schemas used across endpoints.
		 *
		 * @since 4.25.0
		 *
		 * @param array<string,array<string,mixed>> $schemas The common schemas.
		 *
		 * @return array<string,array<string,mixed>>
		 */
		return apply_filters(
			'amrlms_rest_v1_common_schemas',
			[
				'SuccessResponse' => [
					'type'       => 'object',
					'properties' => [
						'success' => [
							'type'        => 'boolean',
							'description' => __( 'Indicates if the request was successful.', 'amrlms' ),
							'example'     => true,
						],
						'data'    => [
							'type'        => 'object',
							'description' => __( 'The response data.', 'amrlms' ),
						],
						'message' => [
							'type'        => 'string',
							'description' => __( 'Optional success message.', 'amrlms' ),
							'example'     => __( 'Operation completed successfully.', 'amrlms' ),
						],
					],
					'required'   => [ 'success' ],
				],
				'ErrorResponse'   => [
					'oneOf' => [
						[
							'type'        => 'object',
							'description' => __( 'WordPress WP_Error format.', 'amrlms' ),
							'properties'  => [
								'code'    => [
									'type'        => 'string',
									'description' => __( 'Error code.', 'amrlms' ),
									'example'     => 'rest_error',
								],
								'message' => [
									'type'        => 'string',
									'description' => __( 'Error message.', 'amrlms' ),
									'example'     => __( 'An error occurred.', 'amrlms' ),
								],
								'data'    => [
									'type'        => 'object',
									'description' => __( 'Error data containing status and additional information.', 'amrlms' ),
									'properties'  => [
										'status' => [
											'type'        => 'integer',
											'description' => __( 'HTTP status code.', 'amrlms' ),
											'example'     => 400,
										],
									],
									'required'    => [ 'status' ],
								],
							],
							'required'    => [ 'code', 'message', 'data' ],
						],
						[
							'type'        => 'object',
							'description' => __( 'WP_REST_Response format.', 'amrlms' ),
							'properties'  => [
								'success' => [
									'type'        => 'boolean',
									'description' => __( 'Indicates if the request was successful.', 'amrlms' ),
									'example'     => false,
								],
								'code'    => [
									'type'        => 'string',
									'description' => __( 'Error code.', 'amrlms' ),
									'example'     => 'rest_error',
								],
								'message' => [
									'type'        => 'string',
									'description' => __( 'Error message.', 'amrlms' ),
									'example'     => __( 'An error occurred.', 'amrlms' ),
								],
								'data'    => [
									'type'        => 'object',
									'description' => __( 'Optional error data.', 'amrlms' ),
								],
							],
							'required'    => [ 'success', 'code', 'message' ],
						],
					],
				],
			]
		);
	}

	/**
	 * Returns security schemes for authentication.
	 *
	 * @since 4.25.0
	 *
	 * @return array<string,array<string,string>>
	 */
	public static function get_security_schemes(): array {
		return [
			self::$security_scheme_cookie       => [
				'type'        => 'apiKey',
				'in'          => 'cookie',
				'name'        => 'wordpress_logged_in',
				'description' => __( 'WordPress authentication cookie.', 'amrlms' ),
			],
			self::$security_scheme_nonce        => [
				'type'        => 'apiKey',
				'in'          => 'header',
				'name'        => 'X-WP-Nonce',
				'description' => __( 'WordPress nonce for CSRF protection.', 'amrlms' ),
			],
			self::$security_scheme_experimental => [
				'type'        => 'apiKey', // While this doesn't feel like an API Key, this is closest thing that OpenAPI provides.
				'in'          => 'header',
				'name'        => 'AmrLms-Experimental-Rest-Api',
				'description' => __( 'Amr LMS Experimental REST API header for access to experimental endpoints.', 'amrlms' ),
			],
		];
	}

	/**
	 * Generates parameter schema for common parameters.
	 *
	 * @since 4.25.0
	 *
	 * @param string $type Parameter type (quantity, meta, etc.).
	 *
	 * @return array<string,mixed>
	 */
	public static function get_parameter_schema( string $type ): array {
		switch ( $type ) {
			// @TODO: Add more parameter types in the future.
			default:
				return [
					'type'        => 'string',
					'description' => __( 'Parameter value.', 'amrlms' ),
				];
		}
	}

	/**
	 * Generates tags for endpoint categorization.
	 *
	 * @since 4.25.0
	 *
	 * @return array<string,array<string,string>>
	 */
	public static function get_tags(): array {
		return []; // @TODO: Add tags in the future.
	}
}
