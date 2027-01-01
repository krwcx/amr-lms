<?php
/**
 * View: Group Details Includes - Courses.
 *
 * @since 4.22.0
 * @version 4.22.0
 *
 * @var Group    $group          Group model.
 * @var int      $courses_number Number of courses.
 * @var Template $this           Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Models\Group;

if ( $courses_number <= 0 ) {
	return;
}
?>
<div class="al-details__item">
	<div class="al-details__icon-wrapper">
		<?php
		$this->template(
			'components/icons/course',
			[
				'classes' => [ 'al-details__icon' ],
			]
		);
		?>
	</div>

	<span class="al-details__label al-details__label--courses">
		<?php
		echo esc_html(
			sprintf(
				/* translators: %1$d: Courses number, %2$s: Course label singular, %3$s: Course label plural */
				_n( // phpcs:ignore WordPress.WP.I18n.MismatchedPlaceholders -- It's intentional to allow proper translation.
					'%1$d %2$s',
					'%1$d %3$s',
					$courses_number,
					'amrlms'
				),
				$courses_number,
				amrlms_get_custom_label( 'course' ),
				amrlms_get_custom_label( 'courses' )
			)
		);
		?>
	</span>
</div>
