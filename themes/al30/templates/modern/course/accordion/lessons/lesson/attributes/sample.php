<?php
/**
 * View: Course Accordion Lesson Attribute - Sample.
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

if ( ! $lesson->is_sample() ) {
	return;
}

$tooltip = sprintf(
	// translators: %s: Lesson custom label.
	esc_html__( 'Sample %s', 'amrlms' ),
	esc_html( amrlms_get_custom_label( 'lesson' ) ),
);

?>
<div
	class="al-accordion__item-attribute al-accordion__item-attribute--sample al-accordion__item-attribute--collapsible al-tooltip al-tooltip--modern"
	tabindex="0"
>
	<?php
	$this->template(
		'components/icons/lock',
		[
			'classes'        => [ 'al-accordion__item-attribute-icon' ],
			'is_aria_hidden' => true,
		]
	);
	?>

	<span
		class="al-accordion__item-attribute-label al-accordion__item-attribute-label--sample al-accordion__item-attribute-label--collapsible al-tooltip__text"
		role="tooltip"
	>
		<?php echo esc_html( $tooltip ); ?>
	</span>
</div>
