<?php
/**
 * Displays the Course Switcher displayed within the Associate Content admin widget.
 * Available Variables:
 * none
 *
 * @since 2.5.0
 *
 * @package AmrLms\Templates\Legacy\Shortcodes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ( isset( $_GET['post'] ) ) && ( ! empty( $_GET['post'] ) ) ) {
	$amrlms_edit_post = get_post( intval( $_GET['post'] ) );
	if ( is_a( $amrlms_edit_post, 'WP_Post' ) && ( in_array( $amrlms_edit_post->post_type, amrlms_get_post_types( 'course_steps' ), true ) ) ) {
		$amrlms_cb_courses      = amrlms_get_courses_for_step( $amrlms_edit_post->ID );
		$amrlms_count_primary   = 0;
		$amrlms_count_secondary = 0;

		if ( isset( $amrlms_cb_courses['primary'] ) ) {
			$amrlms_count_primary = count( $amrlms_cb_courses['primary'] );
		}

		if ( isset( $amrlms_cb_courses['secondary'] ) ) {
			$amrlms_count_secondary = count( $amrlms_cb_courses['secondary'] );
		}

		if ( ( $amrlms_count_primary > 0 ) || ( $amrlms_count_secondary > 0 ) ) {

			$amrlms_use_select_opt_groups = false;
			if ( ( $amrlms_count_primary > 0 ) && ( $amrlms_count_secondary > 0 ) ) {
				$amrlms_use_select_opt_groups = true;
			}

			$amrlms_default_course_id = amrlms_get_course_id( $amrlms_edit_post->ID, true );

			$amrlms_course_post_id = 0;
			if ( isset( $_GET['course_id'] ) ) {
				$amrlms_course_post_id = intval( $_GET['course_id'] );
			}

			if ( ( empty( $amrlms_course_post_id ) ) && ( ! empty( $amrlms_default_course_id ) ) ) {
				$amrlms_course_post_id = absint( $amrlms_default_course_id );
			}

			?><p class="widget_course_switcher">
			<?php
			// translators: placeholder: Course.
			echo sprintf( esc_html_x( '%s switcher', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'Course' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
			<br />
			<span class="al-course-message" style="display:none">
			<?php
			// translators: placeholder: Course.
			echo sprintf( esc_html_x( 'Switch to the Primary %s to edit this setting', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'course' ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
			</span>
			<input type="hidden" id="al-course-primary" name="al-course-primary" value="<?php echo absint( $amrlms_default_course_id ); ?>" />

			<?php
				$amrlms_item_url = get_edit_post_link( $amrlms_edit_post->ID );
			?>
			<select name="al-course-switcher" id="al-course-switcher">
				<option value="">
				<?php
				// translators: placeholder: Course.
				echo sprintf( esc_html_x( 'Select a %s', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'Course' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
				</option>
				<?php
				if ( ( amrlms_get_post_type_slug( 'quiz' ) === $amrlms_edit_post->post_type ) && ( empty( $amrlms_count_primary ) ) && ( empty( $amrlms_count_secondary ) ) ) {
					?>
						<option selected="selected" data-course_id="0" value="<?php echo esc_url( remove_query_arg( 'course_id', $amrlms_item_url ) ); ?>">
						<?php
						// translators: placeholder: Quiz.
						echo sprintf( esc_html_x( 'Standalone %s', 'placeholder: Quiz', 'amrlms' ), AmrLms_Custom_Label::get_label( 'Quiz' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
						</option>
						<?php
				}
				?>
				<?php
				$amrlms_selected_course_id = 0;
				foreach ( $amrlms_cb_courses as $amrlms_course_key => $amrlms_course_set ) {
					if ( true === $amrlms_use_select_opt_groups ) {
						if ( 'primary' === $amrlms_course_key ) {
							?>
							<optgroup label="
							<?php
							// translators: placeholder: Course.
							echo sprintf( esc_html_x( 'Primary %s', 'placeholder: Course', 'amrlms' ), AmrLms_Custom_Label::get_label( 'Course' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
							">
							<?php
						} elseif ( 'secondary' === $amrlms_course_key ) {
							?>
							<optgroup label="
							<?php
							// translators: placeholder: Courses.
							echo sprintf( esc_html_x( 'Shared %s', 'placeholder: Courses', 'amrlms' ), AmrLms_Custom_Label::get_label( 'Courses' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
							">
							<?php
						}
					}

					foreach ( $amrlms_course_set as $amrlms_course_id => $amrlms_course_title ) {
						$amrlms_item_url = add_query_arg( 'course_id', $amrlms_course_id, $amrlms_item_url );

						$amrlms_selected = '';
						if ( amrlms_get_post_type_slug( 'quiz' ) === $amrlms_edit_post->post_type ) {
							if ( $amrlms_course_id == $amrlms_course_post_id ) {
								$amrlms_selected           = ' selected="selected" ';
								$amrlms_selected_course_id = $amrlms_course_id;
							}
						} else {
							if ( ( $amrlms_course_id == $amrlms_course_post_id ) || ( ( empty( $amrlms_course_post_id ) ) && ( $amrlms_course_id == $amrlms_default_course_id ) ) ) {
								$amrlms_selected           = ' selected="selected" ';
								$amrlms_selected_course_id = $amrlms_course_id;
							}
						}
						?>
						<option <?php echo esc_attr( $amrlms_selected ); ?> data-course_id="<?php echo absint( $amrlms_course_id ); ?>" value="<?php echo esc_url( $amrlms_item_url ); ?>"><?php echo wp_kses_post( get_the_title( $amrlms_course_id ) ); ?></option>
						<?php
					}

					if ( true === $amrlms_use_select_opt_groups ) {
						?>
						</optgroup>
						<?php
					}
				}
				?>
			</select></p>
			<?php

			if ( absint( $amrlms_selected_course_id ) !== absint( $amrlms_default_course_id ) ) {
				wp_nonce_field( 'al-course-primary-set-nonce', 'al-course-primary-set-nonce', false );
				?>
				<input type="checkbox" id="al-course-primary-set" name="al-course-primary-set" value="<?php echo absint( $amrlms_selected_course_id ); ?>" /> <label for="al-course-primary-set">
				<?php
					echo sprintf(
						// translators: placeholder: Course.
						esc_html_x( 'Set Primary %s', 'placeholder: Course', 'amrlms' ),
						AmrLms_Custom_Label::get_label( 'course' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					);
				?>
				</label>
				<?php
			}
		}
	}
}
