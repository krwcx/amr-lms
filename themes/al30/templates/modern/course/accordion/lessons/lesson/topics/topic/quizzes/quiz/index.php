<?php
/**
 * View: Course Accordion Topic Quizzes - Quiz.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Quiz     $quiz Quiz model object.
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Quiz;
use AmrLms\Core\Template\Template;

?>
<div class="al-accordion__item al-accordion__item--topic-quiz">
	<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/quizzes/quiz/icon' ); ?>

	<div class="al-accordion__item-header al-accordion__item-header--topic-quiz">
		<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/quizzes/quiz/title' ); ?>

		<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/quizzes/quiz/attributes' ); ?>
	</div>
</div>
