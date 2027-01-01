<?php
/**
 * View: Topic Accordion.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Quiz[]   $quizzes Array of quiz model objects.
 * @var Template $this    Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Quiz;
use AmrLms\Core\Template\Template;

if ( empty( $quizzes ) ) {
	return;
}
?>
<div
	class="al-accordion al-accordion--topic"
	data-js="amrlms-view"
	data-amrlms-breakpoints="<?php echo esc_attr( $this->get_breakpoints_json() ); ?>"
	data-amrlms-breakpoint-pointer="<?php echo esc_attr( $this->get_breakpoint_pointer() ); ?>"
>
	<?php $this->template( 'modern/topic/accordion/header' ); ?>

	<div class="al-accordion__content">
		<?php $this->template( 'modern/topic/accordion/quizzes' ); ?>
	</div>
</div>

<?php
$this->template( 'components/breakpoints', [ 'is_initial_load' => true ] );
