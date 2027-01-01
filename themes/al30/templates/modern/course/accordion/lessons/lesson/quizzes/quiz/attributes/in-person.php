<?php
/**
 * View: Course Accordion Lesson Quiz Attribute - In-Person.
 *
 * @since 4.21.0
 * @version 4.21.3
 *
 * @var Quiz     $quiz The quiz object.
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Quiz;
use AmrLms\Core\Template\Template;

if (
	! $quiz->is_external()
	|| ! $quiz->is_in_person()
) {
	return;
}

$tooltip = __( 'In-Person (Optional)', 'amrlms' );

if ( $quiz->is_attendance_required() ) {
	$tooltip = __( 'In-Person (Required)', 'amrlms' );
}

?>
<div
	class="al-accordion__item-attribute al-accordion__item-attribute--in-person al-accordion__item-attribute--collapsed al-tooltip al-tooltip--modern"
	tabindex="0"
>

	<?php
	$this->template(
		'components/icons/person',
		[
			'classes'        => [ 'al-accordion__item-attribute-icon' ],
			'is_aria_hidden' => true,
		]
	);
	?>

	<span
		class="al-accordion__item-attribute-label al-accordion__item-attribute-label--in-person al-accordion__item-attribute-label--collapsed al-tooltip__text"
		role="tooltip"
	>
		<?php echo esc_html( $tooltip ); ?>
	</span>
</div>
