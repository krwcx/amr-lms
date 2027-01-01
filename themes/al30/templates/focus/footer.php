<?php
/**
 * AmrLms AL30 focus mode footer.
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php
					/**
					 * Fires after the assignments upload message.
					 *
					 * @since 3.0.0
					 *
					 * @param int $course_id Course ID.
					 */
					do_action( 'amrlms-focus-template-end', $course_id );
?>
				</div> <!--/.al-focus-->
			</div> <!--/.al-amrlms-wrapper-->

			<?php amrlms_load_login_modal_html(); ?>
			<?php wp_footer(); ?>

	</body>
</html>
