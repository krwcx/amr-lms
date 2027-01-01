<?php
/**
 * View: Lesson Accordion Topic - Expand Button.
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

if ( $topic->get_quizzes_number() <= 0 ) {
	return;
}
?>
<button
	aria-controls="<?php echo esc_attr( 'al-expand-' . $topic->get_id() ); ?>"
	aria-expanded="false"
	class="al-accordion__expand-button al-accordion__expand-button--topic"
	data-al-collapse-text="<?php esc_html_e( 'Collapse', 'amrlms' ); ?>"
	data-al-expand-button="true"
	data-al-expand-text="<?php esc_html_e( 'Expand', 'amrlms' ); ?>"
>
	<span
		class="al-accordion__expand-button-text"
		data-al-expand-button-text-element="true"
	>
		<?php esc_html_e( 'Expand', 'amrlms' ); ?>
	</span>

	<span class="screen-reader-text">
		<?php echo esc_html( $topic->get_title() ); ?>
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
