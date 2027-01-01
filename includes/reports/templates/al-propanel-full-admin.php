<?php
/**
 * Full Reporting Page.
 *
 * @since 4.17.0
 * @version 4.17.0
 *
 * @package AmrLms
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Amr LMS Reporting', 'amrlms' ); ?></h1>
	<div id="amrlms-propanel-reporting" class="single-view">
		<div class="inside">
			<?php echo do_shortcode( '[al_reports widget="filtering"]<br />[al_reports widget="reporting"]' ); ?>
		</div>
	</div>
</div>
