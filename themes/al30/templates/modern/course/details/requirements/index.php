<?php
/**
 * View: Course Details - Requirements.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Course   $course Course model.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Course;
use AmrLms\Core\Template\Template;

// If there are no requirements, return.
if ( ! $course->has_requirements() ) {
	return;
}

?>
<div class="al-details__section al-details__section--requirements">
	<span
		aria-level="3"
		class="al-details__heading"
		role="heading"
	>
		<?php esc_html_e( 'Requirements', 'amrlms' ); ?>
	</span>

	<?php $this->template( 'modern/course/details/requirements/points' ); ?>

	<?php $this->template( 'modern/course/details/requirements/prerequisites' ); ?>
</div>
