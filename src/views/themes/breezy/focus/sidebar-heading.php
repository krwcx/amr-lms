<?php
/**
 * View: Focus Mode Sidebar Heading.
 *
 * @since 4.6.0
 * @version 4.6.0
 *
 * @var Course_Step $model Course step model.
 * @var WP_User     $user  User.
 *
 * @package AmrLms\Core
 */

/** NOTICE: This code is currently under development and may not be stable.
 *  Its functionality, behavior, and interfaces may change at any time without notice.
 *  Please refrain from using it in production or other critical systems.
 *  By using this code, you assume all risks and liabilities associated with its use.
 *  Thank you for your understanding and cooperation.
 **/

use AmrLms\Core\Models\Interfaces\Course_Step;

if ( ! $model->get_course() ) {
	return;
}

// TODO: Here for al-icon was used echo esc_attr( amrlms_30_get_focus_mode_sidebar_arrow_class() );, I think it must be refactored.
?>
<div class="al-course-navigation-heading">
	<span class="al-focus-sidebar-trigger">
		<span class="al-icon"></span>
	</span>

	<h3>
		<a
			href="<?php echo esc_url( (string) get_permalink( $model->get_course()->get_post() ) ); ?>"
			id="al-focus-mode-course-heading"
		>
			<span class="al-icon al-icon-content"></span>

			<?php echo esc_html( $model->get_course()->get_post()->post_title ); ?>
		</a>
	</h3>
</div>
