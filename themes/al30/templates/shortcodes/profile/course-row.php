<?php
/**
 * AmrLms AL30 Displays a user's profile course progress row.
 *
 * @since 3.0.0
 * @version 5.3.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use AmrLms\Core\App;
use AmrLms\Core\Models\Product;
use AmrLms\Core\Modules\Certificates\V3\Credentials\Entity_Type;
use AmrLms\Core\Modules\Certificates\V3\Endpoints\Verification;

$course      = get_post( $course_id );
$course_link = get_permalink( $course_id );

/**
 * Product object.
 *
 * @var Product $al_product
 */
$al_product = Product::create_from_post( $course );

$al_user = get_user_by( 'id', $user_id );

$progress = amrlms_course_progress(
	array(
		'user_id'   => $user_id,
		'course_id' => $course_id,
		'array'     => true,
	)
);

$status = ( 100 === absint( $progress['percentage'] ) ) ? 'completed' : 'notcompleted';

if ( absint( $progress['percentage'] ) > 0 && 100 !== absint( $progress['percentage'] ) ) {
	$status = 'progress';
}

/**
 * Filters shortcode course row CSS class.
 *
 * @since 3.0.0
 *
 * @param string $course_row_class List of the course row CSS classes
 */
$course_class = apply_filters(
	'amrlms-course-row-class',
	'al-item-list-item al-item-list-item-course al-expandable ' . ( 100 === absint( $progress['percentage'] ) ? 'amrlms-complete' : 'amrlms-incomplete' ),
	$course,
	$user_id
);
?>

