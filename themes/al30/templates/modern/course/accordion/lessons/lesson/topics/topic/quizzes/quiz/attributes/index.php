<?php
/**
 * View: Course Accordion Topic Quiz - Attributes.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>
<div class="al-accordion__item-attributes al-accordion__item-attributes--topic-quiz">
	<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/quizzes/quiz/attributes/virtual' ); ?>

	<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/quizzes/quiz/attributes/in-person' ); ?>

	<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/quizzes/quiz/attributes/available-on' ); ?>
</div>
