<?php
/**
 * Onboarding Groups Template.
 *
 * Displayed when no entities were added to help the user.
 *
 * @since 3.0.0
 * @package AmrLms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="al-onboarding-screen">
	<div class="al-onboarding-main">
		<span class="dashicons dashicons-welcome-add-page"></span>
		<h2>
		<?php
			echo sprintf(
				// translators: placeholder: Groups.
				esc_html_x( 'You don\'t have any %s yet', 'Placeholder: Groups', 'amrlms' ),
				AmrLms_Custom_Label::get_label( 'groups' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
			);
			?>
		</h2>
		<p>
		<?php
			echo sprintf(
				// translators: Groups, Group, Group.
				esc_html_x( 'Users can be placed into %1$s and assigned a %2$s Leader who can track the progress and performance of any user in the %3$s.', 'Placeholder: Groups, Group, Groups', 'amrlms' ),
				AmrLms_Custom_Label::get_label( 'groups' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
				AmrLms_Custom_Label::get_label( 'group' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
				AmrLms_Custom_Label::get_label( 'groups' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
			);
			?>
		</p>
		<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . amrlms_get_post_type_slug( 'group' ) ) ); ?>" class="button button-secondary">
			<span class="dashicons dashicons-plus-alt"></span>
			<?php
				echo sprintf(
					// translators: placeholder: Group.
					esc_html_x( 'Add your first %s', 'placeholder: Group', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'group' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Method escapes output
				);
				?>
		</a>
	</div> <!-- .al-onboarding-main -->

	
</section> <!-- .al-onboarding-screen -->
