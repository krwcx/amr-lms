<?php
/**
 * View: Course Sidebar.
 *
 * @since 4.6.0
 * @version 4.15.1
 *
 * @var Course   $course      Course model.
 * @var WP_User  $user        Current User.
 * @var bool     $is_enrolled An indicator if the user is enrolled in the course.
 * @var Template $this        Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

/** NOTICE: This code is currently under development and may not be stable.
 *  Its functionality, behavior, and interfaces may change at any time without notice.
 *  Please refrain from using it in production or other critical systems.
 *  By using this code, you assume all risks and liabilities associated with its use.
 *  Thank you for your understanding and cooperation.
 **/

use AmrLms\Core\Models\Course;
use AmrLms\Core\Template\Template;
?>
<aside class="al-layout__sidebar">
	<div class="al-layout__sidebar-content">
		<?php
		if ( $is_enrolled ) {
			$this->template(
				'components/progress-bar',
				[
					'value' => '0', // TODO: Add the progress value.
					'label' => sprintf(
						// translators: placeholders: completed steps number, total steps number, steps label.
						esc_html_x( '%1$d/%2$d %3$s', 'placeholders: completed steps number, total steps number, steps label', 'amrlms' ),
						esc_html( (string) $course->get_completed_steps_number( $user ) ), // TODO: Refactor later when we have a decision.
						esc_html( (string) $course->get_total_steps_number() ), // TODO: Refactor later when we have a decision.
						esc_html__( 'Steps', 'amrlms' ) // TODO: Refactor later when we have a decision.
					),
				]
			);
		} else {
			$this->template( 'components/pricing' );

			$this->template( 'components/enrollment-button' );
		}
		?>

		<?php $this->template( 'components/instructors' ); ?>
	</div>
</aside>
