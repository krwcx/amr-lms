<?php
/**
 * Setup wizard step 4.
 *
 * @version 4.18.0
 *
 * @var array<string, mixed>    $template_details Template details.
 * @var AmrLms_Design_Wizard $design_wizard    Design wizard object.
 *
 * @package AmrLms\Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

?>
<div class="design-wizard layout-2">
	<div class="header">
		<div class="logo">
            <?php // phpcs:ignore Generic.Files.LineLength.TooLong?>
			<img src="<?php echo esc_url( AMRLMS_LMS_PLUGIN_URL . 'assets/images/amrlms.svg' ); ?>" alt="Amr LMS" >
		</div>
		<div class="exit">
			<span class="text"><?php esc_html_e( 'Exit to Setup', 'amrlms' ); ?></span> <img
				src="<?php echo esc_url( AMRLMS_LMS_PLUGIN_URL . '/assets/images/design-wizard/svg/exit.svg' ); ?>"
			>
		</div>
	</div>
	<div class="content">
		<?php
			amrlms_LMS::get_view(
				'design-wizard/live-preview',
				compact( 'template_details', 'design_wizard' ),
				true
			);
			?>
	</div>
	<div class="footer">
		<div class="back">
			<img
				class="icon"
				src="<?php echo esc_url( AMRLMS_LMS_PLUGIN_URL . '/assets/images/design-wizard/svg/back.svg' ); ?>"
			> <span class="text"><?php esc_html_e( 'Back', 'amrlms' ); ?></span>
		</div>
		<div class="steps">
			<ol class="list">
				<li class="active"><span class="number">1</span> <span
						class="text"><?php esc_html_e( 'Choose a template', 'amrlms' ); ?></span></li>
				<li class="active"><span class="number">2</span> <span
						class="text"><?php esc_html_e( 'Fonts', 'amrlms' ); ?></span></li>
				<li class="active"><span class="number">3</span> <span
						class="text"><?php esc_html_e( 'Colors', 'amrlms' ); ?></span></li>
			</ol>
		</div>
		<div class="buttons">
			<a
				href="#"
				class="button init-button next-button"
			><?php esc_html_e( 'Save & Continue', 'amrlms' ); ?></a>
		</div>
	</div>
	<div id="al_dw_confirm" style="display: none;">
	<?php
	$amrlms_dw_confirm_message = sprintf(
		__(
			'Upon clicking continue we’ll install your selected template which will include:
				<ul style="list-style-type: disc;margin-left: 20px;">
					<li>Theme</li>
					<li>Plugins</li>
					<li>Content</li>
				</ul>
			<p>This will overwrite your existing theme. It will not replace content or plugins but the theme will impact your entire site, not only Amr LMS content.</p>',
			'amrlms'
		)
	);
	echo wp_kses_post( $amrlms_dw_confirm_message );
	?>
	</div>
</div>
