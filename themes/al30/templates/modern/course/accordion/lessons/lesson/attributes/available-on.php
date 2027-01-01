<?php
/**
 * View: Course Accordion Lesson Attribute - Available On.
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

$available_on = $lesson->get_available_on_date();

if ( is_null( $available_on ) ) {
	return;
}

$tooltip = sprintf(
	// translators: %s: Date when a lesson will be available.
	esc_html_x( 'Available %s', '%s: Date when a lesson will be available', 'amrlms' ),
	esc_html( amrlms_adjust_date_time_display( $available_on ) )
);

?>
<div
	class="al-accordion__item-attribute al-accordion__item-attribute--available-on al-accordion__item-attribute--collapsible al-tooltip al-tooltip--modern"
	tabindex="0"
>
	<?php
	$this->template(
		'components/icons/clock',
		[
			'classes'        => [ 'al-accordion__item-attribute-icon al-accordion__item-attribute-icon--available-on' ],
			'is_aria_hidden' => true,
		]
	);
	?>

	<span
		class="al-accordion__item-attribute-label al-accordion__item-attribute-label--available-on al-accordion__item-attribute-label--collapsible al-tooltip__text"
		role="tooltip"
	>
		<?php echo esc_html( $tooltip ); ?>
	</span>
</div>
