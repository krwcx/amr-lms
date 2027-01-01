<?php
/**
 * AmrLms AL30 Displays a single lesson row that appears in the course content listing
 *
 * Available Variables:
 * WIP
 *
 * @since 3.0.0
 * @version 4.21.4
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Populate a list of topics and quizzes for this lesson
 *
 * @var $topics [array]
 * @var $quizzes [array]
 * @since 3.0.0
 */
$topics        = ! empty( $lesson_topics ) && ! empty( $lesson_topics[ $lesson['post']->ID ] ) ? $lesson_topics[ $lesson['post']->ID ] : '';
$quizzes       = amrlms_get_lesson_quiz_list( $lesson['post']->ID, $user_id, $course_id );
$attributes    = amrlms_get_course_step_attributes( $lesson['post']->ID, $course_id, $user_id );
$content_count = amrlms_get_lesson_content_count( $lesson, $course_id );

// Fallbacks.
$count    = ( isset( $count ) ? $count : 0 );
$sections = ( isset( $sections ) ? $sections : array() );

/**
 * Filters lesson row attributes. Used while displaying lesson lists in a course.
 *
 * @since 3.0.0
 * @since 4.21.3 No longer used to set a tooltip message.
 *
 * @param string $attribute Lesson row attribute.
 *
 * @return string
 */
$atts = apply_filters( 'amrlms_lesson_row_atts', '', $lesson['post']->ID, $course_id, $user_id );

/**
 * New logic to override sample lessons access AMRLMS-3854
 */
if ( ( empty( $atts ) ) && ( ! is_user_logged_in() ) ) {
	if ( 'is_sample' === $lesson['sample'] ) {
		/** This filter is documented in themes/al30/includes/helpers.php */
		if ( true !== (bool) apply_filters( 'amrlms_lesson_sample_access', true, $lesson['post']->ID, $course_id, $user_id ) ) {
			/**
			 * Filters lesson row attributes if the access to sample lesson is not allowed to a user.
			 *
			 * @since 3.1.4
			 * @since 4.21.3 No longer used to set a tooltip message.
			 *
			 * @param string $attribute Lesson row attribute. The attribute value to show if the sample lesson is not accessible.
			 * @param int    $lesson_id Lesson ID.
			 * @param int    $course_id Course ID.
			 * @param int    $user_id   User ID.
			 *
			 * @return string
			 */
			$atts = apply_filters( 'amrlms_lesson_row_atts_sample_no_access', '', $lesson['post']->ID, $course_id, $user_id );
		}
	}
}

/**
 * Fires before a lesson row.
 *
 * @since 3.0.0
 *
 * @param int $lesson_id Lesson ID.
 * @param int $course_id Course ID.
 * @param int $user_id   User ID.
 */
do_action( 'amrlms-lesson-row-before', $lesson['post']->ID, $course_id, $user_id );

if ( isset( $sections[ $lesson['post']->ID ] ) ) :

	amrlms_get_template_part(
		'lesson/partials/section.php',
		array(
			'section'   => $sections[ $lesson['post']->ID ],
			'course_id' => $course_id,
			'user_id'   => $user_id,
		),
		true
	);

endif; ?>

<div
	class="<?php amrlms_lesson_row_class( $lesson, $has_access, $topics, $quizzes ); ?>"
	id="<?php echo esc_attr( 'al-expand-' . $lesson['post']->ID ); ?>"
	data-al-expand-id="<?php echo esc_attr( 'al-expand-' . $lesson['post']->ID ); ?>"
	<?php echo wp_kses_post( $atts ); ?>
