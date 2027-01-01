<?php
/**
 * View: Course Accordion Lessons - Lesson.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Lesson   $lesson     Lesson model object.
 * @var Template $this       Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Models\Lesson;
?>
<div class="al-accordion__item al-accordion__item--lesson">
	<div class="al-accordion__item-header al-accordion__item-header--lesson">
		<?php $this->template( 'modern/course/accordion/lessons/lesson/title' ); ?>

		<?php $this->template( 'modern/course/accordion/lessons/lesson/attributes' ); ?>
	</div>

	<?php $this->template( 'modern/course/accordion/lessons/lesson/expand-button' ); ?>

	<?php $this->template( 'modern/course/accordion/lessons/lesson/steps' ); ?>
</div>
