<?php
/**
 * View: Lesson Accordion Header - Expand All Button.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Lesson   $lesson Lesson model object.
 * @var Topic[]  $topics Topics.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Lesson;
use AmrLms\Core\Models\Topic;
use AmrLms\Core\Template\Template;

if ( empty( $topics ) ) {
	return;
}

$container_ids = implode(
	' ',
	array_filter(
		array_map(
			function ( Topic $topic ): string {
				return $topic->get_quizzes_number() > 0 ? "al-expand-{$topic->get_id()}" : '';
			},
			$topics
		)
	)
);

if ( empty( $container_ids ) ) {
	return;
}
?>
<button
	aria-controls="<?php echo esc_attr( $container_ids ); ?>"
	aria-expanded="false"
	class="al-accordion__expand-button al-accordion__expand-button--all"
	data-al-collapse-text="<?php esc_attr_e( 'Collapse All', 'amrlms' ); ?>"
	data-al-expand-button="true"
	data-al-expand-text="<?php esc_attr_e( 'Expand All', 'amrlms' ); ?>"
	id="<?php echo esc_attr( 'al-expand-button-' . $lesson->get_id() ); ?>"
>
	<span
		class="al-accordion__expand-button-text"
		data-al-expand-button-text-element="true"
	>
		<?php esc_html_e( 'Expand All', 'amrlms' ); ?>
	</span>

	<span class="screen-reader-text">
		<?php echo esc_html( amrlms_get_custom_label( 'topics' ) ); ?>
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
