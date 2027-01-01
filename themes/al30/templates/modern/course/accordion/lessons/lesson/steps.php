<?php
/**
 * View: Course Accordion Lesson - Steps.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Lesson   $lesson Lesson model object.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Models\Lesson;

if ( ! $lesson->has_steps() ) {
	return;
}
?>
<div id="al-expand-<?php echo esc_attr( (string) $lesson->get_id() ); ?>" class="al-accordion__item-steps">
	<div class="al-accordion__item-steps-container">
		<?php
		$this->template(
			'modern/course/accordion/lessons/lesson/topics',
			[
				'topics' => $lesson->get_topics(),
			]
		);
		?>

		<?php
		$this->template(
			'modern/course/accordion/lessons/lesson/quizzes',
			[
				'quizzes' => $lesson->get_quizzes(),
			]
		);
		?>
	</div>
</div>
