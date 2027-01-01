<?php
/**
 * Public certificate verification page content, for a credential whose check could not run.
 *
 * The theme renders it inside its own page template. It shows no credential data.
 *
 * @since 5.3.0
 * @version 5.3.0
 *
 * @var Template $this Current instance of template engine rendering this template.
 *
 * @package AmrLms\Core
 */

use AmrLms\Core\Template\Template;

?>
<section
	class="al-certificate-verification al-certificate-verification--unavailable"
	data-amrlms-certificate-verification="unavailable"
	data-js="amrlms-view"
	data-amrlms-breakpoints="<?php echo esc_attr( $this->get_breakpoints_json() ); ?>"
	data-amrlms-breakpoint-pointer="<?php echo esc_attr( $this->get_breakpoint_pointer() ); ?>"
	aria-labelledby="al-certificate-verification-heading"
>
	<div class="al-alert al-alert--modern al-alert--warning">
		<div class="al-alert__icon al-alert__icon--warning">
			<?php
			$this->template(
				'components/icons/warning-2',
				[
					'classes'        => [ 'al-alert__icon-svg' ],
					'is_aria_hidden' => true,
				]
			);
			?>
		</div>

		<div class="al-alert__content">
			<div class="al-certificate-verification__summary">
				<h2 id="al-certificate-verification-heading" class="al-certificate-verification__heading">
					<?php esc_html_e( 'Verification unavailable', 'amrlms' ); ?>
				</h2>

				<p class="al-certificate-verification__text">
					<?php esc_html_e( 'This certificate cannot be checked right now. Try again later.', 'amrlms' ); ?>
				</p>
			</div>
		</div>
	</div>
</section>
