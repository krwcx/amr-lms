<?php
/**
 * View: Lesson Accordion Topic Attribute - Virtual.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Topic    $topic Topic model object.
 * @var Template $this  Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Topic;
use AmrLms\Core\Template\Template;

if (
	! $topic->is_external()
	|| ! $topic->is_virtual()
) {
	return;
}

$tooltip = __( 'Virtual (Optional)', 'amrlms' );

if ( $topic->is_attendance_required() ) {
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
