<?php
/**
 * AmrLms AL30 Displays course navigation lesson row
 *
 * @since 3.0.0
 * @version 4.21.4
 *
 * @package AmrLms\Templates\AL30\Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$attributes = amrlms_get_course_step_attributes( $lesson['post']->ID, $course_id, $user_id );
$quizzes    = amrlms_get_lesson_quiz_list( $lesson['post']->ID, $user_id, $course_id );

/**
 * Should this lesson be expandable, false by default
 */
$expandable = false;

if ( isset( $lesson_topics ) && ! empty( $lesson_topics ) ) {
	$expandable = true;
} elseif ( isset( $quizzes ) && ! empty( $quizzes ) ) {
	if ( isset( $widget_instance['show_lesson_quizzes'] ) && true === (bool) $widget_instance['show_lesson_quizzes'] ) {
		$expandable = true;
	}
}

$current_lesson_id = null;

global $post;
global $course_pager_results;

if ( isset( $post ) && is_object( $post ) && isset( $post->post_type ) ) {
	if ( in_array( $post->post_type, array( 'amrlms-lessons', 'amrlms-topic', 'amrlms-quiz' ), true ) ) {
		if ( 'amrlms-lessons' === $post->post_type ) {
			$current_lesson_id = $post->ID;
		} elseif ( in_array( $post->post_type, array( 'amrlms-topic', 'amrlms-quiz' ), true ) ) {
			$current_lesson_id = amrlms_course_get_single_parent_step( $course_id, $post->ID, 'amrlms-lessons' );
		}
	}
}

if ( isset( $_GET['widget_instance']['widget_instance']['current_lesson_id'] ) ) {
	$current_lesson_id = intval( $_GET['widget_instance']['widget_instance']['current_lesson_id'] );
}

$is_current_lesson = ( absint( $current_lesson_id ) === absint( $lesson['post']->ID ) ? true : false );

$lesson_class = 'al-lesson-item ' . ( $is_current_lesson ? 'al-is-current-lesson' : 'al-is-not-current-lesson' );

$bypass_course_limits_admin_users = amrlms_can_user_bypass( $user_id, 'amrlms_course_lesson_access_from', $lesson['post']->ID, $course_id );
if ( true !== $bypass_course_limits_admin_users ) {
	$lesson_class .= ( ! empty( $lesson['lesson_access_from'] ) || ! $has_access ? ' amrlms-not-available' : '' );
}

$lesson_class .= ' ' . ( 'completed' === $lesson['status'] ? 'amrlms-complete' : 'amrlms-incomplete' );
$lesson_class .= ( isset( $lesson['sample'] ) ? ' ' . $lesson['sample'] : '' );

/**
 * Filters navigation widget lesson item class
 *
 * @since 3.0.0
 * @since 3.4.1.1 Added second parameter $lesson.
 *
 * @param string $lesson_class List of lesson item CSS class.
 * @param object $lesson       The lesson post object to evaluate
 */
$lesson_class = apply_filters( 'amrlms-nav-widget-lesson-class', $lesson_class, $lesson );

if ( isset( $sections[ $lesson['post']->ID ] ) ) :

	amrlms_get_template_part(
		'widgets/navigation/section.php',
		array(
			'section'   => $sections[ $lesson['post']->ID ],
			'course_id' => $course_id,
			'user_id'   => $user_id,
		),
		true
	);

endif; ?>

