<?php
/**
 * View: Lesson Page. Modern variant.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Lesson   $lesson      Lesson model.
 * @var bool     $show_header Whether to show the header.
 * @var Template $this        Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Lesson;
use AmrLms\Core\Template\Template;

$additional_classes = 'al-layout al-layout--no-sidebar';

if ( ! $show_header ) {
	$additional_classes .= ' al-layout--no-header';
}
?>
<div
	class="<?php amrlms_the_wrapper_class( $lesson->get_post(), $additional_classes ); ?>"
	data-js="amrlms-view"
	data-amrlms-breakpoints="<?php echo esc_attr( $this->get_breakpoints_json() ); ?>"
	data-amrlms-breakpoint-pointer="<?php echo esc_attr( $this->get_breakpoint_pointer() ); ?>"
>
	<?php if ( $show_header ) : ?>
		<?php $this->template( 'modern/lesson/header' ); ?>
	<?php endif; ?>

	<?php $this->template( 'modern/lesson/content' ); ?>
</div>

<?php
$this->template( 'components/breakpoints', [ 'is_initial_load' => true ] );
