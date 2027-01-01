<?php
/**
 * View: Course Accordion Topic Attribute - In-Person.
 *
 * @since 4.21.0
 * @version 4.21.3
 *
 * @var Topic    $topic Topic model.
 * @var Template $this  Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Topic;
use AmrLms\Core\Template\Template;

if (
	! $topic->is_external()
	|| ! $topic->is_in_person()
) {
	return;
}

$tooltip = __( 'In-Person (Optional)', 'amrlms' );

if ( $topic->is_attendance_required() ) {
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
