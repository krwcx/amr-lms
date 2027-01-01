<?php
/**
 * AmrLms AL30 Displays course progress rows for a user
 *
 * Available:
 * $courses_registered: course registered to the user
 * $shortcode_atts: Attributes used in shortcode
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( $courses_registered ) {
	foreach ( $courses_registered as $course_id ) {
		?>
		<div class='al-course-info-my-courses'>
		<?php
		if ( ( isset( $shortcode_atts['registered_show_thumbnail'] ) ) && ( 'true' === $shortcode_atts['registered_show_thumbnail'] ) ) {
			echo get_the_post_thumbnail( $course_id );
		}
		?>
			<h2 class="al-entry-title entry-title"><a href="<?php echo esc_url( get_permalink( $course_id ) ); ?>" rel="bookmark"><?php echo wp_kses_post( get_the_title( $course_id ) ); ?></a></h2>
		</div>
		<?php
	}
}
