<?php
/**
 * View: Course Accordion Topic - Quizzes.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Quiz[]   $quizzes Array of quiz model objects.
 * @var Template $this    Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Quiz;
use AmrLms\Core\Template\Template;

if ( empty( $quizzes ) ) {
	return;
}
?>
<div class="al-accordion__items al-accordion__items--topic-quizzes">
	<?php foreach ( $quizzes as $quiz ) : ?>
		<?php $this->template( 'modern/course/accordion/lessons/lesson/topics/topic/quizzes/quiz', [ 'quiz' => $quiz ] ); ?>
	<?php endforeach; ?>
</div>
