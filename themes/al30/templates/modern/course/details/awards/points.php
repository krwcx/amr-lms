<?php
/**
 * View: Course Details Awards - Points.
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

$points = $course->get_award_points();

if ( $points <= 0 ) {
	return;
}
?>
<div class="al-details__item">
	<div class="al-details__icon-wrapper">
		<?php
		$this->template(
			'components/icons/points-plus',
			[
				'classes' => [ 'al-details__icon' ],
			]
		);
		?>
	</div>

	<span class="al-details__label al-details__label--points">
		<?php
		printf(
			wp_kses(
				/* translators: %1$s: Points number, %2$s: Course label singular */
				_n(
					'<b>%1$s</b> %2$s Point',
					'<b>%1$s</b> %2$s Points',
					(int) ceil( $points ),
					'amrlms'
				),
				[ 'b' => [] ]
			),
			esc_html( (string) $points ),
			esc_html( amrlms_get_custom_label( 'course' ) )
		);
		?>
	</span>
</div>
