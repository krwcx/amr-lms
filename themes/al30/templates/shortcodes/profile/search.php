<?php
/**
 * AmrLms AL30 Displays a user's profile search.
 *
 * @since 3.0.0
 * @version 4.21.3
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amrlms_profile_search_query = (
	isset( $_GET['al-profile-search'], $_GET['al-profile-search-nonce'] ) &&
	! empty( $_GET['al-profile-search'] ) &&
	wp_verify_nonce( $_GET['al-profile-search-nonce'], 'amrlms_profile_course_search_nonce' ) ?
	sanitize_text_field( $_GET['al-profile-search'] ) :
	false
);

$amrlms_search_is_expanded = ( false !== (bool) $amrlms_profile_search_query ? 'al-expanded' : '' ); ?>
<div class="al-item-search al-expandable <?php echo esc_attr( $amrlms_search_is_expanded ); ?>" id="al-course-search" data-al-expand-id="al-course-search">
<div class="al-item-search-wrapper">

	<button
		aria-controls="al-course-search"
		aria-expanded="false"
		class="al-closer"
	>
		<?php echo esc_html_e( 'close', 'amrlms' ); ?>
	</button>

	<h4 class="al-item-search-heading">
	<?php
		printf(
			// translators: Profile Search Courses.
			esc_html_x( 'Search Your %s', 'Profile Search Courses', 'amrlms' ),
			esc_attr( AmrLms_Custom_Label::get_label( 'courses' ) )
		);
		?>
	</h4>

	<form method="get" action="" class="al-item-search-fields" data-nonce="<?php echo esc_attr( wp_create_nonce( 'amrlms_profile_course_search_nonce' ) ); ?>">

		<div class="al-item-search-name">
			<label for="course_name_field">
			<?php
				printf(
					// translators: Profile Course Label.
					esc_html_x( '%s Name', 'Profile Course Label', 'amrlms' ),
					esc_attr( AmrLms_Custom_Label::get_label( 'course' ) )
				);
				?>
			</label>
			<input type="text" id="course_name_field" value="<?php echo esc_attr( $amrlms_profile_search_query ); ?>" class="al-course-nav-field" name="al-profile-search">
			<?php if ( false !== (bool) $amrlms_profile_search_query ) : ?>
				<a href="<?php the_permalink(); ?>" class="al-reset-button"><?php esc_html_e( 'reset', 'amrlms' ); ?></a>
			<?php endif; ?>
			<input type="hidden" name="al-profile-page" value="1">
		</div> <!--/.al-course-search-name-->
		<?php
		/*
		* Shortcode doesn't support search by status at this time
		*
		<div class="al-item-search-status">
			<label for="course_status"><?php echo esc_html_e( 'Status', 'amrlms' ); ?></label>
			<div class="al-select-field">
				<select name="course_status">
					<?php
					$options = apply_filters( 'amrlms_course_search_statues', array(
						array(
							'value' =>  'progress',
							'title' =>  __( 'In Progress', 'amrlms' )
						),
						array(
							'value' =>  'completed',
							'title' =>  __( 'Completed', 'amrlms' )
						),
					) );
					foreach( $options as $option ): ?>
						<option value="<?php echo esc_attr($option['value']); ?>"><?php echo esc_html($option['title']); ?></option>
					<?php
					endforeach; ?>
				</select>
			</div>
		</div> <!--/.al-course-search-status-->
		*/
		?>

		<div class="al-item-search-submit">
			<input type="submit" class="al-button" value="<?php esc_html_e( 'Search', 'amrlms' ); ?>" name="submit">
		</div> <!--/.al-course-search-submit-->
		<?php
		$amrlms_profile_course_search_nonce_field = 'amrlms_profile_course_search_nonce_fieal_' . $user_id;
		wp_nonce_field( 'amrlms_profile_course_search_nonce', $amrlms_profile_course_search_nonce_field );
		?>
	</form> <!--/.al-course-search-fields-->
</div> <!--/.al-course-search-wrapper-->
</div> <!--/.al-course-search-->
<?php
if ( $amrlms_profile_search_query ) :
	amrlms_get_template_part(
		'shortcodes/profile/search-results.php',
		array(
			'amrlms_profile_search_query' => $amrlms_profile_search_query,
		),
		true
	);
endif; ?>
