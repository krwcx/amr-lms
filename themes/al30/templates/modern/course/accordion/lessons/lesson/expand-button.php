<?php
/**
 * View: Course Accordion Lesson - Expand Button.
 *
 * @since 4.21.0
 * @version 4.21.4
 *
 * @var Lesson   $lesson Lesson model object.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Lesson;
use AmrLms\Core\Template\Template;

if ( ! $lesson->has_steps() ) {
	return;
}
?>

<button
	aria-controls="<?php echo esc_attr( 'al-expand-' . $lesson->get_id() ); ?>"
	aria-expanded="false"
	class="al-accordion__expand-button al-accordion__expand-button--lesson"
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
		<?php echo esc_html( $lesson->get_title() ); ?>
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
