<?php
/**
 * Live preview template
 *
 * @package AmrLms_Design_Wizard
 *
 * @var array<string> $template_details
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

?>

<div class="preview">
	<div class="text-wrapper"><?php esc_html_e( 'Loading', 'amrlms' ); ?>...</div>
	<div class="iframe-wrapper">
		<iframe
			class="al-site-preview"
			id="al-site-preview"
			src="<?php echo esc_url( $template_details['preview_url'] ); ?>"
			frameborder="0"
		></iframe>
	</div>
</div>
