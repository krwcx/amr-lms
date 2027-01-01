<?php
/**
 * View: Course Accordion Lesson Topics - Topic.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Topic    $topic Topic model object.
 * @var Template $this  Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Topic;
use AmrLms\Core\Template\Template;
?>
<div class="al-accordion__item al-accordion__item--lesson-topic">
	<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/icon' ); ?>

	<div class="al-accordion__item-header al-accordion__item-header--lesson-topic">
		<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/title' ); ?>

		<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/attributes' ); ?>

		<?php
		$this->template(
			'modern/course/accordion/lessons/lesson/topics/topic/quizzes',
			[
				'quizzes' => $topic->get_quizzes(),
			]
		);
		?>

	</div>
</div>
