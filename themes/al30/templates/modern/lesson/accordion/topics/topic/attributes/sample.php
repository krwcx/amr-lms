<?php
/**
 * View: Lesson Accordion Topic Attribute - Sample.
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

if ( ! $topic->is_sample() ) {
	return;
}

$tooltip = sprintf(
	// translators: %s: Topic custom label.
	esc_html__( 'Sample %s', 'amrlms' ),
	esc_html( amrlms_get_custom_label( 'topic' ) ),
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
