<?php
/**
 * AmrLms AL30 Displays the certificate link
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fires before the certificate link wrapper.
 *
 * @since 3.0.0
 */
do_action( 'amrlms-certificate-wrapper-before' ); ?>

<div class="al-course-certificate">

	<?php
	/**
	 * Fires before the certificate link.
	 *
	 * @since 3.0.0
	 */
	do_action( 'amrlms-certificate-before' );
	?>

	<a href="<?php echo esc_url( $course_certficate_link ); ?>" class="al-button"><span class="al-icon al-icon-certificate"></span> <?php esc_html_e( 'Download Certificate', 'amrlms' ); ?></a>

	<?php
	/**
	 * Fires after the certificate link.
	 *
	 * @since 3.0.0
	 */
	do_action( 'amrlms-certificate-after' );
	?>

</div> <!--/.al-course-certificate-->

<?php
/**
 * Fires after the certificate link wrapper.
 *
 * @since 3.0.0
 */
do_action( 'amrlms-certificate-wrapper-after' ); ?>
