<?php
/**
 * View: Course Accordion Lesson Attribute - Topics.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Lesson   $lesson Lesson model object.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Lesson;
use AmrLms\Core\Template\Template;

$topics_number = $lesson->get_topics_number();

if ( $topics_number <= 0 ) {
	return;
}
?>
<div class="al-accordion__item-attribute al-accordion__item-attribute--lesson-topics">
	<?php
	$this->template(
		'components/icons/lesson',
		[
			'classes'        => [ 'al-accordion__item-attribute-icon' ],
			'is_aria_hidden' => true,
		]
	);
	?>

	<span class="al-accordion__item-attribute-label">
		<?php
		echo esc_html(
			sprintf(
				// translators: %1$d: Topic Count, %2$s: Topic label singular, %3$s: Topic label plural.
				_n(
					'%1$d %2$s',
					'%1$d %3$s',
					$topics_number,
					'amrlms'
				),
				$topics_number,
				amrlms_get_custom_label( 'topic' ),
				amrlms_get_custom_label( 'topics' )
			)
		);
		?>
	</span>
</div>
