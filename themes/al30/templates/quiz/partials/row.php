<?php
/**
 * AmrLms AL30 Displays a single quiz row
 *
 * Available Variables:
 *
 * $user_id   :   The current user ID
 * $course_id :   The current course ID
 * $lesson    :   The current lesson
 * $topic     :   The current topic object
 * $quiz      :   The current quiz (array)
 *
 * @since 3.0.0
 * @since 4.21.3
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$quiz_classes = amrlms_quiz_row_classes( $quiz, $context );
$is_sample    = ( isset( $lesson['sample'] ) ? $lesson['sample'] : false );

$attributes = amrlms_get_course_step_attributes( $quiz['post']->ID, $course_id, $user_id );

/**
 * Filters quiz row attributes. Used while displaying a single quiz row.
 *
 * @since 3.0.0
 * @since 4.21.3  No longer used to set a tooltip message.
 *
 * @param string $attribute Quiz row attribute.
 *
 * @return string
 */
$atts = apply_filters( 'amrlms_quiz_row_atts', '' );

$amrlms_quiz_available_date = amrlms_course_step_available_date( $quiz['post']->ID, $course_id, $user_id, true );
if ( ! empty( $amrlms_quiz_available_date ) ) {
	$quiz_classes['wrapper'] .= ' amrlms-not-available';
}

/**
 * Fires before the quiz row listing.
 *
 * @since 3.0.0
 *
 * @param int $quiz_id   Quiz ID.
 * @param int $course_id Course ID.
 * @param int $user_id   User ID.
 */
do_action( 'amrlms-quiz-row-before', $quiz['post']->ID, $course_id, $user_id ); ?>
<div
	id="<?php echo esc_attr( 'al-table-list-item-' . $quiz['post']->ID ); ?>"
	class="<?php echo esc_attr( $quiz_classes['wrapper'] ); ?> <?php echo esc_attr( 'al-table-list-item-' . $quiz['post']->ID ); ?>"
	<?php echo wp_kses_post( $atts ); ?>
>
	<div class="<?php echo esc_attr( $quiz_classes['preview'] ); ?>">
		<div class="al-tooltip">
			<a
				<?php
				if (
					isset( $has_access )
					&& ! $has_access
					&& ! $is_sample
				) :
				?>
					aria-describedby="al-quiz__row-tooltip--<?php echo esc_attr( $quiz['post']->ID ); ?>"
				<?php endif; ?>
				class="<?php echo esc_attr( $quiz_classes['anchor'] ); ?>"
				href="<?php echo esc_url( amrlms_get_step_permalink( $quiz['post']->ID, $course_id ) ); ?>"
			>
				<?php
				/**
				 * Fires before the quiz row status.
				 *
				 * @since 3.0.0
				 *
				 * @param int $quiz_id   Post ID.
				 * @param int $course_id Course ID.
				 * @param int $user_id   User ID.
				 *
				 * @return void
				 */
				do_action( 'amrlms-quiz-row-status-before', $quiz['post']->ID, $course_id, $user_id );

				amrlms_status_icon( $quiz['status'], 'amrlms-quiz', null, true );
				/**
				 * Fires before the quiz row title.
				 *
				 * @since 3.0.0
				 *
				 * @param int $quiz_id   Quiz ID.
				 * @param int $course_id Course ID.
				 * @param int $user_id   User ID.
				 *
				 * @return void
				 */
				do_action( 'amrlms-quiz-row-title-before', $quiz['post']->ID, $course_id, $user_id );
				?>

				<div class="al-item-title"><?php echo wp_kses_post( apply_filters( 'the_title', $quiz['post']->post_title, $quiz['post']->ID ) ); ?></div> <?php // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound ?>

				<?php
				/**
				 * Fires after the quiz row title.
				 *
				 * @since 3.0.0
				 *
				 * @param int $quiz_id   Quiz ID.
				 * @param int $course_id Course ID.
				 * @param int $user_id   User ID.
				 *
				 * @return void
				 */
				do_action( 'amrlms-quiz-row-title-after', $quiz['post']->ID, $course_id, $user_id );
				?>
			</a>
			<?php
			if (
				isset( $has_access )
				&& ! $has_access
				&& ! $is_sample
			) :
			?>
				<div
					class="al-tooltip__text"
					id="al-quiz__row-tooltip--<?php echo esc_attr( $quiz['post']->ID ); ?>"
					role="tooltip"
				>
					<?php esc_html_e( "You don't currently have access to this content", 'amrlms' ); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php
		if ( ! empty( $attributes ) ) :
			foreach ( $attributes as $attribute ) :
				?>
			<span class="<?php echo esc_attr( 'al-status ' . $attribute['class'] ); ?>">
				<span class="<?php echo esc_attr( 'al-icon ' . $attribute['icon'] ); ?>"></span>
				<?php echo esc_html( $attribute['label'] ); ?>
			</span>
				<?php
			endforeach;
		endif;
		?>
	</div> <!--/.list-item-preview-->
</div>
<?php
/**
 * Fires after the quiz row listing.
 *
 * @since 3.0.0
 *
 * @param int $quiz_id   Quiz ID.
 * @param int $course_id Course ID.
 * @param int $user_id   User ID.
 */
do_action( 'amrlms-quiz-row-after', $quiz['post']->ID, $course_id, $user_id );
