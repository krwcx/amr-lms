<?php
/**
 * View: Course Accordion Lesson Quiz Attribute - Virtual.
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
	|| ! $quiz->is_virtual()
) {
	return;
}

$tooltip = __( 'Virtual (Optional)', 'amrlms' );

if ( $quiz->is_attendance_required() ) {
	$tooltip = __( 'Virtual (Required)', 'amrlms' );
}

?>
<div
	class="al-accordion__item-attribute al-accordion__item-attribute--virtual al-accordion__item-attribute--collapsed al-tooltip al-tooltip--modern"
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
		class="al-accordion__item-attribute-label al-accordion__item-attribute-label--virtual al-accordion__item-attribute-label--collapsed al-tooltip__text"
		role="tooltip"
	>
		<?php echo esc_html( $tooltip ); ?>
	</span>
</div>
