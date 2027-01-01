<?php
/**
 * View: Course Accordion.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var bool     $is_content_visible Whether the content is visible.
 * @var Course   $course             Course model object.
 * @var Lesson[] $lessons            Array of lesson model objects.
 * @var Quiz[]   $final_quizzes      Array of quiz model objects.
 * @var Template $this               Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Lesson;
use AmrLms\Core\Models\Quiz;
use AmrLms\Core\Models\Course;
use AmrLms\Core\Template\Template;

if (
	! $is_content_visible
	|| (
		empty( $lessons )
		&& empty( $final_quizzes )
	)
) {
	return;
}
?>
<div
	class="al-accordion al-accordion--course"
	data-js="amrlms-view"
	data-amrlms-breakpoints="<?php echo esc_attr( $this->get_breakpoints_json() ); ?>"
	data-amrlms-breakpoint-pointer="<?php echo esc_attr( $this->get_breakpoint_pointer() ); ?>"
>
	<?php $this->template( 'modern/course/accordion/header' ); ?>

	<div class="al-accordion__content">
		<?php $this->template( 'modern/course/accordion/lessons' ); ?>

		<?php $this->template( 'modern/course/accordion/final-quizzes' ); ?>
	</div>
</div>

<?php
$this->template( 'components/breakpoints', [ 'is_initial_load' => true ] );