>
	<div class="al-item-list-item-preview">
		<div class="al-tooltip">
			<?php
			/**
			 * Fires before a lesson title.
			 *
			 * @since 3.0.0
			 *
			 * @param int $lesson_id Lesson ID.
			 * @param int $course_id Course ID.
			 * @param int $user_id   User ID.
			 *
			 * @return void
			 */
			do_action( 'amrlms-lesson-row-title-before', $lesson['post']->ID, $course_id, $user_id );
			?>

			<a
				<?php if ( isset( $has_access ) && ! $has_access ) : ?>
					aria-describedby="al-lesson__row-tooltip--<?php echo esc_attr( $lesson['post']->ID ); ?>"
				<?php endif; ?>
				class="al-item-name al-primary-color-hover"
				href="<?php echo esc_attr( amrlms_get_step_permalink( $lesson['post']->ID, $course_id ) ); ?>"
			>
				<?php
				$lesson_progress = amrlms_lesson_progress( $lesson['post'] );
				if ( is_array( $lesson_progress ) ) {
					$status = ( $lesson_progress['completed'] > 0 && 'completed' !== $lesson['status'] ? 'progress' : $lesson['status'] );
				} else {
					$status = $lesson['status'];
				}

				amrlms_status_icon( $status, $lesson['post']->post_type, null, true );
				?>
				<div class="al-item-title">
					<?php
					// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
					echo wp_kses_post( apply_filters( 'the_title', $lesson['post']->post_title, $lesson['post']->ID ) );

					/**
					 * Display content counts if the lesson has topics
					 */
					/**
					 * Filters whether to show lesson row attributes in lesson listing.
					 *
					 * @since 3.0.0
					 *
					 * @param boolean $show_row_attributes Whether to show lesson row attributes.
					 *
					 * @return boolean
					 */
					if ( ! empty( $topics ) || ! empty( $quizzes ) || ! empty( $attributes ) || apply_filters( 'amrlms-lesson-row-attributes', false ) ) :

						/**
						 * Fires after the lesson topic counts.
						 *
						 * @since 3.0.0
						 *
						 * @param int $lesson_id Lesson ID.
						 * @param int $course_id Course ID.
						 * @param int $user_id   User ID.
						 *
						 * @return void
						 */
						do_action( 'amrlms-lesson-row-topic-count-before', $lesson['post']->ID, $course_id, $user_id );
						?>

						<span class="al-item-components">

							<?php
							/**
							 * Fires after the lesson topic counts.
							 *
							 * @since 3.0.0
							 *
							 * @param int $lesson_id Lesson ID.
							 * @param int $course_id Course ID.
							 * @param int $user_id   User ID.
							 *
							 * @return void
							 */
							do_action( 'amrlms-lesson-components-before', $lesson['post']->ID, $course_id, $user_id );

							if ( $content_count['topics'] > 0 ) :
								?>
								<span class="al-item-component">
								<?php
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
								?>
								</span>
								<?php
							endif;

							if ( $content_count['topics'] > 0 && $content_count['quizzes'] > 0 ) {
								echo '<span class="al-sep">|</span>';
							}

							if ( $content_count['quizzes'] > 0 ) :
								?>
								<span class="al-item-component">
								<?php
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
								?>
								</span>
								<?php
							endif;

							if ( ! empty( $attributes ) ) :
								foreach ( $attributes as $attribute ) :
									$al_icon_class = isset( $attribute['icon'] ) && ! empty( $attribute['icon'] )
													? 'al-icon ' . $attribute['icon']
													: '';
									?>
								<span class="<?php echo esc_attr( 'al-status ' . ( $attribute['class'] ?? '' ) ); ?>">
									<span class="<?php echo esc_attr( $al_icon_class ); ?>"></span>
									<?php echo esc_html( $attribute['label'] ); ?>
								</span>
									<?php
								endforeach;
							endif;

							/**
							 * Fires after the lesson topic counts.
							 *
							 * @since 3.0.0
							 *
							 * @param int $lesson_id Lesson ID.
							 * @param int $course_id Course ID.
							 * @param int $user_id   User ID.
							 *
							 * @return void
							 */
							do_action( 'amrlms-lesson-components-after', $lesson['post']->ID, $course_id, $user_id );
							?>

						</span> <!--/.al-item-components-->
						<?php
						/**
						 * Fires after the lesson topic counts.
						 *
						 * @since 3.0.0
						 *
						 * @param int $lesson_id Lesson ID.
						 * @param int $course_id Course ID.
						 * @param int $user_id   User ID.
						 *
						 * @return void
						 */
						do_action( 'amrlms-lesson-preview-after', $lesson['post']->ID, $course_id, $user_id );
						?>
					<?php endif; ?>

				</div> <!--/.al-item-title-->
			</a>

			<?php
			if (
				isset( $has_access )
				&& ! $has_access
				&& $lesson['sample'] === 'is_not_sample'
			) :
			?>
				<div
					class="al-tooltip__text"
					id="al-lesson__row-tooltip--<?php echo esc_attr( $lesson['post']->ID ); ?>"
					role="tooltip"
				>
					<?php echo esc_html__( "You don't currently have access to this content", 'amrlms' ); ?>
				</div>
			<?php
			elseif (
				! is_user_logged_in()
				&& $lesson['sample'] === 'is_sample'
				/** This filter is documented in themes/al30/includes/helpers.php */
				&& (bool) apply_filters( 'amrlms_lesson_sample_access', true, $lesson['post']->ID, $course_id, $user_id ) !== true
			) :
			?>
				<div
					class="al-tooltip__text"
					id="al-lesson__row-tooltip--<?php echo esc_attr( $lesson['post']->ID ); ?>"
					role="tooltip"
				>
					<?php echo esc_html__( 'Please login to view sample content', 'amrlms' ); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php
		/**
		 * Fires after the lesson title.
		 *
		 * @since 3.0.0
		 *
		 * @param int $lesson_id Lesson ID.
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-lesson-row-title-after', $lesson['post']->ID, $course_id, $user_id );
		?>

		<div class="al-item-details">
			<?php

			/**
			 * Fires before the attribute bubbles.
			 *
			 * @since 3.0.0
			 *
			 * @param int $lesson_id Lesson ID.
			 * @param int $course_id Course ID.
			 * @param int $user_id   User ID.
			 */
			do_action( 'amrlms-lesson-row-attributes-before', $lesson['post']->ID, $course_id, $user_id );

			/**
			 * If this lesson has topics or quizzes show an expand button
			 *
			 * @var [type]
			 */
			if ( ! empty( $topics ) || ! empty( $quizzes ) ) :
				/**
				 * Fires before the expand button.
				 *
				 * @since 3.0.0
				 *
				 * @param int $lesson_id Lesson ID.
				 * @param int $course_id Course ID.
				 * @param int $user_id   User ID.
				 */
				do_action( 'amrlms-lesson-row-expand-before', $lesson['post']->ID, $course_id, $user_id );
				?>

				<button
					aria-controls="<?php echo esc_attr( 'al-expand-' . $lesson['post']->ID . '-container' ); ?>"
					aria-expanded="false"
					class="al-expand-button al-button-alternate"
					data-al-collapse-text="<?php esc_html_e( 'Collapse', 'amrlms' ); ?>"
					data-al-expand-text="<?php esc_html_e( 'Expand', 'amrlms' ); ?>"
					data-al-expands="<?php echo esc_attr( 'al-expand-' . $lesson['post']->ID. '-container' ); ?>"
				>
					<span class="al-icon-arrow-down al-icon al-primary-background"></span>
					<span class="al-text al-primary-color"><?php esc_html_e( 'Expand', 'amrlms' ); ?></span>

					<span class="screen-reader-text">
						<?php echo esc_html( get_the_title( $lesson['post']->ID ) ); ?>
					</span>
				</button> <!--/.al-expand-button-->

				<?php
				/**
				 * Fires after the lesson title.
				 *
				 * @since 3.0.0
				 *
				 * @param int $lesson_id Lesson ID.
				 * @param int $course_id Course ID.
				 * @param int $user_id   User ID.
				 */
				do_action( 'amrlms-lesson-row-expand-after', $lesson['post']->ID, $course_id, $user_id );

			endif;
			?>
		</div> <!--/.al-item-details-->

		<?php
		/**
		 * Fires after the attribute bubbles.
		 *
		 * @since 3.0.0
		 *
		 * @param int $lesson_id Lesson ID.
		 * @param int $course_id Course ID.
		 * @param int $user_id   User ID.
		 */
		do_action( 'amrlms-lesson-row-attributes-after', $lesson['post']->ID, $course_id, $user_id );
		?>

	</div> <!--/.al-item-list-item-preview-->
	<?php
	/**
	 * If the lesson has associated topics, display a list
	 *
	 * @var $topics [array]
	 * @since 3.0.0
	 */
	if ( ! empty( $topics ) || ! empty( $quizzes ) ) :
		?>
		<div
			class="al-item-list-item-expanded"
			id="<?php echo esc_attr( 'al-expand-' . $lesson['post']->ID . '-container' ); ?>"
		>
			<?php
			/**
			 * Fires before the topic/quiz list
			 *
			 * @since 3.0.0
			 *
			 * @param int $lesson_id Lesson ID.
			 * @param int $course_id Course ID.
			 * @param int $user_id   User ID.
			 */
			do_action( 'amrlms-lesson-row-topic-list-before', $lesson['post']->ID, $course_id, $user_id );

			amrlms_get_template_part(
				'lesson/listing.php',
				array(
					'lesson'               => $lesson,
					'topics'               => $topics,
					'quizzes'              => $quizzes,
					'course_id'            => $course_id,
					'user_id'              => $user_id,
					'course_pager_results' => $course_pager_results,
				),
				true
			);

			/**
			 * Fires after the topic/quiz list.
			 *
			 * @since 3.0.0
			 *
			 * @param int $lesson_id Lesson ID.
			 * @param int $course_id Course ID.
			 * @param int $user_id   User ID.
			 */
			do_action( 'amrlms-lesson-row-topic-list-after', $lesson['post']->ID, $course_id, $user_id );
			?>
		</div> <!--/.al-item-list-item-expanded-->
	<?php endif; ?>
</div> <!--/.al-item-list-item-->
	<?php
	/**
	 * Fires after a lesson row.
	 *
	 * @since 3.0.0
	 *
	 * @param int $lesson_id Lesson ID.
	 * @param int $course_id Course ID.
	 * @param int $user_id   User ID.
	 */
	do_action( 'amrlms-lesson-row-after', $lesson['post']->ID, $course_id, $user_id ); ?>
