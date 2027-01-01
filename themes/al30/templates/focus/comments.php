<?php
/**
 * AmrLms AL30 focus mode comments list wrapper.
 *
 * @since 3.0.0
 * @version 4.20.2
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div class="al-focus-comments">
	<?php
	/**
	 * Fires before the comments in focus mode.
	 *
	 * @since 3.0.0
	 *
	 * @param int $course_id Course ID.
	 * @param int $user_id   User ID.
	 */
	do_action( 'amrlms-focus-content-comments-before', $course_id, $user_id );

	$amrlms_comment_count = wp_count_comments( get_the_id() );
	if ( ( ! empty( $amrlms_comment_count ) ) && ( $amrlms_comment_count->approved > 0 ) && ( ! isset( $_GET['replytocom'] ) ) ) {
		?>
		<div class="al-focus-comments__heading">
			<div class="al-focus-comments__header">
				<?php
				printf(
					esc_html(
						// translators: single approved comment, multiple approved comments.
						_nx( '%s Comment', '%s Comments', $amrlms_comment_count->approved, 'comments', 'amrlms' )
					),
					esc_html( number_format_i18n( $amrlms_comment_count->approved ) )
				);
				?>
			</div>
			<div class="al-focus-comments__heading-actions">
				<button
					aria-controls="al-comments"
					aria-expanded="true"
					class="al-expand-button al-button-alternate al-expanded"
					data-al-collapse-text="<?php esc_html_e( 'Collapse Comments', 'amrlms' ); ?>"
					data-al-expand-text="<?php esc_html_e( 'Expand Comments', 'amrlms' ); ?>"
					data-al-expands="al-comments"
					id="al-expand-button-comments"
				>
					<span class="al-text"><?php esc_html_e( 'Collapse Comments', 'amrlms' ); ?></span>
					<span class="al-icon-arrow-down al-icon"></span>
				</button>
			</div>
		</div>
		<?php
	}
	?>

	<div class="al-focus-comments__comments al-expanded" id="al-comments" data-al-expand-id="al-comments">
		<div class="al-focus-comments__comments-items" id="al-comments-wrapper">
			<?php
			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) {
				// Add filter to direct comments to our template.
				add_filter(
					'comments_template',
					function( $theme_template = '' ) {
						$theme_template_alt = amrlms_LMS::get_template( 'focus/comments_list.php', null, null, true );
						if ( ! empty( $theme_template_alt ) ) {
							$theme_template = $theme_template_alt;
						}

						return $theme_template;
					},
					999,
					1
				);

				comments_template();

				if ( ! isset( $_GET['replytocom'] ) ) {
					the_comments_navigation();
				}
			}
			?>
		</div>
	</div>
	<?php
	/**
	 * Fires after the comments in focus mode.
	 *
	 * @since 3.0.0
	 *
	 * @param int $course_id Course ID.
	 * @param int $user_id   User ID.
	 */
	do_action( 'amrlms-focus-content-comments-after', $course_id, $user_id );
	if ( ! empty( $amrlms_comment_count ) && 0 === absint( $amrlms_comment_count->approved ) ) :
		?>
	<button
		aria-controls="al-comments-form"
		aria-expanded="false"
		class="al-expand-button al-button-alternate"
		id="al-comments-post-button"
	>
		<span class="al-icon-arrow-down al-icon"></span>
		<span class="al-text"><?php esc_html_e( 'Post a comment', 'amrlms' ); ?></span>
	</button>
		<?php
	endif;
	$amrlms_comment_form_state = ( ! empty( $amrlms_comment_count ) && 0 === absint( $amrlms_comment_count->approved ) ) ? ' al-collapsed' : '';
	?>
	<div class="al-focus-comments__form-container<?php echo esc_attr( $amrlms_comment_form_state ); ?>" id="al-comments-form">
		<?php
		/**
		 * Filters Focus mode comment form arguments.
		 *
		 * @since 3.0.0
		 *
		 * @param array $comment_arguments Focus mode comment form arguments to be used in comments_open function.
		 */
		$args = apply_filters(
			'amrlms_focus_mode_comment_form_args',
			array(
				'title_reply' => esc_html__( 'Leave a Comment', 'amrlms' ),
			)
		);

		comment_form( $args );
		?>
	</div>
	<?php
	/**
	 * Fires after the comment form in focus mode.
	 *
	 * @since 3.0.0
	 *
	 * @param int $course_id Course ID.
	 * @param int $user_id   User ID.
	 */
	do_action( 'amrlms-focus-content-comment-form-after', $course_id, $user_id );
	?>
</div> <!--/al-focus-comments-->
