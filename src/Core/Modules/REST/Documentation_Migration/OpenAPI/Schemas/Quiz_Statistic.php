<?php
/**
 * AmrLms Quiz Statistic OpenAPI Schema Class.
 *
 * @since 5.0.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Schemas;

use AMRLMS_Post_Types;

/**
 * Class that provides AmrLms Quiz Statistic OpenAPI schema.
 *
 * @since 5.0.0
 */
class Quiz_Statistic {
	/**
	 * Returns the OpenAPI response schema for a AmrLms Quiz Statistic.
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
		return [
			'type'       => 'object',
			'properties' => [
				'id'                => [
					'description' => esc_html__( 'Statistics Ref ID.', 'amrlms' ),
					'type'        => 'integer',
					'example'     => 123,
				],
				'quiz'              => [
					'description' => sprintf(
						// translators: %s: quiz label.
						esc_html_x(
							'%s ID.',
							'placeholder: Quiz label',
							'amrlms'
						),
						amrlms_get_custom_label( 'quiz' )
					),
					'type'        => 'integer',
					'example'     => 456,
				],
				'user'              => [
					'description' => esc_html__( 'User ID.', 'amrlms' ),
					'type'        => 'integer',
					'example'     => 789,
				],
				'date'              => [
					'description' => esc_html__( 'Date in local timezone.', 'amrlms' ),
					'type'        => 'string',
					'format'      => 'date-time',
					'example'     => '2025-10-07T18:06:03',
				],
				'date_gmt'          => [
					'description' => esc_html__( 'Date in GMT timezone.', 'amrlms' ),
					'type'        => 'string',
					'format'      => 'date-time',
					'example'     => '2025-10-07T18:06:03',
				],
				'answers_correct'   => [
					'description' => esc_html__( 'Answer correct.', 'amrlms' ),
					'type'        => 'integer',
					'example'     => 8,
				],
				'answers_incorrect' => [
					'description' => esc_html__( 'Answer incorrect.', 'amrlms' ),
					'type'        => 'integer',
					'example'     => 2,
				],
				'points_scored'     => [
					'description' => esc_html__( 'Points scored.', 'amrlms' ),
					'type'        => 'integer',
					'example'     => 8,
				],
				'points_total'      => [
					'description' => esc_html__( 'Total points available.', 'amrlms' ),
					'type'        => 'integer',
					'example'     => 10,
				],
				'_links'            => [
					'description' => esc_html__( 'Links to related resources.', 'amrlms' ),
					'type'        => 'object',
					'properties'  => [
						'collection' => [
							'description' => sprintf(
								// translators: %s: quiz label.
								esc_html_x(
									'Link to the collection of %s statistics.',
									'placeholder: Quiz label',
									'amrlms'
								),
								amrlms_get_custom_label_lower( AMRLMS_Post_Types::QUIZ )
							),
							'type'        => 'array',
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href' => [
										'type'   => 'string',
										'format' => 'uri',
									],
								],
							],
							'example'     => [
								'href' => 'https://example.com/wp-json/amrlms/v2/amrlms-quiz/123/statistics',
							],
						],
						'self'       => [
							'description' => sprintf(
								// translators: %s: quiz label.
								esc_html_x(
									'Link to this %s statistic.',
									'placeholder: Quiz label',
									'amrlms'
								),
								amrlms_get_custom_label_lower( 'quiz' )
							),
							'type'        => 'array',
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href' => [
										'type'   => 'string',
										'format' => 'uri',
									],
								],
							],
							'example'     => [
								'href' => 'https://example.com/wp-json/amrlms/v2/amrlms-quiz/123/statistics/456',
							],
						],
						'questions'  => [
							'description' => sprintf(
								// translators: %s: quiz label.
								esc_html_x(
									'Link to the %1$s for this %2$s statistic.',
									'placeholder: Questions label, Quiz label',
									'amrlms'
								),
								amrlms_get_custom_label_lower( 'questions' ),
								amrlms_get_custom_label_lower( 'quiz' )
							),
							'type'        => 'array',
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href'       => [
										'type'   => 'string',
										'format' => 'uri',
									],
									'embeddable' => [
										'type'    => 'boolean',
										'default' => true,
									],
								],
							],
							'example'     => [
								'href' => 'https://example.com/wp-json/amrlms/v2/amrlms-quiz/123/statistics/456/questions',
							],
						],
						'quiz'       => [
							'description' => sprintf(
								// translators: %s: quiz label.
								esc_html_x(
									'Link to the %s.',
									'placeholder: Quiz label',
									'amrlms'
								),
								amrlms_get_custom_label_lower( 'quiz' )
							),
							'type'        => 'array',
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href'       => [
										'type'   => 'string',
										'format' => 'uri',
									],
									'embeddable' => [
										'type'    => 'boolean',
										'default' => true,
									],
								],
							],
							'example'     => [
								'href' => 'https://example.com/wp-json/amrlms/v2/amrlms-quiz/123',
							],
						],
						'user'       => [
							'description' => esc_html__( 'Link to the user.', 'amrlms' ),
							'type'        => 'array',
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href'       => [
										'type'   => 'string',
										'format' => 'uri',
									],
									'embeddable' => [
										'type'    => 'boolean',
										'default' => true,
									],
								],
							],
							'example'     => [
								'href' => 'https://example.com/wp-json/wp/v2/users/789',
							],
						],
					],
				],
			],
			'required'   => [
				'id',
				'quiz',
				'user',
				'date_gmt',
				'answers_correct',
				'answers_incorrect',
				'points_scored',
				'points_total',
				'_links',
			],
		];
	}
}
