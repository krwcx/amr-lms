<?php
/**
 * View: Course Accordion - Final Quizzes.
 *
 * @since 4.21.0
 * @version 4.24.0
 *
 * @var Quiz[]   $final_quizzes Array of quiz model objects.
 * @var Template $this          Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;
use AmrLms\Core\Models\Quiz;

if ( count( $final_quizzes ) <= 0 ) {
	return;
}

?>
<div class="al-accordion__section al-accordion__section--quizzes">
	<?php $this->template( 'modern/course/accordion/final-quizzes/heading' ); ?>

	<div class="al-accordion__items al-accordion__items--quizzes">
		<?php foreach ( $final_quizzes as $quiz ) : ?>
			<?php $this->template( 'modern/course/accordion/final-quizzes/quiz', [ 'quiz' => $quiz ] ); ?>
		<?php endforeach; ?>
	</div>
</div>

