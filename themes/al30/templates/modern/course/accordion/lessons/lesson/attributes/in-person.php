<?php
/**
 * View: Course Accordion Lesson Attribute - In-Person.
 *
 * @since 4.21.0
 * @version 4.21.3
 *
 * @var Lesson   $lesson Lesson model object.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Lesson;
use AmrLms\Core\Template\Template;

if (
	! $lesson->is_external()
	|| ! $lesson->is_in_person()
) {
	return;
}

$tooltip = __( 'In-Person (Optional)', 'amrlms' );

if ( $lesson->is_attendance_required() ) {
	$tooltip = __( 'In-Person (Required)', 'amrlms' );
}

?>
<div
	class="al-accordion__item-attribute al-accordion__item-attribute--in-person al-accordion__item-attribute--collapsible al-tooltip al-tooltip--modern"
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
		class="al-accordion__item-attribute-label al-accordion__item-attribute-label--in-person al-accordion__item-attribute-label--collapsible al-tooltip__text"
		role="tooltip"
	>
		<?php echo esc_html( $tooltip ); ?>
	</span>
</div>