<div class="<?php echo esc_attr( $course_class ); ?>" id="<?php echo esc_attr( 'al-course-list-item-' . $course_id ); ?>">
	<div class="al-item-list-item-preview">

		<a href="<?php echo esc_url( get_the_permalink( $course_id ) ); ?>" class="al-item-name">
			<?php amrlms_status_icon( $status, get_post_type(), null, true ); ?>
			<span
				aria-level="4"
				class="al-course-title"
				role="heading"
			>
				<?php echo esc_html( get_the_title( $course_id ) ); ?>
			</span>
		</a> <!--/.al-course-name-->

		<?php
		// add badge according to course Start/End Date.
		$al_badge_text = '';
		if ( $al_product->has_ended( $al_user ) ) {
			$al_badge_text = __( 'Ended', 'amrlms' );
		} elseif ( $al_product->is_pre_ordered( $al_user ) ) {
			$al_badge_text = __( 'Pre-ordered', 'amrlms' );
		}
		?>

		<?php if ( ! empty( $al_badge_text ) ) : ?>
			<span class="al-status">
				<?php echo esc_html( $al_badge_text ); ?>
			</span>
		<?php endif; ?>

		<div class="al-item-details">

			<?php
			$amrlms_certificate_link = amrlms_get_course_certificate_link( $course->ID, $user_id );
			if ( ! empty( $amrlms_certificate_link ) ) :
				?>
				<a class="al-certificate-link" target="_blank" href="<?php echo esc_url( $amrlms_certificate_link ); ?>" aria-label="<?php esc_attr_e( 'Certificate', 'amrlms' ); ?>"><span class="al-icon al-icon-certificate"></span></span></a>
				<?php
				$amrlms_verification_course_id = $course instanceof WP_Post ? $course->ID : 0;
				$amrlms_verification_url       = App::get( Verification::class )->get_url_for(
					$al_user instanceof WP_User ? $al_user->ID : 0,
					Entity_Type::COURSE(),
					$amrlms_verification_course_id
				);

				if ( $amrlms_verification_url !== '' ) :
					?>
					<a class="al-certificate-verification-link" href="<?php echo esc_url( $amrlms_verification_url ); ?>" target="_blank" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: Course title. */ __( 'Verify the certificate for %s', 'amrlms' ), get_the_title( $amrlms_verification_course_id ) ) ); ?>"><?php esc_html_e( 'Verify', 'amrlms' ); ?></a>
					<?php
				endif;
				?>
			<?php endif; ?>

			<?php echo wp_kses_post( amrlms_status_bubble( $status, 'course', false ) ); ?>

			<button
				aria-controls="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
				aria-expanded="false"
				class="al-expand-button al-primary-background al-compact al-not-mobile"
				data-al-expands="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
				data-al-expand-text="<?php esc_html_e( 'Expand', 'amrlms' ); ?>"
				data-al-collapse-text="<?php esc_html_e( 'Collapse', 'amrlms' ); ?>"
			>
				<span class="al-icon-arrow-down al-icon"></span>
				<span class="al-text screen-reader-text"><?php esc_html_e( 'Expand', 'amrlms' ); ?></span>

				<span class="screen-reader-text">
					<?php echo esc_html( get_the_title( $course_id ) ); ?>
				</span>
			</button> <!--/.al-expand-button-->

			<button
				aria-controls="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
				aria-expanded="false"
				class="al-expand-button al-button-alternate al-mobile-only"
				data-al-expands="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
				data-al-expand-text="<?php esc_html_e( 'Expand', 'amrlms' ); ?>"
				data-al-collapse-text="<?php esc_html_e( 'Collapse', 'amrlms' ); ?>"
			>
				<span class="al-icon-arrow-down al-icon"></span>
				<span class="al-text al-primary-color"><?php esc_html_e( 'Expand', 'amrlms' ); ?></span>

				<span class="screen-reader-text">
					<?php echo esc_html( get_the_title( $course_id ) ); ?>
				</span>
			</button> <!--/.al-expand-button-->

		</div> <!--/.al-course-details-->

	</div> <!--/.al-course-preview-->
	<div
		class="al-item-list-item-expanded"
		data-al-expand-id="<?php echo esc_attr( 'al-course-list-item-' . $course_id ); ?>"
		id="<?php echo esc_attr( 'al-course-list-item-' . $course_id . '-container' ); ?>"
	>

		<?php
		amrlms_get_template_part(
			'shortcodes/profile/course-progress.php',
			array(
				'user_id'   => $user_id,
				'course_id' => $course_id,
				'progress'  => $progress,
			),
			true
		);

		$assignments = amrlms_get_course_assignments( $course_id, $user_id );

		$amrlms_posts_per_page = AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Section_General_Per_Page', 'per_page' );
		if ( isset( $shortcode_atts['quiz_num'] ) && '' !== $shortcode_atts['quiz_num'] && intval( $shortcode_atts['quiz_num'] ) > 0 ) {
			$amrlms_quizzes_per_page = intval( $shortcode_atts['quiz_num'] );
		} else {
			$amrlms_quizzes_per_page = intval( $amrlms_posts_per_page );
		}

		if ( $assignments || ! empty( $quiz_attempts[ $course_id ] ) ) :
			if ( isset( $quiz_attempts[ $course_id ] ) ) {
				$quiz_attempts['total_quiz_items'] = count( $quiz_attempts[ $course_id ] );
				$quiz_attempts['total_quiz_pages'] = ceil( count( $quiz_attempts[ $course_id ] ) / $amrlms_quizzes_per_page );
				$quiz_attempts['quizzes-paged']    = ( isset( $_GET['profile-quizzes'] ) ? intval( $_GET['profile-quizzes'] ) : 1 );
				if ( $quiz_attempts['total_quiz_items'] >= $quiz_attempts['total_quiz_pages'] ) {
					$quiz_attempts[ $course_id ] = array_slice( $quiz_attempts[ $course_id ], ( $quiz_attempts['quizzes-paged'] * $amrlms_quizzes_per_page ) - $amrlms_quizzes_per_page, $amrlms_quizzes_per_page, false );
				}
			}
			?>

			<div class="al-item-contents">

				<?php
				/**
				 * Filters Whether to show profiles quizzes.
				 *
				 * @since 2.5.8
				 *
				 * @param boolean $show_quizzes Whether to show profile quizzes.
				 */
				if ( ! empty( $quiz_attempts[ $course_id ] ) && isset( $shortcode_atts['show_quizzes'] ) && true === (bool) $shortcode_atts['show_quizzes'] && apply_filters( 'amrlms_show_profile_quizzes', $shortcode_atts['show_quizzes'] ) ) :

					amrlms_get_template_part(
						'shortcodes/profile/quizzes.php',
						array(
							'user_id'       => $user_id,
							'course_id'     => $course_id,
							'quiz_attempts' => $quiz_attempts,
						),
						true
					);

					$amrlms_profile_quiz_pager = array(
						'paged'          => $quiz_attempts['quizzes-paged'],
						'total_items'    => $quiz_attempts['total_quiz_items'],
						'total_pages'    => $quiz_attempts['total_quiz_pages'],
						'quiz_num'       => $amrlms_quizzes_per_page,
						'quiz_course_id' => $course_id,
					);

					amrlms_get_template_part(
						'modules/pagination',
						array(
							'pager_results' => $amrlms_profile_quiz_pager,
							'pager_context' => 'profile_quizzes',
						),
						true
					);
				endif;
				?>

				<?php
				if ( $assignments && ! empty( $assignments ) ) :

					amrlms_get_template_part(
						'shortcodes/profile/assignments.php',
						array(
							'user_id'     => $user_id,
							'course_id'   => $course_id,
							'assignments' => $assignments,
						),
						true
					);

				endif;
				?>

			</div> <!--/.al-course-contents-->

		<?php endif; ?>

	</div> <!--/.al-course-list-item-expanded-->

</div> <!--/.al-course-list-item-->
