<?php
/**
 * View: Course Accordion Header - Expand All Button.
 *
 * @since 4.21.0
 * @version 4.21.4
 *
 * @var Course   $course              Course model object.
 * @var Lesson[] $lessons             Lessons.
 * @var bool     $content_is_expanded Whether the content is expanded or not.
 * @var Template $this                Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Lesson;
use AmrLms\Core\Template\Template;
use AmrLms\Core\Models\Course;

if ( empty( $lessons ) ) {
	return;
}

$container_ids = implode(
	' ',
	array_filter(
		array_map(
			function ( Lesson $lesson ): string {
				return $lesson->has_steps() ? "al-expand-{$lesson->get_id()}" : '';
			},
			$lessons
		)
	)
);

if ( empty( $container_ids ) ) {
	return;
}

?>
<button
	aria-controls="<?php echo esc_attr( $container_ids ); ?>"
	aria-expanded="<?php echo $content_is_expanded ? 'true' : 'false'; ?>"
	class="al-accordion__expand-button al-accordion__expand-button--all"
	data-al-collapse-text="<?php esc_attr_e( 'Collapse All', 'amrlms' ); ?>"
	data-al-expand-button="true"
	data-al-expand-text="<?php esc_attr_e( 'Expand All', 'amrlms' ); ?>"
	id="<?php echo esc_attr( 'al-expand-button-' . $course->get_id() ); ?>"
>
	<span
		class="al-accordion__expand-button-text"
		data-al-expand-button-text-element="true"
	>
		<?php esc_html_e( 'Expand All', 'amrlms' ); ?>
	</span>

	<span class="screen-reader-text">
		<?php echo esc_html( amrlms_get_custom_label( 'lessons' ) ); ?>
	</span>

	<?php
	$this->template(
		'components/icons/caret-down',
		[
			'classes'        => [
				'al-accordion__expand-button-icon',
				'al-accordion__expand-button-icon--expand',
			],
			'is_aria_hidden' => true,
		]
	);
	?>
	<?php
	$this->template(
		'components/icons/caret-up',
		[
			'classes'        => [
				'al-accordion__expand-button-icon',
				'al-accordion__expand-button-icon--collapse',
			],
			'is_aria_hidden' => true,
		]
	);
	?>
</button>
