<?php
/**
 * Setup wizard step 1.
 *
 * @version 4.18.0
 *
 * @var array<string, mixed>    $templates     Array of templates.
 * @var AmrLms_Design_Wizard $design_wizard Design wizard object.
 *
 * @package AmrLms\Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

?>
<div class="design-wizard">
	<div class="sidebar">
		<div class="logo">
            <?php // phpcs:ignore Generic.Files.LineLength.TooLong?>
			<img src="<?php echo esc_url( AMRLMS_LMS_PLUGIN_URL . 'assets/images/amrlms.svg' ); ?>"
				alt="Amr LMS" >
		</div>
		<div class="header">
			<h1 class="title">
				<?php esc_html_e( 'Choose a template', 'amrlms' ); ?>
			</h1>
			<p class="description">
				<?php
				esc_html_e(
					'Our setup wizard will help you
                get the most out of your store.',
					'amrlms'
				);
				?>
			</p>
		</div>
	</div>
	<div class="content">
		<div class="header">
			<div class="exit">
				<span class="text"><?php esc_html_e( 'Exit to Setup', 'amrlms' ); ?></span>
                <?php // phpcs:ignore Generic.Files.LineLength.TooLong?>
				<img src="<?php echo esc_url( AMRLMS_LMS_PLUGIN_URL . '/assets/images/design-wizard/svg/exit.svg' ); ?>" >
			</div>
		</div>
		<div class="templates">
			<?php // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound?>
			<?php foreach ( $templates as $template_details ) : ?>
				<?php
					amrlms_LMS::get_view(
						'design-wizard/template',
						compact( 'template_details', 'design_wizard' ),
						true
					);
				?>
			<?php endforeach; ?>
		</div>
		<div class="footer">
			<div class="back">
                <?php // phpcs:ignore Generic.Files.LineLength.TooLong?>
				<img class="icon" src="<?php echo esc_url( AMRLMS_LMS_PLUGIN_URL . '/assets/images/design-wizard/svg/back.svg' ); ?>" >
				<span class="text"><?php esc_html_e( 'Back', 'amrlms' ); ?></span>
			</div>
			<div class="steps">
				<ol class="list">
					<li class="active"><span class="number">1</span> <span
							class="text"><?php esc_html_e( 'Choose a template', 'amrlms' ); ?></span></li>
					<li><span class="number">2</span> <span
							class="text"><?php esc_html_e( 'Fonts', 'amrlms' ); ?></span></li>
					<li><span class="number">3</span> <span
							class="text"><?php esc_html_e( 'Colors', 'amrlms' ); ?></span></li>
				</ol>
			</div>
			<div class="buttons">
				<a
					href="#"
					class="button next-button"
				><?php esc_html_e( 'Next', 'amrlms' ); ?></a>
			</div>
		</div>
	</div>
	<div class="preview-wrapper">
		<div class="background"></div>
		<div class="preview">
			<div class="text-wrapper"><?php esc_html_e( 'Loading', 'amrlms' ); ?>...</div>
			<div class="buttons-wrapper">
				<div class="close">
					<span class="icon dashicons dashicons-no-alt"></span>
					<span class="text"><?php esc_html_e( 'Close', 'amrlms' ); ?></span>
				</div>
				<div class="clear"></div>
			</div>
			<div class="iframe-wrapper">
				<iframe
					class="al-site-preview"
					id="al-site-preview"
					src=""
					frameborder="0"
				></iframe>
			</div>
		</div>
	</div>
	<div id="al_dw_initial_confirm">
		<?php
		$amrlms_dw_confirm_message = sprintf(
			__(
				'<strong>Notice:</strong> This is an optional step and not required to run Amr LMS.
				<p>If you already have a theme configured on your site, you can skip this process.</p>',
				'amrlms'
			)
		);
		echo wp_kses_post( $amrlms_dw_confirm_message );
		?>
	</div>
</div>
