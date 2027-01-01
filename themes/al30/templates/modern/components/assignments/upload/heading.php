<?php
/**
 * View: Assignments Upload Heading.
 *
 * @since 4.24.0
 * @version 4.24.0
 *
 * @var Template $this Current Instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>
<span
	role="heading"
	aria-level="3"
	class="al-assignments__upload-heading"
>
	<?php
	echo esc_html(
		sprintf(
			/* translators: placeholder: Assignment. */
			__( 'Upload %s', 'amrlms' ),
			amrlms_get_custom_label( 'assignment' )
		)
	);
	?>
</span>
