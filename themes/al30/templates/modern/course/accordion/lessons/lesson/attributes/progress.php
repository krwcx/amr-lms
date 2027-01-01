<?php
/**
 * View: Course Accordion Lesson Attribute - Progress.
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

if ( ! $lesson->is_complete() ) {
	return;
}
?>
<div class="al-accordion__item-attribute al-accordion__item-attribute--progress">
	<?php
	$this->template(
		'components/icons/check-circle',
		[
			'classes'        => [ 'al-accordion__item-attribute-icon al-accordion__item-attribute-icon--progress' ],
			'is_aria_hidden' => true,
		]
	);
	?>

	<span class="al-accordion__item-attribute-label al-accordion__item-attribute-label--progress">
		<?php esc_html_e( 'Complete', 'amrlms' ); ?>
	</span>
</div>
