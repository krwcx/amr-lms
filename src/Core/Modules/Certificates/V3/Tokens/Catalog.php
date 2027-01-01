<?php
/**
 * Certificate token catalog.
 *
 * @since 5.3.0
 *
 * @package AmrLms\Core
 *
 * cspell:ignore Janey
 */

namespace AmrLms\Core\Modules\Certificates\V3\Tokens;

use AmrLms\Core\Modules\Certificates\V3\Tokens\DTO\Field;

/**
 * Every token a certificate can hold, grouped Learner, Certificate, Course, Group, Quiz and Site, then Custom when a
 * developer adds tokens.
 *
 * @since 5.3.0
 */
final class Catalog {
	/**
	 * Tokens a developer adds.
	 *
	 * @since 5.3.0
	 *
	 * @var Custom_Tokens
	 */
	private Custom_Tokens $custom_tokens;

	/**
	 * Constructor.
	 *
	 * @since 5.3.0
	 *
	 * @param Custom_Tokens $custom_tokens Tokens a developer adds.
	 */
	public function __construct( Custom_Tokens $custom_tokens ) {
		$this->custom_tokens = $custom_tokens;
	}

	/**
	 * Returns the token groups in order, each with its label and its fields.
	 *
	 * A group's label can repeat when a custom label matches another group's, so groups are listed by position.
	 *
	 * @since 5.3.0
	 *
	 * @return array<int,array{label:string,fields:array<int,Field>}>
	 */
	public function groups(): array {
		// Samples are generic dummy data, never a real learner's, as raw values of each field's format. Dates are the time they are read.
		$now = time();

		$course_label = amrlms_get_custom_label( 'course' );
		$group_label  = amrlms_get_custom_label( 'group' );
		$quiz_label   = amrlms_get_custom_label( 'quiz' );

		$groups = [
			[
				'label'  => __( 'Learner', 'amrlms' ),
				'fields' => [
					'learner.full_name'  => [ __( 'Full name', 'amrlms' ), __( 'Jane Doe', 'amrlms' ), Format::TEXT() ],
					'learner.first_name' => [ __( 'First name', 'amrlms' ), __( 'Jane', 'amrlms' ), Format::TEXT() ],
					'learner.last_name'  => [ __( 'Last name', 'amrlms' ), __( 'Doe', 'amrlms' ), Format::TEXT() ],
					'learner.nickname'   => [ __( 'Nickname', 'amrlms' ), __( 'Janey', 'amrlms' ), Format::TEXT() ],
				],
			],
			[
				'label'  => __( 'Certificate', 'amrlms' ),
				'fields' => [
					'certificate.id'                => [ __( 'Certificate ID', 'amrlms' ), '3f2b8c1e-7a4d-4e9b-9c2f-1d5e6a7b8c9d', Format::TEXT() ],
					'certificate.issue_date'        => [ __( 'Issue date', 'amrlms' ), $now, Format::DATE() ],
					'certificate.verification_link' => [ __( 'Verification link', 'amrlms' ), home_url( '/' ), Format::TEXT() ],
				],
			],
			[
				'label'  => $course_label,
				'fields' => [
					'course.title'           => [
						sprintf(
							// translators: %s: Course label.
							__( '%s title', 'amrlms' ),
							$course_label
						),
						__( 'Introduction to Photography', 'amrlms' ),
						Format::TEXT(),
					],
					'course.author'          => [
						sprintf(
							// translators: %s: Course label.
							__( '%s author', 'amrlms' ),
							$course_label
						),
						__( 'John Smith', 'amrlms' ),
						Format::TEXT(),
					],
					'course.completion_date' => [ __( 'Completion date', 'amrlms' ), $now, Format::DATE() ],
					'course.enrollment_date' => [ __( 'Enrollment date', 'amrlms' ), $now, Format::DATE() ],
					'course.time_spent'      => [ __( 'Time spent', 'amrlms' ), 8100, Format::DURATION() ],
				],
			],
			[
				'label'  => $group_label,
				'fields' => [
					'group.title'           => [
						sprintf(
							// translators: %s: Group label.
							__( '%s title', 'amrlms' ),
							$group_label
						),
						__( 'Spring Cohort', 'amrlms' ),
						Format::TEXT(),
					],
					'group.completion_date' => [
						sprintf(
							// translators: %s: Group label.
							__( '%s completion date', 'amrlms' ),
							$group_label
						),
						$now,
						Format::DATE(),
					],
					'group.enrollment_date' => [
						sprintf(
							// translators: %s: Group label.
							__( '%s enrollment date', 'amrlms' ),
							$group_label
						),
						$now,
						Format::DATE(),
					],
				],
			],
			[
				'label'  => $quiz_label,
				'fields' => [
					'quiz.title'           => [
						sprintf(
							// translators: %s: Quiz label.
							__( '%s title', 'amrlms' ),
							$quiz_label
						),
						sprintf(
							// translators: %s: Quiz label.
							__( 'Photography Basics %s', 'amrlms' ),
							$quiz_label
						),
						Format::TEXT(),
					],
					'quiz.percentage'      => [
						sprintf(
							// translators: %s: Quiz label.
							__( '%s percentage', 'amrlms' ),
							$quiz_label
						),
						92,
						Format::PERCENTAGE(),
					],
					'quiz.points'          => [
						sprintf(
							// translators: %s: Quiz label.
							__( '%s points', 'amrlms' ),
							$quiz_label
						),
						[
							'earned' => 45,
							'total'  => 50,
						],
						Format::OUT_OF(),
					],
					'quiz.correct'         => [
						sprintf(
							// translators: %s: Quiz label.
							__( '%s correct answers', 'amrlms' ),
							$quiz_label
						),
						[
							'earned' => 9,
							'total'  => 10,
						],
						Format::OUT_OF(),
					],
					'quiz.grade'           => [
						sprintf(
							// translators: %s: Quiz label.
							__( '%s grade', 'amrlms' ),
							$quiz_label
						),
						true,
						Format::GRADE(),
					],
					'quiz.time_spent'      => [
						sprintf(
							// translators: %s: Quiz label.
							__( '%s time spent', 'amrlms' ),
							$quiz_label
						),
						754,
						Format::DURATION(),
					],
					'quiz.completion_date' => [
						sprintf(
							// translators: %s: Quiz label.
							__( '%s completion date', 'amrlms' ),
							$quiz_label
						),
						$now,
						Format::DATE(),
					],
				],
			],
			[
				'label'  => __( 'Site', 'amrlms' ),
				'fields' => [
					'site.name' => [ __( 'Site name', 'amrlms' ), get_bloginfo( 'name' ), Format::TEXT() ],
				],
			],
		];

		$groups = array_map(
			static function ( array $group ): array {
				$fields = [];

				foreach ( $group['fields'] as $key => [ $label, $sample, $format ] ) {
					$fields[] = new Field(
						[
							'key'    => $key,
							'group'  => $group['label'],
							'label'  => $label,
							'format' => $format,
							'sample' => $sample,
						]
					);
				}

				return [
					'label'  => $group['label'],
					'fields' => $fields,
				];
			},
			$groups
		);

		$custom_label  = __( 'Custom', 'amrlms' );
		$custom_fields = $this->custom_tokens->fields( $custom_label, $groups );

		if ( [] !== $custom_fields ) {
			$groups[] = [
				'label'  => $custom_label,
				'fields' => $custom_fields,
			];
		}

		return $groups;
	}

	/**
	 * Returns every field, keyed by token, in group order.
	 *
	 * @since 5.3.0
	 *
	 * @return array<string,Field>
	 */
	public function fields(): array {
		$fields = [];

		foreach ( $this->groups() as $group ) {
			foreach ( $group['fields'] as $field ) {
				$fields[ $field->key ] = $field;
			}
		}

		return $fields;
	}

	/**
	 * Returns the field of a token, or null when the catalog has no such token.
	 *
	 * @since 5.3.0
	 *
	 * @param string $key Token without its braces, such as `learner.full_name`.
	 *
	 * @return Field|null
	 */
	public function find( string $key ): ?Field {
		return $this->fields()[ $key ] ?? null;
	}
}
