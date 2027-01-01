<?php
/**
 * View: Course Page. Modern variant.
 *
 * @since 4.21.0
 * @version 4.21.0
 *
 * @var Course   $course       Course model.
 * @var bool     $show_sidebar Whether to show the sidebar.
 * @var bool     $show_header  Whether to show the header.
 * @var Template $this         Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Course;
use AmrLms\Core\Template\Template;

$additional_classes = 'al-layout';
if ( ! $show_sidebar ) {
	$additional_classes .= ' al-layout--no-sidebar';
}

if ( ! $show_header ) {
	$additional_classes .= ' al-layout--no-header';
}

?>
<div
	class="<?php amrlms_the_wrapper_class( $course->get_post(), $additional_classes ); ?>"
	data-js="amrlms-view"
	data-amrlms-breakpoints="<?php echo esc_attr( $this->get_breakpoints_json() ); ?>"
	data-amrlms-breakpoint-pointer="<?php echo esc_attr( $this->get_breakpoint_pointer() ); ?>"
>
	<?php if ( $show_header ) : ?>
		<?php $this->template( 'modern/course/header' ); ?>
	<?php endif; ?>

	<?php $this->template( 'modern/course/content' ); ?>

	<?php if ( $show_sidebar ) : ?>
		<?php $this->template( 'modern/course/sidebar' ); ?>
	<?php endif; ?>
</div>

<?php
$this->template( 'components/breakpoints', [ 'is_initial_load' => true ] );
