<?php
/**
 * AmrLms AL30 Displays a user's profile quizzes listing.
 *
 * @since 3.0.0
 * @version 4.21.3
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div
	aria-label="<?php esc_attr_e( 'Quizzes', 'amrlms' ); ?>"
	class="al-table-list al-quiz-list"
	role="table"
>
	<div
		class="al-table-list-header al-primary-background"
		role="rowgroup"
	>
		<div
			class="al-table-list-columns"
			role="row"
		>
			<div
				class="al-table-list-title"
				role="columnheader"
			>
				<?php echo AmrLms_Custom_Label::get_label( 'quizzes' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output ?>
			</div> <!--/.al-table-list-title-->

			<?php

			/**
			 * Filters user profile quiz list columns.
			 *
			 * @since 3.0.0
			 *
			 * @param array $quiz_columns An array of quiz list column details array. Column details array can have keys for id and label.
			 */
			$columns = apply_filters(
				'amrlms-profile-quiz-list-columns',
				array(
					array(
						'id'    => 'certificate',
						'label' => __( 'Certificate', 'amrlms' ),
					),
					array(
						'id'    => 'scores',
						'label' => __( 'Score', 'amrlms' ),
					),
					array(
						'id'    => 'stats',
						'label' => __( 'Statistics', 'amrlms' ),
					),
					array(
						'id'    => 'date',
						'label' => __( 'Date', 'amrlms' ),
					),
				)
			);
			foreach ( $columns as $column ) :
				?>
				<div
					class="<?php echo esc_attr( 'al-table-list-column al-column-' . $column['id'] ); ?>"
					role="columnheader"
				>
					<?php echo esc_html( $column['label'] ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div> <!--/.al-table-list-header-->

	<div
		class="al-table-list-items"
		role="rowgroup"
	>
		<?php
		foreach ( $quiz_attempts[ $course_id ] as $k => $quiz_attempt ) :

			amrlms_get_template_part(
				'shortcodes/profile/quiz-row.php',
				array(
					'user_id'           => $user_id,
					'quiz_attempt'      => $quiz_attempt,
					'course_id'         => $course_id,
					'quiz_list_columns' => $columns,
				),
				true
			);

		endforeach;
		?>
	</div> <!--/.al-table-list-items-->

	<div
		class="al-table-list-footer"
		role="rowgroup"
	>
	</div>

</div> <!--/.al-quiz-list-->
