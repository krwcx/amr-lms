<?php
/**
 * View: Group Courses Heading.
 *
 * @since 4.22.0
 * @version 4.22.0
 *
 * @package AmrLms\Core
 */

?>
<h2 class="al-group__courses-heading">
	<?php
	echo esc_html(
		sprintf(
			// translators: placeholder: Courses.
			_x( 'Included %s', 'placeholder: Courses', 'amrlms' ),
			AmrLms_Custom_Label::get_label( 'courses' )
		)
	);
	?>
</h2>
