<?php
/**
 * AmrLms Course OpenAPI Schema Class.
 *
 * @since 4.25.2
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Schemas;

/**
 * Class that provides AmrLms Course OpenAPI schema.
 *
 * @since 4.25.2
 */
class Course extends WP_Post {
	/**
	 * Returns the OpenAPI response schema for a AmrLms Course.
	 *
	 * @since 4.25.2
	 *
	 * @return array{
	 *     type: string,
	 *     properties: array<string,array<string,mixed>>,
	 *     required: array<string>,
	 * }
	 */
	public static function get_schema(): array {
		// Get the base WP_Post schema.
		$base_schema = parent::get_schema();

		$course_singular_lowercase = amrlms_get_custom_label_lower( 'course' );
		$course_plural_lowercase   = amrlms_get_custom_label_lower( 'courses' );
		$course_singular           = amrlms_get_custom_label( 'course' );
		$exam_singular_lowercase   = amrlms_get_custom_label_lower( 'exam' );

		// Add AmrLms Course specific properties based on actual API response.
		$course_properties = [
			// Course pricing and enrollment.
			'price_type'                          => [
				'type'        => 'string',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'The %s price type. See amrlms/v2/price-types for available price types.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => 'closed',
			],
			'course_product'                      => [
				'type'        => 'integer',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'The WooCommerce product ID used to sell the %s.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => 0,
			],

			// Course materials.
			'materials_enabled'                   => [
				'type'        => 'boolean',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'Whether %s materials are enabled.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => false,
			],
			'materials'                           => [
				'type'        => 'object',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( '%s materials information.', 'amrlms' ),
					$course_singular
				),
				'properties'  => [
					'rendered' => [
						'type'        => 'string',
						'description' => __( 'The rendered materials content.', 'amrlms' ),
						'example'     => '',
						'readOnly'    => true,
					],
				],
			],
			'materials_non_enrolled'              => [
				'type'        => 'boolean',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'Whether %s materials are visible to non-enrolled users. False if only visible to enrolled users.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => true,
			],

			// Course exam and progression.
			'exam_challenge'                      => [
				'type'        => 'integer',
				'description' => sprintf(
					/* translators: %1$s: Exam label (lowercase), %2$s: Course label (lowercase) */
					__( 'The ID of the set %1$s for the %2$s.', 'amrlms' ),
					$exam_singular_lowercase,
					$course_singular_lowercase
				),
				'example'     => 0,
			],
			'disable_content_table'               => [
				'type'        => 'boolean',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'Whether the %s content is always visible or only visible to enrollees. False if only visible to enrollees.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => false,
			],
			'lessons_per_page'                    => [
				'type'        => 'boolean',
				'description' => sprintf(
					/* translators: %1$s: Course label (lowercase), %2$s: Lesson label (lowercase) */
					__( 'Whether a %1$s-specific %2$s and %3$s per page setting is enabled.', 'amrlms' ),
					$course_singular_lowercase,
					amrlms_get_custom_label_lower( 'lesson' ),
					amrlms_get_custom_label_lower( 'topic' )
				),
				'example'     => false,
			],
			'lesson_per_page_custom'              => [
				'type'        => 'integer',
				'description' => sprintf(
					/* translators: %s: Lesson label (lowercase) */
					__( 'Custom %s per page setting.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'lesson' )
				),
				'example'     => 1,
			],
			'topic_per_page_custom'               => [
				'type'        => 'integer',
				'description' => sprintf(
					/* translators: %s: Topic label (lowercase) */
					__( 'Custom %s per page setting.', 'amrlms' ),
					amrlms_get_custom_label_lower( 'topic' )
				),
				'example'     => 2,
			],

			// Course prerequisites.
			'requirements_for_enrollment'         => [
				'type'        => 'string',
				'description' => sprintf(
					/* translators: %1$s: Course label (lowercase), %2$s: Course label (lowercase, plural) */
					__( 'Requirements for %1$s enrollment. Empty string means no restrictions and students have access without prerequisite restrictions. "course_prerequisite_enabled" means prerequisite %2$s must be completed first. "course_points_enabled" means a specific number of %1$s points are required for access.', 'amrlms' ),
					$course_singular_lowercase,
					$course_plural_lowercase
				),
				'example'     => '',
				'enum'        => [ '', 'course_prerequisite_enabled', 'course_points_enabled' ],
			],
			'prerequisite_enabled'                => [
				'type'        => 'boolean',
				'description' => __( 'Whether prerequisites are the set requirement for access.', 'amrlms' ),
				'example'     => false,
			],
			'prerequisite_compare'                => [
				'type'        => 'string',
				'description' => __( 'How to compare prerequisites (ANY or ALL).', 'amrlms' ),
				'enum'        => [ 'ANY', 'ALL' ],
				'example'     => 'ANY',
			],
			'prerequisites'                       => [
				'type'        => 'array',
				'description' => sprintf(
					/* translators: %1$s: Course label (lowercase) */
					__( 'List of %1$s prerequisites by %1$s ID.', 'amrlms' ),
					$course_singular_lowercase
				),
				'items'       => [
					'type' => 'integer',
				],
				'example'     => [ 1, 2, 3 ],
			],

			// Course points.
			'points_enabled'                      => [
				'type'        => 'boolean',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'Whether %s points are the set requirement for access.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => false,
			],
			'points_access'                       => [
				'type'        => 'string',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'Points required for %s access.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => '',
			],
			'points_amount'                       => [
				'type'        => 'string',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'Points awarded for %s completion.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => '',
			],

			// Course progression and expiration.
			'progression_disabled'                => [
				'type'        => 'boolean',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'Whether %s progression is is linear or freeform. False if linear, true if freeform.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => false,
			],
			'expire_access'                       => [
				'type'        => 'boolean',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'Whether %s access expires.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => true,
			],
			'expire_access_days'                  => [
				'type'        => 'integer',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'Number of days until %s access expires after enrollment.', 'amrlms' ),
					$course_singular_lowercase
				),
				'example'     => 40,
			],
			'expire_access_delete_progress'       => [
				'type'        => 'boolean',
				'description' => __( 'Whether to delete progress when access expires.', 'amrlms' ),
				'example'     => false,
			],

