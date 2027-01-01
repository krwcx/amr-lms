<?php
/**
 * AmrLms AL30 focus mode header.
 *
 * @since 3.0.0
 * @version 4.21.5
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo( 'charset' ); ?>">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="profile" href="http://gmpg.org/xfn/11">
		<?php
		wp_head();
		/**
		 * Fires in the head tag in focus mode.
		 *
		 * @since 3.0.0
		 */
		do_action( 'amrlms-focus-head' );
		?>
	</head>
	<body <?php body_class(); ?>>

		<div class="<?php echo esc_attr( amrlms_the_wrapper_class() ); ?>">
			<a
				class="screen-reader-shortcut"
				href="#al-focus-content"
				tabindex="1"
			>
				<?php esc_html_e( 'Skip to content', 'amrlms' ); ?>
			</a>

			<?php
				/**
				 * Filter Focus Mode sidebar collpases.
				 *
				 * @since 3.0.0
				 *
				 * @param bool false Wether to collapse Focus Mode sidebar. Default false.
				 */
			?>
			<div class="al-focus al-focus-initial-transition <?php echo esc_attr( apply_filters( 'amrlms_focus_mode_collapse_sidebar', false ) ? 'al-focus-sidebar-collapsed al-focus-sidebar-filtered' : '' ); ?> <?php echo esc_attr( amrlms_30_get_focus_mode_sidebar_position() ); ?>">
				<?php
				/**
				 * Fires at the start of the focus template.
				 *
				 * @since 3.0.0
				 *
				 * @param int $course_id Course ID.
				 */
				do_action( 'amrlms-focus-template-start', $course_id ); ?>
