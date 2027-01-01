<?php
/**
 * AmrLms User Course Progress OpenAPI Schema Class.
 *
 * @since 5.0.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Schemas;

use AMRLMS_Post_Types;
use AmrLms\Core\Mappers\Progress\Post_Type_Status;

/**
 * Class that provides AmrLms User Course Progress OpenAPI schema.
 *
 * @since 5.0.0
 */
class User_Course_Progress {
	/**
	 * Returns the OpenAPI response schema for a AmrLms User Course Progress.
	 *
	 * @since 5.0.0
	 *
	 * @return array{
	 *     type: string,
	 *     properties: array<string,array<string,mixed>>,
	 *     required: array<string>,
	 * }
	 */
	public static function get_schema(): array {
		$course_singular_lowercase = amrlms_get_custom_label_lower( AMRLMS_Post_Types::COURSE );
		$course_singular           = amrlms_get_custom_label( AMRLMS_Post_Types::COURSE );

		return [
			'type'       => 'object',
			'properties' => [
				'course'             => [
					'type'        => 'integer',
					'description' => sprintf(
						// translators: %s: Course label.
						__( '%s ID', 'amrlms' ),
						$course_singular
					),
					'example'     => 456,
				],
				'progress_status'    => [
					'type'        => 'string',
					'description' => sprintf(
						// translators: %s: Course label.
						__( '%s Progress Status', 'amrlms' ),
						$course_singular
					),
					'enum'        => array_keys(
						Post_Type_Status::get_statuses(
							amrlms_get_post_type_slug( AMRLMS_Post_Types::COURSE )
						)
					),
					'example'     => 'in_progress',
				],
				'last_step'          => [
					'type'        => 'integer',
					'description' => __( 'Last completed step', 'amrlms' ),
					'example'     => 99,
				],
				'steps_completed'    => [
					'type'        => 'integer',
					'description' => __( 'Total completed steps', 'amrlms' ),
					'example'     => 1,
				],
				'steps_total'        => [
					'type'        => 'integer',
					'description' => sprintf(
						// translators: %s: Course label.
						__( 'Total %s steps', 'amrlms' ),
						$course_singular_lowercase
					),
					'example'     => 3,
				],
				'date_started_gmt'   => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => __( 'Date started in GMT', 'amrlms' ),
					'example'     => '2025-10-07T18:06:03',
				],
				'date_started'       => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => __( 'Date started', 'amrlms' ),
					'example'     => '2025-10-07T18:06:03',
				],
				'date_completed_gmt' => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => __( 'Date completed in GMT', 'amrlms' ),
					'example'     => '',
				],
				'date_completed'     => [
					'type'        => 'string',
					'format'      => 'date-time',
					'description' => __( 'Date completed', 'amrlms' ),
					'example'     => '',
				],
				'_links'             => [
					'type'        => 'object',
					'description' => sprintf(
						// translators: %s: course label.
						__( 'All links for the user %s progress', 'amrlms' ),
						$course_singular_lowercase
					),
					'properties'  => [
						'self'            => [
							'type'  => 'array',
							'items' => [
								'type'       => 'object',
								'properties' => [
									'href' => [
										'type'        => 'string',
										'description' => __( 'The link URL.', 'amrlms' ),
										'example'     => 'https://localhost/wp-json/amrlms/v2/users/123/course-progress/456',
									],
								],
							],
						],
						'collection'      => [
							'type'  => 'array',
							'items' => [
								'type'       => 'object',
								'properties' => [
									'href' => [
										'type'        => 'string',
										'description' => __( 'The link URL.', 'amrlms' ),
										'example'     => 'https://localhost/wp-json/amrlms/v2/users/123/course-progress',
									],
								],
							],
						],
						'steps'           => [
							'type'  => 'array',
							'items' => [
								'type'       => 'object',
								'properties' => [
									'href'       => [
										'type'        => 'string',
										'description' => __( 'The link URL.', 'amrlms' ),
										'example'     => 'https://localhost/wp-json/amrlms/v2/users/123/course-progress/456/steps',
									],
									'embeddable' => [
										'type'        => 'boolean',
										'description' => __( 'Whether the link is embeddable.', 'amrlms' ),
										'example'     => true,
									],
								],
							],
						],
						'progress_status' => [
							'type'  => 'array',
							'items' => [
								'type'       => 'object',
								'properties' => [
									'href'       => [
										'type'        => 'string',
										'description' => __( 'The link URL.', 'amrlms' ),
										'example'     => 'https://localhost/wp-json/amrlms/v2/progress-status/in-progress',
									],
									'embeddable' => [
										'type'        => 'boolean',
										'description' => __( 'Whether the link is embeddable.', 'amrlms' ),
										'example'     => false,
									],
								],
							],
						],
					],
				],
			],
			'required'   => [
				'course',
				'progress_status',
				'last_step',
				'steps_completed',
				'steps_total',
				'date_started_gmt',
				'date_started',
				'date_completed_gmt',
				'date_completed',
				'_links',
			],
		];
	}
}
