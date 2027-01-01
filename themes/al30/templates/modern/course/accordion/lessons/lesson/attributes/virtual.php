<?php
/**
 * View: Course Accordion Lesson Attribute - Virtual.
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
	|| ! $lesson->is_virtual()
) {
	return;
}

$tooltip = __( 'Virtual (Optional)', 'amrlms' );

if ( $lesson->is_attendance_required() ) {
	$tooltip = __( 'Virtual (Required)', 'amrlms' );
}

?>
<div
	class="al-accordion__item-attribute al-accordion__item-attribute--virtual al-accordion__item-attribute--collapsible al-tooltip al-tooltip--modern"
	tabindex="0"
>
	<?php
	$this->template(
		'components/icons/computer',
		[
			'classes'        => [ 'al-accordion__item-attribute-icon' ],
			'is_aria_hidden' => true,
		]
	);
	?>

	<span
		class="al-accordion__item-attribute-label al-accordion__item-attribute-label--virtual al-accordion__item-attribute-label--collapsible al-tooltip__text"
		role="tooltip"
	>
		<?php echo esc_html( $tooltip ); ?>
	</span>
</div>
