<?php
/**
 * View: Course Accordion - Lessons.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var array<int, string>                               $sections   Section titles indexed by lesson IDs.
 * @var Course                                           $course     Course model object.
 * @var Lesson[]                                         $lessons    Array of lesson model objects.
 * @var array{lessons: array{paged: int, per_page: int}} $pagination Pagination data.
 * @var Template                                         $this       Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Course;
use AmrLms\Core\Models\Lesson;
use AmrLms\Core\Template\Template;

if ( empty( $lessons ) ) {
	return;
}
?>
<div
	class="al-accordion__section al-accordion__section--lessons"
	data-al-pagination-target="<?php echo esc_attr( AMRLMS_Post_Types::LESSON ); ?>"
>
	<div class="al-accordion__items al-accordion__items--lessons">
		<?php foreach ( $lessons as $lesson ) : ?>
			<?php
			$this->template(
				'modern/course/accordion/section',
				[
					'title' => $sections[ $lesson->get_id() ] ?? '',
				]
			);
			?>

			<?php $this->template( 'modern/course/accordion/lessons/lesson', [ 'lesson' => $lesson ] ); ?>
		<?php endforeach; ?>

		<?php $this->template( 'modern/course/accordion/lessons/pagination' ); ?>
	</div>
</div>
