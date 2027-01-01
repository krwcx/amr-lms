<?php
/**
 * AmrLms AL30 Displays course list
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $post;

$course_id = (int) $shortcode_atts['course_id'];

if ( is_user_logged_in() ) {
	$user_id = get_current_user_id();
} else {
	$user_id = false;
}
?>

<div class="amrlms-wrapper">
	<div class="al-item-list">
		<div class="al-item-list-item">
			<div class="al-item-list-item-preview">
				<?php
				if ( AmrLms_Settings_Section::get_section_setting( 'AmrLms_Settings_Groups_CPT', 'public' ) !== 'yes' && $shortcode_atts['post_type'] === 'groups' ) {
					echo esc_html( get_the_title() );
				} else {
					?>
					<a class="al-item-name al-primary-color-hover" href="<?php echo esc_url( amrlms_get_step_permalink( get_the_ID() ) ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
					<?php
				}
				?>
			</div>
		</div>
	</div>

	<?php
	switch ( get_post_type() ) {

		case ( 'amrlms-courses' ):
				$wrapper = array(
					'<div class="amrlms-wrapper">
                        <div class="al-item-list">',
					'</div>
                    </div>',
				);

				$output = amrlms_get_template_part(
					'/course/partials/row.php',
					array(
						'course_id' => $course_id,
						'user_id'   => $user_id,
					)
				);


			break;

		case ( 'amrlms-lessons' ):
			global $course_lessons_results;

			if ( isset( $course_lessons_results['pager'] ) ) :
				amrlms_get_template_part(
					'modules/pagination.php',
					array(
						'pager_results' => $course_lessons_results['pager'],
						'pager_context' => 'course_lessons',
					),
					true
				);
			endif;

			break;

		case ( 'amrlms-topic' ):
			$wrapper = array(
				'<div class="amrlms-wrapper">
                    <div class="al-item-list">',
				'</div>
                </div>',
			);

			$output = amrlms_get_template_part(
				'/topic/partials/row.php',
				array(
					'topic'     => $post,
					'course_id' => $course_id,
					'user_id'   => $user_id,
				)
			);

			break;
	}
	?>
</div>
