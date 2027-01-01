<?php
/**
 * View: Virtual Instructor chatbox header.
 *
 * @since 4.13.0
 * @version 4.13.0
 *
 * @var Virtual_Instructor $model    Virtual Instructor model instance.
 * @var Template           $this     Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Models\Virtual_Instructor;
use AmrLms\Core\Template\Template;
?>
<div class="al-virtual-instructor-chatbox__header">
	<img
		class="al-virtual-instructor-chatbox__avatar"
		src="<?php echo esc_url( $model->get_avatar_url() ); ?>"
		alt="<?php esc_attr_e( 'Avatar', 'amrlms' ); ?>"
	/>

	<div class="al-virtual-instructor-chatbox__heading-wrapper">
		<h1 class="al-virtual-instructor-chatbox__heading">
			<?php
			printf(
				// translators: placeholder: virtual Instructor.
				esc_html_x( 'Chat with a %s', 'placeholder: virtual instructor', 'amrlms' ),
				esc_html( AmrLms_Custom_Label::get_label( 'virtual_instructor' ) )
			);
			?>
		</h1>

		<h2 class="al-virtual-instructor-chatbox__subheading">
			<?php echo esc_html( $model->get_name() ); ?>
		</h2>
	</div>

	<button
		class="al-virtual-instructor-chatbox__header-button al-virtual-instructor-chatbox__header-button--open"
		id="al-virtual-instructor-chatbox__header-button"
	>
	</button>
</div>
