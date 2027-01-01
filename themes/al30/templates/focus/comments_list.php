<?php
/**
 * AmrLms AL30 focus mode prints the comments list output.
 *
 * @since 3.0.0
 *
 * @package AmrLms\Templates\AL30
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'amrlms_focus_mode_comments_list' ) ) {
	/**
	 * Prints the focus mode comments list output.
	 *
	 * Used as a callback by `wp_list_comments()` for displaying the comments.
	 *
	 * @since 3.1.0
	 *
	 * @global WP_Roles   $wp_roles WordPress role management object.
	 * @global WP_Post    $post     Global post object.
	 * @global WP_Comment $comment  Global comment object.
	 *
	 * @param WP_Comment $comment The comment object.
	 * @param array      $args    An array of comment arguments.
	 * @param int        $depth   The depth of the comment.
	 */
	function amrlms_focus_mode_comments_list( $comment, $args, $depth ) {
		global $wp_roles;
		global $post;

		$GLOBALS['comment'] = $comment;

		$user_data    = get_userdata( $comment->user_id );
		$roles        = $user_data->roles;
		$role_classes = '';
		if ( ! empty( $roles ) ) {
			foreach ( $roles as $role ) :
				$role_classes .= 'role-' . $role;
				if ( 'administrator' === $role || 'group_leader' === $role ) {
					$role_name = translate_user_role( $wp_roles->roles[ $role ]['name'] );
				}

				endforeach;
		}

		$amrlms_avatar_class = empty( get_avatar( $comment->comment_author_email ) ) ? ' al-no-avatar-image' : '';

		?>

		<div <?php comment_class( 'al-focus-comment ptype-' . $post->post_type . ' ' . $role_classes . $amrlms_avatar_class ); ?> id="comment-<?php comment_ID(); ?>">
			<div class="al-comment-wrapper">
			<?php if ( '0' == $comment->comment_approved ) : ?>
				<span class="al-comment-alert"><?php esc_html_e( 'Your response is awaiting for approval.', 'amrlms' ); ?></span>
			<?php endif; ?>

				<div class="al-comment-avatar">
					<?php echo wp_kses_post( get_avatar( $comment->comment_author_email ) ); ?>
					<span class="al-comment-avatar-author">
						<span class="al-comment-author-name">
							<?php
							echo esc_html( $comment->comment_author );
							if ( ! empty( $role_name ) ) {
								echo esc_html( ' (' . $role_name . ')' );
							}
							?>
						</span>
						<a class="al-comment-permalink" href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>">
						<?php
						printf(
							// translators: placeholders: %1$s: Comment Date, %2$s: Comment Time.
							esc_html_x( '%1$s at %2$s', 'placeholders: comment date, comment time', 'amrlms' ),
							'<span> ' . esc_html( get_comment_date() ) . '</span>',
							'<span> ' . esc_html( get_comment_time() ) . '</span>'
						);
						?>

						</a>
					</span>
				</div>

				<div class="al-comment-body">
					<?php comment_text(); ?>
					<div class="al-comment-reply">
						<?php
						comment_reply_link(
							array_merge(
								$args,
								array(
									'reply_text' => esc_html__( 'Reply', 'amrlms' ),
									'after'      => '',
									'depth'      => $depth,
									'max_depth'  => $args['max_depth'],
								)
							)
						);
						?>
					</div>
				</div>
			</div>
		<?php
	}
}
if ( ! isset( $_GET['replytocom'] ) ) {
	/**
	 * Filters Focus mode comment list arguments.
	 *
	 * @since 3.0.0
	 *
	 * @param array $comment_list_args Comment List arguments to be used in wp_list_comments arguments.
	 */
	$args = apply_filters(
		'amrlms_focus_mode_list_comments_args',
		array(
			'style'    => 'div',
			'page'     => get_query_var( 'cpage', 1 ),
			'callback' => 'amrlms_focus_mode_comments_list',
		)
	);
	wp_list_comments( $args );
}
