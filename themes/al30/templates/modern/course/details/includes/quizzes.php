<?php
/**
 * View: Course Details Includes - Quizzes.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Course   $course Course model.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Models\Course;

$quizzes_number = $course->get_quizzes_number();

if ( $quizzes_number <= 0 ) {
	return;
}
?>
<div class="al-details__item">
	<div class="al-details__icon-wrapper">
		<?php
		$this->template(
			'components/icons/quiz',
			[
				'classes' => [ 'al-details__icon' ],
			]
		);
		?>
	</div>

	<span class="al-details__label al-details__label--quizzes">
		<?php
		echo esc_html(
			sprintf(
				/* translators: %1$d: Quizzes number, %2$s: Quiz label singular, %3$s: Quiz label plural */
				_n( // phpcs:ignore WordPress.WP.I18n.MismatchedPlaceholders -- It's intentional to allow proper translation.
					'%1$d %2$s',
					'%1$d %3$s',
					$quizzes_number,
					'amrlms'
				),
				$quizzes_number,
				amrlms_get_custom_label( 'quiz' ),
				amrlms_get_custom_label( 'quizzes' )
			)
		);
		?>
	</span>
</div>
