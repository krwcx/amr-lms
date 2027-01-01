<?php
/**
 * View: Lesson Accordion Topic Attribute - Progress.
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

if ( ! $topic->is_complete() ) {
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
