<?php
/**
 * Question Admin Edit screen class file.
 *
 * @since 4.21.4
 *
 * @package AmrLms\Core
 */

namespace AmrLms\Core\Modules\Quiz\Question\Admin;

use AMRLMS_Post_Types;
use AmrLms\Core\Utilities\Cast;
use StellarWP\AmrLms\StellarWP\AdminNotices\AdminNotices;
use StellarWP\AmrLms\StellarWP\SuperGlobals\SuperGlobals;
use WpProQuiz_Model_Question;

/**
 * Question admin edit class.
 *
 * @since 4.21.4
 */
class Edit {
	/**
	 * Returns the matrix sort answer accessibility warning.
	 *
	 * @param bool $with_link Whether to include a link to the AmrLms documentation.
	 *
	 * @since 4.21.4
	 *
	 * @return string
	 */
	public static function get_matrix_sort_answer_accessibility_warning( $with_link = true ): string {
		$warning = sprintf(
				// Translators: %1$s: Question label.
			__(
				'This %1$s type only partially conforms with WCAG AA Accessibility guidelines.',
				'amrlms'
			),
			amrlms_get_custom_label_lower( 'question' ),
		);

		if ( $with_link ) {
			$warning .= sprintf(
				// Translators: %1$s: Opening link tag, %2$s: Closing link tag.
				__( ' %1$sLearn More%2$s', 'amrlms' ),
				'',
				''
			);
		}

		return $warning;
	}

	/**
	 * Registers admin notices.
	 *
	 * @since 4.21.4
	 *
	 * @return void
	 */
	public function register_admin_notices(): void {
		AdminNotices::show(
			'amrlms--matrix-sorting-question-accessibility-notice',
			self::get_matrix_sort_answer_accessibility_warning()
		)
			->on(
				[
					'id'          => amrlms_get_post_type_slug( AMRLMS_Post_Types::QUESTION ),
					'parent_base' => 'edit',
				]
			)
			->when(
				function () {
					$question_post_id = SuperGlobals::get_get_var( 'post' );

					if ( ! $question_post_id ) {
						return false;
					}

					$question = fetchQuestionModel(
						Cast::to_int(
							get_post_meta(
								Cast::to_int( $question_post_id ),
								'question_pro_id',
								true
							)
						)
					);

					return $question instanceof WpProQuiz_Model_Question
						&& $question->getAnswerType() === 'matrix_sort_answer';
				}
			)
			->autoParagraph()
			->asWarning();
	}
}
