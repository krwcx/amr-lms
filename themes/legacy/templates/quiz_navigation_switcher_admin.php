<?php
/**
 * Displays the Quiz Switcher displayed within the Quiz Questions admin widget.
 * Available Variables:
 * none
 *
 * @since 2.6.0
 *
 * @package AmrLms\Templates\Legacy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Quizzes_Builder', 'shared_questions' ) !== 'yes' ) {
	return;
}

if ( ( isset( $_GET['post'] ) ) && ( ! empty( $_GET['post'] ) ) ) {
	$post = get_post( intval( $_GET['post'] ) );
	if ( is_a( $post, 'WP_Post' ) && ( in_array( $post->post_type, array( 'amrlms-question' ) ) ) ) {
		$cb_quizzes      = amrlms_get_quizzes_for_question( $post->ID );
		$count_primary   = 0;
		$count_secondary = 0;

		if ( isset( $cb_quizzes['primary'] ) ) {
			$count_primary = count( $cb_quizzes['primary'] );
		}

		if ( isset( $cb_quizzes['secondary'] ) ) {
			$count_secondary = count( $cb_quizzes['secondary'] );
		}

		if ( ( $count_primary > 0 ) || ( $count_secondary > 0 ) ) {
			$default_quiz_id = amrlms_get_quiz_id( $post->ID, true );

			if ( ( 1 === $count_primary ) && ( empty( $count_secondary ) ) ) {
				if ( isset( $cb_quizzes['primary'][ $default_quiz_id ] ) ) {
					return;
				}
			}
			$use_select_opt_groups = false;
			if ( ( $count_primary > 0 ) && ( $count_secondary > 0 ) ) {
				$use_select_opt_groups = true;
			}

			$quiz_post_id = 0;
			if ( isset( $_GET['quiz_id'] ) ) {
				$quiz_post_id = intval( $_GET['quiz_id'] );
			}

			?><p class="widget_quiz_switcher">
			<?php
			echo sprintf(
				// translators: placeholder: Quiz.
				esc_html_x( '%s switcher', 'placeholder: Quiz', 'amrlms' ),
				AmrLms_Custom_Label::get_label( 'quiz' )
			);
			?>
			<br />
			<?php
				$item_url = get_edit_post_link( $post->ID );
			?>
			<input type="hidden" id="al-quiz-primary" name="al-quiz-primary" value="<?php echo $default_quiz_id; ?>" />
			<select name="al-quiz-switcher" id="al-quiz-switcher">
				<option value="">
				<?php
				echo sprintf(
					// translators: placeholder: Quiz.
					esc_html_x( 'Select a %s', 'placeholder: Quiz', 'amrlms' ),
					AmrLms_Custom_Label::get_label( 'Quiz' )
				);
				?>
				</option>
				<?php
				foreach ( $cb_quizzes as $quiz_key => $quiz_set ) {
					if ( true === $use_select_opt_groups ) {
						if ( 'primary' === $quiz_key ) {
							?>
							<optgroup label="
							<?php
							echo sprintf(
								// translators: placeholder: Quiz.
								esc_html_x( 'Primary %s', 'placeholder: Quiz', 'amrlms' ),
								AmrLms_Custom_Label::get_label( 'Quiz' )
							);
							?>
							">
											<?php
						} elseif ( 'secondary' === $quiz_key ) {
							?>
							<optgroup label="
							<?php
							echo sprintf(
								// translators: placeholder: Quizzes.
								esc_html_x( 'Other %s', 'placeholder: Quizzes', 'amrlms' ),
								AmrLms_Custom_Label::get_label( 'quizzes' )
							);
							?>
							">
							<?php
						}
					}

					foreach ( $quiz_set as $quiz_id => $quiz_title ) {
						$item_url = add_query_arg( 'quiz_id', $quiz_id, $item_url );
						$selected = '';

						if ( 'amrlms-quiz' == $post->post_type ) {
							if ( $quiz_id == $quiz_post_id ) {
								$selected = ' selected="selected" ';
							}
						} else {
							if ( ( $quiz_id == $quiz_post_id ) || ( ( empty( $quiz_post_id ) ) && ( $quiz_id == $default_quiz_id ) ) ) {
								$selected = ' selected="selected" ';
							}
						}
						?>
						<option <?php echo $selected; ?> data-course_id="<?php echo $quiz_id; ?>" value="<?php echo $item_url; ?>"><?php echo get_the_title( $quiz_id ); ?></option>
						<?php
					}
					if ( $use_select_opt_groups === true ) {
						?>
						</optgroup>
						<?php
					}
				}
				?>
			</select></p>
			<?php
		}
	}
}
