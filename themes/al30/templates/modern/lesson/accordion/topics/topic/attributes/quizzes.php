<?php
/**
 * View: Lesson Accordion Topic Attribute - Quizzes.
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

$quizzes_number = $topic->get_quizzes_number();

if ( $quizzes_number <= 0 ) {
	return;
}
?>
<div class="al-accordion__item-attribute al-accordion__item-attribute--quizzes">
	<?php
	$this->template(
		'components/icons/quiz',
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
				// translators: %1$d: Quizzes number, %2$s: Quiz label singular, %3$s: Quiz label plural.
				_n(
					'%1$d %2$s',
					'%1$d %3$s',
					$quizzes_number,
					'amrlms'
				),
				$quizzes_number,
				amrlms_get_custom_label( 'quiz' ),
				amrlms_get_custom_label( 'quizzes' )
			)
		);
		?>
	</span>
</div>
