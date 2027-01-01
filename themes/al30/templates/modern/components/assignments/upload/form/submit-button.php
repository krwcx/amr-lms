<?php
/**
 * View: Assignments Form Submit Button.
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
<button
	class="al-assignments__upload-form-submit"
	disabled="true"
	type="submit"
>
	<?php echo esc_html_e( 'Upload', 'amrlms' ); ?>

	<?php
	$this->template(
		'components/icons/upload',
		[
			'is_aria_hidden' => true,
			'classes'        => [ 'al-assignments__upload-form-submit-icon' ],
		]
	);
	?>
</button>
