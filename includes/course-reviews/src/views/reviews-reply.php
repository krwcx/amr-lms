<?php
/**
 * Template for adding a Reply to a Review.
 *
 * @since 4.25.1
 * @version 1.0.2
 *
 * @var int $course_id Course ID.
 *
 * @package AmrLms\Course_Reviews
 */

defined( 'ABSPATH' ) || die();

?>

<div id="amrlms-course-reviews-reply" style="display: none">
	<h3 id="amrlms-course-reviews-reply-heading" class="amrlms-course-reviews-heading">
		<?php esc_html_e( 'Leave a reply', 'amrlms' ); ?> <small>
			<a rel="nofollow" id="cancel-comment-reply-link" href="#">
				<?php esc_html_e( 'Cancel reply', 'amrlms' ); ?>
			</a>
		</small>
	</h3>

	<form action="" method="post" name="">
		<div class="grid-container full">
			<div class="grid-x">
				<div class="small-12 cell">
					<label for="amrlms-course-reviews-review">
						<?php esc_html_e( 'Comment', 'amrlms' ); ?> <span class="required">*</span>
					</label>

					<textarea
						id="amrlms-course-reviews-reply"
						name="amrlms-course-reviews-reply"
						cols="45"
						rows="8"
						aria-required="true"
						required="required"
					></textarea>
				</div>
			</div>

			<div class="grid-x">
				<div class="small-12 cell">
					<input
						type="submit"
						class="button primary expanded"
						value="<?php esc_attr_e( 'Post Reply', 'amrlms' ); ?>"
					/>
				</div>
			</div>
		</div>
	</form>
</div>