<div class="<?php echo esc_attr( $lesson_class ); ?>">
	<div class="al-lesson-item-preview">
		<a
			<?php if ( $is_current_lesson ) : ?>
				aria-current="page"
			<?php endif; ?>
			class="al-lesson-item-preview-heading al-primary-color-hover"
			href="<?php echo esc_url( amrlms_get_step_permalink( $lesson['post']->ID, $course_id ) ); ?>"
		>
			<?php
			$lesson_progress = amrlms_lesson_progress( $lesson['post'] );
			if ( is_array( $lesson_progress ) ) {
				$status = ( $lesson_progress['completed'] > 0 && 'completed' !== $lesson['status'] ? 'progress' : $lesson['status'] );
			} else {
				$status = $lesson['status'];
			}
			amrlms_status_icon( $status, 'amrlms-lesson', null, true );
			?>

			<div class="al-lesson-title">
				<?php
				echo wp_kses_post( get_the_title( $lesson['post'] ) );
				if ( ! empty( $attributes ) ) :
					foreach ( $attributes as $attribute ) :
						?>
					<span class="al-status-icon al-tooltip <?php echo esc_attr( $attribute['class'] ?? '' ); ?>">
						<span
							class="al-icon <?php echo esc_attr( $attribute['icon'] ); ?>"
							aria-describedby="al-navigation-widget__lesson-row-tooltip--<?php echo esc_attr( $lesson['post']->ID ); ?>-<?php echo esc_attr( $attribute['icon'] ); ?>"
							tabindex="0"
						></span>

						<span
							class="al-tooltip__text"
							id="al-navigation-widget__lesson-row-tooltip--<?php echo esc_attr( $lesson['post']->ID ); ?>-<?php echo esc_attr( $attribute['icon'] ); ?>"
							role="tooltip"
						>
							<?php echo esc_html( $attribute['label'] ); ?>
						</span>
					</span>
						<?php
					endforeach;
				endif;
				?>
			</div> <!--/.al-lesson-title-->

		</a> <!--/.al-lesson-item-preview-heading-->

		<?php
		if ( $expandable ) :

			/**
			 * Filters the auto-expanding control of lessons in Focus Mode sidebar.
			 *
			 * @since 3.0.0
			 *
			 * @param string $expand_class Value will be 'al-expanded' if it is a current lesson or an empty string.
			 * @param int    $lesson_id    Lesson Post ID. @since 3.1.0
			 * @param int    $course_id    Course Post ID. @since 3.1.0
			 * @param int    $user_id      User ID.        @since 3.1.0
			 */
			$expand_class  = apply_filters( 'amrlms-nav-widget-expand-class', ( $is_current_lesson ? 'al-expanded' : '' ), $lesson['post']->ID, $course_id, $user_id );
			$content_count = amrlms_get_lesson_content_count( $lesson, $course_id );
			?>

			<button
				aria-controls="<?php echo esc_attr( 'al-nav-content-list-' . $lesson['post']->ID ); ?>"
				aria-expanded="<?php echo strpos( $expand_class, 'al-expanded' ) !== false ? 'true' : 'false'; ?>"
				class="al-expand-button al-button-alternate <?php echo esc_attr( $expand_class ); ?>"
				data-al-expands="<?php echo esc_attr( 'al-nav-content-list-' . $lesson['post']->ID ); ?>"
				data-al-expand-text="<?php esc_html_e( 'Expand', 'amrlms' ); ?>"
				data-al-collapse-text="<?php esc_html_e( 'Collapse', 'amrlms' ); ?>"
			>
				<span class="al-icon-arrow-down al-icon al-primary-background"></span>

				<span class="al-text screen-reader-text">
					<?php echo strpos( $expand_class, 'al-expanded' ) !== false ? esc_html__( 'Collapse', 'amrlms' ) : esc_html__( 'Expand', 'amrlms' ); ?>
				</span>

				<span class="screen-reader-text">
					<?php echo esc_html( get_the_title( $lesson['post']->ID ) ); ?>
				</span>

				<span class="al-expand-text al-primary-color">
					<?php
					if ( $content_count['topics'] > 0 ) {
						printf(
							// translators: placeholders: Topic Count, Topic/Topics Label.
							_nx(
								'%1$d %2$s',
								'%1$d %2$s',
								$content_count['topics'],
								'placeholders: Topic Count, Topic/Topics Label',
								'amrlms'
							),
							$content_count['topics'],
							( $content_count['topics'] < 2 ? esc_attr( AmrLms_Custom_Label::get_label( 'topic' ) ) : esc_attr( AmrLms_Custom_Label::get_label( 'topics' ) ) ),
							number_format_i18n( $content_count['topics'] )
						);
					}

					if ( $content_count['quizzes'] > 0 && $content_count['topics'] > 0 ) {
						echo ' <span class="al-sep">|</span> ';
					}

					if ( $content_count['quizzes'] > 0 ) {
						printf(
							// translators: placeholders: Quiz Count, Quiz/Quizzes Label.
							_nx(
								'%1$d %2$s',
								'%1$d %2$s',
								$content_count['quizzes'],
								'placeholders: Quiz Count, Quiz/Quizzes Label',
								'amrlms'
							),
							$content_count['quizzes'],
							( $content_count['quizzes'] < 2 ? esc_attr( AmrLms_Custom_Label::get_label( 'quiz' ) ) : esc_attr( AmrLms_Custom_Label::get_label( 'quizzes' ) ) ),
							number_format_i18n( $content_count['quizzes'] )
						);
					}
					?>
				</span>
			</button>
		<?php endif; ?>

	</div> <!--/.al-lesson-item-preview-->
	<?php if ( $expandable ) : ?>
		<div class="al-lesson-item-expanded al-expandable <?php echo esc_attr( 'al-nav-content-list-' . $lesson['post']->ID ); ?> <?php echo esc_attr( $expand_class ); ?>" id="<?php echo esc_attr( 'al-nav-content-list-' . $lesson['post']->ID ); ?>" data-al-expand-id="<?php echo esc_attr( 'al-nav-content-list-' . $lesson['post']->ID ); ?>">
			<div class="al-table-list al-topic-list">
				<div class="al-table-list-items">
					<?php
					if ( isset( $lesson_topics ) && ! empty( $lesson_topics ) ) :
						foreach ( $lesson_topics as $topic ) :

							amrlms_get_template_part(
								'widgets/navigation/topic-row.php',
								array(
									'topic'           => $topic,
									'course_id'       => $course_id,
									'user_id'         => $user_id,
									'widget_instance' => $widget_instance,
								),
								true
							);

						endforeach;
					endif;

					if ( isset( $widget_instance['show_lesson_quizzes'] ) && true === (bool) $widget_instance['show_lesson_quizzes'] ) :

						$show_lesson_quizzes = true;

						if ( isset( $course_pager_results[ $lesson['post']->ID ]['pager'] ) && ! empty( $course_pager_results[ $lesson['post']->ID ]['pager'] ) ) :
							$show_lesson_quizzes = ( absint( $course_pager_results[ $lesson['post']->ID ]['pager']['paged'] ) === absint( $course_pager_results[ $lesson['post']->ID ]['pager']['total_pages'] ) ? true : false );
						endif;

						/** This filter is documented in themes/al30/includes/helpers.php */
						$show_lesson_quizzes = apply_filters( 'amrlms-show-lesson-quizzes', $show_lesson_quizzes, $lesson['post']->ID, $course_id, $user_id );

						if ( $quizzes && ! empty( $quizzes ) && $show_lesson_quizzes ) :
							foreach ( $quizzes as $quiz ) :

								amrlms_get_template_part(
									'widgets/navigation/quiz-row.php',
									array(
										'course_id' => $course_id,
										'user_id'   => $user_id,
										'context'   => 'lesson',
										'quiz'      => $quiz,
									),
									true
								);

							endforeach;
						endif;

					endif;
					?>
				</div> <!--/.al-table-list-items-->
				<?php

				if ( isset( $course_pager_results[ $lesson['post']->ID ]['pager'] ) ) :
					?>
					<div class="al-table-list-footer">
						<?php
						amrlms_get_template_part(
							'modules/pagination.php',
							array(
								'pager_results'   => $course_pager_results[ $lesson['post']->ID ]['pager'],
								'pager_context'   => 'course_topics',
								'href_query_arg'  => 'al-topic-page',
								'lesson_id'       => $lesson['post']->ID,
								'course_id'       => $course_id,
								'href_val_prefix' => $lesson['post']->ID . '-',
							),
							true
						);
						?>
					</div> <!--/.al-table-list-footer-->
				<?php endif; ?>
			</div> <!--/.al-topic-list-->
		</div> <!--/.al-lesson-items-expanded-->
		<?php
	endif
	?>
</div> <!--/.al-lesson-item-->