			// Course password.
			'password'                            => [
				'type'        => 'string',
				'description' => __( 'Password if password protected.', 'amrlms' ),
				'example'     => '',
			],

			// Course taxonomies.
			'al_course_category'                  => [
				'type'        => 'array',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( '%s categories.', 'amrlms' ),
					$course_singular_lowercase
				),
				'items'       => [
					'type' => 'integer',
				],
				'example'     => [],
			],
			'al_course_tag'                       => [
				'type'        => 'array',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( '%s tags.', 'amrlms' ),
					$course_singular_lowercase
				),
				'items'       => [
					'type' => 'integer',
				],
				'example'     => [],
			],

			// Course links (extending WP_Post _links).
			'_links'                              => [
				'type'        => 'object',
				'description' => sprintf(
					/* translators: %s: Course label (lowercase) */
					__( 'HAL links for the %s (extends WP_Post links).', 'amrlms' ),
					$course_singular_lowercase
				),
				'properties'  => [
					'about'               => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'href' => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
							],
						],
					],
					'version-history'     => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'count' => [
									'type'        => 'integer',
									'description' => __( 'Number of revisions.', 'amrlms' ),
								],
								'href'  => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
							],
						],
					],
					'predecessor-version' => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'id'   => [
									'type'        => 'integer',
									'description' => __( 'The revision ID.', 'amrlms' ),
								],
								'href' => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
							],
						],
					],
					'price-types'         => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'href'       => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
								'embeddable' => [
									'type'        => 'boolean',
									'description' => __( 'Whether the link is embeddable.', 'amrlms' ),
								],
							],
						],
					],
					'prerequisites'       => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'href'       => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
								'embeddable' => [
									'type'        => 'boolean',
									'description' => __( 'Whether the link is embeddable.', 'amrlms' ),
								],
							],
						],
					],
					'steps'               => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'href'       => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
								'embeddable' => [
									'type'        => 'boolean',
									'description' => __( 'Whether the link is embeddable.', 'amrlms' ),
								],
							],
						],
					],
					'users'               => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'href'       => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
								'embeddable' => [
									'type'        => 'boolean',
									'description' => __( 'Whether the link is embeddable.', 'amrlms' ),
								],
							],
						],
					],
					'groups'              => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'href'       => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
								'embeddable' => [
									'type'        => 'boolean',
									'description' => __( 'Whether the link is embeddable.', 'amrlms' ),
								],
							],
						],
					],
					'wp:attachment'       => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'href' => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
							],
						],
					],
					'wp:term'             => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'taxonomy'   => [
									'type'        => 'string',
									'description' => __( 'The taxonomy name.', 'amrlms' ),
								],
								'href'       => [
									'type'        => 'string',
									'description' => __( 'The link URL.', 'amrlms' ),
								],
								'embeddable' => [
									'type'        => 'boolean',
									'description' => __( 'Whether the link is embeddable.', 'amrlms' ),
								],
							],
						],
					],
					'curies'              => [
						'type'  => 'array',
						'items' => [
							'type'       => 'object',
							'properties' => [
								'name'      => [
									'type'        => 'string',
									'description' => __( 'The curie name.', 'amrlms' ),
								],
								'href'      => [
									'type'        => 'string',
									'description' => __( 'The curie href template.', 'amrlms' ),
								],
								'templated' => [
									'type'        => 'boolean',
									'description' => __( 'Whether the href is templated.', 'amrlms' ),
								],
							],
						],
					],
				],
			],
		];

		$links = $course_properties['_links']['properties'];
		unset( $course_properties['_links'] );

		// Merge the base schema properties with course-specific properties.
		$base_schema['properties'] = array_merge(
			$base_schema['properties'],
			$course_properties
		);

		$base_links = is_array( $base_schema['properties']['_links']['properties'] ) ? $base_schema['properties']['_links']['properties'] : [];

		// Merge the _links properties to extend WP_Post links instead of overwriting them.
		$base_schema['properties']['_links']['properties'] = array_merge(
			$base_links,
			$links
		);

		// Add course-specific required fields.
		$base_schema['required'] = array_unique(
			array_merge(
				$base_schema['required'],
				[
					'price_type',
					'course_product',
					'materials_enabled',
					'materials',
					'materials_non_enrolled',
					'exam_challenge',
					'disable_content_table',
					'lessons_per_page',
					'lesson_per_page_custom',
					'topic_per_page_custom',
					'requirements_for_enrollment',
					'prerequisite_enabled',
					'prerequisite_compare',
					'prerequisites',
					'points_enabled',
					'points_access',
					'points_amount',
					'progression_disabled',
					'expire_access',
					'expire_access_days',
					'expire_access_delete_progress',
					'password',
					'al_course_category',
					'al_course_tag',
				]
			)
		);

		return $base_schema;
	}
}
