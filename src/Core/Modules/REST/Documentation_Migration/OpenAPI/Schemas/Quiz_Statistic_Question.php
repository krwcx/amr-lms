<?php
/**
 * AmrLms Quiz Statistic Question OpenAPI Schema Class.
 *
 * @since 5.0.0
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\REST\Documentation_Migration\OpenAPI\Schemas;

use AMRLMS_Post_Types;
use AmrLms\Core\Enums\Models\Question_Type;

/**
 * Class that provides AmrLms Quiz Statistic Question OpenAPI schema.
 *
 * @since 5.0.0
 */
class Quiz_Statistic_Question {
	/**
	 * Returns the OpenAPI response schema for a AmrLms Quiz Statistic Question.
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
		$quiz_singular               = amrlms_get_custom_label( AMRLMS_Post_Types::QUIZ );
		$quiz_singular_lowercase     = amrlms_get_custom_label_lower( AMRLMS_Post_Types::QUIZ );
		$question_singular           = amrlms_get_custom_label( AMRLMS_Post_Types::QUESTION );
		$question_singular_lowercase = amrlms_get_custom_label_lower( AMRLMS_Post_Types::QUESTION );

		return [
			'type'       => 'object',
			'properties' => [
				'id'            => [
					'description' => sprintf(
						// translators: %1$s: question label. %2$s: quiz label.
						esc_html_x(
							'Unique ID for %1$s statistics for a specific %2$s in format "{statistic_id}_{question_pro_id}".',
							'placeholder: question label, placeholder: quiz label',
							'amrlms'
						),
						$question_singular_lowercase,
						$quiz_singular_lowercase,
					),
					'type'        => 'string',
					'example'     => '456_11',
				],
				'statistic'     => [
					'description' => esc_html__( 'Statistics ID.', 'amrlms' ),
					'type'        => 'integer',
					'example'     => 456,
				],
				'quiz'          => [
					'description' => sprintf(
						// translators: %s: quiz label.
						esc_html_x(
							'%s ID',
							'placeholder: Quiz label',
							'amrlms'
						),
						$quiz_singular
					),
					'type'        => 'integer',
					'example'     => 789,
				],
				'question'      => [
					'description' => sprintf(
						// translators: %s: question label.
						esc_html_x(
							'%s ID',
							'placeholder: Question label',
							'amrlms'
						),
						$question_singular
					),
					'type'        => 'integer',
					'example'     => 101,
				],
				'question_type' => [
					'type'        => 'string',
					'description' => sprintf(
						/* translators: %1$s: Question label (lowercase), %2$s: Question types. */
						__( 'The type of %1$s. Options include: %2$s.', 'amrlms' ),
						$question_singular_lowercase,
						implode(
							', ',
							array_map(
								function ( $type ) {
									return "'{$type->getValue()}' ({$type->get_label()})";
								},
								Question_Type::values()
							)
						)
					),
					'example'     => Question_Type::SINGLE_CHOICE()->getValue(),
					'enum'        => array_values(
						array_map(
							function ( $type ) {
								return $type->getValue();
							},
							Question_Type::values()
						)
					),
				],
				'points_scored' => [
					'description' => esc_html__( 'Points scored.', 'amrlms' ),
					'type'        => 'integer',
					'example'     => 5,
				],
				'points_total'  => [
					'description' => esc_html__( 'Points total.', 'amrlms' ),
					'type'        => 'integer',
					'example'     => 10,
				],
				'answers'       => [
					'description'          => sprintf(
						// translators: placeholder: Question label.
						esc_html_x(
							'The collection of %1$s answers. Structure varies by %1$s type.',
							'placeholder: Question label',
							'amrlms'
						),
						$question_singular_lowercase
					),
					'type'                 => 'object',
					'additionalProperties' => [
						'type'        => 'object',
						'description' => sprintf(
							// translators: %1$s: question label.
							esc_html__( 'Answer object with structure depending on %1$s type.', 'amrlms' ),
							$question_singular_lowercase
						),
						'properties'  => [
							'label'         => [
								'type'        => 'string',
								'description' => esc_html__( 'Answer label text.', 'amrlms' ),
							],
							'correct'       => [
								'type'        => 'boolean',
								'description' => esc_html__( 'Whether this answer is correct (for multiple/single choice).', 'amrlms' ),
							],
							'points'        => [
								'type'        => 'integer',
								'description' => esc_html__( 'Points for this answer (for assessment questions).', 'amrlms' ),
							],
							'values'        => [
								'type'                 => 'object',
								'description'          => esc_html__( 'Nested answer values (for free_answer, cloze_answer, matrix_sort_answer).', 'amrlms' ),
								'additionalProperties' => [
									'type'       => 'object',
									'properties' => [
										'label' => [
											'type'        => 'string',
											'description' => esc_html__( 'Value label text.', 'amrlms' ),
										],
									],
								],
							],
							'essay_type'    => [
								'type'        => 'string',
								'description' => esc_html__( 'Essay type (for essay questions).', 'amrlms' ),
							],
							'essay_grading' => [
								'type'        => 'string',
								'description' => esc_html__( 'Essay grading method (for essay questions).', 'amrlms' ),
							],
						],
					],
					'example'              => [
						'12-0' => [
							'label'   => 'Correct Answer 1',
							'correct' => true,
						],
						'12-1' => [
							'label'   => 'Correct Answer 2',
							'correct' => true,
						],
						'12-2' => [
							'label'   => 'Incorrect Answer',
							'correct' => false,
						],
					],
				],
				'student'       => [
					'description' => sprintf(
						// translators: placeholder: Question label.
						esc_html_x(
							'The collection of student submitted %1$s answers. Structure varies by %1$s type. Uses numeric string keys for array-like access for most %1$s types, or single object for essay and assessment %1$s.',
							'placeholder: Question label',
							'amrlms'
						),
						$question_singular_lowercase
					),
					'oneOf'       => [
						[
							'type'                 => 'object',
							'description'          => sprintf(
								// translators: placeholder: Question label.
								esc_html_x(
									'Object with numeric string keys containing student %1$s answers (multiple, single, free_answer, sort_answer, matrix_sort_answer, cloze_answer).',
									'placeholder: Question label',
									'amrlms'
								),
								$question_singular_lowercase
							),
							'additionalProperties' => [
								'type'       => 'object',
								'properties' => [
									'answer_key' => [
										'type'        => 'string',
										'description' => esc_html__( 'Key referencing the answer option.', 'amrlms' ),
									],
									'correct'    => [
										'type'        => 'boolean',
										'description' => esc_html__( 'Whether the student answer is correct.', 'amrlms' ),
									],
									'answer'     => [
										'oneOf'       => [
											[ 'type' => 'boolean' ],
											[ 'type' => 'string' ],
											[ 'type' => 'integer' ],
										],
										'description' => esc_html__( 'Student answer value (boolean for multiple/single choice, string for text answers, integer for essay ID).', 'amrlms' ),
									],
									'value_key'  => [
										'type'        => 'string',
										'description' => esc_html__( 'Value key for matrix sort answers.', 'amrlms' ),
									],
								],
							],
						],
						[
							'type'        => 'object',
							'description' => sprintf(
								// translators: placeholder: Question label.
								esc_html_x(
									'Single answer object for essay %1$s.',
									'placeholder: Question label',
									'amrlms'
								),
								$question_singular_lowercase
							),
							'properties'  => [
								'answer_key' => [
									'type'        => 'string',
									'description' => esc_html__( 'Key referencing the answer option.', 'amrlms' ),
								],
								'essay'      => [
									'type'        => 'integer',
									'description' => esc_html__( 'Essay post ID (for essay questions).', 'amrlms' ),
								],
								'status'     => [
									'type'        => 'string',
									'description' => esc_html__( 'Essay grading status (for essay questions).', 'amrlms' ),
								],
							],
						],
						[
							'type'        => 'object',
							'description' => sprintf(
								// translators: placeholder: Question label.
								esc_html_x(
									'Single answer object for assessment %1$s.',
									'placeholder: Question label',
									'amrlms'
								),
								$question_singular_lowercase
							),
							'properties'  => [
								'answer_key' => [
									'type'        => 'string',
									'description' => esc_html__( 'Key referencing the answer option.', 'amrlms' ),
								],
								'points'     => [
									'type'        => 'integer',
									'description' => esc_html__( 'Points awarded (for assessment questions).', 'amrlms' ),
								],
							],
						],
					],
					'example'     => [
						'0' => [
							'answer_key' => '12-0',
							'correct'    => true,
							'answer'     => true,
						],
						'1' => [
							'answer_key' => '12-1',
							'correct'    => false,
							'answer'     => false,
						],
					],
				],
				'_links'        => [
					'description' => esc_html__( 'REST API links for this resource.', 'amrlms' ),
					'type'        => 'object',
					'properties'  => [
						'collection'     => [
							'type'        => 'array',
							'description' => esc_html__( 'Link to the collection endpoint.', 'amrlms' ),
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href' => [
										'type'        => 'string',
										'format'      => 'uri',
										'description' => esc_html__( 'Collection URL.', 'amrlms' ),
									],
								],
							],
						],
						'self'           => [
							'type'        => 'array',
							'description' => esc_html__( 'Link to this specific resource.', 'amrlms' ),
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href' => [
										'type'        => 'string',
										'format'      => 'uri',
										'description' => esc_html__( 'Self URL.', 'amrlms' ),
									],
								],
							],
						],
						'statistic'      => [
							'type'        => 'array',
							'description' => esc_html__( 'Link to the parent statistic.', 'amrlms' ),
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href' => [
										'type'        => 'string',
										'format'      => 'uri',
										'description' => esc_html__( 'Statistic URL.', 'amrlms' ),
									],
								],
							],
						],
						'question-types' => [
							'type'        => 'array',
							'description' => sprintf(
								// translators: placeholder: Question label.
								esc_html_x(
									'Link to the %1$s type resource.',
									'placeholder: Question label',
									'amrlms'
								),
								$question_singular_lowercase
							),
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href'       => [
										'type'        => 'string',
										'format'      => 'uri',
										'description' => sprintf(
											// translators: placeholder: Question label.
											esc_html_x(
												'%1$s type URL.',
												'placeholder: Question label',
												'amrlms'
											),
											$question_singular
										),
									],
									'embeddable' => [
										'type'        => 'boolean',
										'description' => esc_html__( 'Whether this resource can be embedded.', 'amrlms' ),
									],
								],
							],
						],
						'quiz'           => [
							'type'        => 'array',
							'description' => sprintf(
								// translators: placeholder: Quiz label.
								esc_html_x(
									'Link to the %1$s resource.',
									'placeholder: Quiz label',
									'amrlms'
								),
								$quiz_singular_lowercase
							),
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href'       => [
										'type'        => 'string',
										'format'      => 'uri',
										'description' => sprintf(
											// translators: placeholder: Quiz label.
											esc_html_x(
												'%1$s URL.',
												'placeholder: Quiz label',
												'amrlms'
											),
											$quiz_singular
										),
									],
									'embeddable' => [
										'type'        => 'boolean',
										'description' => esc_html__( 'Whether this resource can be embedded.', 'amrlms' ),
									],
								],
							],
						],
						'question'       => [
							'type'        => 'array',
							'description' => sprintf(
								// translators: placeholder: Question label.
								esc_html_x(
									'Link to the %1$s resource.',
									'placeholder: Question label',
									'amrlms'
								),
								$question_singular_lowercase
							),
							'items'       => [
								'type'       => 'object',
								'properties' => [
									'href'       => [
										'type'        => 'string',
										'format'      => 'uri',
										'description' => sprintf(
											// translators: placeholder: Question label.
											esc_html_x(
												'%1$s URL.',
												'placeholder: Question label',
												'amrlms'
											),
											$question_singular
										),
									],
									'embeddable' => [
										'type'        => 'boolean',
										'description' => esc_html__( 'Whether this resource can be embedded.', 'amrlms' ),
									],
								],
							],
						],
					],
					'example'     => [
						'collection'     => [
							[ 'href' => 'https://localhost/wp-json/amrlms/v2/amrlms-quiz/789/statistics/456/questions' ],
						],
						'self'           => [
							[ 'href' => 'https://localhost/wp-json/amrlms/v2/amrlms-quiz/789/statistics/456/questions/456_101' ],
						],
						'statistic'      => [
							[ 'href' => 'https://localhost/wp-json/amrlms/v2/amrlms-quiz/789/statistics/456' ],
						],
						'question-types' => [
							[
								'href'       => 'https://localhost/wp-json/amrlms/v2/question-types/single',
								'embeddable' => true,
							],
						],
						'quiz'           => [
							[
								'href'       => 'https://localhost/wp-json/amrlms/v2/amrlms-quiz/789',
								'embeddable' => true,
							],
						],
						'question'       => [
							[
								'href'       => 'https://localhost/wp-json/amrlms/v2/amrlms-question/101',
								'embeddable' => true,
							],
						],
					],
				],
			],
			'required'   => [
				'id',
				'statistic',
				'quiz',
				'question',
				'question_type',
				'points_scored',
				'points_total',
				'answers',
				'student',
				'_links',
			],
		];
	}
}
