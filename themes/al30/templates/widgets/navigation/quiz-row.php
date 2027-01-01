<?php
/**
 * AmrLms AL30 Displays course navigation quiz row
 *
 * @since 3.0.0
 * @version 4.21.5
 *
 * @package AmrLms\Templates\AL30\Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_current_quiz = get_the_ID() === absint( $quiz['post']->ID );

$classes = array(
	'container' => 'al-lesson-item' . ( $is_current_quiz ? ' al-is-current-lesson ' : '' ) . ( 'completed' === $quiz['status'] ? ' amrlms-complete' : ' amrlms-incomplete' ),
	'wrapper'   => 'al-lesson-item-preview' . ( $is_current_quiz ? ' al-is-current-item ' : '' ),
	'anchor'    => 'al-lesson-item-preview-heading al-primary-color-hover',
	'title'     => 'al-lesson-title',
);

if ( isset( $context ) && 'lesson' === $context ) {
	$classes['container'] = 'al-table-list-item' . ( 'completed' === $quiz['status'] ? ' amrlms-complete' : ' amrlms-incomplete' );
	$classes['wrapper']   = 'al-table-list-item-wrapper';
	$classes['anchor']    = 'al-table-list-item-preview al-primary-color-hover' . ( $is_current_quiz ? ' al-is-current-item ' : '' );
	$classes['title']     = 'al-topic-title';
}
$attributes = amrlms_get_course_step_attributes( $quiz['post']->ID, $course_id, $user_id );

$amrlms_quiz_available_date = amrlms_course_step_available_date( $quiz['post']->ID, $course_id, $user_id, true );
if ( ! empty( $amrlms_quiz_available_date ) ) {
	$classes['wrapper'] .= ' amrlms-not-available';
}
?>

<div class="<?php echo esc_attr( $classes['container'] ); ?>">
	<div class="<?php echo esc_attr( $classes['wrapper'] ); ?>">
		<a
			<?php if ( $is_current_quiz ) : ?>
				aria-current="page"
			<?php endif; ?>
			class="<?php echo esc_attr( $classes['anchor'] ); ?>"
			href="<?php echo esc_url( amrlms_get_step_permalink( $quiz['post']->ID, $course_id ) ); ?>"
		>

			<?php amrlms_status_icon( $quiz['status'], 'amrlms-quiz', null, true ); ?>

			<div class="<?php echo esc_attr( $classes['title'] ); ?>"><?php
			echo wp_kses_post( get_the_title( $quiz['post'] ) );
			if ( ! empty( $attributes ) ) :
				foreach ( $attributes as $attribute ) :
				?>
					<span class="al-status-icon al-tooltip <?php echo esc_attr( $attribute['class'] ); ?>">
						<span
							aria-describedby="al-navigation-widget__quiz-row-tooltip--<?php echo esc_attr( $quiz['post']->ID ); ?>-<?php echo esc_attr( $attribute['icon'] ); ?>"
							class="al-icon <?php echo esc_attr( $attribute['icon'] ); ?>"
							tabindex="0"
						></span>

						<span
							class="al-tooltip__text"
							id="al-navigation-widget__quiz-row-tooltip--<?php echo esc_attr( $quiz['post']->ID ); ?>-<?php echo esc_attr( $attribute['icon'] ); ?>"
							role="tooltip"
						>
							<?php echo esc_html( $attribute['label'] ); ?>
						</span>
					</span>
				<?php
				endforeach;
			endif;
			?>
			</div> <?php // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound ?>
			<!--/.al-lesson-title-->

		</a> <!--/.al-lesson-item-preview-heading-->
	</div> <!--/.al-lesson-item-preview-->
</div>
