<?php
/**
 * Public certificate verification page content, for a UUID that matches no credential, a value that is not a UUID, or a credential that failed its check.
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
	class="al-certificate-verification al-certificate-verification--invalid"
	data-amrlms-certificate-verification="invalid"
	data-js="amrlms-view"
	data-amrlms-breakpoints="<?php echo esc_attr( $this->get_breakpoints_json() ); ?>"
	data-amrlms-breakpoint-pointer="<?php echo esc_attr( $this->get_breakpoint_pointer() ); ?>"
	aria-labelledby="al-certificate-verification-heading"
>
	<div class="al-alert al-alert--modern al-alert--error">
		<div class="al-alert__icon al-alert__icon--error">
			<?php
			$this->template(
				'components/icons/error',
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
					<?php esc_html_e( 'Certificate not verified', 'amrlms' ); ?>
				</h2>

				<p class="al-certificate-verification__text">
					<?php esc_html_e( 'This certificate could not be verified. The link may be wrong, or the certificate\'s record has changed since it was issued.', 'amrlms' ); ?>
				</p>
			</div>
		</div>
	</div>
</section>
