<?php
/**
 * View: Lesson Accordion Quizzes - Quiz.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
?>
<div class="al-accordion__item al-accordion__item--quiz">
	<?php $this->template( 'modern/lesson/accordion/quizzes/quiz/icon' ); ?>

	<div class="al-accordion__item-header al-accordion__item-header--quiz">
		<?php $this->template( 'modern/lesson/accordion/quizzes/quiz/title' ); ?>

		<?php $this->template( 'modern/lesson/accordion/quizzes/quiz/attributes' ); ?>
	</div>
</div>
