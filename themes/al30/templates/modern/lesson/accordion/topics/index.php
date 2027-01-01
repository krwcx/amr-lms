<?php
/**
 * View: Lesson Accordion - Topics.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Topic[]  $topics Array of topic model objects.
 * @var Template $this   Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Topic;
use AmrLms\Core\Template\Template;

if ( empty( $topics ) ) {
	return;
}
?>
<div
	class="al-accordion__section al-accordion__section--topics"
	data-al-pagination-target="<?php echo esc_attr( AMRLMS_Post_Types::TOPIC ); ?>"
>
	<?php foreach ( $topics as $topic ) : ?>
		<?php $this->template( 'modern/lesson/accordion/topics/topic', [ 'topic' => $topic ] ); ?>
	<?php endforeach; ?>

	<?php $this->template( 'modern/lesson/accordion/topics/pagination' ); ?>
</div>
