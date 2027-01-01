<?php
/**
 * View: Course Accordion Final Quiz - Icon.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Quiz     $quiz Quiz model object.
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Quiz;
use AmrLms\Core\Template\Template;
?>
<?php if ( $quiz->is_complete() ) : ?>
	<?php
	$this->template(
		'components/icons/quiz-complete',
		[
			'classes' => [
				'al-accordion__item-icon',
				'al-accordion__item-icon--progress',
			],
			'label'   => sprintf(
			// translators: %s: Quiz label.
				__( 'Final %s complete', 'amrlms' ),
				amrlms_get_custom_label( 'quiz' )
			),
		]
	);
	?>
<?php else : ?>
	<?php
	$this->template(
		'components/icons/quiz',
		[
			'classes'        => [
				'al-accordion__item-icon',
			],
			'is_aria_hidden' => true,
		]
	);
	?>
	<?php
endif;
